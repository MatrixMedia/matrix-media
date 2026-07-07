(function($) {
    'use strict';

    var file_frame;
    var prefix  = '#' + themeTaxonomyThumbnail.taxonomy + '_thumbnail';
    var idField = prefix + '_id';

    $(document).on('click', '.upload_image_button', function(event) {
        event.preventDefault();

        if (file_frame) {
            file_frame.open();
            return;
        }

        file_frame = wp.media({
            title: themeTaxonomyThumbnail.frameTitle,
            button: {
                text: themeTaxonomyThumbnail.frameButton
            },
            multiple: false
        });

        file_frame.on('select', function() {
            var attachment = file_frame.state().get('selection').first().toJSON();
            var attachment_thumbnail = attachment.sizes.thumbnail || attachment.sizes.full;

            $(idField).val(attachment.id);
            $(prefix).find('img').attr('src', attachment_thumbnail.url);
            $('.remove_image_button').show();
        });

        file_frame.open();
    });

    $(document).on('click', '.remove_image_button', function() {
        $(prefix).find('img').attr('src', themeTaxonomyThumbnail.placeholder);
        $(idField).val('');
        $('.remove_image_button').hide();
        return false;
    });

    $(document).ajaxComplete(function(event, request, options) {
        if (request && 4 === request.readyState && 200 === request.status
            && options.data && 0 <= options.data.indexOf('action=add-tag')) {

            var res = wpAjax.parseAjaxResponse(request.responseXML, 'ajax-response');
            if (!res || res.errors) {
                return;
            }

            $(prefix).find('img').attr('src', themeTaxonomyThumbnail.placeholder);
            $(idField).val('');
            $('.remove_image_button').hide();
        }
    });

})(jQuery);
