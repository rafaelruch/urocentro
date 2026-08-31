<?php if ( ! defined( 'ABSPATH' ) ) { exit; }

// Slides do hero. Usa galeria ACF "hero_slides" se existir; senão, fallback.
$slides = array();
if ( function_exists( 'get_field' ) ) {
  $g = get_field( 'hero_slides', get_the_ID() );
  if ( is_array( $g ) ) {
    foreach ( $g as $im ) {
      if ( ! empty( $im['url'] ) ) {
        $slides[] = array(
          'url'    => $im['url'],
          'alt'    => $im['alt'] ?: 'Uro Centro',
          'width'  => $im['width'] ?? 2000,
          'height' => $im['height'] ?? 1333,
        );
      }
    }
  }
}
if ( empty( $slides ) ) {
  $slides = array(
    array( 'url' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?q=80&w=2000&auto=format&fit=crop', 'alt' => 'Equipe médica em ambiente clínico premium', 'width' => 2000, 'height' => 1333 ),
    array( 'url' => 'https://images.unsplash.com/photo-1666214280557-f1b5022eb634?q=80&w=2000&auto=format&fit=crop', 'alt' => 'Cirurgia de precisão conduzida por especialista', 'width' => 2000, 'height' => 1333 ),
    array( 'url' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?q=80&w=2000&auto=format&fit=crop', 'alt' => 'Consulta urológica reservada e acolhedora', 'width' => 2000, 'height' => 1333 ),
  );
}
?>
<section class="uro-hero" id="topo">
  <div class="uro-hero__media">
    <div class="uro-hero__slides" data-uro-slides>
      <?php foreach ( $slides as $idx => $s ) :
        $active  = 0 === $idx ? ' is-active' : '';
        $loading = 0 === $idx ? 'eager' : 'lazy';
      ?>
        <div class="uro-hero__slide<?php echo $active; ?>">
          <?php echo uro_img_tag( $s, 'uro-hero__img', $loading ); ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="uro-hero__overlay" aria-hidden="true"></div>
  </div>
  <div class="uro-container uro-hero__inner">
    <p class="uro-eyebrow uro-reveal"><?php echo esc_html( uro_field( 'hero_eyebrow', 'Urologia · Saúde Íntima · Longevidade' ) ); ?></p>
    <h1 class="uro-hero__title uro-reveal" data-d="1"><?php echo wp_kses_post( uro_field( 'hero_titulo', 'Qualquer um aplica.<br><span>Só o especialista resolve.</span>' ) ); ?></h1>
    <p class="uro-hero__sub uro-reveal" data-d="2"><?php echo esc_html( uro_field( 'hero_sub', 'Medicina exclusiva para quem exige o melhor. Cirurgia robótica, saúde íntima e qualidade de vida — conduzidas por especialistas que respondem por cada resultado.' ) ); ?></p>
    <div class="uro-hero__cta uro-reveal" data-d="3">
      <a class="uro-btn" href="#agendar"><?php echo esc_html( uro_field( 'hero_cta', 'Agendar avaliação' ) ); ?></a>
      <a class="uro-btn uro-btn--ghost" href="#tratamentos">Ver tratamentos</a>
    </div>
    <div class="uro-hero__trust uro-reveal" data-d="3">
      <div><b><?php echo esc_html( uro_field( 'hero_t1_n', 'Robótica' ) ); ?></b><span><?php echo esc_html( uro_field( 'hero_t1_l', 'cirurgia de referência' ) ); ?></span></div>
      <div><b><?php echo esc_html( uro_field( 'hero_t2_n', '2' ) ); ?></b><span><?php echo esc_html( uro_field( 'hero_t2_l', 'especialistas titulados' ) ); ?></span></div>
      <div><b><?php echo esc_html( uro_field( 'hero_t3_n', '100%' ) ); ?></b><span><?php echo esc_html( uro_field( 'hero_t3_l', 'atendimento particular' ) ); ?></span></div>
    </div>
  </div>
</section>
