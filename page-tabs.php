<?php
/* Template Name: Wedding Script - Enhanced Navigation */
get_header();

if (! is_user_logged_in()) {
    wp_redirect(home_url('/login/'));
    exit;
}

if (! current_user_can('view_wedding_script')) {
    wp_die('Access denied.');
}

$can_use = current_user_can('use_wedding_script');

$user_id = get_current_user_id();

// DEFAULT VALUES
$default_title = 'Daniel i Jessica';
$default_text  = 'Que comenci la festa';
$default_date  = '2026/02/14';
$default_image = get_stylesheet_directory_uri() . '/assets/images/hero-image-1.jpg'; // Recommended relative path if exists
// Alternatively use site_url if specific path is needed
// $default_image = site_url('/wp-content/uploads/2025/11/hero-image-1.jpg');

// USER META OR DEFAULT
$wedding_title = get_user_meta($user_id, 'wedding_title', true) ?: $default_title;
$wedding_text  = get_user_meta($user_id, 'wedding_text', true) ?: $default_text;
// $wedding_date  = get_user_meta($user_id, 'wedding_date', true) ?: $default_date; // Old
$wedding_image = get_user_meta($user_id, 'wedding_image', true) ?: $default_image;

// GET WEDDING SCRIPT POST for this user
$args = array(
    'post_type' => 'wedding_script',
    'author'    => $user_id,
    'posts_per_page' => 1,
    'post_status' => 'any'
);
$script_query = new WP_Query($args);
$script_post_id = 0;
$script_wedding_date = '';

if ($script_query->have_posts()) {
    $script_query->the_post();
    $script_post_id = get_the_ID();
    $script_wedding_date = get_post_meta($script_post_id, '_wedding_date', true);
} else {
    wp_reset_postdata();
}
set_query_var('script_post_id', $script_post_id);

// Prefer Script Date (Admin synced) > User Meta > Default
$wedding_date = $script_wedding_date ? $script_wedding_date : (get_user_meta($user_id, 'wedding_date', true) ?: $default_date);
?>

<div class="torre-tabs">
    <!-- Nav tabs -->
    <?php
    // Get Tab Images
    $tab_imgs = get_option('wedding_tab_images', array());
    $default_tab_img = get_stylesheet_directory_uri() . '/assets/images/default-tab.jpg';

    // Helper to get image or default
    if (!function_exists('w_get_tab_img')) {
        function w_get_tab_img($key, $imgs, $def)
        {
            return !empty($imgs[$key]) ? esc_url($imgs[$key]) : esc_url($def);
        }
    }
    ?>
    <div class="container">
        <div class="tabs-scroll-wrapper">
            <button class="scroll-btn left">
                <svg width="800px" height="800px" viewBox="-19.04 0 75.803 75.803" xmlns="http://www.w3.org/2000/svg">
                    <g id="Group_64" data-name="Group 64" transform="translate(-624.082 -383.588)">
                        <path id="Path_56" data-name="Path 56" d="M660.313,383.588a1.5,1.5,0,0,1,1.06,2.561l-33.556,33.56a2.528,2.528,0,0,0,0,3.564l33.556,33.558a1.5,1.5,0,0,1-2.121,2.121L625.7,425.394a5.527,5.527,0,0,1,0-7.807l33.556-33.559A1.5,1.5,0,0,1,660.313,383.588Z" fill="#0c2c67" />
                    </g>
                </svg>
            </button>
            <ul class="nav nav-tabs" id="weddingTab" role="tablist">

                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-1-tab" data-bs-toggle="tab" data-bs-target="#tab-1"
                        type="button" role="tab" data-tab-number="1">
                        <img src="<?php echo w_get_tab_img('budget', $tab_imgs, $default_tab_img); ?>" alt="">
                        <span>Pressupost</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-2-tab" data-bs-toggle="tab" data-bs-target="#tab-2" type="button" role="tab" data-tab-number="2">
                        <img src="<?php echo w_get_tab_img('menu', $tab_imgs, $default_tab_img); ?>" alt="">
                        <span>Menú casament</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-3-tab" data-bs-toggle="tab" data-bs-target="#tab-3" type="button" role="tab" data-tab-number="3">
                        <img src="<?php echo w_get_tab_img('documents', $tab_imgs, $default_tab_img); ?>" alt="">
                        <span>Documents</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-4-tab" data-bs-toggle="tab" data-bs-target="#tab-4" type="button" role="tab" data-tab-number="4">
                        <img src="<?php echo w_get_tab_img('decoration', $tab_imgs, $default_tab_img); ?>" alt="">
                        <span>Decoració</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-5-tab" data-bs-toggle="tab" data-bs-target="#tab-5" type="button" role="tab" data-tab-number="5">
                        <img src="<?php echo w_get_tab_img('extras', $tab_imgs, $default_tab_img); ?>" alt="">
                        <span> Extres</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-6-tab" data-bs-toggle="tab" data-bs-target="#tab-6" type="button" role="tab" data-tab-number="6">
                        <img src="<?php echo w_get_tab_img('providers', $tab_imgs, $default_tab_img); ?>" alt="">
                        <span>Proveïdors</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-7-tab" data-bs-toggle="tab" data-bs-target="#tab-7" type="button" role="tab" data-tab-number="7">
                        <img src="<?php echo w_get_tab_img('management', $tab_imgs, $default_tab_img); ?>" alt="">
                        <span> Gestió casament</span>
                    </button>
                </li>
            </ul>
            <button class="scroll-btn right">
                <svg width="800px" height="800px" viewBox="-19.04 0 75.804 75.804" xmlns="http://www.w3.org/2000/svg">
                    <g id="Group_65" data-name="Group 65" transform="translate(-831.568 -384.448)">
                        <path id="Path_57" data-name="Path 57" d="M833.068,460.252a1.5,1.5,0,0,1-1.061-2.561l33.557-33.56a2.53,2.53,0,0,0,0-3.564l-33.557-33.558a1.5,1.5,0,0,1,2.122-2.121l33.556,33.558a5.53,5.53,0,0,1,0,7.807l-33.557,33.56A1.5,1.5,0,0,1,833.068,460.252Z" fill="#0c2c67" />
                    </g>
                </svg>
            </button>
        </div>
    </div>
    <div class="container">
        <!-- Bootstrap Tabs -->
        <form method="POST" id="weddingForm">
            <!-- Tab content -->
            <div class="tab-content" id="weddingTabContent">
                <?php get_template_part('template-parts/tabs/tab', 'budget'); ?>
                <?php get_template_part('template-parts/tabs/tab', 'menu'); ?>
                <?php get_template_part('template-parts/tabs/tab', 'documents'); ?>
                <?php get_template_part('template-parts/tabs/tab', 'decoration'); ?>
                <?php get_template_part('template-parts/tabs/tab', 'extras'); ?>
                <?php get_template_part('template-parts/tabs/tab', 'providers'); ?>
                <?php get_template_part('template-parts/tabs/tab', 'management'); ?>
            </div>
        </form>
    </div>
