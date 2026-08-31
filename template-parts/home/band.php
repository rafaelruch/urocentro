<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<section class="uro-band">
  <div class="uro-container uro-band__inner">
    <div class="uro-reveal">
      <h2><?php echo esc_html( uro_field( 'band_titulo', 'Dê o primeiro passo com discrição.' ) ); ?></h2>
      <p style="margin-top:.6rem;"><?php echo esc_html( uro_field( 'band_txt', 'Agende uma avaliação reservada com um dos nossos especialistas. Sem julgamento, sem exposição.' ) ); ?></p>
    </div>
    <div class="uro-reveal" data-d="1">
      <a class="uro-btn uro-btn--navy" href="#agendar"><?php echo esc_html( uro_field( 'band_cta', 'Agendar avaliação' ) ); ?></a>
    </div>
  </div>
</section>
