document.addEventListener("DOMContentLoaded", function () {

  const roomRadios = document.querySelectorAll('input[name="wantRoom"]');
  const roomOptions = document.getElementById("roomOptions");
  const roomCheckboxes = document.querySelectorAll(".room-checkbox");
  const snackSection = document.getElementById("snackSection");
  const snackOptions = document.getElementById("snackOptions");

  // YES / NO toggle
  roomRadios.forEach(radio => {
    radio.addEventListener("change", function () {
      if (this.value === "yes") {
        roomOptions.classList.remove("hidden");
      } else {
        roomOptions.classList.add("hidden");
        snackSection.classList.add("hidden");
        roomCheckboxes.forEach(cb => cb.checked = false);
        snackOptions.innerHTML = "";
      }
    });
  });

  /* Room checkbox change */
    // roomCheckboxes.forEach(cb => {
    //   cb.addEventListener("change", function () {
    //     if (document.querySelectorAll(".room-checkbox:checked").length > 2) {
    //       this.checked = false;
    //       alert("You can select maximum 2 rooms.");
    //       return;
    //     }
    //     handleRoomChange();
    //   });
    // });
    const roomModal = document.getElementById("roomLimitModal");
    const roomOkBtn = document.getElementById("roomLimitOk");

    roomCheckboxes.forEach(cb => {
      cb.addEventListener("change", function () {
        // Fix: Scope to Tab 5 only to avoid counting Review tab clones
        const checkedRooms = document.querySelectorAll("#tab-5 .room-checkbox:checked");

        if (checkedRooms.length > 2) {
          this.checked = false; // undo the last check
          roomModal.classList.add("active"); // show modal
          return;
        }

        handleRoomChange(); // existing function
      });
    });

    // Close modal on OK
    roomOkBtn.addEventListener("click", () => {
      roomModal.classList.remove("active");
    });


  // Welcome Drinks 
  document.querySelectorAll('.welcome-drink').forEach(item => {
    item.addEventListener('change', () => {
      let total = 0;

      document.querySelectorAll('.welcome-drink:checked').forEach(i => {
        total += parseFloat(i.dataset.price);
      });

      console.log("Welcome drinks total per person:", total);
    });
  });

  // Init Burger/Donut/Pizza States (Disable hidden inputs on load)
  ['burgerMain', 'donutsMain'].forEach(id => {
      const main = document.getElementById(id);
      if(main) {
          // Trigger the logic to set initial disabled/hidden state
          main.dispatchEvent(new Event('change', { bubbles: true })); 
      }
  });

  // RUN INITIALIZATION FOR ROOMS/SNACKS
  handleRoomChange();
});


// Room selection logic
function handleRoomChange() {

  const checkboxes = document.querySelectorAll(".room-checkbox");
  // Fix: Scope to Tab 5
  const checkedBoxes = document.querySelectorAll("#tab-5 .room-checkbox:checked");
  const selectedCount = checkedBoxes.length;

  const snackSection = document.getElementById("snackSection");
  const snackOptions = document.getElementById("snackOptions");
  const discountAlert = document.getElementById("roomDiscountAlert");

  // 1. Logic for Pricing (Bundle)
  const bundleTotal = parseFloat(roomOptions.dataset.bundleTotal || 0);

  if (selectedCount === 2 && bundleTotal > 0) {
    // Apply Bundle Price (half of total per room)
    const pricePerRoom = bundleTotal / 2;
    checkboxes.forEach(cb => {
      cb.dataset.price = pricePerRoom;
    });
    if (discountAlert) discountAlert.classList.add('hidden');
  } else {
    // Standard Price (Restore Original)
    checkboxes.forEach(cb => {
      if (cb.dataset.originalPrice) {
        cb.dataset.price = cb.dataset.originalPrice;
      }
    });

    // Show alert if 1 is selected
    if (selectedCount === 1) {
      if (discountAlert) discountAlert.classList.remove('hidden');
    } else {
      if (discountAlert) discountAlert.classList.add('hidden');
    }
  }

    // 2. Logic for Snacks
    if (!snackSection || !snackOptions) return;

    // Get saved snacks from data attribute
    let savedSnacks = [];
    try {
        const savedDataAttr = snackSection.getAttribute('data-saved-snacks');
        if (savedDataAttr) {
            savedSnacks = JSON.parse(savedDataAttr);
        }
    } catch (e) {
        console.error("Error parsing saved snacks:", e);
    }

    snackOptions.innerHTML = "";

    if (selectedCount === 0) {
        snackSection.classList.add("hidden");
    } else {
        snackSection.classList.remove("hidden");

        let html = '<div class="row">';

        // Generate 1 snack option per selected room
        checkedBoxes.forEach((room, index) => {
            // Get Room Name for label
            const roomLabel = document.querySelector(`label[for="${room.id}"] h5`)?.textContent || `Habitació ${index + 1}`;
            const snackId = `snack_${room.id}`;
            const isChecked = savedSnacks.includes(snackId);

            html += `
            <div class="col-sm-3 col-md-6 mb-3">
              <div class="card option-card w-100 h-100 ${isChecked ? 'border-primary bg-light' : ''}">
                <input type="checkbox" id="${snackId}" name="snack[]" class="btn-check snack-checkbox" value="${snackId}" data-price="35" data-type="fixed" ${isChecked ? 'checked' : ''}>
                <label class="card-body text-center p-3 h-100" for="${snackId}">
                  <div class="menu-thumbnail mb-3">
                      <img src="https://placeholder.pics/svg/400x400" class="img-fluid rounded">
                  </div>
                  <h5 class="card-title">Piscolabis (${roomLabel})</h5>
                  <p class="price">+35€</p>
                </label>
              </div>
            </div>
          `;
        });

        html += '</div>';
        snackOptions.innerHTML = html;
    }

  // FORCE CART UPDATE:
  const tabContainer = document.getElementById('tab-5');
  if (tabContainer) {
    setTimeout(() => {
      tabContainer.dispatchEvent(new Event('change', { bubbles: true }));
    }, 0);
  }
}


