<?php
/**
 * Home da Uro Centro — montada por seções.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main" class="site-main">
  <?php
  get_template_part( 'template-parts/home/hero' );
  get_template_part( 'template-parts/home/cards' );
  get_template_part( 'template-parts/home/tratamentos' );
  get_template_part( 'template-parts/home/pilares' );
  get_template_part( 'template-parts/home/experiencia' );
  get_template_part( 'template-parts/home/stats' );
  get_template_part( 'template-parts/home/band' );
  get_template_part( 'template-parts/home/medicos' );
  get_template_part( 'template-parts/home/depoimentos' );
  get_template_part( 'template-parts/home/contato' );
  ?>
</main>
<?php
get_footer();
