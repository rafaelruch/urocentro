<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
$status = isset( $_GET['lead'] ) ? sanitize_key( $_GET['lead'] ) : '';
$priv   = home_url( '/politica-de-privacidade/' );
?>
<section class="uro-contact uro-section" id="contato">
  <div class="uro-container uro-contact__grid">
    <div class="uro-contact__info uro-reveal" id="agendar">
      <p class="uro-eyebrow"><?php echo esc_html( uro_field( 'ct_eyebrow', 'Agendamento' ) ); ?></p>
      <h2 class="uro-h2" style="margin-top:.5rem;"><?php echo esc_html( uro_field( 'ct_titulo', 'Agende sua avaliação' ) ); ?></h2>
      <p><?php echo esc_html( uro_field( 'ct_txt', 'Atendimento reservado, sem julgamento, conduzido por especialista. Preencha e nossa equipe entra em contato com discrição.' ) ); ?></p>
      <ul class="uro-contact__list">
        <?php $end = uro_field( 'ct_end', 'Jaraguá do Sul / SC · atendimento em Norte SC, Vale Europeu e Curitiba' ); ?>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 6-9 12-9 12s-9-6-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg><span><a href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode( $end ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $end ); ?></a></span></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8.1 9.6a16 16 0 0 0 6 6l1.1-1.1a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg><span><?php echo esc_html( uro_field( 'ct_fone', 'WhatsApp e telefone na avaliação' ) ); ?></span></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><span><?php echo esc_html( uro_field( 'ct_email', 'contato@urocentrojaragua.com.br' ) ); ?></span></li>
      </ul>
      <?php $mapa = uro_field( 'ct_mapa', '' ); if ( $mapa ) : ?>
        <div class="uro-contact__map" style="margin-top:20px;border-radius:16px;overflow:hidden;border:1px solid var(--line);line-height:0;">
          <iframe src="<?php echo esc_url( $mapa ); ?>" width="100%" height="280" style="border:0;display:block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Mapa — Uro Centro" aria-label="Localização da Uro Centro no Google Maps"></iframe>
        </div>
      <?php endif; ?>
    </div>

    <?php $wa_num = function_exists( 'uro_wa_numero' ) ? uro_wa_numero() : ''; ?>
    <style>
      .uro-form.is-done > .uro-field,
      .uro-form.is-done > .uro-consent,
      .uro-form.is-done > button[type="submit"],
      .uro-form.is-done > .uro-form__legal,
      .uro-form.is-done > .uro-alert,
      .uro-form.is-done > .uro-form__err { display:none !important; }
      .uro-form__done { display:none; text-align:center; padding:26px 6px 14px; }
      .uro-form.is-done .uro-form__done { display:block; }
      .uro-form__done .uro-form__doneico { width:56px; height:56px; margin:0 auto 14px; border-radius:50%; background:#EAF3EC; display:grid; place-items:center; }
      .uro-form__done .uro-form__doneico svg { width:30px; height:30px; fill:none; stroke:#1F7A3D; stroke-width:2.4; stroke-linecap:round; stroke-linejoin:round; }
      .uro-form__done h3 { font-size:1.3rem; color:#fff; margin:0 0 .5rem; }
      .uro-form__done p { color:#fff; margin:0 auto 1.3rem; max-width:38ch; }
    </style>
    <form class="uro-form uro-reveal" data-d="1" data-uro-contact method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
      <input type="hidden" name="action" value="uro_lead">
      <input type="hidden" name="origem" value="<?php echo esc_url( get_permalink() ?: home_url( '/' ) ); ?>">
      <?php wp_nonce_field( 'uro_lead_submit', 'uro_lead_nonce' ); ?>
      <div style="position:absolute;left:-9999px;" aria-hidden="true">
        <label>Não preencha<input type="text" name="uro_website" tabindex="-1" autocomplete="off"></label>
      </div>

      <div class="uro-alert uro-alert--err uro-form__err" role="alert" style="display:none;"></div>

      <div class="uro-field">
        <label for="uf-nome">Nome *</label>
        <input class="uro-input" type="text" id="uf-nome" name="nome" autocomplete="name" required>
      </div>
      <div class="uro-field">
        <label for="uf-fone">WhatsApp *</label>
        <input class="uro-input" type="tel" id="uf-fone" name="whatsapp" autocomplete="tel" required>
      </div>
      <div class="uro-field">
        <label for="uf-email">E-mail</label>
        <input class="uro-input" type="email" id="uf-email" name="email" autocomplete="email">
      </div>
      <div class="uro-field">
        <label for="uf-assunto">Como podemos ajudar?</label>
        <input class="uro-input" type="text" id="uf-assunto" name="assunto" placeholder="Ex.: avaliação, dúvida sobre um tratamento">
      </div>
      <div class="uro-field">
        <label for="uf-msg">Mensagem (opcional)</label>
        <textarea class="uro-input" id="uf-msg" name="mensagem"></textarea>
      </div>
      <div class="uro-field uro-consent">
        <label>
          <input type="checkbox" name="consentimento" value="1" required>
          <span>Autorizo o contato e o tratamento dos meus dados conforme a
            <a href="<?php echo esc_url( $priv ); ?>" target="_blank" rel="noopener">Política de Privacidade</a>.</span>
        </label>
      </div>
      <?php if ( function_exists( 'uro_turnstile_campo' ) ) { echo uro_turnstile_campo(); } ?>
      <button class="uro-btn uro-btn--navy" type="submit" style="width:100%;" data-uro-magnetic><?php echo esc_html( uro_field( 'ct_btn', 'Solicitar avaliação' ) ); ?></button>
      <p class="uro-form__legal"><?php echo esc_html( uro_field( 'ct_legal', 'Seus dados são tratados com sigilo, conforme a LGPD. Conteúdo informativo; não substitui consulta médica.' ) ); ?></p>

      <div class="uro-form__done">
        <div class="uro-form__doneico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 13 4 4L19 7"/></svg></div>
        <h3>Recebido! Obrigado. 🤍</h3>
        <p>Sua solicitação chegou até nós. Nossa equipe entra em contato com discrição, em horário comercial.</p>
        <?php if ( $wa_num ) : ?>
          <a class="uro-btn uro-btn--navy" href="https://wa.me/<?php echo esc_attr( $wa_num ); ?>" target="_blank" rel="noopener">Falar agora no WhatsApp</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</section>
