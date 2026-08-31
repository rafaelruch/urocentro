<?php
/** Pilares / diferenciais em cards com ícone. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$rows = uro_rows( 'sec_pilares' );
if ( ! $rows ) { return; }
$eyebrow = uro_field( 'pilares_eyebrow', '' );
$titulo  = uro_field( 'pilares_titulo', '' );
?>
<section id="pilares" class="uro-section uro-secblock">
  <div class="uro-container">
    <?php if ( $eyebrow || $titulo ) : ?>
      <div class="uro-secblock__head">
        <?php if ( $eyebrow ) : ?><p class="uro-eyebrow uro-reveal"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
        <?php if ( $titulo ) : ?><h2 class="uro-h2 uro-reveal" data-d="1"><?php echo esc_html( $titulo ); ?></h2><?php endif; ?>
      </div>
    <?php endif; ?>
    <?php // Com 4 pilares o grid fixo de 3 colunas deixaria um card órfão. ?>
    <div class="uro-pillars__grid<?php echo 4 === count( $rows ) ? ' uro-pillars__grid--4' : ''; ?>">
      <?php $i = 0; foreach ( $rows as $r ) : $i++; ?>
        <div class="uro-pillar uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>">
          <?php $svg = uro_icon( $r['icone'] ?? '', 'uro-pillar__svg' );
          if ( $svg ) : ?><span class="uro-pillar__ico"><?php echo $svg; // SVG interno ?></span><?php endif; ?>
          <h3><?php echo esc_html( $r['titulo'] ?? '' ); ?></h3>
          <p><?php echo esc_html( $r['texto'] ?? '' ); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
