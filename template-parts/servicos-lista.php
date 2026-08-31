<?php
/**
 * Listagem de tratamentos (filtros + grade + paginação).
 * Usado pelo archive do CPT e pela taxonomia area_servico — assim os dois
 * ficam idênticos e o filtro nunca cai no index.php sem estilo.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$uro_termo   = is_tax( 'area_servico' ) ? get_queried_object() : null;
$uro_arquivo = get_post_type_archive_link( 'servico' ) ?: home_url( '/tratamentos/' );
$uro_areas   = get_terms( array( 'taxonomy' => 'area_servico', 'hide_empty' => true ) );
?>
<main id="main" class="site-main">
  <section class="uro-section uro-svcgrid">
    <div class="uro-container">
      <?php if ( $uro_areas && ! is_wp_error( $uro_areas ) ) : ?>
        <div class="uro-svcfilter uro-reveal">
          <a class="uro-chip<?php echo $uro_termo ? '' : ' is-active'; ?>" href="<?php echo esc_url( $uro_arquivo ); ?>">Todos</a>
          <?php foreach ( $uro_areas as $a ) :
            $ativo = ( $uro_termo && (int) $uro_termo->term_id === (int) $a->term_id ) ? ' is-active' : ''; ?>
            <a class="uro-chip<?php echo $ativo; ?>" href="<?php echo esc_url( get_term_link( $a ) ); ?>"><?php echo esc_html( $a->name ); ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ( have_posts() ) : ?>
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
      <?php else : ?>
        <p class="uro-lead">Nenhum tratamento nesta área por enquanto.
          <a href="<?php echo esc_url( $uro_arquivo ); ?>">Ver todos os tratamentos</a>.</p>
      <?php endif; ?>
    </div>
  </section>
</main>
