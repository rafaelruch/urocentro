<?php
/**
 * Tela "Configurações do site" (ACF Pro Options Page).
 * Reúne elementos globais que não pertencem a uma página específica:
 * a barra de topo e o topo da listagem de Tratamentos (archive do CPT).
 *
 * Leitura no tema: uro_opt() / uro_opt_img() — com fallback quando o ACF
 * não estiver ativo, para o tema nunca quebrar.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ------------------------------------------------------------ Leitores */
/** Valor de um campo global (options), com fallback. */
function uro_opt( $key, $default = '' ) {
    if ( function_exists( 'get_field' ) ) {
        $v = get_field( 'uro_opt_' . $key, 'option' );
        if ( '' !== $v && null !== $v && false !== $v ) { return $v; }
    }
    return $default;
}

/** Imagem global (o campo guarda o ID do anexo), com fallback. */
function uro_opt_img( $key, array $defaults ) {
    if ( function_exists( 'get_field' ) ) {
        $id = get_field( 'uro_opt_' . $key, 'option' );
        if ( is_array( $id ) ) { $id = $id['id'] ?? 0; }
        $id = (int) $id;
        if ( $id ) {
            $src = wp_get_attachment_image_src( $id, 'full' );
            if ( $src ) {
                return array(
                    'url'    => $src[0],
                    'width'  => $src[1],
                    'height' => $src[2],
                    'alt'    => get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: ( $defaults['alt'] ?? '' ),
                );
            }
        }
    }
    return $defaults;
}

if ( ! function_exists( 'acf_add_options_page' ) ) { return; } // Sem ACF Pro: só os fallbacks acima.

