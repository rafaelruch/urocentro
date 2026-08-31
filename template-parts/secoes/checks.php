<?php
/** Lista de confirmações (checklist). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$rows = uro_rows( 'sec_checks' );
if ( ! $rows ) { return; }
$titulo = uro_field( 'checks_titulo', '' );
?>
<section id="o-que-compartilham" class="uro-section uro-secblock">
  <div class="uro-container uro-checkssec">
    <?php if ( $titulo ) : ?>
      <h2 class="uro-h2 uro-reveal"><?php echo esc_html( $titulo ); ?></h2>
    <?php endif; ?>
    <ul class="uro-checks uro-reveal" data-d="1">
      <?php foreach ( $rows as $r ) : ?>
        <li><?php echo esc_html( $r['texto'] ?? '' ); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
