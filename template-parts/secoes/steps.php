<?php
/** Etapas em linha do tempo (mesmo componente das páginas de tratamento). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$rows = uro_rows( 'sec_steps' );
if ( ! $rows ) { return; }
$eyebrow = uro_field( 'steps_eyebrow', '' );
$titulo  = uro_field( 'steps_titulo', '' );
?>
<section id="como-funciona" class="uro-section uro-secblock">
  <div class="uro-container">
    <div class="uro-secblock__head">
      <?php if ( $eyebrow ) : ?><p class="uro-eyebrow uro-reveal"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
      <?php if ( $titulo ) : ?><h2 class="uro-h2 uro-reveal" data-d="1"><?php echo esc_html( $titulo ); ?></h2><?php endif; ?>
    </div>
    <ol class="uro-steps" data-uro-timeline>
      <?php $i = 0; foreach ( $rows as $r ) : $i++; ?>
        <li class="uro-step uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>">
          <span class="uro-step__n"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
          <div>
            <h3><?php echo esc_html( $r['titulo'] ?? '' ); ?></h3>
            <p><?php echo esc_html( $r['texto'] ?? '' ); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