</div>

<!-- Toggle Button -->
<button id="wb-toggle" class="btn btn-primary">
    <i class="fas fa-bars"></i>
</button>

<!-- Dynamic Smart Navigation Sidebar -->
<div id="wb-form-wrap" class="wb-settings-box">

    <!-- Tab 1: Wedding Settings -->
    <div class="wb-tab-content" data-tab="1">
        <div class="wb-header">
            <h5 class="mb-0">Pressupost</h5>
        </div>
        <div class="wb-body">
            <form id="wb-form-tab1" enctype="multipart/form-data">
                <div class="mb-2">
                    <label>Títol</label>
                    <input type="text" name="wedding_title" class="form-control form-control-sm"
                        value="<?php echo esc_attr($wedding_title); ?>">
                </div>
                <div class="mb-2">
                    <label>Text</label>
                    <input type="text" name="wedding_text" class="form-control form-control-sm"
                        value="<?php echo esc_attr($wedding_text); ?>">
                </div>
                <div class="mb-2">
                    <label>Data</label>
                    <input type="date" name="wedding_date" class="form-control form-control-sm"
                        value="<?php echo esc_attr($wedding_date); ?>" disabled>
                </div>
                <div class="mb-2">
                    <label>Imatge</label>
                    <input type="file" name="wedding_image_file" class="form-control form-control-sm">
                </div>
                <?php if ($can_use) : ?>
                <button class="btn btn-sm w-100">Desa</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Tab 2: Menu Navigation -->
    <div class="wb-tab-content" data-tab="2" style="display: none;">
        <div class="wb-header">
            <h5 class="mb-0">Prova de Menú</h5>
        </div>
        <div class="wb-body">
            <div class="wb-nav-list" id="menu-nav-list">
                <div class="text-center text-muted py-4">
                    <i class="fas fa-utensils mb-2" style="font-size: 24px;"></i>
                    <p class="mb-0 small">Selecciona un tipus de menú</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 3: Documents -->
    <div class="wb-tab-content" data-tab="3" style="display: none;">
        <div class="wb-header">
            <h5 class="mb-0">Documentació</h5>
        </div>
        <div class="wb-body">
            <div class="wb-nav-list">
                <a href="#" class="wb-nav-item" data-scroll-to="#doc-section-1">
                    <i class="fas fa-upload"></i>
                    <span>DOCUMENTACIÓ</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Tab 4: Decoration -->
    <div class="wb-tab-content" data-tab="4" style="display: none;">
        <div class="wb-header">
            <h5 class="mb-0">Decoració propia</h5>
        </div>
        <div class="wb-body">
            <div class="wb-nav-list">
                <a href="#" class="wb-nav-item" data-scroll-to="#copa-decoration">
                    <i class="fas fa-dot-circle"></i>
                    <span>Decoració propia</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#stepUp-indoorBanquet">
                    <i class="fas fa-dot-circle"></i>
                    <span>Parament de taula banquet interior</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#stepUp-outdoorBanquet">
                    <i class="fas fa-dot-circle"></i>
                    <span>Parament de taula banquet exterior</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Tab 5: Extras -->
    <div class="wb-tab-content" data-tab="5" style="display: none;">
        <div class="wb-header">
            <h5 class="mb-0">Extres</h5>
        </div>
        <div class="wb-body">
            <div class="wb-nav-list">
                <a href="#" class="wb-nav-item" data-scroll-to="#roomOptions">
                    <i class="fas fa-dot-circle"></i>
                    <span>Habitaciós</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#welcome_drinks-extra">
                    <i class="fas fa-dot-circle"></i>
                    <span>Copa Benvinguda</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#ceremony-extra">
                    <i class="fas fa-dot-circle"></i>
                    <span>Cerimònia</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#aperitif_decoration-extra">
                    <i class="fas fa-dot-circle"></i>
                    <span>Extres decoració aperitiu</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#aperitif_food-extra">
                    <i class="fas fa-dot-circle"></i>
                    <span>Extres menjar i begudes aperitiu</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#banquet_extras-extra">
                    <i class="fas fa-dot-circle"></i>
                    <span>Extres Banquet</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#party_extras-extra">
                    <i class="fas fa-dot-circle"></i>
                    <span>Extres Discoteca i Barra Lliure</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Tab 6: Providers -->
    <div class="wb-tab-content" data-tab="6" style="display: none;">
        <div class="wb-header">
            <h5 class="mb-0">Proveïdors</h5>
        </div>
        <div class="wb-body">
            <div class="wb-nav-list">
                <a href="#" class="wb-nav-item" data-scroll-to="#prov_photographers">
                    <i class="fas fa-dot-circle"></i>
                    <span>Fotògrafs</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#prov_florists">
                    <i class="fas fa-dot-circle"></i>
                    <span>Floristes</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#prov_decoration">
                    <i class="fas fa-dot-circle"></i>
                    <span>Decoració</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#prov_beauty">
                    <i class="fas fa-dot-circle"></i>
                    <span>Maquillatge i Perruqueria</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#prov_photobooth">
                    <i class="fas fa-dot-circle"></i>
                    <span>Fotomation</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#prov_music">
                    <i class="fas fa-dot-circle"></i>
                    <span>Música en Directe</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#prov_transport">
                    <i class="fas fa-dot-circle"></i>
                    <span>Transport</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#prov_accommodation">
                    <i class="fas fa-dot-circle"></i>
                    <span>Allotjament</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#prov_others">
                    <i class="fas fa-dot-circle"></i>
                    <span>Altres Proveïdors</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#tC-provider">
                    <i class="fas fa-dot-circle"></i>
                    <span>Condicions de Contractació</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Tab 7: Management -->
    <div class="wb-tab-content" data-tab="7" style="display: none;">
        <div class="wb-header">
            <h5 class="mb-0">Gestió de casament</h5>
        </div>
        <div class="wb-body">
            <div class="wb-nav-list">
                <a href="#" class="wb-nav-item" data-scroll-to="#informationGeneral-management">
                    <i class="fas fa-dot-circle"></i>
                    <span>Informació General</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#habitacionsPerCanviar-management">
                    <i class="fas fa-dot-circle"></i>
                    <span>Habitacions</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#musica-management">
                    <i class="fas fa-dot-circle"></i>
                    <span>Música</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#copaBenvinguda-management">
                    <i class="fas fa-dot-circle"></i>
                    <span>Copa Benvinguda</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#cerimònia-management">
                    <i class="fas fa-dot-circle"></i>
                    <span>Cerimònia</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#aperitiuSection_management">
                    <i class="fas fa-dot-circle"></i>
                    <span>Aperitiu</span>
                </a>
                <a href="#" class="wb-nav-item" data-scroll-to="#banquetSection_management">
                    <i class="fas fa-dot-circle"></i>
                    <span>Banquet</span>
                </a>

                <a href="#" class="wb-nav-item" data-scroll-to="#surprisesGuestsSection_management">
                    <i class="fas fa-dot-circle"></i>
                    <span>SORPRESES DELS CONVIDATS</span>
                </a>

                <a href="#" class="wb-nav-item" data-scroll-to="#extrasDiscoBarSection_management">
                    <i class="fas fa-dot-circle"></i>
                    <span>EXTRES DISCOTECA I BARRA LLIURE</span>
                </a>

                <a href="#" class="wb-nav-item" data-scroll-to="#exitTorreSeverSection_management">
                    <i class="fas fa-dot-circle"></i>
                    <span>SORTIDA DE TORRE SEVER</span>
                </a>

                <a href="#" class="wb-nav-item" data-scroll-to="#closingDocsSection_management">
                    <i class="fas fa-dot-circle"></i>
                    <span>DOCUMENTS PEL TANCAMENT</span>
                </a>

                <a href="#" class="wb-nav-item" data-scroll-to="#generateSummary">
                    <i class="fas fa-dot-circle"></i>
                    <span>Generar Resum Complet</span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php the_content(); ?>
<?php get_template_part('template-parts/tabs/modal', 'images'); ?>
<?php get_footer(); ?>