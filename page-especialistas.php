<?php
/**
 * Template Name: Especialistas
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
  get_template_part( 'template-parts/banner' );
  $lucas   = get_page_by_path( 'especialistas/dr-lucas-galdino' );
  $raphael = get_page_by_path( 'especialistas/dr-raphael-lahr' );
  $docs = array(
    array( 'p' => $lucas,   'nome' => 'Dr. Lucas Galdino', 'reg' => 'CRM-SC 24257 · RQE 14678', 'desc' => 'Urologia e Cirurgia Robótica. Realiza todos os procedimentos.',
           'fb' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?q=80&w=1000&auto=format&fit=crop' ),
    array( 'p' => $raphael, 'nome' => 'Dr. Raphael Lahr', 'reg' => 'CRM-SC 15336 · RQE 12374', 'desc' => 'Urologia e Cirurgia Robótica. Realiza todos os procedimentos.',
           'fb' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?q=80&w=1000&auto=format&fit=crop' ),
  );
?>
<main id="main" class="site-main">

  <?php // on-dark: a seção tem fundo navy, e sem ela o .uro-h2 herda navy e some. ?>
  <section class="uro-section uro-docs on-dark">
    <div class="uro-container">
      <div class="uro-reveal uro-docs__intro">
        <p class="uro-eyebrow">Paridade total</p>
        <h2 class="uro-h2" style="margin:.5rem 0 .8rem;">Mesma especialização, mesma capacidade.</h2>
        <p class="uro-lead">Não existe “o da robótica” e “o da estética”: são dois especialistas completos. Com qualquer um deles, você está nas mesmas mãos de elite.</p>
      </div>
      <div class="uro-docs__grid">
        <?php $i = 0; foreach ( $docs as $d ) : $i++;
          // Usa a foto do próprio perfil do médico; cai na imagem padrão se ainda não houver upload.
          $fb  = array( 'url' => $d['fb'], 'alt' => $d['nome'], 'width' => 1000, 'height' => 1250 );
          $img = $d['p'] ? uro_img( 'medico_foto', $fb, $d['p']->ID ) : uro_img_from_id( 0, $fb );
          $url = $d['p'] ? get_permalink( $d['p'] ) : '#'; ?>
          <a class="uro-doc uro-reveal" data-d="<?php echo (int) $i; ?>" href="<?php echo esc_url( $url ); ?>">
            <?php echo uro_img_tag( $img, 'uro-doc__img' ); ?>
            <span class="uro-doc__veil" aria-hidden="true"></span>
            <div class="uro-doc__body">
              <h3><?php echo esc_html( $d['nome'] ); ?></h3>
              <p class="uro-doc__reg"><?php echo esc_html( $d['reg'] ); ?></p>
              <p class="uro-doc__desc"><?php echo esc_html( $d['desc'] ); ?></p>
              <span class="uro-svccard__link" style="color:#fff;margin-top:.8rem;display:inline-block;">Conhecer →</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php // Sem manifesto aqui: a frase já abre a página "Por que a Uro Centro". ?>
  <?php get_template_part( 'template-parts/secoes/checks' ); ?>
  <?php get_template_part( 'template-parts/secoes/stats' ); ?>
  <?php get_template_part( 'template-parts/secoes/pilares' ); ?>
  <?php get_template_part( 'template-parts/secoes/faq' ); ?>
  <?php get_template_part( 'template-parts/secoes/band' ); ?>

</main>
<?php endwhile; get_footer();
