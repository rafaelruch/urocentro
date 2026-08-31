<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
// Tratamentos em destaque. Editáveis em Home → "Tratamentos em destaque".
$itens = uro_rows( 'home_tratamentos', array(
  array( 'titulo' => 'Cirurgia Robótica',        'texto' => 'Próstata, rim e bexiga com precisão.' ),
  array( 'titulo' => 'Vasectomia & Postectomia', 'texto' => 'Seguras, rápidas e reservadas.' ),
  array( 'titulo' => 'Estética Íntima',          'texto' => 'Conduzida por urologista.' ),
  array( 'titulo' => 'HoLEP',                    'texto' => 'Próstata aumentada, sem corte.' ),
  array( 'titulo' => 'Cálculo Renal',            'texto' => 'Tratamento minimamente invasivo.' ),
  array( 'titulo' => 'Incontinência Urinária',   'texto' => 'Liberdade e qualidade de vida.' ),
) );

// Resolve o link do card: slug informado > casamento pelo nome > listagem.
$uro_arquivo_trat = get_post_type_archive_link( 'servico' ) ?: home_url( '/tratamentos/' );
$uro_link_trat = function ( $slug, $titulo ) use ( $uro_arquivo_trat ) {
  $slug = sanitize_title( $slug );
  if ( ! $slug && $titulo ) { $slug = sanitize_title( $titulo ); }
  if ( $slug ) {
    $svc = get_page_by_path( $slug, OBJECT, 'servico' );
    if ( $svc ) { return get_permalink( $svc ); }
  }
  return $uro_arquivo_trat;
};
?>
<section class="uro-treat uro-section on-dark" id="tratamentos">
  <div class="uro-container">
    <div class="uro-treat__head">
      <div class="uro-reveal">
        <p class="uro-eyebrow">Tratamentos em destaque</p>
        <h2 class="uro-h2" style="margin-top:.5rem;"><?php echo esc_html( uro_field( 'tr_titulo', 'O que conduzimos com excelência' ) ); ?></h2>
      </div>
      <a class="uro-btn uro-btn--ghost uro-reveal" href="<?php echo esc_url( $uro_arquivo_trat ); ?>">Ver todos</a>
    </div>
    <div class="uro-treat__grid">
      <?php $i = 0; foreach ( $itens as $it ) : $i++; ?>
        <a class="uro-treat__item uro-reveal" data-d="<?php echo (int) min( $i, 3 ); ?>" href="<?php echo esc_url( $uro_link_trat( $it['slug'] ?? '', $it['titulo'] ?? '' ) ); ?>">
          <span class="uro-treat__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
          <div>
            <h3 class="uro-treat__name"><?php echo esc_html( $it['titulo'] ?? '' ); ?></h3>
            <p><?php echo esc_html( $it['texto'] ?? '' ); ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
