<div class="tab-pane fade" id="tab-4" role="tabpanel" data-tab="4">
    <?php 
    $deco_data = wedding_get_dynamic_decoration(); 
    $global = $deco_data['global'];
    ?>
    <h5 class="title-text mb-3"><?php echo esc_html($global['title']); ?></h5>
    <p class="mb-3"><?php echo nl2br(esc_html($global['description'])); ?></p>
    
    <div class="menu-section">
        <?php foreach($deco_data['sections'] as $sec_key => $section): ?>
            
            <?php if($section['type'] === 'section'): ?>
                <div class="<?php echo esc_attr($sec_key); ?> mb-4" id="<?php echo esc_attr($sec_key); ?>-decoration">
                    <div class="row g-3 gap-3">
                        <div class="col-xl-6 col-12">
                            <div class="fs-5 fw-bold"><?php echo esc_html($section['label']); ?></div>
                            <h6 class="fw-semibold mb-3">
                                <?php echo esc_html($section['included_title']); ?>
                                <span class="badge bg-success ms-2">Inclou</span>
                            </h6>
                            <ul>
                                <?php 
                                $items = array_filter(array_map('trim', explode("\n", $section['included_items'])));
                                foreach($items as $item) echo '<li>'.esc_html($item).'</li>';
                                ?>
                            </ul>
                        </div>
                        <div class="col-xl-5 col-12">
                            <div class="image-wrapper">
                                <img src="<?php echo esc_url( $section['image']['default'] ); ?>" class="rounded mb-2" alt="">
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif($section['type'] === 'banquet_complex'): ?>
                <div class="banquet mb-4 w-100">
                    <div class="fs-5 fw-bold"><?php echo esc_html($section['label']); ?></div>
                     <h6 class="fw-semibold mb-3">
                        <?php echo esc_html($section['included_title']); ?>
                        <span class="badge bg-success ms-2">Inclou</span>
                    </h6>
                    <p><?php echo esc_html($section['description']); ?></p>

                    <div class="banquet-options-container">
                        <!-- 1. Banquet Selection Headers -->
                        <div class="row row-gap-3 mb-5">
                             <?php foreach($section['options'] as $opt_key => $option): 
                                 $checkbox_id = $opt_key . 'Banquet-check'; 
                                 $name = 'banquetTable[]';
                             ?>
                             <div class="col-md-6">
                                 <div class="card option-card h-100">
                                     <input type="checkbox" class="btn-check" name="<?php echo $name; ?>" id="<?php echo $checkbox_id; ?>" value="<?php echo esc_attr($opt_key); ?>">
                                     <label class="card-body text-center p-3 h-100" for="<?php echo $checkbox_id; ?>">
                                         <div class="menu-thumbnail rounded mb-3">
                                             <img src="<?php echo esc_url($option['image']['default']); ?>" class="rounded w-100" style="object-fit: cover; height: 200px;" alt="">
                                         </div>
                                         <h5 class="card-title mb-0"><?php echo esc_html($option['label']); ?></h5>
                                          <div class="selected-indicator ">
                                            <i class="fas fa-check-circle text-primary d-none"></i>
                                        </div>
                                     </label>
                                 </div>
                             </div>
                             <?php endforeach; ?>
                        </div>

                        <!-- 2. Detailed Content Sections -->
                        <?php 
                        $is_even = true; // For alternating layout
                        foreach($section['options'] as $opt_key => $option): 
                            $container_id = 'stepUp-' . $opt_key . 'Banquet'; // stepUp-indoorBanquet
                            $input_name = $opt_key . 'Banquet[]'; // indoorBanquet[]
                            
                            // Define Layout Order
                            $image_col_order = $is_even ? 'order-1' : 'order-md-2 order-1'; // Image First vs Image Second
                            $options_col_order = $is_even ? 'order-2' : 'order-md-1 order-2'; // Options Second vs Options First
                        ?>
                            <div id="<?php echo $container_id; ?>" data-max-prova="1" data-max-casament="1" class="menu-section menu-box-2 mb-5" style="display: block;">
                                <h5 class="fw-bold mb-3 border-bottom pb-2"><?php echo esc_html($option['sub_options_title']); ?></h5>
                                
                                <div class="row g-4 align-items-start">
                                    <!-- Image Column -->
                                    <div class="col-md-6 <?php echo $image_col_order; ?>">
                                        <div class="image-wrapper sticky-top" style="top: 20px; z-index: 1;">
                                            <div class="image-container">
                                                <!-- Default Image -->
                                                <img src="<?php echo esc_url($option['image']['default']); ?>" class="img-fluid rounded shadow-sm w-100" alt="<?php echo esc_attr($option['label']); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Options Column -->
                                    <div class="col-md-6 <?php echo $options_col_order; ?>">
                                        <div class="form-parent p-4">
                                            <div class="form-container d-flex flex-column gap-2">
                                                <?php foreach($option['sub_options'] as $sub_key => $sub_opt): ?>
                                                <div class="custom-option-item form-check">
                                                    <input class="" type="checkbox" 
                                                           id="<?php echo esc_attr($sub_key); ?>" 
                                                           name="<?php echo $input_name; ?>" 
                                                           value="<?php echo esc_attr($sub_opt['label']); ?>" 
                                                           data-image="<?php echo esc_url($sub_opt['image']['default']); ?>">
                                                    <label class="form-check-label w-100 cursor-pointer" for="<?php echo esc_attr($sub_key); ?>">
                                                        <?php echo esc_html($sub_opt['label']); ?>
                                                    </label>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            $is_even = !$is_even; // Toggle for next item
                        endforeach; 
                        ?>
                    </div>
                </div>
            <?php endif; ?>

        <?php endforeach; ?>
    </div>
</div>

