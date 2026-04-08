<?php
$extra_price = get_option('wedding_menu_extra_person_price', '75');
$gourmet_img = get_option('wedding_menu_gourmet_image', 'https://placeholderimage.io/api/120/120/people/0/8d4d2d/ffffff/FFFFFF/png');
$essencia_img = get_option('wedding_menu_essencia_image', 'https://placeholderimage.io/api/120/120/people/0/8d4d2d/ffffff/FFFFFF/png');
$showcooking_img = get_option('wedding_menu_showcooking_image', 'https://placeholderimage.io/api/120/120/people/0/8d4d2d/ffffff/FFFFFF/png');

// Titles & Content for Menus
$gourmet_title = get_option('wedding_menu_gourmet_title', 'Menú Gourmet');
$gourmet_content = get_option('wedding_menu_gourmet_content', 'Inclou 12 Degustacions i 2 estacions durant l’aperitiu. Entrant, plat principal, sorbet i pastís nupcial durant el banquet.');

$essencia_title = get_option('wedding_menu_essencia_title', 'Menú Essència');
$essencia_content = get_option('wedding_menu_essencia_content', 'Inclou 15 Degustacions i 2 estacions durant l’aperitiu. Plat principal, sorbet i pastís nupcial durant el banquet.');

$showcooking_title = get_option('wedding_menu_showcooking_title', 'Menú Showcooking');
$showcooking_content = get_option('wedding_menu_showcooking_content', 'Inclou 2 estacions, 14 degustacions, 6 degustacions de showcooking i 1 estació de showcooking i pastís nupcial.');

// 1. Get Effective Prices (Override > Global)
$post_id = get_the_ID();
$global_adult = get_option('wedding_menu_price_adult_2026', '180');
$global_child = get_option('wedding_menu_price_children_2026', '50');
$global_min = get_option('wedding_menu_min_persons', '100');

$script_adult = get_post_meta($post_id, '_wedding_menu_price_adult', true);
$script_child = get_post_meta($post_id, '_wedding_menu_price_children', true);
$script_min = get_post_meta($post_id, '_wedding_menu_min_persons', true);

