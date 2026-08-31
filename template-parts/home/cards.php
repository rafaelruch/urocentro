<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
// Cartões de áreas de cuidado. Editáveis em Home → "Cartões de áreas".
$cards = uro_rows( 'home_cards', array(
  array( 'icone' => 'heart-pulse', 'titulo' => 'Saúde do Homem', 'texto' => 'Performance, vitalidade e longevidade — disfunção erétil, reposição hormonal e check-up com discrição.' ),
  array( 'icone' => 'sparkles',    'titulo' => 'Saúde Íntima', 'texto' => 'Prótese peniana, harmonização e doença de Peyronie — procedimentos delicados, conduzidos por urologista e com sigilo total.' ),
  array( 'icone' => 'settings',    'titulo' => 'Cirurgia & Robótica', 'texto' => 'Precisão de referência em próstata, rim, bexiga e cálculos — e a cirurgia corretiva que só o especialista resolve.' ),
) );
?>
<section class="uro-cards" aria-label="Áreas de cuidado">
  <div class="uro-container uro-cards__grid">
    <?php $i = 0; foreach ( $cards as $c ) : $i++; ?>
      <article class="uro-card uro-reveal" data-d="<?php echo (int) $i; ?>">
        <span class="uro-card__ico"><?php echo uro_icon( $c['icone'] ?? '', 'uro-ico' ); ?></span>
        <h3><?php echo esc_html( $c['titulo'] ?? '' ); ?></h3>
        <p><?php echo esc_html( $c['texto'] ?? '' ); ?></p>
        <a class="uro-card__link" href="#agendar">Agendar avaliação →</a>
      </article>
    <?php endforeach; ?>
  </div>
</section>
