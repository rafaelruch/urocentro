/* Campos personalizados: seletor de imagem + repetidores. */
(function ($) {
  'use strict';

  // ---- Imagem (wp.media)
  $(document).on('click', '[data-uro-img-pick]', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('[data-uro-img]');
    var frame = wp.media({ title: 'Selecionar imagem', multiple: false, library: { type: 'image' } });
    frame.on('select', function () {
      var att = frame.state().get('selection').first().toJSON();
      var url = (att.sizes && att.sizes.medium) ? att.sizes.medium.url : att.url;
      $wrap.find('[data-uro-img-input]').val(att.id);
      $wrap.find('[data-uro-img-prev]').html('<img src="' + url + '" alt="">');
    });
    frame.open();
  });

  $(document).on('click', '[data-uro-img-clear]', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('[data-uro-img]');
    $wrap.find('[data-uro-img-input]').val('');
    $wrap.find('[data-uro-img-prev]').empty();
  });

  // ---- Repetidor
  $(document).on('click', '[data-uro-rep-add]', function (e) {
    e.preventDefault();
    var $rep = $(this).closest('[data-uro-rep]');
    var $rows = $rep.find('[data-uro-rep-rows]').first();
    var tpl = $rep.find('[data-uro-rep-tpl]').first().html();
    var index = $rows.children('[data-uro-rep-row]').length;
    // índice único para não sobrescrever linhas existentes
    var stamp = index;
    while ($rows.find('[name*="[' + stamp + ']["]').length) { stamp++; }
    $rows.append(tpl.split('__i__').join(stamp));
  });

  $(document).on('click', '[data-uro-rep-del]', function (e) {
    e.preventDefault();
    if (!window.confirm('Remover este item?')) { return; }
    $(this).closest('[data-uro-rep-row]').remove();
  });
})(jQuery);
