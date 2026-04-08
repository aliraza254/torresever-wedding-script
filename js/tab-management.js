document.addEventListener('DOMContentLoaded', function () {

  // Initialize form
  initializeForm();

  // Listen for Tab Switching to update Summary on Tab 7 entry
  const tabEl = document.querySelector('button[data-bs-target="#tab-7"]');
  if (tabEl) {
    tabEl.addEventListener('shown.bs.tab', function (event) {
      updateTab7Summaries();
      checkDocumentsStatus();
      syncGenerateButtonState();
      updateFinalSubmitVisibility();
    });
  }

  function updateFinalSubmitVisibility() {
      const finalCon = document.getElementById('finalSubmitCon');
      const isLocked = typeof weddingAjax !== 'undefined' && weddingAjax.menuLocked;
      
      if (finalCon && isLocked) {
          finalCon.style.display = 'none';
      }
  }

  function syncGenerateButtonState() {
     const genBtn = document.getElementById('generateSummaryBtn');
     if (genBtn && genBtn.innerHTML.includes('spinner-border')) {
         // If it got stuck for some reason, reset it
         const originalHtml = `<i class="bi bi-file-earmark-text me-2"></i> Generar Resum Complet`;
         genBtn.innerHTML = originalHtml;
         genBtn.disabled = false;
     }
  }

  // Also run on load incase we start here
  setTimeout(() => {
    updateTab7Summaries();
    checkDocumentsStatus();
  }, 1000);

  // Delegation for Add/Remove buttons (since rows are dynamic)
  // Attached to document once and for all to avoid double-firing
  document.addEventListener('click', function(e) {
      // Remove button
      const removeBtn = e.target.closest('.remove-external-provider');
      if (removeBtn) {
          const container = removeBtn.closest('.external-provider-repeater');
          const row = removeBtn.closest('.external-provider-row');
          if (row) row.remove();
          
          // Force a save by triggering change on any remaining input
          if (container) {
              const remainingInput = container.querySelector('input');
              if (remainingInput) {
                  remainingInput.dispatchEvent(new Event('change', { bubbles: true }));
              } else {
                  // If no rows left, add one empty one to keep UI clean
                  const addBtn = container.querySelector('.add-external-provider');
                  if (addBtn) addBtn.click();
              }
          }
          return;
      }

      // Add Row button
      const addBtn = e.target.closest('.add-external-provider');
      if (addBtn) {
          const container = addBtn.closest('.external-provider-repeater');
          if (container) {
              const rowsContainer = container.querySelector('.external-provider-rows');
              const baseName = rowsContainer ? rowsContainer.dataset.baseName : '';
              
              if (rowsContainer && baseName) {
                  const newRow = document.createElement('div');
                  newRow.className = 'external-provider-row mb-3 p-2 border rounded bg-light position-relative';
                  newRow.innerHTML = `
                      <div class="d-flex justify-content-end">
                        <button type="button" class="remove-external-provider" title="Eliminar">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                      </div>
                      <div class="row g-2">
                          <div class="col-md-4">
                              <label class="form-label small mb-1">Nom</label>
                              <input type="text" name="${baseName}_name[]" class="form-control form-control-sm" placeholder="Nom del proveïdor">
                          </div>
                          <div class="col-md-4">
                              <label class="form-label small mb-1">Telèfon</label>
                              <input type="tel" name="${baseName}_phone[]" class="form-control form-control-sm" placeholder="Telèfon">
                          </div>
                          <div class="col-md-4">
                              <label class="form-label small mb-1">Instagram (@)</label>
                              <div class="input-group input-group-sm">
                                  <span class="input-group-text">@</span>
                                  <input type="text" name="${baseName}_ig[]" class="form-control" placeholder="usuari">
                              </div>
                          </div>
                      </div>
                  `;
                  rowsContainer.appendChild(newRow);
                  const firstInput = newRow.querySelector('input');
                  if (firstInput) firstInput.focus();
              }
          }
      }
  });

  // Listen for Core State Load
  document.addEventListener('wedding_state_loaded', function(e) {
    // Re-initialize logic after state is loaded to catch synced values
    ensureExternalProvidersRowsMatchState(e.detail);
    setupStaffTotalCalculation();
    setupGuestMirroring();
    setupExternalSuppliersLogic();
    setupMonitorServiceLogic();
    setupVisibilityInitialization();
    
    // Small delay to ensure all change events propagated
    setTimeout(() => {
      updateTab7Summaries();
      checkDocumentsStatus();
      updateFinalSubmitVisibility();
    }, 100);
  });

  function checkDocumentsStatus() {
    const documentsTabDocs = ['image_rights', 'data_protection', 'dni', 'budget_signed'];
    const managementTabDocs = ['excel_guests', 'table_plan', 'ilsotec_songs', 'witness_dni', 'photobooth_logo'];

    const requiredDocs = [...documentsTabDocs, ...managementTabDocs];
    const missingDocs = [];
    const postIdStr = typeof weddingAjax !== 'undefined' && weddingAjax.post_id ? weddingAjax.post_id : 'default';

    requiredDocs.forEach(doc => {
      if (!localStorage.getItem(`doc_${postIdStr}_${doc}_uploaded`)) {
        missingDocs.push(doc);
      }
    });

    const finalBtn = document.getElementById('finalSubmitBtn');
    const genBtn = document.getElementById('generateSummaryBtn');
    const pdfBtn = document.getElementById('downloadPdfBtn');
    const errorContainer = document.querySelector('.errorMsgContainers');
    if (!finalBtn || !errorContainer) return;

    // Show PDF button if post exists in DB (even if not submitted)
    if (pdfBtn && postIdStr && postIdStr !== 'default') {
        pdfBtn.style.display = '';
    }

    // Clear previous dynamic messages from the container
    // We keep it clean and only inject what's needed
    errorContainer.innerHTML = '';

    // Always keep Generate Summary enabled
    if (genBtn) {
        genBtn.disabled = false;
        genBtn.classList.remove('disabled');
    }

    // Check Documents
    let hasMissingDocs = missingDocs.length > 0;
    
    // Check Date Gating: 3 Mondays before wedding date
    let weddingDateStr = (typeof weddingAjax !== 'undefined' && weddingAjax.weddingDate) ? weddingAjax.weddingDate : '';
    let isDateGated = false;
    let thirdMondayBefore = null;
    
    if (weddingDateStr) {
        const wDate = new Date(weddingDateStr);
        if (!isNaN(wDate.getTime())) {
            let day = wDate.getDay();
            let diffToMonday = day === 0 ? 6 : day - 1; 
            let firstMondayBefore = new Date(wDate);
            firstMondayBefore.setDate(wDate.getDate() - diffToMonday);
            
            thirdMondayBefore = new Date(firstMondayBefore);
            thirdMondayBefore.setDate(firstMondayBefore.getDate() - 14);
            thirdMondayBefore.setHours(0, 0, 0, 0);
            
            let today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (today < thirdMondayBefore) {
                isDateGated = true;
            }
        }
    }
    if (hasMissingDocs || isDateGated) {
      finalBtn.disabled = true;
      finalBtn.classList.add('disabled'); 
      
      if (hasMissingDocs) {
          const docNames = {
              'image_rights': 'Drets d\'imatge',
              'data_protection': 'Protecció de dades',
              'dni': 'DNI Parella',
              'budget_signed': 'Pressupost signat',
              'excel_guests': 'Excel de convidats',
              'table_plan': 'Plànol de taules',
              'ilsotec_songs': 'Formulari Ilsotec',
              'witness_dni': 'DNI Testimonis',
              'photobooth_logo': 'Logo Fotomatón'
          };
          const missingNames = missingDocs.map(d => docNames[d] || d);
          const msg = document.createElement('p');
          msg.className = 'text-danger small mb-0 mt-2';
          msg.innerHTML = `<i class="bi bi-exclamation-triangle me-1"></i> <strong>Atenció:</strong> No podeu finalitzar el guió fins que hagueu penjat tots els documents requerits (Falten: <em>${missingNames.join(', ')}</em>).`;
          errorContainer.appendChild(msg);
      }

      if (isDateGated && thirdMondayBefore) {
          const formattedDate = thirdMondayBefore.toLocaleDateString('ca-ES');
          const msg = document.createElement('p');
          msg.className = 'text-muted small mb-0 mt-2';
          msg.innerHTML = `<i class="bi bi-clock me-1"></i> <strong>Atenció:</strong> El guió es podrà finalitzar i enviar a partir de 3 dilluns abans del casament (${formattedDate}).`;
          errorContainer.appendChild(msg);
      }
    } else {
      finalBtn.disabled = false;
      finalBtn.classList.remove('disabled');
      
      // Optional: Add a success message or just keep it empty
      const successMsg = document.createElement('p');
      successMsg.className = 'text-success small mb-0 mt-2';
      successMsg.innerHTML = `<i class="bi bi-check-circle me-1"></i> Tot a punt per finalitzar i enviar el guió.`;
      errorContainer.appendChild(successMsg);
    }
  }

  function initializeForm() {
    setupEventListeners();

    setupStaffTotalCalculation();
    setupGuestMirroring();
    setupExternalSuppliersLogic();
    setupMonitorServiceLogic();

    const genBtn = document.getElementById('generateSummaryBtn');
    if (genBtn) {
      genBtn.addEventListener('click', generateFullSummary);
    }
    updateFinalSubmitVisibility();
  }

    function updateCeremonyTime() {
        const welcomeTimeSelect = document.getElementById('welcomeTime');
        const ceremonyTimeInput = document.getElementById('ceremonyTime');
        if (!welcomeTimeSelect) return;
        
        const val = welcomeTimeSelect.value;
        if (!val) {
            if(ceremonyTimeInput) ceremonyTimeInput.value = '';
            return;
        }
        
        const [hours, minutes] = val.split(':').map(Number);
        const date = new Date();
        date.setHours(hours);
        date.setMinutes(minutes + 30);
        
        const newHours = String(date.getHours()).padStart(2, '0');
        const newMinutes = String(date.getMinutes()).padStart(2, '0');
        
        if(ceremonyTimeInput) ceremonyTimeInput.value = `${newHours}:${newMinutes}`;
    }

    function setupStaffTotalCalculation() {
        const recInput = document.getElementById('guests_staff_recommended');
        const extInput = document.getElementById('guests_staff_external');
        const totalInput = document.getElementById('guests_staff');

        if (!recInput || !extInput || !totalInput) return;

        function calc() {
            const rec = parseInt(recInput.value) || 0;
            const ext = parseInt(extInput.value) || 0;
            totalInput.value = rec + ext;
            totalInput.dispatchEvent(new Event('change', { bubbles: true }));
        }

        recInput.addEventListener('input', calc);
        extInput.addEventListener('input', calc);
        recInput.addEventListener('change', calc);
        extInput.addEventListener('change', calc);
        
        // Initial calc
        calc();
    }

    function setupGuestMirroring() {
        const mgmtAdults = document.getElementById('guests_adults');
        const mgmtChildren = document.getElementById('guests_children');
        const budgetAdults = document.getElementById('weddingAdults');
        const budgetChildren = document.getElementById('weddingChildren');

        if (!mgmtAdults || !mgmtChildren || !budgetAdults || !budgetChildren) return;

        // Helper to sync and dispatch
        function sync(source, target) {
            if (target.value !== source.value) {
                target.value = source.value;
                target.dispatchEvent(new Event('input', { bubbles: true }));
                target.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        // Mgmt -> Budget
        mgmtAdults.addEventListener('input', () => sync(mgmtAdults, budgetAdults));
        mgmtChildren.addEventListener('input', () => sync(mgmtChildren, budgetChildren));
        mgmtAdults.addEventListener('change', () => sync(mgmtAdults, budgetAdults));
        mgmtChildren.addEventListener('change', () => sync(mgmtChildren, budgetChildren));

        // Budget -> Mgmt
        budgetAdults.addEventListener('input', () => sync(budgetAdults, mgmtAdults));
        budgetChildren.addEventListener('input', () => sync(budgetChildren, mgmtChildren));
        budgetAdults.addEventListener('change', () => sync(budgetAdults, mgmtAdults));
        budgetChildren.addEventListener('change', () => sync(budgetChildren, mgmtChildren));
        
        // Initial Sync (Prefer content in Budget/Tab 2 as source of truth initially)
        sync(budgetAdults, mgmtAdults);
        sync(budgetChildren, mgmtChildren);
    }

    function setupMonitorServiceLogic() {
        const mgmtChildren = document.getElementById('guests_children');
        const hireYes = document.getElementById('hireMonitorsYes');
        const hireNo = document.getElementById('hireMonitorsNo');

        if (!mgmtChildren || !hireYes || !hireNo) return;

        function checkChildrenCount() {
            const count = parseInt(mgmtChildren.value) || 0;
            if (count >= 10) {
                if (!hireYes.checked) {
                    hireYes.checked = true;
                    // Trigger change to notify any listeners (like save logic)
                    hireYes.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        }

        mgmtChildren.addEventListener('input', checkChildrenCount);
        mgmtChildren.addEventListener('change', checkChildrenCount);
        
        // Initial check
        checkChildrenCount();
    }

    function setupExternalSuppliersLogic() {
        // 1. Toggles
        const radios = document.querySelectorAll('.ext-prov-type');
        radios.forEach(radio => {
            function updateVisibility() {
                const key = radio.dataset.key;
                const val = radio.value;
                const card = radio.closest('.mb-4');
                
                // Hide all containers for this service
                card.querySelectorAll('.ext-prov-container').forEach(c => c.classList.add('d-none'));
                
                // Show selected one
                const target = document.getElementById(`extProv_${key}_${val}_container`);
                if (target) target.classList.remove('d-none');
            }

            radio.addEventListener('change', function() {
                updateVisibility();
                
                // If not external, clear the fields
                const key = radio.dataset.key;
                const val = radio.value;
                if (val !== 'external') {
                    const container = document.getElementById(`extProv_${key}_external_container`);
                    if (container) {
                        const inputs = container.querySelectorAll('input');
                        inputs.forEach(input => {
                            input.value = '';
                            input.dispatchEvent(new Event('input', { bubbles: true }));
                        });
                        
                        // Reset to only one row if multiple exist
                        const rows = container.querySelectorAll('.external-row');
                        if (rows.length > 1) {
                            for (let i = 1; i < rows.length; i++) {
                                rows[i].remove();
                            }
                        }
                    }
                }
            });

            // INITIALIZATION: If this radio is checked on load, trigger visibility
            if (radio.checked) {
                updateVisibility();
            }
        });

        // 2. Repeater Logic (Add/Remove)
        setupExternalProvidersRepeater();

        // 2. Sync from Tab 6 (Proveïdors) using mirrorOptions instead of simple text
        const externalServicesConfig = {
            'transport': 'prov_transport',
            'pets': 'prov_others',
            'music_ceremony': 'prov_music',
            'music_aperitif': 'prov_music',
            'music_disco': 'prov_music',
            'photography': 'prov_photographers',
            'video': 'prov_photographers',
            'flowers': 'prov_florists',
            'decorators': 'prov_decoration',
            'material_banquet': 'prov_others',
            'other_material_banquet': 'prov_decoration',
            'illustrations': 'prov_others',
            'photobooth': 'prov_photobooth',
            'animation': 'prov_music',
            'tatto': 'prov_others'
        };

        // Mirror each category into its respective target container
        Object.keys(externalServicesConfig).forEach(key => {
            const cat = externalServicesConfig[key];
            const targetId = `review-prov-sync-${key}`;
            
            // Assuming the container is inside extProv_${key}_our_container, we need to ensure the target ID exists in PHP
            mirrorOptions(`#${cat} .btn-check`, targetId, 'tabs-scroll-wrapper-3');
        });
    }

    function setupExternalProvidersRepeater() {
        // Logic moved to global listener to avoid duplicate bindings
    }

    /**
     * Recreates external provider rows based on saved state in localStorage.
     * This is needed because the rows are dynamic and applyState() only works on existing elements.
     */
    function ensureExternalProvidersRowsMatchState(passedState = null) {
        const savedData = passedState || JSON.parse(localStorage.getItem('wedding_script_data') || '{}');
        if (!savedData || Object.keys(savedData).length === 0) return;

        document.querySelectorAll('.external-provider-repeater').forEach(container => {
            const rowsContainer = container.querySelector('.external-provider-rows');
            if (!rowsContainer) return;

            const baseName = rowsContainer.dataset.baseName;
            
            // Extract the actual array from the state object { value: [...] } or legacy array
            const getArrayData = (key) => {
                const item = savedData[key];
                if (!item) return [];
                let val = [];
                if (typeof item === 'object' && item.value !== undefined) {
                    val = Array.isArray(item.value) ? item.value : [item.value];
                } else {
                    val = Array.isArray(item) ? item : [item];
                }
                // Filter out corrupted "[object Object]" entries from previous bugs
                return val.map(v => (v === '[object Object]' ? '' : v));
            };

            let names = getArrayData(baseName + '_name[]');
            let phones = getArrayData(baseName + '_phone[]');
            let igs = getArrayData(baseName + '_ig[]');

            // Determine how many rows to create (max of any field)
            const count = Math.max(names.length, phones.length, igs.length);

            // Skip if no data or only default row with no values
            if (count === 0 || (count === 1 && !names[0] && !phones[0] && !igs[0])) return;

            // Clear existing rows (if any) and rebuild
            rowsContainer.innerHTML = '';

            for (let i = 0; i < count; i++) {
                const nameVal = names[i] || '';
                const phoneVal = phones[i] || '';
                const igVal = igs[i] || '';

                const newRow = document.createElement('div');
                newRow.className = 'external-provider-row mb-3 p-2 border rounded bg-light position-relative';
                newRow.innerHTML = `
                    <div class="d-flex justify-content-end">
                        <button type="button" class="remove-external-provider" title="Eliminar">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small mb-1">Nom</label>
                            <input type="text" name="${baseName}_name[]" class="form-control form-control-sm" placeholder="Nom del proveïdor" value="${nameVal}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small mb-1">Telèfon</label>
                            <input type="tel" name="${baseName}_phone[]" class="form-control form-control-sm" placeholder="Telèfon" value="${phoneVal}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small mb-1">Instagram (@)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">@</span>
                                <input type="text" name="${baseName}_ig[]" class="form-control" placeholder="usuari" value="${igVal}">
                            </div>
                        </div>
                    </div>
                `;
                rowsContainer.appendChild(newRow);
            }
        });
    }

    function setupEventListeners() {
        // Rooms rental toggle
        document.querySelectorAll('input[name="roomsRented"]').forEach(radio => {
            radio.addEventListener('change', function () {
                const detailsDiv = document.getElementById('roomsDetails');
                if (this.value === 'yes') {
                    detailsDiv.style.display = 'block';
                } else {
                    detailsDiv.style.display = 'none';
                }
            });
        });

        // Welcome time change
        const welcomeTimeSelect = document.getElementById('welcomeTime');
        const ceremonyTimeInput = document.getElementById('ceremonyTime');

        if (welcomeTimeSelect) {
            welcomeTimeSelect.addEventListener('change', updateCeremonyTime);
            // Run on init if value exists
            if(welcomeTimeSelect.value) updateCeremonyTime();
        }

    // Ceremony at venue toggle
    document.querySelectorAll('.ceremony-check').forEach(radio => {
      radio.addEventListener('change', function () {
        const ceremonySection = document.getElementById('ceremonySection');
        if (this.value === 'yes') {
          ceremonySection.style.display = 'block';
        } else {
          ceremonySection.style.display = 'none';
        }
      });
    });

    // Ceremony type change
    const ceremonyTypeSelect = document.getElementById('ceremonyType');
    if (ceremonyTypeSelect) {
      ceremonyTypeSelect.addEventListener('change', function () {
        const realDetails = document.getElementById('realCeremonyDetails');
        if (this.value === 'real') {
          realDetails.style.display = 'block';
        } else {
          realDetails.style.display = 'none';
        }
      });
    }


    // --- PARTY SECTION LISTENERS (NEW) ---
    
    // First Dance
    document.querySelectorAll('input[name="partyFirstDance"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const details = document.getElementById('partyFirstDanceDetails');
            if (this.value === 'yes') {
                if(details) details.classList.remove('d-none');
            } else {
                if(details) details.classList.add('d-none');
            }
        });
    });

    // Garter
    document.querySelectorAll('input[name="partyGarter"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const container = document.getElementById('partyGarterContainer');
            if (this.value === 'yes') {
                if(container) container.classList.remove('d-none');
            } else {
                if(container) container.classList.add('d-none');
            }
        });
    });

    // Extra Hours
    document.querySelectorAll('input[name="partyExtraHours"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const container = document.getElementById('partyExtraHoursContainer');
            if (this.value === 'yes') {
                if(container) container.classList.remove('d-none');
            } else {
                if(container) container.classList.add('d-none');
            }
        });
    });

    // Banquet Extras Logic (Guest Surprises & Cake Toppers)
    document.querySelectorAll('input[name="guestSurprises"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const warning = document.getElementById('guestSurprisesWarning');
            if (this.value === 'yes') {
                if(warning) warning.classList.remove('d-none');
            } else {
                if(warning) warning.classList.add('d-none');
            }
        });
    });

    document.querySelectorAll('input[name="cakeToppers"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const info = document.getElementById('dulceEmyInfo');
            if (this.value === 'dolls') {
                if(info) info.classList.remove('d-none');
            } else {
                if(info) info.classList.add('d-none');
            }
        });
    });

    // 11. Final Initialization Trigger
    setupVisibilityInitialization();
  }

  function setupVisibilityInitialization() {
      // Manually trigger change for major radios to initialize UI
      const toggles = [
          'input[name="roomsRented"]:checked',
          '.ceremony-check:checked',
          '#ceremonyType',
          'input[name="banquetLocation"]:checked',
          'input[name="partyFirstDance"]:checked',
          'input[name="partyGarter"]:checked',
          'input[name="partyExtraHours"]:checked',
          'input[name="guestSurprises"]:checked',
          'input[name="projectionsPermission"]:checked',
          'input[name="cakeToppers"]:checked',
          'input[name="externalSuppliersToggle"]:checked',
          'input[name="busService"]:checked',
          'input[name="welcomeSign"]:checked',
          'input[name="guestDetailsToggle"]:checked',
          'input[name="minutesChoice"]:checked'
      ];

      toggles.forEach(selector => {
          const el = document.querySelector(selector);
          if (el) {
              el.dispatchEvent(new Event('change', { bubbles: true }));
          }
      });
  }

  /* =========================================
     HELPERS FOR SYNCING OPTIONS
  ========================================= */

    // Helper: Visually Highlight Selected Items
    function updateVisualState(input) {
        const card = input.closest('.card') || input.parentElement;
        // User wants explicit highlight. "option-card" class usually handles it but maybe not in this context.
        // We will force a border/background style.
        
        if (input.checked) {
            if (card) {
                card.classList.add('border-primary', 'bg-light');
                // Ensure checkmark is visible if exists
                const checkIcon = card.querySelector('.selected-indicator i');
                if (checkIcon) checkIcon.classList.remove('d-none');
                
                // If it's the label-as-card style
                if (card.tagName === 'LABEL') {
                    card.style.backgroundColor = 'rgba(141, 77, 45, 0.05)';
                    card.style.borderColor = '#8d4d2d';
                }
            }
        } else {
            if (card) {
                card.classList.remove('border-primary', 'bg-light');
                 const checkIcon = card.querySelector('.selected-indicator i');
                if (checkIcon) checkIcon.classList.add('d-none');
                
                if (card.tagName === 'LABEL') {
                    card.style.backgroundColor = '';
                    card.style.borderColor = 'rgba(13, 110, 253, 0.05)';
                }
            }
        }
    }

    // Helper: Mirror Options (Clone & Sync)
    function mirrorOptions(sourceSelector, targetId, wrapperClass = 'tabs-scroll-wrapper') {
        const target = document.getElementById(targetId);
        if (!target) return;

        target.innerHTML = ''; // Clear previous content

        // Select inputs
        const sourceInputs = document.querySelectorAll(sourceSelector);
        if (sourceInputs.length === 0) {
            target.innerHTML = '<p class="text-muted fst-italic">No s\'han trobat opcions.</p>';
            return;
        }

        // Create Wrapper & Buttons
        const wrapper = document.createElement('div');
        wrapper.className = wrapperClass; 

        const btnLeft = document.createElement('button');
        btnLeft.type = 'button';
        btnLeft.className = 'scroll-btn left';
        btnLeft.innerHTML = `<svg width="30px" height="30px" viewBox="-19.04 0 75.803 75.803" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-624.082 -383.588)"><path d="M660.313,383.588a1.5,1.5,0,0,1,1.06,2.561l-33.556,33.56a2.528,2.528,0,0,0,0,3.564l33.556,33.558a1.5,1.5,0,0,1-2.121,2.121L625.7,425.394a5.527,5.527,0,0,1,0-7.807l33.556-33.559A1.5,1.5,0,0,1,660.313,383.588Z" fill="#0c2c67"/></g></svg>`;

        const btnRight = document.createElement('button');
        btnRight.type = 'button';
        btnRight.className = 'scroll-btn right';
        btnRight.innerHTML = `<svg width="30px" height="30px" viewBox="-19.04 0 75.804 75.804" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-831.568 -384.448)"><path d="M833.068,460.252a1.5,1.5,0,0,1-1.061-2.561l33.557-33.56a2.53,2.53,0,0,0,0-3.564l-33.557-33.558a1.5,1.5,0,0,1,2.122-2.121l33.556,33.558a5.53,5.53,0,0,1,0,7.807l-33.557,33.56A1.5,1.5,0,0,1,833.068,460.252Z" fill="#0c2c67"/></g></svg>`;

        wrapper.appendChild(btnLeft);

        // Container (the "row" but scrollable)
        const row = document.createElement('div');
        row.className = 'row flex-nowrap overflow-auto g-3'; // Force nowrap for scroll
        row.style.scrollBehavior = 'smooth';
        row.style.scrollbarWidth = 'none'; // Hide scrollbar Firefox
        // Hide scrollbar Webkit
        const style = document.createElement('style');
        style.innerHTML = `
            .${wrapperClass} .row::-webkit-scrollbar { display: none; }
        `;
        wrapper.appendChild(style);

        sourceInputs.forEach(originalInput => {
            // Find container
            let itemContainer = originalInput.closest('.col-12, .col-md-6, .col-lg-4, .col-lg-3, .col-xl-3');
            // If inside a slider, it might be a swiper-slide or slick-slide. 
            // We want the CARD inside it, not the slide wrapper itself if it has absolute positioning etc.
            if (!itemContainer) itemContainer = originalInput.closest('.card');
            
            if (itemContainer) {
                // Clone the item
                const clone = itemContainer.cloneNode(true);
                
                // Cleanup Slider Classes from the clone container (if it was a slide)
                clone.classList.remove('swiper-slide', 'swiper-slide-active', 'swiper-slide-next', 'swiper-slide-prev', 'slick-slide', 'slick-current', 'slick-active');
                clone.style.width = ''; // Remove inline width from slider
                clone.style.height = ''; 
                
                // Ensure Card Style Matches
                const card = clone.querySelector('.card') || clone;
                if (card.classList.contains('card')) {
                    card.style.height = '100%'; // Ensure equal height in grid
                }

                // Fix Image Styling (User reported height issues)
                const img = clone.querySelector('img');
                if (img) {
                    // Force the standard height from CSS 
                    img.style.height = '260px'; 
                    img.style.width = '100%';
                    img.style.objectFit = 'cover';
                }
                
                // Process Inputs
                const inputs = clone.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    const originalId = input.id;
                    const newId = originalId + '_mgmt_' + targetId;
                    input.id = newId;
                    
                    // Update Labels
                    const labels = clone.querySelectorAll(`label[for="${originalId}"]`);
                    labels.forEach(l => l.setAttribute('for', newId));
                    if (input.parentElement.tagName === 'LABEL' && input.parentElement.getAttribute('for') === originalId) {
                        input.parentElement.setAttribute('for', newId);
                    }

                    // INITIAL STATE
                    input.checked = document.getElementById(originalId).checked;
                    updateVisualState(input);

                    // CHANGE LISTENER
                    input.addEventListener('change', function() {
                        const orig = document.getElementById(originalId);
                        if (orig) {
                             orig.checked = input.checked;
                             orig.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                        updateVisualState(input);
                        // Also update sibling radios if needed (to clear their highlight)
                        if (input.type === 'radio') {
                            const name = input.name;
                            // Find all radios with same name in this container
                            const siblings = target.querySelectorAll(`input[name="${name}"]`);
                            siblings.forEach(sib => updateVisualState(sib));
                        }
                    });
                });

                // Wrap in Col if needed
                if (!clone.classList.contains('col-12') && !clone.className.includes('col-')) {
                     const col = document.createElement('div');
                     col.className = 'col-8 col-md-5 col-lg-4 flex-shrink-0'; // Fixed width cols for scroll
                     col.appendChild(clone);
                     row.appendChild(col);
                } else {
                     // Even if it was a col in slider, reset to standard grid Col
                     clone.className = clone.className.replace(/col-\w+-\d+/g, ''); // Remove old col classes
                     clone.classList.add('col-8', 'col-md-5', 'col-lg-4', 'flex-shrink-0');
                     row.appendChild(clone);
                }
            }
        });

        wrapper.appendChild(row);
        wrapper.appendChild(btnRight);
        target.appendChild(wrapper);

        // --- ISOLATED SCROLL LOGIC FOR EXTERNAL PROVIDERS ONLY ---
        // We use tabs-scroll-wrapper-3 here. Excludes core.js generic listener.
        if (wrapperClass === 'tabs-scroll-wrapper-3') {
            const scrollAmount = 300;

            btnLeft.addEventListener('click', (e) => {
                 e.preventDefault();
                 row.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            });

            btnRight.addEventListener('click', (e) => {
                 e.preventDefault();
                 row.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            });

            function updateButtonVisibility() {
                 if (row.clientWidth === 0) return; // Skip if hidden
                 
                 // Hide Left arrow if at start
                 if (row.scrollLeft <= 1) {
                     btnLeft.style.display = 'none';
                 } else {
                     btnLeft.style.display = '';
                 }

                 // Hide Right arrow if at end
                 if (row.scrollWidth - row.clientWidth <= row.scrollLeft + 2) {
                     btnRight.style.display = 'none';
                 } else {
                     btnRight.style.display = '';
                 }
            }

            row.addEventListener('scroll', updateButtonVisibility);
            
            // Re-check visibility when element dimensions change (e.g. tab becomes active)
            if (typeof ResizeObserver !== 'undefined') {
                const observer = new ResizeObserver(() => {
                    updateButtonVisibility();
                });
                observer.observe(row);
            }
            
            // Initial check
            setTimeout(updateButtonVisibility, 100);
            setTimeout(updateButtonVisibility, 500); // Failsafe for slow renders
        }
    }


  /* =========================================
     SUMMARY GENERATION (IN-TAB)
  ========================================= */
  function updateTab7Summaries() {

    // 1. SYNC ROOMS -> #roomsSummary (Default Wrapper)
    mirrorOptions('#tab-5 .room-checkbox', 'roomsSummary');
    
    // 1b. SYNC SNACKS -> #snacksSummary (Default Wrapper)
    mirrorOptions('#tab-5 .snack-checkbox', 'snacksSummary');

    // NEW: Reactively update snacks if a room checkbox (mirrored) changes in this tab
    const roomInputs = document.querySelectorAll('#roomsSummary input');
    roomInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Short timeout to allow Tab 5 (original) to finish its handleRoomChange() 
            // which generates the Piscolabis options in Tab 5.
            setTimeout(() => {
                mirrorOptions('#tab-5 .snack-checkbox', 'snacksSummary');
            }, 300);
        });
    });
    
    // Auto-select "Yes" for roomsRented if any room is checked (VISUAL ONLY UPDATE)
    // We bind a listener to the container to update the "Voleu llogar?" radio dynamically
    const roomsContainer = document.getElementById('roomsSummary');
    if (roomsContainer) {
        // Run once
        updateRoomsRadio();
        // Run on change within container
        roomsContainer.addEventListener('change', updateRoomsRadio);
    }

    function updateRoomsRadio() {
        // Only infer from checkboxes if we are in "Yes" mode or to switch TO Yes
        // But we must also match the top-level toggle.
        const hasRooms = document.querySelectorAll('#roomsSummary input:checked').length > 0;
        const roomsYes = document.getElementById('roomsYes'); // Tab 7
        const roomsNo = document.getElementById('roomsNo');   // Tab 7
        const details = document.getElementById('roomsDetails'); // Tab 7 container
        
        if (hasRooms) {
            if (roomsYes) roomsYes.checked = true;
            if (details) details.style.display = 'block';
            
            // Should we sync back to Tab 5 toggle?
            const tab5Yes = document.getElementById('yes');
            if (tab5Yes && !tab5Yes.checked) {
                tab5Yes.checked = true;
                tab5Yes.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
    }

    // Explicit Sync for the Top-Level Toggle (Tab 5 #roomSelectionYes/#roomSelectionNo <-> Tab 7 #roomsYes/#roomsNo)
    const tab5Yes = document.getElementById('roomSelectionYes');
    const tab5No = document.getElementById('roomSelectionNo');
    const tab7Yes = document.getElementById('roomsYes');
    const tab7No = document.getElementById('roomsNo');
    const tab5Options = document.getElementById('roomOptions'); // Container in Tab 5
    const tab7Details = document.getElementById('roomsDetails'); // Container in Tab 7

    function syncRoomsToggle(source) {
        const isYes = (source === 'tab5') ? tab5Yes.checked : tab7Yes.checked;
        
        if (source === 'tab5') {
            if (isYes) {
                if (tab7Yes) tab7Yes.checked = true;
                if (tab7Details) tab7Details.style.display = 'block';
            } else {
                if (tab7No) tab7No.checked = true;
                if (tab7Details) tab7Details.style.display = 'none';
            }
        } else { // source === 'tab7'
             if (isYes) {
                if (tab5Yes) {
                    tab5Yes.checked = true;
                    // Trigger change to ensure Tab 5 logic runs (showing #roomOptions)
                    tab5Yes.dispatchEvent(new Event('change', { bubbles: true }));
                }
            } else {
                if (tab5No) {
                    tab5No.checked = true;
                    tab5No.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        }
    }

    if (tab5Yes) tab5Yes.addEventListener('change', () => syncRoomsToggle('tab5'));
    if (tab5No) tab5No.addEventListener('change', () => syncRoomsToggle('tab5'));
    
    if (tab7Yes) tab7Yes.addEventListener('change', () => syncRoomsToggle('tab7'));
    if (tab7No) tab7No.addEventListener('change', () => syncRoomsToggle('tab7'));
    
    // Initial Sync on Load (Tab 5 -> Tab 7 state)
    if (tab5Yes && tab5Yes.checked) syncRoomsToggle('tab5');



    // 2. SYNC APERITIF DECORATION (SUMMARY MODE)
    mirrorOptions('#tab-5 .aperitif-extra', 'review-aperitif-deco-selection');

    // 2b. SYNC CEREMONY EXTRAS (SUMMARY MODE)
    mirrorOptions('#tab-5 .ceremony-extra', 'review-ceremony-selection');

    // 2c. SYNC WELCOME DRINKS (Full Mirror as before) - Note: Welcome drinks uses dashed class '-2' in Tab 5, so mirror it here too.
    mirrorOptions('#tab-5 .welcome-drink', 'review-welcome-selection', 'tabs-scroll-wrapper-2');

    // 3. SYNC APERITIF FOOD (SUMMARY MODE)
    mirrorOptions('#tab-5 .aperitif-food', 'review-aperitif-food-selection');


    // 4. SYNC BANQUET EXTRAS -> #review-banquet-extras-selection
    mirrorOptions('#tab-5 .banquet-extra', 'review-banquet-extras-selection');

    // 5. SYNC PARTY EXTRAS
    // Target might be 'review-party-selection' or similar
    const partyTarget = document.getElementById('review-party-selection');
    let partyTargetId = 'review-party-selection';
    if (!partyTarget && document.getElementById('review-party-extras-selection')) {
        partyTargetId = 'review-party-extras-selection';
    } 
    // Fallback: If neither exists, assume it might be 'review-party-selection' and user will add it or I missed it.
    // I'll try to append if specific ID is missing? No, mirrorOptions handles missing target gracefully.
    mirrorOptions('#tab-5 .party-extra', partyTargetId);


    // 6. SYNC BANQUET LOCATION (Tab 4 -> Tab 7 REVISION)
    // We need bidirectional Sync here too? 
    // Tab 4: Indoor (indoorBanquet-radio) / Outdoor (outdoorBanquet-radio)
    // Tab 7: Interior (locationInterior) / Exterior (locationExterior)
    
    // Initial Sync (Tab 4 -> Tab 7)
    const indoorTab4 = document.getElementById('indoorBanquet-radio');
    const outdoorTab4 = document.getElementById('outdoorBanquet-radio');
    const indoorTab7 = document.getElementById('locationInterior');
    const outdoorTab7 = document.getElementById('locationExterior');
    
    if (indoorTab4 && indoorTab4.checked && indoorTab7) indoorTab7.checked = true;
    if (outdoorTab4 && outdoorTab4.checked && outdoorTab7) {
        outdoorTab7.checked = true;
        // Show warning if needed
        const exteriorWarning = document.getElementById('exteriorWarning');
        if (exteriorWarning) exteriorWarning.style.display = 'block';
    }

    // Add Listeners for Mgmt -> Tab 4 Sync
    function syncLocationToTab4() {
        if (indoorTab7 && indoorTab7.checked && indoorTab4) {
            indoorTab4.checked = true;
            indoorTab4.dispatchEvent(new Event('change', { bubbles: true }));
        }
        if (outdoorTab7 && outdoorTab7.checked && outdoorTab4) {
            outdoorTab4.checked = true;
            outdoorTab4.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }
    
    if (indoorTab7) indoorTab7.addEventListener('change', syncLocationToTab4);
    if (outdoorTab7) outdoorTab7.addEventListener('change', syncLocationToTab4);

    // 7. EXTERNAL SUPPLIERS TOGGLE (Tab 7)
    document.querySelectorAll('input[name="externalSuppliersToggle"]').forEach(radio => {
      radio.addEventListener('change', function () {
        const details = document.getElementById('externalSuppliersDetails');
        if (this.value === 'yes') {
            if(details) details.style.display = 'block';
        } else {
            if(details) details.style.display = 'none';
        }
      });
    });

    // 8. BUS SERVICE TOGGLE
    document.querySelectorAll('input[name="busService"]').forEach(radio => {
        radio.addEventListener('change', function () {
            const details = document.getElementById('busDetails');
            if (this.value === 'yes') {
                if(details) details.style.display = 'block';
            } else {
                if(details) details.style.display = 'none';
            }
        });
    });

    // 9. WELCOME SIGN TOGGLE
    document.querySelectorAll('input[name="welcomeSign"]').forEach(radio => {
        radio.addEventListener('change', function () {
            const options = document.getElementById('welcomeSignOptions');
            const external = document.getElementById('welcomeSignExternal');
            
            if (this.value === 'yes') {
                if(options) options.style.display = 'block';
                if(external) external.style.display = 'none';
            } else {
                if(options) options.style.display = 'none';
                if(external) external.style.display = 'block';
            }
        });
    });

    /* =========================================
       10. BANQUET SECTION LOGIC
    ========================================= */

    // 10a. MENU ICON DISPLAY
    function updateBanquetMenuDisplay() {
        // Find checked menu in Tab 2 (wrapper ID might vary, assume name="menuTypeRadio")
        const selectedMenu = document.querySelector('input[name="menuTypeRadio"]:checked');
        // const displayContainer = document.getElementById('banquetSelectedMenuDisplay');
        
        // if (displayContainer) {
        //     if (selectedMenu) {
        //         const cardLabel = document.querySelector(`label[for="${selectedMenu.id}"]`);
        //         const menuLabel = cardLabel ? cardLabel.querySelector('.card-title').innerText : 'Menú Seleccionat';
        //         const menuImgTag = cardLabel ? cardLabel.querySelector('img') : null;
        //         const menuImg = menuImgTag ? menuImgTag.src : ''; // Fallback image?
                
        //         displayContainer.innerHTML = `
        //             <div class="d-flex align-items-center gap-3 cursor-pointer" onclick="jQuery('#tab-2-tab').tab('show');">
        //                 ${menuImg ? `<img src="${menuImg}" class="rounded-circle border" style="width: 60px; height: 60px; object-fit: cover;">` : ''}
        //                 <div class="text-start">
        //                     <h6 class="mb-0 fw-bold text-dark">${menuLabel}</h6>
        //                     <small class="text-primary text-decoration-underline">Modificar selecció al Menú</small>
        //                 </div>
        //             </div>
        //         `;
        //     } else {
        //         displayContainer.innerHTML = '<span class="text-muted">Cap menú seleccionat. <a href="#" onclick="jQuery(\'#tab-2-tab\').tab(\'show\');">Anar a Menú</a> per triar.</span>';
        //     }
        // }
    }
    // Run on init and when Tab 7 is shown
    updateBanquetMenuDisplay();
    const tab7Btn = document.querySelector('button[data-bs-target="#tab-7"]');
    if(tab7Btn) tab7Btn.addEventListener('shown.bs.tab', updateBanquetMenuDisplay);

    // 10b. EXTERIOR WARNING
    const locRadios = document.querySelectorAll('input[name="banquetLocation"]');
    function checkBanquetLocation() {
        const selected = document.querySelector('input[name="banquetLocation"]:checked');
        const warning = document.getElementById('exteriorWarning');
        if(warning && selected) {
            warning.style.display = (selected.value === 'exterior') ? 'block' : 'none';
        }
    }
    locRadios.forEach(r => r.addEventListener('change', checkBanquetLocation));
    checkBanquetLocation(); // Init

    // 10c. MINUTES OPTIONS
    const minRadios = document.querySelectorAll('input[name="minutesChoice"]');
    function checkMinutesChoice() {
        const selected = document.querySelector('input[name="minutesChoice"]:checked');
        const options = document.getElementById('minutesTSOptions');
        if(options && selected) {
            options.style.display = (selected.value === 'torre-sever') ? 'block' : 'none';
        }
    }
    minRadios.forEach(r => r.addEventListener('change', checkMinutesChoice));
    checkMinutesChoice(); // Init

    // 10d. GUEST DETAILS TOGGLE w/ CLEAR
    const guestRadios = document.querySelectorAll('input[name="guestDetailsToggle"]');
    function checkGuestDetails() {
        const selected = document.querySelector('input[name="guestDetailsToggle"]:checked');
        const container = document.getElementById('guestDetailsContainer');
        const textarea = document.getElementById('guestDetails');

        if(container && selected) {
             if (selected.value === 'yes') {
                 container.style.display = 'block';
             } else {
                 container.style.display = 'none';
                 if(textarea) textarea.value = ''; // Clear logic
             }
        }
    }
    guestRadios.forEach(r => r.addEventListener('change', checkGuestDetails));
    checkGuestDetails(); // Init

    // 10e. GIFT MOMENTS GENERATOR
    const giftCountInput = document.getElementById('giftMomentsCount');
    const giftContainer = document.getElementById('giftMomentsContainer');
    
    if(giftCountInput && giftContainer) {
        giftCountInput.addEventListener('input', function() {
            const count = Math.min(parseInt(this.value) || 0, 10); // Cap at 10
            // Clear current (Simple generation)
            giftContainer.innerHTML = '';
            
            for(let i=1; i<=count; i++) {
                const html = `
                    <div class="card card-body bg-light mb-3 border">
                        <h6 class="fw-bold mb-2">Moment Regal ${i}</h6>
                        <div class="row g-2">
                            <div class="col-md-3">
                                <label class="small text-muted">Nom del moment</label>
                                <input type="text" class="form-control form-control-sm" name="giftMoment_${i}_name" placeholder="Ex: Entrega rams">
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted">Qui fa el regal?</label>
                                <input type="text" class="form-control form-control-sm" name="giftMoment_${i}_who" placeholder="Ex: Pares">
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted">A qui es fa?</label>
                                <input type="text" class="form-control form-control-sm" name="giftMoment_${i}_to" placeholder="Ex: Nuvis">
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted">Cançó</label>
                                <input type="text" class="form-control form-control-sm" name="giftMoment_${i}_song" placeholder="Ex: Títol">
                            </div>
                        </div>
                    </div>
                `;
                giftContainer.insertAdjacentHTML('beforeend', html);
            }
        });
    }



    // --- CUSTOM FILE UPLOAD TRANSLATION HELPER ---
    document.querySelectorAll('.file-input-translated').forEach(input => {
      input.addEventListener('change', function() {
        const fileName = this.files.length > 0 ? this.files[0].name : 'No s\'ha seleccionat cap arxiu';
        const display = this.parentElement.querySelector('.file-name-display');
        if (display) {
          display.textContent = fileName;
        }
      });
    });

  }
});


/* =========================================
   FULL SUMMARY MODAL
========================================= */

window.generateFullSummary = function () {
  const btn = document.getElementById('generateSummaryBtn');
  if (!btn) return;

  const originalHtml = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Generant...`;

  // Brief timeout to let the spinner render before the heavy DOM heavy lifting starts
  setTimeout(() => {
    try {
      renderSummaryModalInteractive();
    } catch (err) {
      console.error('Summary Generation Error:', err);
    } finally {
      btn.disabled = false;
      btn.innerHTML = originalHtml;
    }
  }, 100);
}

function renderSummaryModalInteractive() {
  const modalContent = document.getElementById('fullSummaryContent');
  if (!modalContent) return;

  modalContent.innerHTML = ''; // Fresh start

  const nav = document.createElement('ul');
  nav.className = 'nav nav-pills mb-3 gap-2 border-bottom pb-3';
  nav.id = 'summaryTabs';
  nav.setAttribute('role', 'tablist');

  const content = document.createElement('div');
  content.className = 'tab-content p-3 border rounded bg-white shadow-sm';
  content.id = 'summaryTabsContent';

  const tabs = [
    { id: 'tab-1', name: 'Pressupost' },
    { id: 'tab-2', name: 'MENÚ' },
    { id: 'tab-4', name: 'DECORACIÓ' },
    { id: 'tab-5', name: 'EXTRES' },
    { id: 'tab-6', name: 'PROVEÏDORS' },
    { id: 'tab-7', name: 'GESTIÓ' }
  ];

  let firstActive = false;

  tabs.forEach((tab, index) => {
    const originalPane = document.getElementById(tab.id);
    if (!originalPane) return;

    // Clone the entire pane
    const clone = originalPane.cloneNode(true);
    clone.classList.remove('show', 'active', 'fade', 'tab-pane'); // We wrap it ourselves

    // Remove elements not meant for summary
    clone.querySelectorAll('.static-hero, .wedding-cart-bottom-image, .cart-footer').forEach(el => el.remove());

    // Map IDs to avoid conflicts, including labels
    clone.id = `summary-${tab.id}`;
    clone.querySelectorAll('[id]').forEach(el => {
      const oldId = el.id;
      el.id = `summary-${oldId}`;
      const label = clone.querySelector(`label[for="${oldId}"]`);
      if (label) label.setAttribute('for', el.id);
    });

    // Helper visibility sync function
    const syncVisibility = () => {
      const originalEls = originalPane.querySelectorAll('*');
      const cloneEls = clone.querySelectorAll('*');
      originalEls.forEach((o, i) => {
        const c = cloneEls[i];
        if (!c) return;
        if (o.classList.contains('d-none')) c.classList.add('d-none');
        else c.classList.remove('d-none');
        if (o.style.display === 'none') c.style.display = 'none';
        else c.style.display = o.style.display;
      });
    };

    // Prepare inputs: initial sync + event binding
    const origInputs = originalPane.querySelectorAll('input, select, textarea');
    const cloneInputs = clone.querySelectorAll('input, select, textarea');

    origInputs.forEach((orig, i) => {
      const cInput = cloneInputs[i];
      if (!cInput) return;

      // Sync state initially
      if (orig.type === 'checkbox' || orig.type === 'radio') {
        cInput.checked = orig.checked;
      } else {
        cInput.value = orig.value;
      }

      // Read-only removed: enabled for synchronization
      cInput.disabled = false;
      cInput.classList.remove('bg-light');
      cInput.style.pointerEvents = 'auto';

      // Bi-directional sync: Clone to Original
      const handleSync = () => {
        if (orig.type === 'checkbox' || orig.type === 'radio') {
          orig.checked = cInput.checked;
        } else {
          orig.value = cInput.value;
        }
        // Trigger change on original to run its local logic
        orig.dispatchEvent(new Event('change', { bubbles: true }));
        // Refresh Cart
        if (window.weddingUpdateCart) window.weddingUpdateCart();
      };

      cInput.addEventListener('change', handleSync);
      if (orig.type === 'number' || orig.tagName === 'TEXTAREA') {
        cInput.addEventListener('input', handleSync);
      }
    });

    // Run initial sync
    syncVisibility();

    // Create the Tab Structure
    const isActive = !firstActive ? 'active' : '';
    const showActive = !firstActive ? 'show active' : '';
    if (!firstActive) firstActive = true;

    // Nav Link
    const li = document.createElement('li');
    li.className = 'nav-item';
    li.innerHTML = `
      <button class="nav-link ${isActive}" id="summary-tab-${index}" data-bs-toggle="tab" data-bs-target="#summary-pane-${index}" type="button" role="tab">
        ${tab.name}
      </button>
    `;
    nav.appendChild(li);

    // Content Pane
    const pane = document.createElement('div');
    pane.className = `tab-pane fade ${showActive}`;
    pane.id = `summary-pane-${index}`;
    pane.setAttribute('role', 'tabpanel');
    
    // Wrapper to ensure interactions are enabled
    const wrapper = document.createElement('div');
    wrapper.className = 'summary-clone-wrapper';
    wrapper.style.pointerEvents = 'auto';
    wrapper.appendChild(clone);
    
    pane.appendChild(wrapper);
    content.appendChild(pane);
  });

  modalContent.appendChild(nav);
  modalContent.appendChild(content);

  // Trigger Modal Show
  const modalEl = document.getElementById('summaryModal');
  if (modalEl && typeof bootstrap !== 'undefined') {
    const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
    modal.show();

    // NEW: Show the Save button in the footer (only if NOT locked)
    const saveBtn = document.getElementById('saveSummaryBtn');
    const isLocked = typeof weddingAjax !== 'undefined' && weddingAjax.menuLocked;
    if (saveBtn) {
      saveBtn.style.display = isLocked ? 'none' : 'block';
    }
  }
}

// End of generateFullSummary