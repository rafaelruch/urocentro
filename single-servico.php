<?php
/** Página de um tratamento — conteúdo estruturado + efeitos de scroll. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
  get_template_part( 'template-parts/banner' );

  $oque   = uro_field( 'svc_oque', '' );
  $sinais = uro_rows( 'svc_sinais' );
  $etapas = uro_rows( 'svc_etapas', array(
      array( 'titulo' => 'Avaliação reservada', 'texto' => 'Consulta com urologista titulado: história clínica, exame e exames complementares quando necessários.' ),
      array( 'titulo' => 'Plano individualizado', 'texto' => 'Explicamos as opções com a verdade na mesa — riscos, resultados esperados e alternativas.' ),
      array( 'titulo' => 'Procedimento', 'texto' => 'Realizado por especialista, com técnica moderna, estrutura adequada e discrição total.' ),
      array( 'titulo' => 'Acompanhamento', 'texto' => 'Retornos programados até a alta, com canal aberto para dúvidas durante a recuperação.' ),
  ) );
  $benef  = uro_rows( 'svc_beneficios' );
  $recup  = uro_field( 'svc_recuperacao', '' );
  $indic  = uro_rows( 'svc_indicacoes' );
  $faq    = uro_rows( 'svc_faq' );
  $contato_url = home_url( '/contato/' );
?>
<main id="main" class="site-main uro-svcpage">

  <nav class="uro-crumbs" aria-label="Você está aqui">
    <div class="uro-container">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
      <span>/</span>
      <a href="<?php echo esc_url( get_post_type_archive_link( 'servico' ) ); ?>">Tratamentos</a>
      <span>/</span>
      <strong><?php the_title(); ?></strong>
    </div>
  </nav>

  <div class="uro-container uro-svclayout">

    <aside class="uro-secnav" data-uro-secnav>
      <p class="uro-secnav__title">Nesta página</p>
      <a href="#o-que-e" class="is-active">O que é</a>
      <?php if ( $sinais ) : ?><a href="#sinais">Sinais e sintomas</a><?php endif; ?>
      <a href="#como-tratamos">Como tratamos</a>
      <?php if ( $benef ) : ?><a href="#por-que-aqui">Por que aqui</a><?php endif; ?>
      <?php if ( $recup || $indic ) : ?><a href="#recuperacao">Recuperação</a><?php endif; ?>
      <a href="#especialistas">Quem conduz</a>
      <?php if ( $faq ) : ?><a href="#faq">Dúvidas</a><?php endif; ?>
      <div class="uro-secnav__cta">
        <p>Avaliação reservada e individualizada.</p>
        <a class="uro-btn" href="<?php echo esc_url( $contato_url ); ?>">Agendar avaliação</a>
      </div>
    </aside>

    <div class="uro-svcbody">

      <section id="o-que-e" class="uro-svcsec">
        <p class="uro-eyebrow uro-reveal">O que é</p>
        <h2 class="uro-h2 uro-reveal" data-d="1"><?php the_title(); ?></h2>
        <div class="uro-prose uro-reveal" data-d="2">
          <?php if ( $oque ) : ?><p class="uro-lead-big"><?php echo esc_html( $oque ); ?></p><?php endif; ?>
          <?php the_content(); ?>
        </div>
      </section>

      <?php if ( $sinais ) : ?>
      <section id="sinais" class="uro-svcsec">
        <p class="uro-eyebrow uro-reveal">Sinais e sintomas</p>
        <h2 class="uro-h2 uro-reveal" data-d="1">Quando procurar um especialista</h2>
        <ul class="uro-signals">
          <?php $i = 0; foreach ( $sinais as $s ) : $i++; ?>
            <li class="uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>">
              <span class="uro-signals__dot" aria-hidden="true"></span>
              <?php echo esc_html( $s['texto'] ?? '' ); ?>
            </li>
          <?php endforeach; ?>
        </ul>
        <p class="uro-note uro-reveal">Estes sinais não fecham diagnóstico. Só a avaliação médica define a causa e a conduta.</p>
      </section>
      <?php endif; ?>

      <section id="como-tratamos" class="uro-svcsec">
        <p class="uro-eyebrow uro-reveal">Como tratamos</p>
        <h2 class="uro-h2 uro-reveal" data-d="1">Do primeiro contato à alta</h2>
        <ol class="uro-steps" data-uro-timeline>
          <?php $i = 0; foreach ( $etapas as $e ) : $i++; ?>
            <li class="uro-step uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>">
              <span class="uro-step__n"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
              <div>
                <h3><?php echo esc_html( $e['titulo'] ?? '' ); ?></h3>
                <p><?php echo esc_html( $e['texto'] ?? '' ); ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
      </section>

      <?php if ( $benef ) : ?>
      <section id="por-que-aqui" class="uro-svcsec">
        <p class="uro-eyebrow uro-reveal">Por que aqui</p>
        <h2 class="uro-h2 uro-reveal" data-d="1">Qualquer um aplica. Só o especialista resolve.</h2>
        <div class="uro-benefits">
          <?php $i = 0; foreach ( $benef as $b ) : $i++; ?>
            <div class="uro-benefit uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>">
              <h3><?php echo esc_html( $b['titulo'] ?? '' ); ?></h3>
              <p><?php echo esc_html( $b['texto'] ?? '' ); ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

      <?php if ( $recup || $indic ) : ?>
      <section id="recuperacao" class="uro-svcsec">
        <p class="uro-eyebrow uro-reveal">Recuperação e indicação</p>
        <div class="uro-split">
          <?php if ( $recup ) : ?>
            <div class="uro-reveal">
              <h3 class="uro-h3">Como é a recuperação</h3>
              <p class="uro-lead" style="margin-top:1rem;"><?php echo esc_html( $recup ); ?></p>
            </div>
          <?php endif; ?>
          <?php if ( $indic ) : ?>
            <div class="uro-reveal" data-d="1">
              <h3 class="uro-h3">Indicado para</h3>
              <ul class="uro-checks">
                <?php foreach ( $indic as $ind ) : ?>
                  <li><?php echo esc_html( $ind['texto'] ?? '' ); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
        </div>
      </section>
      <?php endif; ?>

      <section id="especialistas" class="uro-svcsec">
        <p class="uro-eyebrow uro-reveal">Quem conduz</p>
        <h2 class="uro-h2 uro-reveal" data-d="1">Dois urologistas. A mesma elite.</h2>
        <div class="uro-minidocs">
          <?php
          $docs = array(
            array( 'nome' => 'Dr. Lucas Galdino', 'reg' => 'CRM-SC 24257 · RQE 14678', 'path' => 'especialistas/dr-lucas-galdino' ),
            array( 'nome' => 'Dr. Raphael Lahr', 'reg' => 'CRM-SC 15336 · RQE 12374', 'path' => 'especialistas/dr-raphael-lahr' ),
          );
          $i = 0; foreach ( $docs as $d ) : $i++;
            $pg = get_page_by_path( $d['path'] ); ?>
            <a class="uro-minidoc uro-reveal" data-d="<?php echo (int) $i; ?>" href="<?php echo esc_url( $pg ? get_permalink( $pg ) : '#' ); ?>">
              <span class="uro-minidoc__name"><?php echo esc_html( $d['nome'] ); ?></span>
              <span class="uro-minidoc__reg"><?php echo esc_html( $d['reg'] ); ?></span>
              <span class="uro-svccard__link">Conhecer →</span>
            </a>
          <?php endforeach; ?>
        </div>
      </section>

      <?php if ( $faq ) : ?>
      <section id="faq" class="uro-svcsec">
        <p class="uro-eyebrow uro-reveal">Dúvidas frequentes</p>
        <h2 class="uro-h2 uro-reveal" data-d="1">Perguntas que sempre recebemos</h2>
        <div class="uro-faq__list">
          <?php foreach ( $faq as $q ) : ?>
            <details class="uro-faq__item uro-reveal">
              <summary><?php echo esc_html( $q['pergunta'] ?? '' ); ?></summary>
              <p><?php echo esc_html( $q['resposta'] ?? '' ); ?></p>
            </details>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

    </div>
  </div>

  <?php $rel = get_posts( array( 'post_type' => 'servico', 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'orderby' => 'rand' ) );
  if ( $rel ) : ?>
  <section class="uro-section uro-svcgrid">
    <div class="uro-container">
      <h2 class="uro-h2 uro-reveal">Outros tratamentos</h2>
      <div class="uro-svcgrid__grid" style="margin-top:2rem;">
        <?php $i = 0; foreach ( $rel as $p ) : $i++; ?>
          <a class="uro-svccard uro-reveal" data-d="<?php echo (int) $i; ?>" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
            <span class="uro-svccard__tag"><?php echo esc_html( get_post_meta( $p->ID, 'uro_svc_tag', true ) ?: 'Tratamento' ); ?></span>
            <h3 class="uro-svccard__name"><?php echo esc_html( get_the_title( $p ) ); ?></h3>
            <p class="uro-svccard__desc"><?php echo esc_html( get_post_meta( $p->ID, 'uro_svc_resumo', true ) ); ?></p>
            <span class="uro-svccard__link">Saber mais →</span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="uro-band">
    <div class="uro-container uro-band__inner">
      <div class="uro-reveal">
        <h2>Dê o primeiro passo com discrição.</h2>
        <p style="margin-top:.6rem;">Avaliação reservada, sem julgamento, conduzida por especialista.</p>
      </div>
      <div class="uro-reveal" data-d="1">
        <a class="uro-btn uro-btn--navy" href="<?php echo esc_url( $contato_url ); ?>" data-uro-magnetic>Agendar avaliação</a>
      </div>
    </div>
  </section>

</main>
<?php
endwhile;
get_footer();
