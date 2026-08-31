<?php
/** Frase de manifesto em escala colossal, com revelação por clip-path. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$frase = uro_field( 'sec_manifesto', '' );
if ( ! $frase ) { return; }
?>
<section class="uro-manifesto">
  <div class="uro-container">
    <blockquote class="uro-manifesto__q uro-reveal" data-uro-clip>
      <?php echo wp_kses( $frase, array( 'br' => array(), 'span' => array() ) ); ?>
    </blockquote>
  </div>
</section>
