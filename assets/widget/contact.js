/* Formulário de contato via AJAX — Uro Centro. Mostra "obrigado" inline, sem sair da página. */
(function () {
  'use strict';
  var cfg = window.uroCt || {};
  var form = document.querySelector('form[data-uro-contact]');
  if (!form) { return; }

  var err = form.querySelector('.uro-form__err');
  var btn = form.querySelector('button[type="submit"]');
  var btnTxt = btn ? btn.textContent : 'Enviar';

  function showErr(m) { if (err) { err.textContent = m; err.style.display = 'block'; } }

  // Máscara de telefone brasileiro.
  var fone = form.querySelector('[name="whatsapp"]');
  function mask(v) {
    var d = (v || '').replace(/\D/g, '').slice(0, 11);
    if (!d) { return ''; }
    if (d.length <= 2) { return '(' + d; }
    if (d.length <= 6) { return '(' + d.slice(0, 2) + ') ' + d.slice(2); }
    if (d.length <= 10) { return '(' + d.slice(0, 2) + ') ' + d.slice(2, 6) + '-' + d.slice(6); }
    return '(' + d.slice(0, 2) + ') ' + d.slice(2, 7) + '-' + d.slice(7);
  }
  if (fone) { fone.addEventListener('input', function () { fone.value = mask(fone.value); }); }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (err) { err.style.display = 'none'; }

    var nome = (form.nome.value || '').trim();
    var tel  = (form.whatsapp.value || '').trim();
    var okL  = form.consentimento.checked;

    if (!nome) { showErr('Por favor, informe seu nome.'); form.nome.focus(); return; }
    if (tel.replace(/\D/g, '').length < 10) { showErr('Informe um WhatsApp válido com DDD.'); form.whatsapp.focus(); return; }
    if (!okL) { showErr('É necessário aceitar a política de privacidade para continuar.'); return; }

    if (btn) { btn.disabled = true; btn.textContent = 'Enviando…'; }

    var fd = new FormData(form);
    fd.set('action', 'uro_contact_lead');
    fd.set('nonce', cfg.nonce || '');

    fetch(cfg.ajax, { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.json().catch(function () { return { success: false }; }); })
      .then(function (res) {
        if (res && res.success) {
          try {
            if (window.fbq) { fbq('track', 'Lead'); }
            if (window.gtag && cfg.gconv) { gtag('event', 'conversion', { send_to: cfg.gconv }); }
          } catch (e) { /* rastreamento nunca bloqueia */ }
          form.classList.add('is-done');
          try { form.scrollIntoView({ block: 'center', behavior: 'smooth' }); } catch (e) {}
        } else {
          var msg = 'Não foi possível enviar. Confira os dados e tente novamente.';
          var code = res && res.data && res.data.msg;
          if (code === 'espere') { msg = 'Recebemos seu envio há pouco. Aguarde alguns instantes.'; }
          else if (code === 'consent') { msg = 'É necessário aceitar a política de privacidade.'; }
          else if (code === 'captcha') { msg = 'Falha na verificação de segurança. Recarregue a página e tente novamente.'; }
          else if (code === 'telefone') { msg = 'Informe um telefone brasileiro válido, com DDD.'; }
          else if (code === 'link' || code === 'nome') { msg = 'Não foi possível enviar. Evite links na mensagem e confira o nome.'; }
          showErr(msg);
          if (btn) { btn.disabled = false; btn.textContent = btnTxt; }
        }
      })
      .catch(function () {
        showErr('Falha de conexão. Tente novamente em instantes.');
        if (btn) { btn.disabled = false; btn.textContent = btnTxt; }
      });
  });
})();
