jQuery(function ($) {
    $('.wpcf7').each(function () {
        var $wpcf7 = $(this);
        var $form = $wpcf7.find('form');
        var $btn = $form.find('.btn-send');

        if (!$btn.length) return;

        var $span = $btn.find('span');
        var originalHTML = $span.html();

        var spinnerSVG =
            '<svg class="cf7-spinner-icon" viewBox="0 0 20 20" width="18" height="18" fill="none">' +
            '<circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="2.5" ' +
            'stroke-dasharray="45" stroke-dashoffset="0" stroke-linecap="round" />' +
            '</svg>';

        $form.on('submit', function () {
            $span.html(spinnerSVG);
            $btn.prop('disabled', true).addClass('loading');
        });

        function restoreBtn() {
            $span.html(originalHTML);
            $btn.prop('disabled', false).removeClass('loading');
        }

        $wpcf7.on('wpcf7submit wpcf7invalid wpcf7spam wpcf7mailsent wpcf7mailfailed', restoreBtn);
    });
});
