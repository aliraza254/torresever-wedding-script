<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Menu PDF Generator
 * Generates a PDF containing only the selected menu options.
 * Uses the same Dompdf design as the main wedding summary PDF.
 */

add_action( 'wp_ajax_download_wedding_menu_pdf', 'handle_download_wedding_menu_pdf' );

function handle_download_wedding_menu_pdf() {
    check_ajax_referer( 'wedding_script_nonce', 'nonce' );

    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    if ( ! $post_id ) {
        wp_send_json_error( array( 'message' => 'Invalid post ID' ) );
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        if ( get_post_field( 'post_author', $post_id ) != get_current_user_id() && ! current_user_can('manage_options') ) {
            wp_send_json_error( array( 'message' => 'Access denied' ) );
        }
    }

    // Increase resources for DOMPDF
    ini_set('memory_limit', '512M');
    set_time_limit(300);

    if ( ! class_exists( '\Dompdf\Dompdf' ) ) {
        wp_send_json_error( array( 'message' => 'DOMPDF library not found. Run composer require dompdf/dompdf.' ) );
    }

    // Get menu summary HTML
    $menu_html = wedding_get_menu_summary_html( $post_id );

    // Background Image Base64 (Using PNG for maximum DOMPDF compatibility)
    $bg_path = get_stylesheet_directory() . '/assets/images/IMATGE-PAGINA-INICIAL.png';
    $bg_base64 = '';
    if ( file_exists($bg_path) ) {
        $bg_data = file_get_contents($bg_path);
        $bg_base64 = 'data:image/png;base64,' . base64_encode($bg_data);
    }

    // Get couple name for filename
    $post   = get_post( $post_id );
    $author = get_userdata( $post->post_author );
    $couple = $author ? sanitize_file_name( $author->display_name ) : 'Client';

    // Build full HTML document with same premium styling as main PDF
    $full_html = '<!DOCTYPE html>
    <html lang="ca">
    <head>
        <meta charset="UTF-8">
        <style>
            @page { margin: 0; }
            body {
                font-family: DejaVu Sans, sans-serif;
                font-size: 11px;
                color: #333;
                line-height: 1.6;
                margin: 0;
                padding: 0;
            }
            #bg {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: -1000;
            }
            #bg img {
                width: 100%;
                height: 100%;
            }
            
            /* ===== COVER PAGE ===== */
            .cover-page {
                width: 100%;
                height: 100%;
                display: block;
                page-break-after: always;
            }
            .cover-photo-fullpage {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: -500;
            }
            .cover-photo-fullpage img {
                width: 100%;
                height: 100%;
            }
            .cover-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: -400;
                background: rgba(0,0,0,0.42);
            }
            .cover-center-block {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 10;
                padding-top: 220px;
                text-align: center;
            }
            .cover-venue-label {
                font-size: 7.5px;
                color: rgba(255,255,255,0.80);
                letter-spacing: 3.5px;
                text-transform: uppercase;
                margin-bottom: 14px;
            }
            .cover-date-line {
                display: table;
                margin: 0 auto 18px auto;
                border-collapse: separate;
                border-spacing: 0;
            }
            .cover-date-line-cell {
                display: table-cell;
                vertical-align: middle;
            }
            .cover-date-line-rule {
                width: 50px;
                height: 1px;
                background: rgba(255,255,255,0.60);
                display: inline-block;
                vertical-align: middle;
            }
            .cover-date-line-text {
                font-size: 11px;
                color: rgba(255,255,255,0.90);
                letter-spacing: 2.5px;
                padding: 0 10px;
            }
            .cover-border-box {
                border: 1.5px solid rgba(255,255,255,0.70);
                margin: 0 auto;
                width: 78%;
                padding: 20px 24px 22px 24px;
                text-align: center;
            }
            .cover-name-1 {
                font-size: 40px;
                color: #ffffff;
                letter-spacing: 9px;
                text-transform: uppercase;
                font-weight: bold;
                line-height: 1.1;
            }
            .cover-ampersand-row {
                display: table;
                width: 100%;
                margin: 8px 0;
            }
            .cover-ampersand-rule-cell {
                display: table-cell;
                vertical-align: middle;
                width: 45%;
            }
            .cover-ampersand-rule {
                height: 1px;
                background: rgba(255,255,255,0.55);
                width: 100%;
                display: block;
            }
            .cover-ampersand-text-cell {
                display: table-cell;
                vertical-align: middle;
                white-space: nowrap;
                padding: 0 14px;
                font-size: 18px;
                color: rgba(255,255,255,0.85);
                font-style: italic;
                width: 10%;
            }
            .cover-name-2 {
                font-size: 40px;
                color: #ffffff;
                letter-spacing: 9px;
                text-transform: uppercase;
                font-weight: bold;
                line-height: 1.1;
            }

            .content-wrapper {
                padding: 25mm 20mm 20mm 20mm;
            }
            /* Section */
            .pdf-section {
                margin-top: 15px;
                page-break-inside: avoid;
                background-color: rgba(255, 255, 255, 0.88);
                border-radius: 6px;
                padding: 12px 15px;
                padding-top: 50px;
            }
            .pdf-section .section-title {
                font-size: 14px;
                color: #8d4d2d;
                margin: 0 0 10px 0;
                padding-bottom: 5px;
                border-bottom: 2px solid #8d4d2d;
                letter-spacing: 1px;
                text-transform: uppercase;
                font-weight: bold;
            }
            /* Data Layout */
            .tile-container {
                display: table;
                width: 100%;
            }
            .data-tile {
                display: table-row;
            }
            .data-tile .tile-label {
                display: table-cell;
                width: 40%;
                color: #555;
                font-weight: bold;
                font-size: 10.5px;
                padding-right: 10px;
                padding-bottom: 6px;
                vertical-align: top;
            }
            .data-tile .tile-value {
                display: table-cell;
                width: 60%;
                font-size: 11.5px;
                color: #111;
                padding-bottom: 6px;
                vertical-align: top;
            }
            /* Menu Items Table */
            .menu-table {
                width: 100%;
                border-collapse: collapse;
            }
            .menu-table td {
                vertical-align: top;
                padding-bottom: 4px;
            }
            .menu-check {
                width: 20px;
                color: #8d4d2d;
                font-weight: bold;
                font-size: 11px;
            }
            .menu-text {
                font-size: 11.5px;
                color: #111;
            }
            /* Menu Items List */
            .menu-items-list {
                margin: 5px 0;
                padding-left: 15px;
            }
            .menu-items-list li {
                margin-bottom: 3px;
                font-size: 11px;
            }
            .extra-price {
                color: #8d4d2d;
                font-weight: bold;
                font-size: 10px;
            }
            /* Footer */
            .pdf-footer {
                margin-top: 30px;
                text-align: center;
                font-size: 10px;
                color: #555;
                background-color: rgba(255,255,255,0.7);
                padding: 10px;
                border-radius: 4px;
            }
        </style>
    </head>
    <body style="background-color: #fcfcfc;">
        <div id="bg">
            ' . ( $bg_base64 ? '<img src="' . $bg_base64 . '" alt="">' : '' ) . '
        </div>
        ' . $menu_html . '
    </body>
    </html>';

    // Generate PDF
    $dompdf = new \Dompdf\Dompdf( array(
        'isRemoteEnabled'      => true,
        'defaultFont'          => 'DejaVu Sans',
        'isHtml5ParserEnabled' => true,
    ) );
    $dompdf->loadHtml( $full_html, 'UTF-8' );
    $dompdf->setPaper( 'A4', 'portrait' );
    $dompdf->render();

    // Get output once
    $pdf_output = $dompdf->output();

    // Stream PDF
    $filename = 'Torre_Sever_Menu_' . $couple . '.pdf';

    // Clear any output buffers
    while ( ob_get_level() ) {
        ob_end_clean();
    }

    header( 'Content-Type: application/pdf' );
    header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
    header( 'Content-Length: ' . strlen( $pdf_output ) );
    header( 'Cache-Control: private, max-age=0, must-revalidate' );

    echo $pdf_output;
    exit;
}

