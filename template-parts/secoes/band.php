<?php
/** Faixa de CTA final, editável por página. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$titulo = uro_field( 'cta_titulo', 'Dê o primeiro passo com discrição.' );
$texto  = uro_field( 'cta_texto', 'Avaliação reservada, sem julgamento, conduzida por especialista.' );
$label  = uro_field( 'cta_label', 'Agendar avaliação' );
$url    = uro_field( 'cta_url', home_url( '/contato/' ) );
?>
<section class="uro-band">
  <div class="uro-container uro-band__inner">
    <div class="uro-reveal">
      <h2><?php echo esc_html( $titulo ); ?></h2>
      <p style="margin-top:.6rem;"><?php echo esc_html( $texto ); ?></p>
    </div>
    <div class="uro-reveal" data-d="1">
      <a class="uro-btn uro-btn--navy" href="<?php echo esc_url( $url ); ?>" data-uro-magnetic><?php echo esc_html( $label ); ?></a>
    </div>
  </div>
</section>
