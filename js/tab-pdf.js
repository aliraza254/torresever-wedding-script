/**
 * PDF Download via DOMPDF (Server-Side)
 * Works in both frontend (Tab 7) and admin (Meta Box) contexts.
 */
jQuery(document).ready(function ($) {

    $(document).on('click', '#downloadPdfBtn', function (e) {
        e.preventDefault();
        e.stopPropagation(); // Prevent bubbling to #generateSummary parent

        var btn = $(this);
        var originalHtml = btn.html();

        // Determine post_id from localized data or admin hidden field
        var postId = 0;
        if (typeof weddingAjax !== 'undefined' && weddingAjax.post_id) {
            postId = weddingAjax.post_id;
        }
        // Admin fallback: WP edit screen has #post_ID hidden input
        if (!postId) {
            var adminPostId = $('#post_ID').val();
            if (adminPostId) postId = adminPostId;
        }

        if (!postId) {
            alert('Error: No s\'ha pogut identificar el guió de casament.');
            return;
        }

        // Loading state
        btn.prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Generant PDF...'
        );

        // Check if we are in the frontend where #weddingForm exists
        if ($('#weddingForm').length > 0) {
            // Collect data and save
            var state = {};
            var confirmedMenu = null;
            var otherMenus = [];
            if (typeof weddingAjax !== 'undefined' && weddingAjax.menuLocked) {
                var checkedMenu = document.querySelector('input[name="menuTypeRadio[]"]:checked');
                if (checkedMenu) {
                    confirmedMenu = checkedMenu.value;
                    otherMenus = ['gourmet', 'essencia', 'showcooking'].filter(m => m !== confirmedMenu);
                }
            }

            $('#weddingForm').find('input, select, textarea').each(function () {
                var input = this;
                if (!input.id && !input.name) return;
                if (input.id && input.id.endsWith('-review')) return;
                
                var skip = false;
                for (var i = 0; i < otherMenus.length; i++) {
                   var m = otherMenus[i];
                   if (input.name && input.name.toLowerCase().startsWith(m.toLowerCase() + '[')) skip = true;
                   if (input.id && input.id.toLowerCase().startsWith(m.toLowerCase() + '-')) skip = true;
                   if (input.id && input.id.toLowerCase() === 'menu-' + m.toLowerCase() + '-radio') skip = true;
                   if (input.id && input.id.toLowerCase().startsWith(m.toLowerCase())) skip = true;
                }
                if (skip) return;

                var key = input.name || input.id;
                if (input.type === 'checkbox' || input.type === 'radio') {
                    if (input.checked) {
                        if (key.endsWith('[]')) {
                            if (!state[key]) state[key] = { checked: true, value: [] };
                            state[key].value.push(input.value);
                        } else {
                            state[key] = { checked: true, value: input.value };
                        }
                    }
                } else {
                    state[key] = { value: input.value };
                }
            });

            $.post(weddingAjax.ajax_url, {
                action: 'save_wedding_tab_data',
                nonce: weddingAjax.nonce,
                data: state
            }, function (saveRes) {
                if (saveRes.success) {
                    doDownloadPdf(postId, btn, originalHtml);
                } else {
                    if (saveRes.data && saveRes.data.message && (saveRes.data.message.indexOf('locked') !== -1 || saveRes.data.message.indexOf('bloquejat') !== -1)) {
                        doDownloadPdf(postId, btn, originalHtml);
                    } else {
                        alert('Error guardant dades abans de generar el PDF: ' + (saveRes.data ? saveRes.data.message : ''));
                        btn.prop('disabled', false).html(originalHtml);
                    }
                }
            }).fail(function () {
                 alert('Error de connexió al guardar dades.');
                 btn.prop('disabled', false).html(originalHtml);
            });
        } else {
            // Admin context
            doDownloadPdf(postId, btn, originalHtml);
        }

        function doDownloadPdf(postId, btn, originalHtml) {
            // Build form data
            var formData = new FormData();
            formData.append('action', 'download_wedding_pdf');
            formData.append('nonce', weddingAjax.nonce);
            formData.append('post_id', postId);



            // Use XMLHttpRequest for binary response
            var xhr = new XMLHttpRequest();
            xhr.open('POST', weddingAjax.ajax_url, true);
            xhr.responseType = 'blob';

            xhr.onload = function () {
                if (xhr.status === 200) {
                    var contentType = xhr.getResponseHeader('Content-Type');

                    // Check if response is a PDF
                    if (contentType && contentType.indexOf('application/pdf') !== -1) {
                        // Success — trigger download
                        var blob = new Blob([xhr.response], { type: 'application/pdf' });
                        var url = URL.createObjectURL(blob);
                        var a = document.createElement('a');
                        a.href = url;

                        // Extract filename from Content-Disposition header
                        var disposition = xhr.getResponseHeader('Content-Disposition');
                        var filename = 'Torre_Sever_Resum.pdf';
                        if (disposition && disposition.indexOf('filename=') !== -1) {
                            var match = disposition.match(/filename="?([^"]+)"?/);
                            if (match && match[1]) filename = match[1];
                        }

                        a.download = filename;
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);
                    } else {
                        // Server returned JSON error
                        var reader = new FileReader();
                        reader.onload = function () {
                            try {
                                var json = JSON.parse(reader.result);
                                alert('Error: ' + (json.data && json.data.message ? json.data.message : 'Error desconegut'));
                            } catch (e) {
                                alert('Error generant el PDF. Torneu-ho a provar.');
                            }
                        };
                        reader.readAsText(xhr.response);
                    }
                } else {
                    alert('Error del servidor (' + xhr.status + '). Torneu-ho a provar.');
                }

                // Restore button
                btn.prop('disabled', false).html(originalHtml);
            };

            xhr.onerror = function () {
                alert('Error de connexió. Comproveu la connexió a internet.');
                btn.prop('disabled', false).html(originalHtml);
            };

            xhr.send(formData);
        }
    });

    // ============================================
    // MENU PDF DOWNLOAD (Tab 2 + Admin)
    // ============================================
    $(document).on('click', '#downloadMenuPdfBtn', function (e) {
        e.preventDefault();
        e.stopPropagation();

        var btn = $(this);
        var originalHtml = btn.html();

        // Determine post_id
        var postId = 0;
        if (typeof weddingAjax !== 'undefined' && weddingAjax.post_id) {
            postId = weddingAjax.post_id;
        }
        if (!postId) {
            var adminPostId = $('#post_ID').val();
            if (adminPostId) postId = adminPostId;
        }

        if (!postId) {
            alert('Error: No s\'ha pogut identificar el guió de casament.');
            return;
        }

        // Loading state
        btn.prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Generant PDF Menú...'
        );

        // Build form data for menu PDF
        var formData = new FormData();
        formData.append('action', 'download_wedding_menu_pdf');
        formData.append('nonce', weddingAjax.nonce);
        formData.append('post_id', postId);

        var xhr = new XMLHttpRequest();
        xhr.open('POST', weddingAjax.ajax_url, true);
        xhr.responseType = 'blob';

        xhr.onload = function () {
            if (xhr.status === 200) {
                var contentType = xhr.getResponseHeader('Content-Type');

                if (contentType && contentType.indexOf('application/pdf') !== -1) {
                    var blob = new Blob([xhr.response], { type: 'application/pdf' });
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;

                    var disposition = xhr.getResponseHeader('Content-Disposition');
                    var filename = 'Torre_Sever_Menu.pdf';
                    if (disposition && disposition.indexOf('filename=') !== -1) {
                        var match = disposition.match(/filename="?([^"]+)"?/);
                        if (match && match[1]) filename = match[1];
                    }

                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                } else {
                    var reader = new FileReader();
                    reader.onload = function () {
                        try {
                            var json = JSON.parse(reader.result);
                            alert('Error: ' + (json.data && json.data.message ? json.data.message : 'Error desconegut'));
                        } catch (e) {
                            alert('Error generant el PDF del menú. Torneu-ho a provar.');
                        }
                    };
                    reader.readAsText(xhr.response);
                }
            } else {
                alert('Error del servidor (' + xhr.status + '). Torneu-ho a provar.');
            }

            btn.prop('disabled', false).html(originalHtml);
        };

        xhr.onerror = function () {
            alert('Error de connexió. Comproveu la connexió a internet.');
            btn.prop('disabled', false).html(originalHtml);
        };

        xhr.send(formData);
    });

});
