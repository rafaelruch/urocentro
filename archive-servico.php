<?php
/** Listagem de Tratamentos (archive do CPT servico). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
// Topo editável em Configurações do site → Página de Tratamentos.
$hero = uro_opt_img( 'trat_hero', array(
  'url'    => 'https://images.unsplash.com/photo-1666214280391-8ff5bd3c0bf0?q=80&w=2000&auto=format&fit=crop',
  'alt'    => 'Tratamentos Uro Centro', 'width' => 2000, 'height' => 1333,
) );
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
    <h1 class="uro-hero__title uro-reveal" data-d="1"><?php echo wp_kses_post( uro_opt( 'trat_titulo', 'O que conduzimos <span>com excelência.</span>' ) ); ?></h1>
    <p class="uro-hero__sub uro-reveal" data-d="2"><?php echo esc_html( uro_opt( 'trat_sub', 'Da cirurgia robótica à saúde íntima — cada tratamento conduzido por urologista titulado, com discrição absoluta.' ) ); ?></p>
  </div>
</section>

<main id="main" class="site-main">
  <section class="uro-section uro-svcgrid">
    <div class="uro-container">
      <?php
      $areas = get_terms( array( 'taxonomy' => 'area_servico', 'hide_empty' => true ) );
      if ( $areas && ! is_wp_error( $areas ) ) : ?>
        <div class="uro-svcfilter uro-reveal">
          <a class="uro-chip is-active" href="<?php echo esc_url( get_post_type_archive_link( 'servico' ) ); ?>">Todos</a>
          <?php foreach ( $areas as $a ) : ?>
            <a class="uro-chip" href="<?php echo esc_url( get_term_link( $a ) ); ?>"><?php echo esc_html( $a->name ); ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="uro-svcgrid__grid">
        <?php $i = 0; while ( have_posts() ) : the_post(); $i++; ?>
          <a class="uro-svccard uro-reveal" data-d="<?php echo (int) min( $i % 3 + 1, 3 ); ?>" href="<?php the_permalink(); ?>">
            <span class="uro-svccard__tag"><?php echo esc_html( uro_field( 'svc_tag', 'Tratamento' ) ); ?></span>
            <h2 class="uro-svccard__name"><?php the_title(); ?></h2>
            <p class="uro-svccard__desc"><?php echo esc_html( uro_field( 'svc_resumo', get_the_excerpt() ) ); ?></p>
            <span class="uro-svccard__link">Saber mais →</span>
          </a>
        <?php endwhile; ?>
      </div>
      <div class="uro-pagination"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
    </div>
  </section>
</main>
<?php get_footer();
