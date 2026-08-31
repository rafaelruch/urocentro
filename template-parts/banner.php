<?php
/**
 * Módulo de Banner reutilizável (topo das páginas internas).
 * Campos: banner_eyebrow, banner_titulo, banner_sub, banner_cta_label, banner_cta_url, banner_slides[].
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$eyebrow = uro_field( 'banner_eyebrow', '' );
$titulo  = uro_field( 'banner_titulo', get_the_title() );
$sub     = uro_field( 'banner_sub', '' );
$cta_lbl = uro_field( 'banner_cta_label', 'Agendar avaliação' );
$cta_url = uro_field( 'banner_cta_url', home_url( '/contato/' ) );

// Slides: repeater > imagem destacada > fallback.
$slides = array();
foreach ( uro_rows( 'banner_slides' ) as $row ) {
    $img = uro_img_from_id( $row['img'] ?? 0, array() );
    if ( ! empty( $img['url'] ) ) {
        if ( ! empty( $row['alt'] ) ) { $img['alt'] = $row['alt']; }
        $slides[] = $img;
    }
}
if ( ! $slides && has_post_thumbnail() ) {
    $tid = get_post_thumbnail_id();
    $slides[] = uro_img_from_id( $tid, array() );
}
if ( ! $slides ) {
    $slides[] = array(
        'url'    => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?q=80&w=2000&auto=format&fit=crop',
        'alt'    => get_the_title(),
        'width'  => 2000, 'height' => 1333,
    );
}
?>
<section class="uro-hero uro-hero--page" id="topo">
  <div class="uro-hero__media">
    <div class="uro-hero__slides" data-uro-slides>
      <?php foreach ( $slides as $i => $s ) : ?>
        <div class="uro-hero__slide<?php echo 0 === $i ? ' is-active' : ''; ?>">
          <?php echo uro_img_tag( $s, 'uro-hero__img', 0 === $i ? 'eager' : 'lazy' ); ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="uro-hero__overlay" aria-hidden="true"></div>
  </div>
  <div class="uro-container uro-hero__inner">
    <?php if ( $eyebrow ) : ?>
      <p class="uro-eyebrow uro-reveal"><?php echo esc_html( $eyebrow ); ?></p>
    <?php endif; ?>
    <h1 class="uro-hero__title uro-reveal" data-d="1"><?php echo wp_kses_post( $titulo ); ?></h1>
    <?php if ( $sub ) : ?>
      <p class="uro-hero__sub uro-reveal" data-d="2"><?php echo esc_html( $sub ); ?></p>
    <?php endif; ?>
    <?php if ( $cta_lbl ) : ?>
      <div class="uro-hero__cta uro-reveal" data-d="3">
        <a class="uro-btn" href="<?php echo esc_url( $cta_url ); ?>" data-uro-magnetic><?php echo esc_html( $cta_lbl ); ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>