// Burger Quantity
document.addEventListener('change', function (e) {

// McDonald's Logic Function
function updateBurgerLogic() {
  const burgerMain = document.getElementById('burgerMain');
  if (!burgerMain || !burgerMain.checked) return;

  const beefCheck = document.getElementById('beefBurger');
  const chickenCheck = document.getElementById('chickenBurger');
  const beefQtyInput = document.getElementById('beefBurgerQty');
  const chickenQtyInput = document.getElementById('chickenBurgerQty');
  const warning = document.getElementById('burgerMinWarning');

  if (!beefCheck || !chickenCheck || !beefQtyInput || !chickenQtyInput) return;

  // 1. Auto-Redistribution Rules (Only if values are 0 or both unchecked)
  const currentBeef = parseInt(beefQtyInput.value) || 0;
  const currentChicken = parseInt(chickenQtyInput.value) || 0;

  if (!beefCheck.checked && !chickenCheck.checked) {
    // Both unchecked -> Default to 30/30
    beefCheck.checked = true;
    chickenCheck.checked = true;
    beefQtyInput.value = 30;
    chickenQtyInput.value = 30;
    // Show containers
    const bQty = document.getElementById('beefQty');
    const cQty = document.getElementById('chickenQty');
    if(bQty) bQty.classList.remove('d-none');
    if(cQty) cQty.classList.remove('d-none');
    beefQtyInput.disabled = false;
    chickenQtyInput.disabled = false;
  } else if (beefCheck.checked && !chickenCheck.checked) {
    // Only Beef -> Force 60 if total is less
    if (currentBeef < 60) beefQtyInput.value = 60;
    chickenQtyInput.value = 0;
  } else if (!beefCheck.checked && chickenCheck.checked) {
    // Only Chicken -> Force 60 if total is less
    if (currentChicken < 60) chickenQtyInput.value = 60;
    beefQtyInput.value = 0;
  }

  // 2. Validation
  const beefVal = parseInt(beefQtyInput.value) || 0;
  const chickenVal = parseInt(chickenQtyInput.value) || 0;
  const total = beefVal + chickenVal;

  if (total < 60) {
    if (warning) warning.style.display = 'block';
  } else {
    if (warning) warning.style.display = 'none';
  }

  /* Call Global Cart Update directly to avoid generic event collisions with Elementor/GTranslate */
  setTimeout(() => {
    if (typeof window.weddingUpdateCart === 'function') {
      window.weddingUpdateCart();
    } else {
      // Fallback if core not ready
      const tab5 = document.getElementById('tab-5');
      if (tab5) tab5.dispatchEvent(new Event('change', { bubbles: true }));
    }
  }, 50);
}

// RUN ON LOAD
document.addEventListener('DOMContentLoaded', () => {
    // Small delay to ensure core.js has loaded and is ready
    setTimeout(updateBurgerLogic, 500);
});

// Burger Quantity & State persistence
document.addEventListener('change', function (e) {

  /* ---------- BURGERS MAIN ---------- */
  if (e.target.id === 'burgerMain') {
    const box = document.getElementById('burgerTypes');
    if(!box) return;
    box.classList.toggle('d-none', !e.target.checked);

    if (!e.target.checked) {
      box.querySelectorAll('input').forEach(i => {
        if (i.type === 'checkbox') i.checked = false;
        if (i.type === 'number') i.value = 0;
        i.disabled = true; 
      });
      box.querySelectorAll('[id$="Qty"]').forEach(d => {
          d.classList.add('d-none');
      });
      const warning = document.getElementById('burgerMinWarning');
      if (warning) {
        warning.style.display = 'none';
      }
    } else {
      // Re-enable main inputs
      box.querySelectorAll('input').forEach(i => i.disabled = false);
      updateBurgerLogic();
    }
  }

  /* ---------- BURGER TYPES ---------- */
  if (e.target.classList.contains('burger-type')) {
    const qtyBox = document.querySelector(e.target.dataset.target);
    if(qtyBox) {
        qtyBox.classList.toggle('d-none', !e.target.checked);
        const qtyInput = qtyBox.querySelector('input');
        if(qtyInput) {
            qtyInput.disabled = !e.target.checked; 
        }
    }
    updateBurgerLogic();
  }

  /* ---------- BURGER QUANTITIES ---------- */
  if (e.target.classList.contains('burger-qty')) {
    const beefQty = document.getElementById('beefBurgerQty');
    const chickenQty = document.getElementById('chickenBurgerQty');
    const warning = document.getElementById('burgerMinWarning');
    
    if(beefQty && chickenQty) {
        const total = (parseInt(beefQty.value) || 0) + (parseInt(chickenQty.value) || 0);
        if (total < 60) {
          if (warning) warning.style.display = 'block';
        } else {
          if (warning) warning.style.display = 'none';
        }
    }
    
    // Trigger Global Cart Update
    const tab5 = document.getElementById('tab-5');
    if(tab5) tab5.dispatchEvent(new Event('change', { bubbles: true }));
  }

  /* ---------- DONUTS ---------- */
  if (e.target.id === 'donutsMain') {
    const box = document.getElementById('donutsQty');
    if(box) {
        box.classList.toggle('d-none', !e.target.checked);
        const qtyInput = box.querySelector('input');
        if(qtyInput) {
            qtyInput.value = 0; // Reset to 0 extras
            qtyInput.disabled = !e.target.checked; // Disable if hidden
            // Trigger initial calculation
            qtyInput.dispatchEvent(new Event('input', { bubbles: true }));
        }
    }
  }

  if (e.target.id === 'donutExtrasQty') {
    const val = parseInt(e.target.value) || 0;
    const extra = val; // Direct mapping, no -50 needed
    const display = document.getElementById('donutsExtraPrice');
    if (display) display.textContent = extra;
  }

});

  /* ---------- DONUTS ---------- */
  if (e.target.id === 'donutsMain') {
    const box = document.getElementById('donutsQty');
    box.classList.toggle('d-none', !e.target.checked);
    const qtyInput = box.querySelector('input');
    if(qtyInput) {
        qtyInput.value = 0; // Reset to 0 extras
        qtyInput.disabled = !e.target.checked; // Disable if hidden
        // Trigger initial calculation
        qtyInput.dispatchEvent(new Event('input', { bubbles: true }));
    }
  }

  if (e.target.id === 'donutExtrasQty') {
    const val = parseInt(e.target.value) || 0;
    const extra = val; // Direct mapping, no -50 needed
    const display = document.getElementById('donutsExtraPrice');
    if (display) display.textContent = extra;
  }

});