// Use script value if not empty, otherwise global
$price_adult = ($script_adult !== '') ? $script_adult : $global_adult;
$price_child = ($script_child !== '') ? $script_child : $global_child;
$min_persons = ($script_min !== '') ? $script_min : $global_min;
?>
<div class="tab-pane fade" id="tab-2" role="tabpanel" data-tab="2">

    <!-- Number of People -->
    <!-- Menu Test Configuration -->
    <div class="numberOfPeople mt-4 card p-4 shadow-sm border-0" style="background-color: #fcfcfc;">
        <h5 class="fw-bold mb-3 text-dark">Prova de Menú</h5>
        <p class="text-muted small mb-4">Aquest tast inclou 2 persones. A partir de la 3a persona, el preu és de <?php echo esc_html($extra_price); ?> persona. €/persona.</p>

        <div class="row g-4 align-items-start">
            <!-- Date Selection -->
            <div class="col-lg-6">
                <label for="menuTestDate" class="form-label fw-semibold text-dark">
                    Quini dia fareu el tast?
                </label>
                <div class="input-group">
                    <?php
                    // Fetch Menu Test Date
                    $script_post_id_var = get_query_var('script_post_id');
                    $target_id = $script_post_id_var ? $script_post_id_var : get_the_ID();
                    $menu_test_date = get_post_meta($target_id, '_menu_test_date', true);
                    ?>
                    <input type="date" class="form-control" name="menuTestDate" id="menuTestDate" value="<?php echo esc_attr($menu_test_date); ?>" readonly>
                </div>
            </div>
            <!-- Guest Count -->
            <div class="col-lg-6">
                <label for="menuTestGuests" class="form-label fw-semibold text-dark d-flex gap-2">
                    Quantes persones sereu?
                    <small class="text-muted d-block">
                        Aquest tast inclou 2 persones. A partir de la 3a persona, el preu és de <span class="text-primary fw-bold"><?php echo esc_html($extra_price); ?>€</span> per persona. Màxim 4 acompanyants.
                    </small>
                </label>
                <div class="input-group">
                    <input type="number" class="form-control"
                        name="menuTestGuests" id="menuTestGuests"
                        min="0" value="0"
                        data-label="Prova de Menú (Extres)"
                        data-price="<?php echo esc_attr($extra_price); ?>"
                        data-deduct-pax="2"
                        data-type="simple_qty">
                </div>
            </div>
            <div class="col-lg-12">
                <label for="menuNotes" class="form-label fw-semibold text-dark">
                    Notes
                </label>
                <div class="input-group">
                    <?php
                    // Fetch Menu Test Date
                    $script_post_id_var = get_query_var('script_post_id');
                    $target_id = $script_post_id_var ? $script_post_id_var : get_the_ID();
                    $menu_notes = get_post_meta($target_id, '_menu_notes', true);
                    ?>
                    <input type="text" class="form-control" name="menuNotes" id="menuNotes" placeholder="Com al·lèrgies o intoleràncies" value="<?php echo esc_attr($menu_notes); ?>">
                </div>
            </div>
            <div class="col-lg-12">
                <!-- Dynamic Warnings Container -->
                <div id="menuTestWarnings" class="my-3 d-flex gap-3 flex-md-nowrap flex-wrap"></div>
            </div>
        </div>

        <!-- WEDDING GUEST COUNT (NEW) -->
        <h5 class="fw-bold mb-3 text-dark">Dades del Casament</h5>
        <div class="row g-4">
            <div class="col-lg-4">
                <label for="weddingAdults" class="form-label fw-semibold text-dark">Adults</label>
                <div class="input-group">
                    <input type="number" class="form-control"
                        name="weddingAdults" id="weddingAdults"
                        min="0" value="0"
                        data-price="<?php echo esc_attr($price_adult); ?>"
                        data-label="Menú Adults"
                        data-type="simple_qty"
                        data-limit="<?php echo esc_attr($min_persons); ?>">
                </div>
                <small class="text-muted">Preu: <?php echo esc_html($price_adult); ?>€ / persona</small>
            </div>

            <div class="col-lg-4">
                <label for="weddingChildren" class="form-label fw-semibold text-dark">Nens</label>
                <div class="input-group">
                    <input type="number" class="form-control"
                        name="weddingChildren" id="weddingChildren"
                        min="0" value="0"
                        data-price="<?php echo esc_attr($price_child); ?>"
                        data-label="Menú Nens"
                        data-type="simple_qty"
                        data-limit="<?php echo esc_attr($min_persons); ?>">
                </div>
                <small class="text-muted">Preu: <?php echo esc_html($price_child); ?>€ / persona</small>
            </div>

            <div class="col-lg-4">
                <div class="d-flex align-items-center h-100">
                    <small class="d-block fw-bold text-uppercase text-muted" style="font-size:0.75rem;">Mínim Persones <span class="fs-4 fw-bold text-dark"><?php echo esc_html($min_persons); ?></span></small>
                </div>
            </div>
        </div>
    </div>
    <!-- Number of People -->
    <div class="mt-4 mb-4" id="menuTypeContainer">
        <label class="title-text">Selecciona el tipus de Menú</label>

        <div class="row g-3 mt-2">
            <!-- Gourmet Menu Option -->
            <div class="col-md-4">
                <div class="card option-card h-100">
                    <input type="checkbox" class="btn-check" name="menuTypeRadio[]" id="menu-gourmet-radio"
                        value="gourmet" autocomplete="off" data-force-cart="true"
                        data-price="130" data-type="per_person">
                    <label class="card-body text-center p-3 h-100" for="menu-gourmet-radio">
                        <div class="menu-thumbnail mb-3">
                            <img src="<?php echo esc_url($gourmet_img); ?>"
                                alt="<?php echo esc_attr($gourmet_title); ?>" class="img-fluid rounded">
                        </div>
                        <h5 class="card-title"><?php echo esc_html($gourmet_title); ?></h5>
                        <p class="card-text small text-muted"><?php echo esc_html($gourmet_content); ?></p>
                        <div class="selected-indicator mt-2">
                            <i class="fas fa-check-circle text-primary d-none"></i>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Essencia Menu Option (Tiered Pricing Example) -->
            <div class="col-md-4">
                <div class="card option-card h-100">
                    <input type="checkbox" class="btn-check" name="menuTypeRadio[]" id="menu-essencia-radio"
                        value="essencia" autocomplete="off" data-force-cart="true"
                        data-price="150" data-type="per_person"
                        data-price-alt="170" data-threshold="100">
                    <label class="card-body text-center p-3 h-100" for="menu-essencia-radio">
                        <div class="menu-thumbnail mb-3">
                            <img src="<?php echo esc_url($essencia_img); ?>"
                                alt="<?php echo esc_attr($essencia_title); ?>" class="img-fluid rounded">
                        </div>
                        <h5 class="card-title"><?php echo esc_html($essencia_title); ?></h5>
                        <p class="card-text small text-muted"><?php echo esc_html($essencia_content); ?></p>
                        <div class="selected-indicator mt-2">
                            <i class="fas fa-check-circle text-primary d-none"></i>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Showcooking Menu Option (Min Pax Example) -->
            <div class="col-md-4">
                <div class="card option-card h-100">
                    <input type="checkbox" class="btn-check" name="menuTypeRadio[]"
                        id="menu-showcooking-radio" value="showcooking" autocomplete="off" data-force-cart="true"
                        data-min-pax="100" data-price="180" data-type="per_person">
                    <label class="card-body text-center p-3 h-100" for="menu-showcooking-radio">
                        <div class="menu-thumbnail mb-3">
                            <img src="<?php echo esc_url($showcooking_img); ?>"
                                alt="<?php echo esc_attr($showcooking_title); ?>" class="img-fluid rounded">
                        </div>
                        <h5 class="card-title"><?php echo esc_html($showcooking_title); ?></h5>
                        <p class="card-text small text-muted"><?php echo esc_html($showcooking_content); ?></p>
                        <div class="selected-indicator mt-2">
                            <i class="fas fa-check-circle text-primary d-none"></i>
                        </div>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Finalization Banner (shown after admin confirmation date) -->
    <div id="menuFinalizationBanner" class="alert alert-danger border-0 shadow-sm p-4 mt-3" style="display:none;">
        <div class="d-flex align-items-start">
            <i class="bi bi-exclamation-octagon-fill text-danger me-3 mt-1" style="font-size:1.5rem;"></i>
            <div>
                <h6 class="fw-bold mb-1">⚠️ Finalització del Menú Requerida</h6>
                <p class="mb-0">El termini de confirmació ha passat. Has de seleccionar <strong>només 1 menú</strong> per al casament. Si en tens 2 seleccionats, desmarca'n un per continuar.</p>
            </div>
        </div>
    </div>

    <?php
    $dynamic_menus = wedding_get_dynamic_menu();
    foreach ($dynamic_menus as $menu_slug => $menu_data):
    ?>
        <div id="menu-<?php echo esc_attr($menu_slug); ?>" class="menu-box">
            <h3 class="title-text"><?php echo esc_html($menu_data['label']); ?></h3>
            <?php if (!empty($menu_data['menu_intro'])): ?>
                <div class="menu-intro mb-4 text-muted" style="font-style: italic; font-size: 1.1rem; line-height: 1.6;">
                    <?php echo wp_kses_post($menu_data['menu_intro']); ?>
                </div>
            <?php endif; ?>

            <?php 
            $last_group = '';
            foreach ($menu_data['sections'] as $sec_slug => $section): 
                $group = isset($section['group']) ? $section['group'] : '';
                $title = isset($section['title']) ? $section['title'] : '';
                
                // Render Group Header if it's the first time we encounter this group
                if (!empty($group) && $group !== $last_group): ?>
                    <div class="menu-pdf-header">
                        <span><?php echo esc_html($group); ?></span>
                    </div>
                <?php 
                $last_group = $group;
                endif;

                // Render Section Title if it's not the same as the group (to avoid "APERITIU" -> "APERITIU")
                // OR if there is no group but a title exists
                if (!empty($title) && $title !== $group): ?>
                    <div class="menu-pdf-header">
                        <span><?php echo esc_html($title); ?></span>
                    </div>
                <?php endif; ?>

                <?php
                // Constraints
                $max_prova = isset($section['constraints']['max_prova']) ? $section['constraints']['max_prova'] : 1;
                $max_casament = isset($section['constraints']['max_casament']) ? $section['constraints']['max_casament'] : 1;

                // Special Layout for Infantil
                if (strpos($sec_slug, 'infantil') !== false): ?>
                    <?php if (!empty($section['intro'])): ?>
                        <div class="section-intro mb-3 text-dark" style="font-size: 0.95rem;">
                            <?php echo wp_kses_post($section['intro']); ?>
                        </div>
                    <?php endif; ?>
                    <div class="row row-gap-4">
                        <div class="col-lg-12">
                            <!-- PLAT PRINCIPAL -->
                            <div class="menu-section mb-0"
                                data-max-prova="<?php echo esc_attr($max_prova); ?>"
                                data-max-casament="<?php echo esc_attr($max_casament); ?>"
                                id="<?php echo esc_attr($sec_slug . '-section'); ?>">
                                <h5>Plat Principal</h5>
                                <div class="form-parent">
                                    <div class="form-container">
                                        <?php foreach ($section['items'] as $item_id => $item): 
                                            $item_type = isset($item['type']) ? $item['type'] : 'checkbox';
                                            if ($item_type === 'header'): ?>
                                                <div class="menu-item-header mt-3 mb-1">
                                                    <strong><?php echo esc_html($item['label']); ?></strong>
                                                </div>
                                            <?php else: ?>
                                                <div class="form-check mb-0">
                                                    <input type="checkbox"
                                                        id="<?php echo esc_attr($item_id); ?>"
                                                        name="<?php echo esc_attr($menu_slug); ?>[<?php echo esc_attr($sec_slug); ?>][]"
                                                        value="<?php echo esc_attr($item['label']); ?>"
                                                        data-image="<?php echo esc_url($item['image']); ?>"
                                                        <?php if (!empty($item['extra_price'])) echo 'data-price="' . esc_attr($item['extra_price']) . '"'; ?>
                                                        <?php if (!empty($item['price_suffix'])) echo 'data-price-suffix="' . esc_attr($item['price_suffix']) . '"'; ?>>
                                                    <label for="<?php echo esc_attr($item_id); ?>">
                                                        <?php echo esc_html($item['label']); ?>
                                                        <?php if (!empty($item['extra_price'])): ?>
                                                            <span class="ms-1 fw-bold text-success">(+<?php echo esc_html($item['extra_price']) . esc_html($item['price_suffix'] ?? '€'); ?>)</span>
                                                        <?php endif; ?>
                                                    </label>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="image-container"></div>
                                </div>
                            </div>
                        </div>
                        <!-- Static Infantil Columns -->
                        <div class="col-lg-6 col-sm-6">
                            <div class="menu-section h-100 mb-0">
                                <h5>APERITIU</h5>
                                <div class="form-parent">
                                    <div class="form-container w-100">
                                        <ul>
                                            <li class="text-muted">PATATES FREGIDES CASOLANES</li>
                                            <li class="text-muted">CROQUETES DE PERNIL</li>
                                            <li class="text-muted">BOLES DE POLLASTRE CRUIXENT</li>
                                            <li class="text-muted">MINI HAMBURGUESES DE PORC DUROC AMB FORMATGE</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6">
                            <div class="menu-section h-100 mb-0">
                                <h5>POSTRES</h5>
                                <div class="form-parent">
                                    <div class="form-container w-100">
                                        <ul>
                                            <li class="text-muted">GELAT</li>
                                            <li class="text-muted">PASTÍS NUPCIAL</li>
                                            <li class="text-muted">BOSSA DE GOMINOLES</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6">
                            <div class="menu-section h-100 mb-0">
                                <h5>Begudes</h5>
                                <div class="form-parent">
                                    <div class="form-container w-100">
                                        <ul>
                                            <li class="text-muted">Aigua</li>
                                            <li class="text-muted">Refrescos I Sucs</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: // Standard Section 
                ?>
                    <div class="menu-section"
                        data-max-prova="<?php echo esc_attr($max_prova); ?>"
                        data-max-casament="<?php echo esc_attr($max_casament); ?>"
                        id="<?php echo esc_attr($sec_slug . '-section'); ?>">
                        <div class="align-items-end d-flex gap-3 mb-2">
                            <h5 class="mb-0"><?php echo esc_html($section['label']); ?></h5>
                            <?php if (!empty($section['description'])): ?>
                                <div class="text-muted small">
                                    <?php echo wp_kses_post(nl2br($section['description'])); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($section['intro'])): ?>
                            <div class="section-intro mb-3 text-dark" style="font-size: 0.95rem;">
                                <?php echo wp_kses_post($section['intro']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="form-parent">
                            <div class="form-container">
                                <?php foreach ($section['items'] as $item_id => $item): 
                                    $item_type = isset($item['type']) ? $item['type'] : 'checkbox';
                                    if ($item_type === 'header'): ?>
                                        <div class="menu-item-header mt-3 mb-1">
                                            <strong><?php echo esc_html($item['label']); ?></strong>
                                        </div>
                                    <?php else: ?>
                                        <div class="form-check mb-0">
                                            <input type="checkbox"
                                                id="<?php echo esc_attr($item_id); ?>"
                                                name="<?php echo esc_attr($menu_slug); ?>[<?php echo esc_attr($sec_slug); ?>][]"
                                                value="<?php echo esc_attr($item['label']); ?>"
                                                data-image="<?php echo esc_url($item['image']); ?>"
                                                <?php if (!empty($item['extra_price'])) echo 'data-price="' . esc_attr($item['extra_price']) . '"'; ?>
                                                <?php if (!empty($item['price_suffix'])) echo 'data-price-suffix="' . esc_attr($item['price_suffix']) . '"'; ?>>
                                            <label for="<?php echo esc_attr($item_id); ?>">
                                                <?php echo esc_html($item['label']); ?>
                                                <?php if (!empty($item['extra_price'])): ?>
                                                    <span class="ms-1 fw-bold text-success">(+<?php echo esc_html($item['extra_price']) . esc_html($item['price_suffix'] ?? '€'); ?>)</span>
                                                <?php endif; ?>
                                            </label>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            <div class="image-container"></div>
                        </div>

                        <?php if (!empty($section['footer'])): ?>
                            <div class="section-footer text-muted small" style="font-style: italic;">
                                <?php echo wp_kses_post(nl2br($section['footer'])); ?>
                            </div>
                        <?php endif; ?>

                        <?php
                        if (strpos($sec_slug, 'banquet-pastis') !== false): ?>
                            <h5 class="mb-2">Postres</h5>
                            <div class="form-parent">
                                <div class="form-container w-100">
                                    <ul>
                                        <li class="text-muted">Gelat</li>
                                        <li class="text-muted">Pastís Nupcial</li>
                                        <li class="text-muted">Bossa De Gominoles</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="alert alert-warning border-0 shadow-sm p-3 m-0 small cold-md-6">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-exclamation-triangle-fill text-warning me-2 mt-1"></i>
                                    <div>
                                        La prova del pastís es fa a l’obrador de la Dulce EMY. S’ha de demanar hora contactant amb la Noemí: <a href="tel:625690133">625 69 01 33</a>.
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <!-- Independent Menu Save Button -->
    <div id="menuSaveContainer" class="mt-4 text-center">
        <button type="button" id="saveMenuBtn" class="btn btn-primary btn-lg shadow-sm px-5 py-3 fw-bold">
            <i class="bi bi-calendar-check me-2"></i> Desar Menú i Confirmar selecció
        </button>
        <p class="text-muted small mt-2">
            <i class="bi bi-info-circle me-1"></i> Un cop desat el menú, la selecció quedarà bloquejada.
        </p>
    </div>

    <!-- Menu PDF Download (shown after menu is confirmed/locked) -->
    <div id="menuPdfContainer" class="mt-4 text-center" style="display:none">
        <button type="button" id="downloadMenuPdfBtn" class="btn btn-primary btn-lg shadow-sm px-5 py-3 fw-bold">
            <i class="bi bi-file-earmark-pdf me-2"></i> Descarregar PDF Menú
        </button>
        <p class="text-muted small mt-2">
            <i class="bi bi-check-circle-fill text-success me-1"></i> El menú ha estat confirmat. Podeu descarregar el PDF.
        </p>
    </div>

</div>

<!-- Alert Popup -->
<div id="menuChangeModal" class="custom-modal">
    <div class="modal-box text-center p-4">
        <div id="menuChangeIcon" class="mb-3" style="font-size: 3rem;"></div>
        <h5>Canvi de menú</h5>
        <p id="menuChangeText"></p>

        <div class="modal-actions">
            <button type="button" id="cancelMenuChange" class="btn btn-outline-secondary">
                Cancel·lar
            </button>
            <button type="button" id="confirmMenuChange" class="btn">
                Continuar
            </button>
        </div>
    </div>
</div>