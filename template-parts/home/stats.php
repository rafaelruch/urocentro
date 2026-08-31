<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
// Números / credenciais. Editáveis em Home → "Números".
$stats = uro_rows( 'home_stats', array(
  array( 'numero' => '2',        'legenda' => 'especialistas titulados (RQE)' ),
  array( 'numero' => 'Robótica', 'legenda' => 'cirurgia de referência' ),
  array( 'numero' => '100%',     'legenda' => 'atendimento particular' ),
  array( 'numero' => 'Sigilo',   'legenda' => 'discrição em cada etapa' ),
) );
?>
<section class="uro-stats uro-section" aria-label="Em números">
  <div class="uro-container uro-stats__grid">
    <?php $i = 0; foreach ( $stats as $s ) : $i++; ?>
      <div class="uro-stat uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>">
        <b><?php echo esc_html( $s['numero'] ?? '' ); ?></b>
        <span><?php echo esc_html( $s['legenda'] ?? '' ); ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</section>
