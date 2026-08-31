<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
/**
 * Foto de cada médico com fonte única: o perfil do próprio médico (uro_medico_foto).
 * 1) override opcional no campo da Home  2) foto do perfil  3) placeholder.
 * Assim, ao subir a foto na página do médico, a home acompanha automaticamente.
 */
$uro_home_doc = function ( $home_key, $page_path, $fallback ) {
  $override = uro_img( $home_key, array(), get_the_ID() );
  if ( ! empty( $override['url'] ) ) { return $override; }
  $pg = get_page_by_path( $page_path );
  if ( $pg ) {
    $perfil = uro_img( 'medico_foto', array(), $pg->ID );
    if ( ! empty( $perfil['url'] ) ) { return $perfil; }
  }
  return uro_img_from_id( 0, $fallback );
};
$lucas = $uro_home_doc( 'med_lucas_img', 'especialistas/dr-lucas-galdino', array(
  'url' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?q=80&w=1000&auto=format&fit=crop',
  'alt' => 'Dr. Lucas Galdino', 'width' => 1000, 'height' => 1250,
) );
$raphael = $uro_home_doc( 'med_raphael_img', 'especialistas/dr-raphael-lahr', array(
  'url' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?q=80&w=1000&auto=format&fit=crop',
  'alt' => 'Dr. Raphael Lahr', 'width' => 1000, 'height' => 1250,
) );
?>
<section class="uro-docs uro-section on-dark" id="especialistas">
  <div class="uro-container">
    <div class="uro-reveal" style="max-width:48ch;">
      <p class="uro-eyebrow"><?php echo esc_html( uro_field( 'med_eyebrow', 'Os especialistas' ) ); ?></p>
      <h2 class="uro-h2" style="margin:.5rem 0 .8rem;"><?php echo esc_html( uro_field( 'med_titulo', 'Dois urologistas. A mesma elite.' ) ); ?></h2>
      <p class="uro-lead"><?php echo esc_html( uro_field( 'med_intro', 'Mesma especialização, mesma capacidade. Com qualquer um deles, você está nas mesmas mãos.' ) ); ?></p>
    </div>
    <div class="uro-docs__grid">
      <article class="uro-doc uro-reveal" data-d="1">
        <?php echo uro_img_tag( $lucas, 'uro-doc__img' ); ?>
        <span class="uro-doc__veil" aria-hidden="true"></span>
        <div class="uro-doc__body">
          <h3><?php echo esc_html( uro_field( 'med_lucas_nome', 'Dr. Lucas Galdino' ) ); ?></h3>
          <p class="uro-doc__reg"><?php echo esc_html( uro_field( 'med_lucas_reg', 'CRM-SC 24257 · RQE 14678' ) ); ?></p>
          <p class="uro-doc__desc"><?php echo esc_html( uro_field( 'med_lucas_desc', 'Cirurgia Robótica e Endourologia. Realiza todos os procedimentos.' ) ); ?></p>
        </div>
      </article>
      <article class="uro-doc uro-reveal" data-d="2">
        <?php echo uro_img_tag( $raphael, 'uro-doc__img' ); ?>
        <span class="uro-doc__veil" aria-hidden="true"></span>
        <div class="uro-doc__body">
          <h3><?php echo esc_html( uro_field( 'med_raphael_nome', 'Dr. Raphael Lahr' ) ); ?></h3>
          <p class="uro-doc__reg"><?php echo esc_html( uro_field( 'med_raphael_reg', 'CRM-SC 15336 · RQE 12374' ) ); ?></p>
          <p class="uro-doc__desc"><?php echo esc_html( uro_field( 'med_raphael_desc', 'Urologia e Cirurgia Robótica. Realiza todos os procedimentos.' ) ); ?></p>
        </div>
      </article>
    </div>
  </div>
</section>
