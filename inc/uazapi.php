<?php
/**
 * Notificação de leads no grupo do WhatsApp via Uazapi (padrão Delva/Vaxx).
 *
 * Quando qualquer formulário do site gera um lead (formulário de contato OU botão
 * de WhatsApp flutuante), um resumo cai no grupo interno "RUCH 🤑 LEADS UROCENTRO",
 * já com o canal de origem (Google Ads / Meta Ads / Direto). Envio 100% server-side.
 *
 * Segurança do token: NUNCA no git. Lido nesta ordem:
 *   1) constante URO_UAZAPI_TOKEN no wp-config.php (recomendado em produção)
 *   2) campo em Configurações do site → Notificações (WhatsApp)
 * Base e JID do grupo têm default no código e também são sobrescrevíveis.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* --------------------------------------------------------------- Config */
function uro_uazapi_base() {
    $b = uro_opt( 'wa_base', '' );
    return untrailingslashit( $b ?: 'https://ruch01.uazapi.com' );
}
function uro_uazapi_group() {
    // Grupo RUCH 🤑 LEADS UROCENTRO (não é segredo — pode ir no código).
    return uro_opt( 'wa_group', '' ) ?: '120363411667604865@g.us';
}
function uro_uazapi_token() {
    if ( defined( 'URO_UAZAPI_TOKEN' ) && URO_UAZAPI_TOKEN ) { return URO_UAZAPI_TOKEN; }
    return (string) uro_opt( 'wa_token', '' );
}

/* ----------------------------------------------------------- Envio de texto */
/**
 * POST {base}/send/text — header token, body {number, text}.
 * IMPORTANTE: não sanitizar o $number (o JID do grupo termina em @g.us).
 */
function uro_uazapi_send_text( $text, $number = '' ) {
    $base  = uro_uazapi_base();
    $token = uro_uazapi_token();
    if ( ! $base || ! $token ) { return array( 'sent' => false, 'reason' => 'sem-token' ); }
    $number = $number ?: uro_uazapi_group();

    $resp = wp_remote_post( trailingslashit( $base ) . 'send/text', array(
        'timeout' => 20,
        'headers' => array( 'token' => $token, 'Content-Type' => 'application/json' ),
        'body'    => wp_json_encode( array( 'number' => $number, 'text' => $text ) ),
    ) );
    if ( is_wp_error( $resp ) ) { return array( 'sent' => false, 'reason' => $resp->get_error_message() ); }
    $code = wp_remote_retrieve_response_code( $resp );
    return array( 'sent' => ( $code >= 200 && $code < 300 ), 'code' => $code, 'body' => wp_remote_retrieve_body( $resp ) );
}

/* ------------------------------------------- Atribuição de origem (cookie) */
/** Lê o cookie uro_attr (setado por attribution.js) e deriva o canal. */
function uro_lead_origem() {
    $raw = isset( $_COOKIE['uro_attr'] ) ? wp_unslash( $_COOKIE['uro_attr'] ) : '';
    $d   = json_decode( $raw, true );
    if ( ! is_array( $d ) ) { return array( 'canal' => 'Direto / Orgânico', 'campanha' => '' ); }

    $src   = strtolower( $d['utm_source'] ?? '' );
    $canal = 'Direto / Orgânico';
    if ( ! empty( $d['gclid'] ) || ! empty( $d['wbraid'] ) || ! empty( $d['gbraid'] ) || in_array( $src, array( 'google', 'adwords', 'gads' ), true ) ) {
        $canal = 'Google Ads';
    } elseif ( ! empty( $d['fbclid'] ) || in_array( $src, array( 'facebook', 'instagram', 'meta', 'fb', 'ig' ), true ) ) {
        $canal = 'Meta Ads';
    } elseif ( $src ) {
        $canal = sanitize_text_field( $d['utm_source'] );
    }
    return array(
        'canal'    => $canal,
        'campanha' => isset( $d['utm_campaign'] ) ? sanitize_text_field( $d['utm_campaign'] ) : '',
    );
}

/* --------------------------------------------------- Formatação da mensagem */
function uro_uazapi_format_lead( array $d ) {
    $o      = uro_lead_origem();
    $nome   = $d['nome']     ?? '';
    $tel    = $d['whatsapp'] ?? '';
    $area   = $d['assunto']  ?? '';
    $email  = $d['email']    ?? '';
    $msg    = $d['mensagem'] ?? '';
    $origem = $d['origem']   ?? '';

    $L   = array();
    $L[] = '🔔 *Novo lead pelo site — Uro Centro*';
    $L[] = '';
    $L[] = '🎯 *Canal:* ' . ( $o['canal'] ?: 'Direto / Orgânico' );
    if ( ! empty( $o['campanha'] ) ) { $L[] = '📣 *Campanha:* ' . $o['campanha']; }
    $L[] = '';
    $L[] = '👤 *Nome:* ' . $nome;
    if ( $tel )   { $L[] = '📱 *Telefone:* ' . $tel; }
    if ( $area )  { $L[] = '🩺 *Área:* ' . $area; }
    if ( $email ) { $L[] = '✉️ *E-mail:* ' . $email; }
    if ( $msg )   { $L[] = ''; $L[] = '📝 ' . $msg; }
    if ( $origem ) { $L[] = ''; $L[] = '🌐 _Via: ' . $origem . '_'; }
    return implode( "\n", $L );
}

/* --------------------------------------- Gatilho: um lead foi criado no site */
function uro_notify_group( $meta ) {
    if ( ! is_array( $meta ) ) { return; }
    uro_uazapi_send_text( uro_uazapi_format_lead( $meta ) );
}
add_action( 'uro_lead_created', 'uro_notify_group', 10, 1 );

/* -------------------------------------------- Captura de atribuição (JS) */
add_action( 'wp_enqueue_scripts', function () {
    if ( is_admin() ) { return; }
    wp_enqueue_script( 'uro-attr', URO_URI . '/assets/widget/attribution.js', array(), URO_VER, false );
}, 24 );
