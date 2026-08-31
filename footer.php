<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<footer class="uro-footer">
  <div class="uro-container uro-footer__grid">
    <div class="uro-footer__brand">
      <?php echo uro_logo( 'branca' ); ?>
      <p>Centro de Urologia Avançada. Saúde íntima, confiança, longevidade e qualidade de vida — para quem exige o melhor.</p>
      <p class="uro-footer__legalinfo">
        Urocentro Jaraguá do Sul<br>
        CNPJ: 22.244.940/0001-69<br>
        CRM PJ: 4779
      </p>
    </div>
    <div class="uro-footer__col">
      <h4>Navegação</h4>
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
      <a href="<?php echo esc_url( get_post_type_archive_link( 'servico' ) ?: home_url( '/tratamentos/' ) ); ?>">Tratamentos</a>
      <a href="<?php echo esc_url( home_url( '/especialistas/' ) ); ?>">Especialistas</a>
      <a href="<?php echo esc_url( home_url( '/por-que-a-uro-centro/' ) ); ?>">Por que a Uro Centro</a>
      <a href="<?php echo esc_url( home_url( '/depoimentos/' ) ); ?>">Depoimentos</a>
      <a href="<?php echo esc_url( home_url( '/contato/' ) ); ?>">Contato</a>
    </div>
    <div class="uro-footer__col">
      <h4>Especialistas</h4>
      <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'especialistas/dr-lucas-galdino' ) ) ); ?>">Dr. Lucas Galdino<br><span style="opacity:.7;">CRM-SC 24257 · RQE 14678</span></a>
      <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'especialistas/dr-raphael-lahr' ) ) ); ?>">Dr. Raphael Lahr<br><span style="opacity:.7;">CRM-SC 15336 · RQE 12374</span></a>
      <p style="margin-top:1rem;">Jaraguá do Sul / SC<br>Norte SC · Vale Europeu · Curitiba</p>
    </div>
  </div>
  <div class="uro-container uro-footer__legal">
    <p>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> Uro Centro. Conteúdo informativo; não substitui consulta médica.</p>
    <p><a href="<?php echo esc_url( home_url( '/politica-de-privacidade/' ) ); ?>">Política de Privacidade (LGPD)</a></p>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
