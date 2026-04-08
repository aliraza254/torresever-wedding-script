<?php 
$title = get_user_meta(get_current_user_id(), 'wedding_title', true) ?: 'Daniel i Jessica';
$text  = get_user_meta(get_current_user_id(), 'wedding_text', true) ?: 'Que comenci la festa';
$date_meta = get_user_meta(get_current_user_id(), 'wedding_date', true) ?: '';
$clock_date = str_replace('-', '/', $date_meta);
$image = get_user_meta(get_current_user_id(), 'wedding_image', true) ?: 'https://applicodes.com/torresever/wp-content/uploads/2025/11/hero-image-1.jpg';

?>
<div class="tab-pane fade show active" id="tab-1" role="tabpanel" data-tab="1">
    <div class="static-hero">
        <div class="hero-container">
            <div class="hero-inner">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-xl-6 col-lg-6 col-12">
                            <div class="wpo-static-hero-inner">
                                <div data-swiper-parallax="300" class="slide-title">
                                    <h2>
                                        <?php echo esc_html($title); ?>
                                    </h2>
                                </div>
                                <div data-swiper-parallax="400" class="slide-text">
                                    <p>
                                        <?php echo esc_html($text) . ' ' . esc_html($clock_date); ?> 
                                    </p>
                                </div>
                                <div class="wpo-wedding-date">
                                    <div class="clock-grids">
                                        <div id="clock"
                                            data-date="<?php echo esc_attr($clock_date); ?>">
                                            <div class="box">
                                                <div>
                                                    <div class="time">95</div> <span>Days</span>
                                                </div>
                                            </div>
                                            <div class="box">
                                                <div>
                                                    <div class="time">06</div> <span>Hours</span>
                                                </div>
                                            </div>
                                            <div class="box">
                                                <div>
                                                    <div class="time">00</div> <span>Mins</span>
                                                </div>
                                            </div>
                                            <div class="box">
                                                <div>
                                                    <div class="time">02</div> <span>Secs</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="static-hero-right">
            <div class="static-hero-img">
                <div class="static-hero-img-inner">
                    <img src="<?php echo esc_url($image); ?>" alt="">
                </div>
<!--                 <div class="static-hero-shape-1">
                    <img decoding="async"
                        src="https://applicodes.com/newtorresever/wp-content/uploads/2026/01/IMATGE-PAGINA-INICIAL.jpeg"
                        alt="">
                </div>
                <div class="static-hero-shape-2">
                    <img decoding="async"
                        src="https://applicodes.com/newtorresever/wp-content/uploads/2026/01/IMATGE-PAGINA-INICIAL.jpeg"
                        alt="">
                </div> -->
            </div>
        </div>
    </div>
    <!-- Result -->
    <div class="wedding-cart-wrapper mt-5">
        <h3 class="title-text mb-4">Resum del Pressupost</h3>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-0">
                <div id="wedding-cart-items" class="table-responsive">
                    <!-- Items will be injected here via JS -->
                    <div class="text-center p-4 text-muted">No hi ha opcions seleccionades</div>
                </div>
                <div class="cart-footer d-none">
                    <span id="tab5-total">0.00</span>
                </div>
            </div>
        </div>

        <div class="wedding-cart-text mt-4 mb-4" style="color: #666; font-size: 0.95rem;">
            <p class="mb-1">Els preus no inclouen IVA</p>
            <p class="mb-4">Els preus dels serveis extres són aproximats i susceptibles a canvis.</p>
            
            <p class="mb-1">El pressupost mostrat és <strong>orientatiu</strong> i està pensat per ajudar-vos a imaginar el vostre gran dia i explorar diferents opcions.</p>
            <p class="mb-1">Podreu afegir extres i personalitzar cada detall per fer-vos una idea aproximada del cost.</p>
            <p class="mb-0">El <strong>pressupost real i definitiu</strong> serà sempre el que l'equip de Torre Sever us <strong>elabori i us faci arribar de manera personalitzada</strong>.</p>
        </div>
        
        <div class="wedding-cart-bottom-image">
            <img decoding="async" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/cart.png" alt="Torre Sever Wedding" class="img-fluid rounded shadow-sm" style="width: 100%; object-fit: cover;">
        </div>
    </div>
    <!-- Result -->
</div>
