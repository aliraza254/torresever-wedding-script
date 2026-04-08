<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Composer Autoloader (DOMPDF)
if ( file_exists( dirname( __FILE__ ) . '/vendor/autoload.php' ) ) {
    require_once dirname( __FILE__ ) . '/vendor/autoload.php';
}

// Include Menu Configuration
require_once dirname( __FILE__ ) . '/wedding-script-menu-config.php';

/**
 * 0. Helper Functions
 */
function wedding_get_menu_item_image_url( $item_id, $default = '' ) {
    // Check Overrides first
    $overrides = get_option( 'wedding_menu_item_overrides', array() );
    if ( ! empty( $overrides[ $item_id ]['image'] ) ) {
        return $overrides[ $item_id ]['image'];
    }

    // Fallback to legacy option
    $all_images = get_option( 'wedding_menu_item_images', array() );
    if ( ! empty( $all_images[ $item_id ] ) ) {
        return $all_images[ $item_id ];
    }
    return $default;
}

function wedding_get_menu_item_label( $item_id, $default = '' ) {
    return wedding_get_menu_item_override( $item_id, 'label', $default );
}

function wedding_get_menu_item_price( $item_id, $default = '' ) {
    return wedding_get_menu_item_override( $item_id, 'price', $default );
}

function wedding_get_menu_item_description( $item_id, $default = '' ) {
    return wedding_get_menu_item_override( $item_id, 'description', $default );
}


