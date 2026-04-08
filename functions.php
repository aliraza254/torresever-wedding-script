<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Enqueue styles & scripts
 */

function hello_child_enqueue_scripts() {

    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css'
    );  

    // Child theme CSS
    wp_enqueue_style(
        'child-style',
        get_stylesheet_uri()    
    );

    // Bootstrap JS
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        array(),
        null,
        true
    );

    // jQuery JS
    wp_enqueue_script(
        'jquery',
        'https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js',
        array(),
        null,
        true
    );

    if ( is_page_template( 'page-tabs.php' ) ) {

        wp_enqueue_style(
            'wedding-css',
            get_stylesheet_directory_uri() . '/wedding.css',
            array(),
            filemtime(get_stylesheet_directory() . '/wedding.css')
        );

        wp_enqueue_script(
            'jquery-countdown',
            'https://cdnjs.cloudflare.com/ajax/libs/jquery.countdown/2.2.0/jquery.countdown.min.js',
            array('jquery'),
            null,
            true
        );

        // Core JS (Cart, Persistence, Shared)
        wp_enqueue_script(
            'wedding-core',
            get_stylesheet_directory_uri() . '/js/core.js',
            array('jquery'),
            '1.3',
            true
        );

        wp_enqueue_script(
            'wedding-backend-js',
            get_stylesheet_directory_uri() . '/js/wedding-backend.js',
            array('jquery'),
            '1.0',
            true
        );


        // Tab Scripts
        $modules = ['tab-budget', 'tab-menu', 'tab-documents', 'tab-extras', 'tab-management'];
        foreach ($modules as $mod) {
            wp_enqueue_script(
                'wedding-' . $mod,
                get_stylesheet_directory_uri() . '/js/' . $mod . '.js',
                array('wedding-core', 'jquery'), // Depend on core
                '1.2',
                true
            );
        }

        // PDF Generation (Server-side via DOMPDF)
        wp_enqueue_script(
            'wedding-tab-pdf',
            get_stylesheet_directory_uri() . '/js/tab-pdf.js',
            array('jquery'),
            '1.1',
            true
        );

        // Localize CORE script (since others depend on it or it handles AJAX)
        // Get per-script final confirmation date for current user
        $final_conf_date = '';
        $menu_locked = false;
        $post_id = 0;
        if (is_user_logged_in()) {
            $user_script = get_posts(array(
                'post_type' => 'wedding_script',
                'author' => get_current_user_id(),
                'posts_per_page' => 1,
                'fields' => 'ids'
            ));
            if (!empty($user_script)) {
                $post_id = $user_script[0];
                $final_conf_date = get_post_meta($post_id, '_final_confirmation_date', true);
                $menu_locked = (get_post_meta($post_id, '_menu_locked', true) === '1');
            }
        }

        wp_localize_script('wedding-core', 'weddingAjax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('wedding_script_nonce'),
            'sgae_price' => get_option('wedding_sgae_price', '250.00'),
            'sgae_iva'   => get_option('wedding_sgae_iva', '21'),
            'finalConfDate' => $final_conf_date,
            'menuLocked' => $menu_locked,
            'post_id' => $post_id,
            'weddingDate' => $post_id ? get_post_meta($post_id, '_wedding_date', true) : '',
            'canUse' => current_user_can('use_wedding_script'),
            'isDemo' => (is_user_logged_in() && !current_user_can('use_wedding_script'))
        ));

    }
}

add_action( 'wp_enqueue_scripts', 'hello_child_enqueue_scripts' );

// Select Dishes
if ( isset($_POST['menu_form_submit']) ) {

    $data = [];

    $data['aperitiu'] = isset($_POST['aperitiu']) 
        ? array_map('sanitize_text_field', $_POST['aperitiu']) 
        : [];

    $data['arros'] = sanitize_text_field($_POST['arros'] ?? '');

    $data['peix'] = isset($_POST['peix']) 
        ? array_map('sanitize_text_field', $_POST['peix']) 
        : [];

    $data['banquet'] = sanitize_text_field($_POST['banquet'] ?? '');

    // Send Email
    wp_mail(
        get_option('admin_email'),
        'Nova selecció de menú',
        print_r($data, true)
    );

    echo '<div class="alert alert-success">Selecció enviada correctament.</div>';
}

