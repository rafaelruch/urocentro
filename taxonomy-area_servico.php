<?php
/** Tratamentos filtrados por área (taxonomia area_servico). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$termo = get_queried_object();
$hero  = uro_opt_img( 'trat_hero', array(
  'url'    => 'https://images.unsplash.com/photo-1666214280391-8ff5bd3c0bf0?q=80&w=2000&auto=format&fit=crop',
  'alt'    => 'Tratamentos Uro Centro', 'width' => 2000, 'height' => 1333,
) );
$sub = ( $termo && ! empty( $termo->description ) )
  ? $termo->description
  : uro_opt( 'trat_sub', 'Da cirurgia robótica à saúde íntima — cada tratamento conduzido por urologista titulado, com discrição absoluta.' );
?>
<section class="uro-hero uro-hero--page" id="topo">
  <div class="uro-hero__media">
    <div class="uro-hero__slides" data-uro-slides>
      <div class="uro-hero__slide is-active">
        <?php echo uro_img_tag( $hero, 'uro-hero__img', 'eager' ); ?>
      </div>
    </div>
    <div class="uro-hero__overlay" aria-hidden="true"></div>
  </div>
  <div class="uro-container uro-hero__inner">
    <p class="uro-eyebrow uro-reveal"><?php echo esc_html( uro_opt( 'trat_eyebrow', 'Tratamentos' ) ); ?></p>
    <h1 class="uro-hero__title uro-reveal" data-d="1"><?php echo esc_html( $termo ? $termo->name : 'Tratamentos' ); ?></h1>
    <p class="uro-hero__sub uro-reveal" data-d="2"><?php echo esc_html( $sub ); ?></p>
  </div>
</section>

<?php get_template_part( 'template-parts/servicos-lista' ); ?>

<?php get_footer();
