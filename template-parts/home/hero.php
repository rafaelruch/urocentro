<?php if ( ! defined( 'ABSPATH' ) ) { exit; }

// Vídeo de fundo (quando preenchido, substitui os slides de imagem).
$hero_mp4    = uro_file_url( 'hero_video' );
$hero_webm   = uro_file_url( 'hero_video_webm' );
$hero_poster = uro_img( 'hero_video_poster', array() );
$tem_video   = ( $hero_mp4 || $hero_webm );

// Slides de imagem: repeater "hero_slides" > fallback provisório.
$slides = array();
foreach ( uro_rows( 'hero_slides' ) as $row ) {
  $img = uro_img_from_id( $row['img'] ?? 0, array() );
  if ( ! empty( $img['url'] ) ) {
    if ( ! empty( $row['alt'] ) ) { $img['alt'] = $row['alt']; }
    $slides[] = $img;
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
      <?php if ( $tem_video ) : ?>
        <div class="uro-hero__slide is-active">
          <video class="uro-hero__img" autoplay muted loop playsinline preload="metadata" aria-hidden="true"
            <?php if ( ! empty( $hero_poster['url'] ) ) : ?>poster="<?php echo esc_url( $hero_poster['url'] ); ?>"<?php endif; ?>>
            <?php if ( $hero_webm ) : ?><source src="<?php echo esc_url( $hero_webm ); ?>" type="video/webm"><?php endif; ?>
            <?php if ( $hero_mp4 ) : ?><source src="<?php echo esc_url( $hero_mp4 ); ?>" type="video/mp4"><?php endif; ?>
          </video>
        </div>
      <?php else : ?>
        <?php foreach ( $slides as $idx => $s ) :
          $active  = 0 === $idx ? ' is-active' : '';
          $loading = 0 === $idx ? 'eager' : 'lazy';
        ?>
          <div class="uro-hero__slide<?php echo $active; ?>">
            <?php echo uro_img_tag( $s, 'uro-hero__img', $loading ); ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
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
        <?php
        // Selo sem número e sem legenda simplesmente não aparece.
        $uro_selos = array(
          array( uro_field( 'hero_t1_n', 'Robótica' ), uro_field( 'hero_t1_l', 'cirurgia de referência' ) ),
          array( uro_field( 'hero_t2_n', '2' ),        uro_field( 'hero_t2_l', 'especialistas titulados' ) ),
          array( uro_field( 'hero_t3_n', '' ),         uro_field( 'hero_t3_l', '' ) ),
        );
        foreach ( $uro_selos as $uro_selo ) :
          if ( '' === trim( (string) $uro_selo[0] ) && '' === trim( (string) $uro_selo[1] ) ) { continue; }
        ?>
          <div><b><?php echo esc_html( $uro_selo[0] ); ?></b><span><?php echo esc_html( $uro_selo[1] ); ?></span></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php if ( $tem_video ) : ?>
<script>
(function(){var v=document.querySelector('.uro-hero video');if(!v){return;}
try{if(window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches){v.removeAttribute('autoplay');v.pause();}}catch(e){}})();
</script>
<?php endif; ?>
