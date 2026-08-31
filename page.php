<?php
/** Template padrão de página: banner + intro + blocos + destaques + CTA. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
  get_template_part( 'template-parts/banner' );
  $intro_t = uro_field( 'intro_titulo', '' );
  $intro_x = uro_field( 'intro_texto', '' );
  $blocos  = uro_rows( 'blocos' );
  $dest    = uro_rows( 'destaques' );
  $cta_t   = uro_field( 'cta_titulo', '' );
?>
<main id="main" class="site-main">

  <?php if ( $intro_t || $intro_x || get_the_content() ) : ?>
  <section class="uro-section uro-prose-sec">
    <div class="uro-container"><div class="uro-prose">
      <?php if ( $intro_t ) : ?>
        <h2 class="uro-h2 uro-reveal" data-uro-splittext><?php echo esc_html( $intro_t ); ?></h2>
      <?php endif; ?>
      <div class="uro-reveal" data-d="1">
        <?php echo wp_kses_post( $intro_x ); ?>
        <?php the_content(); ?>
      </div>
    </div></div>
  </section>
  <?php endif; ?>

  <?php if ( $dest ) : ?>
  <section class="uro-section uro-pillars">
    <div class="uro-container uro-pillars__grid">
      <?php $i = 0; foreach ( $dest as $d ) : $i++; ?>
        <div class="uro-pillar uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>">
          <h3><?php echo esc_html( $d['titulo'] ?? '' ); ?></h3>
          <p><?php echo esc_html( $d['texto'] ?? '' ); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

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

  <?php if ( $cta_t ) : ?>
  <section class="uro-band">
    <div class="uro-container uro-band__inner">
      <div class="uro-reveal">
        <h2><?php echo esc_html( $cta_t ); ?></h2>
        <p style="margin-top:.6rem;"><?php echo esc_html( uro_field( 'cta_texto', '' ) ); ?></p>
      </div>
      <div class="uro-reveal" data-d="1">
        <a class="uro-btn uro-btn--navy" href="<?php echo esc_url( uro_field( 'cta_url', home_url( '/contato/' ) ) ); ?>" data-uro-magnetic>
          <?php echo esc_html( uro_field( 'cta_label', 'Agendar avaliação' ) ); ?>
        </a>
      </div>
    </div>
  </section>
  <?php endif; ?>

</main>
<?php
endwhile;
get_footer();
