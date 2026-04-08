jQuery(document).ready(function ($) {
    if ($('.upload_image_button').length > 0) {
        $('.upload_image_button').click(function (e) {
            e.preventDefault();
            var targetInput = $(this).data('target');
            var custom_uploader = wp.media({
                title: 'Select Image',
                button: { text: 'Use this Image' },
                multiple: false
            }).on('select', function () {
                var attachment = custom_uploader.state().get('selection').first().toJSON();
                $(targetInput).val(attachment.url);
            }).open();
        });
    }

    // Handle Unlock Menu
    $('#unlockMenuBtn').on('click', function(e) {
        e.preventDefault();
        if (confirm('Això desbloquejarà el menú d\'aquest esdeveniment per a canvis. N\'estàs segur?')) {
            var $btn = $(this);
            $btn.prop('disabled', true).text('Desbloquejant...');

            // The post ID is usually available globally in the edit screen from wp localize, 
            // but let's grab it securely from the hidden input #post_ID
            var post_id = $('#post_ID').val();
            // The nonce created in the meta box is wedding_script_admin_nonce
            var nonce = $('#wedding_script_admin_nonce').val();

            $.post(ajaxurl, {
                action: 'unlock_menu',
                post_id: post_id,
                nonce: nonce
            }, function(response) {
                if (response.success) {
                    alert('Menú desbloquejat! La pàgina es recarregarà.');
                    location.reload();
                } else {
                    alert('Error: ' + response.data.message);
                    $btn.prop('disabled', false).text('Unlock Menu');
                }
            }).fail(function() {
                alert('Connection error');
                $btn.prop('disabled', false).text('Unlock Menu');
            });
        }
    });
});