/* ---------- HARD MIN RULES ---------- */
document.addEventListener('keydown', function (e) {
  if (!e.target.classList.contains('burger-qty') && !e.target.classList.contains('donut-qty')) return;

  // allow navigation keys
  if (
    ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'].includes(e.key)
  ) return;

  // only digits
  if (!/^\d$/.test(e.key)) {
    e.preventDefault();
    return;
  }

  // FIRST digit → replace 60 (not append)
  if (!e.target.dataset.edited) {
    e.target.value = '';
    e.target.dataset.edited = 'true';
  }
});


/* ---------- UX FIX (6090 bug) ---------- */
document.addEventListener('focus', function (e) {
  if (e.target.classList.contains('burger-qty') ||
    e.target.classList.contains('donut-qty')) {
    e.target.select();
  }
}, true);


/* =========================================
   REVIEW TAB UI LOGIC (Mirrors Tab 5)
========================================= */
document.addEventListener('DOMContentLoaded', function() {
    // 1. Rooms Review Toggle
    const roomRadiosReview = document.querySelectorAll('input[name="wantRoom_review"]');
    const roomOptionsReview = document.getElementById('roomOptions-review');
    const snackSectionReview = document.getElementById("snackSection-review");

    if(roomOptionsReview && snackSectionReview) {
        const toggleRooms = () => {
             const val = document.querySelector('input[name="wantRoom_review"]:checked')?.value;
             if(val === 'yes') {
                 roomOptionsReview.classList.remove('hidden');
             } else {
                 roomOptionsReview.classList.add('hidden');
                 snackSectionReview.classList.add('hidden');
                 // Optional: Uncheck items? Maybe not, to preserve state if they toggle back.
             }
        };
        
        roomRadiosReview.forEach(r => r.addEventListener('change', toggleRooms));
        // Init
        toggleRooms();
    }
    
    // 2. Burger Main Review Toggle
    const burgerMainReview = document.getElementById('burgerMain-review');
    const burgerTypesReview = document.getElementById('burgerTypes-review');
    if(burgerMainReview && burgerTypesReview) {
        const toggle = () => {
            if(burgerMainReview.checked) burgerTypesReview.classList.remove('d-none');
            else burgerTypesReview.classList.add('d-none');
        };
        burgerMainReview.addEventListener('change', toggle);
        toggle(); // Init
    }

    // 3. Burger Types Review Toggle
    const burgerTypeChecks = document.querySelectorAll('.burger-type'); // Selects both Tab 5 and 7? 
    // Tab 5 uses IDs like beefBurger, Tab 7 uses beefBurger-review.
    // Let's target specifically by ID or class logic if shared.
    // The previous implementation utilized data-target.
    
    // 4. Donuts Review Toggle
    const donutsMainReview = document.getElementById('donutsMain-review');
    const donutsQtyReview = document.getElementById('donutsQty-review');
    const donutInputReview = document.getElementById('donutExtrasQty-review');
    const donutPriceReview = document.getElementById('donutsExtraPrice-review');

    if(donutsMainReview && donutsQtyReview) {
        const toggle = () => {
            if(donutsMainReview.checked) donutsQtyReview.classList.remove('d-none');
            else donutsQtyReview.classList.add('d-none');
        };
        donutsMainReview.addEventListener('change', toggle);
        toggle();
    }
    
    // Donut Price Calc (Review)
    if(donutInputReview && donutPriceReview) {
        const updatePrice = () => {
            const val = parseInt(donutInputReview.value) || 0;
            const extra = Math.max(0, val - 50);
            const price = extra * 1; 
            donutPriceReview.textContent = price;
        };
        ['input', 'change'].forEach(evt => donutInputReview.addEventListener(evt, updatePrice));
    }
});


