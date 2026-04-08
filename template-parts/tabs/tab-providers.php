<div class="tab-pane fade" id="tab-6" role="tabpanel" data-tab="6">
    <h5 class="title-text">Proveïdors</h5>
    <div class="professional-services-section mt-4">
    <p>Recomanat pels nostres proveïdors</p>

    <?php
    // Fetch Data Logic (Same as Admin)
    $prov_structure = wedding_get_providers_structure();
    $saved_prov_data = get_option('wedding_providers_data', array());

    // Merge Logic
    foreach($prov_structure as $cat_key => &$cat_conf) {
        if ( isset($saved_prov_data[$cat_key]['items']) && is_array($saved_prov_data[$cat_key]['items']) ) {
            $cat_conf['items'] = array_values($saved_prov_data[$cat_key]['items']);
        }
    }
    unset($cat_conf);
    ?>

    <?php foreach($prov_structure as $cat_key => $section): ?>
        <?php 
        // Skip if no items
        if( empty($section['items']) ) continue; 
        ?>
        <div class="row g-3 mb-4" id="<?php echo esc_attr($cat_key); ?>">
            <div class="col-12">
                <h6 class="fs-3 mb-3"><?php echo esc_html($section['label']); ?></h6>
            </div>
            
            <?php foreach($section['items'] as $item): ?>
                <?php
                    // Extract fields with defaults
                    $id = isset($item['id']) ? $item['id'] : uniqid();
                    $title = isset($item['title']) ? $item['title'] : '';
                    $subtitle = isset($item['subtitle']) ? $item['subtitle'] : '';
                    $image = isset($item['image']) && $item['image'] ? $item['image'] : 'https://placehold.net/400x400.png';
                    
                    // Contact Info
                    $web = isset($item['web']) ? $item['web'] : '';
                    $phone = isset($item['phone']) ? $item['phone'] : '';
                    $email = isset($item['email']) ? $item['email'] : '';
                    $insta = isset($item['instagram']) ? $item['instagram'] : '';

                    // Layout Class
                    $col_class = "col-sm-6 col-md-4 col-lg-3"; 
                ?>
                <div class="<?php echo $col_class; ?>">
                    <label class="card option-card h-100" for="prov-<?php echo esc_attr($id); ?>">
                        <!-- Radio Name based on Category Key -->
                        <input type="checkbox" class="btn-check" id="prov-<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($cat_key); ?>[]" value="<?php echo esc_attr($id); ?>" data-label="<?php echo esc_attr($section['label']); ?>">
                        <div class="card-body text-center p-3">
                            <img src="<?php echo esc_url($image); ?>" class="img-fluid rounded mb-2" alt="<?php echo esc_attr($title); ?>">
                            <h5 class="card-title"><?php echo esc_html($title); ?></h5>
                            <?php if($subtitle): ?><p class="mb-1"><?php echo esc_html($subtitle); ?></p><?php endif; ?>
                            
                            <?php if($web): ?>
                                <p class="mb-1"><small><a href="<?php echo esc_url($web); ?>" target="_blank"><?php echo esc_html(str_replace(['https://','http://','www.'], '', $web)); ?></a></small></p>
                            <?php endif; ?>

                            <?php if($phone): ?>
                                <p class="mb-1"><small><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a></small></p>
                            <?php endif; ?>

                            <?php if($email): ?>
                                <p class="mb-0"><small><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></small></p>
                            <?php endif; ?>

                            <?php if($insta): 
                                $handle = str_replace('@', '', $insta);
                                $url = (strpos($insta, 'http') === 0) ? $insta : 'https://instagram.com/' . $handle;
                            ?>
                                <p class="mb-0"><small><a href="<?php echo esc_url($url); ?>" target="_blank" class="text-decoration-none"><i class="bi bi-instagram text-danger"></i> @<?php echo esc_html($handle); ?></a></small></p>
                            <?php endif; ?>
                        </div>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <!-- Terms and Conditions -->
    <div class="row" id="tC-provider">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Condicions de Contractació</h5>
                    <p class="card-text">
                        Els proveïdors recomanats per la finca són professionals amb els quals hem 
                        treballat habitualment i que coneixen bé les nostres instal·lacions. No 
                        obstant això, la seva contractació no és obligatòria, i els nuvis tenen total 
                        llibertat per escollir els seus propis proveïdors. En qualsevol cas, la finca no 
                        assumeix cap responsabilitat pels acords establerts amb aquests 
                        proveïdors ni per la prestació dels seus serveis.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- <button type="button" class="btn btn-success save-tab" data-tab="6">Save</button> -->
</div>
