<?php
/**
 * Botão de WhatsApp flutuante.
 * Coleta nome + área + mensagem (com consentimento LGPD), abre o WhatsApp já com a
 * mensagem montada e registra o contato no painel de Leads (mesmo formato do plugin).
 *
 * Número e textos são editáveis em Configurações do site → Botão de WhatsApp.
 * O botão só aparece quando há um número cadastrado.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Número só com dígitos (formato aceito pelo wa.me). '' se não configurado. */
function uro_wa_numero() {
    return preg_replace( '/\D/', '', (string) uro_opt( 'whatsapp_numero', '' ) );
}

/** Áreas de interesse: termos da taxonomia + "Outro assunto". */
function uro_wa_areas() {
    $areas = array();
    $terms = get_terms( array( 'taxonomy' => 'area_servico', 'hide_empty' => false ) );
    if ( $terms && ! is_wp_error( $terms ) ) {
        foreach ( $terms as $t ) { $areas[] = html_entity_decode( $t->name, ENT_QUOTES, 'UTF-8' ); }
    }
    if ( ! $areas ) { $areas = array( 'Saúde do Homem', 'Saúde da Mulher', 'Cirurgia & Robótica' ); }
    $areas[] = 'Outro assunto';
    return $areas;
}

/* ------------------------------------------------ Assets + configuração */
add_action( 'wp_enqueue_scripts', function () {
    if ( is_admin() || '' === uro_wa_numero() ) { return; }

    wp_enqueue_style( 'uro-wa', URO_URI . '/assets/widget/whatsapp.css', array(), URO_VER );
    wp_enqueue_script( 'uro-wa-js', URO_URI . '/assets/widget/whatsapp.js', array(), URO_VER, true );
    $gconv = '';
    if ( function_exists( 'uro_track_google_tag' ) && uro_track_google_tag() && uro_track_google_conv() ) {
        $gconv = uro_track_google_tag() . '/' . uro_track_google_conv();
    }
    wp_localize_script( 'uro-wa-js', 'uroWa', array(
        'ajax'   => admin_url( 'admin-ajax.php' ),
        'nonce'  => wp_create_nonce( 'uro_wa' ),
        'numero' => uro_wa_numero(),
        'gconv'  => $gconv,
    ) );
}, 25 );

/* ---------------------------------------------------- Marcação (rodapé) */
add_action( 'wp_footer', function () {
    $num = uro_wa_numero();
    if ( '' === $num ) { return; }

    $titulo = uro_opt( 'whatsapp_titulo', 'Fale com a Uro Centro' );
    $texto  = uro_opt( 'whatsapp_texto', 'Preencha rapidamente e continue a conversa no WhatsApp, com discrição.' );
    $botao  = uro_opt( 'whatsapp_botao', 'Continuar no WhatsApp' );
    $priv   = home_url( '/politica-de-privacidade/' );
    $wa_svg = '<svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16.01 3.2C9 3.2 3.3 8.9 3.3 15.9c0 2.24.59 4.42 1.7 6.35L3.2 28.8l6.7-1.76a12.7 12.7 0 0 0 6.1 1.55h.01c7 0 12.7-5.7 12.7-12.7 0-3.4-1.32-6.6-3.72-9C22.6 4.5 19.4 3.2 16 3.2zm0 23.2c-1.9 0-3.77-.51-5.4-1.48l-.39-.23-3.98 1.04 1.06-3.88-.25-.4a10.5 10.5 0 0 1-1.61-5.58c0-5.82 4.74-10.56 10.57-10.56 2.82 0 5.47 1.1 7.47 3.1a10.5 10.5 0 0 1 3.09 7.47c0 5.83-4.74 10.57-10.56 10.57zm5.8-7.9c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1 1.24-.18.21-.37.24-.69.08-.32-.16-1.34-.49-2.55-1.57-.94-.84-1.58-1.88-1.76-2.2-.18-.32-.02-.49.14-.65.14-.14.32-.37.48-.55.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.71-1.72-.98-2.35-.26-.62-.52-.54-.71-.55l-.61-.01c-.21 0-.55.08-.84.4-.29.32-1.1 1.08-1.1 2.63 0 1.55 1.13 3.05 1.29 3.26.16.21 2.22 3.39 5.38 4.76.75.32 1.34.51 1.8.66.76.24 1.44.21 1.98.13.6-.09 1.88-.77 2.15-1.51.27-.74.27-1.38.19-1.51-.08-.13-.29-.21-.61-.37z"/></svg>';

    echo '<div class="uro-wa" data-uro-wa>';
    echo '  <div class="uro-wa__panel" role="dialog" aria-label="' . esc_attr( $titulo ) . '">';
    echo '    <div class="uro-wa__head">';
    echo '      <h3>' . esc_html( $titulo ) . '</h3>';
    echo '      <p>' . esc_html( $texto ) . '</p>';
    echo '      <button type="button" class="uro-wa__close" aria-label="Fechar">&times;</button>';
    echo '    </div>';
    echo '    <div class="uro-wa__body">';
    echo '      <div class="uro-wa__err" role="alert"></div>';
    echo '      <form novalidate>';
    echo '        <div style="position:absolute;left:-9999px;" aria-hidden="true"><label>Não preencha<input type="text" name="uro_website" tabindex="-1" autocomplete="off"></label></div>';
    echo '        <div class="uro-wa__field"><label for="uro-wa-nome">Nome *</label><input class="uro-wa__input" type="text" id="uro-wa-nome" name="nome" autocomplete="name" required></div>';
    echo '        <div class="uro-wa__field"><label for="uro-wa-fone">Telefone / WhatsApp *</label><input class="uro-wa__input" type="tel" id="uro-wa-fone" name="telefone" autocomplete="tel" inputmode="numeric" placeholder="(47) 99999-9999" required></div>';
    echo '        <div class="uro-wa__field"><label for="uro-wa-area">Área de interesse *</label><select class="uro-wa__input" id="uro-wa-area" name="area" required>';
    echo '          <option value="">Selecione…</option>';
    foreach ( uro_wa_areas() as $a ) {
        echo '          <option value="' . esc_attr( $a ) . '">' . esc_html( $a ) . '</option>';
    }
    echo '        </select></div>';
    echo '        <label class="uro-wa__consent"><input type="checkbox" name="consentimento" value="1" required><span>Autorizo o contato e o tratamento dos meus dados conforme a <a href="' . esc_url( $priv ) . '" target="_blank" rel="noopener">Política de Privacidade</a>.</span></label>';
    if ( function_exists( 'uro_turnstile_campo' ) ) { echo '        ' . uro_turnstile_campo(); }
    echo '        <button class="uro-wa__submit" type="submit">' . $wa_svg . '<span>' . esc_html( $botao ) . '</span></button>';
    echo '        <p class="uro-wa__legal">Seus dados são tratados com sigilo, conforme a LGPD. Conteúdo informativo; não substitui consulta médica.</p>';
    echo '      </form>';
    echo '      <div class="uro-wa__done">';
    echo '        <span class="uro-wa__doneico"><svg viewBox="0 0 24 24"><path d="m5 13 4 4L19 7"/></svg></span>';
    echo '        <b>Tudo certo! Abrimos o WhatsApp para você.</b>';
    echo '        <span>Se a janela não abrir, verifique o bloqueador de pop-ups do navegador.</span>';
    echo '      </div>';
    echo '    </div>';
    echo '  </div>';
    echo '  <button type="button" class="uro-wa__fab" aria-haspopup="dialog" aria-expanded="false" aria-label="' . esc_attr( $titulo ) . '">';
    echo '    <span class="uro-wa__fabico">' . $wa_svg . '</span>';
    echo '  </button>';
    echo '</div>';
} );

