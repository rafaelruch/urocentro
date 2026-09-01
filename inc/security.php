<?php
/**
 * Endurecimento de segurança do site.
 *
 * 1) Bloqueia enumeração de usuários (?author=N, /author/, REST /wp/v2/users).
 * 2) Desliga o XML-RPC (vetor clássico de força bruta em massa).
 * 3) Mensagem de erro genérica no login (não revela se o usuário existe).
 * 4) Move o login para uma URL própria (padrão: /acesso-seguro).
 * 5) Cloudflare Turnstile nos formulários (se as chaves estiverem preenchidas).
 *
 * ESCAPE HATCH: para desligar o login personalizado (ex.: se perder o acesso),
 * adicione no wp-config.php:  define( 'URO_LOGIN_SLUG', '' );
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ------------------------------------------- 1) Enumeração de usuários */
add_action( 'init', function () {
    if ( is_admin() || is_user_logged_in() ) { return; }
    if ( isset( $_GET['author'] ) && preg_match( '/^\d+$/', (string) $_GET['author'] ) ) {
        wp_safe_redirect( home_url( '/' ), 301 );
        exit;
    }
} );

add_action( 'template_redirect', function () {
    if ( is_author() && ! is_user_logged_in() ) {
        wp_safe_redirect( home_url( '/' ), 301 );
        exit;
    }
} );

// REST: some a listagem de usuários para quem não pode listar usuários.
add_filter( 'rest_endpoints', function ( $endpoints ) {
    if ( current_user_can( 'list_users' ) ) { return $endpoints; }
    unset( $endpoints['/wp/v2/users'] );
    unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
    return $endpoints;
} );

// oEmbed não precisa expor o autor.
add_filter( 'oembed_response_data', function ( $data ) {
    unset( $data['author_name'], $data['author_url'] );
    return $data;
} );

/* --------------------------------------------------- 2) XML-RPC desligado */
// O filtro abaixo só desliga os métodos autenticados; o endpoint continua
// respondendo. Aqui cortamos a requisição inteira, que é o que realmente fecha
// o vetor de força bruta em massa (system.multicall).
add_action( 'init', function () {
    if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
        status_header( 403 );
        exit( 'XML-RPC desativado.' );
    }
}, 0 );

add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', function ( $m ) {
    unset( $m['pingback.ping'], $m['pingback.extensions.getPingbacks'] );
    return $m;
} );

/* ------------------------------------- 3) Erro de login sem dar pistas */
add_filter( 'login_errors', function () {
    return 'Não foi possível entrar. Verifique os dados e tente novamente.';
} );

/* --------------------------------------------- 4) Login em URL própria */
/** Slug do login. '' desliga o recurso. */
function uro_login_slug() {
    if ( defined( 'URO_LOGIN_SLUG' ) ) { return trim( (string) URO_LOGIN_SLUG, '/' ); }
    return trim( (string) uro_opt( 'login_slug', 'acesso-seguro' ), '/' );
}

// Serve o wp-login.php quando a URL personalizada é acessada.
add_action( 'init', function () {
    $slug = uro_login_slug();
    if ( ! $slug ) { return; }
    $caminho = trim( (string) parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    if ( $caminho !== $slug ) { return; }
    $GLOBALS['uro_login_liberado'] = true;
    require_once ABSPATH . 'wp-login.php';
    exit;
}, 1 );

// Bloqueia o wp-login.php direto (mas sem quebrar logout e recuperação de senha).
add_action( 'login_init', function () {
    if ( ! uro_login_slug() ) { return; }
    if ( ! empty( $GLOBALS['uro_login_liberado'] ) ) { return; } // veio pela URL nova
    if ( is_user_logged_in() ) { return; }

    $acao = isset( $_REQUEST['action'] ) ? sanitize_key( $_REQUEST['action'] ) : 'login';
    // Fluxos que precisam continuar funcionando (e-mail de redefinição, logout, etc.).
    $livres = array( 'logout', 'postpass', 'rp', 'resetpass', 'lostpassword', 'confirmaction' );
    if ( in_array( $acao, $livres, true ) ) { return; }

    wp_safe_redirect( home_url( '/' ), 302 );
    exit;
} );

// O núcleo do WordPress redireciona /login, /admin e /dashboard para a URL de
// login (wp_redirect_admin_locations). Com o login escondido, esses atalhos
// ENTREGARIAM o endereço secreto — então são desligados: viram 404.
remove_action( 'template_redirect', 'wp_redirect_admin_locations', 1000 );

// Mesmo problema em /wp-admin: deslogado, o WordPress mandaria para a URL de
// login e revelaria o endereço. Manda para a home. (admin-ajax e admin-post
// seguem abertos — os formulários do site dependem deles.)
add_action( 'init', function () {
    if ( ! uro_login_slug() || is_user_logged_in() ) { return; }
    $caminho = trim( (string) parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    if ( 0 !== strpos( $caminho, 'wp-admin' ) ) { return; }
    if ( preg_match( '#^wp-admin/(admin-ajax|admin-post)\.php$#', $caminho ) ) { return; }
    wp_safe_redirect( home_url( '/' ), 302 );
    exit;
}, 1 );

// Os links gerados pelo WordPress apontam para a URL nova.
add_filter( 'site_url', 'uro_login_url_filtro', 10, 4 );
add_filter( 'network_site_url', 'uro_login_url_filtro', 10, 3 );
function uro_login_url_filtro( $url, $path, $scheme = null, $blog_id = null ) {
    $slug = uro_login_slug();
    if ( $slug && is_string( $url ) && false !== strpos( $url, 'wp-login.php' ) ) {
        $url = str_replace( 'wp-login.php', $slug, $url );
    }
    return $url;
}
add_filter( 'lostpassword_url', function ( $url ) {
    $slug = uro_login_slug();
    return $slug ? str_replace( 'wp-login.php', $slug, $url ) : $url;
}, 10, 1 );

/* ------------------------------------ 5) Cloudflare Turnstile (captcha) */
function uro_turnstile_site()   { return trim( (string) uro_opt( 'turnstile_site', '' ) ); }
function uro_turnstile_secret() { return trim( (string) uro_opt( 'turnstile_secret', '' ) ); }
function uro_turnstile_ativo()  { return uro_turnstile_site() && uro_turnstile_secret(); }

/** Caixa do captcha para embutir no formulário (vazio se não configurado). */
function uro_turnstile_campo() {
    if ( ! uro_turnstile_ativo() ) { return ''; }
    return '<div class="cf-turnstile" data-sitekey="' . esc_attr( uro_turnstile_site() ) . '" data-size="flexible" style="margin-bottom:12px;"></div>';
}

/** Valida o token no servidor. Sem chaves = não bloqueia. */
function uro_turnstile_ok() {
    if ( ! uro_turnstile_ativo() ) { return true; }
    $token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : '';
    if ( '' === $token ) { return false; }

    $r = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', array(
        'timeout' => 10,
        'body'    => array(
            'secret'   => uro_turnstile_secret(),
            'response' => $token,
            'remoteip' => sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' ),
        ),
    ) );
    // Falha de rede não pode barrar um paciente real.
    if ( is_wp_error( $r ) ) { return true; }
    $d = json_decode( wp_remote_retrieve_body( $r ), true );
    return ! empty( $d['success'] );
}

