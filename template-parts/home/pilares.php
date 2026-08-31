<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
// Pilares / diferenciais. Editáveis em Home → "Pilares".
$pilares = uro_rows( 'home_pilares', array(
  array( 'icone' => 'award', 'titulo' => 'Autoridade médica',   'texto' => 'Especialização real, cirurgia robótica, RQE e atualização constante. A medicina vem antes de tudo.' ),
  array( 'icone' => 'lock',  'titulo' => 'Discrição absoluta',  'texto' => 'Questões íntimas exigem atendimento à altura: sigilo total e ambiente reservado, do início ao fim.' ),
  array( 'icone' => 'gem',   'titulo' => 'Alto padrão',         'texto' => 'Atendimento 100% particular, protocolos individualizados e uma experiência à altura de quem exige o melhor.' ),
) );
?>
<section class="uro-pillars uro-section">
  <div class="uro-container uro-pillars__grid">
    <?php $i = 0; foreach ( $pilares as $p ) : $i++; ?>
      <div class="uro-pillar uro-reveal" data-d="<?php echo (int) $i; ?>">
        <span class="uro-pillar__ico"><?php echo uro_icon( $p['icone'] ?? '', 'uro-ico' ); ?></span>
        <h3><?php echo esc_html( $p['titulo'] ?? '' ); ?></h3>
        <p><?php echo esc_html( $p['texto'] ?? '' ); ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
