<?php
/**
 * Template Name: Médico (Quem Sou)
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
  get_template_part( 'template-parts/banner' );

  $reg      = uro_field( 'medico_reg', '' );
  $frase    = uro_field( 'medico_frase', '' );
  $intro_t  = uro_field( 'intro_titulo', '' );
  $intro_x  = uro_field( 'intro_texto', '' );
  $areas    = uro_rows( 'medico_areas' );
  $areas_t  = uro_field( 'medico_areas_titulo', 'O que conduzo' );
  $pes_t    = uro_field( 'medico_pessoal_titulo', '' );
  $pes_x    = uro_field( 'medico_pessoal_texto', '' );
  $steps    = uro_rows( 'sec_steps' );
  // Enquanto não houver upload, usa a mesma imagem exibida no card de Especialistas.
  $fallback = array(
      'dr-lucas-galdino' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?q=80&w=1000&auto=format&fit=crop',
      'dr-raphael-lahr'  => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?q=80&w=1000&auto=format&fit=crop',
  );
  $slug     = get_post_field( 'post_name', get_the_ID() );
  $foto     = uro_img( 'medico_foto', array(
      'url'    => $fallback[ $slug ] ?? '',
      'alt'    => get_the_title(),
      'width'  => 1000,
      'height' => 1250,
  ) );
  $contato  = home_url( '/contato/' );

  $esp = get_page_by_path( 'especialistas' );
?>
<main id="main" class="site-main uro-svcpage">

  <nav class="uro-crumbs" aria-label="Você está aqui">
    <div class="uro-container">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
      <span>/</span>
      <a href="<?php echo esc_url( $esp ? get_permalink( $esp ) : home_url( '/especialistas/' ) ); ?>">Especialistas</a>
      <span>/</span>
      <strong><?php the_title(); ?></strong>
    </div>
  </nav>

  <div class="uro-container uro-svclayout">

    <aside class="uro-secnav" data-uro-secnav>
      <p class="uro-secnav__title">Nesta página</p>
      <a href="#quem-sou" class="is-active">Quem sou</a>
      <?php if ( $steps ) : ?><a href="#trajetoria">Trajetória</a><?php endif; ?>
      <?php if ( $areas ) : ?><a href="#atuacao">O que conduzo</a><?php endif; ?>
      <?php if ( $pes_x ) : ?><a href="#pessoal">Fora do consultório</a><?php endif; ?>
      <a href="#agendar">Agendar</a>
      <div class="uro-secnav__cta">
        <p>Avaliação reservada e individualizada.</p>
        <a class="uro-btn" href="<?php echo esc_url( $contato ); ?>">Agendar avaliação</a>
      </div>
    </aside>

    <div class="uro-svcbody">

      <section id="quem-sou" class="uro-svcsec">
        <div class="uro-medhead">
          <?php if ( ! empty( $foto['url'] ) ) : ?>
            <div class="uro-medhead__media uro-reveal" data-uro-parallax="0.06">
              <?php echo uro_img_tag( $foto, 'uro-medhead__img' ); ?>
            </div>
          <?php endif; ?>
          <div class="uro-medhead__body">
            <?php if ( $reg ) : ?><p class="uro-eyebrow uro-reveal"><?php echo esc_html( $reg ); ?></p><?php endif; ?>
            <?php if ( $intro_t ) : ?>
              <h2 class="uro-h2 uro-reveal" data-d="1" style="margin:.6rem 0 1rem;"><?php echo esc_html( $intro_t ); ?></h2>
            <?php endif; ?>
            <?php if ( $frase ) : ?>
              <p class="uro-lead-big uro-reveal" data-d="2"><?php echo esc_html( $frase ); ?></p>
            <?php endif; ?>
          </div>
        </div>
        <div class="uro-prose uro-reveal" data-d="2" style="margin-top:2.2rem;">
          <?php echo wp_kses_post( $intro_x ); ?>
          <?php the_content(); ?>
        </div>
      </section>

      <?php if ( $steps ) : ?>
      <section id="trajetoria" class="uro-svcsec">
        <p class="uro-eyebrow uro-reveal"><?php echo esc_html( uro_field( 'steps_eyebrow', 'Trajetória' ) ); ?></p>
        <h2 class="uro-h2 uro-reveal" data-d="1"><?php echo esc_html( uro_field( 'steps_titulo', 'Formação e especialização' ) ); ?></h2>
        <ol class="uro-steps" data-uro-timeline>
          <?php $i = 0; foreach ( $steps as $s ) : $i++; ?>
            <li class="uro-step uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>">
              <span class="uro-step__n"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
              <div>
                <h3><?php echo esc_html( $s['titulo'] ?? '' ); ?></h3>
                <p><?php echo esc_html( $s['texto'] ?? '' ); ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
      </section>
      <?php endif; ?>

      <?php if ( $areas ) : ?>
      <section id="atuacao" class="uro-svcsec">
        <p class="uro-eyebrow uro-reveal">Áreas de atuação</p>
        <h2 class="uro-h2 uro-reveal" data-d="1"><?php echo esc_html( $areas_t ); ?></h2>
        <div class="uro-areas">
          <?php $i = 0; foreach ( $areas as $a ) : $i++;
            $slug = trim( (string) ( $a['slug'] ?? '' ) );
            $link = $slug ? home_url( '/tratamentos/' . $slug . '/' ) : '';
            $tag  = $link ? 'a' : 'span'; ?>
            <<?php echo $tag; ?> class="uro-area uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>"<?php echo $link ? ' href="' . esc_url( $link ) . '"' : ''; ?>>
              <span class="uro-area__t"><?php echo esc_html( $a['titulo'] ?? '' ); ?></span>
              <?php if ( $link ) : ?><span class="uro-area__go" aria-hidden="true">→</span><?php endif; ?>
            </<?php echo $tag; ?>>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

      <?php if ( $pes_x ) : ?>
      <section id="pessoal" class="uro-svcsec">
        <p class="uro-eyebrow uro-reveal">Fora do consultório</p>
        <?php if ( $pes_t ) : ?>
          <h2 class="uro-h2 uro-reveal" data-d="1"><?php echo esc_html( $pes_t ); ?></h2>
        <?php endif; ?>
        <div class="uro-prose uro-reveal" data-d="2"><?php echo wp_kses_post( $pes_x ); ?></div>
      </section>
      <?php endif; ?>

      <section id="agendar" class="uro-svcsec">
        <p class="uro-eyebrow uro-reveal">Próximo passo</p>
        <h2 class="uro-h2 uro-reveal" data-d="1">Fale diretamente comigo.</h2>
        <p class="uro-lead uro-reveal" data-d="2" style="margin-top:1rem;">Uma conversa reservada, sem julgamento, com a verdade na mesa — riscos, alternativas e o que é possível no seu caso.</p>
        <p class="uro-reveal" data-d="3" style="margin-top:1.6rem;">
          <a class="uro-btn" href="<?php echo esc_url( $contato ); ?>">Agendar avaliação</a>
        </p>
      </section>

    </div>
  </div>

  <?php
  $outro = $esp ? get_posts( array(
      'post_type'    => 'page',
      'post_parent'  => $esp->ID,
      'post__not_in' => array( get_the_ID() ),
      'numberposts'  => 1,
  ) ) : array();
  if ( $outro ) : $o = $outro[0]; ?>
  <section class="uro-section uro-svcgrid">
    <div class="uro-container">
      <h2 class="uro-h2 uro-reveal">O outro especialista</h2>
      <div class="uro-minidocs" style="margin-top:2rem;">
        <a class="uro-minidoc uro-reveal" href="<?php echo esc_url( get_permalink( $o ) ); ?>">
          <span class="uro-minidoc__name"><?php echo esc_html( get_the_title( $o ) ); ?></span>
          <span class="uro-minidoc__reg"><?php echo esc_html( get_post_meta( $o->ID, 'uro_medico_reg', true ) ); ?></span>
          <span class="uro-svccard__link">Conhecer →</span>
        </a>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php get_template_part( 'template-parts/secoes/band' ); ?>

</main>
<?php endwhile; get_footer();