// Script do Turnstile só entra quando está configurado.
add_action( 'wp_enqueue_scripts', function () {
    if ( is_admin() || ! uro_turnstile_ativo() ) { return; }
    wp_enqueue_script( 'cf-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, true );
}, 27 );

/* ------------------------------------------- Extra: sem editor de arquivos */
// Impede que um invasor com acesso ao painel edite tema/plugin pelo navegador.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) { define( 'DISALLOW_FILE_EDIT', true ); }

/* ------------------------------------------ 6) Filtro anti-spam dos leads */
/**
 * Regras que valem para QUALQUER formulário do site. Retorna o motivo da
 * recusa, ou false quando o envio parece legítimo.
 *
 * São regras de alta precisão: um paciente agendando urologia não manda link,
 * BBCode nem telefone fora do padrão brasileiro.
 */
function uro_lead_suspeito( array $d ) {
    $texto = trim( implode( ' ', array_filter( array(
        $d['nome'] ?? '', $d['assunto'] ?? '', $d['area'] ?? '', $d['mensagem'] ?? '',
    ) ) ) );

    // Link, BBCode ou HTML — assinatura clássica de bot de fórum.
    if ( preg_match( '#\[/?url|\[/?link|https?://|www\.|<\s*a\s|\[/?b\]#i', $texto ) ) {
        return 'link';
    }
    // Nome com dígitos ou tamanho absurdo.
    $nome = trim( (string) ( $d['nome'] ?? '' ) );
    if ( mb_strlen( $nome ) > 80 || preg_match( '/\d{4,}/', $nome ) ) { return 'nome'; }

    // Telefone brasileiro: 10 (fixo) ou 11 (celular) dígitos, DDD válido,
    // e celular sempre com 9 depois do DDD.
    $tel = preg_replace( '/\D/', '', (string) ( $d['whatsapp'] ?? ( $d['telefone'] ?? '' ) ) );
    $len = strlen( $tel );
    if ( $len < 10 || $len > 11 ) { return 'telefone'; }
    $ddd = (int) substr( $tel, 0, 2 );
    if ( $ddd < 11 || $ddd > 99 ) { return 'telefone'; }
    if ( 11 === $len && '9' !== $tel[2] ) { return 'telefone'; }
    // Sequência repetida (1111111111) é bot.
    if ( preg_match( '/^(\d)\1+$/', $tel ) ) { return 'telefone'; }

    return false;
}

/**
 * O formulário de contato tem um fallback sem JS que vai para admin-post.php
 * (tratado pelo plugin de Leads, que não conhece o captcha). Sem isso, um bot
 * posta direto lá e contorna toda a proteção. Rodamos ANTES do plugin.
 */
add_action( 'admin_post_nopriv_uro_lead', 'uro_barra_lead_spam', 1 );
add_action( 'admin_post_uro_lead', 'uro_barra_lead_spam', 1 );
function uro_barra_lead_spam() {
    $dados = array(
        'nome'     => wp_unslash( $_POST['nome'] ?? '' ),
        'whatsapp' => wp_unslash( $_POST['whatsapp'] ?? '' ),
        'assunto'  => wp_unslash( $_POST['assunto'] ?? '' ),
        'mensagem' => wp_unslash( $_POST['mensagem'] ?? '' ),
    );
    $motivo = uro_lead_suspeito( $dados );
    $captcha_ok = function_exists( 'uro_turnstile_ok' ) ? uro_turnstile_ok() : true;
    if ( $motivo || ! $captcha_ok ) {
        // Devolve como erro genérico, sem dizer ao bot qual regra pegou.
        wp_safe_redirect( add_query_arg( 'lead', 'erro', wp_get_referer() ?: home_url( '/' ) ) );
        exit;
    }
}
