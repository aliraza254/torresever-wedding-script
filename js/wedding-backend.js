jQuery(document).ready(function ($) {

    /* ==============================
       1. FINAL SUBMIT NOTIFICATION
       ============================== */
    /* ==============================
       1. FINAL SUBMIT NOTIFICATION
       ============================== */
    $('#finalSubmitBtn').on('click', function (e) {
        e.preventDefault();
        const btn = $(this);

        if (btn.hasClass('disabled') || btn.prop('disabled')) return;

        // Check if showCustomConfirm exists (it should)
        if (window.showCustomConfirm) {
            window.showCustomConfirm(
                'Confirmació Final', 
                'Esteu segur que voleu enviar/actualitzar el guió del casament? Això bloquejarà els canvis i notificarà als administradors.',
                function() {
                    proceedWithSubmission(btn);
                },
                function() {},
                'text-warning'
            );
        } else {
            if (confirm('Esteu segur que voleu enviar/actualitzar el guió del casament? Això bloquejarà els canvis i notificarà als administradors.')) {
                proceedWithSubmission(btn);
            }
        }
    });

    // NEW: Save button in Summary Modal
    $(document).on('click', '#saveSummaryBtn', function (e) {
        e.preventDefault();
        const btn = $(this);
        const originalHtml = btn.html();
        
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Guardant...');

        const data = getWeddingFormData();
        
        saveWeddingData(data, function(res) {
            btn.prop('disabled', false).html(originalHtml);
            if (window.showCustomAlert) {
                window.showCustomAlert('Guardat!', 'Els canvis s\'han pujat correctament a l\'administrador.', function(){
                    location.reload();
                }, 'text-success');
            } else {
                alert('Els canvis s\'han pujat correctament!');
                location.reload();
            }
        }, function(errMsg) {
            btn.prop('disabled', false).html(originalHtml);
            if (window.showCustomAlert) {
                window.showCustomAlert('Error', 'Error guardant: ' + errMsg, null, 'text-danger');
            } else {
                alert('Error guardant: ' + errMsg);
            }
        });
    });

    function getWeddingFormData() {
        const state = {};
        let otherMenus = [];
        
        if (typeof weddingAjax !== 'undefined' && weddingAjax.menuLocked) {
           const checkedMenu = document.querySelector('input[name="menuTypeRadio[]"]:checked');
           if (checkedMenu) {
               const confirmedMenu = checkedMenu.value;
               otherMenus = ['gourmet', 'essencia', 'showcooking'].filter(m => m !== confirmedMenu);
           }
        }

        // Determine source: Modal (if open) or main form
        let $container = $('#weddingForm');
        const $modal = $('#summaryModal');
        if ($modal.is(':visible')) {
            $container = $modal;
        }

        // Find all unique names/ids to ensure we capture empty groups
        const allKeys = new Set();
        $container.find('input, select, textarea').each(function() {
            let key = this.name || this.id;
            if (!key || key.endsWith('-review')) return;
            if (key.startsWith('summary-')) key = key.replace('summary-', '');
            allKeys.add(key);
        });

        allKeys.forEach(key => {
            // Check if we should skip this key (unselected menus)
            let skip = false;
            for (let m of otherMenus) {
               if (key.toLowerCase().startsWith(m.toLowerCase() + '[')) skip = true;
               if (key.toLowerCase().startsWith(m.toLowerCase() + '-')) skip = true;
               if (key.toLowerCase() === `menu-${m.toLowerCase()}-radio`) skip = true;
               if (key.toLowerCase().startsWith(m.toLowerCase())) skip = true;
            }
            if (skip) return;

            // Escape special CSS selector characters ([ and ]) present in array-type keys like "name[]"
            const escapedKey = key.replace(/\[/g, '\\[').replace(/\]/g, '\\]');
            const escapedSummaryKey = ('summary-' + key).replace(/\[/g, '\\[').replace(/\]/g, '\\]');

            // Find all inputs for this key (considering prefix)
            const selector = `[name="${escapedKey}"], [id="${escapedKey}"], [name="${escapedSummaryKey}"], [id="${escapedSummaryKey}"]`;
            const $inputs = $container.find(selector).filter(function() {
                // Ensure we don't pick up -review items
                return !this.id.endsWith('-review');
            });

            if ($inputs.length === 0) return;

            const first = $inputs[0];
            if (first.type === 'checkbox' || first.type === 'radio') {
                const isArray = key.endsWith('[]');
                const checkedInputs = $inputs.filter(':checked');
                
                if (checkedInputs.length > 0) {
                    if (isArray) {
                        const vals = [];
                        checkedInputs.each(function() { vals.push(this.value); });
                        state[key] = { checked: true, value: vals };
                    } else {
                        state[key] = { checked: true, value: checkedInputs.first().val() };
                    }
                } else {
                    // Send as unchecked to ensure it's cleared in DB
                    state[key] = { checked: false, value: isArray ? [] : '' };
                }
            } else {
                if (key.endsWith('[]')) {
                    const vals = [];
                    $inputs.each(function() { vals.push($(this).val()); });
                    state[key] = { value: vals };
                } else {
                    state[key] = { value: $inputs.first().val() };
                }
            }
        });

        return state;
    }

    function saveWeddingData(state, onSuccess, onError) {
        $.post(weddingAjax.ajax_url, {
            action: 'save_wedding_tab_data',
            nonce: weddingAjax.nonce,
            data: JSON.stringify(state)
        }, function (res) {
            if (res.success) {
                if (onSuccess) onSuccess(res);
            } else {
                if (onError) onError(res.data.message || 'Error desconegut');
            }
        }).fail(function () {
            if (onError) onError('Error de connexió');
        });
    }

    function proceedWithSubmission(btn) {
        const originalText = btn.text();
        btn.prop('disabled', true).text('Guardant i Enviant...');

        const data = getWeddingFormData();

        saveWeddingData(data, function() {
            // If Saved, Send Notification
            $.post(weddingAjax.ajax_url, {
                action: 'send_wedding_notification',
                nonce: weddingAjax.nonce
            }, function (notifyRes) {
                if (notifyRes.success) {
                    if (window.showCustomAlert) {
                         window.showCustomAlert('Enviat!', 'Guia guardada i notificació enviada correctament!', function(){
                             location.reload();
                         }, 'text-success');
                    } else {
                         alert('Guia guardada i notificació enviada correctament!');
                         location.reload();
                    }
                } else {
                    const msg = 'Error enviant notificació: ' + (notifyRes.data.message || 'Error desconegut');
                    if (window.showCustomAlert) window.showCustomAlert('Error', msg, null, 'text-danger');
                    else alert(msg);
                    btn.prop('disabled', false).text(originalText);
                }
            }).fail(function () {
                const msg = 'Error de connexió (Notificació)';
                if (window.showCustomAlert) window.showCustomAlert('Error', msg, null, 'text-danger');
                else alert(msg);
                btn.prop('disabled', false).text(originalText);
            });
        }, function(errMsg) {
            const msg = 'Error guardant les dades: ' + errMsg;
            if (window.showCustomAlert) window.showCustomAlert('Error', msg, null, 'text-danger');
            else alert(msg);
            btn.prop('disabled', false).text(originalText);
        });
    }


    /* ==============================
       3. INIT EXISTING DOCUMENTS
       ============================== */
    function checkUploadedDocs() {
        if (typeof weddingAjax !== 'undefined') {
            $.post(weddingAjax.ajax_url, {
                action: 'get_wedding_tab_data',
                nonce: weddingAjax.nonce
            }, function (response) {
                if (response.success && response.data.uploaded_docs) {
                    const docs = response.data.uploaded_docs;
                    const postIdStr = typeof weddingAjax !== 'undefined' && weddingAjax.post_id ? weddingAjax.post_id : 'default';
                    const allDocs = ['image_rights', 'data_protection', 'dni', 'budget_signed', 'excel_guests', 'table_plan', 'ilsotec_songs', 'witness_dni', 'photobooth_logo', 'other_info'];
                    let needsReload = false;

                    allDocs.forEach(key => {
                        if (docs[key]) {
                            const url = docs[key];
                            // Sync to LocalStorage for tab-documents.js and validation
                            localStorage.setItem(`doc_${postIdStr}_${key}_uploaded`, "true");

                            // Find doc item by data-doc attribute
                            const docItem = $('.doc-item[data-doc="' + key + '"]');
                            if (docItem.length) {
                                const uploadDiv = docItem.find('.doc-upload');
                                const statusDiv = docItem.find('.doc-status');
                                const input = docItem.find('input[type="file"]');

                                input.prop('disabled', true);

                                // Check if already rendered link to avoid flicker
                                if (uploadDiv.find('a').length === 0) {
                                    // Render Link
                                    const link = $('<a href="' + url + '" target="_blank" class="btn btn-sm btn-outline-dark mt-2"><i class="bi bi-file-earmark-pdf"></i> Veure document penjat</a>');
                                    uploadDiv.html(link);
                                    uploadDiv.append('<div class="alert alert-warning mt-2 small p-2"><i class="bi bi-lock-fill"></i> Document bloquejat. Contacteu amb l\'administrador per canvis.</div>');
                                    uploadDiv.removeClass('hidden');

                                    // Mark status
                                    statusDiv.html('<span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Penjat</span>');
                                }
                            }
                        } else {
                            // Document is missing from server DB, clear it from client local storage
                            const wasUploaded = localStorage.getItem(`doc_${postIdStr}_${key}_uploaded`);
                            if (wasUploaded) {
                                localStorage.removeItem(`doc_${postIdStr}_${key}_uploaded`);
                                localStorage.removeItem(`doc_${postIdStr}_${key}_downloaded`);
                                needsReload = true;
                            }
                        }
                    });

                    // If a document was unexpectedly removed (e.g., deleted by admin), reload exactly once to reset the DOM
                    if (needsReload) {
                        window.location.reload();
                    }
                }
            });
        }
    }

    // Run on Init
    checkUploadedDocs();

    /* ==============================
       2. DOCUMENTS UPLOAD AJAX (Updated)
       ============================== */
    $('.doc-upload input[type="file"]').on('change', function () {
        const input = this;
        const file = input.files[0];
        if (!file) return;

        // Find context
        const docItem = $(input).closest('.doc-item');
        const docKey = docItem.data('doc');
        const statusDiv = docItem.find('.doc-status');
        const uploadDiv = docItem.find('.doc-upload');

        if (!docKey) {
            alert('Error: Document Key missing');
            return;
        }

        statusDiv.text('Guardant canvis i pujant arxiu...').removeClass('text-danger text-success');
        input.disabled = true;

        // 1. Collect Form Data (Auto-Save context)
        const state = {};
        
        let confirmedMenu = null;
        let otherMenus = [];
        if (typeof weddingAjax !== 'undefined' && weddingAjax.menuLocked) {
           const checkedMenu = document.querySelector('input[name="menuTypeRadio[]"]:checked');
           if (checkedMenu) {
               confirmedMenu = checkedMenu.value;
               otherMenus = ['gourmet', 'essencia', 'showcooking'].filter(m => m !== confirmedMenu);
           }
        }

        $('#weddingForm').find('input, select, textarea').each(function () {
            const inp = this;
            if (!inp.id && !inp.name) return;
            // Fix: Exclude Review items from save to prevent duplicates in Admin
            if (inp.id && inp.id.endsWith('-review')) return;
            
            // Skip discarded menu fields if menu is locked
            let skip = false;
            for (let m of otherMenus) {
               if (inp.name && inp.name.toLowerCase().startsWith(m.toLowerCase() + '[')) skip = true;
               if (inp.id && inp.id.toLowerCase().startsWith(m.toLowerCase() + '-')) skip = true;
               if (inp.id && inp.id.toLowerCase() === `menu-${m.toLowerCase()}-radio`) skip = true;
               if (inp.id && inp.id.toLowerCase().startsWith(m.toLowerCase())) skip = true;
            }
            if (skip) return;

            const key = inp.id || inp.name;
            if (inp.type === 'checkbox' || inp.type === 'radio') {
                if (inp.checked) state[key] = { checked: true, value: inp.value };
            } else {
                state[key] = { value: inp.value };
            }
        });

        // 2. Save Data First (Create Script)
        $.post(weddingAjax.ajax_url, {
            action: 'save_wedding_tab_data',
            nonce: weddingAjax.nonce,
            data: state
        }, function (saveRes) {
            if (saveRes.success) {
                // 3. Proceed with Upload
                const formData = new FormData();
                formData.append('action', 'upload_wedding_doc');
                formData.append('nonce', weddingAjax.nonce);
                formData.append('file', file);
                formData.append('doc_key', docKey);

                $.ajax({
                    url: weddingAjax.ajax_url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if (response.success) {
                            statusDiv.html('<span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Arxiu penjat correctament</span>');
                            const postIdStr = typeof weddingAjax !== 'undefined' && weddingAjax.post_id ? weddingAjax.post_id : 'default';

                            // Sync LocalStorage
                            if (docKey) localStorage.setItem(`doc_${postIdStr}_${docKey}_uploaded`, "true");

                            // Replace upload with link
                            const link = $('<a href="' + response.data.url + '" target="_blank" class="btn btn-sm btn-outline-dark mt-2"><i class="bi bi-file-earmark-pdf"></i> Veure document penjat</a>');
                            uploadDiv.html(link);
                            uploadDiv.append('<div class="alert alert-warning mt-2 small p-2"><i class="bi bi-lock-fill"></i> Document bloquejat. Contacteu amb l\'administrador per canvis.</div>');
                            uploadDiv.removeClass('hidden'); // Ensure visible

                            // Refresh mandatory documents check
                            if (typeof checkDocumentsStatus === 'function') {
                                checkDocumentsStatus();
                            }
                        } else {
                            // Check for "locked" error (already uploaded)
                            if (response.data.message && (response.data.message.includes('locked') || response.data.message.includes('bloquejat'))) {
                                statusDiv.html('<span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Ja està penjat (Refrescant...)</span>');
                                checkUploadedDocs(); // Force sync
                            } else {
                                statusDiv.text('Error: ' + response.data.message).addClass('text-danger');
                                input.disabled = false;
                                input.value = '';
                            }
                        }
                    },
                    error: function () {
                        statusDiv.text('Error de connexió (Pujada)').addClass('text-danger');
                        input.disabled = false;
                    }
                });
            } else {
                statusDiv.text('Error guardant script: ' + (saveRes.data.message || 'Error desconegut')).addClass('text-danger');
                input.disabled = false;
            }
        }).fail(function () {
            statusDiv.text('Error de connexió (Guardar)').addClass('text-danger');
            input.disabled = false;
        });
    });

});
