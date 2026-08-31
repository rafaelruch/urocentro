/* Botão de WhatsApp flutuante — Uro Centro. Sem dependências. */
(function () {
  'use strict';
  var cfg = window.uroWa || {};
  var root = document.querySelector('[data-uro-wa]');
  if (!root || !cfg.numero) { return; }

  var fab    = root.querySelector('.uro-wa__fab');
  var panel  = root.querySelector('.uro-wa__panel');
  var closeB = root.querySelector('.uro-wa__close');
  var form   = root.querySelector('form');
  var errBox = root.querySelector('.uro-wa__err');
  var fone   = form && form.telefone;

  function open() {
    root.classList.add('is-open');
    fab.setAttribute('aria-expanded', 'true');
    var first = form && form.querySelector('.uro-wa__input');
    if (first) { setTimeout(function () { first.focus(); }, 60); }
  }
  function close() {
    root.classList.remove('is-open');
    fab.setAttribute('aria-expanded', 'false');
  }
  function toggle() { root.classList.contains('is-open') ? close() : open(); }

  fab.addEventListener('click', toggle);
  if (closeB) { closeB.addEventListener('click', close); }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && root.classList.contains('is-open')) { close(); fab.focus(); }
  });
  document.addEventListener('click', function (e) {
    if (root.classList.contains('is-open') && !root.contains(e.target)) { close(); }
  });

  // Máscara de telefone brasileiro: (99) 99999-9999 / (99) 9999-9999
  function maskFone(v) {
    var d = (v || '').replace(/\D/g, '').slice(0, 11);
    if (d.length === 0) { return ''; }
    if (d.length <= 2) { return '(' + d; }
    if (d.length <= 6) { return '(' + d.slice(0, 2) + ') ' + d.slice(2); }
    if (d.length <= 10) { return '(' + d.slice(0, 2) + ') ' + d.slice(2, 6) + '-' + d.slice(6); }
    return '(' + d.slice(0, 2) + ') ' + d.slice(2, 7) + '-' + d.slice(7);
  }
  if (fone) {
    fone.addEventListener('input', function () { fone.value = maskFone(fone.value); });
  }

  function showErr(msg) {
    root.classList.add('has-err');
    if (errBox) { errBox.textContent = msg; }
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      root.classList.remove('has-err');

      var nome = (form.nome.value || '').trim();
      var tel  = (fone && fone.value || '').trim();
      var area = (form.area.value || '').trim();
      var okLgpd = form.consentimento.checked;
      var telDigitos = tel.replace(/\D/g, '');

      if (!nome)              { showErr('Por favor, informe seu nome.'); form.nome.focus(); return; }
      if (telDigitos.length < 10) { showErr('Informe um telefone válido com DDD.'); if (fone) { fone.focus(); } return; }
      if (!area)              { showErr('Selecione a área de interesse.'); form.area.focus(); return; }
      if (!okLgpd)            { showErr('É necessário aceitar a política de privacidade para continuar.'); return; }

      // 1) Monta a mensagem e abre o WhatsApp (dentro do gesto do usuário).
      var linhas = ['Olá! Vim pelo site da Uro Centro.', 'Nome: ' + nome, 'Telefone: ' + tel, 'Área de interesse: ' + area];
      var url = 'https://wa.me/' + cfg.numero + '?text=' + encodeURIComponent(linhas.join('\n'));
      window.open(url, '_blank', 'noopener');

      // 2) Registra o lead no painel (em segundo plano, sem travar).
      try {
        var fd = new FormData();
        fd.append('action', 'uro_wa_lead');
        fd.append('nonce', cfg.nonce || '');
        fd.append('nome', nome);
        fd.append('telefone', tel);
        fd.append('area', area);
        fd.append('consentimento', '1');
        fd.append('origem', window.location.href);
        fd.append('uro_website', (form.uro_website && form.uro_website.value) || '');
        var tok = form.querySelector('[name="cf-turnstile-response"]');
        fd.append('cf-turnstile-response', tok ? tok.value : '');
        if (navigator.sendBeacon) {
          navigator.sendBeacon(cfg.ajax, fd);
        } else {
          fetch(cfg.ajax, { method: 'POST', body: fd, keepalive: true, credentials: 'same-origin' });
        }
      } catch (err) { /* não bloqueia o paciente */ }

      // 3) Rastreamento de conversão (Lead).
      try {
        if (window.fbq) { fbq('track', 'Lead'); }
        if (window.gtag && cfg.gconv) { gtag('event', 'conversion', { send_to: cfg.gconv }); }
      } catch (err) { /* rastreamento nunca bloqueia */ }

      // 4) Estado de sucesso.
      root.classList.add('is-done');
    });
  }
})();
