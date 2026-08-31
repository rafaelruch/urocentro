<?php
/** Contraste: o que é comum por aí × como fazemos aqui. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$rows = uro_rows( 'sec_contraste' );
if ( ! $rows ) { return; }
$titulo = uro_field( 'contraste_titulo', '' );
?>
<section id="contraste" class="uro-section uro-contrast">
  <div class="uro-container">
    <?php if ( $titulo ) : ?>
      <h2 class="uro-h2 uro-reveal uro-contrast__title"><?php echo esc_html( $titulo ); ?></h2>
    <?php endif; ?>
    <div class="uro-contrast__head" aria-hidden="true">
      <span class="uro-contrast__lbl uro-contrast__lbl--bad">O que se vê por aí</span>
      <span class="uro-contrast__lbl uro-contrast__lbl--good">Na Uro Centro</span>
    </div>
    <ul class="uro-contrast__list">
      <?php $i = 0; foreach ( $rows as $r ) : $i++; ?>
        <li class="uro-contrast__row uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>">
          <span class="uro-contrast__cell uro-contrast__cell--bad"><?php echo esc_html( $r['ruim'] ?? '' ); ?></span>
          <span class="uro-contrast__cell uro-contrast__cell--good"><?php echo esc_html( $r['bom'] ?? '' ); ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
