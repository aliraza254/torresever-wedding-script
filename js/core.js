document.addEventListener('DOMContentLoaded', function () {
    // Generic Horizontal Scroll Logic for Tabs & Extra Options
    (function () {
		"use strict";
		function initHorizontalScroll() {
			document.querySelectorAll('.tabs-scroll-wrapper, .tabs-scroll-wrapper-2').forEach(wrapper => {
				const leftBtn = wrapper.querySelector('.scroll-btn.left');
				const rightBtn = wrapper.querySelector('.scroll-btn.right');
				let scrollContainer =
					wrapper.querySelector('.nav-tabs') ||
					wrapper.querySelector('.row') ||
					wrapper.querySelector('#weddingTab') ||
					wrapper.querySelector('#ceremonyOptions');
				
                if (!scrollContainer || !leftBtn || !rightBtn) return;
                
                // Logic to Check Scroll Visibility (Start/End)
                const checkVisibility = () => {
                    // Do not hide arrows if the container is currently hidden (e.g. inactive tab)
                    if (scrollContainer.clientWidth === 0) return;

                    // Tolerance of 1px for rounding issues
                    const maxScroll = scrollContainer.scrollWidth - scrollContainer.clientWidth;
                    const currentScroll = scrollContainer.scrollLeft;
                    
                    if (maxScroll <= 1) {
                        // No scroll needed at all
                         leftBtn.style.display = 'none';
                         rightBtn.style.display = 'none';
                         wrapper.classList.add('no-scroll');
                    } else {
                         wrapper.classList.remove('no-scroll');
                         
                         // Check Start (Left)
                         if (currentScroll <= 1) {
                             leftBtn.style.display = 'none';
                         } else {
                             leftBtn.style.display = ''; 
                         }
                         
                         // Check End (Right)
                         if (currentScroll >= maxScroll - 1) {
                             rightBtn.style.display = 'none';
                         } else {
                             rightBtn.style.display = '';
                         }
                    }
                };

                // Check initially
                checkVisibility();
                
                // Update on Scroll
                // Use onscroll to prevent stacking listeners
                scrollContainer.onscroll = checkVisibility;

                // Check on scroll (optional, but resize is key)
                // We will handle resize globally or by re-calling init.

				leftBtn.removeAttribute('disabled');
				rightBtn.removeAttribute('disabled');
				
                // Use onclick to prevent stacking event listeners
				leftBtn.onclick = (e) => {
					e.preventDefault();
					scrollContainer.scrollBy({ left: -300, behavior: "smooth" });
				};
				rightBtn.onclick = (e) => {
					e.preventDefault();
					scrollContainer.scrollBy({ left: 300, behavior: "smooth" });
				};
			});
		}
		// Initial
		initHorizontalScroll();
        
        // Check on Window Resize
        window.addEventListener('resize', initHorizontalScroll);

		// 🔍 Watch DOM changes (GTranslate, Elementor, AJAX etc)
		const observer = new MutationObserver(() => {
			initHorizontalScroll();
		});
		observer.observe(document.body, {
			childList: true,
			subtree: true
		});

        // Watch for Bootstrap tab changes to recalibrate scroll arrows when a tab becomes visible
        document.querySelectorAll('button[data-bs-toggle="tab"], a[data-bs-toggle="tab"]').forEach(tabEl => {
            tabEl.addEventListener('shown.bs.tab', function (event) {
                initHorizontalScroll();
            });
        });

	})();
    
    // ACTIVE TAB PERSISTENCE
    const postIdStr = typeof weddingAjax !== 'undefined' && weddingAjax.post_id ? weddingAjax.post_id : 'default';
    const activeTabKey = 'activeTab_' + postIdStr;
    const activeTab = localStorage.getItem(activeTabKey);
    if (activeTab) {
        // Trigger click on the saved tab
        const tabLink = document.querySelector(`.nav-link[href="${activeTab}"], .nav-link[data-bs-target="${activeTab}"]`);
        if (tabLink) {
            // Use Bootstrap Tab API if available, or click
             // Wait for BS
            setTimeout(() => {
                const triggerEl = document.querySelector(`.nav-link[href="${activeTab}"], .nav-link[data-bs-target="${activeTab}"]`);
                if(triggerEl) {
                    // BS5
                    if(typeof bootstrap !== 'undefined' && bootstrap.Tab) {
                        bootstrap.Tab.getInstance(triggerEl) || new bootstrap.Tab(triggerEl).show();
                    } else {
                        triggerEl.click();
                    }
                }
            }, 100);
        }
    }

    // Save on change
    document.querySelectorAll('button[data-bs-toggle="tab"], a[data-bs-toggle="tab"]').forEach(tab => {
        tab.addEventListener('shown.bs.tab', event => {
            const href = event.target.getAttribute('href') || event.target.dataset.bsTarget;
            localStorage.setItem(activeTabKey, href);
        });
    });
    
    if (window.weddingCoreInitialized) return;
    window.weddingCoreInitialized = true;
    
    // We get postId dynamically now. FORM_STORAGE_KEY is no longer a single key, but prefix.
    const FORM_STORAGE_PREFIX = 'wedding_form_';
    const CART_CONTAINER = document.getElementById('wedding-cart-items');
    const TOTAL_DISPLAY = document.getElementById('tab5-total');
    
    // Tab Names Mapping (Update these according to your actual tab names)
    const TAB_NAMES = {
        'tab-1': 'Pressupost',
        'tab-2': 'Menú casament',
        'tab-3': 'Documents',
        'tab-4': 'Decoració',
        'tab-5': 'Extres',
        'tab-6': 'Proveïdors',
        'tab-7': 'Gestió casament'
    };
    
    // 1. Initialize System
    setTimeout(() => {
        loadFormState();
        bindGlobalEvents();
        initGuestLimitValidation(); // Guest Limit UI Validation
        updateCart(); // Initial calculation
    }, 500);
    
    // 2. Bind Events to ALL inputs in the form
    function bindGlobalEvents() {
        // Listen to any input change in the form
        const handleUpdate = (e) => {
            const target = e.target;
            if (!target.matches('input, select, textarea')) return;
            
            // Add active class to parent option-card if it exists
            if (target.classList.contains('btn-check')) {
                const name = target.name;
                if (name) {
                    // Refresh ALL cards with this name to ensure state is consistent
                    document.querySelectorAll(`input[name="${name}"]`).forEach(cb => {
                        cb.closest('.option-card')?.classList.toggle('active', cb.checked);
                    });
                } else {
                    const optionCard = target.closest('.option-card');
                    if (optionCard) {
                        optionCard.classList.toggle('active', target.checked);
                    }
                }
            }

            // Save state immediately
            saveFormState();
            
            // If it's a priced item or guest count, update cart
            if (target.dataset.price || target.id === 'guestCount' || target.id === 'weddingAdults' || target.id === 'weddingChildren' || target.type === 'checkbox' || target.type === 'radio') {
                updateCart();
            }
        };

        document.body.addEventListener('change', handleUpdate);
        document.body.addEventListener('input', (e) => {
            // For number inputs with price, update on input for "Live" feel
            if (e.target.type === 'number' && e.target.dataset.price) {
                handleUpdate(e);
            }
        });
        
        // Handle Cart Removal Clicks
        if (CART_CONTAINER) {
            CART_CONTAINER.addEventListener('click', function (e) {
                const btn = e.target.closest('.btn-remove-cart-item');
                if (btn) {
                    e.preventDefault(); // FIX: Prevent form submission and page refresh
                    const targetId = btn.dataset.target;
                    
                    if (targetId === 'room-bundle') {
                         const bride = document.getElementById('extra-room-bride');
                         const groom = document.getElementById('extra-room-groom');
                         if (bride) bride.checked = false;
                         if (groom) groom.checked = false;
                         if (bride) bride.dispatchEvent(new Event('change', { bubbles: true }));
                         if (groom) groom.dispatchEvent(new Event('change', { bubbles: true }));
                         return;
                    }

                    const input = document.getElementById(targetId);
                    if (input) {
                        if (input.type === 'checkbox' || input.type === 'radio') {
                            input.checked = false; // Uncheck original
                        } else if (input.type === 'number') {
                            // Reset value to 0 or deduct pax (min visible)
                            input.value = input.dataset.deductPax || 0;
                        } else {
                            input.value = '';
                        }
                        // Trigger change event to update state and cart
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                        // Also trigger input for live calculations
                        input.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                }
            });
        }
    }
    
    // 3. Save State (AJAX + LocalStorage Debounced)
    let saveTimeout;
    function saveFormState() {
        if (window._isWeddingDataLoading) return; // Do not save while still initializing
        
        const tabsState = {};
        const currentPostId = typeof weddingAjax !== 'undefined' && weddingAjax.post_id ? weddingAjax.post_id : 'default';

        document.querySelectorAll('#weddingForm input, #weddingForm select, #weddingForm textarea').forEach(input => {
            if (!input.id && !input.name) return;
            // Fix: Exclude Review items from storage, but ALLOW Tab 7 (Management)
            if ((input.id && input.id.endsWith('-review'))) return;
            
            // Do NOT save readonly fields (like Total Staff) to prevent state conflicts
            if (input.readOnly) return;

            // Dependency Check: If input relies on a checkbox/radio being checked
            if (input.dataset.dependency) {
                const depEl = document.getElementById(input.dataset.dependency);
                // If dependency element exists and is NOT checked, do not save this value (keep state clean)
                if (depEl && (depEl.type === 'checkbox' || depEl.type === 'radio') && !depEl.checked) {
                    return;
                }
            }

            let key = input.id || input.name;
            if (input.type === 'radio' && input.name) {
                key = input.name;
            } else if (input.type === 'checkbox' && input.name && input.name.endsWith('[]')) {
                key = input.name;
            }
            const tabId = getInputTab(input) || 'other'; // Group by tab
            
            if (!tabsState[tabId]) {
                tabsState[tabId] = {};
            }

            if (input.type === 'checkbox' || input.type === 'radio') {
                if (input.checked) {
                    if (key.endsWith('[]')) {
                        if (!tabsState[tabId][key]) tabsState[tabId][key] = { checked: true, value: [] };
                        tabsState[tabId][key].value.push(input.value);
                    } else {
                        tabsState[tabId][key] = { checked: true, value: input.value };
                    }
                } else {
                    // Explicitly capture unchecked state for non-array checkboxes to prevent "ghosting"
                    if (input.type === 'radio') {
                         if (!tabsState[tabId][key] || !tabsState[tabId][key].checked) {
                             tabsState[tabId][key] = { checked: false, value: '' }; // Radios only care about checked value, keep empty if none checked
                         }
                    } else if (!key.endsWith('[]')) {
                        tabsState[tabId][key] = { checked: false, value: input.value };
                    }
                }
            } else {
                // Support array names for non-checkbox/radio inputs (e.g. text[])
                if (key.endsWith('[]')) {
                    if (!tabsState[tabId][key]) tabsState[tabId][key] = { value: [] };
                    tabsState[tabId][key].value.push(input.value);
                } else {
                    tabsState[tabId][key] = { value: input.value };
                }
            }
        });
        
        // Save each tab's state to localStorage under a unique key
        Object.keys(tabsState).forEach(tabId => {
            const storageKey = `${FORM_STORAGE_PREFIX}${tabId}_${currentPostId}`;
            localStorage.setItem(storageKey, JSON.stringify(tabsState[tabId]));
        });
        
        // 2. Backend (Debounced 2s)
        clearTimeout(saveTimeout);
        saveTimeout = setTimeout(() => {
            // Disabled Auto-Save as per user request (Save only on Submit)
        }, 2000);
    }
    
    // 4. Load State (AJAX Preferred > LocalStorage Fallback)
    function loadFormState() {
        if (typeof weddingAjax === 'undefined') {
            console.error('AJAX config missing');
            loadLocalStorageState(); // Fallback
            return;
        }
        
        jQuery.post(weddingAjax.ajax_url, {
            action: 'get_wedding_tab_data',
            nonce: weddingAjax.nonce
        }, function (response) {
            // Logic Update: Priority to LocalStorage unless Submitted/Locked
            if (response.success && response.data) {
                if (response.data.status === 'submitted') {
                    console.log('Status Submitted: Full Lock Applied');
                    if (response.data.data) applyState(response.data.data);
                    lockAllTabs(); // Full Lock
                } else if (weddingAjax.isDemo) {
                    console.log('Status Draft & View-Only (Demo): Partial Lock Applied');
                    if (response.data.data) applyState(response.data.data);
                    lockAllTabs('#tab-3, #tab-7, .wb-tab-content[data-tab="3"], .wb-tab-content[data-tab="7"]'); // Partial Lock for Demo
                } else {
                    console.log('Status Draft: Merging DB State and LocalStorage');
                    loadLocalStorageState(response.data.data);
                }

                // Handle Locks & Meta regardless of source
                if (response.data.locks) {
                    applyLocks(response.data.locks);
                }
            } else {
                console.log('No backend data, trying local');
                if (weddingAjax.canUse) loadLocalStorageState(null);
            }
        }).fail(function () {
            loadLocalStorageState();
        });
    }
    
    function lockAllTabs(targetSelector = null) {
        const isFullLock = !targetSelector;
        console.log(isFullLock ? 'Script Submitted. Locking ALL Tabs...' : `Partial Lock Applied to: ${targetSelector}`);
        
        // 1. Disable inputs, selects, textareas in target areas
        // Build a robust selector that applies suffixes to EACH target if multiple are provided via commas
        let selector;
        if (isFullLock) {
            selector = 'input, select, textarea, button';
        } else {
            // Split by comma and rebuild: "A, B" -> "A input, A select, B input, B select..."
            const targets = targetSelector.split(',').map(t => t.trim());
            const subSelectors = [];
            targets.forEach(t => {
                subSelectors.push(`${t} input`, `${t} select`, `${t} textarea`, `${t} button`);
            });
            selector = subSelectors.join(', ');
        }
        
        const allInputs = document.querySelectorAll(selector);
        
        allInputs.forEach(el => {
            // Exceptions (Always skip these regardless of target)
            if (el.closest('.doc-upload')) return; // Uploads handle their own locking
            if (el.classList.contains('nav-link')) return; // Tab nav links
            if (el.classList.contains('download-Filebtn')) return; // Download buttons
            if (el.id === 'wb-toggle') return; // Settings toggle
            if (el.closest('#wb-form-wrap')) return; // Settings form
            if (el.id === 'downloadPdfBtn') return; // PDF download always available
            if (el.id === 'downloadMenuPdfBtn') return; // Menu PDF download always available
            if (el.id === 'generateSummaryBtn') return; // Handled dynamically by checkDocumentsStatus
            if (el.classList.contains('btn-close') || el.hasAttribute('data-bs-dismiss')) return; // Modal close buttons
            
            // MENU TAB EXCEPTIONS (Only for Full Lock)
            if (isFullLock) {
                if (el.closest('#tab-2')) return; // Keep Menú tab unlocked until finalized
                if (el.id === 'cancelMenuChange' || el.id === 'confirmMenuChange') return; // Menu confirmation buttons
            }
            
            el.disabled = true;
        });
        
        // 2. Hide Save/Submit Buttons
        if (isFullLock) {
            // Hide all save buttons except Tab 2 (Menu) and PDF. Also hide final submit container.
            document.querySelectorAll('.save-tab:not(#tab-2 .save-tab), #finalSubmitBtn, #topSubmitBtn, #finalSubmitCon').forEach(btn => btn.style.display = 'none');
        } else {
            // For Partial Lock (Demo), hide save buttons ONLY in those tabs
            if (targetSelector) {
                const targets = targetSelector.split(',').map(t => t.trim());
                const btnSelectors = [];
                targets.forEach(t => {
                    btnSelectors.push(`${t} .save-tab`, `${t} button[type="submit"]`);
                });
                btnSelectors.push('#finalSubmitBtn', '#topSubmitBtn');
                const saveBtns = document.querySelectorAll(btnSelectors.join(', '));
                saveBtns.forEach(btn => btn.style.display = 'none');
            }
        }
        
        // 3. Show PDF Download Button (if submitted)
        if (isFullLock) {
            const pdfBtn = document.getElementById('downloadPdfBtn');
            if (pdfBtn) pdfBtn.style.display = '';
            
            // 4. Hide Deadline Warning
            const warning = document.getElementById('docDeadlineWarning');
            if (warning) warning.classList.add('d-none');
        }
    }
    
    function loadLocalStorageState(dbData = null) {
        window._isWeddingDataLoading = true;
        const currentPostId = typeof weddingAjax !== 'undefined' && weddingAjax.post_id ? weddingAjax.post_id : 'default';
        const tabKeys = ['tab-1', 'tab-2', 'tab-3', 'tab-4', 'tab-5', 'tab-6', 'tab-7', 'other'];
        
        // Start with DB Data as fallback
        const fullFormState = dbData || {};
        
        // Check for old legacy key to migrate if present (optional)
        const legacyStateRaw = localStorage.getItem('wedding_form_full_state');
        if (legacyStateRaw) {
            try {
                const legacyState = JSON.parse(legacyStateRaw);
                Object.assign(fullFormState, legacyState);
            } catch (e) {}
        }
        
        tabKeys.forEach(tabId => {
            const storageKey = `${FORM_STORAGE_PREFIX}${tabId}_${currentPostId}`;
            const raw = localStorage.getItem(storageKey);
            if (raw) {
                try {
                    const tabState = JSON.parse(raw);
                    // Local Storage overrides DB Data (most recent drafts)
                    Object.assign(fullFormState, tabState);
                } catch (e) { console.error(e); }
            }
        });

        // Always apply state if there is any aggregated state (either DB or local storage)
        if (Object.keys(fullFormState).length > 0) {
            try {
                applyState(fullFormState);
                
                // Allow a short delay for dynamic rows to settle before allowing saves
                setTimeout(() => {
                    window._isWeddingDataLoading = false;
                }, 1000);
            } catch (error) {
                console.error("Error loading state:", error);
                window._isWeddingDataLoading = false;
            }
        } else {
            window._isWeddingDataLoading = false;
        }
    }

    function applyState(state) {
        if (!state) return;
        
        Object.keys(state).forEach(key => {
            let data = state[key];
            if (!data) return;

            // Normalize data: handle both legacy (raw value) and current ({value: X}) formats
            let val = (typeof data === 'object' && data !== null && 'value' in data) ? data.value : data;
            
            // Critical Fix: Filter out corrupted "[object Object]" strings from previous bugs
            if (val === '[object Object]') val = '';
            if (Array.isArray(val)) {
                val = val.map(v => (v === '[object Object]' ? '' : v));
            }

            // Handle Array Inputs (name[])
            if (key.endsWith('[]')) {
                const arrInputs = document.querySelectorAll(`[name="${key}"]`);
                if (arrInputs.length > 0) {
                    arrInputs.forEach((input, index) => {
                        const targetVal = Array.isArray(val) ? val[index] : val;
                        if (targetVal !== undefined) {
                            if (input.type === 'checkbox' || input.type === 'radio') {
                                input.checked = Array.isArray(val) ? val.includes(input.value) : val == input.value;
                            } else {
                                input.value = targetVal;
                            }
                            // Trigger changes for dependencies (like summary updates)
                            input.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    });
                    return; 
                }
            }

            // Handle Regular Inputs
            const input = document.getElementById(key) || document.querySelector(`[name="${key}"]`);
            if (input) {
                if (input.type === 'radio') {
                    const radioToCheck = document.querySelector(`input[name="${key}"][value="${val}"]`);
                    if (radioToCheck) {
                        radioToCheck.checked = true;
                        radioToCheck.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                } else if (input.type === 'checkbox') {
                    const isChecked = (typeof data === 'object' && data.checked !== undefined) ? data.checked : (val === true || val === 'on' || val === 'yes');
                    input.checked = isChecked;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                } else {
                    // Prevent object strings
                    input.value = (typeof val === 'object' && val !== null) ? '' : val;
                    // Trigger change if needed
                    if (input.dataset.price || input.classList.contains('count-input') || input.name === 'wedding_room' ||
                        input.id === 'menuTestDate' ||
                        input.id === 'menuTestGuests' ||
                        input.id === 'guests_adults' ||
                        input.id === 'guests_children' ||
                        input.id === 'weddingAdults' ||
                        input.id === 'weddingChildren' ||
                        input.id === 'guests_staff_recommended' ||
                        input.id === 'guests_staff_external') {
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                }
            }
        });
        
        const modeSelect = document.getElementById('modeSelect');
        if (modeSelect) modeSelect.dispatchEvent(new Event('change'));
        
        document.dispatchEvent(new CustomEvent('wedding_state_loaded', { detail: state }));
    }
    
    function applyLocks(locks) {
        if (locks.menuTestDate) {
            const el = document.getElementById('menuTestDate');
            if (el) {
                el.disabled = true;
                el.title = "Data confirmada i bloquejada. Contacteu amb l'administrador per canvis.";
            }
        }
    }
    
    // Helper function to find which tab an input belongs to
    function getInputTab(input) {
        // Traverse up to find the tab pane
        let parent = input.closest('.tab-pane');
        if (parent && parent.id) {
            return parent.id; // e.g., "tab-1", "tab-2", etc.
        }
        return null;
    }
    
    // Helper for Price Formatting (ES-ES)
    function formatCurrency(amount) {
        return amount.toLocaleString('de-DE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // 5. Update Cart Logic - ORGANIZED BY TAB
    function updateCart() {
        if (!CART_CONTAINER || !TOTAL_DISPLAY) return;
        
        // Expose to window for direct calling (avoiding generic change events that might collide with Elementor)
        window.weddingUpdateCart = updateCart;
        
        CART_CONTAINER.innerHTML = ''; // Clear
        let total = 0;
        let hasItems = false;
        
        // Organize items by tab
        const itemsByTab = {};
        
        // Find all checked inputs with a label + Number inputs with price
        // Fix: Exclude Tab 7 (Review) and DISABLED inputs, and EXCLUDE anything inside #summaryModal
        const rawInputs = document.querySelectorAll('#tab-1 input:checked:not(:disabled), #tab-2 input:checked:not(:disabled), #tab-3 input:checked:not(:disabled), #tab-5 input:checked:not(:disabled), #tab-6 input:checked:not(:disabled), #tab-1 input[type="number"][data-price]:not(:disabled), #tab-2 input[type="number"][data-price]:not(:disabled), #tab-3 input[type="number"][data-price]:not(:disabled), #tab-4 input[type="number"][data-price]:not(:disabled), #tab-5 input[type="number"][data-price]:not(:disabled), #tab-6 input[type="number"][data-price]:not(:disabled), #tab-7 input[type="number"][data-price]:not(:disabled)');
        
        // Filter out summary modal clones
        const inputs = Array.from(rawInputs).filter(input => !input.closest('#summaryModal'));
        
        // ROOMS SPECIAL LOGIC (Check if both are selected)
        const brideRoom = document.getElementById('extra-room-bride');
        const groomRoom = document.getElementById('extra-room-groom');
        const isBrideSelected = brideRoom && brideRoom.checked && !brideRoom.disabled;
        const isGroomSelected = groomRoom && groomRoom.checked && !groomRoom.disabled;
        const isRoomBundle = isBrideSelected && isGroomSelected;

        // 1. Process Items First (Calculate Subtotal and organize by tab)
        inputs.forEach(input => {
            // Room Handling: If bundle active, skip individual room inputs
            if (isRoomBundle && (input.id === 'extra-room-bride' || input.id === 'extra-room-groom')) {
                return; 
            }

            // Fix: Exclude Menu Type Radios (Gourmet, Essència, Showcooking) from Cart
            if (input.name === 'menuTypeRadio' || input.name === 'menuTypeRadio[]') {
                return;
            }

            // Get tab information
            const tabId = getInputTab(input);
            const tabName = tabId ? (TAB_NAMES[tabId] || tabId) : 'Altres'; // Default to "Altres" if no tab found
            
            // Logic to find label text
            let labelText = input.dataset.label;
            if (!labelText) {
                // Try to find label by 'for' or parent
                const labelElement = document.querySelector(`label[for="${input.id}"]`) || input.closest('label');
                if (labelElement) {
                    // Clone to get text without child elements if any
                    labelText = labelElement.textContent.trim();
                    // Cleanup text (sometimes labels have extra info)
                    // Taking first line or h5 if exists
                    const h5 = labelElement.querySelector('h5, .card-title');
                    if (h5) labelText = h5.textContent.trim();
                }
            }
            if (!labelText) labelText = input.value; // Fallback
            
            // Price Logic
            let price = 0;
            // Default Price
            let basePrice = parseFloat(input.dataset.price);
            
            // Display Quantity Logic
            let displayQty = 1;
            
            // Per Unit Logic with Deductible (e.g., First 2 free)
            let multiplier = 1;
            if (input.dataset.type === 'simple_qty' || input.dataset.deductPax) {
                const qty = parseInt(input.value) || 0;
                displayQty = qty;
                const deduct = parseInt(input.dataset.deductPax) || 0;
                multiplier = Math.max(0, qty - deduct);
            }
            
            // Calculate Individual and Global Guest Counts
            const elAdults = document.getElementById('weddingAdults');
            const elChildren = document.getElementById('weddingChildren');
            const adults = parseInt(elAdults?.value) || 0;
            const children = parseInt(elChildren?.value) || 0;
            
            let globalGuests = 0;
            if (elAdults || elChildren) {
                globalGuests = adults + children;
            } else {
                // Fallback to legacy inputs
                const guestInput = document.getElementById('guestCount') || document.getElementById('totalNumber');
                globalGuests = guestInput ? (parseInt(guestInput.value) || 0) : 0;
            }

            // Tiered Pricing Logic
            if (input.dataset.priceAlt && input.dataset.threshold) {
                const threshold = parseInt(input.dataset.threshold);
                if (globalGuests < threshold) {
                    basePrice = parseFloat(input.dataset.priceAlt);
                }
            }
            
            // Determine if this is a Tab 5 per-person item
            // ALL Tab 5 extras are per-person EXCEPT rooms and explicitly 'fixed' items
            const isRoom = (input.id === 'extra-room-bride' || input.id === 'extra-room-groom');
            const isTab5PerPerson = (tabId === 'tab-5' && !isRoom && input.dataset.type !== 'fixed' && input.dataset.type !== 'simple_qty');
            
            // New logic: Check if the item explicitly has a price suffix indicating it's per person or per adult
            const suffixStr = (input.dataset.priceSuffix || '').toLowerCase();
            const isExplicitPerPersonSuffix = suffixStr.includes('/persona') || suffixStr.includes('/pers');
            const isAdultOnlySuffix = suffixStr.includes('/adult');

            // SPECIAL CASE: McDonald's
            const isMcDonalds = input.dataset.specialType === 'mcdonalds';
            let specialPriceLabel = input.dataset.priceLabel || '';
            let isSpecialPrice = isMcDonalds || !!specialPriceLabel;

            if (isMcDonalds) {
                const beef = document.getElementById('beefBurgerQty')?.value || 0;
                const chicken = document.getElementById('chickenBurgerQty')?.value || 0;
                displayQty = `${beef}/${chicken}`;
                price = 0;
                basePrice = 0;
                specialPriceLabel = "A consultar preu";
            } else if (!isNaN(basePrice)) {
                price = basePrice;
                // Per Person Logic (explicit per_person type OR explicit suffix OR all Tab 5 non-room/non-fixed)
                if (isAdultOnlySuffix) {
                    displayQty = adults > 0 ? adults : 1;
                    price = price * displayQty;
                } else if (input.dataset.type === 'per_person' || isExplicitPerPersonSuffix || !!input.dataset.priceSuffix?.includes('/persona') || isTab5PerPerson) {
                    displayQty = globalGuests > 0 ? globalGuests : 1;
                    price = price * displayQty;
                }
                // Simple Quantity / Deductible Logic
                else if (input.dataset.type === 'simple_qty') {
                    price = price * multiplier;
                }
            }

            
            // Price must be number
            if (isNaN(price)) price = 0;
            
            // Strict Filter
            const isForced = input.dataset.forceCart === 'true';
            if (price === 0 && !isForced && !isSpecialPrice) {
                return; // Skip this item
            }
            
            hasItems = true;
            total += price;
            
            // Add item to the appropriate tab group
            if (!itemsByTab[tabName]) {
                itemsByTab[tabName] = [];
            }

            // Calculate Item Tax (on final price)
            let taxPercent = parseFloat(input.dataset.taxPercent) || 0;
            let itemTax = 0;
            if (taxPercent > 0 && !isSpecialPrice) {
                itemTax = price * (taxPercent / 100);
            }
            
            total += (price + itemTax); // Add full amount to Main Total
            
            // Logic for "per persona" / "per adult" suffix in Extres (Tab 5) and explicitly marked extras
            let showPerPerson = isTab5PerPerson || isExplicitPerPersonSuffix || isAdultOnlySuffix;

            itemsByTab[tabName].push({
                id: input.id,
                label: labelText,
                price: price, // Total Price (after multiplication)
                unitPrice: basePrice, // Unit price before multiplication
                tax: itemTax,  // Tax Amount
                qty: displayQty,
                type: input.dataset.type, // Store type 
                showPerPerson: showPerPerson,
                tabId: tabId, // NEW: explicitly store source tabId
                prePrice: input.dataset.prePrice || '',
                priceSuffix: input.dataset.priceSuffix || '',
                isSpecialPrice: isSpecialPrice,
                specialPriceLabel: specialPriceLabel
            });
        });

        // Inject Room Bundle if applicable
        if (isRoomBundle) {
            const bundlePrice = 215.00;
            total += bundlePrice;
            // Get tax from bride room (assuming same tax)
            let bundleTax = 0;
            const brideTaxPercent = parseFloat(brideRoom.dataset.taxPercent) || 0;
            if (brideTaxPercent > 0) bundleTax = bundlePrice * (brideTaxPercent/100);
            total += bundleTax;

            const extrasTabName = TAB_NAMES['tab-5'];
            if (!itemsByTab[extrasTabName]) itemsByTab[extrasTabName] = [];
            
            itemsByTab[extrasTabName].unshift({ // Add to top
                id: 'room-bundle',
                label: 'Pack Habitacions (Núvia + Nuvi)',
                price: bundlePrice,
                unitPrice: bundlePrice, // FIXED: Ensure unitPrice is passed so formatCurrency doesn't crash
                tax: bundleTax,
                qty: 1,
                type: 'bundle',
                showPerPerson: false,
                prePrice: '',
                priceSuffix: ''
            });
            hasItems = true;
        }
        
        // 2. Render items as flat table
        const table = document.createElement('table');
        table.className = 'table table-bordered mb-0';
        table.style.backgroundColor = '#fff';
        
        const thead = document.createElement('thead');
        thead.innerHTML = `
            <tr style="background-color: #f3eee7;">
                <th class="fw-normal" style="color: #333; font-weight: 500;"><strong>Producte</strong></th>
                <th class="fw-normal" style="color: #333; font-weight: 500;"><strong>Preu</strong></th>
                <th class="fw-normal text-center" style="color: #333; font-weight: 500;"><strong>Quantitat</strong></th>
                <th class="fw-normal text-end" style="color: #333; font-weight: 500;"><strong>Total</strong></th>
            </tr>
        `;
        table.appendChild(thead);
        
        const tbody = document.createElement('tbody');
        
        // 2. Render items grouped by category
        Object.keys(itemsByTab).forEach(tabName => {
            const items = itemsByTab[tabName];
            if (items.length === 0) return;

            // Category Header Row
            const headerRow = document.createElement('tr');
            headerRow.style.backgroundColor = '#f9f5f0'; // Very subtle variant of the thead color
            headerRow.innerHTML = `
                <td colspan="4" class="fw-bold py-2 px-3" style="font-size: 0.8rem; color: #8d4d2d; letter-spacing: 0.5px;">
                    ${tabName.toUpperCase()}
                </td>
            `;
            tbody.appendChild(headerRow);

            items.forEach(item => {
                const itemTotal = item.price + item.tax;
                
                // Determine Preu text
                let preuDisplay = formatCurrency(item.unitPrice) + '€';
                if (item.isSpecialPrice) {
                    preuDisplay = item.specialPriceLabel;
                } else if (item.tabId === 'tab-5' && item.showPerPerson) {
                    const pre = item.prePrice ? item.prePrice + ' ' : '';
                    const suff = item.priceSuffix ? ' ' + item.priceSuffix : '';
                    preuDisplay = `${pre}${formatCurrency(item.unitPrice)}${suff}`;
                }

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="align-middle ps-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-dark" style="font-size: 0.9rem;">${item.label}</span>
                            <button type="button" class="btn btn-sm btn-link text-danger btn-remove-cart-item p-0 ms-2" data-target="${item.id}" title="Eliminar" style="text-decoration:none;">
                                <i class="fas fa-trash-alt" style="font-size: 0.75rem;"></i>
                            </button>
                        </div>
                    </td>
                    <td class="align-middle"><span class="text-muted" style="font-size: 0.9rem;">${preuDisplay}</span></td>
                    <td class="align-middle text-center"><span class="text-muted" style="font-size: 0.9rem;">${item.qty}</span></td>
                    <td class="align-middle text-end pe-3"><span class="text-dark fw-bold" style="font-size: 0.9rem;">${item.isSpecialPrice ? item.specialPriceLabel : (itemTotal > 0 ? formatCurrency(itemTotal) + '€' : '-')}</span></td>
                `;
                tbody.appendChild(tr);
            });
        });

        // 3. Taxes & Canons Section
        let sgaeBase = 250.00;
        let sgaeIva = 21.00;
        if (typeof weddingAjax !== 'undefined') {
            sgaeBase = parseFloat(weddingAjax.sgae_price) || 0;
            sgaeIva = parseFloat(weddingAjax.sgae_iva) || 0;
        }
        const sgaeTotal = sgaeBase * (1 + (sgaeIva / 100));
        total += sgaeTotal;

        // Taxes Category Header
        const taxesHeader = document.createElement('tr');
        taxesHeader.style.backgroundColor = '#f9f5f0';
        taxesHeader.innerHTML = `
            <td colspan="4" class="fw-bold py-2 px-3" style="font-size: 0.8rem; color: #8d4d2d; letter-spacing: 0.5px;">
                TAXES I CÀNONS
            </td>
        `;
        tbody.appendChild(taxesHeader);
        
        const sgaeRow = document.createElement('tr');
        sgaeRow.innerHTML = `
            <td class="align-middle ps-4"><span class="text-dark" style="font-size: 0.9rem;">Cànon SGAE & AGEDI</span></td>
            <td class="align-middle"><span class="text-muted" style="font-size: 0.9rem;">${formatCurrency(sgaeBase)}€</span></td>
            <td class="align-middle text-center"><span class="text-muted" style="font-size: 0.9rem;">1</span></td>
            <td class="align-middle text-end pe-3"><span class="text-dark fw-bold" style="font-size: 0.9rem;">${formatCurrency(sgaeTotal)}€</span></td>
        `;
        tbody.appendChild(sgaeRow);

        // 4. Total Row
        const totalRow = document.createElement('tr');
        totalRow.innerHTML = `
            <td class="align-middle fw-bold text-dark" style="font-size: 1rem; border-top: 2px solid #dee2e6;" colspan="3">Total</td>
            <td class="align-middle text-end fw-bold text-dark pe-3" style="font-size: 1.1rem; border-top: 2px solid #dee2e6;">${formatCurrency(total)}€</td>
        `;
        tbody.appendChild(totalRow);

        table.appendChild(tbody);
        CART_CONTAINER.appendChild(table);
        
        // 5. Display Total
        TOTAL_DISPLAY.textContent = formatCurrency(total);
        // Save raw total for backend
        TOTAL_DISPLAY.dataset.value = total;
    }
    
    // 6. Restore Save Button Functionality
    const saveBtn = document.querySelector('.save-tab');
    if (saveBtn) {
        saveBtn.addEventListener('click', function () {
            // Read from dataset (Raw Number) or parse if missing
            const totalText = TOTAL_DISPLAY.dataset.value || TOTAL_DISPLAY.textContent; 
            // If dataset.value is missing (legacy), try to parse formatted string
            let total = parseFloat(totalText);
            if (isNaN(total)) {
                // Try parse European
                total = parseFloat(totalText.replace(/\./g, '').replace(',', '.'));
            }
            if (isNaN(total)) total = 0;
            
            // Gather selected items for backend save
            const saveItems = {};
            // Fix: Exclude Review items from save to prevent duplicates in Admin
            const inputs = document.querySelectorAll('input[type="checkbox"]:checked, input[type="radio"]:checked');
            inputs.forEach(input => {
                if (input.id.endsWith('-review') || input.closest('#tab-7')) return;
                
                let labelText = input.dataset.label;
                // ... (Logic to get label duplicate from above or simplify) ...
                if (!labelText) {
                    const labelElement = document.querySelector(`label[for="${input.id}"]`);
                    if (labelElement) labelText = labelElement.textContent.trim();
                }
                saveItems[input.id] = {
                    title: labelText || input.value,
                    price: parseFloat(input.dataset.price) || 0,
                    value: input.value
                };
            });
            
            if (typeof weddingAjax === 'undefined') {
                alert('Error: AJAX configuration not found');
                return;
            }
            
            const data = {
                action: 'save_tab5_data',
                nonce: weddingAjax.nonce,
                tab5_data: {
                    items: saveItems,
                    total: total
                }
            };
            
            // Use jQuery or Fetch
            if (typeof jQuery !== 'undefined') {
                jQuery.post(weddingAjax.ajax_url, data, function (res) {
                    if (res.success) alert('Saved successfully!');
                    else alert('Error saving data');
                });
            }
        });
    }
    
    // 8. Submit Flow (Top & Bottom Buttons)
    // "Generar Resum Complet" -> Show key warning -> Then allow Modal/Submit
    const submitButtons = document.querySelectorAll('#topSubmitBtn, #generateSummaryBtn');
    submitButtons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            
            // Check if already in "Confirmation Mode"
            if (this.dataset.confirmed === 'true') {
                if (this.id === 'topSubmitBtn') {
                    const bottomBtn = document.getElementById('generateSummaryBtn');
                    if (bottomBtn) {
                        // Sync state if needed
                    }
                }
                
                // Open Modal
                const modal = new bootstrap.Modal(document.getElementById('summaryModal'));
                modal.show();
                
                if (typeof window.generateFullSummary === 'function') {
                    window.generateFullSummary();
                } else {
                    console.error('generateFullSummary function not found');
                }
            } else {
                // First Click: PROMPT WARNING
                // 1. Show Warning
                const warning = document.getElementById('docDeadlineWarning');
                if (warning) {
                    warning.classList.remove('d-none');
                    warning.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                
                // 2. Change Text of BOTH buttons
                submitButtons.forEach(b => {
                    b.innerHTML = '<i class="bi bi-check-circle"></i> Confirmar i Veure Resum';
                    b.classList.remove('btn-primary', 'btn-success');
                    b.classList.add('btn-warning', 'text-dark', 'fw-bold');
                    b.dataset.confirmed = 'true';
                });
            }
        });
    });
    
    // ==========================================
    // GLOBAL MODAL HELPERS
    // ==========================================
    window.showCustomConfirm = function(title, text, onConfirm, onCancel, iconClass) {
        const modal = document.getElementById('menuChangeModal');
        const modalText = document.getElementById('menuChangeText');
        const modalIcon = document.getElementById('menuChangeIcon');
        const btnCancel = document.getElementById('cancelMenuChange');
        const btnConfirm = document.getElementById('confirmMenuChange');

        if (!modal || !modalText || !btnCancel || !btnConfirm) {
            // Fallback
            if (confirm(text)) {
                if (onConfirm) onConfirm();
            } else {
                if (onCancel) onCancel();
            }
            return;
        }

        if(modal.querySelector('h5')) modal.querySelector('h5').innerText = title;
        modalText.innerText = text;
        
        // Icon Setup
        if (modalIcon) {
            if (iconClass) {
                modalIcon.className = 'mb-3 ' + iconClass; // e.g. text-warning
                // Simple mapping or raw innerHTML
                if (iconClass.includes('warning')) {
                    modalIcon.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i>'; // Removed text-warning from inner i to avoid double
                } else if (iconClass.includes('danger')) {
                    modalIcon.innerHTML = '<i class="bi bi-x-circle-fill"></i>';
                } else if (iconClass.includes('info')) {
                    modalIcon.innerHTML = '<i class="bi bi-info-circle-fill"></i>';
                } else {
                    modalIcon.innerHTML = ''; // Clear default
                }
            } else {
                modalIcon.innerHTML = ''; // No icon
                modalIcon.className = 'mb-3'; // Reset class
            }
        }
        
        // Setup Buttons
        btnCancel.style.display = 'inline-block';
        btnConfirm.innerText = 'Continuar'; 
        
        // Remove old listeners
        const newConfirm = btnConfirm.cloneNode(true);
        const newCancel = btnCancel.cloneNode(true);
        btnConfirm.parentNode.replaceChild(newConfirm, btnConfirm);
        btnCancel.parentNode.replaceChild(newCancel, btnCancel);

        newConfirm.addEventListener('click', () => {
             modal.classList.remove('active');
             if (onConfirm) onConfirm();
        });

        newCancel.addEventListener('click', () => {
             modal.classList.remove('active');
             if (onCancel) onCancel();
        });
        
        modal.classList.add('active');
    };

    window.showCustomAlert = function(title, text, onClose, iconClass) {
        const modal = document.getElementById('menuChangeModal');
        const modalText = document.getElementById('menuChangeText');
        const modalIcon = document.getElementById('menuChangeIcon'); // New
        const btnCancel = document.getElementById('cancelMenuChange');
        const btnConfirm = document.getElementById('confirmMenuChange');

        if (!modal) {
             alert(text);
             if (onClose) onClose();
             return;
        }

        if(modal.querySelector('h5')) modal.querySelector('h5').innerText = title;
        modalText.innerText = text;
        
        // Icon Setup
        if (modalIcon) {
            if (iconClass) {
               // Logic to inject icon HTML based on type/class
                if (iconClass.includes('success')) {
                    modalIcon.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i>';
                } else if (iconClass.includes('danger') || iconClass.includes('error')) {
                    modalIcon.innerHTML = '<i class="bi bi-x-octagon-fill text-danger"></i>';
                } else {
                    modalIcon.innerHTML = ''; 
                }
            } else {
                modalIcon.innerHTML = '';
            }
        }
        
        // Hide Cancel, Change Confirm to "OK"
        btnCancel.style.display = 'none';
        btnConfirm.innerText = 'D\'acord';
        
        // Reset Listeners
        const newConfirm = btnConfirm.cloneNode(true);
        btnConfirm.parentNode.replaceChild(newConfirm, btnConfirm);
        
        newConfirm.addEventListener('click', () => {
             modal.classList.remove('active');
             btnCancel.style.display = 'inline-block'; 
             if (onClose) onClose();
        });
        
        modal.classList.add('active');
    };

    // Final Submit in Modal -- REMOVED/DISABLED in favor of wedding-backend.js logic
    // const finalSubmitBtn = document.getElementById('finalSubmitBtn');
    // if (finalSubmitBtn) {
    //    finalSubmitBtn.addEventListener('click', function () { ... });
    // }
    
    function execute_wedding_script_final() {
        const finalBtn = document.getElementById('finalSubmitBtn');
        if (finalBtn) {
            finalBtn.disabled = true;
            finalBtn.textContent = 'Enviant...';
        }
        
        jQuery.post(weddingAjax.ajax_url, {
            action: 'lock_wedding_script',
            nonce: weddingAjax.nonce,
            post_id: weddingAjax.post_id
        }, function (res) {
            if (res.success) {
                lockAllTabs();
                
                // alert('Guió enviat correctament!') replacement
                window.showCustomAlert(
                    'Enviat!',
                    'Guió enviat correctament!',
                    function() {
                        // Hide Summary Modal after Alert closes
                        const modalEl = document.getElementById('summaryModal');
                        if (modalEl) {
                            // Close via Bootstrap API or raw ref
                             // If accessing bootstrap global
                             const bsModal = bootstrap.Modal.getInstance(modalEl);
                             if (bsModal) bsModal.hide();
                             else modalEl.classList.remove('show'); // Fallback
                        }
                    }
                );
            } else {
                // alert('Error...') replacement
                window.showCustomAlert(
                    'Error',
                    'Error: ' + (res.data.message || 'Unknown error'),
                    function() {
                        if (finalBtn) {
                            finalBtn.disabled = false;
                            finalBtn.textContent = 'Confirmar i Enviar';
                        }
                    }
                );
            }
        }).fail(function() {
             window.showCustomAlert('Error', 'S\'ha produït un error de xarxa.');
             if (finalBtn) {
                finalBtn.disabled = false;
                finalBtn.textContent = 'Confirmar i Enviar';
             }
        });
    }
});

// Back to Top button

(function () {
    "use strict";

    function initBackToTop() {
        const btn = document.getElementById('backToTop');
        if (!btn) return;

        // 🔥 FORCE ENABLE (GTranslate fix)
        btn.removeAttribute('disabled');
        btn.style.pointerEvents = 'auto';

        // Remove old click
        btn.onclick = null;

        btn.addEventListener('click', function (e) {
            e.preventDefault();

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    function toggleBackToTop() {
        const btn = document.getElementById('backToTop');
        if (!btn) return;

        // 🔥 GTranslate may disable again
        btn.removeAttribute('disabled');

        if (window.scrollY > 300) {
            btn.classList.add('show');
        } else {
            btn.classList.remove('show');
        }
    }

    // Initial run
    initBackToTop();
    toggleBackToTop();

    window.addEventListener('scroll', toggleBackToTop);

    // 🔍 DOM watcher (GTranslate, Elementor, AJAX)
    const observer = new MutationObserver(() => {
        initBackToTop();
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

})();

(function () {
    "use strict";

    document.addEventListener("DOMContentLoaded", function () {

        /* =====================
         * ELEMENTS
         * ===================== */
        const toggleBtn = document.getElementById("wb-toggle");
        const settingsBox = document.getElementById("wb-form-wrap");
        const tabButtons = document.querySelectorAll('[data-bs-toggle="tab"]');
        const menuNavList = document.getElementById("menu-nav-list");

        if (!toggleBtn || !settingsBox) {
            console.warn("Settings box elements not found");
            return;
        }

        let currentTab = 1;

        /* =====================
         * TOGGLE SIDEBAR
         * ===================== */
        toggleBtn.addEventListener("click", function (e) {
            e.preventDefault();
            settingsBox.classList.toggle("active");

            const icon = toggleBtn.querySelector("i");
            if (settingsBox.classList.contains("active")) {
                icon.classList.remove("fa-bars");
                icon.classList.add("fa-times");
            } else {
                icon.classList.remove("fa-times");
                icon.classList.add("fa-bars");
            }
        });

        /* =====================
         * CLOSE ON OUTSIDE CLICK
         * ===================== */
        document.addEventListener("click", function (e) {
            if (!settingsBox.contains(e.target) && !toggleBtn.contains(e.target)) {
                if (settingsBox.classList.contains("active")) {
                    settingsBox.classList.remove("active");
                    const icon = toggleBtn.querySelector("i");
                    icon.classList.remove("fa-times");
                    icon.classList.add("fa-bars");
                }
            }
        });

        /* =====================
         * SWITCH TAB CONTENT
         * ===================== */
        function switchSettingsContent(tabNumber) {
            const allContents = settingsBox.querySelectorAll(".wb-tab-content");
            allContents.forEach(c => (c.style.display = "none"));

            const activeContent = settingsBox.querySelector(
                `.wb-tab-content[data-tab="${tabNumber}"]`
            );

            if (!activeContent) return;

            activeContent.style.display = "flex";
            currentTab = tabNumber;

            /* 🔥 IMPORTANT: attach scroll listeners for ALL tabs */
            setTimeout(() => {
                attachScrollListeners();
            }, 50);

            /* Special handling for Tab 2 */
            if (tabNumber === 2) {
                detectAndPopulateMenuSections();
            }
        }

        /* =====================
         * BOOTSTRAP TAB EVENTS
         * ===================== */
        tabButtons.forEach(btn => {
            btn.addEventListener("shown.bs.tab", function () {
                const tabNumber =
                    this.getAttribute("data-tab-number") ||
                    this.getAttribute("data-bs-target").replace("#tab-", "");

                if (tabNumber) {
                    switchSettingsContent(parseInt(tabNumber, 10));
                }
            });
        });

        /* =====================
         * TAB 2 – MENU DETECTION
         * ===================== */
        function detectAndPopulateMenuSections() {
            if (!menuNavList) return;

            const menuTypeBoxes = document.querySelectorAll(
                'input[name="menuTypeRadio[]"]'
            );

            if (!menuTypeBoxes.length) {
                menuNavList.innerHTML = `
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-utensils mb-2" style="font-size:24px"></i>
                        <p class="mb-0 small">No menu options found</p>
                    </div>`;
                return;
            }

            let selectedMenus = [];

            menuTypeBoxes.forEach(box => {
                if (box.checked) selectedMenus.push(box.value);

                // When ANY menu is clicked, refresh navigation based on all selections
                box.addEventListener("change", function () {
                   let currentSelections = Array.from(document.querySelectorAll('input[name="menuTypeRadio[]"]:checked')).map(el => el.value);
                   updateMenuNavigation(currentSelections);
                });
            });

            if (selectedMenus.length > 0) {
                updateMenuNavigation(selectedMenus);
            } else {
                menuNavList.innerHTML = `
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-utensils mb-2" style="font-size:24px"></i>
                        <p class="mb-0 small">Please select a menu type</p>
                    </div>`;
            }
        }

        function updateMenuNavigation(menuTypes) {
            if (!menuNavList) return;
            
            if (!menuTypes || menuTypes.length === 0) {
                 menuNavList.innerHTML = `
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-utensils mb-2" style="font-size:24px"></i>
                        <p class="mb-0 small">Please select a menu type</p>
                    </div>`;
                 return;
            }

            let html = "";

            menuTypes.forEach(menuType => {
                const menuBox = document.getElementById(`menu-${menuType}`);
                if (!menuBox) return;

                const sections = menuBox.querySelectorAll(".menu-section");
                if (!sections.length) return;

                sections.forEach((section, i) => {
                    const titleEl = section.querySelector("h5, h6");
                    if (!titleEl) return;

                    // Ensure unique ID across different menus
                    if (!section.id) section.id = `menu-section-${menuType}-${i}`;

                    html += `
                        <a href="#" class="wb-nav-item" data-scroll-to="#${section.id}">
                            <i class="fas fa-utensils"></i>
                            <span>${titleEl.textContent.trim()}</span>
                        </a>`;
                });
            });

            menuNavList.innerHTML = html;
            attachScrollListeners();
        }
        /* =====================
         * ATTACH SCROLL LISTENERS
         * ===================== */

        function attachScrollListeners() {
            const navItems = document.querySelectorAll(
                ".wb-nav-item[data-scroll-to]"
            );

            navItems.forEach(item => {
                item.onclick = function (e) {
                    e.preventDefault();

                    const selector = this.getAttribute("data-scroll-to");
                    const target = document.querySelector(selector);

                    if (!target) {
                        console.warn("Scroll target not found:", selector);
                        return;
                    }

                    navItems.forEach(n => n.classList.remove("active"));
                    this.classList.add("active");

                    const top = target.offsetTop - 100;

                    window.scrollTo({
                        top: top,
                        behavior: "smooth"
                    });

                    if (window.innerWidth <= 768) {
                        setTimeout(() => {
                            settingsBox.classList.remove("active");
                            const icon = toggleBtn.querySelector("i");
                            icon.classList.remove("fa-times");
                            icon.classList.add("fa-bars");
                        }, 400);
                    }
                };
            });
        }

        /* =====================
         * SCROLL SPY (ACTIVE STATE)
         * ===================== */
        function highlightActiveSection() {
            const navItems = document.querySelectorAll(
                ".wb-nav-item[data-scroll-to]"
            );
            const pos = window.scrollY + 150;

            navItems.forEach(item => {
                const target = document.querySelector(
                    item.getAttribute("data-scroll-to")
                );
                if (!target) return;

                const top = target.offsetTop;
                const bottom = top + target.offsetHeight;

                if (pos >= top && pos < bottom) {
                    navItems.forEach(n => n.classList.remove("active"));
                    item.classList.add("active");
                }
            });
        }

        let scrollTimer;
        window.addEventListener("scroll", function () {
            clearTimeout(scrollTimer);
            scrollTimer = setTimeout(() => {
                if (currentTab >= 2) {
                    highlightActiveSection();
                }
            }, 100);
        });

        /* =====================
         * TAB 1 FORM
         * ===================== */
        const tab1Form = document.getElementById("wb-form-tab1");
        if (tab1Form) {
            tab1Form.addEventListener("submit", function (e) {
                e.preventDefault();
                const formData = new FormData(this);
                // WordPress requires 'action' to route to the correct handler
                formData.append('action', 'save_wedding_data');
                formData.append('nonce', weddingAjax.nonce);

                if (
                    typeof jQuery !== "undefined" &&
                    typeof weddingAjax !== "undefined"
                ) {
                    jQuery.ajax({
                        url: weddingAjax.ajax_url,
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success(res) {
                            if (res.success) {
                                alert("Settings saved!");
                            }
                        }
                    });
                }
            });
        }

        /* =====================
         * INIT
         * ===================== */
        switchSettingsContent(1);
        attachScrollListeners();

        console.log("Smart Wedding Navigation initialized ✔");
    });
})();

// Guest Limit Validation (Visual Only)
function initGuestLimitValidation() {
    const adultsInput = document.getElementById('weddingAdults');
    const childrenInput = document.getElementById('weddingChildren');
    if (!adultsInput || !childrenInput) return;

    const validate = () => {
        const limit = parseInt(adultsInput.dataset.limit) || 0;
        // Only validate if limit is set and > 0
        if (limit <= 0) return;

        const valAdults = parseInt(adultsInput.value) || 0;
        const valChildren = parseInt(childrenInput.value) || 0;
        const total = valAdults + valChildren;

        // Skip validation if both fields are still at default (0) — form data not yet loaded
        if (valAdults === 0 && valChildren === 0) {
            return;
        }

        if(total < limit) {
            const msg = `El nombre mínim de convidats és de ${limit} persones.`;

            [adultsInput, childrenInput].forEach(input => {
                
                // Find or Create Feedback Element
                const container = input.closest('.col-lg-4');
                let feedback = container.querySelector('.guest-limit-feedback');
                
                if(!feedback) {
                    feedback = document.createElement('div');
                    feedback.className = 'guest-limit-feedback invalid-feedback fw-bold d-block mt-1';
                    feedback.style.color = '#8d4d2d';
                    // Insert after input-group
                    const grp = input.closest('.input-group');
                    if(grp) grp.after(feedback);
                    else input.after(feedback);
                }
                feedback.textContent = msg;
            });

        } else {
            [adultsInput, childrenInput].forEach(input => {
                const container = input.closest('.col-lg-4');
                const feedback = container.querySelector('.guest-limit-feedback');
                if(feedback) feedback.remove();
            });
        }
    };

    adultsInput.addEventListener('input', validate);
    childrenInput.addEventListener('input', validate);
    
    // Run once on load
    validate();
}
