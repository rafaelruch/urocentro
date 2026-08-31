<?php
/**
 * Template Name: Contato
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
  get_template_part( 'template-parts/banner' );
?>
<main id="main" class="site-main">

  <?php get_template_part( 'template-parts/home/contato' ); ?>
  <?php get_template_part( 'template-parts/secoes/steps' ); ?>
  <?php get_template_part( 'template-parts/secoes/pilares' ); ?>
  <?php get_template_part( 'template-parts/secoes/faq' ); ?>

</main>
<?php endwhile; get_footer();
