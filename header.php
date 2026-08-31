<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
$chev = '<svg class="uro-mega__chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
$u_trat    = get_post_type_archive_link( 'servico' ) ?: home_url( '/tratamentos/' );
$u_esp     = home_url( '/especialistas/' );
$u_porque  = home_url( '/por-que-a-uro-centro/' );
$u_dep     = home_url( '/depoimentos/' );
$u_contato = home_url( '/contato/' );
$menu_svc  = get_posts( array( 'post_type' => 'servico', 'posts_per_page' => 8, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script>document.documentElement.className += ' js';</script>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="uro-skip" href="#main">Pular para o conteúdo</a>
<div class="uro-progress" data-uro-progress aria-hidden="true"></div>

<div class="uro-headwrap" data-uro-header>
  <div class="uro-topbar">
    <div class="uro-container uro-topbar__inner">
      <span><?php echo esc_html( uro_opt( 'topbar_dtm', 'DT-M: Raphael Lahr V Sampaio | CRM-SC 15336' ) ); ?></span>
      <span class="uro-topbar__items">
        <a href="<?php echo esc_url( uro_opt( 'topbar_instagram', 'https://instagram.com/' ) ); ?>" rel="noopener" target="_blank">Instagram</a>
        <a href="<?php echo esc_url( $u_contato ); ?>"><?php echo esc_html( uro_opt( 'topbar_nota', 'Atendimento 100% particular' ) ); ?></a>
      </span>
    </div>
  </div>
  <header class="uro-header">
    <div class="uro-container uro-header__inner">
      <button class="uro-menu-toggle" type="button" data-uro-menu-open aria-expanded="false" aria-controls="uro-overlay">
        <span class="uro-menu-toggle__bars" aria-hidden="true"><span></span><span></span></span>
        <span class="uro-menu-toggle__txt">Menu</span>
      </button>
      <a class="uro-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Uro Centro — início">
        <?php echo uro_logo( 'branca' ); ?>
      </a>
      <a class="uro-btn uro-header__cta" href="<?php echo esc_url( $u_contato ); ?>">Agendar avaliação</a>
    </div>
  </header>
</div>

<div class="uro-mega" id="uro-overlay" data-uro-overlay aria-hidden="true">
  <button class="uro-mega__close" type="button" data-uro-menu-close aria-label="Fechar menu"><span></span><span></span></button>
  <div class="uro-mega__grid">

    <aside class="uro-mega__cats">
      <button class="uro-mega__cat is-active" type="button" data-cat="tratamentos">Tratamentos <?php echo $chev; ?></button>
      <button class="uro-mega__cat" type="button" data-cat="especialistas">Especialistas <?php echo $chev; ?></button>
      <a class="uro-mega__cat" href="<?php echo esc_url( $u_porque ); ?>" data-close>Por que a Uro Centro <?php echo $chev; ?></a>
      <a class="uro-mega__cat" href="<?php echo esc_url( $u_dep ); ?>" data-close>Depoimentos <?php echo $chev; ?></a>
      <a class="uro-mega__cat" href="<?php echo esc_url( $u_contato ); ?>" data-close>Contato <?php echo $chev; ?></a>
      <a class="uro-mega__cta uro-btn" href="<?php echo esc_url( $u_contato ); ?>" data-close>Agendar avaliação</a>
    </aside>

    <div class="uro-mega__body">
      <div class="uro-mega__panel is-active" data-panel="tratamentos">
        <p class="uro-mega__ptitle">Tratamentos</p>
        <div class="uro-mega__items">
          <?php foreach ( $menu_svc as $s ) : ?>
            <a class="uro-mega__item" href="<?php echo esc_url( get_permalink( $s ) ); ?>" data-close>
              <span class="uro-mega__iname"><?php echo esc_html( get_the_title( $s ) ); ?></span>
              <span class="uro-mega__itag"><?php echo esc_html( get_post_meta( $s->ID, 'uro_svc_tag', true ) ); ?></span>
            </a>
          <?php endforeach; ?>
        </div>
        <p style="margin-top:1.2rem;"><a class="uro-svccard__link" href="<?php echo esc_url( $u_trat ); ?>" data-close>Ver todos os tratamentos →</a></p>
      </div>

      <div class="uro-mega__panel" data-panel="especialistas">
        <p class="uro-mega__ptitle">Especialistas</p>
        <div class="uro-mega__docs">
          <a class="uro-mega__doc" href="<?php echo esc_url( get_permalink( get_page_by_path( 'especialistas/dr-lucas-galdino' ) ) ); ?>" data-close>
            <span class="uro-mega__iname">Dr. Lucas Galdino</span>
            <span class="uro-mega__itag">CRM-SC 24257 · RQE 14678</span>
          </a>
          <a class="uro-mega__doc" href="<?php echo esc_url( get_permalink( get_page_by_path( 'especialistas/dr-raphael-lahr' ) ) ); ?>" data-close>
            <span class="uro-mega__iname">Dr. Raphael Lahr</span>
            <span class="uro-mega__itag">CRM-SC 15336 · RQE 12374</span>
          </a>
        </div>
        <p style="margin-top:1.2rem;"><a class="uro-svccard__link" href="<?php echo esc_url( $u_esp ); ?>" data-close>Ver os especialistas →</a></p>
      </div>
    </div>

    <div class="uro-mega__media" aria-hidden="true">
      <span class="uro-mega__brand"><?php echo uro_logo( 'branca' ); ?></span>
    </div>
  </div>
</div>