/* -------------------------------------------------- AJAX: grava o lead */
add_action( 'wp_ajax_nopriv_uro_wa_lead', 'uro_wa_handle_lead' );
add_action( 'wp_ajax_uro_wa_lead', 'uro_wa_handle_lead' );

function uro_wa_handle_lead() {
    if ( ! check_ajax_referer( 'uro_wa', 'nonce', false ) ) {
        wp_send_json_error( array( 'msg' => 'nonce' ), 403 );
    }
    // Honeypot: responde ok silenciosamente sem gravar.
    if ( ! empty( $_POST['uro_website'] ) ) { wp_send_json_success(); }
    // Captcha (Cloudflare Turnstile) — só valida se estiver configurado.
    if ( function_exists( 'uro_turnstile_ok' ) && ! uro_turnstile_ok() ) {
        wp_send_json_error( array( 'msg' => 'captcha' ), 400 );
    }
    // Consentimento LGPD obrigatório.
    if ( empty( $_POST['consentimento'] ) ) { wp_send_json_error( array( 'msg' => 'consent' ), 400 ); }

    $nome = sanitize_text_field( wp_unslash( $_POST['nome'] ?? '' ) );
    $tel  = sanitize_text_field( wp_unslash( $_POST['telefone'] ?? '' ) );
    $area = sanitize_text_field( wp_unslash( $_POST['area'] ?? '' ) );
    if ( '' === $nome || '' === $tel || '' === $area ) { wp_send_json_error( array( 'msg' => 'campos' ), 400 ); }

    // Filtro anti-spam (link/BBCode, nome estranho, telefone fora do padrão BR).
    if ( function_exists( 'uro_lead_suspeito' ) ) {
        $motivo = uro_lead_suspeito( array( 'nome' => $nome, 'telefone' => $tel, 'area' => $area ) );
        if ( $motivo ) { wp_send_json_error( array( 'msg' => $motivo ), 400 ); }
    }

    // Rate limit por IP (1 a cada 20s).
    $ip  = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' );
    $key = 'uro_wa_' . md5( $ip );
    if ( get_transient( $key ) ) { wp_send_json_error( array( 'msg' => 'espere' ), 429 ); }
    set_transient( $key, 1, 20 );

    $id = wp_insert_post( array(
        'post_type'   => 'uro_lead',
        'post_status' => 'publish',
        'post_title'  => sprintf( '%s — %s', $nome, date_i18n( 'd/m/Y H:i' ) ),
    ) );
    if ( is_wp_error( $id ) || ! $id ) { wp_send_json_error( array( 'msg' => 'erro' ), 500 ); }

    $meta = array(
        'nome'     => $nome,
        'whatsapp' => $tel,
        'email'    => '',
        'assunto'  => $area,
        'mensagem' => '',
        'origem'   => esc_url_raw( wp_unslash( $_POST['origem'] ?? '' ) ) . ' · Botão de WhatsApp',
        'ip'       => $ip,
        'consent'  => '1',
        'status'   => 'novo',
    );
    foreach ( $meta as $k => $v ) { update_post_meta( $id, '_lead_' . $k, $v ); }

    if ( function_exists( 'uro_leads_notify' ) ) { uro_leads_notify( $meta ); }

    /** Notifica o grupo do WhatsApp (inc/uazapi.php). */
    do_action( 'uro_lead_created', $meta, $id );

    wp_send_json_success();
}
