<?php
/** Página não encontrada (404): explica o erro e leva o visitante de volta. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$u_trat = get_post_type_archive_link( 'servico' ) ?: home_url( '/tratamentos/' );
?>
<main id="main" class="site-main">
  <section class="uro-404">
    <div class="uro-container">
      <p class="uro-404__num" aria-hidden="true">404</p>
      <p class="uro-eyebrow uro-reveal">Página não encontrada</p>
      <h1 class="uro-reveal" data-d="1">Este endereço não existe<br><span>ou foi movido.</span></h1>
      <p class="uro-404__txt uro-reveal" data-d="2">Pode ser um link antigo ou um erro de digitação. Vamos te levar de volta ao início.</p>
      <div class="uro-404__cta uro-reveal" data-d="3">
        <a class="uro-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ir para a Home</a>
        <a class="uro-btn uro-btn--ghost" href="<?php echo esc_url( $u_trat ); ?>">Ver tratamentos</a>
      </div>
      <p class="uro-404__links uro-reveal" data-d="3">
        Ou vá direto para
        <a href="<?php echo esc_url( home_url( '/especialistas/' ) ); ?>">Especialistas</a> ·
        <a href="<?php echo esc_url( home_url( '/contato/' ) ); ?>">Contato</a>
      </p>
    </div>
  </section>
</main>
<?php get_footer();
