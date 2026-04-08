
document.addEventListener('DOMContentLoaded', function () {

  /* ===============================
    MENU FINALIZATION LOGIC
    After admin confirmation date, restrict to 1 menu only
  ================================ */
  const finalizationBanner = document.getElementById('menuFinalizationBanner');
  let isFinalizationMode = false;

  // Check if confirmation date has passed
  if (typeof weddingAjax !== 'undefined' && weddingAjax.finalConfDate) {
    // Append T00:00:00 to ensure date is parsed as local time midnight
    const confDate = new Date(weddingAjax.finalConfDate + 'T00:00:00');
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    confDate.setHours(0, 0, 0, 0);

    if (today >= confDate) {
      isFinalizationMode = true;
      const modeSel = document.getElementById('modeSelect');
      if (modeSel) {
          modeSel.value = 'casament';
          modeSel.disabled = true; // Lock dropdown so they can't revert to prova
          // Hide parent to avoid confusion if final
          if (modeSel.parentElement) {
            modeSel.parentElement.style.display = 'none';
          }
      }
    }
  }

  const menuSaveContainer = document.getElementById('menuSaveContainer');
  const saveMenuBtn = document.getElementById('saveMenuBtn');
  let menuLocked = (typeof weddingAjax !== 'undefined' && weddingAjax.menuLocked);

  function updateFinalizationBanner() {
    if (!isFinalizationMode || !finalizationBanner) return;

    if (menuLocked) {
      finalizationBanner.style.display = 'none';
      return;
    }

    finalizationBanner.style.display = 'block';
    const bannerText = finalizationBanner.querySelector('p');

    if (selectedMenus.length > 1) {
      if (bannerText) {
        bannerText.innerHTML = 'El termini de confirmació ha passat. Has de seleccionar <strong>només 1 menú</strong> per al casament. Si en tens més d\'un seleccionat, desmarca els sobrants.';
      }
      // Disable other tab saves until resolved
      document.querySelectorAll('.save-tab, #finalSubmitBtn, #topSubmitBtn').forEach(btn => {
        btn.disabled = true;
      });
      // Also dim the whole card
      const genCard = document.getElementById('generateSummary');
      if (genCard) {
        genCard.style.opacity = '0.5';
        genCard.style.pointerEvents = 'none';
      }
    } else {
      if (bannerText) {
        bannerText.innerHTML = 'El termini de confirmació ha passat. Si us plau, revisa les teves eleccions i assegura\'t que no excedeixes els límits del casament (ex: desselecciona opcions extra del tast).';
      }
      if (menuSaveContainer && !menuLocked && weddingAjax.finalConfDate) {
        menuSaveContainer.style.display = 'block';
      }
      // Re-enable real buttons
      document.querySelectorAll('.save-tab, #finalSubmitBtn, #topSubmitBtn').forEach(btn => {
        btn.disabled = false;
        btn.title = '';
      });
      // Unblock #generateSummaryBtn
      const genSum = document.getElementById('generateSummaryBtn');
      if (genSum) {
        genSum.disabled = false;
        genSum.title = '';
      }
      const genCard = document.getElementById('generateSummary');
      if (genCard) {
        genCard.style.opacity = '';
        genCard.style.pointerEvents = '';
      }
    }
  }

  function applyIndependentMenuLock() {
    if (!menuLocked) return;

    // Disable all inputs in Tab 2
    const tab2 = document.getElementById('tab-2');
    if (tab2) {
      tab2.querySelectorAll('input, select, textarea, button').forEach(el => {
        if (el.id !== 'saveMenuBtn' && el.id !== 'downloadMenuPdfBtn') {
          el.disabled = true;
          if (el.tagName === 'INPUT' && (el.type === 'checkbox' || el.type === 'radio')) {
             // Visual for locked state
             el.style.opacity = '0.7';
          }
        }
      });
    }

    // Hide unselected menu type cards completely
    document.querySelectorAll('input[name="menuTypeRadio[]"]').forEach(box => {
      const card = box.closest('.col-md-4');
      if (card && !box.checked) {
        card.style.display = 'none';
      }
    });

    // Hide things if locked
    const menuTypeContainer = document.getElementById('menuTypeContainer');
    if (menuTypeContainer) {
      const titleText = menuTypeContainer.querySelector('.title-text');
      if (titleText) titleText.style.display = 'none';
    }
    const menuSaveContainer = document.getElementById('menuSaveContainer');
    if (menuSaveContainer) {
      menuSaveContainer.style.display = 'none';
    }
    // Show Menu PDF download button when menu is locked
    const menuPdfContainer = document.getElementById('menuPdfContainer');
    if (menuPdfContainer) {
      menuPdfContainer.style.display = 'block';
    }

    if (finalizationBanner) {
      finalizationBanner.style.display = 'none';
    }

    // Update button state (though container is hidden, good to keep state consistent)
    if (saveMenuBtn) {
      saveMenuBtn.disabled = true;
      saveMenuBtn.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i> Menú Confirmat i Desat';
      saveMenuBtn.classList.remove('btn-primary');
      saveMenuBtn.classList.add('btn-success');
    }
  }

  function validateCategoryLimits() {
    let exceedsLimit = false;
    let errorMessage = '';
    
    if (selectedMenus.length !== 1) return { exceedsLimit, errorMessage };

    const activeMenuId = 'menu-' + selectedMenus[0];
    const activeMenuBox = document.getElementById(activeMenuId);
    
    if (activeMenuBox) {
      const sections = activeMenuBox.querySelectorAll('.menu-section');
      sections.forEach(sec => {
        const max = parseInt(sec.dataset.max);
        if (!max) return;
        const checkedCount = sec.querySelectorAll('input[type="checkbox"]:checked').length;
        if (checkedCount > max && !sec.querySelector('input[type="checkbox"]').disabled) { 
            // the second condition prevents counting globally disabled inputs as user errors, though they usually won't be disabled unless max is reached.
            // Wait, if an input is checked AND disabled (because of max limit), it's fine.
            // The limit is purely if checkedCount > max.
            exceedsLimit = true;
            const label = sec.querySelector('h5')?.innerText || 'una secció';
            errorMessage += `\n- ${label}: Tens ${checkedCount} opcions marcades, el màxim permès és ${max}.`;
        }
      });
    }
    return { exceedsLimit, errorMessage };
  }

  function updateSaveButtonState() {
     if (!saveMenuBtn || menuLocked) return;
     if (isFinalizationMode && selectedMenus.length === 1) {
         const v = validateCategoryLimits();
         if (v.exceedsLimit) {
            saveMenuBtn.disabled = true;
            saveMenuBtn.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i> Límits Excedits';
            saveMenuBtn.title = 'Desselecciona opcions per poder desar.';
            saveMenuBtn.classList.remove('btn-primary', 'btn-success');
            saveMenuBtn.classList.add('btn-danger');
         } else {
            saveMenuBtn.disabled = false;
            saveMenuBtn.innerHTML = '<i class="bi bi-save me-2"></i> Confirmar Menú Final';
            saveMenuBtn.title = '';
            saveMenuBtn.classList.remove('btn-danger', 'btn-success');
            saveMenuBtn.classList.add('btn-primary');
         }
     } else if (!isFinalizationMode) {
         saveMenuBtn.disabled = false;
         saveMenuBtn.innerHTML = '<i class="bi bi-save me-2"></i> Desar Selecció Prova';
         saveMenuBtn.classList.remove('btn-danger', 'btn-success');
         saveMenuBtn.classList.add('btn-primary');
     }
  }

  // Initial Checks
  const postIdStr = (typeof weddingAjax !== 'undefined' && weddingAjax.post_id) ? String(weddingAjax.post_id) : 'default';
  if (postIdStr && postIdStr !== 'default') {
    const menuPdfContainer = document.getElementById('menuPdfContainer');
    if (menuPdfContainer) {
      menuPdfContainer.style.display = 'block';
    }
  }

  applyIndependentMenuLock();

  // Handle Independent Menu Save
  if (saveMenuBtn) {
    saveMenuBtn.addEventListener('click', function() {
      if (selectedMenus.length !== 1) {
        if (window.showCustomAlert) window.showCustomAlert('Atenció', 'Has de seleccionar exactament 1 menú per desar la selecció.', null, 'text-warning');
        else alert('Has de seleccionar exactament 1 menú per desar la selecció.');
        return;
      }

      // Validate category limits using helper function
      const validation = validateCategoryLimits();
      if (validation.exceedsLimit) {
        if (window.showCustomAlert) window.showCustomAlert('Límit Excedit', 'Tens massa opcions seleccionades:' + validation.errorMessage + '\n\nSi us plau, desselecciona les opcions sobrants abans de desar (pot ser degut als límits de confirmació final de casament).', null, 'text-warning');
        else alert('Tens massa opcions seleccionades:' + validation.errorMessage + '\n\nSi us plau, desselecciona les opcions sobrants abans de desar (pot ser degut als límits de confirmació final de casament).');
        return;
      }

      const isFinal = isFinalizationMode;
      const confirmMsg = isFinal 
        ? 'Estàs segur que vols confirmar aquest menú definitivament? Un cop confirmat, ja no es podrà modificar.'
        : 'Estàs segur que vols desar aquest formulari per a la prova de menú? (El menú encara no estarà bloquejat i podràs canviar-ho més endavant)';
      
      const executeSave = () => {
        saveMenuBtn.disabled = true;
        saveMenuBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Desar...';

        // Gather all inputs in Tab 2, formatting them identically to global form save
        const menuSelections = {};
        const confirmedMenu = isFinal ? selectedMenus[0] : '';
        const otherMenus = ['gourmet', 'essencia', 'showcooking'].filter(m => !selectedMenus.includes(m));
        
        document.querySelectorAll('#tab-2 input, #tab-2 select, #tab-2 textarea').forEach(input => {
            if (input.id === 'saveMenuBtn') return;
            if (!input.id && !input.name) return;

            // Skip fields belonging to menus that were NOT checked at all
            let skip = false;
            for (let m of otherMenus) {
               if (input.name && input.name.toLowerCase().startsWith(m.toLowerCase() + '[')) skip = true;
               if (input.id && input.id.toLowerCase().startsWith(m.toLowerCase() + '-')) skip = true;
               if (input.id && input.id.toLowerCase() === `menu-${m.toLowerCase()}-radio`) skip = true;
               if (input.id && input.id.toLowerCase().startsWith(m.toLowerCase())) skip = true;
            }
            if (skip) return;

            const key = input.id || input.name;
            if (input.type === 'checkbox' || input.type === 'radio') {
                // ALWAYS send the checked status (true/false) so the server can uncheck things
                menuSelections[key] = { checked: input.checked, value: input.value };
            } else {
                menuSelections[key] = { value: input.value };
            }
        });

        jQuery.post(weddingAjax.ajax_url, {
          action: 'save_menu_final',
          nonce: weddingAjax.nonce,
          post_id: weddingAjax.post_id,
          menu_data: menuSelections,
          confirmed_menu: confirmedMenu,
          is_draft: !isFinal,
          selected_menus: selectedMenus
        }, function(res) {
          if (res.success) {
            if (res.data && res.data.post_id) {
                weddingAjax.post_id = res.data.post_id;
                // Reveal PDF button since data now exists
                const menuPdfContainer = document.getElementById('menuPdfContainer');
                if (menuPdfContainer) menuPdfContainer.style.display = 'block';
            }
            if (isFinal) {
                menuLocked = true;
                applyIndependentMenuLock();
            } else {
                saveMenuBtn.disabled = false;
                saveMenuBtn.innerHTML = '<i class="bi bi-calendar-check me-2"></i> Desar Menú i Confirmar selecció';
            }
            if (window.showCustomAlert) {
              window.showCustomAlert('Èxit', res.data.message || 'El menú s\'ha desat correctament.', null, 'text-success');
            } else {
              alert(res.data.message || 'El menú s\'ha desat correctament.');
            }
          } else {
            saveMenuBtn.disabled = false;
            saveMenuBtn.innerHTML = '<i class="bi bi-calendar-check me-2"></i> Desar Menú i Confirmar selecció';
            if (window.showCustomAlert) window.showCustomAlert('Error', 'Error al desar el menú: ' + (res.data || 'Error desconegut'), null, 'text-danger');
            else alert('Error al desar el menú: ' + (res.data || 'Error desconegut'));
          }
        }).fail(function() {
          saveMenuBtn.disabled = false;
          saveMenuBtn.innerHTML = '<i class="bi bi-calendar-check me-2"></i> Desar Menú i Confirmar selecció';
          if (window.showCustomAlert) window.showCustomAlert('Error', 'Error de connexió.', null, 'text-danger');
          else alert('Error de connexió.');
        });
      };

      if (window.showCustomConfirm) {
          window.showCustomConfirm('Confirmació', confirmMsg, executeSave, () => {}, 'text-warning');
      } else {
          executeSave();
      }
    });
  }

  /* ===============================
    MENU TYPE SWITCH (MAX 2 MENUS or 1 in finalization mode)
  ================================ */

  let selectedMenus = Array.from(document.querySelectorAll('input[name="menuTypeRadio[]"]:checked')).map(el => el.value);
  let pendingRadio = null;

  // Show finalization banner on load if needed
  updateFinalizationBanner();

  document.querySelectorAll('input[name="menuTypeRadio[]"]').forEach(box => {
    box.addEventListener('change', function (e) {
      const newValue = this.value;

      // 1. Bypass popup if this event was dispatched by JS during state restoration
      if (!e.isTrusted) {
          if (this.checked) {
              selectedMenus = [this.value];
              applyMenuChange();
          }
          return;
      }

      if (this.checked) {
        // ALWAYS ONLY ALLOW 1 MENU
        if (selectedMenus.length >= 1) {
          // STOP change → show modal
          this.checked = false;
          this.closest('.option-card')?.classList.remove('active'); // Revert UI highlight
          pendingRadio = this;

          const confirmMsg = 'Ja tens 1 menú seleccionat. Si canvies a aquest, es perdran totes les opcions del menú actual. Vols continuar?';

          if (window.showCustomConfirm) {
              window.showCustomConfirm(
                  "Canvi de menú",
                  confirmMsg,
                  // Confirm Action
                  () => {
                      // Reset old menu selections
                      selectedMenus.forEach(menu => resetMenuSelections(menu));
                      
                      // Uncheck previous
                      document.querySelectorAll('input[name="menuTypeRadio[]"]').forEach(cb => {
                          if (cb !== pendingRadio) {
                              cb.checked = false;
                              cb.closest('.option-card')?.classList.remove('active'); // Clear previous highlight
                          }
                      });

                      // Apply new menu
                      pendingRadio.checked = true;
                      pendingRadio.closest('.option-card')?.classList.add('active'); // Add highlight after confirm
                      selectedMenus = [pendingRadio.value];
                      applyMenuChange();
                      updateFinalizationBanner();
                      pendingRadio = null;
                  },
                  // Cancel Action
                  () => {
                      pendingRadio = null;
                  }
              );
          } else {
             if (confirm(confirmMsg)) {
                  selectedMenus.forEach(menu => resetMenuSelections(menu));
                  document.querySelectorAll('input[name="menuTypeRadio[]"]').forEach(cb => {
                      if (cb !== pendingRadio) {
                          cb.checked = false;
                          cb.closest('.option-card')?.classList.remove('active');
                      }
                  });
                  pendingRadio.checked = true;
                  pendingRadio.closest('.option-card')?.classList.add('active');
                  selectedMenus = [pendingRadio.value];
                  applyMenuChange();
                  updateFinalizationBanner();
                  pendingRadio = null;
             }
          }
        } else {
          // Allow adding (1st menu)
          selectedMenus.push(newValue);
          this.closest('.option-card')?.classList.add('active');
          applyMenuChange();
          updateFinalizationBanner();
        }
      } else {
        // Removing a menu
        selectedMenus = selectedMenus.filter(v => v !== newValue);
        this.closest('.option-card')?.classList.remove('active');
        resetMenuSelections(newValue); // clear its options
        applyMenuChange();
        updateFinalizationBanner();
      }
    });
  });

  function applyMenuChange() {
    document.querySelectorAll('.menu-box').forEach(menu => {
      menu.style.display = 'none';
      menu.classList.remove('active');
    });

    selectedMenus.forEach(menu => {
      const activeMenu = document.getElementById('menu-' + menu);
      if (activeMenu) {
        activeMenu.style.display = 'block';
        activeMenu.classList.add('active');
      }
    });
    updateSaveButtonState();
  }

  // Reset all selections in a given menu type
  function resetMenuSelections(menuValue) {
    if (!menuValue) return;
    const menuBox = document.getElementById('menu-' + menuValue);
    if (!menuBox) return;

    // Uncheck all checked checkboxes and radios
    menuBox.querySelectorAll('input:checked').forEach(input => {
      input.checked = false;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    // Reset number inputs to 0
    menuBox.querySelectorAll('input[type="number"]').forEach(input => {
      input.value = 0;
      input.dispatchEvent(new Event('input', { bubbles: true }));
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  }

  // OLD Modal Listeners Removed (replaced by generic helper)


  // ************** in Tab # 4 ************* */

  // ************** in Tab # 4 ************* */

  // Track current banquet selection
  let currentBanquetValue = document.querySelector('input[name="banquetTable"]:checked')?.id;

  function resetBanquetSelections(radioId) {
    if (!radioId) return;
    // Convert radio ID to section ID logic: "indoorBanquet-radio" -> "stepUp-indoorBanquet"
    const targetId = 'stepUp-' + radioId.replace('-radio', '');
    const menuBox = document.getElementById(targetId);
    if (!menuBox) return;

    const inputs = menuBox.querySelectorAll('input:checked');
    inputs.forEach(input => {
      input.checked = false;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  }

  /*
  document.querySelectorAll('input[name="banquetTable"]').forEach(radio => {
    // Click Handler: Verification Gate
    radio.addEventListener('click', function (e) {
      const newValue = this.id;

      if (newValue === currentBanquetValue) return;

      if (currentBanquetValue) {
        // Check previous section for selections
        const prevTargetId = 'stepUp-' + currentBanquetValue.replace('-radio', '');
        const prevBox = document.getElementById(prevTargetId);

        if (prevBox) {
          const hasSelections = prevBox.querySelectorAll('input:checked').length > 0;

          if (hasSelections) {
            e.preventDefault(); // Prevent direct switch until confirmed
            
            if (window.showCustomConfirm) {
                window.showCustomConfirm(
                    "Canvi de Banquet", // Title
                    "Si canvies el tipus de banquet, es perdran totes les opcions seleccionades del banquet actual. Vols continuar?", // Text
                    // Confirm
                    () => {
                       resetBanquetSelections(currentBanquetValue);
                       const newRadio = document.getElementById(newValue);
                       if (newRadio) {
                           newRadio.checked = true;
                           newRadio.dispatchEvent(new Event('change')); // Trigger logic
                       }
                    },
                    // Cancel
                    () => {
                       const prevRadio = document.getElementById(currentBanquetValue);
                       if (prevRadio) prevRadio.checked = true;
                    }
                );
            } else {
                if(confirm("Si canvies el tipus de banquet, es perdran totes les opcions seleccionades del banquet actual. Vols continuar?")) {
                       resetBanquetSelections(currentBanquetValue);
                       const newRadio = document.getElementById(newValue);
                       if (newRadio) {
                           newRadio.checked = true;
                           newRadio.dispatchEvent(new Event('change')); // Trigger logic
                       }
                } else {
                       const prevRadio = document.getElementById(currentBanquetValue);
                       if (prevRadio) prevRadio.checked = true;
                }
            }
            return;
          }
        }
      }
    });

    // Change Handler: Update State & Display
    radio.addEventListener('change', function () {
      if (this.checked) {
        currentBanquetValue = this.id;

        // Hide all menus
        document.querySelectorAll('.menu-box-2').forEach(menu => {
          menu.style.display = 'none';
        });

        // Build target ID
        const targetId = 'stepUp-' + this.id.replace('-radio', '');
        const target = document.getElementById(targetId);

        if (target) {
          target.style.display = 'block';
        }
      }
    });
  });
  */

  /* ===============================
     MODE SWITCH (PROVA / CASAMENT)
  ================================ */
  const modeSelect = document.getElementById('modeSelect');
  const sections = document.querySelectorAll('.menu-section');

  function setSectionLimits(mode) {
    sections.forEach(section => {
      let max;

      if (mode === 'casament') {
        max = parseInt(section.dataset.maxCasament);
      } else {
        max = parseInt(section.dataset.maxProva);
      }

      // Store active limit
      section.dataset.max = max || 0;

      // Reset selections when mode changes
      // NOTE: With Global Persistence, this Reset might be annoying if accidental. 
      // But keeping per user requirement of original design unless specified otherwise.
      section.querySelectorAll('input[type="checkbox"]').forEach(box => {
        // box.checked = false; // DISABLED: We want persistence now!
        box.disabled = false;
      });
    });
  }

  // Default mode = prova, UNLESS in Finalization Mode!
  if (isFinalizationMode) {
     setSectionLimits('casament');
  } else {
     setSectionLimits('prova');
  }

  if (modeSelect) {
    modeSelect.addEventListener('change', function () {
      setSectionLimits(this.value);
    });
  }


  /* ===============================
     CHECKBOX LIMIT LOGIC
  ================================ */
  document.addEventListener('change', function (e) {

    if (!e.target.matches('input[type="checkbox"]')) return;

    const section = e.target.closest('.menu-section');
    if (!section) return;

    const max = parseInt(section.dataset.max);
    if (!max) return;

    const checkboxes = section.querySelectorAll('input[type="checkbox"]');
    const checkedCount = section.querySelectorAll('input[type="checkbox"]:checked').length;

    checkboxes.forEach(box => {
      box.disabled = checkedCount >= max && !box.checked;
    });

    // Re-check global limits to disable/enable save button proactively
    updateSaveButtonState();
  });

  // Initial Check on Load
  if (isFinalizationMode && !menuLocked) {
      // Small timeout to ensure everything is rendered
      setTimeout(() => {
          const v = validateCategoryLimits();
          let title = 'Finalització del Menú Requerida';
          let message = 'El termini de confirmació final ha arribat. Si us plau, revisa la teva selecció per al dia del casament.';
          let alertType = 'text-info';

          if (v.exceedsLimit) {
              title = 'Acció Necessària: Límits Excedits';
              message = 'El termini de confirmació ha passat i tens massa opcions seleccionades del tast de menú:\n' + v.errorMessage + '\n\nSi us plau, **desselecciona les opcions extra** que vas triar per al tast per ajustar-te als límits del dia del casament.';
              alertType = 'text-warning';
          } else {
              message += '\n\nRecorda que has de **seleccionar un sol tipus de menú** (Gourmet, Essència o Showcooking) i assegurar-te que les opcions escollides són les definitives.';
          }

          if (window.showCustomAlert) {
              window.showCustomAlert(title, message, null, alertType);
          } else {
              alert(title + ': ' + message);
          }
          
          updateSaveButtonState();
      }, 800); 
  }
});

/* ===============================
  SHOW AND HIDE IMAGE
================================ */
document.addEventListener('change', function (e) {

  if (!e.target.matches('input[type="checkbox"]')) return;

  const checkbox = e.target;
  const section = checkbox.closest('.menu-section');
  if (!section) return;

  const container = section.querySelector('.image-container');
  if (!container) return;

  const imgSrc = checkbox.dataset.image;
  if (!imgSrc) return;

  // Ensure slider structure
  if (!container.querySelector('.slider')) {
    container.innerHTML = `
      <div class="slider">
        <div class="slider-track"></div>
      </div>
      <div class="slider-nav prev">&#10094;</div>
      <div class="slider-nav next">&#10095;</div>
    `;
  }

  const track = container.querySelector('.slider-track');
  const slideId = 'slide-' + checkbox.id;

  /* ADD SLIDE */
  if (checkbox.checked) {
    if (!track.querySelector('#' + slideId)) {
      const slide = document.createElement('div');
      slide.className = 'slide';
      slide.id = slideId;
      slide.innerHTML = `<img src="${imgSrc}" alt="">`;
      track.appendChild(slide);
    }
  }
  /* REMOVE SLIDE */
  else {
    const slide = track.querySelector('#' + slideId);
    if (slide) slide.remove();
  }

  initSlider(container);
});

function initSlider(container) {

  const track = container.querySelector('.slider-track');
  const slides = track.children;
  let index = 0;

  if (slides.length <= 1) {
    container.querySelector('.prev').style.display = 'none';
    container.querySelector('.next').style.display = 'none';
    track.style.transform = 'translateX(0)';
    return;
  }

  container.querySelector('.prev').style.display = 'flex';
  container.querySelector('.next').style.display = 'flex';

  container.querySelector('.prev').onclick = () => {
    index = index > 0 ? index - 1 : slides.length - 1;
    track.style.transform = `translateX(-${index * 100}%)`;
  };

  container.querySelector('.next').onclick = () => {
    index = index < slides.length - 1 ? index + 1 : 0;
    track.style.transform = `translateX(-${index * 100}%)`;
  };
}

/* =========================================
   MIN PAX LOGIC (Minimum Guests Requirement)
========================================= */
initMinPaxLogic();

function initMinPaxLogic() {
  // Find the guest count input (support different IDs used in potential variations)
  const guestInput = document.getElementById('guestCount') || document.getElementById('totalNumber');

  if (!guestInput) return;

  function checkMinPax() {
    const guests = parseInt(guestInput.value) || 0;
    const minPaxItems = document.querySelectorAll('[data-min-pax]');

    minPaxItems.forEach(item => {
      const minPax = parseInt(item.dataset.minPax);
      if (isNaN(minPax)) return;

      // Identify the target wrapper to style (card, option-card, etc.)
      // If the element having data-min-pax is the input itself
      let wrapper = item.closest('.option-card');
      // Fallback if not an option-card (e.g. standard form check)
      if (!wrapper) wrapper = item.closest('.form-check');
      if (!wrapper) wrapper = item.closest('.card'); // Last resort

      // Create or Find Overlay for UX
      let overlay = null;
      if (wrapper) {
        // Ensure wrapper is positioned relative for absolute overlay
        const computedStyle = window.getComputedStyle(wrapper);
        if (computedStyle.position === 'static') {
          wrapper.style.position = 'relative';
        }

        overlay = wrapper.querySelector('.min-pax-overlay');
        if (!overlay) {
          overlay = document.createElement('div');
          overlay.className = 'min-pax-overlay d-flex flex-column justify-content-center align-items-center text-center';
          // Inline styles for the overlay if not in CSS yet (or add to CSS)
          overlay.style.position = 'absolute';
          overlay.style.top = '0';
          overlay.style.left = '0';
          overlay.style.width = '100%';
          overlay.style.height = '100%';
          overlay.style.backgroundColor = 'rgba(255, 255, 255, 0.85)';
          overlay.style.zIndex = '10';
          overlay.style.borderRadius = 'inherit';
          overlay.style.backdropFilter = 'blur(2px)';
          overlay.style.display = 'none';

          overlay.innerHTML = `
                        <div class="p-3">
                            <i class="bi bi-lock-fill text-muted fs-2 mb-2"></i>
                            <h6 class="fw-bold text-dark mb-1">Mínim ${minPax} comensals</h6>
                            <small class="text-muted d-block">Aquesta opció requereix un mínim de ${minPax} convidats.</small>
                        </div>
                    `;
          wrapper.appendChild(overlay);
        }
      }

      // Logic: Disable or Enable
      if (guests < minPax) {
        // DISABLE
        if (item.tagName === 'INPUT') {
          if (item.checked) {
            item.checked = false;
            // Trigger event so other listeners (Cart, Core) update
            item.dispatchEvent(new Event('change', { bubbles: true }));
          }
          item.disabled = true;
        }

        if (wrapper) {
          wrapper.classList.add('min-pax-disabled');
          // wrapper.style.opacity = '0.6'; // Handled by overlay mostly
        }

        if (overlay) overlay.style.display = 'flex';

      } else {
        // ENABLE
        if (item.tagName === 'INPUT') {
          item.disabled = false;
        }

        if (wrapper) {
          wrapper.classList.remove('min-pax-disabled');
          // wrapper.style.opacity = '1';
        }

        if (overlay) overlay.style.display = 'none';
      }
    });
  }

  // Listen for guest count changes
  guestInput.addEventListener('change', checkMinPax);
  guestInput.addEventListener('input', checkMinPax);

  // Run immediately
  checkMinPax();
}

/* =========================================
  MENU TEST WARNINGS (Dates)
========================================= */
initMenuTestWarnings();

function initMenuTestWarnings() {
  const dateInput = document.getElementById('menuTestDate');
  const warningsContainer = document.getElementById('menuTestWarnings');

  if (!dateInput || !warningsContainer) return;

  // A. Set Min Date (Today + 20 Days restriction)
  const today = new Date();
  const minDate = new Date(today);
  minDate.setDate(today.getDate() + 20);

  // Format YYYY-MM-DD for input min attribute
  const minDateStr = minDate.toISOString().split('T')[0];
  dateInput.setAttribute('min', minDateStr);

  // B. Persistence Check (On Load)
  // Wait a tick to ensure core.js has potentially restored the value
  setTimeout(() => {
    if (dateInput.value) {
      // Trigger manual update
      updateWarnings.call(dateInput);
    }
  }, 100);

  // C. Change Listener
  dateInput.addEventListener('change', updateWarnings);

  function updateWarnings() {
    if (!this.value) {
      warningsContainer.innerHTML = '';
      return;
    }

    const selectedDate = new Date(this.value);

    // Calculate deadlines
    // 1. Confirm Menu Choice: 20 days BEFORE test
    const preDate = new Date(selectedDate);
    preDate.setDate(selectedDate.getDate() - 20);

    // 2. Finalize Wedding Menu: 15 days AFTER test
    const postDate = new Date(selectedDate);
    postDate.setDate(selectedDate.getDate() + 15);

    // Format dates (dd/mm/yyyy)
    const formatDate = (date) => {
      return date.toLocaleDateString('ca-ES', { day: '2-digit', month: '2-digit', year: 'numeric' });
    };

    warningsContainer.innerHTML = `
          <div class="alert alert-warning border-0 shadow-sm p-3 m-0 small cold-md-6">
              <div class="d-flex align-items-start">
                  <i class="bi bi-exclamation-triangle-fill text-warning me-2 mt-1"></i>
                  <div>
                      <strong>Termini d'elecció del menú:</strong><br>
                      Heu d'enviar la vostra elecció de menú sense modificacions i el nombre de persones abans del 
                      <span class="text-dark fw-bold">${formatDate(preDate)}</span> 
                      (20 dies abans del tast).
                  </div>
              </div>
          </div>
          
          <div class="alert alert-info border-0 shadow-sm p-3 mb-0 small cold-md-6">
              <div class="d-flex align-items-start">
                  <i class="bi bi-info-circle-fill text-info me-2 mt-1"></i>
                  <div>
                      <strong>Termini confirmació final:</strong><br>
                      Teniu fins al <span class="text-dark fw-bold">${formatDate(postDate)}</span> 
                      (15 dies després del tast) per enviar-nos l'elecció final del menú del casament.
                  </div>
              </div>
          </div>
        `;
  }
}