// FIRST TAB CONTENT

/**
 * Shortcode for Login/Logout Button
 * Usage: [wedding_auth_btn]
 */
function wedding_auth_button_shortcode() {
    if ( is_user_logged_in() ) {
        $logout_url = wp_logout_url( home_url() );
        return '<a href="' . esc_url($logout_url) . '" class="btn btn-outline-danger btn-sm logout-btn">Tancar Sessió</a>';
    } else {
        $login_url = site_url('/login/'); // Custom login page
        return '<a href="' . esc_url($login_url) . '" class="btn btn-primary btn-sm login-btn">Iniciar Sessió</a>';
    }
}
add_shortcode( 'wedding_auth_btn', 'wedding_auth_button_shortcode' );


add_action('wp_ajax_save_wedding_data', function () {

    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'wedding_script_nonce')) {
        wp_send_json_error('Invalid nonce');
    }

    $user_id = get_current_user_id();

    // TEXT FIELDS
    $title = sanitize_text_field($_POST['wedding_title']);
    $text  = sanitize_text_field($_POST['wedding_text']);
    $date  = get_user_meta($user_id, 'wedding_date', true); // Admin controlled
    $image = sanitize_text_field($_POST['wedding_image']);

    // FALLBACK DEFAULTS IF EMPTY
    if (!$title) $title = 'Daniel i Jessica';
    if (!$text)  $text  = 'Que comenci la festa';
    if (!$date)  $date  = '2026-02-14';
    if (!$image) $image = 'https://applicodes.com/torresever/wp-content/uploads/2022/01/hero-image.jpg';

    // CHECK IF FILE UPLOADED
    if (!empty($_FILES['wedding_image_file']['name'])) {

        require_once ABSPATH . 'wp-admin/includes/file.php';
        $upload = wp_handle_upload($_FILES['wedding_image_file'], ['test_form' => false]);

        if (!isset($upload['error'])) {
            $image = $upload['url'];
        }
    }

    // SAVE META
    update_user_meta($user_id, 'wedding_title', $title);
    update_user_meta($user_id, 'wedding_text', $text);
    // update_user_meta($user_id, 'wedding_date', $date); // Lock Date (Admin Only)
    update_user_meta($user_id, 'wedding_image', $image);
    
    echo json_encode([
        'wedding_title' => $title,
        'wedding_text'  => $text,
        'wedding_date'  => $date,
        'wedding_image' => $image
    ]);

    wp_die();
});


// *************************** Calculation *************************** //
add_action('wp_ajax_save_tab5_data', function() {

    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'wedding_script_nonce')) {
        wp_send_json_error('Invalid nonce');
    }

    $user_id = get_current_user_id();
    if (!$user_id) wp_send_json_error('User not logged in');

    $data = $_POST['tab5_data'] ?? [];

    // Save as user meta
    update_user_meta($user_id, 'tab5_extras', $data);

    wp_send_json_success('Tab 5 saved');
});


// Include Wedding Script Core Logic
require_once get_stylesheet_directory() . '/wedding-script-core.php';

add_filter('show_admin_bar', '__return_false');

