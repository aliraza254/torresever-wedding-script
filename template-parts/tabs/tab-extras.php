<?php

/**
 * Tab 5: Extras
 * Dynamic rendering based on structure
 */
$structure = wedding_get_extra_structure();
// Gets saved data for fields
$saved_json = get_post_meta(get_the_ID(), '_wedding_script_data', true);
$saved_data = json_decode($saved_json, true);
?>
<div class="tab-pane fade" id="tab-5" role="tabpanel" data-tab="5">
    <h5 class="title-text">Extres</h5>

    <?php
    foreach ($structure as $key => $section) :
        $sec_id = $section['id'];
        $sec_label = isset($section['label']) ? $section['label'] : '';
        $sec_desc = isset($section['description']) ? $section['description'] : '';
        $items = isset($section['items']) ? $section['items'] : array();

        // Class Mapping
        $wrapper_class = 'mt-5';
        $item_class = 'btn-check';

        if ($sec_id === 'rooms') {
            $wrapper_class = 'room-section'; // No mt-5
            $item_class .= ' room-checkbox';
        } elseif ($sec_id === 'welcome_drinks') {
            $wrapper_class = 'welcome-drinks-section mt-4';
            $item_class .= ' welcome-drink';
        } elseif ($sec_id === 'ceremony') {
            $wrapper_class = 'ceremony-section mt-5';
            $item_class .= ' ceremony-extra';
        } elseif ($sec_id === 'aperitif_decoration') {
            $wrapper_class = 'aperitif-extras-section mt-5';
            $item_class .= ' aperitif-extra';
        } elseif ($sec_id === 'aperitif_food') {
            $wrapper_class = 'aperitif-food-extras mt-5';
            $item_class .= ' aperitif-food';
        } elseif ($sec_id === 'banquet_extras') {
            $wrapper_class = 'banquet-extras mt-5';
            $item_class .= ' banquet-extra';
        } elseif ($sec_id === 'party_extras') {
            $wrapper_class = 'party-extras mt-5';
            $item_class .= ' party-extra';
        }

        // Wrapper ID
        $wrapper_id = $sec_id . '-extra';

        // Retrieve saved values for this section
        // Structure assumption: $saved_data[$sec_id]['value'] is an array of values for checkboxes
        $saved_section_data = [];
        if (isset($saved_data[$sec_id])) {
            if (isset($saved_data[$sec_id]['value']) && is_array($saved_data[$sec_id]['value'])) {
                $saved_section_data = $saved_data[$sec_id]['value'];
            } elseif (is_array($saved_data[$sec_id])) {
                // Fallback if not wrapped in value
                $saved_section_data = $saved_data[$sec_id];
            }
        }
    ?>

        <div class="<?php echo esc_attr($wrapper_class); ?>" id="<?php echo esc_attr($wrapper_id); ?>">
            <div class="fs-5 fw-bold <?php echo $sec_desc ? 'mb-1' : 'mb-3'; ?>"><?php echo esc_html($sec_label); ?></div>
            <?php if ($sec_desc) : ?>
                <p><?php echo esc_html($sec_desc); ?></p>
            <?php endif; ?>

            <?php if (isset($section['infoBox']) && $section['infoBox']) : ?>
                <div class="alert alert-info mt-3 mb-4">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-info-circle me-3 mt-1"></i>
                        <p class="m-0"><?php echo nl2br(esc_html($section['infoBox'])); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($sec_id === 'rooms') : ?>
                <?php
                $want_room = isset($saved_data['wantRoom']['value']) ? $saved_data['wantRoom']['value'] : '';
                ?>
                <!-- ROOMS SPECIAL LOGIC -->
                <div class="radio-group">
                    <h6>Voleu habitacions?</h6>
                    <div class="d-flex align-items-center gap-5">
                        <div class="form-check">
                            <input type="radio" name="wantRoom" id="roomSelectionYes" value="yes" <?php checked($want_room, 'yes'); ?>>
                            <label for="roomSelectionYes">Sí, vull habitacions</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" name="wantRoom" id="roomSelectionNo" value="no" <?php checked($want_room, 'no'); ?>>
                            <label for="roomSelectionNo">No, no vull habitacions</label>
                        </div>
                    </div>
                </div>

                <?php $room_bundle_price = get_option('wedding_extra_room_bundle_price', '215'); ?>
                <div id="roomOptions" class="hidden mb-4" data-bundle-total="<?php echo esc_attr($room_bundle_price); ?>">
                    <h5 class="fw-bold mb-1">Selecciona les habitacions</h5>

                    <!-- STANDARD SECTION GRID (Used for Rooms and now Ceremony too) -->
                    <div class="tabs-scroll-wrapper">
                        <!-- Left Btn -->
                        <button type="button" class="scroll-btn left"><svg width="30px" height="30px" viewBox="-19.04 0 75.803 75.803" xmlns="http://www.w3.org/2000/svg">
                                <g transform="translate(-624.082 -383.588)">
                                    <path d="M660.313,383.588a1.5,1.5,0,0,1,1.06,2.561l-33.556,33.56a2.528,2.528,0,0,0,0,3.564l33.556,33.558a1.5,1.5,0,0,1-2.121,2.121L625.7,425.394a5.527,5.527,0,0,1,0-7.807l33.556-33.559A1.5,1.5,0,0,1,660.313,383.588Z" fill="#0c2c67" />
                                </g>
                            </svg></button>

                        <div class="row g-3" id="<?php echo esc_attr($sec_id); ?>Options">
                            <?php foreach ($items as $item_id => $item) :
                                if ( wedding_get_extra_setting($item_id, 'hide', false) ) continue;
                                
                                $price = wedding_get_extra_setting($item_id, 'price', $item['price']);
                                $img = wedding_get_extra_setting($item_id, 'image', isset($item['image']['default']) ? $item['image']['default'] : '');
                                $label = wedding_get_extra_setting($item_id, 'label', $item['label']);
                                $desc_override = wedding_get_extra_setting($item_id, 'description', '');
                                $desc = $desc_override ? $desc_override : (isset($item['description']) ? $item['description'] : '');

                                $tax_percent = wedding_get_extra_setting($item_id, 'tax', 0);

                                $input_val = isset($item['input_value']) ? $item['input_value'] : '';
                                $is_checked = in_array($input_val, $saved_section_data);
                            ?>
                                <div class="col-lg-6 col-sm-6">
                                    <div class="card option-card w-100 h-100">
                                        <input type="checkbox" id="<?php echo esc_attr($item_id); ?>" name="<?php echo esc_attr($sec_id); ?>[]" class="<?php echo esc_attr($item_class); ?>"
                                            value="<?php echo esc_attr($input_val); ?>"
                                            data-price="<?php echo esc_attr($price); ?>"
                                            data-original-price="<?php echo esc_attr($price); ?>"
                                            data-tax-percent="<?php echo esc_attr($tax_percent); ?>"
                                            data-pre-price="<?php echo esc_attr(isset($item['pre_price']) ? $item['pre_price'] : ''); ?>"
                                            data-price-suffix="<?php echo esc_attr(isset($item['price_suffix']) ? $item['price_suffix'] : ''); ?>"
                                            <?php checked($is_checked); ?>>
                                        <label class="card-body text-center p-3 h-100" for="<?php echo esc_attr($item_id); ?>">
                                            <div class="menu-thumbnail mb-3">
                                                <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($label); ?>" class="img-fluid rounded">
                                            </div>
                                            <h5 class="card-title"><?php echo esc_html($label); ?></h5>
                                            <p class="price">
                                                <?php 
                                                echo esc_html($price); 
                                                $suffix = isset($item['price_suffix']) ? $item['price_suffix'] : '';
                                                // Only show euro if not already in price or suffix
                                                if (strpos($price, '€') === false && strpos($suffix, '€') === false && strpos($price, '&euro;') === false && strpos($suffix, '&euro;') === false) {
                                                    echo '&euro;';
                                                }
                                                ?>
                                                <?php
                                                if (is_numeric($tax_percent) && $tax_percent > 0 && is_numeric($price)) {
                                                    $tax_amount = ($price * $tax_percent) / 100;
                                                    echo ' ' . number_format($tax_amount, 2) . 'IVA';
                                                }
                                                ?>
                                                <?php if ($suffix) echo ' ' . esc_html($suffix); ?></p>
                                            <?php if ($desc): ?><small><?php echo $desc; ?></small><?php endif; ?>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Right Btn -->
                        <button type="button" class="scroll-btn right"><svg width="30px" height="30px" viewBox="-19.04 0 75.804 75.804" xmlns="http://www.w3.org/2000/svg">
                                <g transform="translate(-831.568 -384.448)">
                                    <path d="M833.068,460.252a1.5,1.5,0,0,1-1.061-2.561l33.557-33.56a2.53,2.53,0,0,0,0-3.564l-33.557-33.558a1.5,1.5,0,0,1,2.122-2.121l33.556,33.558a5.53,5.53,0,0,1,0,7.807l-33.557,33.56A1.5,1.5,0,0,1,833.068,460.252Z" fill="#0c2c67" />
                                </g>
                            </svg></button>
                    </div>

                    <div id="roomDiscountAlert" class="alert alert-info mt-3 hidden text-center">
                        <i class="fas fa-info-circle me-2"></i> Si selecciones dues habitacions tens descompte! (Total <?php echo esc_html($room_bundle_price); ?>&euro;)
                    </div>
                </div>

                <?php
                $saved_snacks = isset($saved_data['snack']['value']) ? $saved_data['snack']['value'] : (isset($saved_data['snack']) ? $saved_data['snack'] : []);
                if(!is_array($saved_snacks)) $saved_snacks = [];
                ?>
                <div id="snackSection" class="hidden" data-saved-snacks='<?php echo esc_attr(json_encode($saved_snacks)); ?>'>
                    <div class="alert alert-warning border-0 shadow-sm p-3 m-0 small cold-md-6">
                        <div class="d-flex align-items-start">
                            <p class="m-0">Piscolabis costa 35 € per safata, inclou una varietat de formatges, embotits i pa.
                                Està pensat per a dues o tres persones. No hi ha possibilitat d'adaptar-lo a menús
                                especials.</p>
                        </div>
                    </div>
                    <div id="snackOptions"></div>
                </div>

            <?php else : ?>
                <!-- STANDARD SECTION GRID -->
                <div class="tabs-scroll-wrapper<?php echo ($sec_id == 'welcome_drinks') ? '-2' : ''; ?>"> <!-- -2 for welcome drinks as per old code? -->
                    <!-- Left Btn -->
                    <button type="button" class="scroll-btn left"><svg width="30px" height="30px" viewBox="-19.04 0 75.803 75.803" xmlns="http://www.w3.org/2000/svg">
                            <g transform="translate(-624.082 -383.588)">
                                <path d="M660.313,383.588a1.5,1.5,0,0,1,1.06,2.561l-33.556,33.56a2.528,2.528,0,0,0,0,3.564l33.556,33.558a1.5,1.5,0,0,1-2.121,2.121L625.7,425.394a5.527,5.527,0,0,1,0-7.807l33.556-33.559A1.5,1.5,0,0,1,660.313,383.588Z" fill="#0c2c67" />
                            </g>
                        </svg></button>

                    <div class="row g-3" id="<?php echo esc_attr($sec_id); ?>Options">
                        <?php foreach ($items as $item_id => $item) :
                            if ( wedding_get_extra_setting($item_id, 'hide', false) ) continue;

                            $price = wedding_get_extra_setting($item_id, 'price', $item['price']);
                            $pre_price = wedding_get_extra_setting($item_id, 'pre_price', isset($item['pre_price']) ? $item['pre_price'] : '');
                            $img = wedding_get_extra_setting($item_id, 'image', isset($item['image']['default']) ? $item['image']['default'] : '');
                            $label = wedding_get_extra_setting($item_id, 'label', $item['label']);
                            $desc_override = wedding_get_extra_setting($item_id, 'description', '');
                            $desc = $desc_override ? $desc_override : (isset($item['description']) ? $item['description'] : '');

                            $tax_percent = wedding_get_extra_setting($item_id, 'tax', 0);

                            $input_val = isset($item['input_value']) ? $item['input_value'] : '';
                            $data_type = isset($item['data_type']) ? $item['data_type'] : '';
                            $special_type = isset($item['special_type']) ? $item['special_type'] : '';

                            // Fix: Determine correct unique ID for label/input matching
                            $final_id = $item_id;
                            if ($special_type === 'mcdonalds' || $special_type === 'donuts') {
                                $final_id = $input_val; // e.g. burgerMain, donutsMain
                            }

                            // Checked Logic
                            $is_checked = in_array($input_val, $saved_section_data);
                        ?>
                            <div class="col-lg-4 col-sm-6">
                                <label class="card option-card h-100" for="<?php echo esc_attr($final_id); ?>">

                                    <?php if ($special_type === 'mcdonalds') : ?>
                                        <!-- MCDONALDS SPECIAL -->
                                        <input type="checkbox" class="<?php echo esc_attr($item_class); ?>" id="<?php echo esc_attr($final_id); ?>"
                                            name="<?php echo esc_attr($sec_id); ?>[]" value="<?php echo esc_attr($input_val); ?>"
                                            data-price="0" data-force-cart="true" data-label="Hamburgueses del McDonalds" 
                                            data-special-type="mcdonalds" data-price-label="A consultar preu" data-target="#burgerTypes" <?php checked($is_checked); ?>>

                                        <div class="card-body text-center p-3">
                                            <img src="<?php echo esc_url($img); ?>" class="img-fluid rounded mb-2">
                                            <h5 class="card-title"><?php echo esc_html($label); ?></h5>
                                            <p class="price"><?php echo isset($item['price_display']) ? esc_html($item['price_display']) : 'Preu a petició'; ?></p>

                                            <!-- Types (Hardcoded for now as they are complex logic, unless we want to map them too) -->
                                            <div id="burgerTypes" class="mt-3 <?php echo $is_checked ? '' : 'd-none'; ?>">
                                                <!-- Beef -->
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="form-check text-start mb-2">
                                                        <?php 
                                                            $beef_checked = isset($saved_data['beef_burger']) && $saved_data['beef_burger']['checked'];
                                                            $beef_qty = isset($saved_data['beef_burger_qty']) ? $saved_data['beef_burger_qty']['value'] : 0;
                                                         ?>
                                                        <input type="checkbox" class="burger-type" id="beefBurger" name="beef_burger" data-target="#beefQty" data-label="Beef" data-price="0" <?php checked($beef_checked); ?>>
                                                        <label for="beefBurger">Beef</label>
                                                    </div>
                                                    <div id="beefQty" class="mb-3 <?php echo $beef_checked ? '' : 'd-none'; ?>">
                                                        <input type="number" class="form-control burger-qty" id="beefBurgerQty" name="beef_burger_qty" min="0" step="1" value="<?php echo esc_attr($beef_qty); ?>" inputmode="numeric" data-dependency="beefBurger">
                                                    </div>
                                                </div>
                                                <!-- Chicken -->
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="form-check text-start mb-2">
                                                        <?php 
                                                            $chicken_checked = isset($saved_data['chicken_burger']) && $saved_data['chicken_burger']['checked'];
                                                            $chicken_qty = isset($saved_data['chicken_burger_qty']) ? $saved_data['chicken_burger_qty']['value'] : 0;
                                                         ?>
                                                        <input type="checkbox" class="burger-type" id="chickenBurger" name="chicken_burger" data-target="#chickenQty" data-label="Chicken" data-price="0" <?php checked($chicken_checked); ?>>
                                                        <label for="chickenBurger">Chicken</label>
                                                    </div>
                                                    <div id="chickenQty" class="mb-2 <?php echo $chicken_checked ? '' : 'd-none'; ?>">
                                                        <input type="number" class="form-control burger-qty" id="chickenBurgerQty" name="chicken_burger_qty" min="0" step="1" value="<?php echo esc_attr($chicken_qty); ?>" inputmode="numeric" data-dependency="chickenBurger">
                                                    </div>
                                                </div>
                                                <!-- Warning Message -->
                                                <div id="burgerMinWarning" class="mt-2 small fw-bold" style="color: #856404; display: none;">
                                                    Mínim 60 unitats en total.
                                                </div>
                                            </div>
                                        </div>

                                    <?php elseif ($special_type === 'donuts') : ?>
                                        <!-- DONUTS SPECIAL -->
                                        <input type="checkbox" class="<?php echo esc_attr($item_class); ?>" id="<?php echo esc_attr($final_id); ?>" name="<?php echo esc_attr($sec_id); ?>[]"
                                            value="<?php echo esc_attr($input_val); ?>" data-price="<?php echo esc_attr($price); ?>" <?php checked($is_checked); ?>>

                                        <div class="card-body text-center p-3">
                                            <img src="<?php echo esc_url($img); ?>" class="img-fluid rounded mb-2">
                                            <h5 class="card-title"><?php echo esc_html($label); ?></h5>
                                            <p class="price"><?php echo esc_html($price); ?>€</p>

                                            <div id="donutsQty" class="mt-2 <?php echo $is_checked ? '' : 'd-none'; ?>">
                                                <small class="mt-2 text-muted d-block"><?php echo isset($item['price_display']) ? esc_html($item['price_display']) : "Donuts extra 1€/u. Si trien aquesta opció quants donuts volen?"; ?></small>
                                                <?php 
                                                    $donut_qty = isset($saved_data['donut_extras_qty']) ? $saved_data['donut_extras_qty']['value'] : '0';
                                                 ?>
                                                <input type="number" class="form-control donut-qty mt-2" id="donutExtrasQty" name="donut_extras_qty" min="0" value="<?php echo esc_attr($donut_qty); ?>"
                                                    data-price="1" data-type="simple_qty" data-label="Extres Donuts" data-dependency="<?php echo esc_attr($final_id); ?>" <?php echo $is_checked ? '' : 'disabled'; ?> />
                                                <div class="mt-1 fw-bold text-primary">Preu extra: <span id="donutsExtraPrice">0</span>€</div>
                                            </div>
                                        </div>

                                    <?php else : ?>
                                        <!-- STANDARD ITEM -->
                                        <input type="checkbox" class="<?php echo esc_attr($item_class); ?>" id="<?php echo esc_attr($final_id); ?>" name="<?php echo esc_attr($sec_id); ?>[]"
                                            value="<?php echo esc_attr($input_val); ?>"
                                            data-price="<?php echo esc_attr($price); ?>"
                                            data-tax-percent="<?php echo esc_attr($tax_percent); ?>"
                                            data-pre-price="<?php echo esc_attr($pre_price); ?>"
                                            data-price-suffix="<?php echo esc_attr(isset($item['price_suffix']) ? $item['price_suffix'] : ''); ?>"
                                            <?php if ($data_type) echo 'data-type="' . esc_attr($data_type) . '"'; ?>
                                            <?php checked($is_checked); ?>>
                                        <div class="card-body text-center p-3">
                                            <img src="<?php echo esc_url($img); ?>" class="img-fluid rounded mb-2">
                                            <h5 class="card-title"><?php echo esc_html($label); ?></h5>
                                            <p class="price">
                                                <?php if ($pre_price) echo '<span class="pre-price">' . esc_html($pre_price) . '</span> '; ?>
                                                <?php 
                                                echo esc_html($price); 
                                                $suffix = isset($item['price_suffix']) ? $item['price_suffix'] : '';
                                                // Only show euro if not already in price or suffix
                                                if (strpos($price, '€') === false && strpos($suffix, '€') === false && strpos($price, '&euro;') === false && strpos($suffix, '&euro;') === false) {
                                                    echo '&euro;';
                                                }
                                                ?>
                                                <?php
                                                if (is_numeric($tax_percent) && $tax_percent > 0 && is_numeric($price)) {
                                                    $tax_amount = ($price * $tax_percent) / 100;
                                                    echo ' ' . number_format($tax_amount, 2) . 'IVA';
                                                }
                                                ?>
                                                <?php if ($suffix) echo ' ' . esc_html($suffix); ?></p>
                                            <?php if ($desc): ?><small><?php echo nl2br($desc); ?></small><?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Right Btn -->
                    <button type="button" class="scroll-btn right"><svg width="30px" height="30px" viewBox="-19.04 0 75.804 75.804" xmlns="http://www.w3.org/2000/svg">
                            <g transform="translate(-831.568 -384.448)">
                                <path d="M833.068,460.252a1.5,1.5,0,0,1-1.061-2.561l33.557-33.56a2.53,2.53,0,0,0,0-3.564l-33.557-33.558a1.5,1.5,0,0,1,2.122-2.121l33.556,33.558a5.53,5.53,0,0,1,0,7.807l-33.557,33.56A1.5,1.5,0,0,1,833.068,460.252Z" fill="#0c2c67" />
                            </g>
                        </svg></button>
                </div>
            <?php endif; ?>

        </div>
    <?php endforeach; ?>
</div>

<!-- Room Selection Modal -->
<div id="roomLimitModal" class="custom-modal">
    <div class="modal-box">
        <h5>Selecció d'habitacions</h5>
        <p id="roomLimitText">Podeu seleccionar un màxim de 2 habitacions.</p>
        <div class="modal-actions">
            <button id="roomLimitOk" type="button" class="btn">D'acord</button>
        </div>
    </div>
</div>