/* -------------------------------------------- Página + grupo de campos */
add_action( 'acf/init', function () {
    acf_add_options_page( array(
        'page_title' => 'Configurações do site',
        'menu_title' => 'Configurações do site',
        'menu_slug'  => 'uro-config',
        'capability' => 'edit_theme_options',
        'position'   => 59,
        'icon_url'   => 'dashicons-admin-generic',
        'redirect'   => false,
    ) );

    acf_add_local_field_group( array(
        'key'      => 'group_uro_opt',
        'title'    => 'Configurações do site',
        'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'uro-config' ) ) ),
        'fields'   => array(
            // ---- Barra de topo ----
            array( 'key' => 'field_uro_opt_tab_topbar', 'label' => 'Barra de topo', 'type' => 'tab' ),
            array( 'key' => 'field_uro_opt_topbar_dtm', 'name' => 'uro_opt_topbar_dtm', 'label' => 'Diretor Técnico Médico (DT-M)', 'type' => 'text', 'instructions' => 'Texto no canto esquerdo da barra de topo.' ),
            array( 'key' => 'field_uro_opt_topbar_instagram', 'name' => 'uro_opt_topbar_instagram', 'label' => 'Link do Instagram', 'type' => 'url' ),
            array( 'key' => 'field_uro_opt_topbar_nota', 'name' => 'uro_opt_topbar_nota', 'label' => 'Nota à direita', 'type' => 'text', 'instructions' => 'Ex.: "Agende sua avaliação".' ),

            // ---- Página de Tratamentos (listagem) ----
            array( 'key' => 'field_uro_opt_tab_trat', 'label' => 'Página de Tratamentos', 'type' => 'tab' ),
            array( 'key' => 'field_uro_opt_trat_eyebrow', 'name' => 'uro_opt_trat_eyebrow', 'label' => 'Chapéu (eyebrow)', 'type' => 'text' ),
            array( 'key' => 'field_uro_opt_trat_titulo', 'name' => 'uro_opt_trat_titulo', 'label' => 'Título', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'instructions' => esc_html( 'Aceita HTML simples (<br>, <span>).' ) ),
            array( 'key' => 'field_uro_opt_trat_sub', 'name' => 'uro_opt_trat_sub', 'label' => 'Subtítulo', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '' ),
            array( 'key' => 'field_uro_opt_trat_hero', 'name' => 'uro_opt_trat_hero', 'label' => 'Imagem de topo', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all', 'instructions' => 'Imagem de fundo atrás do título. Se vazio, usa a imagem provisória.' ),

            // ---- Botão de WhatsApp flutuante ----
            array( 'key' => 'field_uro_opt_tab_wa', 'label' => 'Botão de WhatsApp', 'type' => 'tab' ),
            array( 'key' => 'field_uro_opt_whatsapp_numero', 'name' => 'uro_opt_whatsapp_numero', 'label' => 'Número do WhatsApp', 'type' => 'text', 'instructions' => esc_html( 'Só números, com 55 (país) + DDD. Ex.: 5547999999999. O botão só aparece no site depois de preenchido.' ) ),
            array( 'key' => 'field_uro_opt_whatsapp_titulo', 'name' => 'uro_opt_whatsapp_titulo', 'label' => 'Título do balão', 'type' => 'text' ),
            array( 'key' => 'field_uro_opt_whatsapp_texto', 'name' => 'uro_opt_whatsapp_texto', 'label' => 'Texto de abertura', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '' ),
            array( 'key' => 'field_uro_opt_whatsapp_botao', 'name' => 'uro_opt_whatsapp_botao', 'label' => 'Texto do botão de envio', 'type' => 'text' ),

            // ---- Rastreamento (Pixels) ----
            array( 'key' => 'field_uro_opt_tab_track', 'label' => 'Rastreamento (Pixels)', 'type' => 'tab' ),
            array( 'key' => 'field_uro_opt_meta_pixel', 'name' => 'uro_opt_meta_pixel', 'label' => 'Meta Pixel — ID', 'type' => 'text', 'instructions' => 'ID numérico do Pixel do Meta (Facebook/Instagram). Vazio = desativado.' ),
            array( 'key' => 'field_uro_opt_google_tag', 'name' => 'uro_opt_google_tag', 'label' => 'Google — ID da tag (AW-…)', 'type' => 'text', 'instructions' => esc_html( 'ID da tag do Google Ads, ex.: AW-11041343196. Vazio = desativado.' ) ),
            array( 'key' => 'field_uro_opt_google_conv', 'name' => 'uro_opt_google_conv', 'label' => 'Google — rótulo de conversão de Lead (opcional)', 'type' => 'text', 'instructions' => esc_html( 'Só o rótulo, ex.: AbCdEfGh. Necessário para o Google Ads contar o envio de formulário como conversão. Sem ele, a tag ainda faz PageView/remarketing.' ) ),

            // ---- Notificações no grupo do WhatsApp (Uazapi) ----
            array( 'key' => 'field_uro_opt_tab_grp', 'label' => 'Leads no grupo (WhatsApp)', 'type' => 'tab' ),
            array( 'key' => 'field_uro_opt_wa_group', 'name' => 'uro_opt_wa_group', 'label' => 'ID do grupo (JID @g.us)', 'type' => 'text', 'instructions' => esc_html( 'Grupo de destino dos leads. Padrão: RUCH 🤑 LEADS UROCENTRO (120363411667604865@g.us).' ) ),
            array( 'key' => 'field_uro_opt_wa_token', 'name' => 'uro_opt_wa_token', 'label' => 'Token da instância Uazapi (segredo)', 'type' => 'text', 'instructions' => esc_html( 'Credencial de envio. Em produção, prefira a constante URO_UAZAPI_TOKEN no wp-config.php. Nunca versionar no git.' ) ),

            // ---- Segurança ----
            array( 'key' => 'field_uro_opt_tab_seg', 'label' => 'Segurança', 'type' => 'tab' ),
            array( 'key' => 'field_uro_opt_login_slug', 'name' => 'uro_opt_login_slug', 'label' => 'Endereço do login', 'type' => 'text', 'instructions' => esc_html( 'O painel passa a ser acessado por /este-endereco/ em vez de /wp-login.php. Deixe vazio para voltar ao padrão do WordPress. ANOTE ESTE ENDEREÇO.' ) ),
            array( 'key' => 'field_uro_opt_turnstile_site', 'name' => 'uro_opt_turnstile_site', 'label' => 'Cloudflare Turnstile — Site Key', 'type' => 'text', 'instructions' => esc_html( 'Chave pública (aparece no site). Crie em dash.cloudflare.com > Turnstile.' ) ),
            array( 'key' => 'field_uro_opt_turnstile_secret', 'name' => 'uro_opt_turnstile_secret', 'label' => 'Cloudflare Turnstile — Secret Key', 'type' => 'text', 'instructions' => esc_html( 'Chave secreta (só no servidor). O captcha só liga quando as DUAS chaves estiverem preenchidas.' ) ),

        ),
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'active'                => true,
        'description'           => 'Definido no tema (options.php).',
    ) );
} );

/* ------------------------------------------------ Semeadura (prefill) */
/** Preenche os textos globais na primeira execução, para o painel abrir pronto. */
function uro_seed_options() {
    if ( ! function_exists( 'update_field' ) ) { return; }
    $defaults = array(
        'topbar_dtm'       => 'DT-M: Raphael Lahr V Sampaio | CRM-SC 15336',
        'topbar_instagram' => 'https://instagram.com/',
        'topbar_nota'      => 'Agende sua avaliação',
        'trat_eyebrow'     => 'Tratamentos',
        'trat_titulo'      => 'O que conduzimos <span>com excelência.</span>',
        'trat_sub'         => 'Da cirurgia robótica à saúde íntima — cada tratamento conduzido por urologista titulado, com discrição absoluta.',
        // Botão de WhatsApp (o número fica vazio de propósito — você preenche).
        'whatsapp_titulo'  => 'Fale com a Uro Centro',
        'whatsapp_texto'   => 'Preencha rapidamente e continue a conversa no WhatsApp, com discrição.',
        'whatsapp_botao'   => 'Continuar no WhatsApp',
        'login_slug'       => 'acesso-seguro',
        'meta_pixel'       => '3976832435900884',
        'google_tag'       => 'AW-11041343196',
    );
    foreach ( $defaults as $k => $v ) {
        $cur = get_field( 'uro_opt_' . $k, 'option' );
        if ( '' === $cur || null === $cur || false === $cur ) {
            update_field( 'field_uro_opt_' . $k, $v, 'option' );
        }
    }
}