/**
 * Generate the HTML content for the Menu PDF.
 * Shows only selected menu items grouped by section.
 */
function wedding_get_menu_summary_html( $post_id ) {
    $data_json = get_post_meta( $post_id, '_wedding_script_data', true );
    $data = json_decode( $data_json, true );
    if ( ! is_array($data) ) return '<p>No hi ha dades de menú disponibles.</p>';

    // Get menu structure config
    if ( ! function_exists('wedding_get_menu_structure') ) {
        return '<p>Error: Menu structure not available.</p>';
    }
    $menu_structure = wedding_get_menu_structure();

    // Cover page data — fetched from user meta
    $post_obj  = get_post( $post_id );
    $author_id = $post_obj ? $post_obj->post_author : 0;

    $wedding_title_meta = get_user_meta( $author_id, 'wedding_title', true );
    $wedding_text_meta  = get_user_meta( $author_id, 'wedding_text',  true );
    $wedding_image_meta = get_user_meta( $author_id, 'wedding_image', true );

    // Couple name display logic
    $bride_name = isset($data['brideName']['value']) ? $data['brideName']['value'] : '';
    $groom_name = isset($data['groomName']['value']) ? $data['groomName']['value'] : '';
    
    $author = get_userdata( $author_id );
    $default_couple = $author ? $author->display_name : ($bride_name . ' & ' . $groom_name);
    $couple_display = $wedding_title_meta ?: $default_couple;
    $tagline        = $wedding_text_meta  ?: 'Que comenci la festa';

    // Date: stored YYYY-MM-DD → display as Day / Month / Year
    $raw_date   = isset($data['weddingDate']['value']) ? $data['weddingDate']['value'] : '';
    $date_parts = $raw_date ? explode('-', $raw_date) : array();
    $date_day   = isset($date_parts[2]) ? $date_parts[2] : '--';
    $date_month = isset($date_parts[1]) ? $date_parts[1] : '--';
    $date_year  = isset($date_parts[0]) ? $date_parts[0] : '----';

    $photo_url = $wedding_image_meta ?: '';
    
    // Resolve local path for cover photo or fallback
    $cover_photo_path = '';
    $default_cover = get_stylesheet_directory() . '/assets/images/pdf-cover.jpg';

    if ( ! empty($photo_url) ) {
        $upload_dir = wp_upload_dir();
        $potential_path = str_replace( $upload_dir['baseurl'], $upload_dir['basedir'], $photo_url );
        if ( file_exists( $potential_path ) ) {
            $cover_photo_path = $potential_path;
        }
    }

    if ( empty($cover_photo_path) && file_exists( $default_cover ) ) {
        $cover_photo_path = $default_cover;
    }

    // Convert cover photo to Base64 (Using Base64 for maximum reliability in DOMPDF)
    $cover_base64 = '';
    if ( ! empty($cover_photo_path) && file_exists($cover_photo_path) ) {
        $img_data = file_get_contents($cover_photo_path);
        $ext = strtolower(pathinfo($cover_photo_path, PATHINFO_EXTENSION));
        $mimes = [
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'webp' => 'image/webp'
        ];
        $mime = isset($mimes[$ext]) ? $mimes[$ext] : 'image/jpeg';
        $cover_base64 = 'data:' . $mime . ';base64,' . base64_encode($img_data);
    }

    // Split couple name into two parts
    $name_parts = explode(' & ', $couple_display, 2);
    $name_left  = isset($name_parts[0]) ? trim($name_parts[0]) : $couple_display;
    $name_right = isset($name_parts[1]) ? trim($name_parts[1]) : '';

    if ( count($name_parts) < 2 ) {
        $name_parts_cat = explode(' i ', $couple_display, 2);
        if ( count($name_parts_cat) === 2 ) {
            $name_left  = trim($name_parts_cat[0]);
            $name_right = trim($name_parts_cat[1]);
        }
    }

    // Determine which menu type is selected
    $selected_menu_type = null;
    $menu_types = array('gourmet', 'essencia', 'showcooking');
    
    if (isset($data['menuTypeRadio[]'])) {
        $menu_val = $data['menuTypeRadio[]'];
        if (is_array($menu_val) && isset($menu_val['value'])) {
            $val = $menu_val['value'];
            $selected_menu_type = is_array($val) ? reset($val) : $val;
        }
    }

    if (!$selected_menu_type) {
        foreach ($menu_types as $mt) {
            if (isset($data['menu-' . $mt . '-radio']) && !empty($data['menu-' . $mt . '-radio']['checked'])) {
                $selected_menu_type = $mt;
                break;
            }
        }
    }

    if (!$selected_menu_type || !isset($menu_structure[$selected_menu_type])) {
        return '<p>No s\'ha seleccionat cap menú.</p>';
    }

    $selected_menu = $menu_structure[$selected_menu_type];
    $menu_label = $selected_menu['label'];

    // Helper to get value from data
    $v = function($key) use ($data) {
        if (!isset($data[$key])) return '---';
        $val = isset($data[$key]['value']) ? $data[$key]['value'] : $data[$key];
        if (is_array($val)) return implode(', ', $val);
        return $val;
    };

    // Build Premium Cover Page
    $html = '
    <div class="cover-page">
      ' . ( $cover_base64 ? '
      <div class="cover-photo-fullpage">
        <img src="' . $cover_base64 . '" alt="">
      </div>
      <div class="cover-overlay"></div>' : '' ) . '

      <div class="cover-center-block">
        <div class="cover-venue-label">Torre Sever &mdash; Menú del Casament</div>

        ' . ( $raw_date ? '
        <div class="cover-date-line">
          <div class="cover-date-line-cell"><span class="cover-date-line-rule"></span></div>
          <div class="cover-date-line-cell cover-date-line-text">
            ' . esc_html($date_day) . ' &bull; ' . esc_html($date_month) . ' &bull; ' . esc_html($date_year) . '
          </div>
          <div class="cover-date-line-cell"><span class="cover-date-line-rule"></span></div>
        </div>' : '' ) . '

        <div class="cover-border-box">
          <div class="cover-name-1">' . esc_html($name_left) . '</div>
          <div class="cover-ampersand-row">
            <div class="cover-ampersand-rule-cell"><span class="cover-ampersand-rule"></span></div>
            <div class="cover-ampersand-text-cell">&amp;</div>
            <div class="cover-ampersand-rule-cell"><span class="cover-ampersand-rule"></span></div>
          </div>
          <div class="cover-name-2">' . esc_html($name_right ?: $menu_label) . '</div>
        </div>
      </div>
    </div>
    <div class="content-wrapper">';

    // 1. INFO SECTION — Guest counts + menu type
    $adults_val = ($v('guests_adults') !== '---' && !empty($v('guests_adults'))) ? $v('guests_adults') : $v('weddingAdults');
    $children_val = ($v('guests_children') !== '---' && !empty($v('guests_children'))) ? $v('guests_children') : $v('weddingChildren');
    if ($adults_val === '---' || empty($adults_val)) $adults_val = '0';
    if ($children_val === '---' || empty($children_val)) $children_val = '0';

    $html .= '
    <div class="pdf-section">
        <div class="section-title">INFORMACIÓ DEL MENÚ</div>
        <div class="tile-container">
            <div class="data-tile"><span class="tile-label">Tipus de Menú</span><span class="tile-value"><strong>' . esc_html($menu_label) . '</strong></span></div>
            <div class="data-tile"><span class="tile-label">Adults</span><span class="tile-value">' . esc_html($adults_val) . '</span></div>
            <div class="data-tile"><span class="tile-label">Nens</span><span class="tile-value">' . esc_html($children_val) . '</span></div>';

    // Staff counts if available
    $staff_recommended = get_post_meta( $post_id, '_wedding_staff_recommended', true );
    if (!empty($staff_recommended)) {
        $html .= '<div class="data-tile"><span class="tile-label">Personal Recomanat</span><span class="tile-value">' . esc_html($staff_recommended) . '</span></div>';
    }
    if (isset($data['guests_staff_external'])) {
        $html .= '<div class="data-tile"><span class="tile-label">Personal Extern</span><span class="tile-value">' . esc_html($v('guests_staff_external')) . '</span></div>';
    }
    if (isset($data['guests_staff'])) {
        $html .= '<div class="data-tile"><span class="tile-label">Personal Total (A pagar)</span><span class="tile-value">' . esc_html($v('guests_staff')) . '</span></div>';
    }

    $html .= '
        </div>
    </div>';

    // 2. MENU SECTIONS — Iterate through each section and show selected items
    $section_idx = 1;
    foreach ($selected_menu['sections'] as $sec_key => $section) {
        $section_label = $section['label'];
        $section_items = isset($section['items']) ? $section['items'] : array();
        
        // Collect selected items in this section
        $selected_items = array();
        foreach ($section_items as $item_id => $item_config) {
            // Check if this item is selected in saved data
            $item_label = is_array($item_config) ? $item_config['label'] : $item_config;
            $extra_price = (is_array($item_config) && isset($item_config['extra_price'])) ? $item_config['extra_price'] : 0;
            $price_suffix = (is_array($item_config) && isset($item_config['price_suffix'])) ? $item_config['price_suffix'] : '';
            
            // Check various data formats for selection
            $is_selected = false;
            
            // Format 1: Direct checkbox data[item_id] = {checked: true}
            if (isset($data[$item_id]) && !empty($data[$item_id]['checked'])) {
                $is_selected = true;
            }
            
            // Format 2: Group array data[menuType][section][] contains item_id
            $group_key = $selected_menu_type . '[' . $sec_key . '][]';
            if (isset($data[$group_key])) {
                $group_val = isset($data[$group_key]['value']) ? $data[$group_key]['value'] : array();
                if (!is_array($group_val)) $group_val = array($group_val);
                if (in_array($item_id, $group_val)) {
                    $is_selected = true;
                }
            }
            
            // Format 3: Nested key like data[gourmet-peix-vieira] = {checked: true, value: "on"}
            // Already covered by Format 1
            
            if ($is_selected) {
                $entry = array('label' => $item_label);
                if ($extra_price > 0) {
                    $entry['extra_price'] = $extra_price;
                    $entry['price_suffix'] = $price_suffix;
                }
                $selected_items[] = $entry;
            }
        }
        
        // Skip sections with no selections
        if (empty($selected_items)) continue;
        
        $html .= '
        <div class="pdf-section">
            <div class="section-title">' . $section_idx . '. ' . mb_strtoupper(esc_html($section_label)) . '</div>
            <table class="menu-table">';
        
        foreach ($selected_items as $sel_item) {
            $display_val = esc_html($sel_item['label']);
            if (!empty($sel_item['extra_price'])) {
                $display_val .= ' <span class="extra-price">(+' . $sel_item['extra_price'] . $sel_item['price_suffix'] . ')</span>';
            }
            $html .= '
                <tr>
                    <td class="menu-check">✓</td>
                    <td class="menu-text">' . $display_val . '</td>
                </tr>';
        }
        
        $html .= '
            </table>
        </div>';
        
        $section_idx++;
    }

    // Footer
    $html .= '
    <div class="pdf-footer">
        Torre Sever — Menú del Casament<br>
        Generat el ' . date('d/m/Y') . '
    </div>';

    $html .= '</div>'; // Close content-wrapper

    return $html;
}
