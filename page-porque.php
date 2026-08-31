<?php
/**
 * Template Name: Por que a Uro Centro
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
  get_template_part( 'template-parts/banner' );
  $intro_t = uro_field( 'intro_titulo', '' );
  $intro_x = uro_field( 'intro_texto', '' );
  $blocos  = uro_rows( 'blocos' );
?>
<main id="main" class="site-main">

  <?php if ( $intro_t || $intro_x ) : ?>
  <section class="uro-section uro-prose-sec">
    <div class="uro-container">
      <div class="uro-prose">
        <?php if ( $intro_t ) : ?>
          <h2 class="uro-h2 uro-reveal"><?php echo esc_html( $intro_t ); ?></h2>
        <?php endif; ?>
        <div class="uro-reveal" data-d="1">
          <?php echo wp_kses_post( $intro_x ); ?>
          <?php the_content(); ?>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php get_template_part( 'template-parts/secoes/manifesto' ); ?>
  <?php get_template_part( 'template-parts/secoes/pilares' ); ?>
  <?php get_template_part( 'template-parts/secoes/contraste' ); ?>

  <?php foreach ( $blocos as $n => $b ) :
      $img = uro_img_from_id( $b['img'] ?? 0, array() ); ?>
    <section class="uro-section uro-exp<?php echo $n % 2 ? ' uro-exp--alt' : ''; ?>">
      <div class="uro-container uro-exp__grid<?php echo $n % 2 ? ' uro-exp__grid--rev' : ''; ?>">
        <div class="uro-reveal">
          <h2 class="uro-h2"><?php echo esc_html( $b['titulo'] ?? '' ); ?></h2>
          <p class="uro-lead" style="margin-top:1rem;"><?php echo esc_html( $b['texto'] ?? '' ); ?></p>
        </div>
        <?php if ( ! empty( $img['url'] ) ) : ?>
          <div class="uro-exp__media uro-reveal" data-d="1"><?php echo uro_img_tag( $img ); ?></div>
        <?php endif; ?>
      </div>
    </section>
  <?php endforeach; ?>

  <?php get_template_part( 'template-parts/secoes/steps' ); ?>
  <?php get_template_part( 'template-parts/secoes/stats' ); ?>
  <?php get_template_part( 'template-parts/secoes/faq' ); ?>
  <?php get_template_part( 'template-parts/secoes/band' ); ?>

</main>
<?php endwhile; get_footer();