add_filter('gettext', function ($translated, $text, $domain) {

    if ($text === 'Remember Me') {
        return 'Recorda’m';
    }
    if ($text === 'Username or Email Address') {
        return 'Usuari o correu electrònic'; 
    }
    if ($text === 'Password') {
        return 'Contrasenya';
    }
    if ($text === 'Catalan') {
        return 'Català'; 
    }
    if ($text === 'Choose File') {
        return 'Selecciona arxiu'; 
    }
    if ($text === 'No file chosen') {
        return 'No s\'ha seleccionat cap arxiu'; 
    }
    if ($text === 'Seleccionar archivo') {
        return 'Selecciona un arxiu'; 
    }
    if ($text === 'Ningun archivo seleccionado') {
        return 'Ningún arxiu seleccionat'; 
    }
    if ($text === 'Unknown username. Check again or try your email address.') {
        return 'Nom d\'usuari desconegut. Torna-ho a comprovar o prova amb la teva adreça electrònica.'; 
    }
    if ($text === 'Error: The Password you have entered is incorrect.') {
        return 'Error: La contrasenya que has introduït és incorrecta.'; 
    }
    if ($text === 'Unknown email address. Check again or try your username.') {
        return 'Adreça electrònica desconeguda. Torna-ho a comprovar o prova amb el teu nom d\'usuari.'; 
    }

    return $translated;

}, 20, 3);


/**
 * Hide Admin Footer
 */
add_action('admin_head', function() {
    echo '<style>
        div#wpfooter {
            display: none;
        }
    </style>';
});

/**
 * Register custom user roles and capabilities
 */
function torre_sever_register_roles_caps() {
    global $wp_roles;

    // 1. Ensure 'customer' role exists and set display name to 'Client'
    if ( ! get_role( 'customer' ) ) {
        add_role( 'customer', 'Client', array(
            'read' => true,
        ) );
    } else {
        $wp_roles->roles['customer']['name'] = 'Client';
        $wp_roles->role_names['customer'] = 'Client';
    }

    // 2. Rename 'subscriber' to 'Demo'
    if ( get_role( 'subscriber' ) ) {
        $wp_roles->roles['subscriber']['name'] = 'Demo';
        $wp_roles->role_names['subscriber'] = 'Demo';
    }

    // 3. Define Capabilities
    $view_cap = 'view_wedding_script';
    $use_cap  = 'use_wedding_script';

    // 4. Assign to Subscriber/Demo (View Only)
    $subscriber = get_role( 'subscriber' );
    if ( $subscriber ) {
        $subscriber->add_cap( $view_cap );
        $subscriber->remove_cap( $use_cap ); 
    }

    // 5. Assign to Customer/Client (Full Access)
    $customer = get_role( 'customer' );
    if ( $customer ) {
        $customer->add_cap( $view_cap );
        $customer->add_cap( $use_cap );
    }

    // 6. Assign to Admin (Full Access)
    $admin = get_role( 'administrator' );
    if ( $admin ) {
        $admin->add_cap( $view_cap );
        $admin->add_cap( $use_cap );
    }
}
add_action( 'init', 'torre_sever_register_roles_caps' );

/**
 * Hide unneeded roles from the WordPress admin.
 */
add_filter( 'editable_roles', function ( $roles ) {
    $roles_to_hide = array( 'translator', 'contributor', 'author', 'editor' );

    foreach ( $roles_to_hide as $role_slug ) {
        if ( isset( $roles[ $role_slug ] ) ) {
            unset( $roles[ $role_slug ] );
        }
    }

    return $roles;
});

/**
 * Back to Top Button
 */
add_action('wp_footer', function() {
    ?>
    <button id="backToTop" aria-label="Back to top">
        ↑
    </button>
    <?php
});

/**
 * Redirect Lost Password URL to Custom Page
 */
add_filter( 'lostpassword_url', 'custom_lost_password_url', 10, 2 );
function custom_lost_password_url( $lostpassword_url, $redirect ) {
    return home_url( '/lost-password/' );
}

/**
 * Handle Lost Password Redirect for wp-login.php?action=lostpassword
 */
add_action( 'init', 'redirect_to_custom_lostpassword' );
function redirect_to_custom_lostpassword() {
    if ( ! is_admin() && $_SERVER['REQUEST_METHOD'] == 'GET' && isset( $_GET['action'] ) && $_GET['action'] == 'lostpassword' ) {
        if ( ! is_user_logged_in() ) {
            wp_redirect( home_url( '/lost-password/' ) );
            exit;
        }
    }
}