/* =========================================
   TAB 5 ↔ TAB 7 BIDIRECTIONAL SYNCHRONIZATION
========================================= */

// Global flag to prevent infinite loops during sync
window.isSyncing = false;

document.addEventListener('DOMContentLoaded', function() {
    initBidirectionalSync();
});

function initBidirectionalSync() {
    
    // 1. CHECKS & RADIO MAPPING
    // Format: { 'Tab5_ID': 'Tab7_ID' }
    // OR for Radios: handle separately by Name
    
    const syncMap = {
        // --- Single Checkboxes (Extras) ---
        'extra-room-bride': 'extra-room-bride-review',
        'extra-room-groom': 'extra-room-groom-review',
        
        // Welcome Drinks
        'extra-drink-beer': 'extra-drink-beer-review',
        'extra-drink-aperol': 'extra-drink-aperol-review',
        
        // Ceremony
        'extra-ceremony-general': 'extra-ceremony-general-review',
        'extra-ceremony-espart': 'extra-ceremony-espart-review',
        'extra-ceremony-beige': 'extra-ceremony-beige-review',
        'extra-ceremony-candles': 'extra-ceremony-candles-review',
        'extra-ceremony-macrame': 'extra-ceremony-macrame-review',
        
        // Aperitif Deco
        'extra-aperitif-vespa': 'extra-aperitif-vespa-review',
        'extra-aperitif-mirror': 'extra-aperitif-mirror-review',
        'extra-aperitif-hats': 'extra-aperitif-hats-review',
        'extra-aperitif-pai-pai': 'extra-aperitif-pai-pai-review',
        'extra-aperitif-photocall': 'extra-aperitif-photocall-review',
        'extra-aperitif-polaroid': 'extra-aperitif-polaroid-review',
        'extra-aperitif-phone': 'extra-aperitif-phone-review', // Check ID validity compared to previous
        
        // Aperitif Food
        'extra-food-ham': 'extra-food-ham-review',
        'extra-food-cheese': 'extra-food-cheese-review',
        'extra-food-beer': 'extra-food-beer-review',
        'extra-food-aperol': 'extra-food-aperol-review',
        'extra-food-sangria': 'extra-food-sangria-review',
        
        // Banquet
        'extra-banquet-cava': 'extra-banquet-cava-review',
        
        // Party
        'extra-party-photobooth': 'extra-party-photobooth-review',
        'extra-party-mojitos': 'extra-party-mojitos-review',
        'extra-party-projector': 'extra-party-projector-review',
        'extra-party-sweet': 'extra-party-sweet-review',
        'extra-party-candy': 'extra-party-candy-review',
        'extra-party-croissants': 'extra-party-croissants-review',
        'extra-party-subway': 'extra-party-subway-review',
        
        // Special Items (McDonalds/Donuts)
        'burgerMain': 'burgerMain-review',
        'donutsMain': 'donutsMain-review',
        'beefBurger': 'beefBurger-review',
        'chickenBurger': 'chickenBurger-review'
    };

    // Execute Sync for Direct Mapped Checkboxes
    Object.keys(syncMap).forEach(id5 => {
        const id7 = syncMap[id5];
        linkCheckboxes(id5, id7);
    });

    // 2. INPUT MAPPING (Quantities)
    const inputMap = {
        'beefBurgerQty': 'beefBurgerQty-review',
        'chickenBurgerQty': 'chickenBurgerQty-review',
        'donutExtrasQty': 'donutExtrasQty-review'
    };

    Object.keys(inputMap).forEach(id5 => {
        const id7 = inputMap[id5];
        linkInputs(id5, id7);
    });

    // 3. SPECIAL RADIO GROUPS (Want Room?)
    linkRadioGroup('wantRoom', 'wantRoom_review');

}

