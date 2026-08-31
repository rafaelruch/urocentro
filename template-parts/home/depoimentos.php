<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
$g_url = uro_field( 'dep_google_url', 'https://share.google/2VZoFZEqpsiG5yxqU' );

// Avaliações. Usa repeater ACF "dep_reviews" se existir; senão, exemplos editáveis.
$deps = array();
if ( function_exists( 'get_field' ) ) {
  $r = get_field( 'dep_reviews', get_the_ID() );
  if ( is_array( $r ) ) {
    foreach ( $r as $it ) {
      if ( ! empty( $it['texto'] ) ) {
        $deps[] = array( 'q' => $it['texto'], 'w' => $it['autor'] ?? 'Paciente' );
      }
    }
  }
}
if ( empty( $deps ) ) {
  $deps = array(
    array( 'q' => 'Atendimento impecável e discreto do início ao fim. Pela primeira vez me senti realmente seguro com a decisão.', 'w' => 'Paciente · Jaraguá do Sul' ),
    array( 'q' => 'Voltei a viajar e dormir tranquila. Achei que não tinha solução — e tinha, sem cirurgia agressiva.', 'w' => 'Paciente · Blumenau' ),
    array( 'q' => 'Profissionalismo de outro nível. Explicaram tudo com a verdade na mesa, sem promessas vazias.', 'w' => 'Paciente · Curitiba' ),
    array( 'q' => 'Ambiente acolhedor e muito reservado. Fui tratado com respeito e atenção do começo ao fim.', 'w' => 'Paciente · Joinville' ),
    array( 'q' => 'Explicação clara, sem enrolação. Saí da consulta entendendo exatamente o meu caso e os próximos passos.', 'w' => 'Paciente · Pomerode' ),
    array( 'q' => 'Equipe atenciosa e pontual. Recomendo a todos que buscam um cuidado sério e de confiança.', 'w' => 'Paciente · Guaramirim' ),
  );
}
// Logo "G" do Google (4 cores) — uso nominativo, indica a origem das avaliações.
$gmark = '<svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="#4285F4" d="M22.5 12.2c0-.7-.1-1.4-.2-2H12v3.9h5.9a5 5 0 0 1-2.2 3.3v2.7h3.5c2-1.9 3.3-4.7 3.3-7.9z"/><path fill="#34A853" d="M12 23c3 0 5.5-1 7.3-2.7l-3.5-2.7c-1 .7-2.3 1.1-3.8 1.1-2.9 0-5.4-2-6.3-4.6H2.1v2.8A11 11 0 0 0 12 23z"/><path fill="#FBBC05" d="M5.7 14.1a6.6 6.6 0 0 1 0-4.2V7.1H2.1a11 11 0 0 0 0 9.8l3.6-2.8z"/><path fill="#EA4335" d="M12 5.4c1.6 0 3 .6 4.2 1.6l3.1-3.1A11 11 0 0 0 2.1 7.1l3.6 2.8C6.6 7.4 9 5.4 12 5.4z"/></svg>';
?>
<section class="uro-tst uro-section on-dark" id="depoimentos">
  <div class="uro-container">
    <div class="uro-tst__top uro-reveal">
      <div>
        <p class="uro-eyebrow">Depoimentos</p>
        <h2 class="uro-h2" style="margin-top:.5rem;"><?php echo esc_html( uro_field( 'dep_titulo', 'A confiança de quem já passou por aqui' ) ); ?></h2>
      </div>
      <div class="uro-gcard">
        <span class="uro-gcard__logo"><?php echo $gmark; // SVG estático ?></span>
        <div class="uro-gcard__info">
          <span class="uro-gcard__rate"><b><?php echo esc_html( uro_field( 'dep_rating', '5,0' ) ); ?></b><span class="uro-gcard__stars">★★★★★</span></span>
          <span class="uro-gcard__count"><?php echo esc_html( uro_field( 'dep_count', 'avaliações no Google' ) ); ?></span>
        </div>
        <a class="uro-btn uro-btn--navy uro-gcard__cta" href="<?php echo esc_url( $g_url ); ?>" target="_blank" rel="noopener">Ver no Google</a>
      </div>
    </div>

    <div class="uro-tst__carousel" data-uro-carousel role="region" aria-label="Avaliações de pacientes">
      <div class="uro-tst__track" data-uro-track>
        <?php foreach ( $deps as $d ) : ?>
          <figure class="uro-tst__card">
            <div class="uro-tst__cardtop">
              <span class="uro-tst__stars" aria-label="5 estrelas">★★★★★</span>
              <span class="uro-tst__g"><?php echo $gmark; // SVG estático ?></span>
            </div>
            <blockquote class="uro-tst__quote">“<?php echo esc_html( $d['q'] ); ?>”</blockquote>
            <figcaption class="uro-tst__who"><?php echo esc_html( $d['w'] ); ?></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
      <div class="uro-tst__controls">
        <button class="uro-tst__nav" type="button" data-uro-prev aria-label="Avaliação anterior">‹</button>
        <button class="uro-tst__nav" type="button" data-uro-next aria-label="Próxima avaliação">›</button>
      </div>
    </div>
  </div>
</section>
