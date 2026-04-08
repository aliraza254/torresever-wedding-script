<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * 20. AJAX: Get Wedding Summary HTML (for PDF)
 */
add_action( 'wp_ajax_get_wedding_summary_html', 'handle_get_wedding_summary_html' );

function handle_get_wedding_summary_html() {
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

    $html = wedding_get_script_summary_html($post_id);
    wp_send_json_success( array( 'html' => $html ) );
}

/**
 * 20.5 AJAX: Download Wedding PDF (DOMPDF)
 */
add_action( 'wp_ajax_download_wedding_pdf', 'handle_download_wedding_pdf' );

function handle_download_wedding_pdf() {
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

    // Get summary HTML
    $summary_html = wedding_get_script_summary_html( $post_id );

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

    // Build full HTML document with premium styling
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
            /* Full-page couple photo — sits above the watercolor bg, below the text overlay */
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
            /* Dark gradient overlay so white text is readable */
            .cover-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: -400;
                background: rgba(0,0,0,0.42);
            }
            /* Centered text block — fixed, vertically centered */
            .cover-center-block {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 10;
                /* DOMPDF: use padding-top to push to ~center */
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
            /* Date line: ——— 05 • 06 • 2026 ——— */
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
            /* Outer border box */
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
            /* Ampersand row with rules */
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
            .alert-ts {
                margin-top: 10px;
                padding: 10px;
                background-color: rgba(255, 243, 205, 0.9);
                border-left: 4px solid #ffeeba;
                color: #856404;
                font-size: 11px;
                display: block;
                width: 100%;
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
        ' . $summary_html . '
    </body>
    </html>';

    // Generate PDF
    $dompdf = new \Dompdf\Dompdf( array(
        'isRemoteEnabled'    => true,
        'defaultFont'        => 'DejaVu Sans',
        'isHtml5ParserEnabled' => true,
    ) );
    $dompdf->loadHtml( $full_html, 'UTF-8' );
    $dompdf->setPaper( 'A4', 'portrait' );
    $dompdf->render();

    // Get output once
    $pdf_output = $dompdf->output();

    // Stream PDF
    $filename = 'Torre_Sever_Resum_' . $couple . '.pdf';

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

function wedding_get_script_summary_html( $post_id ) {
    $data_json = get_post_meta( $post_id, '_wedding_script_data', true );
    $data = json_decode( $data_json, true );
    if ( ! is_array($data) ) return '<p>No hi ha dades disponibles.</p>';

    // Cover page data — fetched from user meta
    $post_obj  = get_post( $post_id );
    $author_id = $post_obj ? $post_obj->post_author : 0;

    $wedding_title_meta = get_user_meta( $author_id, 'wedding_title', true );
    $wedding_text_meta  = get_user_meta( $author_id, 'wedding_text',  true );
    $wedding_image_meta = get_user_meta( $author_id, 'wedding_image', true );

    $bride_name     = isset($data['brideName']['value']) ? $data['brideName']['value'] : '';
    $groom_name     = isset($data['groomName']['value']) ? $data['groomName']['value'] : '';
    $couple_display = $wedding_title_meta ?: ($bride_name . ' & ' . $groom_name);
    $tagline        = $wedding_text_meta  ?: 'Que comenci la festa';

    // Date: stored YYYY-MM-DD → display as Day / Month / Year boxes
    $raw_date   = isset($data['weddingDate']['value']) ? $data['weddingDate']['value'] : '';
    $date_parts = $raw_date ? explode('-', $raw_date) : array();
    $date_day   = isset($date_parts[2]) ? $date_parts[2] : '--';
    $date_month = isset($date_parts[1]) ? $date_parts[1] : '--';
    $date_year  = isset($date_parts[0]) ? $date_parts[0] : '----';
    $date_str   = $raw_date ? ($date_day . '/' . $date_month . '/' . $date_year) : '';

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

    // Staff Recommended isn't in main JSON array, it's a separate meta field 
    $staff_recommended = get_post_meta( $post_id, '_wedding_staff_recommended', true );
    if ( ! empty($staff_recommended) ) {
        $data['guests_staff_recommended'] = array('value' => $staff_recommended);
    }

    // Auto-heal from previous JS bug where input ID was used instead of Name for radios
    $radio_legacy_mappings = [
        'roomsRented' => ['roomsYes', 'roomsNo'],
        'groomReceivingGuests' => ['groomReceivingYes', 'groomReceivingNo'],
        'busService' => ['busServiceYes', 'busServiceNo'],
        'welcomeSign' => ['welcomeSignYes', 'welcomeSignNo'],
        'welcomeSignLang' => ['welcomeSignCat', 'welcomeSignEsp'],
        'ceremonyAtVenue' => ['ceremonyYes', 'ceremonyNo'],
        'readVows' => ['readVowsYes', 'readVowsNo'],
        'minutesPersonalized' => ['minutesCustomYes', 'minutesCustomNo'],
        'tableNumbersType' => ['tableNumbersTS', 'tableNumbersOwn'],
        'guestDetailsToggle' => ['guestDetailsYes', 'guestDetailsNo'],
        'discoSnacks' => ['discoSnacksYes', 'discoSnacksNo'],
        'discoHours' => ['disco2h', 'disco3h', 'disco4h'] // Just in case
    ];

    foreach ($radio_legacy_mappings as $correct_key => $bad_keys) {
        if (!isset($data[$correct_key])) {
            foreach ($bad_keys as $bad) {
                if (isset($data[$bad]) && isset($data[$bad]['checked'])) {
                    $data[$correct_key] = $data[$bad];
                    break;
                }
            }
        }
    }

    // Build value label map from all configs (sync with admin display logic)
    $val_labels = array('yes' => 'Sí', 'no' => 'No');
    
    // Extras labels
    $extras_config = function_exists('wedding_get_extra_structure') ? wedding_get_extra_structure() : [];
    foreach ($extras_config as $sec) {
        if (!empty($sec['items'])) {
            foreach ($sec['items'] as $ikey => $item) {
                if (!empty($item['input_value'])) $val_labels[$item['input_value']] = $item['label'];
                $val_labels[$ikey] = $item['label'];
            }
        }
    }

    // Decoration labels
    $deco_config = function_exists('wedding_get_dynamic_decoration') ? wedding_get_dynamic_decoration() : ['sections' => []];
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
    $providers_config = function_exists('wedding_get_providers_structure') ? wedding_get_providers_structure() : [];
    foreach ($providers_config as $pcat) {
        if (!empty($pcat['items'])) {
            foreach ($pcat['items'] as $pitem) {
                if (!empty($pitem['id'])) $val_labels[$pitem['id']] = $pitem['title'];
            }
        }
    }

    // Simple helper for translations
    $t = function($val) use ($val_labels) {
        if (isset($val_labels[$val])) return $val_labels[$val];
        if ($val === 'yes' || $val === true || $val === '1' || $val === 1) return 'Sí';
        if ($val === 'no' || $val === false || $val === '0' || $val === 0) return 'NO';
        if ($val === 'our') return 'Nostre Proveïdor';
        if ($val === 'external') return 'Proveïdor Extern';
        if ($val === 'none') return 'No és necessari';
        if ($val === 'interior' || $val === 'internal') return 'INTERIOR';
        if ($val === 'exterior') return 'EXTERIOR';
        if ($val === 'real') return 'Real';
        if ($val === 'fictitious') return 'Fictici';
        if ($val === 'golden') return 'Números daurats';
        if ($val === 'own') return 'Porten ells';
        if ($val === 'torre-sever') return 'Torre Sever';
        if ($val === 'catalan' || $val === 'catala') return 'Català';
        if ($val === 'spanish' || $val === 'castella') return 'Castellà';
        if ($val === 'catifa') return 'Des de la catifa';
        if ($val === 'bench' || $val === 'banc') return 'Des del banc';
        if ($val === 'ampersand') return 'Amb &';
        if ($val === 'i') return 'Amb "i"';
        if ($val === 'dots') return 'Amb punts (02·Novembre·2026)';
        if ($val === 'slashes') return 'Amb barres (02/11/2026)';
        if ($val === 'standard') return 'Ninots clàssics';
        if ($val === 'dolls') return 'Ninots extra (Dulce Emy)';
        if ($val === 'catana') return 'Catana';
        if ($val === 'ganivet') return 'Ganivet';
        if ($val === 'cullera') return 'Cullera / Altres';
        if ($val === 'included') return 'Inclosos (Mrs & Miss)';
        return $val;
    };

    // Helper to get nested value
    $v = function($key) use ($data, $t) {
        if (!isset($data[$key])) return '---';
        $val = isset($data[$key]['value']) ? $data[$key]['value'] : $data[$key];
        if (is_array($val)) return implode(', ', array_map($t, $val));
        return $t($val);
    };

    // Helper to get selected extras with labels
    $get_extras = function($section_id) use ($data, $val_labels, $t) {
        $selected_ids = isset($data[$section_id]['value']) ? $data[$section_id]['value'] : [];
        if (!is_array($selected_ids)) $selected_ids = array($selected_ids);
        if (empty($selected_ids)) return 'Cap';

        $labels = [];
        foreach ($selected_ids as $id) {
            if ($id === 'none' || empty($id)) continue;
            $labels[] = isset($val_labels[$id]) ? $val_labels[$id] : $t($id);
        }

        return empty($labels) ? 'Cap' : implode('<br> &bull; ', $labels);
    };

    // Split couple name into two parts for the FELICITY / ANTHONY style
    $name_parts = explode(' & ', $couple_display, 2);
    $name_left  = isset($name_parts[0]) ? trim($name_parts[0]) : $couple_display;
    $name_right = isset($name_parts[1]) ? trim($name_parts[1]) : '';

    // Also try splitting on " i " (Catalan)
    if ( count($name_parts) < 2 ) {
        $name_parts_cat = explode(' i ', $couple_display, 2);
        if ( count($name_parts_cat) === 2 ) {
            $name_left  = trim($name_parts_cat[0]);
            $name_right = trim($name_parts_cat[1]);
        }
    }

    $html = '
    <div class="cover-page">

      <!-- Full-page couple photo (replaces watercolor bg on cover only) -->
      ' . ( $cover_base64 ? '
      <div class="cover-photo-fullpage">
        <img src="' . $cover_base64 . '" alt="">
      </div>
      <!-- Dark overlay for text legibility -->
      <div class="cover-overlay"></div>' : '' ) . '

      <!-- Centered text overlay -->
      <div class="cover-center-block">

        <div class="cover-venue-label">Torre Sever &mdash; Guió del Casament</div>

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
          <div class="cover-name-2">' . esc_html($name_right ?: $tagline) . '</div>
        </div>

      </div>

    </div>
    <div class="content-wrapper">
    ';

    // 1. INFORMACIÓ GENERAL
    $html .= '
    <div class="pdf-section">
        <div class="section-title">1. INFORMACIÓ GENERAL</div>
        <div class="tile-container">
            <div class="data-tile"><span class="tile-label">Nom núvia</span><span class="tile-value">' . esc_html($v('brideName')) . '</span></div>
            <div class="data-tile"><span class="tile-label">Nom nuvi</span><span class="tile-value">' . esc_html($v('groomName')) . '</span></div>
            <div class="data-tile"><span class="tile-label">Data Casament</span><span class="tile-value">' . esc_html($v('weddingDate')) . '</span></div>
            <div class="data-tile"><span class="tile-label">Noms pares núvia</span><span class="tile-value">' . nl2br(esc_html($v('brideParents'))) . '</span></div>
            <div class="data-tile"><span class="tile-label">Noms pares nuvi</span><span class="tile-value">' . nl2br(esc_html($v('groomParents'))) . '</span></div>
            <div class="data-tile"><span class="tile-label">Adults</span><span class="tile-value">' . esc_html($v('guests_adults')) . '</span></div>
            <div class="data-tile"><span class="tile-label">Nens</span><span class="tile-value">' . esc_html($v('guests_children')) . '</span></div>
            <div class="data-tile"><span class="tile-label">Personal Extern</span><span class="tile-value">' . esc_html($v('guests_staff_external')) . '</span></div>
            <div class="data-tile"><span class="tile-label">Personal Recomanat</span><span class="tile-value">' . esc_html($v('guests_staff_recommended')) . '</span></div>
            <div class="data-tile"><span class="tile-label">Personal Total (A pagar)</span><span class="tile-value">' . esc_html($v('guests_staff')) . '</span></div>
        </div>
    </div>';

    // MENÚ section removed from PDF output


    // =======================================
    // DYNAMIC TAB 7 (GESTIÓ DEL CASAMENT)
    // =======================================
    
    // Helper access functions for nested data specifically for the PDF
    $wedding_pdf_get_val = function($data, $key) {
        if (isset($data[$key])) return $data[$key];
        if (isset($data[$key . '[]'])) return $data[$key . '[]'];
        return null;
    };

    $wedding_pdf_get_values_array = function($data, $key) use ($wedding_pdf_get_val) {
        $entry = $wedding_pdf_get_val($data, $key);
        if (!$entry) return array();
        $val = isset($entry['value']) ? $entry['value'] : $entry;
        if (!is_array($val)) $val = array($val);
        return array_values(array_unique(array_filter($val)));
    };
    
    // Admin array mapping for Tab 7 fields
    $tab7_sections = array(
        'Habitacions i Instal·lacions' => array('roomsRented'), // Menus already covered, logic skips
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
        'Planificació i Logística' => array(
            'planB', 'musicCanonPaid', 'accessProtocol', 'logisticsNotes'
        ),
        'Sortida de Torre Sever' => array(
            'guestSurprises', 'projectionsPermission', 'busExitTime', 'exitNotes'
        ),
        'Altres' => array(
            'idDocuments', 'insuranceDoc', 'finalNotes'
        )
    );

    $tab7_labels = array(
        'roomsRented' => 'Lloguer habitacions',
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
        'cakeTasting' => 'Tast pastís', 'cakeCutting' => 'Tall pastís', 'cakeToast' => 'Brindis pastís', 'cakeToppers' => 'Toppers pastís',
        'partyDiscoTime' => 'Hora inici discoteca', 'partyFirstDance' => 'Ball nupcial',
        'partyFirstDanceMusic' => 'Música ball nupcial',
        'partyGarter' => 'Lligacama', 'partyGarterDetails' => 'Detalls lligacama',
        'partyExtraHours' => 'Hores extres', 'partyExtraHoursQty' => 'Hores extres (quantitat)',
        'bride_hairdressing' => 'Perruqueria núvia', 'bride_makeup' => 'Maquillatge núvia',
        'bride_dress' => 'Vestit núvia', 'bride_shoes' => 'Sabatilles núvia', 'bride_instagram_handle' => 'Instagram núvia (@)',
        'groom_hairdressing' => 'Perruqueria nuvi', 'groom_makeup' => 'Maquillatge nuvi',
        'groom_suit' => 'Traje nuvi', 'groom_shoes' => 'Sabates nuvi', 'groom_instagram_handle' => 'Instagram nuvi (@)',
        'seatingStructure' => 'Estructura seients', 'seatingPapers' => 'Papers seients',
        'guestSurprises' => 'Sorpreses convidats', 'projectionsPermission' => 'Permís projeccions',
        'busExitTime' => 'Hora sortida busos', 'exitNotes' => 'Notes sortida',
        'planB' => 'Pla B (pluja)', 'musicCanonPaid' => 'Cànon SGAE', 'accessProtocol' => 'Protocol d\'accés', 'logisticsNotes' => 'Notes planificació',
        'idDocuments' => 'DNI o Passaport', 'insuranceDoc' => 'Assegurança civil', 'finalNotes' => 'Altres observacions'
    );

    // Sync mapping to inject Tab 5 extras into Tab 7 sections
    $sync_extra_mapping = array(
        'Habitacions i Instal·lacions' => array('rooms', 'snack'),
        'Copa de Benvinguda' => array('welcome_drinks'),
        'Cerimònia'          => array('ceremony'),
        'Aperitiu'           => array('aperitif_decoration', 'aperitif_food'),
        'Banquet'            => array('banquet_extras', 'indoor_banquet', 'outdoor_banquet', 'welcomeAreaBanquet', 'ceremonyAreaBanquet', 'party_banquet', 'chillout_banquet'),
        'Festa i Discoteca'  => array('party_extras', 'disco_banquet'),
    );

    $section_idx = 2; // Starts at 2 because 1 is Menu
    foreach ($tab7_sections as $section_name => $section_keys) {
        $section_rows = array();
        
        foreach ($section_keys as $fkey) {
            // Suppliers block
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

                foreach ($external_services as $es_key => $es_config) {
                    $es_label = $es_config['label'];
                    $type_entry = $wedding_pdf_get_val($data, "extProv_{$es_key}_type");
                    $type = isset($type_entry['value']) ? $type_entry['value'] : 'none';
                    
                    if ($type === 'none' || empty($type)) continue;

                    $type_labels = array('our' => 'Nostre Proveïdor', 'external' => 'Proveïdor Extern', 'none' => 'No és necessari');
                    $type_display = isset($type_labels[$type]) ? $type_labels[$type] : $type;
                    
                    $details = array();
                    if ($type === 'external') {
                        $raw_names = $wedding_pdf_get_val($data, "extProv_{$es_key}_name[]");
                        $raw_phones = $wedding_pdf_get_val($data, "extProv_{$es_key}_phone[]");
                        $raw_igs = $wedding_pdf_get_val($data, "extProv_{$es_key}_ig[]");

                        // Backward compatibility: check legacy non-array keys if new ones don't exist
                        if (!$raw_names) $raw_names = $wedding_pdf_get_val($data, "extProv_{$es_key}_name");
                        if (!$raw_phones) $raw_phones = $wedding_pdf_get_val($data, "extProv_{$es_key}_phone");
                        if (!$raw_igs) $raw_igs = $wedding_pdf_get_val($data, "extProv_{$es_key}_ig");

                        $names = (array) (isset($raw_names['value']) ? $raw_names['value'] : []);
                        $phones = (array) (isset($raw_phones['value']) ? $raw_phones['value'] : []);
                        $igs = (array) (isset($raw_igs['value']) ? $raw_igs['value'] : []);

                        $count = max(count($names), count($phones), count($igs));
                        for ($i = 0; $i < $count; $i++) {
                            $row_parts = [];
                            $n = isset($names[$i]) ? trim($names[$i]) : '';
                            $p = isset($phones[$i]) ? trim($phones[$i]) : '';
                            $ig_val = isset($igs[$i]) ? trim($igs[$i]) : '';

                            if ($n) $row_parts[] = "Nom: " . $n;
                            if ($p) $row_parts[] = "Tel: " . $p;
                            if ($ig_val) $row_parts[] = "IG: @" . $ig_val;

                            if (!empty($row_parts)) {
                                $details[] = implode(', ', $row_parts);
                            }
                        }
                    } elseif ($type === 'our') {
                        $cat_key = $es_config['cat'];
                        $selected_ids = $wedding_pdf_get_values_array($data, $cat_key);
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
                        // For multiple external providers, we display them separated by semicolons or new lines
                        $val_str .= " &rarr; " . implode('; ', $details);
                    }
                    
                    $section_rows[] = array(
                        'label' => $es_label,
                        'value' => $val_str
                    );
                }
                continue;
            }

            $entry = $wedding_pdf_get_val($data, $fkey);
            if (!$entry) continue;

            $raw_val = isset($entry['value']) ? $entry['value'] : '';
            $is_checked = !empty($entry['checked']);

            if ($raw_val === '' && !$is_checked) continue;

            $label = isset($tab7_labels[$fkey]) ? $tab7_labels[$fkey] : ucwords(str_replace(['-', '_'], ' ', $fkey));

            // Gift moments repeater
            if ($fkey === 'giftMomentsCount') {
                $count = intval($raw_val);
                if ($count > 0) {
                    $section_rows[] = array('label' => $label, 'value' => $count);
                    
                    for ($i = 1; $i <= $count; $i++) {
                        $who = $wedding_pdf_get_val($data, "giftMoment_{$i}_who");
                        $to = $wedding_pdf_get_val($data, "giftMoment_{$i}_to");
                        $song = $wedding_pdf_get_val($data, "giftMoment_{$i}_song");
                        
                        $details = array();
                        if (!empty($who['value']))  $details[] = "" . $who['value'];
                        if (!empty($to['value']))   $details[] = "per a " . $to['value'];
                        if (!empty($song['value'])) $details[] = "Cançó: " . $song['value'];
                        
                        if (!empty($details)) {
                            $section_rows[] = array(
                                'label' => "Moment Regal $i",
                                'value' => implode(' | ', $details)
                            );
                        }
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
                $display = $t($raw_val);
            }

            $section_rows[] = array('label' => $label, 'value' => $display);
        }

        // Output section if it has data or synced extras
        $has_synced_data = false;
        if (isset($sync_extra_mapping[$section_name])) {
            foreach ($sync_extra_mapping[$section_name] as $ext_sec_id) {
                if (!empty($wedding_pdf_get_values_array($data, $ext_sec_id))) {
                    $has_synced_data = true;
                    break;
                }
            }
        }

        if (empty($section_rows) && !$has_synced_data) {
            // Keep section number in sync usually, but skip if entirely empty for cleaner PDF
            continue; 
        }

        $html .= '
        <div class="pdf-section">
            <div class="section-title">' . $section_idx . '. ' . mb_strtoupper($section_name) . '</div>
            <div class="tile-container">';

        foreach ($section_rows as $row) {
            $html .= '<div class="data-tile">
                        <span class="tile-label">' . esc_html($row['label']) . '</span>
                        <span class="tile-value">' . nl2br(esc_html($row['value'])) . '</span>
                      </div>';
        }

        // Synced extras injected
        if (isset($sync_extra_mapping[$section_name])) {
            foreach ($sync_extra_mapping[$section_name] as $ext_sec_id) {
                // Special check for wantrooms
                if ($section_name === 'Habitacions i Instal·lacions' && $ext_sec_id === 'rooms') {
                    $t7_want_room = isset($data['wantRoom']['value']) ? $data['wantRoom']['value'] : '';
                    if ($t7_want_room && empty(array_filter($section_rows, function($r) { return $r['label']=='Lloguer habitacions'; }))) {
                        $html .= '<div class="data-tile"><span class="tile-label">Lloguer habitacions</span><span class="tile-value">' . ($t7_want_room === 'yes' ? 'Sí' : 'No') . '</span></div>';
                    }
                }
                
                $ext_vals = $wedding_pdf_get_values_array($data, $ext_sec_id);
                if (!empty($ext_vals)) {
                    $ext_labels = array();
                    foreach ($ext_vals as $ev) {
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
                            $ext_labels[] = isset($val_labels[$ev]) ? $val_labels[$ev] : $t($ev);
                        }
                    }

                    $row_label = 'Extres seleccionats';
                    if ($ext_sec_id === 'rooms') $row_label = 'Habitacions seleccionades';
                    if ($ext_sec_id === 'snack') $row_label = 'Aperitiu habitacions';
                    if ($ext_sec_id === 'welcome_drinks') $row_label = 'Begudes benvinguda';
                    if ($ext_sec_id === 'ceremony') $row_label = 'Extres cerimònia';
                    if ($ext_sec_id === 'aperitif_decoration') $row_label = 'Decoració aperitiu';
                    if ($ext_sec_id === 'aperitif_food') $row_label = 'Menjar aperitiu';
                    if ($ext_sec_id === 'banquet_extras') $row_label = 'Extres banquet';
                    if ($ext_sec_id === 'party_extras') $row_label = 'Extres festa';
                    if ($ext_sec_id === 'indoor_banquet') $row_label = 'Opcions banquet interior';
                    if ($ext_sec_id === 'outdoor_banquet') $row_label = 'Opcions banquet exterior';
                    if ($ext_sec_id === 'disco_banquet') $row_label = 'Opcions decoració discoteca';

                    $html .= '<div class="data-tile" style="margin-top: 5px;">
                                <span class="tile-label" style="color:#8d4d2d;">' . esc_html($row_label) . '</span>
                                <span class="tile-value"><b>' . esc_html(implode(', ', $ext_labels)) . '</b></span>
                              </div>';
                }
            }
        }
        
        // Section-specific informational notes
        $section_notes = array(
            'Habitacions i Instal·lacions' => '<div class="alert-ts" style="margin-top:12px;">
                <strong>Important:</strong><br><br>
                L\'hora d\'entrada a les habitacions és màxim 4 hores abans de l\'hora d\'INICI DE LA CERIMÒNIA.<br>
                Trobareu a les habitacions una nevera amb begudes i una cafetera.<br>
                Es recomana que màxim hi hagi 6 persones per habitació i que la núvia tingui maquilladora i perruquera només per ella. El dia abans del casament enviarem les indicacions de com entrar.<br>
                És aconsellable que les habitacions quedin totalment recollides abans de l\'inici de la cerimònia. Quan no hi sigueu han d\'estar tancades amb clau i la heu de guardar vosaltres o un convidat.
            </div>',
            'Copa de Benvinguda' => '<div class="alert-ts" style="margin-top:12px;">
                <strong>Nota 1:</strong><br>
                La durada de la celebració és d\'un total de 7 hores a partir de la hora de la copa de benvinguda.<br><br>
                Si l\'esdeveniment es retarda per causes alienes a la finca (arribada tard de nuvis o convidats a la cerimònia, entregues regals, sorpreses convidats….) i no és possible entrar a l\'hora prevista a la discoteca, la discoteca tindrà menys durada.<br><br>
                En cas que celebreu la cerimònia a la finca, s\'ha de sumar 1 hora més de celebració (8 hores en total).
            </div>
            <div class="alert-ts" style="margin-top:8px;">
                <strong>Nota 2:</strong><br>
                La núvia i la persona/es que l\'acompanyarà a l\'altar hauran d\'estar sols i preparats a l\'hora de la copa de benvinguda. Us vindrem a buscar per fer l\'entrada a la cerimònia.<br><br>
                L\'accés dels convidats a Torre Sever haurà de ser per la porta principal i a partir de l\'hora acordada d\'inici de la copa de benvinguda.
            </div>',
            'Banquet' => '<div class="alert-ts" style="margin-top:12px;">
                <strong>Tipus de taules:</strong><br><br>
                Rodones - Entre 8 i 12 comensals.<br>
                Allargades - Entre 14 i 24 comensals. *Consultar disponibilitat<br>
                Taula presidencial: Pot ser rodona o allargada. En ambdós casos podeu seure només vosaltres dos o acompanyats.
            </div>',
            'Pastís' => '<div class="alert-ts" style="margin-top:12px;">
                L\'obrador del pastís és Dulce Emy, heu de contactar amb la Noemí per anar a fer el tast.<br><br>
                Telf. 625 69 01 33. Contactar a principis de Gener.
            </div>',
            'Festa i Discoteca' => '<div class="alert-ts" style="margin-top:12px;">
                El ball es celebrarà dins de la discoteca.<br><br>
                Hi ha la possibilitat d\'ampliar el servei de discoteca i barra lliure per un preu fix per cada hora que s\'ampliï. En el cas que es vulgui ampliar 1 hora més, caldrà avisar-ho mínim 30 minuts abans de l\'hora acordada de fi de festa i fer el pagament al moment.
            </div>',
            'Sortida de Torre Sever' => '<div class="alert-ts" style="margin-top:12px;">
                <strong>NOMÉS INFORMATIU, NO HAN DE SELECCIONAR RES</strong><br><br>
                L\'hora de sortida de Torre Sever serà:<br><br>
                Si NO celebreu la cerimònia amb nosaltres: 7 hores després de l\'inici de la copa de benvinguda<br>
                Si celebreu la cerimònia amb nosaltres: 8 hores després de l\'inici de la copa de benvinguda<br>
                En cas de contractar hores extres de barra lliure i discoteca, l\'hora de sortida s\'ampliarà segons les hores pagades. És possible ampliar la discoteca fins a 30 minuts abans de l\'hora de sortida pactada.<br><br>
                Un cop finalitzi la discoteca tindreu com a màxim 30 minuts per sortir de la finca amb els vostres convidats.<br><br>
                <strong>Normes de sortida:</strong><br>
                La sortida dels vehicles que estiguin a l\'aparcament serà per la porta principal.<br>
                No està permès deixar cap vehicle dins les instal·lacions de Torre Sever.<br>
                En el cas que tingueu contractat servei de bus, acordarem amb el conductor del bus que la recollida sigui al costat de la discoteca i haurà d\'estar a la finca vint minuts d\'antelació a l\'hora de sortida. A l\'hora de sortida han de marxar tots els convidats, no està permès fer més d\'un viatge amb busos ni taxis.<br>
                En el cas que desaparegui o es produeixi qualsevol desperfecte en el material i/o instal·lacions de Torre Sever, la parella s\'haurà de fer càrrec del cost de la seva reposició.<br><br>
                <strong>PROHIBICIONS:</strong><br>
                No està permès llençar globus que no siguin biodegradables, confetti, cohets, petards o utilitzar sirenes o megàfons.<br><br>
                <strong>Recollida de Material:</strong><br>
                Tot el material que porteu pel dia del casament us l\'haureu d\'endur el mateix dia del casament (excepte coses voluminoses, que haurem d\'acordar un dia de la setmana següent per la seva recollida).<br><br>
                Per tal de facilitar-vos la feina, Torre Sever anirà recollint aquest material durant l\'esdeveniment i el tindreu preparat per quan acabi la discoteca perquè algú dels vostres convidats es faci càrrec per endur-se\'l.<br><br>
                Torre Sever no es farà responsable del material que porteu, en cas de pèrdua o desperfectes.
            </div>',
        );

        // Close tile-container first, then add notes outside of it (full width)
        $html .= '</div>';

        if (isset($section_notes[$section_name])) {
            $html .= $section_notes[$section_name];
        }

        // MÚSICA section injected right after HABITACIONS
        if ($section_name === 'Habitacions i Instal·lacions') {
            $html .= '</div>';
            $section_idx++;

            $html .= '
            <div class="pdf-section">
                <div class="section-title">' . $section_idx . '. MÚSICA</div>
                <div class="tile-container">
                    <div class="alert-ts" style="margin-top:0;">
                        La feina del DJ el dia del vostre casament consistirà en:<br><br>
                        &bull; Música ambient a la copa de benvinguda, l\'aperitiu i l\'àpat<br>
                        &bull; Les cançons dels moments més importants de l\'esdeveniment<br>
                        &bull; Ball de la parella<br>
                        &bull; Sessió discoteca<br><br>
                        Contactarà amb vosaltres l\'empresa Ilsotec per programar una reunió per explicar el funcionament del DJ del vostre casament. El document que ompliu amb Ilsotec també ens l\'heu d\'adjuntar el dia del tancament des de l\'apartat de gestió casament.
                    </div>
                </div>
            </div>';
            $section_idx++;
            continue;
        }

        $html .= '</div>';
        $section_idx++;
    }


    return $html;
}
