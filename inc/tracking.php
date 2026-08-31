<?php
/**
 * Rastreamento: Meta Pixel + Google tag (gtag.js).
 * IDs editáveis em Configurações do site → Rastreamento (Pixels).
 * Dispara PageView em todas as páginas e um evento de Lead quando um formulário
 * do site é enviado com sucesso (formulário de contato ?lead=ok e botão de WhatsApp).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function uro_track_meta_pixel()  { return preg_replace( '/\D/', '', (string) uro_opt( 'meta_pixel', '' ) ); }
function uro_track_google_tag()  { return trim( (string) uro_opt( 'google_tag', '' ) ); }
function uro_track_google_conv() { return trim( (string) uro_opt( 'google_conv', '' ) ); }

/* -------------------------------------------------- Bases dos pixels (<head>) */
add_action( 'wp_head', function () {
    if ( is_admin() ) { return; }
    $px = uro_track_meta_pixel();
    $gt = uro_track_google_tag();

    if ( $px ) : ?>
<!-- Meta Pixel -->
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init','<?php echo esc_js( $px ); ?>');fbq('track','PageView');
</script>
<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=<?php echo esc_attr( $px ); ?>&ev=PageView&noscript=1"/></noscript>
<!-- /Meta Pixel -->
    <?php endif;

    if ( $gt ) : ?>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $gt ); ?>"></script>
<script>
window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}
gtag('js',new Date());gtag('config','<?php echo esc_js( $gt ); ?>');
</script>
<!-- /Google tag -->
    <?php endif;
}, 3 );

/* ------------------------------- Evento de Lead: formulário de contato enviado */
// O formulário de contato redireciona para ?lead=ok em caso de sucesso.
add_action( 'wp_footer', function () {
    if ( is_admin() ) { return; }
    if ( ! isset( $_GET['lead'] ) || 'ok' !== sanitize_key( wp_unslash( $_GET['lead'] ) ) ) { return; }

    $px   = uro_track_meta_pixel();
    $gt   = uro_track_google_tag();
    $conv = uro_track_google_conv();
    if ( ! $px && ! ( $gt && $conv ) ) { return; }

    echo "<script>\n";
    if ( $px ) { echo "if(window.fbq){fbq('track','Lead');}\n"; }
    if ( $gt && $conv ) { echo "if(window.gtag){gtag('event','conversion',{'send_to':'" . esc_js( $gt . '/' . $conv ) . "'});}\n"; }
    echo "</script>\n";
}, 30 );