/**
 * Links two checkboxes bidirectionally
 */
function linkCheckboxes(id1, id2) {
    const el1 = document.getElementById(id1);
    const el2 = document.getElementById(id2);

    if (!el1 || !el2) return;

    // Helper to sync
    const sync = (source, target) => {
        if (window.isSyncing) return;
        window.isSyncing = true;
        
        target.checked = source.checked;
        
        // Dispatch change to trigger any UI logic (like hiding/showing sub-sections)
        target.dispatchEvent(new Event('change', { bubbles: true }));
        
        setTimeout(() => window.isSyncing = false, 20);
    };

    // Listeners
    el1.addEventListener('change', () => sync(el1, el2));
    el2.addEventListener('change', () => sync(el2, el1));
    
    // Initial State Sync (Tab 5 Master if set)
    if(el1.checked !== el2.checked) {
        if(el1.checked) el2.checked = true; // Sync selection to review
        // Don't auto-uncheck from review to master on load to avoid data loss
    }
}

/**
 * Links two text/number inputs bidirectionally
 */
function linkInputs(id1, id2) {
    const el1 = document.getElementById(id1);
    const el2 = document.getElementById(id2);

    if (!el1 || !el2) return;

    const sync = (source, target) => {
        if (window.isSyncing) return;
        window.isSyncing = true;
        
        target.value = source.value;
        target.dispatchEvent(new Event('input', { bubbles: true }));
        target.dispatchEvent(new Event('change', { bubbles: true }));
        
        setTimeout(() => window.isSyncing = false, 20);
    };

    ['input', 'change'].forEach(evt => {
        el1.addEventListener(evt, () => sync(el1, el2));
        el2.addEventListener(evt, () => sync(el2, el1));
    });
}

/**
 * Links two Radio Groups by Name
 * name1: name attribute in Tab 5
 * name2: name attribute in Tab 7
 */
function linkRadioGroup(name1, name2) {
    const radios1 = document.querySelectorAll(`input[name="${name1}"]`);
    const radios2 = document.querySelectorAll(`input[name="${name2}"]`);

    if (!radios1.length || !radios2.length) return;

    const sync = (val) => {
        if (window.isSyncing) return;
        window.isSyncing = true;

        [name1, name2].forEach(n => {
            const rad = document.querySelector(`input[name="${n}"][value="${val}"]`);
            if(rad) {
                rad.checked = true;
                rad.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });

        setTimeout(() => window.isSyncing = false, 20);
    };

    // Bind all
    [...radios1, ...radios2].forEach(r => {
        r.addEventListener('change', function() {
            if(this.checked) sync(this.value);
        });
    });
}