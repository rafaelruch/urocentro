<?php
/**
 * Formulário de contato via AJAX (robusto).
 * Antes o form ia para admin-post.php e dependia do plugin de Leads estar ATIVO;
 * se não estivesse, o handler não existia e a página caía em branco. Agora o envio
 * é AJAX com handler no próprio tema (sempre ativo), mostra "obrigado" inline e nunca
 * navega para admin-post.php. O plugin, quando ativo, ainda exibe os leads no admin.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_ajax_nopriv_uro_contact_lead', 'uro_contact_handle' );
add_action( 'wp_ajax_uro_contact_lead', 'uro_contact_handle' );

function uro_contact_handle() {
    if ( ! check_ajax_referer( 'uro_contact', 'nonce', false ) ) {
        wp_send_json_error( array( 'msg' => 'nonce' ), 403 );
    }
    if ( ! empty( $_POST['uro_website'] ) ) { wp_send_json_success(); } // honeypot
    // Captcha (Cloudflare Turnstile) — só valida se estiver configurado.
    if ( function_exists( 'uro_turnstile_ok' ) && ! uro_turnstile_ok() ) {
        wp_send_json_error( array( 'msg' => 'captcha' ), 400 );
    }
    if ( empty( $_POST['consentimento'] ) ) { wp_send_json_error( array( 'msg' => 'consent' ), 400 ); }

    $nome    = sanitize_text_field( wp_unslash( $_POST['nome'] ?? '' ) );
    $tel     = sanitize_text_field( wp_unslash( $_POST['whatsapp'] ?? '' ) );
    $email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $assunto = sanitize_text_field( wp_unslash( $_POST['assunto'] ?? '' ) );
    $msg     = sanitize_textarea_field( wp_unslash( $_POST['mensagem'] ?? '' ) );
    if ( '' === $nome || '' === $tel ) { wp_send_json_error( array( 'msg' => 'campos' ), 400 ); }

    // Filtro anti-spam (link/BBCode, nome estranho, telefone fora do padrão BR).
    if ( function_exists( 'uro_lead_suspeito' ) ) {
        $motivo = uro_lead_suspeito( array( 'nome' => $nome, 'whatsapp' => $tel, 'assunto' => $assunto, 'mensagem' => $msg ) );
        if ( $motivo ) { wp_send_json_error( array( 'msg' => $motivo ), 400 ); }
    }

    $ip  = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' );
    $key = 'uro_ct_' . md5( $ip );
    if ( get_transient( $key ) ) { wp_send_json_error( array( 'msg' => 'espere' ), 429 ); }
    set_transient( $key, 1, 30 );

    $id = wp_insert_post( array(
        'post_type'   => 'uro_lead',
        'post_status' => 'publish',
        'post_title'  => sprintf( '%s — %s', $nome, date_i18n( 'd/m/Y H:i' ) ),
    ) );
    if ( is_wp_error( $id ) || ! $id ) { wp_send_json_error( array( 'msg' => 'erro' ), 500 ); }

    $meta = array(
        'nome'     => $nome,
        'whatsapp' => $tel,
        'email'    => $email,
        'assunto'  => $assunto,
        'mensagem' => $msg,
        'origem'   => esc_url_raw( wp_unslash( $_POST['origem'] ?? '' ) ) . ' · Formulário de contato',
        'ip'       => $ip,
        'consent'  => '1',
        'status'   => 'novo',
    );
    foreach ( $meta as $k => $v ) { update_post_meta( $id, '_lead_' . $k, $v ); }

    if ( function_exists( 'uro_leads_notify' ) ) { uro_leads_notify( $meta ); }
    do_action( 'uro_lead_created', $meta, $id ); // notifica o grupo do WhatsApp

    wp_send_json_success();
}

add_action( 'wp_enqueue_scripts', function () {
    if ( is_admin() ) { return; }
    wp_enqueue_script( 'uro-contact', URO_URI . '/assets/widget/contact.js', array(), URO_VER, true );
    $gconv = '';
    if ( function_exists( 'uro_track_google_tag' ) && uro_track_google_tag() && uro_track_google_conv() ) {
        $gconv = uro_track_google_tag() . '/' . uro_track_google_conv();
    }
    wp_localize_script( 'uro-contact', 'uroCt', array(
        'ajax'  => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'uro_contact' ),
        'gconv' => $gconv,
    ) );
}, 26 );
