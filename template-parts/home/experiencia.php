<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
$img = uro_img( 'exp_imagem', array(
  'url'    => 'https://images.unsplash.com/photo-1666214280391-8ff5bd3c0bf0?q=80&w=1400&auto=format&fit=crop',
  'alt'    => 'Especialista conduzindo procedimento de precisão',
  'width'  => 1400, 'height' => 1050,
) );
?>
<section class="uro-exp uro-section" id="experiencia">
  <div class="uro-container uro-exp__grid">
    <div class="uro-reveal">
      <p class="uro-eyebrow"><?php echo esc_html( uro_field( 'exp_eyebrow', 'Por que a Uro Centro' ) ); ?></p>
      <p class="uro-exp__big" style="margin:.5rem 0 1.4rem;"><?php echo wp_kses_post( uro_field( 'exp_big', 'Quem domina a técnica <em>responde por ela.</em>' ) ); ?></p>
      <p class="uro-lead" style="margin-bottom:1.2rem;"><?php echo esc_html( uro_field( 'exp_p1', 'Aqui o procedimento é conduzido por urologista — o único profissional que aplica e também corrige intercorrências. A prova máxima é a cirurgia corretiva: resolvemos inclusive o que outras mãos fizeram errado.' ) ); ?></p>
      <p class="uro-lead" style="margin-bottom:1.8rem;"><?php echo esc_html( uro_field( 'exp_p2', 'Verdade na mesa, discrição absoluta e protocolos individualizados. Sem promessas impossíveis, sem resultados artificiais — só medicina de verdade.' ) ); ?></p>
      <a class="uro-btn" href="#agendar"><?php echo esc_html( uro_field( 'exp_cta', 'Falar com um especialista' ) ); ?></a>
    </div>
    <div class="uro-exp__media uro-reveal" data-d="1">
      <?php echo uro_img_tag( $img, '', 'lazy' ); ?>
    </div>
  </div>
</section>
