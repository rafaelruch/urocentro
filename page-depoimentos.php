<?php
/**
 * Template Name: Depoimentos
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
  get_template_part( 'template-parts/banner' );
  $intro_t = uro_field( 'intro_titulo', '' );
  $intro_x = uro_field( 'intro_texto', '' );
?>
<main id="main" class="site-main">

  <?php if ( $intro_t || $intro_x ) : ?>
  <section class="uro-section uro-prose-sec">
    <div class="uro-container">
      <div class="uro-prose">
        <?php if ( $intro_t ) : ?><h2 class="uro-h2 uro-reveal"><?php echo esc_html( $intro_t ); ?></h2><?php endif; ?>
        <div class="uro-reveal" data-d="1"><?php echo wp_kses_post( $intro_x ); ?><?php the_content(); ?></div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php get_template_part( 'template-parts/home/depoimentos' ); ?>
  <?php get_template_part( 'template-parts/secoes/manifesto' ); ?>
  <?php get_template_part( 'template-parts/secoes/pilares' ); ?>
  <?php get_template_part( 'template-parts/secoes/stats' ); ?>
  <?php get_template_part( 'template-parts/secoes/faq' ); ?>
  <?php get_template_part( 'template-parts/secoes/band' ); ?>

</main>
<?php endwhile; get_footer();
