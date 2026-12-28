(function ($) {
  'use strict';

  $(document).on('click', '.kh-media-select', function (event) {
    event.preventDefault();
    var $button = $(this);
    var $row = $button.closest('td');
    var $input = $row.find('.kh-media-id');
    var $preview = $row.find('.kh-media-preview');
    var $clear = $row.find('.kh-media-clear');
    var $dimensions = $row.find('.kh-media-dimensions');
    var frame = wp.media({
      title: 'Choose a logo',
      button: { text: 'Use this image' },
      library: { type: 'image' },
      multiple: false
    });

    frame.on('select', function () {
      var attachment = frame.state().get('selection').first().toJSON();
      var imageUrl = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
      $input.val(attachment.id).trigger('change');
      $dimensions.text(attachment.width && attachment.height ? attachment.width + ' × ' + attachment.height + ' px' : 'Image selected');
      $preview.empty().append($('<img>', {
        src: imageUrl,
        alt: '',
        css: { display: 'block', maxWidth: '240px', maxHeight: '72px', objectFit: 'contain', marginBottom: '8px' }
      }));
      $clear.prop('disabled', false);
    });

    frame.open();
  });

  $(document).on('click', '.kh-media-clear', function (event) {
    event.preventDefault();
    var $row = $(this).closest('td');
    $row.find('.kh-media-id').val('0').trigger('change');
    $row.find('.kh-media-preview').empty();
    $row.find('.kh-media-dimensions').text('No image selected');
    $(this).prop('disabled', true);
  });
}(jQuery));