function wedding_get_dynamic_decoration() {
    $structure = wedding_get_decoration_structure();
    $overrides = get_option( 'wedding_decoration_overrides', array() );

    // 1. Global
    if ( isset( $overrides['global'] ) ) {
        if ( ! empty( $overrides['global']['title'] ) ) $structure['global']['title'] = $overrides['global']['title'];
        if ( ! empty( $overrides['global']['description'] ) ) $structure['global']['description'] = $overrides['global']['description'];
    }

    // 2. Sections
    if ( isset( $structure['sections'] ) ) {
        foreach ( $structure['sections'] as $sec_key => &$section ) {
            if ( isset( $overrides[ $sec_key ] ) ) {
                $ov = $overrides[ $sec_key ];
                if ( ! empty( $ov['label'] ) ) $section['label'] = $ov['label'];
                if ( ! empty( $ov['description'] ) ) $section['description'] = $ov['description'];
                if ( ! empty( $ov['included_title'] ) ) $section['included_title'] = $ov['included_title'];
                if ( ! empty( $ov['included_items'] ) ) $section['included_items'] = $ov['included_items']; 
                if ( ! empty( $ov['image'] ) && is_array($section['image']) ) $section['image']['default'] = $ov['image'];

                // Handle Banquet Options (Indoor/Outdoor)
                if ( isset( $section['options'] ) && isset( $ov['options'] ) ) {
                    foreach ( $section['options'] as $opt_key => &$option ) {
                        if ( isset( $ov['options'][ $opt_key ] ) ) {
                            $opt_ov = $ov['options'][ $opt_key ];
                            if ( ! empty( $opt_ov['label'] ) ) $option['label'] = $opt_ov['label'];
                            if ( ! empty( $opt_ov['image'] ) && is_array($option['image']) ) $option['image']['default'] = $opt_ov['image'];
                            if ( ! empty( $opt_ov['sub_options_title'] ) ) $option['sub_options_title'] = $opt_ov['sub_options_title'];

                            // Sub Options
                            if ( isset( $option['sub_options'] ) && isset( $opt_ov['sub_options'] ) ) {
                                foreach ( $option['sub_options'] as $sub_key => &$sub_opt ) {
                                    if ( isset( $opt_ov['sub_options'][ $sub_key ] ) ) {
                                        $sub_ov = $opt_ov['sub_options'][ $sub_key ];
                                        if ( ! empty( $sub_ov['label'] ) ) $sub_opt['label'] = $sub_ov['label'];
                                        if ( ! empty( $sub_ov['image'] ) && is_array($sub_opt['image']) ) $sub_opt['image']['default'] = $sub_ov['image'];
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    return $structure;
}


function wedding_get_dynamic_menu() {
    $structure = wedding_get_menu_structure();
    $overrides = get_option( 'wedding_menu_item_overrides', array() );
    $structure_overrides = get_option( 'wedding_menu_structure_overrides', array() );

    // Walk through structure and apply overrides
    foreach ( $structure as $menu_key => &$menu ) {
        // Apply Menu-level overrides
        if ( ! empty( $structure_overrides[$menu_key]['menu_intro'] ) ) {
            $menu['menu_intro'] = $structure_overrides[$menu_key]['menu_intro'];
        }
        if ( ! empty( $structure_overrides[$menu_key]['label'] ) ) {
            $menu['label'] = $structure_overrides[$menu_key]['label'];
        }

        if ( ! isset( $menu['sections'] ) || ! is_array( $menu['sections'] ) ) continue;
        foreach ( $menu['sections'] as $sec_key => &$section ) {
            // Apply Section Overrides (intro, footer, label, description)
            if ( ! empty( $structure_overrides[$menu_key][$sec_key]['label'] ) ) {
                $section['label'] = $structure_overrides[$menu_key][$sec_key]['label'];
            }
            if ( ! empty( $structure_overrides[$menu_key][$sec_key]['intro'] ) ) {
                $section['intro'] = $structure_overrides[$menu_key][$sec_key]['intro'];
            }
            if ( ! empty( $structure_overrides[$menu_key][$sec_key]['footer'] ) ) {
                $section['footer'] = $structure_overrides[$menu_key][$sec_key]['footer'];
            }
            if ( ! empty( $structure_overrides[$menu_key][$sec_key]['description'] ) ) {
                $section['description'] = $structure_overrides[$menu_key][$sec_key]['description'];
            }

            if ( ! isset( $section['items'] ) || ! is_array( $section['items'] ) ) continue;
            foreach ( $section['items'] as $item_id => &$item ) {
                // Ensure item is array
                if ( ! is_array( $item ) ) {
                    $item = array( 'label' => $item, 'default_image' => '', 'type' => 'checkbox' ); // fallback
                }

                // Check for Hiding
                if ( ! empty( $overrides[ $item_id ]['hide'] ) ) {
                    unset( $section['items'][ $item_id ] );
                    continue;
                }

                // Apply Overrides
                if ( ! empty( $overrides[ $item_id ]['label'] ) ) {
                    $item['label'] = $overrides[ $item_id ]['label'];
                }
                if ( ! empty( $overrides[ $item_id ]['price'] ) ) {
                    $item['extra_price'] = $overrides[ $item_id ]['price'];
                }
                if ( ! empty( $overrides[ $item_id ]['description'] ) ) {
                    $item['description'] = $overrides[ $item_id ]['description'];
                }

                // Image Override Logic (Check Override -> Legacy -> Default)
                $img = '';
                if ( ! empty( $overrides[ $item_id ]['image'] ) ) {
                    $img = $overrides[ $item_id ]['image'];
                } else {
                    $legacy = get_option( 'wedding_menu_item_images', array() );
                    if ( ! empty( $legacy[ $item_id ] ) ) {
                        $img = $legacy[ $item_id ];
                    } else {
                        $img = isset($item['default_image']) ? $item['default_image'] : '';
                    }
                }
                $item['image'] = $img;
            }
        }
    }
    return $structure;
}

function wedding_get_decoration_image_url( $item_id, $default = '' ) {
    $all_images = get_option( 'wedding_decoration_item_images', array() );
    if ( ! empty( $all_images[ $item_id ] ) ) {
        return $all_images[ $item_id ];
    }
    return $default;
}

function wedding_get_extra_setting( $item_id, $field, $default = '' ) {
    $all_settings = get_option( 'wedding_extra_item_settings', array() );
    // Structure: $all_settings[$item_id]['image'] or ['price']
    if ( ! empty( $all_settings[ $item_id ][ $field ] ) ) {
        return $all_settings[ $item_id ][ $field ];
    }
    return $default;
}

function wedding_get_provider_image_url( $item_id, $default = '' ) {
    $all_images = get_option( 'wedding_providers_item_images', array() );
    if ( ! empty( $all_images[ $item_id ] ) ) {
        return $all_images[ $item_id ];
    }
    return $default;
}

/**
 * 1. Register 'wedding_script' Custom Post Type
 */
function register_wedding_script_cpt() {
    $labels = array(
        'name'                  => _x( 'Usuaris', 'Post Type General Name', 'hello-elementor-child' ),
        'singular_name'         => _x( 'Usuaris', 'Post Type Singular Name', 'hello-elementor-child' ),
        'menu_name'             => __( 'Configurador', 'hello-elementor-child' ),
        'name_admin_bar'        => __( 'Configurador', 'hello-elementor-child' ),
        'archives'              => __( 'Item Archives', 'hello-elementor-child' ),
        'attributes'            => __( 'Item Attributes', 'hello-elementor-child' ),
        'parent_item_colon'     => __( 'Parent Item:', 'hello-elementor-child' ),
        'all_items'             => __( 'Usuaris ', 'hello-elementor-child' ),
        'add_new_item'          => __( 'Add New Usuaris', 'hello-elementor-child' ),
        'add_new'               => __( 'Add New', 'hello-elementor-child' ),
        'new_item'              => __( 'New Item', 'hello-elementor-child' ),
        'edit_item'             => __( 'Edit Usuaris', 'hello-elementor-child' ),
        'update_item'           => __( 'Update Usuaris', 'hello-elementor-child' ),
        'view_item'             => __( 'View Usuaris', 'hello-elementor-child' ),
        'view_items'            => __( 'View Usuaris', 'hello-elementor-child' ),
        'search_items'          => __( 'Search Item', 'hello-elementor-child' ),
        'not_found'             => __( 'Not found', 'hello-elementor-child' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'hello-elementor-child' ),
    );
    $args = array(
        'label'                 => __( 'Configurador', 'hello-elementor-child' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'author', 'custom-fields' ), // Title will be "Wedding Script - [Client Name]"
        'hierarchical'          => false,
        'public'                => false, // Not public on frontend
        'show_ui'               => true,  // Show in Admin
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-heart', // Wedding icon
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => false,
        'can_export'            => true,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'capability_type'       => 'post',
        'capabilities' => array(
            'create_posts' => 'do_not_allow', // Users cannot create via Admin UI manually mostly
        ),
        'map_meta_cap' => true,
    );
    register_post_type( 'wedding_script', $args );
}
add_action( 'init', 'register_wedding_script_cpt', 0 );


/**
 * 2. AJAX: Save Wedding Data
 */
add_action( 'wp_ajax_save_wedding_tab_data', 'handle_save_wedding_data' );
// No nopriv because user must be logged in

function handle_save_wedding_data() {
    check_ajax_referer( 'wedding_script_nonce', 'nonce' );

    if ( ! is_user_logged_in() || ! current_user_can( 'use_wedding_script' ) ) {
        wp_send_json_error( array( 'message' => 'Permission denied' ) );
    }

    $user_id = get_current_user_id();
    $raw_data = isset($_POST['data']) ? $_POST['data'] : '';
    // Support both JSON string (from proceedWithSubmission) and array (legacy/other callers)
    if ( is_string($raw_data) ) {
        $data = json_decode( stripslashes($raw_data), true );
    } else {
        $data = $raw_data;
    }
    if ( ! is_array($data) ) $data = array();
    
    // 1. Find or Create Post for User
    $args = array(
        'post_type' => 'wedding_script',
        'author'    => $user_id,
        'posts_per_page' => 1,
        'post_status' => array('publish', 'draft', 'pending'),
    );
    $query = new WP_Query($args);
    
    $post_id = 0;
    if ( $query->have_posts() ) {
        $query->the_post();
        $post_id = get_the_ID();
    } else {
        // Create new
        $user_info = get_userdata($user_id);
        $post_title = 'Usuaris - ' . $user_info->display_name;
        
        $post_id = wp_insert_post(array(
            'post_title' => $post_title,
            'post_status' => 'publish',
            'post_type' => 'wedding_script',
            'post_author' => $user_id
        ));
    }
    wp_reset_postdata();

    if ( ! $post_id ) {
        wp_send_json_error( array( 'message' => 'Could not create post' ) );
    }

    // 1.5 CHECK LOCK STATUS
    $status = get_post_meta( $post_id, '_status', true );
    if ( $status === 'submitted' && ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( array( 'message' => 'Script is submitted and locked.' ) );
    }

    // 2. Save Locking Checks
    // ... (rest of function)

    // Clean up zombie keys for menu radios to prevent duplicates in admin display
    $confirmed_menu_type = null;
    $zombie_keys = ['menuTypeRadio[', 'menuTypeRadio[]', 'menu-gourmet-radio', 'menu-essencia-radio', 'menu-showcooking-radio'];
    foreach ($zombie_keys as $z_key) {
        if (isset($data[$z_key])) {
            if ($data[$z_key]['checked'] ?? false) {
                // If one was checked, grab its value to keep it alive correctly
                $confirmed_menu_type = $data[$z_key]['value'];
            }
            unset($data[$z_key]);
        }
    }
    
    // Explicitly add it back cleanly if found (and handle global lock consistency)
    if (!empty($confirmed_menu_type)) {
        // $confirmed_menu_type could be a string or an array — normalize to array of strings
        if (is_array($confirmed_menu_type)) {
            $menu_vals = $confirmed_menu_type;
        } else {
            $menu_vals = array($confirmed_menu_type);
        }
        $data['menuTypeRadio'] = array(
            'value' => $menu_vals,
            'checked' => true
        );
    }

    // 3. Merge with Existing Data (Crucial for Tab 7 partial submits to not wipe Tab 2/4/5/6)
    $existing_data_json = get_post_meta( $post_id, '_wedding_script_data', true );
    $existing_data = json_decode( $existing_data_json, true );
    if ( ! is_array( $existing_data ) ) $existing_data = array();
    
    // Explicitly handle "Ghosting" for McDonald's Burgers
    // If we are saving Tab 5 data (containing aperitif_food-extra)
    // but the burgerMain checkbox is no longer present, clear its sub-dependencies.
    if ( isset($data['aperitif_food-extra']) ) {
        $checked_extras = isset($data['aperitif_food-extra']['value']) ? $data['aperitif_food-extra']['value'] : array();
        if ( !in_array('burgerMain', (array)$checked_extras) ) {
            unset($existing_data['beef_burger']);
            unset($existing_data['chicken_burger']);
            unset($existing_data['beef_burger_qty']);
            unset($existing_data['chicken_burger_qty']);
        }
        if ( !in_array('donutsMain', (array)$checked_extras) ) {
            unset($existing_data['donut_extras_qty']);
        }
    }

    // Merge incoming data into existing data
    foreach ($data as $k => $v) {
        if ( is_array($v) && isset($v['checked']) && $v['checked'] === false ) {
            // Explicitly remove from DB if unchecked on frontend
            unset($existing_data[$k]);
        } else {
            $existing_data[$k] = $v;
        }
    }

    update_post_meta( $post_id, '_wedding_script_data', wp_slash( json_encode( $existing_data ) ) );
    
    // Update individual Metas for Columns
    // Ensure we use the correct keys from frontend (IDs)
    if ( isset( $data['weddingDate'] ) ) update_post_meta( $post_id, '_wedding_date', $data['weddingDate']['value'] );
    // Guests column removed as per request
    if ( isset( $data['menuTestDate'] ) ) update_post_meta( $post_id, '_menu_test_date', $data['menuTestDate']['value'] );
    
    update_post_meta( $post_id, '_last_updated', current_time( 'mysql' ) );

    wp_send_json_success( array( 'message' => 'Saved successfully', 'post_id' => $post_id ) );
}

/**
 * 2.5 AJAX: Save Menu Final (Independent Lock)
 */
add_action( 'wp_ajax_save_menu_final', 'handle_save_menu_final' );

function handle_save_menu_final() {
    check_ajax_referer( 'wedding_script_nonce', 'nonce' );

    if ( ! is_user_logged_in() || ! current_user_can( 'use_wedding_script' ) ) {
        wp_send_json_error( 'Permission denied' );
    }

    $post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
    $menu_data = isset( $_POST['menu_data'] ) ? $_POST['menu_data'] : array();
    $user_id = get_current_user_id();

    // Find or Create Post for User if post_id is not provided
    if ( ! $post_id ) {
        $args = array(
            'post_type' => 'wedding_script',
            'author'    => $user_id,
            'posts_per_page' => 1,
            'post_status' => array('publish', 'draft', 'pending'),
        );
        $query = new WP_Query($args);
        
        if ( $query->have_posts() ) {
            $query->the_post();
            $post_id = get_the_ID();
        } else {
            // Create new
            $user_info = get_userdata($user_id);
            $post_title = 'Usuaris - ' . $user_info->display_name;
            
            $post_id = wp_insert_post(array(
                'post_title' => $post_title,
                'post_status' => 'publish',
                'post_type' => 'wedding_script',
                'post_author' => $user_id
            ));
        }
        wp_reset_postdata();
    }

    if ( ! $post_id ) {
        wp_send_json_error( array( 'message' => 'No es pot crear l\'script de les noces' ) );
    }

    // Check if user is author or admin
    $post = get_post( $post_id );
    if ( ! $post || ( $post->post_author != $user_id && ! current_user_can( 'manage_options' ) ) ) {
        wp_send_json_error( array( 'message' => 'Accés denegat' ) );
    }

    $is_draft = isset( $_POST['is_draft'] ) ? filter_var( $_POST['is_draft'], FILTER_VALIDATE_BOOLEAN ) : false;

    // 1. Set Menu Locked only if final
    if ( ! $is_draft ) {
        update_post_meta( $post_id, '_menu_locked', '1' );
    }

    // 2. Persist the current menu data into the main script blob if possible
    // This ensures that when the user loads the script, the selections are preserved
    $existing_data_json = get_post_meta( $post_id, '_wedding_script_data', true );
    $existing_data = json_decode( $existing_data_json, true );
    if ( ! is_array( $existing_data ) ) {
        $existing_data = array();
    }

    // Clean up old or discarded menu data before merging
    $all_menus = array('gourmet', 'essencia', 'showcooking');
    $discard_menus = array();
    
    if ( ! $is_draft && isset( $_POST['confirmed_menu'] ) && !empty( $_POST['confirmed_menu'] ) ) {
        $confirmed = sanitize_text_field( $_POST['confirmed_menu'] );
        $discard_menus = array_diff($all_menus, array($confirmed));
    } elseif ( $is_draft && isset( $_POST['selected_menus'] ) && is_array( $_POST['selected_menus'] ) ) {
        $selected_safe = array_map('sanitize_text_field', $_POST['selected_menus']);
        $discard_menus = array_diff($all_menus, $selected_safe);
    }

    if ( !empty($discard_menus) ) {
        foreach ($existing_data as $key => $val) {
            foreach ($discard_menus as $dm) {
                $lk = strtolower($key);
                $ldm = strtolower($dm);
                if (strpos($lk, $ldm) === 0 || $lk === 'menu-' . $ldm . '-radio') {
                    unset($existing_data[$key]);
                }
            }
        }
        
        // Remove any variations of menuTypeRadio keys that might have been duplicated
        unset($existing_data['menuTypeRadio']);
        unset($existing_data['menuTypeRadio[']);
        unset($existing_data['menuTypeRadio[]']);
    }

    // Merge menu_data into existing_data
    foreach ( $menu_data as $key => $value ) {
        if ( is_array($value) && isset($value['value']) ) {
            // Data is structured as { value: '...', checked: true } from our updated JS
            $existing_data[$key] = array(
                'value'   => is_array($value['value']) ? array_map('sanitize_text_field', $value['value']) : sanitize_text_field($value['value']),
                'type'    => 'manual'
            );
            if (isset($value['checked']) && ($value['checked'] === true || $value['checked'] === 'true' || $value['checked'] === 'on' || $value['checked'] === 1 || $value['checked'] === '1')) {
                $existing_data[$key]['checked'] = true;
            }
            $sync_val = is_array($value['value']) ? '' : sanitize_text_field($value['value']);
        } else {
            // Fallback for flat structure
            $clean_val = is_array($value) ? array_map('sanitize_text_field', $value) : sanitize_text_field($value);
            $existing_data[$key] = array(
                'value' => $clean_val,
                'type'  => 'manual' // Default type for this save
            );
            $sync_val = is_array($value) ? '' : sanitize_text_field($value);
        }
        
        // Sync specific critical metas
        if ( $key === 'menuTestDate' ) update_post_meta( $post_id, '_menu_test_date', $sync_val );
        if ( $key === 'menuNotes' ) update_post_meta( $post_id, '_menu_notes', $sync_val );
    }

    // Explicitly set the confirmed menu type as an array (since it's a checkbox array field)
    if ( ! $is_draft && isset( $_POST['confirmed_menu'] ) && !empty( $_POST['confirmed_menu'] ) ) {
        $existing_data['menuTypeRadio[]'] = array(
            'value' => array( sanitize_text_field( $_POST['confirmed_menu'] ) ),
            'type'  => 'manual'
        );
    } elseif ( $is_draft && isset( $_POST['selected_menus'] ) && is_array( $_POST['selected_menus'] ) ) {
        $existing_data['menuTypeRadio[]'] = array(
            'value' => array_map('sanitize_text_field', $_POST['selected_menus']),
            'type'  => 'manual'
        );
    }

    update_post_meta( $post_id, '_wedding_script_data', wp_slash( json_encode( $existing_data ) ) );
    update_post_meta( $post_id, '_last_updated', current_time( 'mysql' ) );

    $msg = $is_draft ? 'Esborrany de menú desat correctament per a la prova.' : 'Menú confirmat i bloquejat correctament.';
    wp_send_json_success( array( 'message' => $msg, 'post_id' => $post_id ) );
}

/**
 * 2.6 AJAX: Unlock Menu (Admin Only)
 */
add_action( 'wp_ajax_unlock_menu', 'handle_unlock_menu' );

function handle_unlock_menu() {
    check_ajax_referer( 'save_wedding_script_admin', 'nonce' );

    $post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
    if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
        wp_send_json_error( array( 'message' => 'Access denied' ) );
    }

    delete_post_meta( $post_id, '_menu_locked' );
    
    wp_send_json_success( array( 'message' => 'Menu unlocked successfully' ) );
}

/**
 * 2.7 AJAX: Lock Menu (Admin Only)
 */
add_action( 'wp_ajax_lock_menu', 'handle_lock_menu' );

function handle_lock_menu() {
    check_ajax_referer( 'save_wedding_script_admin', 'nonce' );

    $post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
    if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
        wp_send_json_error( array( 'message' => 'Access denied' ) );
    }

    update_post_meta( $post_id, '_menu_locked', '1' );
    
    wp_send_json_success( array( 'message' => 'Menu locked successfully' ) );
}

/**
 * 3. AJAX: Load Wedding Data
 */
add_action( 'wp_ajax_get_wedding_tab_data', 'handle_get_wedding_data' );

function handle_get_wedding_data() {
    check_ajax_referer( 'wedding_script_nonce', 'nonce' );

    $user_id = get_current_user_id();
    
    $args = array(
        'post_type' => 'wedding_script',
        'author'    => $user_id,
        'posts_per_page' => 1
    );
    $query = new WP_Query($args);

    if ( $query->have_posts() ) {
        $query->the_post();
        $post_id = get_the_ID();
        
        $json_data = get_post_meta( $post_id, '_wedding_script_data', true );
        $status = get_post_meta( $post_id, '_status', true );
        // Also get locking status
        $menu_locked = get_post_meta( $post_id, '_menu_test_date_locked', true );
        
        // Get Uploaded Docs
        $uploaded_docs = array();
        // Scan for keys starting with _doc_ and not ending in _id
        $all_meta = get_post_meta($post_id);
        foreach($all_meta as $key => $val) {
            if (strpos($key, '_doc_') === 0 && strpos($key, '_id') === false) {
                // _doc_image_rights -> image_rights
                $clean_key = str_replace('_doc_', '', $key);
                $uploaded_docs[$clean_key] = $val[0];
            }
        }

        $response = array(
            'data' => json_decode( $json_data ),
            'status' => $status,
            'locks' => array(
                'menuTestDate' => (bool)$menu_locked
            ),
            'uploaded_docs' => $uploaded_docs
        );
        
        wp_send_json_success( $response );
    } else {
        wp_send_json_error( array( 'message' => 'No script found' ) );
    }
    wp_reset_postdata();
}

/**
 * 3.5 AJAX: Unlock Wedding Script (Admin)
 */
add_action( 'wp_ajax_unlock_wedding_script', 'handle_unlock_wedding_script' );
function handle_unlock_wedding_script() {
    // Verify user capabilities (must be editor or admin)
    if ( ! current_user_can( 'edit_others_posts' ) ) {
        wp_send_json_error( array( 'message' => 'Unauthorized' ) );
    }

    $post_id = intval( $_POST['post_id'] );
    if ( ! $post_id ) {
        wp_send_json_error( array( 'message' => 'Missing Post ID' ) );
    }

    // Unlock logic
    update_post_meta( $post_id, '_status', 'draft' );
    update_post_meta( $post_id, '_menu_test_date_locked', false ); // Optional: unlock menu test too? User said "change anything".

    wp_send_json_success( array( 'message' => 'Script unlocked successfully.' ) );
}

/**
 * 3.6 AJAX: Lock Wedding Script (Admin)
 */
add_action( 'wp_ajax_lock_wedding_script', 'handle_lock_wedding_script' );
function handle_lock_wedding_script() {
    if ( ! current_user_can( 'edit_others_posts' ) ) {
        wp_send_json_error( array( 'message' => 'Unauthorized' ) );
    }

    $post_id = intval( $_POST['post_id'] );
    if ( ! $post_id ) {
        wp_send_json_error( array( 'message' => 'Missing Post ID' ) );
    }

    // Lock logic
    update_post_meta( $post_id, '_status', 'submitted' );
    // Lock menu test too
    $menu_date = get_post_meta( $post_id, '_menu_test_date', true );
    if($menu_date) update_post_meta( $post_id, '_menu_test_date_locked', true );

    wp_send_json_success( array( 'message' => 'Script locked and marked as submitted.' ) );
}


/**
 * 4. Admin Columns
 */
add_filter( 'manage_wedding_script_posts_columns', 'set_custom_wedding_columns' );
function set_custom_wedding_columns( $columns ) {
    $new_columns = array();
    $new_columns['cb'] = $columns['cb'];
    $new_columns['client_info'] = __( 'Client', 'hello-elementor-child' ); // New Column
    $new_columns['wedding_date'] = __( 'Wedding Date', 'hello-elementor-child' );
    $new_columns['menu_test'] = __( 'Menu Test', 'hello-elementor-child' );
    // $new_columns['guests'] = __( 'Guests', 'hello-elementor-child' ); // Removed
    $new_columns['status'] = __( 'Status', 'hello-elementor-child' );
    $new_columns['last_updated'] = __( 'Last Updated', 'hello-elementor-child' );
    return $new_columns;
}

add_action( 'manage_wedding_script_posts_custom_column', 'custom_wedding_column_content', 10, 2 );
function custom_wedding_column_content( $column, $post_id ) {
    // Helper to lazy-load from JSON if meta is missing
    $get_val = function($meta_key, $json_key) use ($post_id) {
        $val = get_post_meta( $post_id, $meta_key, true );
        if ( ! $val ) {
            // Try fallback from JSON
            $json = get_post_meta( $post_id, '_wedding_script_data', true );
            $data = json_decode( $json, true );
            if ( isset( $data[$json_key]['value'] ) ) {
                $val = $data[$json_key]['value'];
                // Self-Heal
                update_post_meta( $post_id, $meta_key, $val );
            }
        }
        return $val;
    };

    switch ( $column ) {
        case 'client_info':
            $author_id = get_post_field( 'post_author', $post_id );
            $user_info = get_userdata( $author_id );
            if($user_info) {
                echo '<strong>' . esc_html( $user_info->display_name ) . '</strong><br>';
                echo '<a href="mailto:' . esc_attr($user_info->user_email) . '">' . esc_html( $user_info->user_email ) . '</a>';
            } else {
                echo 'Unknown User';
            }
            break;
        case 'wedding_date':
            echo esc_html( $get_val( '_wedding_date', 'weddingDate' ) );
            break;
        case 'menu_test':
            echo esc_html( $get_val( '_menu_test_date', 'menuTestDate' ) );
            break;
        case 'status':
            $status = get_post_meta( $post_id, '_status', true );
            if($status === 'submitted') {
                echo '<span style="color:green; font-weight:bold;">Submitted</span>';
            } else {
                echo '<span style="color:orange;">Draft</span>';
            }
            break;
        case 'last_updated':
            echo get_post_meta( $post_id, '_last_updated', true );
            break;
    }
}

/**
 * 5. AJAX: Upload Document
 */
add_action( 'wp_ajax_upload_wedding_doc', 'handle_upload_wedding_doc' );

function handle_upload_wedding_doc() {
    check_ajax_referer( 'wedding_script_nonce', 'nonce' );

    if ( ! is_user_logged_in() || ! current_user_can( 'use_wedding_script' ) ) wp_send_json_error( array( 'message' => 'Permission denied' ) );

    if ( empty( $_FILES['file'] ) ) wp_send_json_error( array( 'message' => 'No file uploaded' ) );

    $user_id = get_current_user_id();
    $doc_key = sanitize_text_field( $_POST['doc_key'] ); // e.g., 'image_rights'
    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    
    // Find Script
    if ( ! $post_id ) {
        $args = array(
            'post_type' => 'wedding_script',
            'author'    => $user_id,
            'posts_per_page' => 1
        );
        $query = new WP_Query($args);
        
        if ( ! $query->have_posts() ) wp_send_json_error( array( 'message' => 'Script not found. Save first.' ) );
        
        $query->the_post();
        $post_id = get_the_ID();
        wp_reset_postdata();
    } else {
        // Correct check for admin or owner
        if ( ! current_user_can('edit_post', $post_id) ) {
            wp_send_json_error( array( 'message' => 'Permission denied for this script' ) );
        }
    }

    // Check Lock
    $existing = get_post_meta( $post_id, '_doc_' . $doc_key, true );
    if ( $existing ) {
        wp_send_json_error( array( 'message' => 'Document already uploaded and locked.' ) );
    }

    // Handle Upload
    require_once( ABSPATH . 'wp-admin/includes/image.php' );
    require_once( ABSPATH . 'wp-admin/includes/file.php' );
    require_once( ABSPATH . 'wp-admin/includes/media.php' );

    $attachment_id = media_handle_upload( 'file', $post_id );

    if ( is_wp_error( $attachment_id ) ) {
        wp_send_json_error( array( 'message' => 'Upload failed: ' . $attachment_id->get_error_message() ) );
    }

    // Save Meta and Lock
    $file_url = wp_get_attachment_url( $attachment_id );
    update_post_meta( $post_id, '_doc_' . $doc_key, $file_url );
    update_post_meta( $post_id, '_doc_' . $doc_key . '_id', $attachment_id );

    wp_send_json_success( array( 
        'message' => 'Uploaded successfully', 
        'url' => $file_url 
    ) );
}

/**
 * 5.5 AJAX: Remove Document (Admin Only)
 */
add_action( 'wp_ajax_remove_wedding_doc', 'handle_remove_wedding_doc' );
function handle_remove_wedding_doc() {
    check_ajax_referer( 'save_wedding_script_admin', 'nonce' );

    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( array( 'message' => 'Permission denied' ) );

    $post_id = intval( $_POST['post_id'] );
    $doc_key = sanitize_text_field( $_POST['doc_key'] );

    if ( ! $post_id || ! $doc_key ) wp_send_json_error( array( 'message' => 'Missing data' ) );

    // Delete Meta
    delete_post_meta( $post_id, '_doc_' . $doc_key );
    delete_post_meta( $post_id, '_doc_' . $doc_key . '_id' );

    wp_send_json_success( array( 'message' => 'Document removed' ) );
}

/**
 * 6. AJAX: Send Notification
 */
add_action( 'wp_ajax_send_wedding_notification', 'handle_send_wedding_notification' );

function handle_send_wedding_notification() {
    check_ajax_referer( 'wedding_script_nonce', 'nonce' );

    $user_id = get_current_user_id();
    $user_info = get_userdata($user_id);

    // Update Status
    // Find Post
    $args = array(
        'post_type' => 'wedding_script',
        'author'    => $user_id,
        'posts_per_page' => 1
    );
    $query = new WP_Query($args);
    
    if ( $query->have_posts() ) {
        $query->the_post();
        $post_id = get_the_ID();
        update_post_meta( $post_id, '_status', 'submitted' );
        
        // Lock Menu Date explicitly if not already
        $menu_date = get_post_meta( $post_id, '_menu_test_date', true );
        if($menu_date) update_post_meta( $post_id, '_menu_test_date_locked', true );
    } else {
        wp_send_json_error( array( 'message' => 'Script not found' ) );
    }
    wp_reset_postdata();

    // Send Email via Helper (uses new Admin Emails setting)
    send_wedding_email_notification( $post_id, 'submission_alert' );
    // Client confirmation email
    send_wedding_email_notification( $post_id, 'client_submission_confirmation' );

    wp_send_json_success( array( 'message' => 'Notification sent' ) );
}
// ... (Existing Code)

/**
 * 7. Admin Meta Box: Script Details
 */
add_action( 'add_meta_boxes', 'add_wedding_script_meta_box' );

function add_wedding_script_meta_box() {
    add_meta_box(
        'wedding_script_details',
        __( 'Script Details & Documents', 'hello-elementor-child' ),
        'render_wedding_script_meta_box',
        'wedding_script',
        'normal',
        'high'
    );
    // add_meta_box(
    //     'wedding_script_budget',
    //     __( 'Resum del Pressupost', 'hello-elementor-child' ),
    //     'render_wedding_budget_meta_box',
    //     'wedding_script',
    //     'normal',
    //     'high'
    // );
}

function render_wedding_budget_meta_box( $post ) {
    $data_json = get_post_meta( $post->ID, '_wedding_script_data', true );
    $data = json_decode( $data_json, true );
    if ( ! is_array($data) ) $data = array();

    // DEBUG: dump full data to error log
    error_log( 'DEBUG budget_meta_box post ' . $post->ID . ' ALL data keys: ' . implode(', ', array_keys($data)) );
    // Extras sections (with and without [] suffix)
    foreach ( array('rooms', 'welcome_drinks', 'ceremony', 'aperitif_decoration', 'aperitif_food', 'banquet_extras', 'party_extras') as $_sk ) {
        $v1 = isset($data[$_sk . '[]']) ? $data[$_sk . '[]'] : 'NOT SET';
        $v2 = isset($data[$_sk])       ? $data[$_sk]        : 'NOT SET';
        error_log( 'DEBUG budget_meta_box ' . $_sk . '[]: ' . print_r($v1, true) . ' | ' . $_sk . ': ' . print_r($v2, true) );
    }
    // Menu tab keys (dish selections stored as bracket-notation keys)
    $menu_like_keys = array_filter(array_keys($data), function($k){ return strpos($k, 'gourmet') === 0 || strpos($k, 'essencia') === 0 || strpos($k, 'showcooking') === 0; });
    foreach ($menu_like_keys as $mk) {
        error_log( 'DEBUG budget_meta_box MENU KEY ' . $mk . ': ' . print_r($data[$mk], true) );
    }

    // --- Pricing options ---
    $price_adult    = get_post_meta( $post->ID, '_wedding_menu_price_adult', true );
    $price_children = get_post_meta( $post->ID, '_wedding_menu_price_children', true );
    if ( empty($price_adult) )    $price_adult    = get_option( 'wedding_menu_price_adult_2026',    '180' );
    if ( empty($price_children) ) $price_children = get_option( 'wedding_menu_price_children_2026', '50' );
    $price_adult    = floatval( $price_adult );
    $price_children = floatval( $price_children );

    $menu_extra_price  = floatval( get_option( 'wedding_menu_extra_person_price', '75' ) );
    $room_bundle_price = floatval( get_option( 'wedding_extra_room_bundle_price', '215' ) );
    $sgae_base         = floatval( get_option( 'wedding_sgae_price', '250' ) );
    $sgae_iva          = floatval( get_option( 'wedding_sgae_iva',   '21'  ) );

    // --- Guest counts ---
    $adults   = intval( isset($data['weddingAdults']['value'])   ? $data['weddingAdults']['value']   : 0 );
    $children = intval( isset($data['weddingChildren']['value']) ? $data['weddingChildren']['value'] : 0 );
    $total_guests = $adults + $children;

    // Menu test guests (first 2 deducted = free)
    $menu_test_guests = intval( isset($data['menuTestGuests']['value']) ? $data['menuTestGuests']['value'] : 0 );
    $menu_test_billable = max(0, $menu_test_guests - 2);

    $grand_total = 0.0;
    $sections = array();

    // ─────────────────────────────────────────────
    // SECTION 1: MENÚ CASAMENT (Tab 2)
    // ─────────────────────────────────────────────
    $menu_items = array();

    if ( $menu_test_billable > 0 ) {
        $line_total = $menu_extra_price * $menu_test_billable;
        $grand_total += $line_total;
        $menu_items[] = array(
            'label'      => 'Prova de Menú (Extres)',
            'unit_price' => $menu_extra_price,
            'qty'        => $menu_test_guests,
            'total'      => $line_total,
            'pre_price'  => '',
            'suffix'     => '',
        );
    }

    if ( $adults > 0 ) {
        $line_total = $price_adult * $adults;
        $grand_total += $line_total;
        $menu_items[] = array(
            'label'      => 'Menú Adults',
            'unit_price' => $price_adult,
            'qty'        => $adults,
            'total'      => $line_total,
            'pre_price'  => '',
            'suffix'     => '',
        );
    }

    if ( $children > 0 ) {
        $line_total = $price_children * $children;
        $grand_total += $line_total;
        $menu_items[] = array(
            'label'      => 'Menú Nens',
            'unit_price' => $price_children,
            'qty'        => $children,
            'total'      => $line_total,
            'pre_price'  => '',
            'suffix'     => '',
        );
    }

    if ( !empty($menu_items) ) {
        $sections['Menú Casament'] = $menu_items;
    }

    // ─────────────────────────────────────────────
    // SECTION 2: EXTRES (Tab 5) — from extras_config
    // ─────────────────────────────────────────────
    $extras_config = wedding_get_extra_structure();
    $extras_items  = array();

    // Room bundle special logic — data stored under 'rooms[]' key (checkbox name="rooms[]")
    $rooms_entry     = isset($data['rooms[]']) ? $data['rooms[]'] : ( isset($data['rooms']) ? $data['rooms'] : null );
    $rooms_values    = $rooms_entry && isset($rooms_entry['value']) ? (array)$rooms_entry['value'] : array();
    $bride_selected  = in_array('extra-room-bride', $rooms_values);
    $groom_selected  = in_array('extra-room-groom', $rooms_values);
    $is_bundle = $bride_selected && $groom_selected;

    if ( $is_bundle ) {
        $grand_total += $room_bundle_price;
        $extras_items[] = array(
            'label'      => 'Pack Habitacions (Núvia + Nuvi)',
            'unit_price' => $room_bundle_price,
            'qty'        => 1,
            'total'      => $room_bundle_price,
            'pre_price'  => '',
            'suffix'     => '',
        );
    }

    foreach ( $extras_config as $sec_key => $section ) {
        // Data is stored under 'sec_key[]' (checkbox name="sec_key[]") — fall back to 'sec_key' for legacy data
        $entry = isset($data[$sec_key . '[]']) ? $data[$sec_key . '[]'] : ( isset($data[$sec_key]) ? $data[$sec_key] : null );
        $selected_values = $entry && isset($entry['value']) ? (array)$entry['value'] : array();
        if ( empty($selected_values) ) continue;

        foreach ( $section['items'] as $item_id => $item ) {
            $input_value = isset($item['input_value']) ? $item['input_value'] : $item_id;
            if ( !in_array($input_value, $selected_values) ) continue;

            // Skip individual rooms if bundle is active
            if ( $is_bundle && ($item_id === 'extra-room-bride' || $item_id === 'extra-room-groom') ) continue;

            // McDonalds: price=0, show "A consultar preu"
            $special_type = isset($item['special_type']) ? $item['special_type'] : '';
            if ( $special_type === 'mcdonalds' ) {
                $beef    = intval( isset($data['beef_burger']['value'])    ? $data['beef_burger']['value']    : 0 );
                $chicken = intval( isset($data['chicken_burger']['value']) ? $data['chicken_burger']['value'] : 0 );
                $extras_items[] = array(
                    'label'      => html_entity_decode($item['label']),
                    'unit_price' => null,
                    'qty'        => "{$beef}/{$chicken}",
                    'total'      => null,
                    'pre_price'  => '',
                    'suffix'     => '',
                    'special'    => 'A consultar preu',
                );
                continue;
            }

            // Donuts special
            if ( $special_type === 'donuts' ) {
                $donut_qty = intval( isset($data['donut_extras_qty']['value']) ? $data['donut_extras_qty']['value'] : 50 );
                $extras_items[] = array(
                    'label'      => html_entity_decode($item['label']),
                    'unit_price' => floatval( str_replace(',', '.', $item['price']) ),
                    'qty'        => $donut_qty,
                    'total'      => floatval( str_replace(',', '.', $item['price']) ),
                    'pre_price'  => isset($item['pre_price']) ? $item['pre_price'] : '',
                    'suffix'     => isset($item['price_suffix']) ? $item['price_suffix'] : '',
                    'special'    => isset($item['price_display']) ? $item['price_display'] : '',
                );
                // don't add to total since price is fixed at 200
                $grand_total += floatval( str_replace(',', '.', $item['price']) );
                continue;
            }

            $unit_price = floatval( str_replace(',', '.', $item['price']) );
            $data_type  = isset($item['data_type']) ? $item['data_type'] : 'fixed';
            $pre_price  = isset($item['pre_price']) ? $item['pre_price'] : '';
            $suffix     = isset($item['price_suffix']) ? $item['price_suffix'] : '';
            $tax_rate   = isset($item['tax']) ? floatval($item['tax']) : 0;

            $is_room = ($item_id === 'extra-room-bride' || $item_id === 'extra-room-groom');

            if ( $data_type === 'per_person' || ( $sec_key !== 'rooms' && $data_type !== 'fixed' && $data_type !== 'simple_qty' && !$is_room ) ) {
                $qty        = $total_guests > 0 ? $total_guests : 1;
                $line_total = $unit_price * $qty;
            } elseif ( $data_type === 'simple_qty' ) {
                $qty_val    = intval( isset($data[$item_id]['value']) ? $data[$item_id]['value'] : 1 );
                $qty        = $qty_val;
                $line_total = $unit_price * $qty;
            } else {
                // fixed or room (individual, not bundle)
                $qty        = 1;
                $line_total = $unit_price;
            }

            if ( $tax_rate > 0 ) {
                $line_total += $line_total * ($tax_rate / 100);
            }

            $grand_total += $line_total;

            $extras_items[] = array(
                'label'      => html_entity_decode($item['label']),
                'unit_price' => $unit_price,
                'qty'        => $qty,
                'total'      => $line_total,
                'pre_price'  => $pre_price,
                'suffix'     => $suffix,
            );
        }
    }

    if ( !empty($extras_items) ) {
        $sections['Extres'] = $extras_items;
    }

    // ─────────────────────────────────────────────
    // SECTION 3: TAXES I CÀNONS
    // ─────────────────────────────────────────────
    $sgae_total  = $sgae_base * (1 + ($sgae_iva / 100));
    $grand_total += $sgae_total;

    $sections['Taxes i Cànons'] = array(
        array(
            'label'      => 'Cànon SGAE & AGEDI',
            'unit_price' => $sgae_base,
            'qty'        => 1,
            'total'      => $sgae_total,
            'pre_price'  => '',
            'suffix'     => '',
        ),
    );

    // ─────────────────────────────────────────────
    // RENDER
    // ─────────────────────────────────────────────
    $style_header = 'background:#f9f5f0; color:#8d4d2d; font-size:0.8rem; letter-spacing:0.5px; font-weight:bold; padding:6px 10px;';
    $style_row    = 'padding:6px 10px; font-size:0.9rem; vertical-align:middle;';
    ?>
    <style>
        #wedding_script_budget table { border-collapse: collapse; width: 100%; }
        #wedding_script_budget td, #wedding_script_budget th { border: 1px solid #e2e2e2; }
    </style>
    <table>
        <thead>
            <tr style="background:#f3eee7;">
                <th style="<?php echo $style_row; ?> width:45%;"><strong>Producte</strong></th>
                <th style="<?php echo $style_row; ?>"><strong>Preu</strong></th>
                <th style="<?php echo $style_row; ?> text-align:center;"><strong>Quantitat</strong></th>
                <th style="<?php echo $style_row; ?> text-align:right;"><strong>Total</strong></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ( $sections as $section_name => $items ): ?>
            <tr>
                <td colspan="4" style="<?php echo $style_header; ?>"><?php echo esc_html( strtoupper($section_name) ); ?></td>
            </tr>
            <?php foreach ( $items as $item ): ?>
            <tr>
                <td style="<?php echo $style_row; ?> padding-left:20px;"><?php echo esc_html($item['label']); ?></td>
                <td style="<?php echo $style_row; ?> color:#666;">
                    <?php
                    if ( isset($item['special']) && $item['special'] ) {
                        echo esc_html($item['special']);
                    } elseif ( !empty($item['pre_price']) || !empty($item['suffix']) ) {
                        $pre  = $item['pre_price'] ? esc_html($item['pre_price']) . ' ' : '';
                        $suff = $item['suffix']    ? ' ' . esc_html($item['suffix'])   : '';
                        echo $pre . number_format($item['unit_price'], 2, ',', '.') . $suff;
                    } else {
                        echo number_format($item['unit_price'], 2, ',', '.') . '€';
                    }
                    ?>
                </td>
                <td style="<?php echo $style_row; ?> text-align:center; color:#666;"><?php echo esc_html($item['qty']); ?></td>
                <td style="<?php echo $style_row; ?> text-align:right; font-weight:bold;">
                    <?php
                    if ( isset($item['special']) && $item['special'] && $item['total'] === null ) {
                        echo esc_html($item['special']);
                    } else {
                        echo number_format($item['total'], 2, ',', '.') . '€';
                    }
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endforeach; ?>
            <tr style="border-top: 2px solid #ccc;">
                <td colspan="3" style="<?php echo $style_row; ?> font-weight:bold; font-size:1rem;"><strong>Total</strong></td>
                <td style="<?php echo $style_row; ?> text-align:right; font-weight:bold; font-size:1.1rem;"><strong><?php echo number_format($grand_total, 2, ',', '.'); ?>€</strong></td>
            </tr>
        </tbody>
    </table>
    <p style="color:#999; font-size:0.8rem; margin-top:8px;">Els preus no inclouen IVA excepte SGAE. Pressupost orientatiu.</p>
    <?php
}

/**
 * 7.5 Admin Save Logic (Sync Dates)
 */
add_action( 'save_post_wedding_script', 'save_wedding_script_admin_fields', 10, 3 );

function save_wedding_script_admin_fields( $post_id, $post, $update ) {
    // 1. Checks
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! isset( $_POST['wedding_script_admin_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['wedding_script_admin_nonce'], 'save_wedding_script_admin' ) ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    // 2. Get Data
    $wedding_date = isset( $_POST['admin_wedding_date'] ) ? sanitize_text_field( $_POST['admin_wedding_date'] ) : '';
    $menu_test = isset( $_POST['admin_menu_test_date'] ) ? sanitize_text_field( $_POST['admin_menu_test_date'] ) : '';
    $final_conf = isset( $_POST['admin_final_conf_date'] ) ? sanitize_text_field( $_POST['admin_final_conf_date'] ) : '';

    // 3. Update Post Meta
    update_post_meta( $post_id, '_wedding_date', $wedding_date );
    update_post_meta( $post_id, '_menu_test_date', $menu_test );
    
    // Auto-calculate final confirmation date (15 days gap)
    if ( $wedding_date ) {
        $final_conf = wedding_calculate_confirmation_date( $wedding_date );
    }
    update_post_meta( $post_id, '_final_confirmation_date', $final_conf );
    
    // Save Pricing Overrides
    if(isset($_POST['wedding_menu_price_adult'])) update_post_meta($post_id, '_wedding_menu_price_adult', sanitize_text_field($_POST['wedding_menu_price_adult']));
    if(isset($_POST['wedding_menu_price_children'])) update_post_meta($post_id, '_wedding_menu_price_children', sanitize_text_field($_POST['wedding_menu_price_children']));
    if(isset($_POST['wedding_menu_price_staff'])) update_post_meta($post_id, '_wedding_menu_price_staff', sanitize_text_field($_POST['wedding_menu_price_staff']));
    if(isset($_POST['wedding_menu_min_persons'])) update_post_meta($post_id, '_wedding_menu_min_persons', sanitize_text_field($_POST['wedding_menu_min_persons']));
    if(isset($_POST['wedding_staff_recommended'])) update_post_meta($post_id, '_wedding_staff_recommended', sanitize_text_field($_POST['wedding_staff_recommended']));

    // 4. Update User Meta (Sync)
    $author_id = $post->post_author;
    if ( $author_id ) {
        update_user_meta( $author_id, 'wedding_date', $wedding_date );
        // update_user_meta( $author_id, 'wedding_menu_test_date', $menu_test ); // Optional if needed elsewhere
    }

    // 5. Update JSON Blob (Critical for Frontend)
    $json_data = get_post_meta( $post_id, '_wedding_script_data', true );
    $data = json_decode( $json_data, true );
    if ( ! is_array( $data ) ) $data = array();

    // Force Sync into JSON
    $data['weddingDate'] = array( 'value' => $wedding_date );
    $data['menuTestDate'] = array( 'value' => $menu_test );
    $data['finalConfirmationDate'] = array( 'value' => $final_conf );

    // Save back
    update_post_meta( $post_id, '_wedding_script_data', wp_slash( json_encode( $data ) ) );
}

function render_wedding_script_meta_box( $post ) {
    $data_json = get_post_meta( $post->ID, '_wedding_script_data', true );
    $data = json_decode( $data_json, true );
    if ( ! is_array($data) ) $data = array();

    // STATUS CHECK
    $status = get_post_meta( $post->ID, '_status', true );
    $last_updated = get_post_meta( $post->ID, '_last_updated', true );
    $is_submitted = ( $status === 'submitted' );
    $menu_locked = ( get_post_meta( $post->ID, '_menu_locked', true ) === '1' );
    
    // UPLOADED DOCS
    $uploaded_docs = array();
    $all_meta = get_post_meta($post->ID);
    foreach($all_meta as $key => $val) {
        if (strpos($key, '_doc_') === 0 && strpos($key, '_id') === false) {
            $clean_key = str_replace('_doc_', '', $key);
            $uploaded_docs[$clean_key] = $val[0];
        }
    }

    // --- DATES SECTION (Synced) ---
    $current_wedding_date = get_post_meta( $post->ID, '_wedding_date', true );
    $current_menu_test_date = get_post_meta( $post->ID, '_menu_test_date', true );
    $current_final_conf_date = get_post_meta( $post->ID, '_final_confirmation_date', true );
    
    // Fallback if empty
    if(!$current_wedding_date && isset($data['weddingDate']['value'])) {
        $current_wedding_date = $data['weddingDate']['value'];
    }
    if(!$current_menu_test_date && isset($data['menuTestDate']['value'])) {
        $current_menu_test_date = $data['menuTestDate']['value'];
    }

    // --- MENU PRICING (Overrides) ---
    // Default to Global Settings if not set in Post Meta
    $global_adult = get_option('wedding_menu_price_adult_2026', '180');
    $global_child = get_option('wedding_menu_price_children_2026', '50');
    $global_staff = get_option('wedding_menu_price_staff_2026', '60');
    $global_min = get_option('wedding_menu_min_persons', '100');

    $script_adult = get_post_meta( $post->ID, '_wedding_menu_price_adult', true );
    $script_child = get_post_meta( $post->ID, '_wedding_menu_price_children', true );
    $script_staff = get_post_meta( $post->ID, '_wedding_menu_price_staff', true );
    $script_min = get_post_meta( $post->ID, '_wedding_menu_min_persons', true );
    $script_staff_rec = get_post_meta( $post->ID, '_wedding_staff_recommended', true );
    
    // If empty in post meta, display empty (placeholder will show global) OR pre-fill?
    // User said "By default it will set from the setting... admin can update". 
    // Best practice: Show inputs empty with placeholder showing default, OR pre-fill.
    // However, for calculation we need a value. Let's use placeholders for display, and logic:
    // If input is empty -> Use Global.
    
    // Actually, user said "update these for individual Submitted". Implicitly means override.
    // So value="" means "Use Global".
    
    $val_adult = $script_adult;
    $val_child = $script_child;
    $val_staff = $script_staff;
    $val_min = $script_min;

    wp_nonce_field( 'save_wedding_script_admin', 'wedding_script_admin_nonce' );


    // --- STYLES ---
    ?>
    <style>
        .wedding-admin-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px; border-radius: 4px; margin-bottom: 20px;
            background: #fff; border: 1px solid #ccd0d4; border-left: 5px solid #ccc;
        }
        .wedding-admin-header.submitted { border-left-color: #46b450; background: #edfaef; }
        .wedding-admin-header.draft { border-left-color: #ffb900; background: #fff8e5; }
        
        .wedding-admin-section {
            background: #fff; border: 1px solid #ccd0d4; padding: 0; margin-bottom: 15px;
        }
        .wedding-admin-section-header {
            background: #f3f4f5; padding: 10px 15px; border-bottom: 1px solid #ccd0d4;
            font-weight: 600; font-size: 1.1em; cursor: pointer; display: flex; align-items: center; justify-content: space-between;
        }
        .wedding-admin-section-content { padding: 15px; }
        .wedding-data-row {
            display: flex; border-bottom: 1px solid #eee; padding: 8px 0;
        }
        .wedding-data-row:last-child { border-bottom: none; }
        .wedding-data-label { width: 40%; color: #555; font-weight: 500; padding-right: 15px; }
        .wedding-data-value { width: 60%; font-weight: 600; color: #2C3338; }
        
        /* ADMIN DOCS */
        .admin-docs-list { margin-top: 10px; }
        .doc-item { 
            display: flex; align-items: center; justify-content: space-between; 
            background: #fff; padding: 12px; border: 1px solid #eee; margin-bottom: 8px; 
            border-radius: 4px; transition: background 0.2s;
        }
        .doc-item:hover { background: #f9f9f9; }
        .doc-info { display: flex; flex-direction: column; gap: 4px; }
        .doc-info strong { color: #23282d; }
        .doc-actions { display: flex; gap: 8px; align-items: center; }
        
        .status-badge {
            display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 10px;
            font-weight: 600; text-transform: uppercase;
        }
        .status-badge.success { background: #edfaef; color: #46b450; border: 1px solid #46b450; }
        .status-badge.warning { background: #fff8e5; color: #ffb900; border: 1px solid #ffb900; }
        
        .button-link-delete { color: #a00 !important; }
        .button-link-delete:hover { color: #f00 !important; }
    </style>

    <!-- STATUS BANNER -->
    <div class="wedding-admin-header <?php echo $is_submitted ? 'submitted' : 'draft'; ?>">
        <div style="display:flex; align-items:center;">
            <span class="dashicons <?php echo $is_submitted ? 'dashicons-yes-alt' : 'dashicons-edit'; ?>" style="font-size: 30px; width: 30px; height: 30px; margin-right: 10px;"></span>
            <span style="font-size: 1.2em; font-weight: bold; vertical-align: super;">
                <?php echo $is_submitted ? 'SCRIPT SUBMITTED (LOCKED)' : 'DRAFT (OPEN)'; ?>
            </span>
            
            <?php if ($is_submitted): ?>
                <button type="button" class="button button-secondary" id="unlockScriptBtn" style="margin-left: 15px;">Unlock Script</button>
            <?php else: ?>
                <button type="button" class="button button-primary" id="lockScriptBtn" style="margin-left: 15px;">Lock Script</button>
            <?php endif; ?>

            <?php if ($menu_locked): ?>
                <button type="button" class="button button-secondary" id="unlockMenuBtn" style="margin-left: 15px;">Unlock Menu</button>
            <?php else: ?>
                <button type="button" class="button button-primary" id="lockMenuBtn" style="margin-left: 15px;">Lock Menu</button>
            <?php endif; ?>

            <button type="button" class="button button-secondary" id="downloadPdfBtn" style="margin-left: 15px;">
                <span class="dashicons dashicons-pdf" style="margin-top: 4px;"></span> Descarregar PDF
            </button>

            <button type="button" class="button button-secondary" id="downloadMenuPdfBtn" style="margin-left: 10px;">
                <span class="dashicons dashicons-food" style="margin-top: 4px;"></span> PDF Menú
            </button>
        </div>
        <div style="text-align: right;">
            <strong>Last Updated:</strong><br>
            <?php echo $last_updated ? esc_html($last_updated) : 'Never'; ?>
        </div>
    </div>
    
    <!-- DATES ADMIN SECTION -->
    <div class="wedding-admin-section">
        <div class="wedding-admin-section-header">
            <span>Admin Dates Control (Synced)</span>
        </div>
        <div class="wedding-admin-section-content">
            <div class="wedding-data-row">
                <div class="wedding-data-label">
                    <label for="admin_wedding_date">Wedding Date</label>
                </div>
                <div class="wedding-data-value">
                    <input type="date" name="admin_wedding_date" id="admin_wedding_date" value="<?php echo esc_attr($current_wedding_date); ?>" class="regular-text">
                    <p class="description">Updates User Meta + Script Data automatically.</p>
                </div>
            </div>
            <div class="wedding-data-row">
                <div class="wedding-data-label">
                    <label for="admin_menu_test_date">Menu Tasting Date</label>
                </div>
                <div class="wedding-data-value">
                    <input type="date" name="admin_menu_test_date" id="admin_menu_test_date" value="<?php echo esc_attr($current_menu_test_date); ?>" class="regular-text">
                </div>
            </div>
            <div class="wedding-data-row">
                <div class="wedding-data-label">
                    <label for="admin_final_conf_date">Final Confirmation Date</label>
                </div>
                <div class="wedding-data-value">
                    <input type="date" name="admin_final_conf_date" id="admin_final_conf_date" value="<?php echo esc_attr($current_final_conf_date); ?>" class="regular-text">
                    <p class="description">Deadline for client to confirm everything (triggers 5-day reminder).</p>
                </div>
            </div>
        </div>
        </div>
    </div>
    
    <!-- PRICING ADMIN SECTION -->
    <div class="wedding-admin-section">
        <div class="wedding-admin-section-header">
            <span>Menu Pricing Configuration (2026)</span>
        </div>
        <div class="wedding-admin-section-content">
            <div class="wedding-data-row">
                <div class="wedding-data-label">
                    <label for="wedding_menu_price_adult">Adult Price (&euro;)</label>
                </div>
                <div class="wedding-data-value">
                    <input type="number" step="0.01" name="wedding_menu_price_adult" id="wedding_menu_price_adult" value="<?php echo esc_attr($val_adult); ?>" placeholder="<?php echo esc_attr($global_adult); ?> (Global)" class="regular-text">
                    <p class="description">Leave empty to use Global Setting (<?php echo $global_adult; ?>€)</p>
                </div>
            </div>
            <div class="wedding-data-row">
                <div class="wedding-data-label">
                    <label for="wedding_menu_price_children">Children Price (&euro;)</label>
                </div>
                <div class="wedding-data-value">
                    <input type="number" step="0.01" name="wedding_menu_price_children" id="wedding_menu_price_children" value="<?php echo esc_attr($val_child); ?>" placeholder="<?php echo esc_attr($global_child); ?> (Global)" class="regular-text">
                    <p class="description">Leave empty to use Global Setting (<?php echo $global_child; ?>€)</p>
                </div>
            </div>
            <div class="wedding-data-row">
                <div class="wedding-data-label">
                    <label for="wedding_menu_price_staff">Staff Price (&euro;)</label>
                </div>
                <div class="wedding-data-value">
                    <input type="number" step="0.01" name="wedding_menu_price_staff" id="wedding_menu_price_staff" value="<?php echo esc_attr($val_staff); ?>" placeholder="<?php echo esc_attr($global_staff); ?> (Global)" class="regular-text">
                    <p class="description">Leave empty to use Global Setting (<?php echo $global_staff; ?>€)</p>
                </div>
            </div>
            <div class="wedding-data-row">
                <div class="wedding-data-label">
                    <label for="wedding_menu_min_persons">Minimum Persons</label>
                </div>
                <div class="wedding-data-value">
                    <input type="number" name="wedding_menu_min_persons" id="wedding_menu_min_persons" value="<?php echo esc_attr($val_min); ?>" placeholder="<?php echo esc_attr($global_min); ?> (Global)" class="regular-text">
                    <p class="description">Leave empty to use Global Setting (<?php echo $global_min; ?>)</p>
                </div>
            </div>
        </div>
    </div>
    <div class="wedding-admin-section">
        <div class="wedding-admin-section-header">
            <span class="dashicons dashicons-businessman"></span>
            <span>Staff Configuration</span>
        </div>
        <div class="wedding-admin-section-content">
            <div class="wedding-data-row">
                <div class="wedding-data-label">
                    <label for="wedding_staff_recommended">Recommended Staff Count</label>
                </div>
                <div class="wedding-data-value">
                    <input type="number" name="wedding_staff_recommended" id="wedding_staff_recommended" value="<?php echo esc_attr($script_staff_rec); ?>" placeholder="0" class="regular-text">
                    <p class="description">Number of staff recommended by Torre Sever. This will be shown as readonly in the frontend Management tab.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- LOCK/UNLOCK SCRIPT JS -->
    <script>
    jQuery(document).ready(function($) {
        <?php if ($is_submitted): ?>
        $('#unlockScriptBtn').click(function() {
            if(!confirm('Are you sure you want to UNLOCK this script? The user will be able to edit it again.')) return;
            
            var btn = $(this);
            btn.prop('disabled', true).text('Unlocking...');
            
            $.post(ajaxurl, {
                action: 'unlock_wedding_script',
                post_id: <?php echo $post->ID; ?>
            }, function(response) {
                if(response.success) {
                    location.reload();
                } else {
                    alert('Error: ' + response.data.message);
                    btn.prop('disabled', false).text('Unlock Script');
                }
            });
        });
        <?php else: ?>
        $('#lockScriptBtn').click(function() {
            if(!confirm('Are you sure you want to LOCK this script? The user will NO LONGER be able to edit it.')) return;
            
            var btn = $(this);
            btn.prop('disabled', true).text('Locking...');
            
            $.post(ajaxurl, {
                action: 'lock_wedding_script',
                post_id: <?php echo $post->ID; ?>
            }, function(response) {
                if(response.success) {
                    location.reload();
                } else {
                    alert('Error: ' + response.data.message);
                    btn.prop('disabled', false).text('Lock Script');
                }
            });
        });
        <?php endif; ?>

        <?php if ($menu_locked): ?>
        $('#unlockMenuBtn').click(function(e) {
            e.preventDefault();
            if(!confirm('Aixó desbloquejarà el menú d\'aquest esdeveniment per a canvis. N\'és segur?')) return;
            
            var btn = $(this);
            btn.prop('disabled', true).text('Desbloquejant...');
            
            $.post(ajaxurl, {
                action: 'unlock_menu',
                post_id: <?php echo $post->ID; ?>,
                nonce: $('#wedding_script_admin_nonce').val()
            }, function(response) {
                if(response.success) {
                    alert('Menú desbloquejat! La pàgina és recarregar.');
                    location.reload();
                } else {
                    alert('Error: ' + (response.data.message || 'Error desconegut'));
                    btn.prop('disabled', false).text('Unlock Menu');
                }
            }).fail(function() {
                alert('Connection error');
                btn.prop('disabled', false).text('Unlock Menu');
            });
        });
        <?php endif; ?>

        <?php if (!$menu_locked): ?>
        $('#lockMenuBtn').click(function(e) {
            e.preventDefault();
            if(!confirm('Aixó bloquejarà el menú d\'aquest esdeveniment manualment. N\'és segur?')) return;
            
            var btn = $(this);
            btn.prop('disabled', true).text('Bloquejant...');
            
            $.post(ajaxurl, {
                action: 'lock_menu',
                post_id: <?php echo $post->ID; ?>,
                nonce: $('#wedding_script_admin_nonce').val()
            }, function(response) {
                if(response.success) {
                    alert('Menú bloquejat! La pàgina es recarregarà.');
                    location.reload();
                } else {
                    alert('Error: ' + (response.data.message || 'Error desconegut'));
                    btn.prop('disabled', false).text('Lock Menu');
                }
            }).fail(function() {
                alert('Connection error');
                btn.prop('disabled', false).text('Lock Menu');
            });
        });
        <?php endif; ?>
        
        // Auto-calculate Confirmation Date (Wedding Date - 15 days)
        $('#admin_wedding_date').on('change input', function() {
            var wDateVal = $(this).val();
            if (!wDateVal) return;

            var wDate = new Date(wDateVal);
            if (isNaN(wDate.getTime())) return;

            // Subtract 15 days
            wDate.setDate(wDate.getDate() - 15);

            // Format back to YYYY-MM-DD
            var y = wDate.getFullYear();
            var m = ('0' + (wDate.getMonth() + 1)).slice(-2);
            var d = ('0' + wDate.getDate()).slice(-2);
            var finalDateStr = y + '-' + m + '-' + d;

            $('#admin_final_conf_date').val(finalDateStr);
        });
    });
    </script>


    <!-- DOCUMENTS SECTION -->
    <div class="wedding-admin-section">
        <div class="wedding-admin-section-header">
            <span> Uploaded Documents</span>
            <small><?php echo count($uploaded_docs); ?> Found</small>
        </div>
        <div class="wedding-admin-section-content">
            <?php 
            $doc_types = array(
                // Tab 3 (Documents)
                'image_rights'    => "2.1 Drets d'imatge",
                'data_protection' => "2.2 Protecció de dades",
                'dni'             => "2.3 DNI",
                'budget_signed'   => "2.4 Pressupost signat",
                // Tab 7 (Management)
                'excel_guests'    => "Llistat de convidats (Excel)",
                'table_plan'      => "Plànol de taules",
                'ilsotec_songs'   => "Formulari musical (Ilsotec)",
                'witness_dni'     => "DNI Testimonis",
                'photobooth_logo' => "Logo Fotomaton (JPG/PNG)",
                'other_info'      => "Altres informacions"
            );
            ?>
            
            <div class="admin-docs-list">
                <?php foreach($doc_types as $key => $label): ?>
                    <?php $url = isset($uploaded_docs[$key]) ? $uploaded_docs[$key] : ''; ?>
                    <div class="doc-item" data-key="<?php echo esc_attr($key); ?>">
                        <div class="doc-info">
                            <strong><?php echo esc_html($label); ?></strong>
                            <?php if($url): ?>
                                <span class="status-badge success">Uploaded</span>
                            <?php else: ?>
                                <span class="status-badge warning">Missing</span>
                            <?php endif; ?>
                        </div>
                        <div class="doc-actions">
                            <?php if($url): ?>
                                <a href="<?php echo esc_url($url); ?>" target="_blank" class="button button-small">Descarrega</a>
                                <button type="button" class="button button-small button-link-delete remove-admin-doc" data-key="<?php echo esc_attr($key); ?>">Eliminar</button>
                            <?php else: ?>
                                <input type="file" class="admin-doc-input" data-key="<?php echo esc_attr($key); ?>" accept="application/pdf,image/jpeg,image/png" style="display:none;">
                                <button type="button" class="button button-small admin-upload-trigger">Upload Now</button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
    jQuery(document).ready(function($) {
        // REMOVE DOC
        $('.remove-admin-doc').click(function() {
            if(!confirm('Segur que vols eliminar aquest document?')) return;
            
            var btn = $(this);
            var key = btn.data('key');
            
            btn.prop('disabled', true).text('Eliminant...');
            
            $.post(ajaxurl, {
                action: 'remove_wedding_doc',
                post_id: <?php echo $post->ID; ?>,
                doc_key: key,
                nonce: $('#wedding_script_admin_nonce').val()
            }, function(response) {
                if(response.success) {
                    location.reload();
                } else {
                    alert('Error: ' + response.data.message);
                    btn.prop('disabled', false).text('Eliminar');
                }
            });
        });

        // TRIGGER UPLOAD
        $('.admin-upload-trigger').click(function() {
            $(this).prev('.admin-doc-input').click();
        });

        // HANDLE MANUAL UPLOAD
        $('.admin-doc-input').on('change', function() {
            var input = $(this);
            var file = input[0].files[0];
            var key = input.data('key');
            
            if(!file) return;

            var formData = new FormData();
            formData.append('action', 'upload_wedding_doc');
            formData.append('file', file);
            formData.append('doc_key', key);
            formData.append('post_id', <?php echo $post->ID; ?>);
            formData.append('nonce', '<?php echo wp_create_nonce("wedding_script_nonce"); ?>');

            var btn = input.next('.admin-upload-trigger');
            btn.prop('disabled', true).text('Uploading...');

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if(response.success) {
                        location.reload();
                    } else {
                        alert('Upload failed: ' + response.data.message);
                        btn.prop('disabled', false).text('Upload Now');
                    }
                },
                error: function() {
                    alert('Connection error');
                    btn.prop('disabled', false).text('Upload Now');
                }
            });
        });
    });
    </script>

    <?php
    // ============================================================
    // STRUCTURED ADMIN DISPLAY — Mirrors Frontend Tab Structure
    // ============================================================

    // DEBUG: Temporary dump to diagnose missing menu data
    // echo '<details style="margin:10px 0;padding:10px;background:#fff3cd;border:1px solid #ffc107;"><summary><strong>🔍 DEBUG: Raw Data Keys (click to expand)</strong></summary>';
    // echo '<pre style="max-height:300px;overflow:auto;font-size:11px;">';
    // echo 'Total keys: ' . count($data) . "\n\n";
    // foreach (array_keys($data) as $k) {
    //     $v = $data[$k];
    //     $preview = is_array($v) ? json_encode($v) : (string)$v;
    //     if (strlen($preview) > 120) $preview = substr($preview, 0, 120) . '...';
    //     echo htmlspecialchars($k) . ' => ' . htmlspecialchars($preview) . "\n";
    // }
    // echo '</pre></details>';

    // Helper: get a value from $data by key, supporting both 'key' and 'key[]' formats
    function wedding_admin_get_val($data, $key) {
        // Try exact key first
        if (isset($data[$key])) return $data[$key];
        // Try with [] suffix
        if (isset($data[$key . '[]'])) return $data[$key . '[]'];
        return null;
    }

    function wedding_admin_get_values_array($data, $key) {
        $entry = wedding_admin_get_val($data, $key);
        if (!$entry) return array();
        $val = isset($entry['value']) ? $entry['value'] : $entry;
        if (!is_array($val)) $val = array($val);
        return array_values(array_unique(array_filter($val)));
    }

    // Build value label map from all configs
    $val_labels = array('yes' => 'Sí', 'no' => 'No');

    // Menu labels (from config)
    $dynamic_menus = wedding_get_dynamic_menu();
    $menu_labels = array('gourmet' => 'Menú Gourmet', 'essencia' => 'Menú Essència', 'showcooking' => 'Menú Showcooking');

    // Extras labels
    $extras_config = wedding_get_extra_structure();
    foreach ($extras_config as $sec) {
        if (!empty($sec['items'])) {
            foreach ($sec['items'] as $ikey => $item) {
                if (!empty($item['input_value'])) $val_labels[$item['input_value']] = $item['label'];
                $val_labels[$ikey] = $item['label'];
            }
        }
    }

    // Decoration labels
    $deco_config = wedding_get_dynamic_decoration();
    foreach ($deco_config['sections'] as $sec) {
        if (isset($sec['type']) && $sec['type'] === 'banquet_complex' && !empty($sec['options'])) {
            foreach ($sec['options'] as $okey => $opt) {
                $val_labels[$okey] = $opt['label'];
                if (!empty($opt['sub_options'])) {
                    foreach ($opt['sub_options'] as $skey => $sopt) {
                        $val_labels[$skey] = $sopt['label'];
                    }
                }
            }
        }
    }

    // Providers labels
    $providers_config = wedding_get_providers_structure();
    foreach ($providers_config as $pcat) {
        if (!empty($pcat['items'])) {
            foreach ($pcat['items'] as $pitem) {
                if (!empty($pitem['id'])) $val_labels[$pitem['id']] = $pitem['title'];
            }
        }
    }

    // Tab 7 key labels (human-readable names for management fields)
    $tab7_labels = array(
        'brideName' => 'Nom núvia', 'groomName' => 'Nom nuvi',
        'brideParents' => 'Noms pares núvia', 'groomParents' => 'Noms pares nuvi',
        'guests_adults' => 'Adults', 'guests_children' => 'Nens',
        'guests_staff_recommended' => 'Personal recomanat', 'guests_staff_external' => 'Personal extern',
        'guests_staff' => 'Personal total', 'roomsRented' => 'Habitacions llogades',
        'welcomeTime' => 'Hora copa benvinguda', 'welcomeTimeNotes' => 'Notes hora',
        'groomReceivingGuests' => 'Nuvi rep convidats', 'busService' => 'Servei de bus',
        'busCompanyInfo' => 'Empresa bus', 'busPassengerCount' => 'Passatgers bus',
        'welcomeSign' => 'Cartell benvinguda', 'welcomeSignNotes' => 'Notes cartell',
        'welcomeSignLang' => 'Idioma cartell', 'welcomeSignExternalNotes' => 'Cartell extern',
        'welcomeItems' => 'Objectes benvinguda', 'welcomeItemsNotes' => 'Notes objectes',
        'ceremonyAtVenue' => 'Cerimònia a Torre Sever', 'ceremonyTime' => 'Hora cerimònia',
        'ceremonyLanguage' => 'Idioma cerimònia', 'celebrantName' => 'Cerimoniant',
        'ceremonyType' => 'Tipus cerimònia', 'matrimonialFileStatus' => 'Expedient matrimonial',
        'ceremonyDecorIncluded' => 'Decoració cerimònia', 'ceremonyExternalDecorProvider' => 'Proveïdor decoració extern',
        'ceremonyOtherProvider' => 'Altre proveïdor cerimònia',
        'groomEntranceWith' => 'Entrada nuvi amb', 'groomEntranceNotes' => 'Notes entrada nuvi',
        'brideEntranceWith' => 'Entrada núvia amb', 'brideEntranceNotes' => 'Notes entrada núvia',
        'otherEntrances' => 'Altres entrades',
        'speech1' => 'Parlament 1', 'speech2' => 'Parlament 2', 'speech3' => 'Parlament 3', 'speechNotes' => 'Notes parlaments',
        'witness1' => 'Testimoni 1', 'witness2' => 'Testimoni 2', 'witnessNotes' => 'Notes testimonis',
        'readVows' => 'Llegir vots', 'ringsBearer' => 'Qui porta anells', 'ringsDelivery' => 'Entrega anells',
        'exitThrowItem' => 'Llançament sortida', 'exitBaskets' => 'Cistells sortida',
        'aperitifEntrance' => 'Entrada aperitiu', 'aperitifGifts' => 'Regals aperitiu',
        'aperitifProviders' => 'Proveïdors aperitiu', 'musiciansTiming' => 'Músics timing',
        'banquetLocation' => 'Ubicació banquet', 'banquetParament' => 'Parament banquet',
        'minutesChoice' => 'Minutera', 'minutesLanguage' => 'Idioma minutera',
        'minutesNamesFormat' => 'Format noms minutera', 'minutesDateFormat' => 'Format data minutera',
        'minutesPersonalized' => 'Minutera personalitzada',
        'tableCenters' => 'Centres de taula', 'floristWork' => 'Treball florista',
        'tableIndicators' => 'Indicadors taula', 'ownIndicatorsDescription' => 'Descripció indicadors propis',
        'guestDetailsToggle' => 'Detalls convidats', 'guestDetails' => 'Detalls convidats text',
        'giftMomentsCount' => 'Moments regal (quantitat)',
        'gift1' => 'Regal 1', 'gift2' => 'Regal 2', 'gift3' => 'Regal 3', 'gift4' => 'Regal 4', 'gift5' => 'Regal 5',
        'cakeTasting' => 'Tast pastís', 'cakeCutting' => 'Tall pastís', 'cakeToast' => 'Brindis pastís', 'cakeToppers' => 'Toppers pastís',
        'guestSurprises' => 'Sorpreses convidats', 'projectionsPermission' => 'Permís projeccions',
        'partyDiscoTime' => 'Hora inici discoteca', 'partyFirstDance' => 'Ball nupcial',
        'partyFirstDanceMusic' => 'Música ball nupcial',
        'partyGarter' => 'Lligacama', 'partyGarterDetails' => 'Detalls lligacama',
        'partyExtraHours' => 'Hores extres', 'partyExtraHoursQty' => 'Hores extres (quantitat)',
        'bride_hairdressing' => 'Perruqueria núvia',
        'bride_makeup' => 'Maquillatge núvia',
        'bride_dress' => 'Vestit núvia',
        'bride_shoes' => 'Sabatilles núvia',
        'bride_instagram_handle' => 'Instagram núvia (@)',
        'groom_hairdressing' => 'Perruqueria nuvi',
        'groom_makeup' => 'Maquillatge nuvi',
        'groom_suit' => 'Traje nuvi',
        'groom_shoes' => 'Sabates nuvi',
        'groom_instagram_handle' => 'Instagram nuvi (@)',
        'seatingStructure' => 'Estructura seients', 'seatingPapers' => 'Papers seients',
    );
    ?>

    <!-- ===================== -->
    <!-- SECTION 1: MENÚ (Tab 2) -->
    <!-- ===================== -->
    <?php
    $selected_menus = wedding_admin_get_values_array($data, 'menuTypeRadio');
    if (!empty($selected_menus)):
    ?>
    <?php foreach ($selected_menus as $menu_slug):
        if (is_array($menu_slug)) continue; // Skip nested arrays from old data
        $menu_slug = (string) $menu_slug;
        $menu_display_name = isset($menu_labels[$menu_slug]) ? $menu_labels[$menu_slug] : ucfirst($menu_slug);
        $menu_config = isset($dynamic_menus[$menu_slug]) ? $dynamic_menus[$menu_slug] : null;
    ?>
    <details class="wedding-admin-section" open>
        <summary class="wedding-admin-section-header">
            <strong><?php echo esc_html($menu_display_name); ?></strong>
            <span style="color:green; margin-left:10px;">&#x2714; Seleccionat</span>
        </summary>
        <div class="wedding-admin-section-content">
            <?php if ($menu_config && !empty($menu_config['sections'])): ?>
                <table class="widefat striped" style="margin-top:8px;">
                    <thead><tr><th>Secció</th><th>Opcions seleccionades</th></tr></thead>
                    <tbody>
                    <?php foreach ($menu_config['sections'] as $sec_slug => $section):
                        // The menu save JS uses input.id as the key (e.g. showcooking-copa-cava)
                        // So we iterate config items and check each ID in $data
                        $selected_labels = array();
                        if (!empty($section['items'])) {
                            foreach ($section['items'] as $item_id => $item) {
                                $entry = wedding_admin_get_val($data, $item_id);
                                if ($entry && !empty($entry['checked'])) {
                                    $selected_labels[] = isset($entry['value']) ? $entry['value'] : $item['label'];
                                }
                            }
                        }

                        // Also try the grouped array key format (from final submit via wedding-backend.js)
                        if (empty($selected_labels)) {
                            $selected_labels = wedding_admin_get_values_array($data, $menu_slug . '[' . $sec_slug . ']');
                        }

                        if (empty($selected_labels)) continue;
                    ?>
                        <tr>
                            <td><strong><?php echo esc_html($section['label']); ?></strong></td>
                            <td><?php echo esc_html(implode(', ', $selected_labels)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <?php
            // Show menu test info
            $test_date = isset($data['menuTestDate']['value']) ? $data['menuTestDate']['value'] : '';
            $test_guests = isset($data['menuTestGuests']['value']) ? $data['menuTestGuests']['value'] : '';
            $menu_notes = isset($data['menuNotes']['value']) ? $data['menuNotes']['value'] : '';
            $wedding_adults = isset($data['weddingAdults']['value']) ? $data['weddingAdults']['value'] : '';
            $wedding_children = isset($data['weddingChildren']['value']) ? $data['weddingChildren']['value'] : '';
            ?>
            <?php if ($test_date || $test_guests || $wedding_adults || $wedding_children || $menu_notes): ?>
            <table class="widefat striped" style="margin-top:12px;">
                <thead><tr><th colspan="2">Dades del Menú</th></tr></thead>
                <tbody>
                    <?php if ($test_date): ?><tr><td>Data prova</td><td><?php echo esc_html($test_date); ?></td></tr><?php endif; ?>
                    <?php if ($test_guests): ?><tr><td>Persones prova</td><td><?php echo esc_html($test_guests); ?></td></tr><?php endif; ?>
                    <?php if ($wedding_adults): ?><tr><td>Adults casament</td><td><?php echo esc_html($wedding_adults); ?></td></tr><?php endif; ?>
                    <?php if ($wedding_children): ?><tr><td>Nens casament</td><td><?php echo esc_html($wedding_children); ?></td></tr><?php endif; ?>
                    <?php if ($menu_notes): ?><tr><td>Notes</td><td><?php echo esc_html($menu_notes); ?></td></tr><?php endif; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </details>
    <?php endforeach; ?>
    <?php else: ?>
        <details class="wedding-admin-section">
            <summary class="wedding-admin-section-header"><strong>Menú</strong> <span style="color:#999; margin-left:10px;">Cap menú seleccionat</span></summary>
            <div class="wedding-admin-section-content"><p style="color:#999;">L'usuari encara no ha seleccionat cap menú.</p></div>
        </details>
    <?php endif; ?>


    <!-- ========================= -->
    <!-- SECTION 2: DECORACIÓ (Tab 4) -->
    <!-- ========================= -->
    <?php
    $banquet_selected = wedding_admin_get_values_array($data, 'banquetTable');
    $has_deco_data = !empty($banquet_selected);
    // Check sub-options too
    $indoor_selected = wedding_admin_get_values_array($data, 'indoorBanquet');
    $outdoor_selected = wedding_admin_get_values_array($data, 'outdoorBanquet');
    $has_deco_data = $has_deco_data || !empty($indoor_selected) || !empty($outdoor_selected);
    ?>
    <details class="wedding-admin-section" <?php echo $has_deco_data ? 'open' : ''; ?>>
        <summary class="wedding-admin-section-header">
            <strong>Decoració</strong>
            <?php if (!$has_deco_data): ?><span style="color:#999; margin-left:10px;">Sense seleccions</span><?php endif; ?>
        </summary>
        <div class="wedding-admin-section-content">
            <?php if ($has_deco_data): ?>
                <table class="widefat striped" style="margin-top:8px;">
                    <thead><tr><th>Opció</th><th>Selecció</th></tr></thead>
                    <tbody>
                    <?php if (!empty($banquet_selected)):
                        $banquet_labels = array();
                        foreach ($banquet_selected as $bval) {
                            $banquet_labels[] = isset($val_labels[$bval]) ? $val_labels[$bval] : $bval;
                        }
                    ?>
                        <tr>
                            <td><strong>Banquet seleccionat</strong></td>
                            <td><span style="color:green">&#x2714;</span> <?php echo esc_html(implode(', ', $banquet_labels)); ?></td>
                        </tr>
                    <?php endif; ?>

                    <?php if (!empty($indoor_selected)):
                        // Values are labels already in this case
                    ?>
                        <tr>
                            <td><strong>Banquet Interior — Opcions</strong></td>
                            <td><span style="color:green">&#x2714;</span> <?php echo esc_html(implode(', ', $indoor_selected)); ?></td>
                        </tr>
                    <?php endif; ?>

                    <?php if (!empty($outdoor_selected)): ?>
                        <tr>
                            <td><strong>Banquet Exterior — Opcions</strong></td>
                            <td><span style="color:green">&#x2714;</span> <?php echo esc_html(implode(', ', $outdoor_selected)); ?></td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color:#999;">Cap selecció de decoració.</p>
            <?php endif; ?>
        </div>
    </details>


    <!-- ======================== -->
    <!-- SECTION 3: EXTRES (Tab 5) -->
    <!-- ======================== -->
    <?php
    $has_extras = false;
    $extras_rows = array();

    foreach ($extras_config as $sec_key => $sec) {
        $sec_id = $sec['id'];
        $sec_label = isset($sec['label']) ? $sec['label'] : $sec_id;
        $selected_vals = wedding_admin_get_values_array($data, $sec_id);

        if (empty($selected_vals)) continue;
        $has_extras = true;

        // Map input_value → label
        $item_label_map = array();
        if (!empty($sec['items'])) {
            foreach ($sec['items'] as $ikey => $item) {
                $iv = isset($item['input_value']) ? $item['input_value'] : '';
                if ($iv) $item_label_map[$iv] = $item['label'];
            }
        }

        $display_vals = array();
        foreach ($selected_vals as $sv) {
            $label = isset($item_label_map[$sv]) ? $item_label_map[$sv] : (isset($val_labels[$sv]) ? $val_labels[$sv] : $sv);
            
            // Special detailed labels for admin summary
            if ($sv === 'burgerMain') {
                $beef = wedding_admin_get_val($data, 'beef_burger_qty');
                $chicken = wedding_admin_get_val($data, 'chicken_burger_qty');
                $beef_val = isset($beef['value']) ? $beef['value'] : (isset($beef) && !is_array($beef) ? $beef : 0);
                $chic_val = isset($chicken['value']) ? $chicken['value'] : (isset($chicken) && !is_array($chicken) ? $chicken : 0);
                $label .= " ($beef_val Beef / $chic_val Chicken)";
            }
            if ($sv === 'donutsMain') {
                $extra = wedding_admin_get_val($data, 'donut_extras_qty');
                $extra_val = isset($extra['value']) ? $extra['value'] : (isset($extra) && !is_array($extra) ? $extra : 0);
                if ($extra_val > 0) {
                    $label .= " (+$extra_val unitats extra)";
                }
            }

            $display_vals[] = $label;
        }
        $extras_rows[] = array('label' => $sec_label, 'values' => $display_vals);
    }

    // Also check wantRoom radio
    $want_room_val = isset($data['wantRoom']['value']) ? $data['wantRoom']['value'] : '';
    ?>
    <details class="wedding-admin-section" <?php echo $has_extras ? 'open' : ''; ?>>
        <summary class="wedding-admin-section-header">
            <strong>Extres</strong>
            <?php if (!$has_extras && !$want_room_val): ?><span style="color:#999; margin-left:10px;">Sense seleccions</span><?php endif; ?>
        </summary>
        <div class="wedding-admin-section-content">
            <table class="widefat striped" style="margin-top:8px;">
                <thead><tr><th>Secció</th><th>Opcions seleccionades</th></tr></thead>
                <tbody>
                <?php if ($want_room_val): ?>
                    <tr>
                        <td><strong>Habitacions</strong></td>
                        <td><?php echo ($want_room_val === 'yes') ? '<span style="color:green">&#x2714;</span> Sí, vull habitacions' : 'No'; ?></td>
                    </tr>
                    <?php
                    // Show selected rooms
                    $room_selected = wedding_admin_get_values_array($data, 'rooms');
                    if (!empty($room_selected)):
                        // Map room input_values to labels from config
                        $room_label_map = array();
                        foreach ($extras_config as $es) {
                            if ($es['id'] === 'rooms' && !empty($es['items'])) {
                                foreach ($es['items'] as $ri => $ritem) {
                                    $iv = isset($ritem['input_value']) ? $ritem['input_value'] : '';
                                    if ($iv) $room_label_map[$iv] = $ritem['label'];
                                }
                            }
                        }
                        $room_labels = array();
                        foreach ($room_selected as $rv) {
                            $room_labels[] = isset($room_label_map[$rv]) ? $room_label_map[$rv] : (isset($val_labels[$rv]) ? $val_labels[$rv] : $rv);
                        }
                    ?>
                        <tr>
                            <td><strong>Habitacions seleccionades</strong></td>
                            <td><span style="color:green">&#x2714;</span> <?php echo esc_html(implode(', ', $room_labels)); ?></td>
                        </tr>
                    <?php endif; ?>
                    <?php
                    // Show aperitif for rooms (snack checkboxes use name="snack[]" with value like snack_extra-room-bride)
                    $snack_selected = wedding_admin_get_values_array($data, 'snack');
                    if (!empty($snack_selected)):
                        $snack_labels = array();
                        foreach ($snack_selected as $sv) {
                            // snack_extra-room-bride → Aperitiu Habitació Nuvia
                            $snack_clean = str_replace(array('snack_extra-', 'snack_'), '', $sv);
                            if ($snack_clean === 'room-bride') {
                                $snack_labels[] = "Habitació Núvia";
                            } elseif ($snack_clean === 'room-groom') {
                                $snack_labels[] = "Habitació Nuvi";
                            } else {
                                $snack_labels[] = ucwords(str_replace('-', ' ', $snack_clean));
                            }
                        }
                    ?>
                        <tr>
                            <td><strong>Aperitiu habitacions</strong></td>
                            <td><span style="color:green">&#x2714;</span> <?php echo esc_html(implode(', ', $snack_labels)); ?></td>
                        </tr>
                    <?php endif; ?>
                <?php endif; ?>
                <?php foreach ($extras_rows as $row): ?>
                    <tr>
                        <td><strong><?php echo esc_html($row['label']); ?></strong></td>
                        <td><span style="color:green">&#x2714;</span> <?php echo esc_html(implode(', ', $row['values'])); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$has_extras && !$want_room_val): ?>
                    <tr><td colspan="2" style="color:#999;">Cap extra seleccionat.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </details>


    <!-- ============================== -->
    <!-- SECTION 4: PROVEÏDORS (Tab 6) -->
    <!-- ============================== -->
    <?php
    $has_providers = false;
    $prov_rows = array();

    foreach ($providers_config as $cat_key => $cat) {
        $selected_ids = wedding_admin_get_values_array($data, $cat_key);
        if (empty($selected_ids)) continue;
        $has_providers = true;

        // Map id → title
        $id_map = array();
        if (!empty($cat['items'])) {
            foreach ($cat['items'] as $pitem) {
                if (!empty($pitem['id'])) $id_map[$pitem['id']] = $pitem['title'];
            }
        }

        $display_names = array();
        foreach ($selected_ids as $sid) {
            $display_names[] = isset($id_map[$sid]) ? $id_map[$sid] : (isset($val_labels[$sid]) ? $val_labels[$sid] : $sid);
        }
        $prov_rows[] = array('label' => $cat['label'], 'values' => $display_names);
    }
    ?>
    <details class="wedding-admin-section" <?php echo $has_providers ? 'open' : ''; ?>>
        <summary class="wedding-admin-section-header">
            <strong>Proveïdors</strong>
            <?php if (!$has_providers): ?><span style="color:#999; margin-left:10px;">Sense seleccions</span><?php endif; ?>
        </summary>
        <div class="wedding-admin-section-content">
            <table class="widefat striped" style="margin-top:8px;">
                <thead><tr><th>Categoria</th><th>Seleccionats</th></tr></thead>
                <tbody>
                <?php foreach ($prov_rows as $row): ?>
                    <tr>
                        <td><strong><?php echo esc_html($row['label']); ?></strong></td>
                        <td><span style="color:green">&#x2714;</span> <?php echo esc_html(implode(', ', $row['values'])); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$has_providers): ?>
                    <tr><td colspan="2" style="color:#999;">Cap proveïdor seleccionat.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </details>


    <!-- ======================================= -->
    <!-- SECTION 5: GESTIÓ DEL CASAMENT (Tab 7) -->
    <!-- ======================================= -->
    <?php
    // Define Tab 7 sections to match frontend structure
    $tab7_sections = array(
        'Informació General' => array(
            'brideName', 'groomName', 'brideParents', 'groomParents',
            'guests_adults', 'guests_children', 'guests_staff_recommended', 'guests_staff_external', 'guests_staff'
        ),
        'Habitacions' => array('roomsRented'),
        'Copa de Benvinguda' => array(
            'welcomeTime', 'welcomeTimeNotes', 'groomReceivingGuests',
            'busService', 'busCompanyInfo', 'busPassengerCount',
            'welcomeSign', 'welcomeSignNotes', 'welcomeSignLang', 'welcomeSignExternalNotes',
            'welcomeItems', 'welcomeItemsNotes'
        ),
        'Cerimònia' => array(
            'ceremonyAtVenue', 'ceremonyTime', 'ceremonyLanguage', 'celebrantName',
            'ceremonyType', 'matrimonialFileStatus',
            'ceremonyDecorIncluded', 'ceremonyExternalDecorProvider', 'ceremonyOtherProvider',
            'groomEntranceWith', 'groomEntranceNotes',
            'brideEntranceWith', 'brideEntranceNotes',
            'otherEntrances',
            'speech1', 'speech2', 'speech3', 'speechNotes',
            'witness1', 'witness2', 'witnessNotes',
            'readVows', 'ringsBearer', 'ringsDelivery',
            'exitThrowItem', 'exitBaskets'
        ),
        'Aperitiu' => array(
            'aperitifEntrance', 'aperitifGifts', 'aperitifProviders', 'musiciansTiming'
        ),
        'Banquet' => array(
            'banquetLocation', 'banquetParament',
            'minutesChoice', 'minutesLanguage', 'minutesNamesFormat', 'minutesDateFormat', 'minutesPersonalized',
            'tableCenters', 'floristWork',
            'tableIndicators', 'ownIndicatorsDescription',
            'seatingStructure', 'seatingPapers',
            'guestDetailsToggle', 'guestDetails'
        ),
        'Entregues de Regals' => array(
            'giftMomentsCount'
        ),
        'Pastís' => array(
            'cakeTasting', 'cakeCutting', 'cakeToast', 'cakeToppers'
        ),
        'Festa i Discoteca' => array(
            'partyDiscoTime', 'partyFirstDance', 'partyFirstDanceMusic',
            'partyGarter', 'partyGarterDetails',
            'partyExtraHours', 'partyExtraHoursQty'
        ),
        'Detalls Personals' => array(
            'bride_hairdressing', 'bride_makeup', 'bride_dress', 'bride_shoes', 'bride_instagram_handle',
            'groom_hairdressing', 'groom_makeup', 'groom_suit', 'groom_shoes', 'groom_instagram_handle'
        ),
        'Proveïdors Externs' => array(
            'external_suppliers_list'
        ),
        'Sortida de Torre Sever' => array(
            'guestSurprises', 'projectionsPermission'
        ),
    );

    // Check if any Tab 7 data exists at all
    $has_tab7 = false;
    foreach ($tab7_sections as $sec_fields) {
        foreach ($sec_fields as $fkey) {
            $entry = wedding_admin_get_val($data, $fkey);
            if ($entry) { $has_tab7 = true; break 2; }
            // Check for extProv data if we hit the sentinel
            if ($fkey === 'external_suppliers_list') {
                $ext_types = ['transport','pets','music_ceremony','music_aperitif','music_disco','photography','video','flowers','decorators','material_banquet','other_material_banquet','illustrations','photobooth','animation','tatto'];
                foreach ($ext_types as $et) {
                    $etype = wedding_admin_get_val($data, "extProv_{$et}_type");
                    if ($etype && isset($etype['value']) && $etype['value'] !== 'none') {
                        $has_tab7 = true; break 3;
                    }
                }
            }
        }
    }
    ?>
    <details class="wedding-admin-section" <?php echo $has_tab7 ? 'open' : ''; ?>>
        <summary class="wedding-admin-section-header">
            <strong>Gestió del Casament</strong>
            <?php if (!$has_tab7): ?><span style="color:#999; margin-left:10px;">Sense dades</span><?php endif; ?>
        </summary>
        <div class="wedding-admin-section-content">
            <?php if ($has_tab7): ?>
                <?php foreach ($tab7_sections as $section_name => $section_keys): ?>
                    <?php
                    // Collect rows for this section
                    $section_rows = array();
                    foreach ($section_keys as $fkey) {
                        // Special handling for external suppliers list
                        if ($fkey === 'external_suppliers_list') {
                            $external_services = [
                                'transport' => ['label' => 'Transport', 'cat' => 'prov_transport'],
                                'pets' => ['label' => 'Admet Mascotes', 'cat' => 'prov_others'],
                                'music_ceremony' => ['label' => 'Música Cerimònia', 'cat' => 'prov_music'],
                                'music_aperitif' => ['label' => 'Música Aperitiu', 'cat' => 'prov_music'],
                                'music_disco' => ['label' => 'Música Discoteca', 'cat' => 'prov_music'],
                                'photography' => ['label' => 'Fotografia', 'cat' => 'prov_photographers'],
                                'video' => ['label' => 'Vídeo', 'cat' => 'prov_photographers'],
                                'flowers' => ['label' => 'Floristeria', 'cat' => 'prov_florists'],
                                'decorators' => ['label' => 'Decoradors', 'cat' => 'prov_decoration'],
                                'material_banquet' => ['label' => 'Lloguer material Banquet', 'cat' => 'prov_others'],
                                'other_material_banquet' => ['label' => 'Altre material Banquet', 'cat' => 'prov_decoration'],
                                'illustrations' => ['label' => 'Il·lustracions en directe', 'cat' => 'prov_others'],
                                'photobooth' => ['label' => 'Fotomatón', 'cat' => 'prov_photobooth'],
                                'animation' => ['label' => 'Animació discoteca', 'cat' => 'prov_music'],
                                'tatto' => ['label' => 'Tatuador', 'cat' => 'prov_others'],
                            ];

                            // DEBUG: log raw extProv data for this post
                            error_log('DEBUG extProv data for post ' . $post->ID . ': ' . print_r(
                                array_filter($data, function($k) { return strpos($k, 'extProv_') === 0; }, ARRAY_FILTER_USE_KEY),
                                true
                            ));

                            foreach ($external_services as $es_key => $es_config) {
                                $es_label = $es_config['label'];
                                $type_entry = wedding_admin_get_val($data, "extProv_{$es_key}_type");
                                $type = isset($type_entry['value']) ? $type_entry['value'] : 'none';

                                $type_labels = array('our' => 'Nostre Proveïdor', 'external' => 'Proveïdor Extern', 'none' => 'No és necessari');
                                $type_display = isset($type_labels[$type]) ? $type_labels[$type] : $type;

                                $details = array();
                                if ($type === 'external') {
                                    $name_entry  = wedding_admin_get_val($data, "extProv_{$es_key}_name[]");
                                    $phone_entry = wedding_admin_get_val($data, "extProv_{$es_key}_phone[]");
                                    $ig_entry    = wedding_admin_get_val($data, "extProv_{$es_key}_ig[]");

                                    $names  = (array)(isset($name_entry['value'])  ? $name_entry['value']  : []);
                                    $phones = (array)(isset($phone_entry['value']) ? $phone_entry['value'] : []);
                                    $igs    = (array)(isset($ig_entry['value'])    ? $ig_entry['value']    : []);

                                    $count = max(count($names), count($phones), count($igs));
                                    for ($i = 0; $i < $count; $i++) {
                                        $row = array();
                                        if (!empty($names[$i]))  $row[] = "Nom: " . esc_html($names[$i]);
                                        if (!empty($phones[$i])) $row[] = "Tel: " . esc_html($phones[$i]);
                                        if (!empty($igs[$i]))    $row[] = "IG: @" . esc_html($igs[$i]);
                                        if (!empty($row)) $details[] = implode(', ', $row);
                                    }
                                } elseif ($type === 'our') {
                                    $cat_key = $es_config['cat'];
                                    $selected_ids = wedding_admin_get_values_array($data, $cat_key);
                                    if (!empty($selected_ids)) {
                                        $names = array();
                                        foreach ($selected_ids as $sid) {
                                            $names[] = isset($val_labels[$sid]) ? $val_labels[$sid] : $sid;
                                        }
                                        $details[] = implode(', ', $names);
                                    }
                                }
                                
                                $val_str = $type_display;
                                if (!empty($details)) {
                                    $val_str .= '<br>' . implode('<br>', $details);
                                }

                                $section_rows[] = array(
                                    'label' => $es_label,
                                    'value' => $val_str,
                                    'checked' => true
                                );
                            }
                            continue;
                        }

                        $entry = wedding_admin_get_val($data, $fkey);
                        if (!$entry) continue;

                        $raw_val = isset($entry['value']) ? $entry['value'] : '';
                        $is_checked = !empty($entry['checked']);

                        if ($raw_val === '' && !$is_checked) continue;

                        $label = isset($tab7_labels[$fkey]) ? $tab7_labels[$fkey] : ucwords(str_replace(['-', '_'], ' ', $fkey));

                        // Special handling for gift moments repeater
                        if ($fkey === 'giftMomentsCount') {
                            $count = intval($raw_val);
                            $section_rows[] = array('label' => $label, 'value' => $count, 'checked' => false);
                            
                            for ($i = 1; $i <= $count; $i++) {
                                $who = wedding_admin_get_val($data, "giftMoment_{$i}_who");
                                $to = wedding_admin_get_val($data, "giftMoment_{$i}_to");
                                $song = wedding_admin_get_val($data, "giftMoment_{$i}_song");
                                
                                $details = array();
                                if (!empty($who['value']))  $details[] = "Qui: " . $who['value'];
                                if (!empty($to['value']))   $details[] = "A qui: " . $to['value'];
                                if (!empty($song['value'])) $details[] = "Cançó: " . $song['value'];
                                
                                if (!empty($details)) {
                                    $section_rows[] = array(
                                        'label' => "Moment Regal $i",
                                        'value' => implode(' | ', $details),
                                        'checked' => true
                                    );
                                }
                            }
                            continue;
                        }

                        if (is_array($raw_val)) {
                            $mapped = array();
                            foreach ($raw_val as $rv) {
                                $mapped[] = isset($val_labels[$rv]) ? $val_labels[$rv] : $rv;
                            }
                            $display = implode(', ', $mapped);
                        } elseif ($is_checked) {
                            $display = isset($val_labels[$raw_val]) ? $val_labels[$raw_val] : $raw_val;
                        } else {
                            $display = $raw_val;
                        }

                        $section_rows[] = array('label' => $label, 'value' => $display, 'checked' => $is_checked);
                    }
                    // Check if this section should show based on native Tab 7 fields OR synced extras
                    $sync_extra_mapping = array(
                        'Habitacions'        => array('rooms', 'snack'),
                        'Copa de Benvinguda' => array('welcome_drinks'),
                        'Cerimònia'          => array('ceremony'),
                        'Aperitiu'           => array('aperitif_decoration', 'aperitif_food'),
                        'Banquet'            => array('banquet_extras'),
                        'Festa i Discoteca'  => array('party_extras'),
                    );

                    if (empty($section_rows)) {
                        $has_synced_data = false;
                        if (isset($sync_extra_mapping[$section_name])) {
                            foreach ($sync_extra_mapping[$section_name] as $ext_sec_id) {
                                if (!empty(wedding_admin_get_values_array($data, $ext_sec_id))) {
                                    $has_synced_data = true;
                                    break;
                                }
                            }
                            // Special check for Habitacions wantRoom radio
                            if (!$has_synced_data && $section_name === 'Habitacions' && !empty($data['wantRoom']['value'])) {
                                $has_synced_data = true;
                            }
                        }
                        
                        if (!$has_synced_data) continue;
                    }
                    ?>
                    <h4 style="margin:16px 0 6px; padding:6px 0; border-bottom:2px solid #8d4d2d; color:#8d4d2d; font-size:14px;">
                        <?php echo esc_html($section_name); ?>
                    </h4>
                    <table class="widefat striped" style="margin-bottom:10px;">
                        <thead><tr><th style="width:40%;">Camp</th><th>Valor</th></tr></thead>
                        <tbody>
                        <?php foreach ($section_rows as $row): ?>
                            <tr>
                                <td><strong><?php echo esc_html($row['label']); ?></strong></td>
                                <td>
                                    <?php if ($row['checked']): ?>
                                        <span style="color:green">&#x2714;</span>
                                    <?php endif; ?>
                                    <?php echo wp_kses($row['value'], array('br' => array())); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php
                        // Inject synced Tab-5 data into corresponding Tab-7 sections
                        if (isset($sync_extra_mapping[$section_name])):
                            foreach ($sync_extra_mapping[$section_name] as $ext_sec_id):
                                // Special handling for Habitacions wantRoom radio
                                if ($section_name === 'Habitacions' && $ext_sec_id === 'rooms'):
                                    $t7_want_room = isset($data['wantRoom']['value']) ? $data['wantRoom']['value'] : '';
                                    if ($t7_want_room): ?>
                                        <tr>
                                            <td><strong>Vol habitacions</strong></td>
                                            <td><?php echo ($t7_want_room === 'yes') ? '<span style="color:green">&#x2714;</span> Sí' : 'No'; ?></td>
                                        </tr>
                                    <?php endif;
                                endif;

                                $ext_vals = wedding_admin_get_values_array($data, $ext_sec_id);
                                if (!empty($ext_vals)):
                                    $ext_labels = array();
                                    foreach ($ext_vals as $ev) {
                                        // Specific formatting for snack values
                                        if ($ext_sec_id === 'snack') {
                                            $snack_clean = str_replace(array('snack_extra-', 'snack_'), '', $ev);
                                            if ($snack_clean === 'room-bride') {
                                                $ext_labels[] = "Habitació Núvia";
                                            } elseif ($snack_clean === 'room-groom') {
                                                $ext_labels[] = "Habitació Nuvi";
                                            } else {
                                                $ext_labels[] = ucwords(str_replace('-', ' ', $snack_clean));
                                            }
                                        } else {
                                            $ext_labels[] = isset($val_labels[$ev]) ? $val_labels[$ev] : $ev;
                                        }
                                    }
                                    
                                    // Label for the injected row
                                    $row_label = 'Extres seleccionats';
                                    if ($ext_sec_id === 'rooms') $row_label = 'Habitacions seleccionades';
                                    if ($ext_sec_id === 'snack') $row_label = 'Aperitiu habitacions';
                                    
                                    // Map section ID to a more friendly name if generic
                                    if ($ext_sec_id === 'welcome_drinks') $row_label = 'Begudes benvinguda';
                                    if ($ext_sec_id === 'ceremony') $row_label = 'Extres cerimònia';
                                    if ($ext_sec_id === 'aperitif_decoration') $row_label = 'Decoració aperitiu';
                                    if ($ext_sec_id === 'aperitif_food') $row_label = 'Menjar aperitiu';
                                    if ($ext_sec_id === 'banquet_extras') $row_label = 'Extres banquet';
                                    if ($ext_sec_id === 'party_extras') $row_label = 'Extres festa';
                                ?>
                                    <tr>
                                        <td><strong><?php echo esc_html($row_label); ?></strong></td>
                                        <td><span style="color:green">&#x2714;</span> <?php echo esc_html(implode(', ', $ext_labels)); ?></td>
                                    </tr>
                                <?php endif;
                            endforeach;
                        endif;
                        ?>
                        </tbody>
                    </table>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:#999;">Encara no s'han introduït dades de gestió.</p>
            <?php endif; ?>
        </div>
    </details>
    <?php
}

/**
 * 8. Admin Settings Page (Global Options)
 */
add_action('admin_menu', 'wedding_script_add_settings_page');
function wedding_script_add_settings_page() {
    add_submenu_page(
        'edit.php?post_type=wedding_script',
        'Pressupost',
        'Pressupost',
        'manage_options',
        'wedding-settings',
        'wedding_script_settings_page'
    );
}

add_action( 'admin_init', 'wedding_script_register_settings' );
function wedding_script_register_settings() {
    // Main Menu Images (Legacy/Top Level)
    register_setting( 'wedding_script_options', 'wedding_menu_gourmet_image' );
    register_setting( 'wedding_script_options', 'wedding_menu_gourmet_title' );
    register_setting( 'wedding_script_options', 'wedding_menu_gourmet_content' );
    register_setting( 'wedding_script_options', 'wedding_menu_essencia_image' );
    register_setting( 'wedding_script_options', 'wedding_menu_essencia_title' );
    register_setting( 'wedding_script_options', 'wedding_menu_essencia_content' );
    register_setting( 'wedding_script_options', 'wedding_menu_showcooking_image' );
    register_setting( 'wedding_script_options', 'wedding_menu_showcooking_title' );
    register_setting( 'wedding_script_options', 'wedding_menu_showcooking_content' );
    register_setting( 'wedding_script_options', 'wedding_menu_extra_person_price' );
    register_setting( 'wedding_script_options', 'wedding_menu_price_adult_2026' );
    register_setting( 'wedding_script_options', 'wedding_menu_price_children_2026' );
    register_setting( 'wedding_script_options', 'wedding_menu_price_staff_2026' );
    register_setting( 'wedding_script_options', 'wedding_menu_min_persons' );
    register_setting( 'wedding_script_options', 'wedding_menu_custom_items' ); // New: Custom Menu Options

    // Tab Header Images
    register_setting( 
        'wedding_script_options', 
        'wedding_tab_images', 
        array( 'type' => 'array', 'sanitize_callback' => 'wedding_sanitize_menu_images' ) 
    );

    // Dynamic Menu Item Images (Array)
    register_setting( 
        'wedding_script_options', 
        'wedding_menu_item_images', 
        array( 'type' => 'array', 'sanitize_callback' => 'wedding_sanitize_menu_images' ) 
    );
    
    // Dynamic Decoration Overrides
    register_setting( 
        'wedding_script_options', 
        'wedding_decoration_overrides', 
        array( 'type' => 'array', 'sanitize_callback' => 'wedding_sanitize_decoration_overrides' ) 
    );

    // Dynamic Decoration Images (Array)
    register_setting( 
        'wedding_script_options', 
        'wedding_decoration_item_images', 
        array( 'type' => 'array', 'sanitize_callback' => 'wedding_sanitize_menu_images' ) // Re-use same sanitizer (URL list)
    );

    // Dynamic Extra Settings (Array: Image + Price)
    register_setting( 
        'wedding_script_options', 
        'wedding_extra_item_settings', 
        array( 'type' => 'array', 'sanitize_callback' => 'wedding_sanitize_extra_settings' ) 
    );

    // Dynamic Room Bundle Price (Simple String/Int)
    register_setting( 'wedding_script_options', 'wedding_extra_room_bundle_price' );

    // SGAE Settings
    register_setting( 'wedding_script_options', 'wedding_sgae_price' );
    register_setting( 'wedding_script_options', 'wedding_sgae_iva' );

    // Dynamic Providers Images (Array)
    register_setting( 
        'wedding_script_options', 
        'wedding_providers_item_images', 
        array( 'type' => 'array', 'sanitize_callback' => 'wedding_sanitize_menu_images' ) 
    );

    // Dynamic Providers Data (Full Structure)
    register_setting( 
        'wedding_script_options', 
        'wedding_providers_data', 
        array( 'type' => 'array', 'sanitize_callback' => 'wedding_recursive_sanitize' ) 
    );

    // Dynamic Extras Data (Admin-Added Custom Items)
    register_setting( 
        'wedding_script_options', 
        'wedding_extras_data', 
        array( 'type' => 'array', 'sanitize_callback' => 'wedding_recursive_sanitize' ) 
    );

    // Admin Notification Emails
    register_setting( 'wedding_script_options', 'wedding_admin_notification_emails' );

    // Dynamic Menu Item Overrides (Label, Price, Image)
    register_setting( 
        'wedding_script_options', 
        'wedding_menu_item_overrides', 
        array( 'type' => 'array', 'sanitize_callback' => 'wedding_sanitize_menu_overrides' ) 
    );

    // Dynamic Menu Structure Overrides (Section Labels/Descriptions)
    register_setting( 
        'wedding_script_options', 
        'wedding_menu_structure_overrides', 
        array( 'type' => 'array', 'sanitize_callback' => 'wedding_recursive_sanitize' ) 
    );
}

function wedding_sanitize_menu_overrides( $input ) {
    $new_input = array();
    if( is_array( $input ) ) {
        foreach( $input as $key => $vals ) {
            // $vals should be array with 'label', 'price', 'image', 'hide'
            if ( isset( $vals['image'] ) ) $new_input[ $key ]['image'] = esc_url_raw( $vals['image'] );
            if ( isset( $vals['label'] ) ) $new_input[ $key ]['label'] = sanitize_text_field( $vals['label'] );
            if ( isset( $vals['price'] ) ) $new_input[ $key ]['price'] = sanitize_text_field( $vals['price'] );
            if ( isset( $vals['description'] ) ) $new_input[ $key ]['description'] = sanitize_textarea_field( $vals['description'] );
            if ( isset( $vals['hide'] ) ) $new_input[ $key ]['hide'] = (bool)$vals['hide'];
        }
    }
    return $new_input;
}

function wedding_sanitize_decoration_overrides( $input ) {
    // Recursive sanitization desirable but deep structure known.
    // Simplifying to recursion for flexibility.
    return wedding_recursive_sanitize( $input );
}

function wedding_recursive_sanitize( $input ) {
    if ( is_array( $input ) ) {
        foreach ( $input as $key => $value ) {
            $input[ $key ] = wedding_recursive_sanitize( $value );
        }
    } else {
        // Use wp_kses_post to allow basic HTML (br, ul, li, etc.) which is used in menu intros/footers
        $input = wp_kses_post( $input ); 
    }
    return $input;
}

function wedding_get_menu_item_override( $item_id, $field, $default = '' ) {
    $overrides = get_option( 'wedding_menu_item_overrides', array() );
    if ( ! empty( $overrides[ $item_id ][ $field ] ) ) {
        return $overrides[ $item_id ][ $field ];
    }
    return $default;
}

function wedding_sanitize_menu_images( $input ) {
    $new_input = array();
    if( is_array( $input ) ) {
        foreach( $input as $key => $val ) {
            $new_input[ sanitize_key( $key ) ] = esc_url_raw( $val );
        }
    }
    return $new_input;
}

function wedding_sanitize_extra_settings( $input ) {
    $new_input = array();
    if( is_array( $input ) ) {
        foreach( $input as $key => $vals ) {
            // $vals should be array with 'image', 'price', 'label', 'description'
            if ( isset( $vals['image'] ) ) $new_input[ $key ]['image'] = esc_url_raw( $vals['image'] );
            if ( isset( $vals['price'] ) ) $new_input[ $key ]['price'] = sanitize_text_field( $vals['price'] );
            if ( isset( $vals['label'] ) ) $new_input[ $key ]['label'] = sanitize_text_field( $vals['label'] );
            if ( isset( $vals['description'] ) ) $new_input[ $key ]['description'] = sanitize_textarea_field( $vals['description'] );
            if ( isset( $vals['tax'] ) ) $new_input[ $key ]['tax'] = sanitize_text_field( $vals['tax'] );
            if ( isset( $vals['hide'] ) ) $new_input[ $key ]['hide'] = (bool)$vals['hide'];
        }
    }
    return $new_input;
}

add_action( 'admin_enqueue_scripts', 'wedding_admin_scripts' );
function wedding_admin_scripts( $hook ) {
    global $post_type, $post;

    // Enqueue for settings page
    if ( strpos( $hook, 'wedding-settings' ) !== false ) {
        wp_enqueue_media();
        wp_enqueue_script( 'wedding-admin-js', get_stylesheet_directory_uri() . '/js/wedding-admin.js', array('jquery'), '1.0', true );
    }

    // Enqueue for wedding_script post type
    if ( $post_type === 'wedding_script' ) {
        wp_enqueue_script(
            'wedding-tab-pdf',
            get_stylesheet_directory_uri() . '/js/tab-pdf.js',
            array('jquery'),
            '1.1',
            true
        );
        wp_localize_script( 'wedding-tab-pdf', 'weddingAjax', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'wedding_script_nonce' ),
            'post_id'  => $post ? $post->ID : 0,
        ));
    }
}


function wedding_render_provider_row( $cat_key, $index, $item ) {
    // Keys: id, title, subtitle, image, web, phone, email, instagram
    $prefix = "wedding_providers_data[{$cat_key}][items][{$index}]";
    
    // Ensure ID
    $id = isset($item['id']) && $item['id'] ? $item['id'] : 'new_' . uniqid();
    
    ?>
    <div class="menu-config-item provider-row" style="flex-wrap:wrap; border:1px solid #ddd; margin-bottom:10px; padding:15px; background:#f9f9f9; position:relative;">
        <input type="hidden" name="<?php echo $prefix; ?>[id]" value="<?php echo esc_attr($id); ?>" />
        
        <div style="position:absolute; top:10px; right:10px;">
            <button type="button" class="button remove-provider-row" style="color: #a00;">&times; Remove</button>
        </div>

        <!-- Image -->
        <div style="width: 100%; display:flex; gap:20px; align-items:flex-start; margin-bottom:10px;">
            <div style="width: 100px; flex-shrink:0;">
                <?php $img = isset($item['image']) ? $item['image'] : ''; ?>
                <div class="image-preview-wrapper" style="width:100px; height:100px; background:#eee; margin-bottom:5px; background-size:cover; background-position:center; background-image:url('<?php echo esc_url($img); ?>');"></div>
                <input type="hidden" class="image-input-url" name="<?php echo $prefix; ?>[image]" value="<?php echo esc_attr($img); ?>" />
                <button type="button" class="button upload_row_image" style="width:100%;">Image</button>
            </div>
            
            <div style="flex-grow:1;">
                <!-- Title / Subtitle -->
                <div style="display:flex; gap:10px; margin-bottom:10px;">
                    <div style="flex:1;">
                        <label>Title (Name):</label>
                        <input type="text" name="<?php echo $prefix; ?>[title]" value="<?php echo esc_attr(isset($item['title'])?$item['title']:''); ?>" style="width:100%;" />
                    </div>
                    <div style="flex:1;">
                        <label>Subtitle (Role):</label>
                        <input type="text" name="<?php echo $prefix; ?>[subtitle]" value="<?php echo esc_attr(isset($item['subtitle'])?$item['subtitle']:''); ?>" style="width:100%;" />
                    </div>
                </div>

                <!-- Contact Info -->
                <div style="display:flex; flex-wrap:wrap; gap:10px;">
                    <div style="width:48%;">
                        <label>Website:</label>
                        <input type="text" name="<?php echo $prefix; ?>[web]" value="<?php echo esc_attr(isset($item['web'])?$item['web']:''); ?>" style="width:100%;" placeholder="https://..." />
                    </div>
                    <div style="width:48%;">
                        <label>Phone:</label>
                        <input type="text" name="<?php echo $prefix; ?>[phone]" value="<?php echo esc_attr(isset($item['phone'])?$item['phone']:''); ?>" style="width:100%;" />
                    </div>
                    <div style="width:48%;">
                        <label>Email:</label>
                        <input type="text" name="<?php echo $prefix; ?>[email]" value="<?php echo esc_attr(isset($item['email'])?$item['email']:''); ?>" style="width:100%;" />
                    </div>
                    <div style="width:48%;">
                        <label>Instagram:</label>
                        <input type="text" name="<?php echo $prefix; ?>[instagram]" value="<?php echo esc_attr(isset($item['instagram'])?$item['instagram']:''); ?>" style="width:100%;" placeholder="@username" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render a single row for a custom admin-added Extra item
 * Fields: label, image, price, price_suffix, pre_price, data_type, description, tax
 */
function wedding_render_extra_row( $section_key, $index, $item ) {
    $prefix = "wedding_extras_data[{$section_key}][items][{$index}]";
    
    $id = isset($item['id']) && $item['id'] ? $item['id'] : 'custom_extra_' . uniqid();
    
    ?>
    <div class="menu-config-item extra-row" style="flex-wrap:wrap; border:1px solid #ddd; margin-bottom:10px; padding:15px; background:#f0fff0; position:relative; border-left: 4px solid #46b450;">
        <input type="hidden" name="<?php echo $prefix; ?>[id]" value="<?php echo esc_attr($id); ?>" />
        <span style="position:absolute; top:5px; left:10px; font-size:10px; background:#46b450; color:#fff; padding:1px 6px; border-radius:3px;">Custom</span>
        
        <div style="position:absolute; top:10px; right:10px;">
            <button type="button" class="button remove-extra-row" style="color: #a00;">&times; Remove</button>
        </div>

        <!-- Image + Fields Layout -->
        <div style="width: 100%; display:flex; gap:20px; align-items:flex-start; margin-top:20px;">
            <!-- Image -->
            <div style="width: 100px; flex-shrink:0;">
                <?php $img = isset($item['image']) ? $item['image'] : ''; ?>
                <div class="image-preview-wrapper" style="width:100px; height:100px; background:#eee; margin-bottom:5px; background-size:cover; background-position:center; background-image:url('<?php echo esc_url($img); ?>');"></div>
                <input type="hidden" class="image-input-url" name="<?php echo $prefix; ?>[image]" value="<?php echo esc_attr($img); ?>" />
                <button type="button" class="button upload_row_image" style="width:100%;">Image</button>
            </div>
            
            <div style="flex-grow:1;">
                <!-- Row 1: Label -->
                <div style="margin-bottom:10px;">
                    <label style="font-weight:bold; font-size:12px;">Label (Title):</label>
                    <input type="text" name="<?php echo $prefix; ?>[label]" value="<?php echo esc_attr(isset($item['label'])?$item['label']:''); ?>" style="width:100%;" placeholder="e.g. Photocall exterior" />
                </div>

                <!-- Row 2: Price / Suffix / Pre-price / Type -->
                <div style="display:flex; gap:10px; margin-bottom:10px;">
                    <div style="flex:1;">
                        <label style="font-weight:bold; font-size:12px;">Pre-price text:</label>
                        <input type="text" name="<?php echo $prefix; ?>[pre_price]" value="<?php echo esc_attr(isset($item['pre_price'])?$item['pre_price']:''); ?>" style="width:100%;" placeholder="e.g. Supl." />
                    </div>
                    <div style="flex:1;">
                        <label style="font-weight:bold; font-size:12px;">Price (€):</label>
                        <input type="text" name="<?php echo $prefix; ?>[price]" value="<?php echo esc_attr(isset($item['price'])?$item['price']:''); ?>" style="width:100%;" placeholder="e.g. 150" />
                    </div>
                    <div style="flex:1;">
                        <label style="font-weight:bold; font-size:12px;">Price Suffix:</label>
                        <input type="text" name="<?php echo $prefix; ?>[price_suffix]" value="<?php echo esc_attr(isset($item['price_suffix'])?$item['price_suffix']:''); ?>" style="width:100%;" placeholder="e.g. €* per persona" />
                    </div>
                    <div style="flex:1;">
                        <label style="font-weight:bold; font-size:12px;">Price Type:</label>
                        <select name="<?php echo $prefix; ?>[data_type]" style="width:100%;">
                            <option value="fixed" <?php selected(isset($item['data_type']) ? $item['data_type'] : '', 'fixed'); ?>>Fixed Price</option>
                            <option value="per_person" <?php selected(isset($item['data_type']) ? $item['data_type'] : '', 'per_person'); ?>>Per Person</option>
                        </select>
                    </div>
                </div>

                <!-- Row 3: Description / Tax -->
                <div style="display:flex; gap:10px;">
                    <div style="flex:2;">
                        <label style="font-weight:bold; font-size:12px;">Description:</label>
                        <textarea name="<?php echo $prefix; ?>[description]" style="width:100%; height:50px;" placeholder="Optional description..."><?php echo esc_textarea(isset($item['description'])?$item['description']:''); ?></textarea>
                    </div>
                    <div style="flex:1;">
                        <label style="font-weight:bold; font-size:12px;">Tax (%):</label>
                        <input type="number" step="0.01" name="<?php echo $prefix; ?>[tax]" value="<?php echo esc_attr(isset($item['tax'])?$item['tax']:''); ?>" style="width:100%;" placeholder="0" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function wedding_script_settings_page() {
    $menu_structure = wedding_get_menu_structure();
    $deco_structure = wedding_get_decoration_structure();
    $extra_structure = wedding_get_extra_structure();
    $prov_structure_code = wedding_get_providers_structure();
    $saved_prov_data = get_option('wedding_providers_data', array());
    $saved_extras_data = get_option('wedding_extras_data', array());

    // Merge Logic
    $prov_structure = $prov_structure_code;
    foreach($prov_structure as $cat_key => &$cat_conf) {
        if ( isset($saved_prov_data[$cat_key]['items']) && is_array($saved_prov_data[$cat_key]['items']) ) {
            // Use Saved Data, but ensure we have values (sometimes empty rows saved?)
             // We just trust the DB. The array_values ensures numeric keys if they got messed up.
            $cat_conf['items'] = array_values($saved_prov_data[$cat_key]['items']);
        }
        // Else use code seed
    }
    unset($cat_conf);

    $saved_menu_images = get_option( 'wedding_menu_item_images', array() );
    $saved_menu_overrides = get_option( 'wedding_menu_item_overrides', array() );
    $saved_structure_overrides = get_option( 'wedding_menu_structure_overrides', array() );
    $saved_deco_images = get_option( 'wedding_decoration_item_images', array() );
    $saved_extra_settings = get_option( 'wedding_extra_item_settings', array() );
    $saved_prov_images = get_option( 'wedding_providers_item_images', array() );

    $active_tab = isset( $_GET['tab'] ) ? $_GET['tab'] : 'general';
    ?>
    <div class="wrap">
        <h1>Wedding Script Settings</h1>
        
        <h2 class="nav-tab-wrapper">
            <a href="?post_type=wedding_script&page=wedding-settings&tab=general" class="nav-tab <?php echo $active_tab == 'general' ? 'nav-tab-active' : ''; ?>">General</a>
            <a href="?post_type=wedding_script&page=wedding-settings&tab=menus" class="nav-tab <?php echo $active_tab == 'menus' ? 'nav-tab-active' : ''; ?>">Menú Casament</a>
            <a href="?post_type=wedding_script&page=wedding-settings&tab=decoration" class="nav-tab <?php echo $active_tab == 'decoration' ? 'nav-tab-active' : ''; ?>">Decoració</a>
            <a href="?post_type=wedding_script&page=wedding-settings&tab=extras" class="nav-tab <?php echo $active_tab == 'extras' ? 'nav-tab-active' : ''; ?>">Extres</a>
            <a href="?post_type=wedding_script&page=wedding-settings&tab=providers" class="nav-tab <?php echo $active_tab == 'providers' ? 'nav-tab-active' : ''; ?>">Proveïdors</a>
            <a href="?post_type=wedding_script&page=wedding-settings&tab=notifications" class="nav-tab <?php echo $active_tab == 'notifications' ? 'nav-tab-active' : ''; ?>">Notifications</a>
        </h2>

        <form method="post" action="options.php">
            <?php settings_fields( 'wedding_script_options' ); ?>
            <?php do_settings_sections( 'wedding_script_options' ); ?>
            
            <!-- STYLES -->
            <style>
                .menu-config-accordion { border: 1px solid #ccc; margin-bottom: 10px; background: #fff; }
                .menu-config-accordion summary { padding: 10px; background: #f1f1f1; cursor: pointer; font-weight: bold; }
                .menu-config-accordion[open] summary { border-bottom: 1px solid #ccc; }
                .menu-config-section { margin: 10px 0; border-left: 3px solid #8d4d2d; margin-left: 20px; }
                .menu-config-section summary { background: #fafafa; font-weight: 600; font-size: 0.95em; }
                .menu-config-item { display: flex; align-items: center; padding: 5px 10px; border-bottom: 1px solid #eee; gap: 10px; }
                .menu-config-item:last-child { border-bottom: none; }
                .menu-config-item label { width: 300px; padding-right: 10px; flex-shrink: 0;}
                .menu-config-item input[type="text"] { flex-grow: 1; }
                .menu-config-item .price-input { width: 100px; }
            </style>

            <!-- TAB: GENERAL -->
            <div class="<?php echo $active_tab !== 'general' ? 'hidden' : ''; ?>" style="<?php echo $active_tab !== 'general' ? 'display:none;' : ''; ?>">
                <h2>General Menu Settings</h2>
                
                <!-- SPECIAL SETTINGS: SGAE & AGEDI -->
                 <div class="card" style="padding:15px; background:#fff; margin-bottom:20px; border:1px solid #ccd0d4;">
                    <h3>SGAE & AGEDI / Fixed Cart Costs</h3>
                    <div style="display:flex; gap: 20px;">
                        <div>
                            <label style="display:block; font-weight:bold; margin-bottom:5px;">Price (Excl. VAT) €</label>
                            <input type="text" name="wedding_sgae_price" value="<?php echo esc_attr( get_option('wedding_sgae_price', '250.00') ); ?>" placeholder="250.00" />
                        </div>
                        <div>
                            <label style="display:block; font-weight:bold; margin-bottom:5px;">VAT / IVA (%)</label>
                            <input type="text" name="wedding_sgae_iva" value="<?php echo esc_attr( get_option('wedding_sgae_iva', '21') ); ?>" placeholder="21" />
                        </div>
                    </div>
                    <p class="description">This fixed cost is added to the cart total automatically.</p>
                </div>

                <p>Configure general text settings                <!-- Moved sections to Menus tab -->
            </div>

            <!-- TAB: MENUS -->
            <div class="<?php echo $active_tab !== 'menus' ? 'hidden' : ''; ?>" style="<?php echo $active_tab !== 'menus' ? 'display:none;' : ''; ?>">
                <h2>Menu Configuration</h2>
                
                <p>Configure titles, images, and prices for menu items.</p>

                <div style="display: flex; flex-wrap: wrap; gap: 40px;">
                    <div class="card" style="width: 40%; max-width: 100%; padding:15px; background:#fff; margin-bottom:20px; border:1px solid #ccd0d4;">
                        <h3>Global Menu Settings</h3>
                        <table class="form-table">
                            <!-- Extra Person Price (Test) -->
                            <tr valign="top">
                                <th scope="row" style="width: 220px;">Extra Person Price (Test)</th>
                                <td>
                                    <input type="number" name="wedding_menu_extra_person_price" value="<?php echo esc_attr( get_option('wedding_menu_extra_person_price', '75') ); ?>" class="small-text" /> €
                                    <p class="description">Price per person for Menu Tasting (after 2 complimentary).</p>
                                </td>
                            </tr>

                            <!-- 2026 Prices -->
                            <tr valign="top">
                                <th scope="row">Adult Price 2026</th>
                                <td>
                                    <input type="number" step="0.01" name="wedding_menu_price_adult_2026" value="<?php echo esc_attr( get_option('wedding_menu_price_adult_2026', '180') ); ?>" class="small-text" /> €
                                </td>
                            </tr>
                            <tr valign="top">
                                <th scope="row">Children Price 2026</th>
                                <td>
                                    <input type="number" step="0.01" name="wedding_menu_price_children_2026" value="<?php echo esc_attr( get_option('wedding_menu_price_children_2026', '50') ); ?>" class="small-text" /> €
                                </td>
                            </tr>
                            <tr valign="top">
                                <th scope="row">Staff Price 2026</th>
                                <td>
                                    <input type="number" step="0.01" name="wedding_menu_price_staff_2026" value="<?php echo esc_attr( get_option('wedding_menu_price_staff_2026', '60') ); ?>" class="small-text" /> €
                                </td>
                            </tr>
                            <tr valign="top">
                                <th scope="row">Minimum Persons</th>
                                <td>
                                    <input type="number" name="wedding_menu_min_persons" value="<?php echo esc_attr( get_option('wedding_menu_min_persons', '100') ); ?>" class="small-text" />
                                </td>
                            </tr>

                            <!-- Separator -->
                            <tr><td colspan="2"><hr style="border-top:1px solid #eee; margin: 10px 0;"></td></tr>

                            <!-- Main Menu Overview Settings -->
                            <tr valign="top">
                                <th scope="row" style="padding-top:15px;">Main Menu Overviews</th>
                                <td>
                                    <!-- Gourmet -->
                                    <div style="margin-bottom:20px; padding-bottom:15px; border-bottom:1px solid #eee;">
                                        <h4 style="margin:0 0 10px 0; color:#2271b1;">Gourmet</h4>
                                        <div style="margin-bottom:8px;">
                                            <label style="display:inline-block; width: 100px; font-weight:600;">Image URL:</label> 
                                            <input type="text" name="wedding_menu_gourmet_image" id="wedding_menu_gourmet_image" value="<?php echo esc_attr( get_option('wedding_menu_gourmet_image') ); ?>" class="regular-text" /> 
                                            <button type="button" class="button button-secondary upload_image_button" data-target="#wedding_menu_gourmet_image">Upload</button>
                                        </div>
                                        <div style="margin-bottom:8px;">
                                            <label style="display:inline-block; width: 100px; font-weight:600;">Title:</label> 
                                            <input type="text" name="wedding_menu_gourmet_title" value="<?php echo esc_attr( get_option('wedding_menu_gourmet_title') ); ?>" class="regular-text" placeholder="Menú Gourmet" />
                                        </div>
                                        <div>
                                            <label style="display:inline-block; width: 100px; vertical-align:top; font-weight:600;">Content:</label> 
                                            <textarea name="wedding_menu_gourmet_content" rows="3" class="large-text" style="width: 25em;" placeholder="Description..."><?php echo esc_textarea( get_option('wedding_menu_gourmet_content') ); ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Essencia -->
                                    <div style="margin-bottom:20px; padding-bottom:15px; border-bottom:1px solid #eee;">
                                        <h4 style="margin:0 0 10px 0; color:#2271b1;">Essència</h4>
                                        <div style="margin-bottom:8px;">
                                            <label style="display:inline-block; width: 100px; font-weight:600;">Image URL:</label> 
                                            <input type="text" name="wedding_menu_essencia_image" id="wedding_menu_essencia_image" value="<?php echo esc_attr( get_option('wedding_menu_essencia_image') ); ?>" class="regular-text" /> 
                                            <button type="button" class="button button-secondary upload_image_button" data-target="#wedding_menu_essencia_image">Upload</button>
                                        </div>
                                        <div style="margin-bottom:8px;">
                                            <label style="display:inline-block; width: 100px; font-weight:600;">Title:</label> 
                                            <input type="text" name="wedding_menu_essencia_title" value="<?php echo esc_attr( get_option('wedding_menu_essencia_title') ); ?>" class="regular-text" placeholder="Menú Essència" />
                                        </div>
                                        <div>
                                            <label style="display:inline-block; width: 100px; vertical-align:top; font-weight:600;">Content:</label> 
                                            <textarea name="wedding_menu_essencia_content" rows="3" class="large-text" style="width: 25em;" placeholder="Description..."><?php echo esc_textarea( get_option('wedding_menu_essencia_content') ); ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Showcooking -->
                                    <div style="margin-bottom:10px;">
                                        <h4 style="margin:0 0 10px 0; color:#2271b1;">Showcooking</h4>
                                        <div style="margin-bottom:8px;">
                                            <label style="display:inline-block; width: 100px; font-weight:600;">Image URL:</label> 
                                            <input type="text" name="wedding_menu_showcooking_image" id="wedding_menu_showcooking_image" value="<?php echo esc_attr( get_option('wedding_menu_showcooking_image') ); ?>" class="regular-text" /> 
                                            <button type="button" class="button button-secondary upload_image_button" data-target="#wedding_menu_showcooking_image">Upload</button>
                                        </div>
                                        <div style="margin-bottom:8px;">
                                            <label style="display:inline-block; width: 100px; font-weight:600;">Title:</label> 
                                            <input type="text" name="wedding_menu_showcooking_title" value="<?php echo esc_attr( get_option('wedding_menu_showcooking_title') ); ?>" class="regular-text" placeholder="Menú Showcooking" />
                                        </div>
                                        <div>
                                            <label style="display:inline-block; width: 100px; vertical-align:top; font-weight:600;">Content:</label> 
                                            <textarea name="wedding_menu_showcooking_content" rows="3" class="large-text" style="width: 25em;" placeholder="Description..."><?php echo esc_textarea( get_option('wedding_menu_showcooking_content') ); ?></textarea>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- TAB IMAGES -->
                    <div class="card" style="width: 40%; max-width: 100%; padding:15px; background:#fff; margin-bottom:20px; border:1px solid #ccd0d4;">
                        <h3>Frontend Tab Header Images</h3>
                        <p>Customize the images shown on each tab button in the frontend.</p>
                        <?php 
                            $tab_imgs = get_option('wedding_tab_images', array());
                            $tabs_list = array(
                                'budget' => 'Presupost (Tab 1)',
                                'menu' => 'menú casament (Tab 2)',
                                'documents' => 'Documents (Tab 3)',
                                'decoration' => 'decoració (Tab 4)',
                                'extras' => 'Extres (Tab 5)',
                                'providers' => 'Proveïdors (Tab 6)',
                                'management' => 'Gestió casament (Tab 7)',
                            );
                        ?>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <?php foreach($tabs_list as $key => $label): ?>
                                <div>
                                    <label style="display:block; font-weight:bold; margin-bottom:5px;"><?php echo esc_html($label); ?></label>
                                    <?php $val = isset($tab_imgs[$key]) ? $tab_imgs[$key] : ''; ?>
                                    <div style="display:flex; gap:5px;">
                                        <input type="text" name="wedding_tab_images[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($val); ?>" placeholder="https://..." style="width:100%;" id="tab_img_<?php echo $key; ?>" />
                                        <button type="button" class="button button-secondary upload_image_button" data-target="#tab_img_<?php echo $key; ?>">Upload</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                 

                <!-- 2. Individual Menu Items -->
                <h3>Individual Menu Items</h3>
                <p>Click on a Menu Type and Section to expand and configure items.</p>
                <?php foreach( $menu_structure as $menu_key => $menu ): ?>
                    <details class="menu-config-accordion">
                        <summary><?php echo esc_html( isset($saved_structure_overrides[$menu_key]['label']) && $saved_structure_overrides[$menu_key]['label'] ? $saved_structure_overrides[$menu_key]['label'] : $menu['label'] ); ?></summary>
                        <div style="padding: 10px;">
                            
                            <!-- Menu Tier Global Overrides -->
                            <div class="card" style="padding:15px; background:#f9f9f9; margin-bottom:20px; border:1px solid #ccd0d4; border-left: 4px solid #2271b1;">
                                 <h3 style="margin-top:0;">Global Menu Override: <?php echo esc_html( $menu['label'] ); ?></h3>
                                 <div style="display:flex; gap:20px; margin-bottom:15px;">
                                    <div style="flex:1;">
                                        <label style="display:block; font-weight:bold; margin-bottom:5px;">Substitució del títol del Menú:</label>
                                        <input type="text" name="wedding_menu_structure_overrides[<?php echo $menu_key; ?>][label]" 
                                               value="<?php echo esc_attr( isset($saved_structure_overrides[$menu_key]['label']) ? $saved_structure_overrides[$menu_key]['label'] : '' ); ?>" 
                                               placeholder="<?php echo esc_attr($menu['label']); ?>" style="width:100%;" />
                                    </div>
                                 </div>
                                 <div>
                                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Text d'introducció del Menú (es mostra a la part superior):</label>
                                    <textarea name="wedding_menu_structure_overrides[<?php echo $menu_key; ?>][menu_intro]" 
                                              rows="5" style="width:100%;" 
                                              placeholder="<?php echo esc_attr(isset($menu['menu_intro']) ? strip_tags($menu['menu_intro']) : ''); ?>"><?php echo esc_textarea(isset($saved_structure_overrides[$menu_key]['menu_intro']) ? $saved_structure_overrides[$menu_key]['menu_intro'] : ''); ?></textarea>
                                    <p class="description">Aquest text es mostra just a sota del títol del menú principal.</p>
                                 </div>
                            </div>

                            <h4>Sections in <?php echo esc_html($menu['label']); ?></h4>
                            <?php foreach( $menu['sections'] as $section_key => $section ): ?>
                                <details class="menu-config-section">
                                    <summary><?php echo esc_html( isset($saved_structure_overrides[$menu_key][$section_key]['label']) && $saved_structure_overrides[$menu_key][$section_key]['label'] ? $saved_structure_overrides[$menu_key][$section_key]['label'] : $section['label'] ); ?></summary>
                                    <div style="padding: 15px; background: #fff; border-bottom: 1px solid #ddd;">
                                        <!-- Section Overrides (Title, Description, Intro, Footer) -->
                                        <div style="display:flex; gap:20px; border-bottom:1px solid #eee; padding-bottom:15px; margin-bottom:15px;">
                                            <div style="flex:1;">
                                                <label style="display:block; font-weight:bold; margin-bottom:5px;">Títol de la secció:</label>
                                                <input type="text" name="wedding_menu_structure_overrides[<?php echo $menu_key; ?>][<?php echo $section_key; ?>][label]" 
                                                       value="<?php echo esc_attr( isset($saved_structure_overrides[$menu_key][$section_key]['label']) ? $saved_structure_overrides[$menu_key][$section_key]['label'] : '' ); ?>" 
                                                       placeholder="<?php echo esc_attr($section['label']); ?>" style="width:100%;" />
                                            </div>
                                            <div style="flex:2;">
                                                <label style="display:block; font-weight:bold; margin-bottom:5px;">Descripció de la secció (ex: ESCOLLIR 1):</label>
                                                <textarea name="wedding_menu_structure_overrides[<?php echo $menu_key; ?>][<?php echo $section_key; ?>][description]" 
                                                          rows="1" style="width:100%;" 
                                                          placeholder="<?php echo esc_attr(isset($section['description']) ? $section['description'] : ''); ?>"><?php echo esc_textarea( isset($saved_structure_overrides[$menu_key][$section_key]['description']) ? $saved_structure_overrides[$menu_key][$section_key]['description'] : '' ); ?></textarea>
                                            </div>
                                        </div>
                                        
                                        <div style="display:flex; gap:20px; margin-bottom:20px; padding-bottom:15px; border-bottom:1px solid #eee;">
                                            <div style="flex:1;">
                                                <label style="display:block; font-weight:bold; margin-bottom:5px;">Introducció de la secció (Intro text):</label>
                                                <textarea name="wedding_menu_structure_overrides[<?php echo $menu_key; ?>][<?php echo $section_key; ?>][intro]" 
                                                          rows="4" style="width:100%;" 
                                                          placeholder="<?php echo esc_attr(isset($section['intro']) ? strip_tags($section['intro']) : ''); ?>"><?php echo esc_textarea( isset($saved_structure_overrides[$menu_key][$section_key]['intro']) ? $saved_structure_overrides[$menu_key][$section_key]['intro'] : '' ); ?></textarea>
                                            </div>
                                            <div style="flex:1;">
                                                <label style="display:block; font-weight:bold; margin-bottom:5px;">Peu de la secció (Footer text):</label>
                                                <textarea name="wedding_menu_structure_overrides[<?php echo $menu_key; ?>][<?php echo $section_key; ?>][footer]" 
                                                          rows="4" style="width:100%;" 
                                                          placeholder="<?php echo esc_attr(isset($section['footer']) ? strip_tags($section['footer']) : ''); ?>"><?php echo esc_textarea( isset($saved_structure_overrides[$menu_key][$section_key]['footer']) ? $saved_structure_overrides[$menu_key][$section_key]['footer'] : '' ); ?></textarea>
                                            </div>
                                        </div>

                                        <div style="padding: 10px;">
                                        <?php foreach( $section['items'] as $item_id => $item_data ): ?>
                                            <?php 
                                                 // Skip custom items (handled in repeater)
                                                 if( is_array($item_data) && isset($item_data['is_custom']) && $item_data['is_custom'] ) continue;

                                                 // Legacy Image Fallback
                                                 $legacy_img = isset( $saved_menu_images[ $item_id ] ) ? $saved_menu_images[ $item_id ] : '';
                                                 
                                                 // New Overrides
                                                 $ov_label = isset( $saved_menu_overrides[ $item_id ]['label'] ) ? $saved_menu_overrides[ $item_id ]['label'] : '';
                                                 $ov_image = isset( $saved_menu_overrides[ $item_id ]['image'] ) ? $saved_menu_overrides[ $item_id ]['image'] : $legacy_img;
                                                 $ov_price = isset( $saved_menu_overrides[ $item_id ]['price'] ) ? $saved_menu_overrides[ $item_id ]['price'] : '';
                                            
                                                 // Defaults
                                                 $def_label = is_array($item_data) ? $item_data['label'] : $item_data;
                                                 $def_image = is_array($item_data) && isset($item_data['default_image']) ? $item_data['default_image'] : '';
                                                 $def_price = is_array($item_data) && isset($item_data['extra_price']) ? $item_data['extra_price'] : '';
                                            ?>
                                            <div class="menu-config-item" style="flex-wrap:wrap; background: #fdfdfd; padding: 10px; border-bottom:1px solid #ddd;">
                                                <div style="width:100%; display:flex; justify-content:space-between; margin-bottom:5px;">
                                                    <strong><?php echo esc_html( $def_label ); ?></strong>
                                                    <small style="color:#888;">ID: <?php echo esc_html($item_id); ?></small>
                                                </div>
                                                
                                                <!-- Label Override -->
                                                <div style="width: 48%;">
                                                    <label style="display:block; font-size:12px;">Override Title:</label>
                                                    <input type="text" name="wedding_menu_item_overrides[<?php echo esc_attr( $item_id ); ?>][label]" value="<?php echo esc_attr( $ov_label ); ?>" placeholder="<?php echo esc_attr($def_label); ?>" style="width:100%;" />
                                                </div>

                                                <!-- Price Override -->
                                                <div style="width: 20%;">
                                                    <label style="display:block; font-size:12px;">Override Price (&euro;):</label>
<?php 
$def_price_suffix = is_array($item_data) && isset($item_data['price_suffix']) ? $item_data['price_suffix'] : '€';
$placeholder_price = $def_price ? $def_price . $def_price_suffix : '';
?>
                                                    <input type="text" name="wedding_menu_item_overrides[<?php echo esc_attr( $item_id ); ?>][price]" value="<?php echo esc_attr( $ov_price ); ?>" placeholder="<?php echo esc_attr($placeholder_price); ?>" style="width:100%;" />
                                                </div>

                                                <!-- Image Override -->
                                                <div style="width: 100%; margin-top:5px; display:flex; gap:20px; align-items:flex-end;">
                                                    <div style="flex-grow:1;">
                                                        <label style="display:block; font-size:12px;">Image:</label>
                                                        <div style="display:flex; gap:5px;">
                                                            <input type="text" name="wedding_menu_item_overrides[<?php echo esc_attr( $item_id ); ?>][image]" id="img_<?php echo esc_attr( $item_id ); ?>" value="<?php echo esc_attr( $ov_image ); ?>" placeholder="<?php echo esc_attr($def_image); ?>" style="width:100%;" />
                                                            <button type="button" class="button button-secondary upload_image_button" data-target="#img_<?php echo esc_attr( $item_id ); ?>">Upload</button>
                                                        </div>
                                                    </div>
                                                    <div style="flex-shrink:0; margin-bottom:5px;">
                                                        <?php $is_hidden = !empty( $saved_menu_overrides[ $item_id ]['hide'] ); ?>
                                                        <label style="font-size:12px; display:flex; align-items:center; gap:5px; cursor:pointer; color:#b32d2e;">
                                                            <input type="checkbox" name="wedding_menu_item_overrides[<?php echo esc_attr( $item_id ); ?>][hide]" value="1" <?php checked($is_hidden); ?> />
                                                            Hide Item
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>


                                        <!-- CUSTOM ITEMS REPEATER -->
                                        <div class="custom-menu-items-wrapper" data-menu="<?php echo esc_attr($menu_key); ?>" data-section="<?php echo esc_attr($section_key); ?>" style="margin-top: 20px; border-top: 2px dashed #ddd; padding-top: 15px;">
                                            <h4 style="margin: 0 0 10px 0;">Custom Options</h4>
                                            
                                            <?php 
                                            // helper to retrieve custom items
                                            $custom_items_option = get_option('wedding_menu_custom_items', array());
                                            $current_custom_items = isset($custom_items_option[$menu_key][$section_key]) ? $custom_items_option[$menu_key][$section_key] : array();
                                            ?>
                                            
                                            <div class="custom-items-list">
                                                <?php if(!empty($current_custom_items)): ?>
                                                    <?php foreach($current_custom_items as $c_id => $c_item): ?>
                                                        <div class="menu-config-item custom-item" style="flex-wrap:wrap; background: #f0f6fc; padding: 10px; border-bottom:1px solid #cce5ff; border-radius: 4px; margin-bottom: 10px;">
                                                            <div style="width:100%; display:flex; justify-content:space-between; margin-bottom:5px;">
                                                                <strong>Custom Item</strong>
                                                                <button type="button" class="button button-link-delete remove-custom-item" style="color: #b32d2e; text-decoration: none;">&times; Remove</button>
                                                            </div>
                                                            <div style="width: 48%;">
                                                                <label style="display:block; font-size:12px;">Label:</label>
                                                                <input type="text" name="wedding_menu_custom_items[<?php echo $menu_key; ?>][<?php echo $section_key; ?>][<?php echo $c_id; ?>][label]" value="<?php echo esc_attr($c_item['label']); ?>" style="width:100%;" required />
                                                            </div>
                                                            <div style="width: 20%;">
                                                                <label style="display:block; font-size:12px;">Price (&euro;):</label>
                                                                <input type="text" name="wedding_menu_custom_items[<?php echo $menu_key; ?>][<?php echo $section_key; ?>][<?php echo $c_id; ?>][price]" value="<?php echo esc_attr($c_item['price']); ?>" style="width:100%;" />
                                                            </div>
                                                            <div style="width: 100%; margin-top:5px;">
                                                                <label style="display:block; font-size:12px;">Image (Optional):</label>
                                                                <div style="display:flex; gap:5px;">
                                                                     <input type="text" name="wedding_menu_custom_items[<?php echo $menu_key; ?>][<?php echo $section_key; ?>][<?php echo $c_id; ?>][image]" value="<?php echo esc_attr(isset($c_item['image']) ? $c_item['image'] :''); ?>" style="flex-grow:1;" class="custom-img-input" />
                                                                     <button type="button" class="button button-secondary upload_custom_image_btn">Upload</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </div>

                                            <button type="button" class="button button-primary add-custom-item-btn">+ Add Option</button>
                                        </div>
                                    </div>
                                </details>
                            <?php endforeach; ?>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>

            <!-- TAB: DECORATION -->
            <div class="<?php echo $active_tab !== 'decoration' ? 'hidden' : ''; ?>" style="<?php echo $active_tab !== 'decoration' ? 'display:none;' : ''; ?>">
                <h2>Decoration Configuration</h2>
                <p>Customize titles, descriptions, and images for the decoration tab.</p>
                
                <?php 
                $deco_data = wedding_get_dynamic_decoration();
                $global = isset($deco_data['global']) ? $deco_data['global'] : array();
                $sections = isset($deco_data['sections']) ? $deco_data['sections'] : array();
                ?>

                <!-- Global Settings -->
                <div class="card" style="padding:15px; background:#fff; margin-bottom:20px; border:1px solid #ccd0d4;">
                     <h3>Global Decoration Text</h3>
                     <div style="margin-bottom:10px;">
                        <label style="display:block; font-weight:bold;">Main Title:</label>
                        <input type="text" name="wedding_decoration_overrides[global][title]" value="<?php echo esc_attr(isset($global['title'])?$global['title']:''); ?>" style="width:100%;" />
                     </div>
                     <div style="margin-bottom:10px;">
                        <label style="display:block; font-weight:bold;">Main Description:</label>
                        <textarea name="wedding_decoration_overrides[global][description]" style="width:100%; height:80px;"><?php echo esc_textarea(isset($global['description'])?$global['description']:''); ?></textarea>
                     </div>
                </div>

                <!-- Sections Loop -->
                <?php foreach($sections as $sec_key => $section): ?>
                    <details class="menu-config-accordion" open>
                        <summary><?php echo esc_html($section['label']); ?> (<?php echo esc_html($sec_key); ?>)</summary>
                        <div style="padding:15px; border-top:1px solid #ddd;">
                            
                            <!-- Section Main Fields -->
                            <div style="display:flex; gap:20px; flex-wrap:wrap; margin-bottom:15px;">
                                <div style="flex:1; min-width:300px;">
                                    <label style="font-weight:bold;">Section Title:</label>
                                    <input type="text" name="wedding_decoration_overrides[<?php echo $sec_key; ?>][label]" value="<?php echo esc_attr($section['label']); ?>" style="width:100%; margin-bottom:10px;" />
                                    
                                    <?php if(isset($section['included_title'])): ?>
                                    <label style="font-weight:bold;">"Included" Badge Title:</label>
                                    <input type="text" name="wedding_decoration_overrides[<?php echo $sec_key; ?>][included_title]" value="<?php echo esc_attr($section['included_title']); ?>" style="width:100%; margin-bottom:10px;" />
                                    <?php endif; ?>

                                    <?php if(isset($section['description'])): ?>
                                    <label style="font-weight:bold;">Description:</label>
                                    <textarea name="wedding_decoration_overrides[<?php echo $sec_key; ?>][description]" style="width:100%; height:60px; margin-bottom:10px;"><?php echo esc_textarea($section['description']); ?></textarea>
                                    <?php endif; ?>

                                    <?php if(isset($section['included_items'])): ?>
                                    <label style="font-weight:bold;">Included Items (Row per item):</label>
                                    <textarea name="wedding_decoration_overrides[<?php echo $sec_key; ?>][included_items]" style="width:100%; height:100px;"><?php echo esc_textarea($section['included_items']); ?></textarea>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if(isset($section['image']['default'])): ?>
                                <div style="width:300px;">
                                    <label style="font-weight:bold;">Main Image:</label>
                                    <div style="display:flex; gap:5px;">
                                        <input type="text" name="wedding_decoration_overrides[<?php echo $sec_key; ?>][image]" id="img_<?php echo $sec_key; ?>" value="<?php echo esc_attr($section['image']['default']); ?>" style="width:100%;" />
                                        <button type="button" class="button button-secondary upload_image_button" data-target="#img_<?php echo $sec_key; ?>">Upload</button>
                                    </div>
                                    <img src="<?php echo esc_url($section['image']['default']); ?>" style="max-width:100px; margin-top:5px; border:1px solid #ccc; padding:2px;" />
                                </div>
                                <?php endif; ?>
                            </div>

                            <!-- Banquet: Complex Options -->
                            <?php if($section['type'] === 'banquet_complex' && isset($section['options'])): ?>
                                <h4>Banquet Options (Indoor / Outdoor)</h4>
                                <div style="display:flex; gap:20px; flex-wrap:wrap;">
                                <?php foreach($section['options'] as $opt_key => $option): ?>
                                    <div style="flex:1; border:1px solid #eee; padding:10px; background:#fafafa;">
                                        <h5 style="margin-top:0; border-bottom:1px solid #ddd; padding-bottom:5px;"><?php echo esc_html($opt_key); ?></h5>
                                        
                                        <!-- Option Main -->
                                        <label>Label:</label>
                                        <input type="text" name="wedding_decoration_overrides[<?php echo $sec_key; ?>][options][<?php echo $opt_key; ?>][label]" value="<?php echo esc_attr($option['label']); ?>" style="width:100%; margin-bottom:5px;" />
                                        
                                        <label>Image:</label>
                                        <div style="display:flex; gap:5px; margin-bottom:10px;">
                                             <input type="text" name="wedding_decoration_overrides[<?php echo $sec_key; ?>][options][<?php echo $opt_key; ?>][image]" id="img_<?php echo $sec_key.'_'.$opt_key; ?>" value="<?php echo esc_attr($option['image']['default']); ?>" style="width:100%;" />
                                             <button type="button" class="button button-secondary upload_image_button" data-target="#img_<?php echo $sec_key.'_'.$opt_key; ?>">Upload</button>
                                        </div>

                                        <!-- Sub Options -->
                                        <?php if(isset($option['sub_options'])): ?>
                                            <label style="font-weight:bold; margin-top:10px; display:block;">Sub-Options Title:</label>
                                            <input type="text" name="wedding_decoration_overrides[<?php echo $sec_key; ?>][options][<?php echo $opt_key; ?>][sub_options_title]" value="<?php echo esc_attr(isset($option['sub_options_title'])?$option['sub_options_title']:''); ?>" style="width:100%; margin-bottom:10px;" />
                                            
                                            <div style="background:#fff; padding:5px; border:1px solid #eee;">
                                                <?php foreach($option['sub_options'] as $sub_key => $sub_opt): ?>
                                                    <div style="border-bottom:1px solid #eee; padding-bottom:5px; margin-bottom:5px;">
                                                        <small><?php echo esc_html($sub_key); ?></small>
                                                        <div style="display:flex; gap:5px;">
                                                            <input type="text" name="wedding_decoration_overrides[<?php echo $sec_key; ?>][options][<?php echo $opt_key; ?>][sub_options][<?php echo $sub_key; ?>][label]" value="<?php echo esc_attr($sub_opt['label']); ?>" placeholder="Label" style="width:50%;" />
                                                            <input type="text" name="wedding_decoration_overrides[<?php echo $sec_key; ?>][options][<?php echo $opt_key; ?>][sub_options][<?php echo $sub_key; ?>][image]" value="<?php echo esc_attr($sub_opt['image']['default']); ?>" placeholder="Img URL" style="width:40%;" id="img_<?php echo $sec_key.$opt_key.$sub_key; ?>" />
                                                             <button type="button" class="button button-small upload_image_button" data-target="#img_<?php echo $sec_key.$opt_key.$sub_key; ?>">^</button>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    </details>
                <?php endforeach; ?>
            </div>

            <!-- TAB: EXTRAS -->
            <div class="<?php echo $active_tab !== 'extras' ? 'hidden' : ''; ?>" style="<?php echo $active_tab !== 'extras' ? 'display:none;' : ''; ?>">
                <h2>Extras (Images & Prices)</h2>
                
                <!-- SPECIAL SETTINGS: ROOM BUNDLE -->
                <div class="card" style="padding:15px; background:#fff; margin-bottom:20px; border:1px solid #ccd0d4;">
                    <h3>Special: Room Bundle Price</h3>
                    <p>Price effectively applied when <strong>BOTH</strong> Bride and Groom rooms are selected.</p>
                    <label>Total Bundle Price (&euro;): </label>
                    <input type="text" name="wedding_extra_room_bundle_price" value="<?php echo esc_attr( get_option('wedding_extra_room_bundle_price', '215') ); ?>" placeholder="215" />
                    <p class="description">e.g. If 215, each room will cost 107.5 when both are selected.</p>
                </div>

                <?php foreach( $extra_structure as $extra_key => $group ): ?>
                    <details class="menu-config-accordion" open>
                        <summary><?php echo esc_html( $group['label'] ); ?></summary>
                        <div style="padding: 10px;">
                            <?php foreach( $group['items'] as $item_id => $item_data ): ?>
                                <div class="menu-config-item" style="display:block; background: #fdfdfd; padding: 20px; border:1px solid #ddd; margin-bottom: 15px; border-left: 4px solid #8d4d2d; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                    <div style="display:flex; justify-content:space-between; margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:10px;">
                                        <strong style="font-size:1.1em; color:#23282d;"><?php echo esc_html( $item_data['label'] ); ?></strong>
                                        <code style="color:#666; background:#f5f5f5; padding:2px 5px; border-radius:3px;"><?php echo esc_html($item_id); ?></code>
                                    </div>

                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                                        <!-- Left Column: Texts -->
                                        <div>
                                             <!-- Label Override -->
                                             <?php $label_val = isset( $saved_extra_settings[ $item_id ]['label'] ) ? $saved_extra_settings[ $item_id ]['label'] : ''; ?>
                                             <div style="margin-bottom:15px;">
                                                <label style="display:block; font-size:12px; font-weight:bold; margin-bottom:5px; color:#444;">Override Title:</label>
                                                <input type="text" name="wedding_extra_item_settings[<?php echo esc_attr( $item_id ); ?>][label]" value="<?php echo esc_attr( $label_val ); ?>" placeholder="<?php echo esc_attr($item_data['label']); ?>" style="width:100%;" />
                                             </div>
                                             
                                             <!-- Description Override -->
                                             <?php 
                                                 $desc_val = isset( $saved_extra_settings[ $item_id ]['description'] ) ? $saved_extra_settings[ $item_id ]['description'] : ''; 
                                                 $def_desc = isset($item_data['description']) ? $item_data['description'] : '';
                                             ?>
                                             <div style="margin-bottom:15px;">
                                                <label style="display:block; font-size:12px; font-weight:bold; margin-bottom:5px; color:#444;">Override Description:</label>
                                                 <textarea name="wedding_extra_item_settings[<?php echo esc_attr( $item_id ); ?>][description]" placeholder="<?php echo esc_attr($def_desc); ?>" style="width:100%; height:80px;"><?php echo esc_textarea( $desc_val ); ?></textarea>
                                             </div>
                                        </div>

                                        <!-- Right Column: Media & Price -->
                                        <div>
                                             <!-- Image -->
                                             <?php 
                                                $img_val = isset( $saved_extra_settings[ $item_id ]['image'] ) ? $saved_extra_settings[ $item_id ]['image'] : ''; 
                                                $preview_img = $img_val ? $img_val : (isset($item_data['image']['default']) ? $item_data['image']['default'] : '');
                                             ?>
                                             <div style="margin-bottom:15px;">
                                                 <label style="display:block; font-size:12px; font-weight:bold; margin-bottom:5px; color:#444;">Image:</label>
                                                 <div style="display:flex; gap:15px; align-items: flex-start;">
                                                     <!-- Preview Box -->
                                                     <div style="width:80px; height:80px; background:#eee; border:1px solid #ccc; background-size:cover; background-position:center; background-image:url('<?php echo esc_url($preview_img); ?>'); flex-shrink: 0; border-radius: 4px;"></div>
                                                     <div style="flex-grow:1;">
                                                         <input type="text" name="wedding_extra_item_settings[<?php echo esc_attr( $item_id ); ?>][image]" id="ext_<?php echo esc_attr( $item_id ); ?>" value="<?php echo esc_attr( $img_val ); ?>" placeholder="Default Image URL..." style="width:100%; margin-bottom:5px;" />
                                                         <button type="button" class="button button-secondary upload_image_button" data-target="#ext_<?php echo esc_attr( $item_id ); ?>">Select Image</button>
                                                     </div>
                                                 </div>
                                             </div>

                                             <!-- Price & Tax Row -->
                                             <?php 
                                                 $price_val = isset( $saved_extra_settings[ $item_id ]['price'] ) ? $saved_extra_settings[ $item_id ]['price'] : ''; 
                                                 $def_price = isset($item_data['price']) ? $item_data['price'] : '';
                                                 $tax_val = isset( $saved_extra_settings[ $item_id ]['tax'] ) ? $saved_extra_settings[ $item_id ]['tax'] : ''; 
                                             ?>
                                             <div style="display:flex; gap:15px; align-items:flex-end;">
                                                 <div style="flex:1;">
                                                    <label style="display:block; font-size:12px; font-weight:bold; margin-bottom:5px; color:#444;">Override Price (&euro;):</label>
                                                    <input type="text" name="wedding_extra_item_settings[<?php echo esc_attr( $item_id ); ?>][price]" value="<?php echo esc_attr( $price_val ); ?>" placeholder="<?php echo esc_attr($def_price); ?>" style="width:100%;" />
                                                 </div>
                                                 <div style="flex:1;">
                                                    <label style="display:block; font-size:12px; font-weight:bold; margin-bottom:5px; color:#444;">Tax (%):</label>
                                                    <input type="number" step="0.01" name="wedding_extra_item_settings[<?php echo esc_attr( $item_id ); ?>][tax]" value="<?php echo esc_attr( $tax_val ); ?>" placeholder="0" style="width:100%;" />
                                                 </div>
                                                 <div style="flex-shrink:0; margin-bottom:5px;">
                                                     <?php $extra_hidden = !empty( $saved_extra_settings[ $item_id ]['hide'] ); ?>
                                                     <label style="font-size:12px; display:flex; align-items:center; gap:5px; cursor:pointer; color:#b32d2e; font-weight:bold;">
                                                         <input type="checkbox" name="wedding_extra_item_settings[<?php echo esc_attr( $item_id ); ?>][hide]" value="1" <?php checked($extra_hidden); ?> />
                                                         Hide Item
                                                     </label>
                                                 </div>
                                             </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <!-- CUSTOM ADMIN-ADDED EXTRAS for this section -->
                            <div class="custom-extras-container" data-section="<?php echo esc_attr($extra_key); ?>">
                                <?php 
                                    $section_custom_items = isset($saved_extras_data[$extra_key]['items']) ? $saved_extras_data[$extra_key]['items'] : array();
                                    if ( !empty($section_custom_items) ) {
                                        foreach( $section_custom_items as $ci => $custom_item ) {
                                            wedding_render_extra_row( $extra_key, $ci, $custom_item );
                                        }
                                    }
                                ?>
                            </div>
                            <button type="button" class="button button-primary add-extra-row" data-section="<?php echo esc_attr($extra_key); ?>" style="margin-top:10px;">
                                + Add Custom Extra to "<?php echo esc_html($group['label']); ?>"
                            </button>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>

            <!-- TAB: PROVIDERS -->
            <div class="<?php echo $active_tab !== 'providers' ? 'hidden' : ''; ?>" style="<?php echo $active_tab !== 'providers' ? 'display:none;' : ''; ?>">
                <h2>Providers Configuration</h2>
                <p>Manage the list of providers displayed on the frontend. Add, edit, or remove providers as needed.</p>
                <p><strong>Note:</strong> Empty fields (like Website or Instagram) will simply not be displayed.</p>

                <?php foreach( $prov_structure as $cat_key => $group ): ?>
                    <details class="menu-config-accordion" open>
                        <summary><?php echo esc_html( $group['label'] ); ?></summary>
                        <div style="padding: 10px;" class="provider-category-container" data-cat="<?php echo esc_attr($cat_key); ?>">
                            
                            <!-- Items List -->
                            <div class="provider-items-list">
                                <?php 
                                if( ! empty($group['items']) ) {
                                    foreach( $group['items'] as $index => $item_data ) {
                                        wedding_render_provider_row( $cat_key, $index, $item_data );
                                    }
                                }
                                ?>
                            </div>

                            <!-- Add Button -->
                            <button type="button" class="button button-primary add-provider-btn" style="margin-top:10px;">+ Add Provider</button>
                        </div>
                    </details>
                <?php endforeach; ?>

                <!-- JS Template for New Row -->
                <script type="text/template" id="tmpl_provider_row">
                    <?php wedding_render_provider_row( 'CAT_PLACEHOLDER', 'INDEX_PLACEHOLDER', array() ); ?>
                </script>

                <!-- EXTRAS: Template for new custom extras -->
                <script type="text/template" id="tmpl_extra_row">
                    <?php wedding_render_extra_row( 'SECTION_PLACEHOLDER', 'INDEX_PLACEHOLDER', array() ); ?>
                </script>

                <script>
                jQuery(document).ready(function($){
                    // Add Provider Row
                    $('.add-provider-btn').on('click', function(){
                        var container = $(this).closest('.provider-category-container');
                        var list = container.find('.provider-items-list');
                        var catKey = container.data('cat');
                        var newIndex = list.children().length + 1000 + Math.floor(Math.random() * 1000); // Simple unique index gen (failsafe)

                        var template = $('#tmpl_provider_row').html();
                        var rowHtml = template.replace(/CAT_PLACEHOLDER/g, catKey).replace(/INDEX_PLACEHOLDER/g, newIndex);
                        
                        list.append(rowHtml);
                    });

                    // Remove Provider Row
                    $(document).on('click', '.remove-provider-row', function(){
                        if(confirm('Are you sure you want to remove this provider?')) {
                            $(this).closest('.provider-row').remove();
                        }
                    });

                    // Add Extra Row
                    $(document).on('click', '.add-extra-row', function(){
                        var section = $(this).data('section');
                        var container = $(this).siblings('.custom-extras-container');
                        var newIndex = container.children().length + 2000 + Math.floor(Math.random() * 1000);

                        var template = $('#tmpl_extra_row').html();
                        var rowHtml = template.replace(/SECTION_PLACEHOLDER/g, section).replace(/INDEX_PLACEHOLDER/g, newIndex);
                        
                        container.append(rowHtml);
                    });

                    // Remove Extra Row
                    $(document).on('click', '.remove-extra-row', function(){
                        if(confirm('Are you sure you want to remove this custom extra?')) {
                            $(this).closest('.extra-row').remove();
                        }
                    });

                    // Image Upload Logic for Rows (Provider + Extra)
                    $(document).on('click', '.upload_row_image', function(e) {
                        e.preventDefault();
                        var btn = $(this);
                        var wrapper = btn.closest('div'); // The div containing preview and input
                        var input = wrapper.find('.image-input-url');
                        var preview = wrapper.find('.image-preview-wrapper');

                        var row_uploader = wp.media({
                            title: 'Select Image',
                            button: { text: 'Use this Image' },
                            multiple: false
                        }).on('select', function() {
                            var attachment = row_uploader.state().get('selection').first().toJSON();
                            input.val(attachment.url);
                            preview.css('background-image', 'url(' + attachment.url + ')');
                        }).open();
                    });
                });
                </script>
            </div>

            <!-- TAB: NOTIFICATIONS -->
            <div class="<?php echo $active_tab !== 'notifications' ? 'hidden' : ''; ?>" style="<?php echo $active_tab !== 'notifications' ? 'display:none;' : ''; ?>">
                <h2>Admin Notification Settings</h2>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">Admin Notification Emails</th>
                        <td>
                            <textarea name="wedding_admin_notification_emails" rows="3" cols="50" class="large-text code"><?php echo esc_textarea( get_option('wedding_admin_notification_emails') ); ?></textarea>
                            <p class="description">Enter email addresses (one per line or comma-separated) to receive submission notifications and copies of reminders.</p>
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Incomplete Reminder Frequency (Days)</th>
                        <td>
                            <input type="number" name="wedding_incomplete_reminder_days" value="<?php echo esc_attr( get_option('wedding_incomplete_reminder_days', 0) ); ?>" class="small-text">
                            <p class="description">Send a reminder to clients with incom plete scripts every X days. Set to 0 to disable.</p>
                        </td>
                    </tr>
                </table>
            </div>

            <?php submit_button(); ?>
        </form>
    </div>
    <script>
    jQuery(document).ready(function($){
        console.log('Wedding Settings JS Loaded');
        // Delegate click for dynamic execution just in case, though structure is static here
        $(document).on('click', '.upload_image_button', function(e) {
            e.preventDefault();
            var targetInput = $(this).data('target');
            var custom_uploader = wp.media({
                title: 'Select Image',
                button: { text: 'Use this Image' },
                multiple: false
            }).on('select', function() {
                var attachment = custom_uploader.state().get('selection').first().toJSON();
                $(targetInput).val(attachment.url);
            }).open();
        });
    });
    </script>
    <?php
}

/**
 * 9. Notification Dashboard & Logic
 */
add_action('admin_menu', 'wedding_script_add_dashboard_page');
function wedding_script_add_dashboard_page() {
    add_submenu_page(
        'edit.php?post_type=wedding_script',
        'Notificacions',
        'Notificacions',
        'manage_options',
        'wedding-notifications',
        'render_wedding_dashboard_page'
    );
}

function render_wedding_dashboard_page() {
    // Handle Manual Send Action
    if ( isset($_POST['manual_send_notification']) && check_admin_referer('wedding_manual_notification') ) {
        $post_id = intval($_POST['post_id']);
        $type = sanitize_text_field($_POST['notif_type']);
        $result = send_wedding_email_notification($post_id, $type, true); // True = Force/Manual
        if($result) {
            echo '<div class="notice notice-success is-dismissible"><p>Notification sent successfully!</p></div>';
        } else {
            echo '<div class="notice notice-error is-dismissible"><p>Failed to send notification.</p></div>';
        }
    }

    // Pagination & Search
    $paged = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
    $posts_per_page = 20;

    $args = array(
        'post_type' => 'wedding_script',
        'posts_per_page' => $posts_per_page,
        'paged' => $paged,
        'post_status' => 'any',
        's' => $search
    );
    
    $query = new WP_Query($args);
    $scripts = $query->posts;

    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline">Wedding Notifications Dashboard</h1>
        <p>Overview of upcoming dates and notifications.</p>

        <!-- Search Box -->
        <form method="get">
            <input type="hidden" name="post_type" value="wedding_script" />
            <input type="hidden" name="page" value="wedding-notifications" />
            <?php if($search): ?><input type="hidden" name="s" value="<?php echo esc_attr($search); ?>" /><?php endif; ?>
            
            <p class="search-box">
                <label class="screen-reader-text" for="post-search-input">Search Clients:</label>
                <input type="search" id="post-search-input" name="s" value="<?php echo esc_attr($search); ?>">
                <input type="submit" id="search-submit" class="button" value="Search Clients">
            </p>
        </form>
        <div class="clear"></div>

        <!-- Pagination Top -->
        <div class="tablenav top">
            <?php 
            $big = 999999999;
            $pagination = paginate_links( array(
                'base' => add_query_arg( 'paged', '%#%' ),
                'format' => '',
                'current' => $paged,
                'total' => $query->max_num_pages
            ) );
            
            if ( $pagination ) {
                echo '<div class="tablenav-pages">' . $pagination . '</div>';
            }
            ?>
            <br class="clear">
        </div>

        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Wedding Date</th>
                    <th>Menu Test Date</th>
                    <th>Final Conf. Date</th>
                    <th>Status (Sent?)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($scripts):
                foreach($scripts as $p): 
                    $w_date = get_post_meta($p->ID, '_wedding_date', true);
                    $m_date = get_post_meta($p->ID, '_menu_test_date', true);
                    $c_date = get_post_meta($p->ID, '_final_confirmation_date', true);
                    
                    // Flags based on meta
                    $sent_test = get_post_meta($p->ID, '_notif_sent_test', true);
                    $sent_conf = get_post_meta($p->ID, '_notif_sent_conf', true);
                    $sent_1month = get_post_meta($p->ID, '_notif_sent_1month', true);
                    $sent_urgent = get_post_meta($p->ID, '_notif_sent_urgent', true);

                    // Calc Days Diff (Example for display)
                    if (!function_exists('w_days_diff_display')) {
                        function w_days_diff_display($date) {
                             if(!$date) return '-';
                             $d = strtotime($date);
                             $now = time();
                             $diff = ceil(($d - $now) / 60 / 60 / 24);
                             $color = $diff < 0 ? 'red' : ($diff < 30 ? 'orange' : 'green');
                             return '<span style="color:'.$color.'">' . $diff . ' days</span>';
                        }
                    }
                ?>
                <tr>
                    <td><strong><?php echo esc_html($p->post_title); ?></strong><br><small>ID: <?php echo $p->ID; ?></small></td>
                    <td><?php echo $w_date ? $w_date . ' <br><small>' . w_days_diff_display($w_date) . '</small>' : '<span style="color:#ccc;">Not set</span>'; ?></td>
                    <td><?php echo $m_date ? $m_date . ' <br><small>' . w_days_diff_display($m_date) . '</small>' : '<span style="color:#ccc;">Not set</span>'; ?></td>
                    <td><?php echo $c_date ? $c_date . ' <br><small>' . w_days_diff_display($c_date) . '</small>' : '<span style="color:#ccc;">Not set</span>'; ?></td>
                    <td>
                       <span title="Test Menu Reminder" style="font-size:1.5em; opacity:<?php echo $sent_test ? '1' : '0.1'; ?>">&#x1F4E7;</span>
                       <span title="Confirmation Reminder" style="font-size:1.5em; opacity:<?php echo $sent_conf ? '1' : '0.1'; ?>">✅</span>
                       <span title="1 Month Wedding" style="font-size:1.5em; opacity:<?php echo $sent_1month ? '1' : '0.1'; ?>">&#x1F4C5;</span>
                       <span title="Urgent (20 days)" style="font-size:1.5em; opacity:<?php echo $sent_urgent ? '1' : '0.1'; ?>">🚨</span>
                       <?php 
                           $last_inc = get_post_meta($p->ID, '_notif_last_incomplete_sent', true);
                           $status = get_post_meta($p->ID, '_status', true);
                           $show_inc = (get_option('wedding_incomplete_reminder_days', 0) > 0) && $status !== 'submitted';
                       ?>
                       <?php if($show_inc): ?>
                        <span title="Incomplete Reminder (Last: <?php echo $last_inc ? $last_inc : 'Never'; ?>)" style="font-size:1.5em; opacity:<?php echo $last_inc ? '1' : '0.1'; ?>">⏳</span>
                       <?php endif; ?>
                    </td>
                    <td>
                        <form method="post" style="display:flex; gap:5px; align-items:center;">
                            <?php wp_nonce_field('wedding_manual_notification'); ?>
                            <input type="hidden" name="post_id" value="<?php echo $p->ID; ?>">
                            <input type="hidden" name="manual_send_notification" value="1">
                            <select name="notif_type" style="max-width:100px;">
                                <option value="test_reminder">Tasting</option>
                                <option value="conf_reminder">Confirm.</option>
                                <option value="1month_reminder">1 Month</option>
                                <option value="urgent_reminder">Urgent</option>
                                <option value="incomplete_reminder">Incomplete</option>
                            </select>
                            <button type="submit" class="button button-small">Send</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; 
                else: ?>
                    <tr><td colspan="6">No clients found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination Bottom -->
        <div class="tablenav bottom">
            <?php 
            if ( $pagination ) {
                echo '<div class="tablenav-pages">' . $pagination . '</div>';
            }
            ?>
        </div>
    </div>
    <?php
}

// CRON JOB REGISTRATION
// Check if event scheduled, if not schedule it
add_action( 'init', 'wedding_schedule_cron' );
function wedding_schedule_cron() {
    if ( ! wp_next_scheduled( 'wedding_daily_reminder_hook' ) ) {
        wp_schedule_event( time(), 'daily', 'wedding_daily_reminder_hook' );
    }
}
add_action( 'wedding_daily_reminder_hook', 'wedding_process_notifications' );

function wedding_process_notifications() {
    $scripts = get_posts(array(
        'post_type' => 'wedding_script',
        'posts_per_page' => -1,
        'post_status' => 'any'
    ));

    $today = new DateTime();
    $today->setTime(0,0,0);

    foreach($scripts as $p) {
        $wedding_str = get_post_meta($p->ID, '_wedding_date', true);
        $menu_str = get_post_meta($p->ID, '_menu_test_date', true);
        $conf_str = get_post_meta($p->ID, '_final_confirmation_date', true);

        // 1. Menu Tasting Reminder (30 Days before)
        // "Notification 1 month before the tasting date"
        if ( $menu_str ) {
            try {
                $menuDate = new DateTime($menu_str);
                $menuDate->setTime(0,0,0);
                $diff = $today->diff($menuDate); // Interval
                $days = $diff->days; // Absolute days
                $inverted = $diff->invert; // 1 if negative (past)

                // Exact 30 days before (future)
                if ( !$inverted && $days == 30 && !get_post_meta($p->ID, '_notif_sent_test', true) ) {
                    send_wedding_email_notification($p->ID, 'test_reminder');
                }
            } catch (Exception $e) {}
        }

        // 2. Final Confirmation Reminder (5 Days before CONFIRMATION DATE)
        // "Notification 5 days before the final confirmation date."
        if ( $conf_str ) {
            try {
                $confDate = new DateTime($conf_str);
                $confDate->setTime(0,0,0);
                $diff = $today->diff($confDate);
                $days = $diff->days;
                $inverted = $diff->invert;

                if ( !$inverted && $days == 5 && !get_post_meta($p->ID, '_notif_sent_conf', true) ) {
                    send_wedding_email_notification($p->ID, 'conf_reminder');
                }
            } catch (Exception $e) {}
        }

        // 3. Wedding Reminders
        if ( $wedding_str ) {
            try {
                $wedDate = new DateTime($wedding_str);
                $wedDate->setTime(0,0,0);
                $diff = $today->diff($wedDate);
                $days = $diff->days;
                $inverted = $diff->invert;

                // 30 Days before Wedding
                // "Notification 30 days before the date of wedding."
                if ( !$inverted && $days == 30 && !get_post_meta($p->ID, '_notif_sent_1month', true) ) {
                    send_wedding_email_notification($p->ID, '1month_reminder');
                }

                // 20 Days before Wedding
                // "Notification of 20 days before... (because 15 days before need to be submitted)"
                if ( !$inverted && $days == 20 && !get_post_meta($p->ID, '_notif_sent_urgent', true) ) {
                    send_wedding_email_notification($p->ID, 'urgent_reminder');
                }
            } catch (Exception $e) {}
        }

        // 3.5 Menu Finalization Instruction (Triggered if today >= conf_date and not sent yet)
        if ( $conf_str ) {
            try {
                $confDate = new DateTime($conf_str);
                $confDate->setTime(0,0,0);
                
                // If today is same or after confirmation date
                if ( $today >= $confDate && !get_post_meta($p->ID, '_notif_sent_menu_final', true) && get_post_meta($p->ID, '_menu_locked', true) != '1' ) {
                    $sent = send_wedding_email_notification($p->ID, 'menu_finalization_instruction');
                    if ($sent) {
                        update_post_meta($p->ID, '_notif_sent_menu_final', 1);
                    }
                }
            } catch (Exception $e) {}
        }

        // 4. Incomplete Reminder
        $freq_days = (int)get_option('wedding_incomplete_reminder_days', 0);
        $status = get_post_meta($p->ID, '_status', true);
        
        if($freq_days > 0 && $status !== 'submitted') {
             $last_sent = get_post_meta($p->ID, '_notif_last_incomplete_sent', true);
             $should_send = false;
             
             if(!$last_sent) {
                 // Check if script created > freq_days ago to avoid immediate spam
                 $created_ts = strtotime($p->post_date);
                 if( (time() - $created_ts) > ($freq_days * 24 * 60 * 60) ) {
                     $should_send = true;
                 }
             } else {
                 $last_ts = strtotime($last_sent);
                 // Check if time passed > freq_days
                 if( (time() - $last_ts) >= ($freq_days * 24 * 60 * 60) ) {
                     $should_send = true;
                 }
             }

             if($should_send) {
                // If it's incomplete, send
                $sent = send_wedding_email_notification($p->ID, 'incomplete_reminder');
                if($sent) {
                    update_post_meta($p->ID, '_notif_last_incomplete_sent', current_time('mysql'));
                }
             }
        }
    }
}

function send_wedding_email_notification($post_id, $type, $is_manual = false) {
    if(!$post_id) return false;

    // Get Author Email
    $author_id = get_post_field( 'post_author', $post_id );
    $user_info = get_userdata($author_id);
    if(!$user_info) return false;
    
    $to = $user_info->user_email;

    // Get Admin Emails
    $raw_admin_emails = get_option('wedding_admin_notification_emails', '');
    $admin_emails = array();
    if($raw_admin_emails) {
        $parts = preg_split('/[,\n\r]+/', $raw_admin_emails);
        foreach($parts as $part) {
            $e = sanitize_email(trim($part));
            if(is_email($e)) $admin_emails[] = $e;
        }
    }

    $client_name = get_user_meta($author_id, 'wedding_title', true) ?: 'Client'; 
    $site_name = get_bloginfo('name');
    
    // Dates for context
    $menu_date = get_post_meta($post_id, '_menu_test_date', true);
    $final_date = get_post_meta($post_id, '_final_confirmation_date', true);
    $wedding_date = get_post_meta($post_id, '_wedding_date', true);

    $subject = '';
    $message = '';

    // HTML Template wrapper
    $header_html = "<html><body><div style='font-family:Arial,sans-serif; padding:20px; border:1px solid #eee;'>";
    $footer_html = "<p style='margin-top:20px; color:#888;'>Atentament,<br>$site_name</p></div></body></html>";

    switch ($type) {
        case 'test_reminder':
            $subject = "Recordatori: Tast de menú en 1 mes ($client_name)";
            $message = "Hola,<br><br>Et recordem que falten 30 dies per al teu tast de menú" . ($menu_date ? " ($menu_date)" : "") . ".<br>Si us plau, accedeix al teu espai i revisa la teva selecció per tenir-ho tot a punt.";
            break;
        case 'conf_reminder':
            $subject = "Recordatori: Confirmació Final en 5 dies ($client_name)";
            $message = "Hola,<br><br>Et recordem que falten 5 dies per a la data límit de confirmació final" . ($final_date ? " ($final_date)" : "") . ".<br>Si us plau, assegura't que tot està correcte i confirmat.";
            break;
        case '1month_reminder':
            $subject = "Recordatori: 1 mes per al casament ($client_name)";
            $message = "Hola,<br><br>Només falta 1 mes per al gran dia" . ($wedding_date ? " ($wedding_date)" : "") . "!<br>Recorda revisar tots els detalls finals.";
            break;
        case 'urgent_reminder':
            $subject = "URGENT: 20 dies per al casament - Enviar informació ($client_name)";
            $message = "Hola,<br><br>Falten 20 dies per al casament. Recorda que has d\'enviar tota la informació 15 dies abans (tens 5 dies més!).<br>Si us plau, finalitza les teves eleccions.";
            break;
        case 'submission_alert':
            // Emails go to ADMIN for this one mainly, but logic in handle_send_wedding_notification might handle this differently. 
            // We can treat this as "Notification when client submitted"
            $subject = "NOVA SUBMISSIÓ: $client_name ha finalitzat el script";
            $message = "El cleint $client_name ha marcat el seu script com a 'Finalitzat / Submitted'.<br>Pots revisar-ho al panell d\'administració.";
            // For submission alert, we send TO ADMINS, not client usually.
            // Override $to if this type
            $to = $admin_emails; // array? wp_mail handles array? Yes or comma string.
            $admin_emails = array(); // Clear BCC so we don't duplicate if TO is admin
            break;
        case 'client_submission_confirmation':
            $subject = "Confirmació de l'enviament del teu Wedding Script ($client_name)";
            $message = "Hola $client_name,<br><br>Hem rebut correctament tota la teva selecció pel casament. Moltes gràcies!<br><br>Ens posarem en contacte amb tu si necessitem cap aclariment.";
            break;
        case 'menu_finalization_instruction':
            $subject = "Recordatori: Finalitzar elecció del menú ($client_name)";
            $message = "Hola,<br><br>El termini de confirmació final ha arribat.<br>Si us plau, accedeix al teu espai i finalitza la selecció del menú pel dia del casament. Recorda que has de desseleccionar les opcions extres que vau triar pel tast de menú.<br><br>Ens falta la teva confirmació final per poder procedir.";
            break;
        case 'incomplete_reminder':
            $subject = "Recordatori: Wedding Script Pendent ($client_name)";
            $message = "Hola,<br><br>Hem detectat que el teu guió de casament encara no està finalitzat.<br>Si us plau, recorda anar omplint la informació necessària per tenir-ho tot a punt per al gran dia.<br><br>Si tens dubtes, contacta amb nosaltres.";
            break;
        default:
            return false;
    }

    $body = $header_html . $message . $footer_html;
    $headers = array('Content-Type: text/html; charset=UTF-8');
    
    if(!empty($admin_emails)) {
        $headers[] = 'Bcc: ' . implode(',', $admin_emails);
    }

    $sent = wp_mail( $to, $subject, $body, $headers );

    if ($sent) {
        if(!$is_manual && $type != 'submission_alert') {
            if($type == 'test_reminder') update_post_meta($post_id, '_notif_sent_test', 1);
            if($type == 'conf_reminder') update_post_meta($post_id, '_notif_sent_conf', 1);
            if($type == '1month_reminder') update_post_meta($post_id, '_notif_sent_1month', 1);
            if($type == 'urgent_reminder') update_post_meta($post_id, '_notif_sent_urgent', 1);
        }
        return true;
    }
    return false;
}

// Custom Menu Items Repeater JS
add_action('admin_footer', 'wedding_custom_menu_items_js');
function wedding_custom_menu_items_js() {
    ?>
    <script>
    jQuery(document).ready(function($) {
        // Add Custom Item
        $(document).on('click', '.add-custom-item-btn', function() {
            var wrapper = $(this).closest('.custom-menu-items-wrapper');
            var menuKey = wrapper.data('menu');
            var sectionKey = wrapper.data('section');
            var list = wrapper.find('.custom-items-list');
            var uniqueId = 'custom_' + Date.now();
            
            var html = `
                <div class="menu-config-item custom-item" style="flex-wrap:wrap; background: #f0f6fc; padding: 10px; border-bottom:1px solid #cce5ff; border-radius: 4px; margin-bottom: 10px;">
                    <div style="width:100%; display:flex; justify-content:space-between; margin-bottom:5px;">
                        <strong>New Custom Item</strong>
                        <button type="button" class="button button-link-delete remove-custom-item" style="color: #b32d2e; text-decoration: none;">&times; Remove</button>
                    </div>
                    <div style="width: 48%;">
                        <label style="display:block; font-size:12px;">Label:</label>
                        <input type="text" name="wedding_menu_custom_items[${menuKey}][${sectionKey}][${uniqueId}][label]" value="" style="width:100%;" required placeholder="Item Name" />
                    </div>
                    <div style="width: 20%;">
                        <label style="display:block; font-size:12px;">Price (€):</label>
                        <input type="text" name="wedding_menu_custom_items[${menuKey}][${sectionKey}][${uniqueId}][price]" value="" style="width:100%;" placeholder="0.00" />
                    </div>
                    <div style="width: 100%; margin-top:5px;">
                        <label style="display:block; font-size:12px;">Image (Optional):</label>
                        <div style="display:flex; gap:5px;">
                             <input type="text" name="wedding_menu_custom_items[${menuKey}][${sectionKey}][${uniqueId}][image]" value="" style="flex-grow:1;" class="custom-img-input" id="img_${uniqueId}" />
                             <button type="button" class="button button-secondary upload_custom_image_btn" data-target="#img_${uniqueId}">Upload</button>
                        </div>
                    </div>
                </div>
            `;
            
            list.append(html);
        });

        // Remove Custom Item
        $(document).on('click', '.remove-custom-item', function() {
            if(confirm('Are you sure you want to remove this item?')) {
                $(this).closest('.custom-item').remove();
            }
        });

        // Upload custom image
        $(document).on('click', '.upload_custom_image_btn', function(e) {
            e.preventDefault();
            var button = $(this);
            var targetId = button.data('target'); // e.g. #img_custom_12345
            // If target empty, find sibling input
            var targetInput = targetId ? $(targetId) : button.prev('input');

            var custom_uploader = wp.media({
                title: 'Select Image',
                button: { text: 'Use this image' },
                multiple: false
            }).on('select', function() {
                var attachment = custom_uploader.state().get('selection').first().toJSON();
                targetInput.val(attachment.url);
            }).open();
        });
    });
    </script>
    <?php
}

/**
 * 7.9 Helper: Calculate Menu Confirmation Date (15 days before wedding)
 */
function wedding_calculate_confirmation_date( $wedding_date ) {
    if ( ! $wedding_date ) return '';
    
    try {
        $date = new DateTime( $wedding_date );
        $date->modify( '-15 days' );
        return $date->format( 'Y-m-d' );
    } catch ( Exception $e ) {
        return '';
    }
}

/**
 * 8. User Creation Sync
 */
add_action( 'user_new_form', 'wedding_add_user_fields' );
function wedding_add_user_fields( $type ) {
    ?>
    <h3>Wedding Details</h3>
    <table class="form-table">
        <tr>
            <th><label for="wedding_date">Wedding Date</label></th>
            <td><input type="date" name="wedding_date" id="wedding_date" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="menu_test_date">Menu Tasting Date</label></th>
            <td><input type="date" name="menu_test_date" id="menu_test_date" class="regular-text" /></td>
        </tr>
    </table>
    <?php
}

add_action( 'user_register', 'wedding_save_user_fields_and_create_script' );
function wedding_save_user_fields_and_create_script( $user_id ) {
    $wedding_date = !empty($_POST['wedding_date']) ? sanitize_text_field($_POST['wedding_date']) : '';
    $menu_test_date = !empty($_POST['menu_test_date']) ? sanitize_text_field($_POST['menu_test_date']) : '';

    // Save User Meta
    if($wedding_date) update_user_meta($user_id, 'wedding_date', $wedding_date);
    
    // Create Script Post
    $user_info = get_userdata($user_id);
    $post_title = 'Usuaris - ' . $user_info->display_name;

    $post_id = wp_insert_post(array(
        'post_title' => $post_title,
        'post_status' => 'publish',
        'post_type' => 'wedding_script',
        'post_author' => $user_id
    ));

    if($post_id && !is_wp_error($post_id)) {
        $final_conf_date = wedding_calculate_confirmation_date($wedding_date);

        // Save Post Meta
        update_post_meta($post_id, '_wedding_date', $wedding_date);
        update_post_meta($post_id, '_menu_test_date', $menu_test_date);
        update_post_meta($post_id, '_final_confirmation_date', $final_conf_date);

        // Init JSON Blob
        $data = array(
            'weddingDate' => array('value' => $wedding_date),
            'menuTestDate' => array('value' => $menu_test_date),
            'finalConfirmationDate' => array('value' => $final_conf_date)
        );
        update_post_meta($post_id, '_wedding_script_data', wp_slash(json_encode($data)));
    }
}

/**
 * Include PDF Logic
 */
require_once dirname( __FILE__ ) . '/wedding-script-pdf.php';
require_once dirname( __FILE__ ) . '/wedding-script-menu-pdf.php';
