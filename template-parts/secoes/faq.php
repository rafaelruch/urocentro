<?php
/** Dúvidas frequentes em <details> acessível. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$rows = uro_rows( 'sec_faq' );
if ( ! $rows ) { return; }
$titulo = uro_field( 'faq_titulo', 'Perguntas que sempre recebemos' );
?>
<section id="duvidas" class="uro-section uro-secblock">
  <div class="uro-container">
    <div class="uro-secblock__head">
      <p class="uro-eyebrow uro-reveal">Dúvidas frequentes</p>
      <h2 class="uro-h2 uro-reveal" data-d="1"><?php echo esc_html( $titulo ); ?></h2>
    </div>
    <div class="uro-faq__list">
      <?php foreach ( $rows as $r ) : ?>
        <details class="uro-faq__item uro-reveal">
          <summary><?php echo esc_html( $r['pergunta'] ?? '' ); ?></summary>
          <p><?php echo esc_html( $r['resposta'] ?? '' ); ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
