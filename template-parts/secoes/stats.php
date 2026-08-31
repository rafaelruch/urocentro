<?php
/** Números / credenciais com contador animado. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$rows = uro_rows( 'sec_stats' );
if ( ! $rows ) { return; }
?>
<section class="uro-statsband">
  <div class="uro-container uro-statsband__grid">
    <?php $i = 0; foreach ( $rows as $r ) : $i++;
      $num = trim( (string) ( $r['numero'] ?? '' ) );
      // Anima só quando o valor é puramente numérico (ex.: "2"); mantém "100%" estático.
      $anim = ctype_digit( $num ); ?>
      <div class="uro-statsband__item uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>">
        <span class="uro-statsband__n"<?php echo $anim ? ' data-uro-count="' . esc_attr( $num ) . '"' : ''; ?>><?php echo esc_html( $num ); ?></span>
        <span class="uro-statsband__l"><?php echo esc_html( $r['legenda'] ?? '' ); ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</section>
