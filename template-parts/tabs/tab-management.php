<?php $upload_dir = wp_get_upload_dir(); ?>

<div class="tab-pane fade" id="tab-7" role="tabpanel" data-tab="7">
    <?php if (is_user_logged_in() && !current_user_can('use_wedding_script')): ?>
        <div class="alert alert-warning mb-4 py-3 d-flex align-items-center mt-3">
            <i class="bi bi-exclamation-triangle-fill me-3" style="font-size: 1.5rem;"></i>
            <div>
                <strong>Perfil en mode demostració:</strong> Per poder gestionar els detalls i desar els canvis en el vostre guió de casament, cal completar la verificació del perfil primer.
            </div>
        </div>
    <?php endif; ?>

    <!-- Basic Information Section -->
    <div class="card mb-4" id="informationGeneral-management">
        <div class="card-header">
            <h4 class="m-0">INFORMACIÓ GENERAL</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom núvia</label>
                    <input type="text" class="form-control" id="brideName" name="brideName">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom nuvi</label>
                    <input type="text" class="form-control" id="groomName" name="groomName">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Data Casament</label>
                    <?php
                    $script_post_id_var = get_query_var('script_post_id');
                    $target_id_mgmt = $script_post_id_var ? $script_post_id_var : get_the_ID();
                    $wedding_date_mgmt = get_post_meta($target_id_mgmt, '_wedding_date', true);

                    // Fetch saved data GLOBALLY for Tab 7
                    $saved_json_mgmt = get_post_meta($target_id_mgmt, '_wedding_script_data', true);
                    $saved_data_mgmt = json_decode($saved_json_mgmt, true);

                    // Initialize Variables for Conditional Logic
                    $ceremonyType = isset($saved_data_mgmt['ceremonyType']['value']) ? $saved_data_mgmt['ceremonyType']['value'] : '';
                    $cakeToppers = isset($saved_data_mgmt['cakeToppers']['value']) ? $saved_data_mgmt['cakeToppers']['value'] : '';
                    $guestSurprises = isset($saved_data_mgmt['guestSurprises']['value']) ? $saved_data_mgmt['guestSurprises']['value'] : 'no';
                    $projectionsPermission = isset($saved_data_mgmt['projectionsPermission']['value']) ? $saved_data_mgmt['projectionsPermission']['value'] : 'no';

                    // Staff Menu Pricing
                    $global_staff_price = get_option('wedding_menu_price_staff_2026', '60');
                    $script_staff_price = get_post_meta($target_id_mgmt, '_wedding_menu_price_staff', true);
                    $price_staff = ($script_staff_price !== '') ? $script_staff_price : $global_staff_price;

                    // Recommended Staff Count (from Admin Meta)
                    $rec_staff_count = get_post_meta($target_id_mgmt, '_wedding_staff_recommended', true) ?: 0;
                    ?>
                    <script>
                        window.weddingPriceStaff = <?php echo json_encode((float)$price_staff); ?>;
                        window.defaultRecStaffCount = <?php echo json_encode((int)$rec_staff_count); ?>;
                    </script>
                    <?php

                    // Check for Photobooth in Party Extras
                    $party_extras_mgmt = isset($saved_data_mgmt['party_extras']['value']) ? $saved_data_mgmt['party_extras']['value'] : [];
                    // Ensure it's an array (it might be a single value or empty)
                    if (!is_array($party_extras_mgmt)) $party_extras_mgmt = [];

                    $hasPhotobooth = false;
                    foreach ($party_extras_mgmt as $extra) {
                        // Check for 'photobooth', 'fotomaton', or specific ID if known. 
                        // Assuming ID contains 'photobooth' or 'fotomaton' based on standard naming.
                        // Also checking for 'mirrormaton' just in case.
                        if (stripos($extra, 'photobooth') !== false || stripos($extra, 'fotomaton') !== false || stripos($extra, 'mirrormaton') !== false) {
                            $hasPhotobooth = true;
                            break;
                        }
                    }
                    ?>
                    <input type="date" class="form-control" id="weddingDate" name="admin_wedding_date" value="<?php echo esc_attr($wedding_date_mgmt); ?>" disabled>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Noms pares núvia</label>
                    <textarea class="form-control" id="brideParents" name="brideParents"
                        rows="2"></textarea>
                    <small class="text-muted">*Si estan separats o divorciats està bé que ens ho comenteu, i
                        si venen amb parella o si la relació és bona o no.</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Noms pares nuvi</label>
                    <textarea class="form-control" id="groomParents" name="groomParents"
                        rows="2"></textarea>
                    <small class="text-muted">*Si estan separats o divorciats està bé que ens ho
                        comenteu.</small>
                </div>
            </div>

            <!-- Comensals Section -->
            <div class="row mt-4 border-top pt-3">
                <div class="col-12">
                    <h5 class="mb-3">Comensals</h5>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Adults</label>
                    <input type="number" class="form-control" id="guests_adults" name="guests_adults" placeholder="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Nens</label>
                    <input type="number" class="form-control" id="guests_children" name="guests_children" placeholder="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Menú staff recomanat per torre sever:</label>
                    <input type="number" class="form-control" id="guests_staff_recommended" name="guests_staff_recommended" value="<?php echo esc_attr($rec_staff_count); ?>" readonly placeholder="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Menu staff extern:</label>
                    <input type="number" class="form-control" id="guests_staff_external" name="guests_staff_external" placeholder="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Menu staff total</label>
                    <input type="number" class="form-control" id="guests_staff" name="guests_staff" readonly placeholder="0" data-price="<?php echo esc_attr($price_staff); ?>" data-tax-percent="10" data-label="Menú Staff" data-type="simple_qty">
                </div>

                <!-- Monitor Service Question -->
                <div class="col-12 mb-3">
                    <label class="form-label fw-bold">Contracteu el servei de monitors?</label>
                    <div class="d-flex align-items-center gap-5">
                        <?php $hire_monitors_mgmt = isset($saved_data_mgmt['hireMonitors']['value']) ? $saved_data_mgmt['hireMonitors']['value'] : 'no'; ?>
                        <div class="form-check">
                            <input class="" type="radio" name="hireMonitors" id="hireMonitorsYes" value="yes" <?php checked($hire_monitors_mgmt, 'yes'); ?>>
                            <label class="form-check-label" for="hireMonitorsYes">Sí</label>
                        </div>
                        <div class="form-check">
                            <input class="" type="radio" name="hireMonitors" id="hireMonitorsNo" value="no" <?php checked($hire_monitors_mgmt, 'no'); ?>>
                            <label class="form-check-label" for="hireMonitorsNo">No</label>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="alert alert-info">
                            *És obligatoria la contractació dels monitors de Torre Sever a partir de 10 nens (de 3 a 12 anys). Supl. 550€ + 21%iva
                        </div>
                    </div>
                </div>
                <div class="col-12 mb-3">
                    <div class="alert alert-info">
                        Recordeu que el preu del menú del personal és de <?php echo esc_attr($price_staff); ?>€ + IVA, i ens heu de confirmar quantes persones el prendran. Aquest cost s'inclourà a la factura final.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rooms Section -->
    <div class="card mb-4" id="habitacionsPerCanviar-management">
        <div class="card-header">
            <h4 class="m-0">HABITACIONS PER CANVIAR-SE</h4>
        </div>
        <div class="card-body">
            <div class="">
                <label class="form-label">Voleu llogar habitacions per canviar-vos?</label>
                <!-- Review Previous Selection -->


                <div class="d-flex align-items-center flex-sm-nowrap flex-wrap gap-sm-5 gap-2">
                    <?php
                    // Use global variable
                    $want_room_mgmt = isset($saved_data_mgmt['wantRoom']['value']) ? $saved_data_mgmt['wantRoom']['value'] : 'no';

                    // Default to 'no' if not set, consistent with logic
                    if ($want_room_mgmt === '') $want_room_mgmt = 'no';
                    ?>
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="roomsRented" id="roomsYes" value="yes" <?php checked($want_room_mgmt, 'yes'); ?>>
                        <label class="" for="roomsYes">Sí</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="roomsRented" id="roomsNo" value="no" <?php checked($want_room_mgmt, 'no'); ?>>
                        <label class="" for="roomsNo">No</label>
                    </div>
                </div>
            </div>

            <div id="roomsDetails" style="display: <?php echo ($want_room_mgmt === 'yes') ? 'block' : 'none'; ?>;" class="mt-3">
                <div class="alert alert-info">
                    <p><strong>Resum d'habitacions seleccionades:</strong></p>
                    <div id="roomsSummary"></div>
                    <div id="snacksSummary" class="mt-3"></div>
                </div>
                <div class="alert alert-warning mt-3">
                    <p><strong>Important:</strong></p>
                    <ul class="mb-0">
                        <li>L’hora d'entrada a les habitacions és màxim <strong>4 hores abans de l’hora d’INICI DE LA CERIMÒNIA</strong>.</li>
                        <li>Trobareu a les habitacions una nevera amb begudes i una cafetera.</li>
                        <li>Es recomana que <strong>màxim hi hagi 6 persones per habitació</strong> i que la núvia tingui maquilladora i perruquera només per ella. El dia abans del casament enviarem les indicacions de com entrar.</li>
                        <li>És aconsellable que les habitacions quedin totalment recollides abans de l’inici de la cerimònia. Quan no hi sigueu han d’estar tancades amb clau i la heu de guardar vosaltres o un convidat.</li>
                    </ul>
                </div>
                <div class="mt-3">
                    <a href="https://applicodes.com/newtorresever/wp-content/uploads/2026/01/7.1.1-ENTRADA-NUVIS-HABITACIONS.pdf" class="btn btn-outline-primary download-Filebtn" target="_blank">
                        <i class="bi bi-download"></i>
                        Descarrega les indicacions d'entrada a les habitacions
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Rooms Section -->

    <!-- MÚSICA SECTION -->
    <div class="card mb-4" id="musica-management">
        <div class="card-header">
            <h4 class="m-0">MÚSICA</h4>
        </div>
        <div class="card-body">
            <div class="alert alert-warning">
                <p><strong>La feina del DJ el dia del vostre casament consistirà en:</strong></p>
                <ul class="mb-0">
                    <li>Música ambient a la copa de benvinguda, l'aperitiu i l'àpat</li>
                    <li>Les cançons dels moments més importants de l'esdeveniment</li>
                    <li>Ball de la parella</li>
                    <li>Sessió discoteca</li>
                </ul>
            </div>
            <p class="mt-3">Contactarà amb vosaltres l'empresa <strong>Ilsotec</strong> per programar una
                reunió per explicar el funcionament del DJ del vostre casament. El document que ompliu amb
                Ilsotec també ens l'heu d'adjuntar el dia del tancament des de l'apartat de gestió casament.
            </p>
        </div>
    </div>
    <!-- MÚSICA SECTION -->

    <!-- Welcome Drink Section -->
    <div class="card mb-4" id="copaBenvinguda-management">
        <div class="card-header">
            <h4 class="m-0">COPA DE BENVINGUDA</h4>
        </div>
        <div class="card-body">
            <div class="my-3">
                <p><strong>EXTRES BEGUDA OPCIONALS</strong> </p>
                <!-- Welcome Drinks Review Container -->
                <div id="review-welcome-selection" class="mb-3"></div>
            </div>

            <div class="alert alert-warning mb-3">
                <p><strong>La durada de la celebració és d’un total de 7 hores a partir de la hora de la copa de benvinguda.</strong></p>
                <p>Si l'esdeveniment es retarda per causes alienes a la finca (arribada tard de nuvis o convidats a la cerimònia, entregues regals, sorpreses convidats….) i no és possible entrar a l’hora prevista a la discoteca, la discoteca tindrà menys durada.</p>
                <p class="mb-0"><strong>En cas que celebreu la cerimònia a la finca, s’ha de sumar 1 hora més de celebració (8 hores en total).</strong></p>
            </div>

            <div class="mb-3">
                <a href="https://applicodes.com/newtorresever/wp-content/uploads/2026/01/7.1.2-CONVIDATS-COPA-BENVINGUDA.pdf" class="btn btn-outline-primary download-Filebtn" target="_blank">
                    <i class="bi bi-download"></i> Descarrega les indicacions per als convidats
                </a>
            </div>

            <div class="mb-3">
                <label class="form-label">Escolliu l'hora de la copa de benvinguda:</label>
                <select class="form-select" id="welcomeTime" name="welcomeTime">
                    <option value="">-- Selecciona hora --</option>
                    <option value="12:00">12:00h</option>
                    <option value="13:00">13:00h</option>
                    <option value="17:00">17:00h</option>
                    <option value="18:00">18:00h</option>
                </select>
                <small class="text-muted">*La cerimònia començarà 30 minuts després</small>
                <textarea class="form-control mt-2" id="welcomeTimeNotes" name="welcomeTimeNotes" rows="2" placeholder="Notes..."></textarea>
            </div>

            <!-- Groom Reception -->
            <div class="mb-4">
                <label class="form-label">El nuvi té previst anar a rebre els convidats a la copa de benvinguda?</label>
                <div class="d-flex align-items-center gap-5">
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="groomReceivingGuests" id="groomReceivingYes" value="yes">
                        <label class="" for="groomReceivingYes">Sí</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="groomReceivingGuests" id="groomReceivingNo" value="no" checked>
                        <label class="" for="groomReceivingNo">No</label>
                    </div>
                </div>
            </div>

            <!-- Bride Preparation Info -->
            <div class="alert alert-warning">
                <p class="mb-2">La núvia i la persona/es que l'acompanyarà a l’altar hauran d’estar sols i preparats a l’hora de la copa de benvinguda. Us vindrem a buscar per fer l’entrada a la cerimònia.</p>
                <p class="mb-0">L’accés dels convidats a Torre Sever haurà de ser per la porta principal i <strong>a partir de l’hora acordada d’inici de la copa de benvinguda.</strong></p>
            </div>

            <!-- Bus Service -->
            <div class="mb-4 pt-3 border-top">
                <label class="form-label">Heu contractat el servei de bus?</label>
                <div class="d-flex align-items-center gap-5 mb-2">
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="busService" id="busServiceYes" value="yes">
                        <label class="" for="busServiceYes">Sí</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="busService" id="busServiceNo" value="no" checked>
                        <label class="" for="busServiceNo">No</label>
                    </div>
                </div>

                <div id="busDetails" style="display: none;" class="mt-3">
                    <div class="mb-3">
                        <label class="form-label">Quina empresa i número de busos?</label>
                        <textarea class="form-control" id="busCompanyInfo" name="busCompanyInfo" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantes persones arriben en bus?</label>
                        <input type="number" class="form-control" id="busPassengerCount" name="busPassengerCount">
                    </div>
                    <div class="alert alert-warning">
                        <p class="mb-2"><strong>Recordeu que l’autobús ha de tindre 9 m de llargada màxim (aprox unes 30 places).</strong></p>
                        <p class="mb-0">L’hora d’arribada d’autobusos i taxis ha de ser la de la copa de benvinguda. Per la recollida han d’arribar com a mínim 20 minuts abans de finalitzar la discoteca i endur-se’n a tots els convidats, no es pot fer més d’un viatge amb el mateix vehicle.</p>
                    </div>
                </div>
            </div>

            <!-- Decoration Welcome -->
            <div class="mt-4 pt-3 border-top">
                <h5>DECORACIÓ INCLOSA - COPA BENVINGUDA</h5>
                <p><a href="#" data-bs-toggle="modal" data-bs-target="#modal-4-1">Veure Foto</a></p>

                <div class="mb-3">
                    <label class="form-label">Voleu el cartell de benvinguda de Torre Sever?</label>
                    <div class="d-flex align-items-center gap-5 mb-2">
                        <div class="form-check mb-0">
                            <input class="" type="radio" name="welcomeSign" id="welcomeSignYes" value="yes">
                            <label class="" for="welcomeSignYes">Sí</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="" type="radio" name="welcomeSign" id="welcomeSignNo" value="no" checked>
                            <label class="" for="welcomeSignNo">No</label>
                        </div>
                    </div>
                    <textarea class="form-control mb-3" id="welcomeSignNotes" name="welcomeSignNotes" rows="2" placeholder="Notes..."></textarea>

                    <div id="welcomeSignOptions" style="display: none;">
                        <label class="form-label">En cas de ser el de Torre Sever, el voleu en Català o Castellà?</label>
                        <div class="d-flex align-items-center gap-5">
                            <div class="form-check mb-0">
                                <input class="" type="radio" name="welcomeSignLang" id="welcomeSignCat" value="catalan">
                                <label class="" for="welcomeSignCat">Català</label>
                            </div>
                            <div class="form-check mb-0">
                                <input class="" type="radio" name="welcomeSignLang" id="welcomeSignEsp" value="spanish">
                                <label class="" for="welcomeSignEsp">Castellà</label>
                            </div>
                        </div>
                    </div>
                    <div id="welcomeSignExternal" style="display: block;"> <!-- Default show if No is checked/default -->
                        <label class="form-label">Si és que no, especificar que porteu:</label>
                        <textarea class="form-control" id="welcomeSignExternalNotes" name="welcomeSignExternalNotes" rows="2"></textarea>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Porteu alguna cosa per col·locar? (banus, foto vostre, bombolletes...)</label>
                    <textarea class="form-control" id="welcomeItems" name="welcomeItems" rows="2"></textarea>
                    <small class="d-block mt-2">*Podeu utilitzar el nostre cavallet, caixes, etc. per posar les coses que porteu. Si ho necessiteu indiqueu-ho.</small>
                    <textarea class="form-control mt-2" id="welcomeItemsNotes" name="welcomeItemsNotes" rows="2" placeholder="Notes..."></textarea>
                </div>
            </div>

        </div>
    </div>
    <!-- Welcome Drink Section -->

    <!-- Ceremony Section -->
    <div class="card mb-4" id="cerimònia-management">
        <div class="card-header">
            <h4 class="m-0">CERIMÒNIA</h4>
        </div>
        <div class="card-body">

            <div class="mb-3 pt-3">
                <label class="form-label">Faràs cerimònia a Torre Sever?</label>
                <div class="d-flex align-items-center mb-3 gap-5">
                    <div class="form-check mb-0">
                        <input class="ceremony-check" type="radio" name="ceremonyAtVenue" id="ceremonyYes"
                            value="yes">
                        <label class="" for="ceremonyYes">Sí</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="ceremony-check" type="radio" name="ceremonyAtVenue" id="ceremonyNo"
                            value="no" checked>
                        <label class="" for="ceremonyNo">No</label>
                    </div>
                </div>
            </div>

            <!-- CEREMONY DETAILS SECTION (Hidden by default unless 'Yes') -->
            <div id="ceremonySection" style="display: none;">

                <div class="row">
                    <!-- Config Details -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hora inici cerimònia</label>
                        <input type="time" class="form-control" id="ceremonyTime" name="ceremonyTime" readonly>
                        <small class="text-muted">*30 minuts després de l’hora de benvinguda</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Idioma cerimònia</label>
                        <input type="text" class="form-control" id="ceremonyLanguage" name="ceremonyLanguage">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cerimoniant de Torre Sever o extern (nom)?</label>
                    <input type="text" class="form-control" id="celebrantName" name="celebrantName">
                    <div class="alert alert-warning mt-2">
                        *En cas que sigui extern, necessitarem l’esquema de la cerimònia, nom i contacte del cerimoniant.
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Real o fictici?</label>
                    <select class="form-select" id="ceremonyType" name="ceremonyType">
                        <option value="">-- Selecciona --</option>
                        <option value="real">Real</option>
                        <option value="fictitious">Fictici</option>
                    </select>

                    <div id="realCeremonyDetails" style="display: none;" class="mt-3">
                        <label class="form-label">Estat actual de l’expedient matrimonial? (Tramitat, hora demanada al jutjat, ja casats…)</label>
                        <textarea class="form-control" id="matrimonialFileStatus" name="matrimonialFileStatus" rows="2"></textarea>
                    </div>
                </div>

                <!-- DECORATION -->
                <div class="mt-4 pt-3 border-top">
                    <h5>DECORACIÓ CERIMONIA</h5>
                    <p class="mb-2">Aquesta és la cerimònia de Torre Sever amb la decoració inclosa en el preu.</p>
                    <div class="mb-3">
                        <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#modal-4-2">Veure Foto</a> -->
                        <img src="<?php echo esc_url($upload_dir['baseurl'] . '/2025/12/foto_4.2-scaled.jpg'); ?>" class="img-fluid rounded w-md-25" alt="Foto 4.2">
                    </div>

                    <div class="alert alert-warning">
                        <p class="mb-2"><strong>Seleccioneu que voleu que col·loquem dels elements previstos:</strong></p>
                        <div class="form-check">
                            <input class="" type="checkbox" name="ceremonyDecorIncluded[]" value="Catifa groga" id="decorYellowCarpet">
                            <label class="form-check-label" for="decorYellowCarpet">Catifa groga</label>
                        </div>

                        <div class="form-check">
                            <input class="" type="checkbox" name="ceremonyDecorIncluded[]" value="Troncs amb detall flor" id="decorLogs">
                            <label class="form-check-label" for="decorLogs">Troncs amb detall flor preservada</label>
                        </div>
                        <div class="form-check">
                            <input class="" type="checkbox" name="ceremonyDecorIncluded[]" value="Cortines de tul" id="decorCurtains">
                            <label class="form-check-label" for="decorCurtains">Cortines de tul</label>
                        </div>
                        <div class="form-check">
                            <input class="" type="checkbox" name="ceremonyDecorIncluded[]" value="Coixins nuvis" id="decorCushions">
                            <label class="form-check-label" for="decorCushions">Coixins al banc dels nuvis</label>
                        </div>
                        <div class="form-check">
                            <input class="" type="checkbox" name="ceremonyDecorIncluded[]" value="Atril" id="decorLectern">
                            <label class="form-check-label" for="decorLectern">Atril cerimoniant i lectures</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hi ha algun proveïdor extern que s’encarregui de la decoració de la copa de benvinguda i/o cerimònia?</label>
                        <textarea class="form-control" id="ceremonyExternalDecorProvider" name="ceremonyExternalDecorProvider" rows="2" placeholder="Que farà?"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hi ha algun altre proveïdor que intervingui a la cerimònia?</label>
                        <textarea class="form-control" id="ceremonyOtherProvider" name="ceremonyOtherProvider" rows="2"></textarea>
                    </div>

                    <div class="alert alert-warning">
                        <p><strong>El proveïdor s’ha de fer responsable de desmuntar la decoració posada el mateix dia o l’endemà acordant l’hora amb Torre Sever. Torre Sever no es fa responsable del material dels proveïdors externs.</strong></p>
                    </div>
                </div>

                <!-- EXTRAS DECORATION -->
                <div class="mt-4 pt-3 border-top">
                    <h5>EXTRES CERIMÒNIA OPCIONALS</h5>
                    <div class="alert alert-light">
                        <div id="review-ceremony-selection">No s'han seleccionat extres.</div>
                    </div>
                </div>

                <!-- DEVELOPMENT -->
                <div class="mt-4 pt-3 border-top">
                    <h5>DESENVOLUPAMENT CERIMÒNIA</h5>

                    <div class="mb-3">
                        <label class="form-label"><strong>Entrada del Nuvi</strong></label>
                        <input type="text" class="form-control mb-2" id="groomEntranceWith" name="groomEntranceWith" placeholder="Amb qui entrarà?">
                        <textarea class="form-control" id="groomEntranceNotes" name="groomEntranceNotes" rows="2" placeholder="Cal destacar alguna cosa en concret?"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Entrada de la Núvia</strong></label>
                        <input type="text" class="form-control mb-2" id="brideEntranceWith" name="brideEntranceWith" placeholder="Amb qui entrarà?">
                        <textarea class="form-control" id="brideEntranceNotes" name="brideEntranceNotes" rows="2" placeholder="Cal destacar alguna cosa en concret?"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Si hi ha alguna altre entrada, especificar-ho i en quin moment serà:</label>
                        <textarea class="form-control" id="otherEntrances" name="otherEntrances" rows="2"></textarea>
                    </div>

                    <!-- SPEECHES -->
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title">Parlaments</h6>
                            <div class="mb-2">
                                <label class="form-label">1r. Nom i qui és:</label>
                                <input type="text" class="form-control" id="speech1" name="speech1">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">2n. Nom i qui és:</label>
                                <input type="text" class="form-control" id="speech2" name="speech2">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">3r. Nom i qui és:</label>
                                <input type="text" class="form-control" id="speech3" name="speech3">
                            </div>
                            <textarea class="form-control mb-2" id="speechNotes" name="speechNotes" rows="2" placeholder="Altres..."></textarea>
                            <div class="alert alert-warning mb-0 p-2">
                                * Recomanem màxim 3 parlaments, 2 minuts per persona.
                            </div>
                        </div>
                    </div>

                    <!-- WITNESSES -->
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title">Testimonis</h6>
                            <div class="alert alert-warning p-2 mb-2">
                                *Si és cerimònia real, adjuntar fotos DNI el dia del tancament.
                            </div>
                            <div class="mb-2">
                                <label class="form-label">1r. Nom i qui és:</label>
                                <input type="text" class="form-control" id="witness1" name="witness1">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">2n. Nom i qui és:</label>
                                <input type="text" class="form-control" id="witness2" name="witness2">
                            </div>
                            <textarea class="form-control" id="witnessNotes" name="witnessNotes" rows="2" placeholder="Altres..."></textarea>
                        </div>
                    </div>

                    <!-- VOWS -->
                    <div class="mb-3">
                        <label class="form-label">Voldreu llegir vots?</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="" type="radio" name="readVows" id="readVowsYes" value="yes">
                                <label class="" for="readVowsYes">Sí</label>
                            </div>
                            <div class="form-check">
                                <input class="" type="radio" name="readVows" id="readVowsNo" value="no" checked>
                                <label class="" for="readVowsNo">No</label>
                            </div>
                        </div>
                    </div>

                    <!-- RINGS -->
                    <div class="mb-3">
                        <label class="form-label">Qui portarà els anells?</label>
                        <input type="text" class="form-control mb-2" id="ringsBearer" name="ringsBearer">

                        <label class="form-label">Voleu que recorri la catifa o els entregui des d’on estigui assentat?</label>
                        <select class="form-select mb-2" id="ringsDelivery" name="ringsDelivery">
                            <option value="catifa">Des de la catifa</option>
                            <option value="bench">Des del banc</option>
                        </select>

                        <div class="alert alert-warning p-2">
                            *Si és un nen especificar quina edat té. En aquest cas els pares ens hauran de buscar durant la copa de benvinguda.
                        </div>
                    </div>

                    <!-- EXIT -->
                    <div class="mb-3">
                        <label class="form-label">Què portareu perquè us llencin els vostres convidats a la sortida?</label>
                        <textarea class="form-control mb-2" id="exitThrowItem" name="exitThrowItem" rows="1"></textarea>
                        <div class="alert alert-warning p-2 mb-2">
                            *Només està permès flor natural, flor seca i/o arròs). Prohibit confeti.
                        </div>

                        <label class="form-label">Com ho porteu? Necessiteu els nostres cistells?</label>
                        <textarea class="form-control" id="exitBaskets" name="exitBaskets" rows="1"></textarea>
                    </div>

                    <div class="alert alert-warning">
                        Per finalitzar la cerimònia, espereu la nostra senyal per començar la sortida pel passadís amb la cançó escollida. Els nuvis pujareu per les escales fins la zona de benvinguda, on us trobareu amb els fotògrafs per començar la sessió (idealment ha de durar uns 20 minuts). Els convidats pujaràn pel camí cap a la zona on se celebrarà l’àpat.
                    </div>

                </div>
            </div>

        </div>
    </div>
    <!-- Ceremony Section -->

    <!-- Appetizer Section -->
    <div class="card mb-4" id="aperitiuSection_management">
        <div class="card-header">
            <h4 class="m-0">Aperitiu</h4>
        </div>
        <div class="card-body">

            <div class="mb-4">
                <label class="form-label">Entrada nuvis aperitiu:</label>
                <p class="small text-muted mb-2">Caminant, cotxe antic, vespa amb sidecar, bengales de fum de colors <em>*a partir de 35 cm*</em>…</p>
                <textarea class="form-control" id="aperitifEntrance" name="aperitifEntrance"
                    rows="2" placeholder="Espai per escriure..."></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Heu pensat en entregar algun regal durant l’aperitiu? Indicar què i per a qui és.</label>
                <textarea class="form-control" id="aperitifGifts" name="aperitifGifts"
                    rows="3" placeholder="Espai per escriure..."></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Heu contractat el servei d’algun proveïdor extern durant l’aperitiu?</label>
                <div class="mb-2">
                    <small>
                        <a href="#" onclick="jQuery('#tab-6-tab').tab('show'); setTimeout(() => document.getElementById('prov_photographers').scrollIntoView(), 300); return false;">(Veure Decoració)</a>
                        <!-- <a href="#" onclick="jQuery('#tab-6-tab').tab('show'); setTimeout(() => document.getElementById('prov_photobooth').scrollIntoView(), 300); return false;">(Veure Fotomaton)</a> /
                        <a href="#" onclick="jQuery('#tab-6-tab').tab('show'); setTimeout(() => document.getElementById('prov_music').scrollIntoView(), 300); return false;">(Veure Música)</a> /
                        <a href="#" onclick="jQuery('#tab-6-tab').tab('show'); setTimeout(() => document.getElementById('prov_others').scrollIntoView(), 300); return false;">(Veure Altres)</a> -->
                    </small>
                </div>
                <textarea class="form-control" id="aperitifProviders" name="aperitifProviders"
                    rows="2" placeholder="Espai per escriure..."></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Si teniu músics contractats: Quanta estona? Comença abans o després de la vostra entrada?</label>
                <textarea class="form-control" id="musiciansTiming" name="musiciansTiming"
                    rows="2" placeholder="Espai per escriure..."></textarea>
                <div class="alert alert-warning mt-2 p-2 small">
                    Recordeu que es pot contractar música ambient tipu jazz, vocalista amb volum de film musical, guitarra, … Però no grups tipu rumba, flamenco... amb volums alts i instruments de percussió.
                </div>
            </div>

            <div class="mt-4 mb-4">
                <h5>EXTRES APERITIU OPCIONALS <a href="#" onclick="jQuery('#tab-5-tab').tab('show'); setTimeout(() => document.getElementById('aperitif_decoration-extra').scrollIntoView(), 300); return false;" class="fs-6">(Tornar a extres )</a></h5>
                <div class="alert alert-light">
                    <div id="review-aperitif-deco-selection">
                        <span class="fw-bold text-muted">NO</span>
                    </div>
                </div>
            </div>

            <div class="mt-4 mb-4">
                <h5>EXTRES MENJAR I BEGUDA OPCIONALS <a href="#" onclick="jQuery('#tab-5-tab').tab('show'); setTimeout(() => document.getElementById('aperitif_food-extra').scrollIntoView(), 300); return false;" class="fs-6">(Tornar a extres )</a></h5>
                <div class="alert alert-light">
                    <div id="review-aperitif-food-selection">
                        <span class="fw-bold text-muted">NO</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Appetizer Section -->

    <!-- Banquet Section -->
    <div class="card mb-4" id="banquetSection_management">
        <div class="card-header">
            <h4 class="m-0">Banquet</h4>
        </div>
        <div class="card-body">
            <?php
            // Extract Banquet Variables for display
            $banquetLocation = isset($saved_data_mgmt['banquetLocation']['value']) ? $saved_data_mgmt['banquetLocation']['value'] : 'interior';
            $banquetParament = isset($saved_data_mgmt['banquetParament']['value']) ? $saved_data_mgmt['banquetParament']['value'] : '';
            $seatingStructure = isset($saved_data_mgmt['seatingStructure']['value']) ? $saved_data_mgmt['seatingStructure']['value'] : '';
            $seatingPapers = isset($saved_data_mgmt['seatingPapers']['value']) ? $saved_data_mgmt['seatingPapers']['value'] : '';
            $minutesChoice = isset($saved_data_mgmt['minutesChoice']['value']) ? $saved_data_mgmt['minutesChoice']['value'] : 'own';
            $minutesLanguage = isset($saved_data_mgmt['minutesLanguage']['value']) ? $saved_data_mgmt['minutesLanguage']['value'] : '';
            $minutesNamesFormat = isset($saved_data_mgmt['minutesNamesFormat']['value']) ? $saved_data_mgmt['minutesNamesFormat']['value'] : '';
            $minutesDateFormat = isset($saved_data_mgmt['minutesDateFormat']['value']) ? $saved_data_mgmt['minutesDateFormat']['value'] : '';
            $minutesPersonalized = isset($saved_data_mgmt['minutesPersonalized']['value']) ? $saved_data_mgmt['minutesPersonalized']['value'] : 'no';
            $tableCenters = isset($saved_data_mgmt['tableCenters']['value']) ? $saved_data_mgmt['tableCenters']['value'] : 'no';
            $floristWork = isset($saved_data_mgmt['floristWork']['value']) ? $saved_data_mgmt['floristWork']['value'] : '';
            $tableIndicators = isset($saved_data_mgmt['tableIndicators']['value']) ? $saved_data_mgmt['tableIndicators']['value'] : 'torre-sever';
            $ownIndicatorsDescription = isset($saved_data_mgmt['ownIndicatorsDescription']['value']) ? $saved_data_mgmt['ownIndicatorsDescription']['value'] : '';
            $guestDetailsToggle = isset($saved_data_mgmt['guestDetailsToggle']['value']) ? $saved_data_mgmt['guestDetailsToggle']['value'] : 'no';
            $guestDetails = isset($saved_data_mgmt['guestDetails']['value']) ? $saved_data_mgmt['guestDetails']['value'] : '';
            $giftMomentsCount = isset($saved_data_mgmt['giftMomentsCount']['value']) ? intval($saved_data_mgmt['giftMomentsCount']['value']) : 0;

            // Cake Variables
            $cakeTasting = isset($saved_data_mgmt['cakeTasting']['value']) ? $saved_data_mgmt['cakeTasting']['value'] : 'no';
            $cakeCutting = isset($saved_data_mgmt['cakeCutting']['value']) ? $saved_data_mgmt['cakeCutting']['value'] : '';
            $cakeToast = isset($saved_data_mgmt['cakeToast']['value']) ? $saved_data_mgmt['cakeToast']['value'] : 'yes';
            $cakeToppers = isset($saved_data_mgmt['cakeToppers']['value']) ? $saved_data_mgmt['cakeToppers']['value'] : 'included';

            // Surprises Variables
            $guestSurprises = isset($saved_data_mgmt['guestSurprises']['value']) ? $saved_data_mgmt['guestSurprises']['value'] : 'no';
            $projectionsPermission = isset($saved_data_mgmt['projectionsPermission']['value']) ? $saved_data_mgmt['projectionsPermission']['value'] : 'no';

            // Party Section
            $partyDiscoTime = isset($saved_data_mgmt['partyDiscoTime']['value']) ? $saved_data_mgmt['partyDiscoTime']['value'] : '';
            $partyFirstDance = isset($saved_data_mgmt['partyFirstDance']['value']) ? $saved_data_mgmt['partyFirstDance']['value'] : 'no';
            $partyFirstDanceMusic = isset($saved_data_mgmt['partyFirstDanceMusic']['value']) ? $saved_data_mgmt['partyFirstDanceMusic']['value'] : '';
            $partyGarter = isset($saved_data_mgmt['partyGarter']['value']) ? $saved_data_mgmt['partyGarter']['value'] : 'no';
            $partyGarterDetails = isset($saved_data_mgmt['partyGarterDetails']['value']) ? $saved_data_mgmt['partyGarterDetails']['value'] : '';
            $partyExtraHours = isset($saved_data_mgmt['partyExtraHours']['value']) ? $saved_data_mgmt['partyExtraHours']['value'] : 'no';
            $partyExtraHoursQty = isset($saved_data_mgmt['partyExtraHoursQty']['value']) ? $saved_data_mgmt['partyExtraHoursQty']['value'] : '';

            // Providers Section
            $provTransport = isset($saved_data_mgmt['provTransport']['value']) ? $saved_data_mgmt['provTransport']['value'] : '';
            $provPet = isset($saved_data_mgmt['provPet']['value']) ? $saved_data_mgmt['provPet']['value'] : '';
            $provMusicCeremony = isset($saved_data_mgmt['provMusicCeremony']['value']) ? $saved_data_mgmt['provMusicCeremony']['value'] : '';
            $provMusicAperitif = isset($saved_data_mgmt['provMusicAperitif']['value']) ? $saved_data_mgmt['provMusicAperitif']['value'] : '';
            $provMusicDisco = isset($saved_data_mgmt['provMusicDisco']['value']) ? $saved_data_mgmt['provMusicDisco']['value'] : '';
            $provPhoto = isset($saved_data_mgmt['provPhoto']['value']) ? $saved_data_mgmt['provPhoto']['value'] : '';
            $provPhotoQty = isset($saved_data_mgmt['provPhotoQty']['value']) ? $saved_data_mgmt['provPhotoQty']['value'] : '';
            $provVideo = isset($saved_data_mgmt['provVideo']['value']) ? $saved_data_mgmt['provVideo']['value'] : '';
            $provVideoQty = isset($saved_data_mgmt['provVideoQty']['value']) ? $saved_data_mgmt['provVideoQty']['value'] : '';
            $provFlorist = isset($saved_data_mgmt['provFlorist']['value']) ? $saved_data_mgmt['provFlorist']['value'] : '';
            $provDecor = isset($saved_data_mgmt['provDecor']['value']) ? $saved_data_mgmt['provDecor']['value'] : '';
            $provIllustration = isset($saved_data_mgmt['provIllustration']['value']) ? $saved_data_mgmt['provIllustration']['value'] : '';
            $provRentals = isset($saved_data_mgmt['provRentals']['value']) ? $saved_data_mgmt['provRentals']['value'] : '';
            $provMaterial = isset($saved_data_mgmt['provMaterial']['value']) ? $saved_data_mgmt['provMaterial']['value'] : '';
            $provPhotobooth = isset($saved_data_mgmt['provPhotobooth']['value']) ? $saved_data_mgmt['provPhotobooth']['value'] : '';
            $provAnimation = isset($saved_data_mgmt['provAnimation']['value']) ? $saved_data_mgmt['provAnimation']['value'] : '';
            $provTattoo = isset($saved_data_mgmt['provTattoo']['value']) ? $saved_data_mgmt['provTattoo']['value'] : '';

            // Optional & Social
            $provBrideHair = isset($saved_data_mgmt['provBrideHair']['value']) ? $saved_data_mgmt['provBrideHair']['value'] : '';
            $provBrideDress = isset($saved_data_mgmt['provBrideDress']['value']) ? $saved_data_mgmt['provBrideDress']['value'] : '';
            $provGroomSuit = isset($saved_data_mgmt['provGroomSuit']['value']) ? $saved_data_mgmt['provGroomSuit']['value'] : '';
            $provGroomShoes = isset($saved_data_mgmt['provGroomShoes']['value']) ? $saved_data_mgmt['provGroomShoes']['value'] : '';
            $provInstaBride = isset($saved_data_mgmt['provInstaBride']['value']) ? $saved_data_mgmt['provInstaBride']['value'] : '';
            $provInstaGroom = isset($saved_data_mgmt['provInstaGroom']['value']) ? $saved_data_mgmt['provInstaGroom']['value'] : '';


            ?>
            <!-- Banquet Location -->
            <div class="mb-3">
                <label class="form-label">Ubicació del banquet - On voleu fer el banquet?</label>
                <div class="d-flex align-items-center gap-5">
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="banquetLocation" id="locationInterior"
                            value="interior" <?php checked($banquetLocation, 'interior'); ?>>
                        <label class="" for="locationInterior">INTERIOR</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="banquetLocation" id="locationExterior"
                            value="exterior" <?php checked($banquetLocation, 'exterior'); ?>>
                        <label class="" for="locationExterior">EXTERIOR</label>
                    </div>
                </div>
            </div>

            <!-- Exterior Warning -->
            <div id="exteriorWarning" class="alert alert-warning" style="display: <?php echo ($banquetLocation === 'exterior') ? 'block' : 'none'; ?>;">
                <h6><strong>En cas de banquet exterior:</strong></h6>
                <p><strong>Previsió de pluja</strong> - En cas que hi hagi previsió de pluja, encara
                    que sigui mínima, en qualsevol moment de l'esdeveniment, l'equip de Torre Sever
                    decidirà, com a molt tard quatre hores abans de la copa de benvinguda, l'espai
                    on se celebrarà el banquet.</p>
                <p>Aquesta decisió es mantindrà encara que finalment no acabi plovent, amb
                    l'objectiu de garantir el correcte funcionament del casament.</p>
                <p><strong>Plà B</strong> - Quan el banquet és exterior, també haureu d'enviar el
                    mateix plànol de taules adaptat al banquet interior.</p>
            </div>

            <div id="interiorSection">

                <!-- Table Planning -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="m-0">Ubicació de les taules</h4>
                    </div>
                    <div class="card-body">
                        <p>Recordeu omplir l'Excel de convidats</p>
                        <p>Utilitzant les indicacions que us enviem adjuntes, haureu de generar el plànol de
                            les taules amb la web de bodes.net per ubicar els comensals.</p>

                        <div class="d-flex gap-3 mb-4 flex-wrap">
                            <a href="#closingDocsSection_management" class="btn btn-outline-primary download-Filebtn">
                                <i class="bi bi-file-earmark-spreadsheet me-2"></i>Descarregar Excel Convidats
                            </a>
                            <a href="#closingDocsSection_management" class="btn btn-outline-primary download-Filebtn">
                                <i class="bi bi-file-earmark-pdf me-2"></i>Instruccions Bodes.net
                            </a>
                        </div>

                        <div class="alert alert-light">
                            <p><strong>Tipus de taules:</strong></p>
                            <ul class="mb-0">
                                <li><strong>Rodones</strong> - Entre 8 i 12 comensals.</li>
                                <li><strong>Allargades</strong> - Entre 14 i 24 comensals. *Consultar
                                    disponibilitat</li>
                                <li><strong>Taula presidencial:</strong> Pot ser rodona o allargada. En
                                    ambdós casos podeu seure només vosaltres dos o acompanyats.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Decoration Included -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="m-0">DECORACIÓ INCLOSA BANQUET <a href="#" onclick="jQuery('#tab-4-tab').tab('show'); setTimeout(() => document.getElementById('banquet-decoration').scrollIntoView(), 300); return false;" class="fs-6">(Tornar a extres )</a></h4>
                    </div>
                    <div class="card-body">
                        <h5></h5>
                        <div class="mb-3">
                            <label class="form-label">Parament inclòs - Voldreu el nostre parament o
                                llogareu material extern?</label>
                            <textarea class="form-control" id="banquetParament" name="banquetParament"
                                rows="2"><?php echo esc_textarea($banquetParament); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Seating Plan -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="m-0">DECORACIÓ BANQUET SEATING <a href="#" onclick="jQuery('#tab-4-tab').tab('show'); setTimeout(() => document.getElementById('stepUp-indoorBanquet').scrollIntoView(), 300); return false;" class="fs-6">(Tornar a extres)</a></h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Quina estructura de seating plan voleu?</label>
                            <input type="text" class="form-control" id="seatingStructure"
                                name="seatingStructure" value="<?php echo esc_attr($seatingStructure); ?>">
                        </div>

                        <div class="mb-4">
                            <h6>Papereria</h6>
                            <label class="form-label">Voleu els nostres papers o els porteu
                                vosaltres?</label>
                            <textarea class="form-control" id="seatingPapers" name="seatingPapers"
                                rows="2"><?php echo esc_textarea($seatingPapers); ?></textarea>
                            <small class="text-muted">Si voleu el nostre, els noms estaràn escrits igual que a l'Excel de convidats que ens haureu enviat.</small>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#modal-7-5" class="text-primary">Aquí teniu una mostra del paper del seating de Torre Sever.</a>
                        </div>

                        <!-- Minutes -->
                        <div class="mb-4">
                            <h6>Minutes</h6>
                            <label class="form-label">Voleu les minutes de Torre Sever o les porteu vosaltres?</label> <a href="#" data-bs-toggle="modal" data-bs-target="#modal-7-6" class="text-primary">Aquí teniu una mostra del disseny de la minuta de Torre Sever.</a>
                            <div class="d-flex align-items-center gap-sm-5 flex-sm-nowrap flex-wrap gap-2 mb-3">
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="minutesChoice" id="minutesTS"
                                        value="torre-sever" <?php checked($minutesChoice, 'torre-sever'); ?>>
                                    <label class="" for="minutesTS">Minutes Torre Sever</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="minutesChoice" id="minutesOwn"
                                        value="own" <?php checked($minutesChoice, 'own'); ?>>
                                    <label class="" for="minutesOwn">Portarem nosaltres</label>
                                </div>
                            </div>

                            <div id="minutesTSOptions" style="display: none;">
                                <div class="mb-3">
                                    <label class="form-label">En quin idioma?</label>
                                    <div class="d-flex align-items-center gap-5">
                                        <div class="form-check mb-0">
                                            <input class="" type="radio" name="minutesLanguage"
                                                id="minutesCatalan" value="catalan">
                                            <label class="" for="minutesCatalan">Català</label>
                                        </div>
                                        <div class="form-check mb-0">
                                            <input class="" type="radio" name="minutesLanguage"
                                                id="minutesSpanish" value="spanish">
                                            <label class="" for="minutesSpanish">Castellà</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Com voleu que posem els vostres noms?</label>
                                    <div class="d-flex align-items-center gap-5">
                                        <div class="form-check mb-0">
                                            <input class="" type="radio" name="minutesNamesFormat"
                                                id="namesAmpersand" value="ampersand">
                                            <label class="" for="namesAmpersand">Berta & Jan</label>
                                        </div>
                                        <div class="form-check mb-0">
                                            <input class="" type="radio" name="minutesNamesFormat"
                                                id="namesI" value="i">
                                            <label class="" for="namesI">Berta i Jan</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Com voleu la data?</label>
                                    <div class="d-flex align-items-center gap-5">
                                        <div class="form-check mb-0">
                                            <input class="" type="radio" name="minutesDateFormat"
                                                id="dateDots" value="dots">
                                            <label class="" for="dateDots">02·Novembre·2026</label>
                                        </div>
                                        <div class="form-check mb-0">
                                            <input class="" type="radio" name="minutesDateFormat"
                                                id="dateSlashes" value="slashes">
                                            <label class="" for="dateSlashes">02/11/2026</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Voleu les minutes personalitzades amb nom del
                                        convidat o porteu marcasitios?</label>
                                    <div class="d-flex align-items-center gap-5">
                                        <div class="form-check mb-0">
                                            <input class="" type="radio" name="minutesPersonalized"
                                                id="minutesPersonalizedYes" value="yes">
                                            <label class="" for="minutesPersonalizedYes">Minutes
                                                personalitzades</label>
                                        </div>
                                        <div class="form-check mb-0">
                                            <input class="" type="radio" name="minutesPersonalized"
                                                id="minutesPersonalizedNo" value="no">
                                            <label class="" for="minutesPersonalizedNo">No cal, portem
                                                marcasitios</label>
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-2">*En cas de portar marcasitios, ho
                                        haureu de portar ordenat per taules. Les minutes es col·loquen sobre
                                        el sotaplat de cada comensal. Si les voleu personalitzades, el nom
                                        estarà escrit igual que a l'Excel de convidats.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table Centers -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="m-0">DECORACIÓ BANQUET CENTRO <a href="#" onclick="jQuery('#tab-4-tab').tab('show'); setTimeout(() => document.getElementById('stepUp-outdoorBanquet').scrollIntoView(), 300); return false;" class="fs-6">(Tornar a extres)</a></h4>
                    </div>
                    <div class="card-body">
                        <?php
                        // Initialize Variables for Table Centers & Numbers
                        // We re-initialize here to be safe and keep context local if needed, adhering to existing pattern if any.
                        $tableNumbersType = isset($saved_data_mgmt['tableNumbersType']['value']) ? $saved_data_mgmt['tableNumbersType']['value'] : '';
                        $tableNumbersDesc = isset($saved_data_mgmt['tableNumbersDesc']['value']) ? $saved_data_mgmt['tableNumbersDesc']['value'] : '';
                        ?>
                        <div class="mb-3">
                            <label class="form-label">Centres de taula - Voleu un centre de taula de Torre
                                Sever? <a href="#" onclick="jQuery('#tab-4-tab').tab('show'); setTimeout(() => document.getElementById('stepUp-outdoorBanquet').scrollIntoView(), 300); return false;" class="fs-6">(Tornar a extres)</a></label>
                            <div class="d-flex align-items-center gap-5">
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="tableCenters" id="centersTS"
                                        value="yes" <?php checked($tableCenters, 'yes'); ?>>
                                    <label class="" for="centersTS">Sí</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="tableCenters" id="centersNo"
                                        value="no" <?php checked($tableCenters, 'no'); ?>>
                                    <label class="" for="centersNo">No</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teniu florista? Què farà? <a href="#" onclick="jQuery('#tab-6-tab').tab('show'); setTimeout(() => document.getElementById('prov_florists').scrollIntoView(), 300); return false;" class="fs-6">(Tornar a extres)</a></label>
                            <textarea class="form-control" id="floristWork" name="floristWork"
                                rows="2"><?php echo esc_textarea($floristWork); ?></textarea>
                        </div>

                        <!-- Indicadors -->
                        <div class="mb-3">
                            <label class="form-label">Indicadors. Voleu els nostres números daurats o porteu vosaltres un altre?</label>
                            <div class="mb-3">
                                <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#modal-7-7" class="ms-1">(Veure Foto)</a> -->
                                <img src="<?php echo esc_url($upload_dir['baseurl'] . '/2026/02/FOTO-7.7.png'); ?>" class="img-fluid rounded w-md-25" alt="Foto 7.7 Indicadors">
                            </div>
                            <div class="d-flex align-items-center gap-5">
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="tableNumbersType" id="tableNumbersGolden" value="golden" <?php checked($tableNumbersType, 'golden'); ?> onchange="document.getElementById('tableNumbersDescWrapper').style.display='none'">
                                    <label class="" for="tableNumbersGolden">Números daurats</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="tableNumbersType" id="tableNumbersOwn" value="own" <?php checked($tableNumbersType, 'own'); ?> onchange="document.getElementById('tableNumbersDescWrapper').style.display='block'">
                                    <label class="" for="tableNumbersOwn">Portem nosaltres</label>
                                </div>
                            </div>

                            <div id="tableNumbersDescWrapper" class="mt-2" style="display: <?php echo ($tableNumbersType === 'own') ? 'block' : 'none'; ?>;">
                                <label class="form-label">Si el porteu vosaltres, com son?</label>
                                <textarea class="form-control" name="tableNumbersDesc" rows="2"><?php echo esc_textarea($tableNumbersDesc); ?></textarea>
                            </div>
                        </div>

                        <!-- <div class="mb-3">
                            <label class="form-label">Indicadors - Voleu els nostres números daurats o
                                porteu vosaltres un altre?</label>
                            <div class="d-flex align-items-center gap-sm-5 gap-2 flex-sm-nowrap flex-wrap mb-2">
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="tableIndicators" id="indicatorsTS"
                                        value="torre-sever" checked>
                                    <label class="" for="indicatorsTS">Números daurats</label>
                                </div>
                                <div class="form-check mb-0s">
                                    <input class="" type="radio" name="tableIndicators" id="indicatorsOwn"
                                        value="own">
                                    <label class="" for="indicatorsOwn">Portem nosaltres</label>
                                </div>
                            </div>
                            <div id="ownIndicatorsDetails" style="display: none;">
                                <input type="text" class="form-control" id="ownIndicatorsDescription"
                                    name="ownIndicatorsDescription"
                                    placeholder="Com són els vostres indicadors?" value="<?php echo esc_attr($ownIndicatorsDescription); ?>">
                            </div>
                        </div> -->
                    </div>
                </div>

                <!-- DETALLS PELS CONVIDATS - ADD AFTER BANQUET SECTION -->
                <div class="card mb-4">
                    <div class="card-header" id="detailsGuestsSection_management">
                        <h4 class="m-0">DETALLS PELS CONVIDATS A LA TAULA</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Hi haurà detalls a les taules pels convidats?</label>
                            <div class="d-flex align-items-center gap-5 mb-2">
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="guestDetailsToggle" id="guestDetailsYes" value="yes" <?php checked($guestDetailsToggle, 'yes'); ?>>
                                    <label class="" for="guestDetailsYes">Sí</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="guestDetailsToggle" id="guestDetailsNo" value="no" <?php checked($guestDetailsToggle, 'no'); ?>>
                                    <label class="" for="guestDetailsNo">No</label>
                                </div>
                            </div>

                            <div id="guestDetailsContainer" style="display: none;">
                                <textarea class="form-control" id="guestDetails" name="guestDetails" rows="3"
                                    placeholder="Detalleu què heu pensat regalar i si són tots els detalls iguals o no..."><?php echo esc_textarea($guestDetails); ?></textarea>
                                <small class="text-muted d-block mt-2">En el cas que els detalls siguin diferents,
                                    cal que els porteu separats per taules.</small>
                                <small class="text-muted d-block">*Si voleu deixar algun detall extra a alguns
                                    convidats, cal especificar-ho a l'Excel de convidats, portar-los separats per
                                    taula i marcats amb el nom de la persona.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ENTREGUES DE REGALS -->
                <div class="card mb-4">
                    <div class="card-header" id="giftDeliveriesSection_management">
                        <h4 class="m-0">ENTREGUES DE REGALS</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Quants moments d'entregues hi hauran durant
                                l'àpat?</label>
                            <input type="number" class="form-control" id="giftMomentsCount"
                                name="giftMomentsCount" min="0" max="4" value="<?php echo esc_attr($giftMomentsCount); ?>">
                            <small class="text-muted">*Us recomanem que hi hagin màxim 4 moments/cançons, podeu
                                ajuntar grups si voleu fer-ne més (per exemple, tots els pares alhora).</small>
                        </div>

                        <div id="giftMomentsContainer" class="mt-3">
                            <?php for ($i = 1; $i <= $giftMomentsCount; $i++):
                                $name = isset($saved_data_mgmt["giftMoment_{$i}_name"]["value"]) ? $saved_data_mgmt["giftMoment_{$i}_name"]["value"] : "";
                                $who = isset($saved_data_mgmt["giftMoment_{$i}_who"]["value"]) ? $saved_data_mgmt["giftMoment_{$i}_who"]["value"] : "";
                                $to = isset($saved_data_mgmt["giftMoment_{$i}_to"]["value"]) ? $saved_data_mgmt["giftMoment_{$i}_to"]["value"] : "";
                                $song = isset($saved_data_mgmt["giftMoment_{$i}_song"]["value"]) ? $saved_data_mgmt["giftMoment_{$i}_song"]["value"] : "";
                            ?>
                                <div class="card card-body bg-light mb-3 border">
                                    <h6 class="fw-bold mb-2">Moment Regal <?php echo $i; ?></h6>
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <label class="small text-muted">Nom del moment</label>
                                            <input type="text" class="form-control form-control-sm" name="giftMoment_<?php echo $i; ?>_name" placeholder="Ex: Entrega rams" value="<?php echo esc_attr($name); ?>">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="small text-muted">En quin moment es fa el regal?</label>
                                            <input type="text" class="form-control form-control-sm" name="giftMoment_<?php echo $i; ?>_who" placeholder="Ex: Pares" value="<?php echo esc_attr($who); ?>">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="small text-muted">A qui es fa?</label>
                                            <input type="text" class="form-control form-control-sm" name="giftMoment_<?php echo $i; ?>_to" placeholder="Ex: Nuvis" value="<?php echo esc_attr($to); ?>">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="small text-muted">Cançó</label>
                                            <input type="text" class="form-control form-control-sm" name="giftMoment_<?php echo $i; ?>_song" placeholder="Ex: Títol" value="<?php echo esc_attr($song); ?>">
                                        </div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <div class="alert alert-info mt-3">
                            <p class="mb-0">Tant el detall dels convidats com els regals que heu d'entregar, ens
                                ho haureu de portar la mateixa setmana del casament entre setmana a Torre Sever.
                                Torre Sever no es farà càrrec del material que porteu a la finca.</p>
                        </div>
                    </div>
                </div>

                <!-- PASTÍS SECTION - COMPLETE VERSION -->
                <div class="card mb-4">
                    <div class="card-header" id="cakeSection_management">
                        <h4 class="m-2">PASTÍS</h4>
                        <p class="mb-3">La prova del pastís es fa a l'obrador de la Dulce EMY.</p>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <p class="mb-0">L'obrador del pastís és <strong>Dulce Emy</strong>, heu de contactar
                                amb la Noemí per anar a fer el tast.</p>
                            <p class="mb-0"><strong>Telf. 625 69 01 33</strong>. Contactar a principis de Gener.
                            </p>
                        </div>

                        <!-- <div class="mb-3">
                            <label class="form-label">Si hi ha sorpreses...</label>
                            <div class="d-flex align-items-center gap-4">
                                <div class="form-check">
                                    <input class="" type="radio" name="guestSurprises" id="guestSurprisesYes" value="yes" <?php checked($guestSurprises, 'yes'); ?>>
                                    <label class="form-check-label" for="guestSurprisesYes">Sí</label>
                                </div>
                                <div class="form-check">
                                    <input class="" type="radio" name="guestSurprises" id="guestSurprisesNo" value="no" <?php checked($guestSurprises, 'no'); ?>>
                                    <label class="form-check-label" for="guestSurprisesNo">No</label>
                                </div>
                            </div>
                        </div> -->

                        <div id="guestSurprisesWarning" class="alert alert-warning <?php echo ($guestSurprises === 'yes') ? '' : 'd-none'; ?>">
                            <i class="bi bi-info-circle-fill me-2"></i> En cas afirmatiu, heu de saber que si les sorpreses s'allarguen, l'esdeveniment acabarà igualment a l'hora prevista o bé s'haurà d'abonar un pagament extra.
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Teniu programada la prova de pastís?</label>
                            <div class="d-flex align-items-center gap-5">
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="cakeTasting" id="tastingYes" value="yes" <?php checked($cakeTasting, 'yes'); ?>>
                                    <label class="" for="tastingYes">Sí</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="cakeTasting" id="tastingNo" value="no" <?php checked($cakeTasting, 'no'); ?>>
                                    <label class="" for="tastingNo">No</label>
                                </div>
                            </div>
                        </div>


                        <!-- <div class="mb-3">
                            <label class="form-label">Voleu ninots pel pastís?</label>
                            <div class="d-flex flex-wrap align-items-center column-gap-4">
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="cakeToppers" id="toppersNone" value="none" <?php checked($cakeToppers, 'none'); ?>>
                                    <label class="form-check-label" for="toppersNone">No volem ninots</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="cakeToppers" id="toppersStandard" value="standard" <?php checked($cakeToppers, 'standard'); ?>>
                                    <label class="form-check-label" for="toppersStandard">Ninots clàssics de nuvis</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="cakeToppers" id="toppersDolls" value="dolls" <?php checked($cakeToppers, 'dolls'); ?>>
                                    <label class="form-check-label" for="toppersDolls">Ninots amb extra que us fa la Dulce Emy</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="cakeToppers" id="toppersOwn" value="own" <?php checked($cakeToppers, 'own'); ?>>
                                    <label class="form-check-label" for="toppersOwn">Portarem els nostres ninots</label>
                                </div>
                            </div>
                            <div id="dulceEmyInfo" class="alert alert-info mt-2 <?php echo ($cakeToppers === 'dolls') ? '' : 'd-none'; ?>">
                                <small>Contacteu amb la Dulce Emy per personalitzar els vostres ninots.</small>
                            </div>
                        </div> -->

                        <div class="mb-3">
                            <label class="form-label">Com voleu tallar el pastís?</label>
                            <div class="d-flex flex-wrap align-items-center column-gap-4">
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="cakeCutting" id="cutCatana"
                                        value="catana" <?php checked($cakeCutting, 'catana'); ?>>
                                    <label class="" for="cutCatana">Catana</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="cakeCutting" id="cutKnife"
                                        value="ganivet" <?php checked($cakeCutting, 'ganivet'); ?>>
                                    <label class="" for="cutKnife">Ganivet</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="cakeCutting" id="cutSpoon"
                                        value="cullera" <?php checked($cakeCutting, 'cullera'); ?>>
                                    <label class="" for="cutSpoon">Tastareu amb una cullera</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Fareu un brindis d'agraïment després del tall?</label>
                            <div class="d-flex align-items-center gap-5">
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="cakeToast" id="toastYes" value="yes" <?php checked($cakeToast, 'yes'); ?>>
                                    <label class="" for="toastYes">Sí</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="" type="radio" name="cakeToast" id="toastNo" value="no" <?php checked($cakeToast, 'no'); ?>>
                                    <label class="" for="toastNo">No</label>
                                </div>
                            </div>
                            <small class="text-muted">*Us recomanem que sí!</small>
                        </div>

                        <div class="mt-4">
                            <h5>Toppers del pastís</h5>
                            <p>Aquest és el pastís de presentació amb els toppers de Torre Sever que està
                                inclòs. Per qualsevol petició diferent del que ja teniu inclòs ho parleu amb la Noemí el
                                dia del tast i ella us ho pressupostarà.
                                <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#modal-7-8" class="text-primary"><i class="bi bi-camera-fill"></i> Veure Foto</a> -->
                            </p>
                            <div class="mb-3"><img src="<?php echo esc_url($upload_dir['baseurl'] . '/2026/02/FOTO-7.8.png'); ?>" class="img-fluid rounded" alt="Foto 7.8 Toppers"></div>

                            <div class="mb-3">
                                <label class="form-label">Quins toppers heu escollit?</label>
                                <div class="d-flex flex-wrap align-items-center gap-5">
                                    <div class="form-check mb-0">
                                        <input class="" type="radio" name="cakeToppers" id="toppersIncluded"
                                            value="included" <?php checked($cakeToppers, 'included'); ?>>
                                        <label class="" for="toppersIncluded">Toppers de fusta Mrs & Miss inclosos
                                            amb el pastís</label>
                                    </div>
                                    <div class="form-check mb-0">
                                        <input class="" type="radio" name="cakeToppers" id="toppersDolls"
                                            value="dolls" <?php checked($cakeToppers, 'dolls'); ?>>
                                        <label class="" for="toppersDolls">Ninots amb extra que us fa la Dulce
                                            Emy</label>
                                    </div>
                                    <div class="form-check mb-0">
                                        <input class="" type="radio" name="cakeToppers" id="toppersOwn" value="own" <?php checked($cakeToppers, 'own'); ?>>
                                        <label class="" for="toppersOwn">Toppers que portareu vosaltres</label>
                                    </div>
                                    <div class="form-check mb-0">
                                        <input class="" type="radio" name="cakeToppers" id="toppersNone"
                                            value="none" <?php checked($cakeToppers, 'none'); ?>>
                                        <label class="" for="toppersNone">No voleu toppers en el pastís</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PASTÍS SECTION - COMPLETE VERSION -->
                <div class="card mb-4">
                    <div class="card-header" id="">
                        <h4 class="m-2">EXTRES BANQUET <a href="#" onclick="jQuery('#tab-5-tab').tab('show'); setTimeout(() => document.getElementById('banquet_extras-extra').scrollIntoView(), 300); return false;" class="fs-6">(Tornar a extres)</a></h4>
                    </div>
                    <div class="card-body">
                        <!-- Review Previous Selection -->
                        <div id="review-banquet-extras-selection" class="mb-3"></div>
                    </div>
                </div>
            </div>


        </div>
    </div>
    <!-- Banquet Section -->

    <!-- SORPRESES DELS CONVIDATS - ADD AFTER PASTÍS -->
    <div class="card mb-4" id="surprisesGuestsSection_management">
        <div class="card-header">
            <h4 class="m-0">SORPRESES DELS CONVIDATS</h4>
        </div>
        <div class="card-body">
            <div class="alert alert-warning">
                <p class="mb-0">Si hi ha sorpreses per part dels convidats, és possible que
                    augmentin la duració de l'aperitiu i/o el banquet. En aquest cas, encara que es
                    retardi l'hora d'entrada a la discoteca, l'esdeveniment acabarà igualment a
                    l'hora prevista.</p>
            </div>

            <div class="mb-3">
                <label class="form-label">Doneu permís perquè els vostres convidats us facin
                    sorpreses?</label>
                <div class="d-flex align-items-center gap-5">
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="guestSurprises" id="surprisesYes"
                            value="yes" <?php checked($guestSurprises, 'yes'); ?>>
                        <label class="" for="surprisesYes">Sí</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="guestSurprises" id="surprisesNo"
                            value="no" <?php checked($guestSurprises, 'no'); ?>>
                        <label class="" for="surprisesNo">No</label>
                    </div>
                </div>
                <small class="text-muted d-block mt-2">En cas afirmatiu, si els vostres convidats us
                    volen fer una sorpresa que requereixi una organització previa o afecti al nostre
                    servei, han de contactar amb Torre Sever dues setmanes abans de la data del
                    casament enviant un email a <strong>gestio@torresever.com</strong>. Si hi ha
                    sorpreses espontànies el mateix dia del casament, l'equip de Torre Sever es
                    reserva el dret de negar-les.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Doneu permís perquè els vostres convidats facin
                    projeccions sorpreses durant el casament?</label>
                <div class="d-flex align-items-center gap-5">
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="projectionsPermission"
                            id="projectionsYes" value="yes" <?php checked($projectionsPermission, 'yes'); ?>>
                        <label class="" for="projectionsYes">Sí</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="projectionsPermission" id="projectionsNo"
                            value="no" <?php checked($projectionsPermission, 'no'); ?>>
                        <label class="" for="projectionsNo">No</label>
                    </div>
                </div>
                <small class="text-muted d-block mt-2">*Si hi ha algún convidat que vulgui projectar
                    algun video sorpresa per vosaltres, haurà de contactar prèviament amb nosaltres
                    i fer el pagament del servei.</small>
            </div>
        </div>
    </div>

    <!-- PARTY EXTRAS -  NEW SECTION -->
    <div class="card mb-4" id="extrasDiscoBarSection_management">
        <div class="card-header bg-light">
            <h4 class="m-0 text-dark"><i class="bi bi-music-note-beamed me-2"></i>EXTRES DISCOTECA I BARRA LLIURE</h4>
        </div>
        <div class="card-body">

            <div class="mb-4">
                <label class="form-label fw-bold">Hora inici discoteca:</label>
                <div class="input-group" style="max-width: 250px;">
                    <span class="input-group-text"><i class="bi bi-clock"></i></span>
                    <input type="time" class="form-control" name="partyDiscoTime" value="<?php echo esc_attr($partyDiscoTime); ?>">
                </div>
                <div class="form-text mt-1 text-muted fst-italic">Aquest apartat l’omplirà Torre Sever a la següent reunió.</div>
            </div>

            <div class="alert alert-secondary border-0 bg-light p-3 mb-4">
                <p class="mb-2"><strong>El ball es celebrarà dins de la discoteca.</strong></p>
                <p class="mb-0 small">Hi ha la possibilitat d’ampliar el servei de discoteca i barra lliure per un preu fix per cada hora que s’ampliï. En el cas que es vulgui ampliar 1 hora més, caldrà avisar-ho mínim 30 minuts abans de l’hora acordada de fi de festa i fer el pagament al moment.</p>
            </div>

            <!-- First Dance -->
            <div class="mb-4 bg-white p-3 rounded border">
                <label class="form-label fw-bold mb-3">Fareu ball nupcial per iniciar la festa?</label>
                <div class="d-flex align-items-center gap-5">
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="partyFirstDance" id="partyFirstDanceYes" value="yes" <?php checked($partyFirstDance, 'yes'); ?>>
                        <label class="" for="partyFirstDanceYes">Sí</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="partyFirstDance" id="partyFirstDanceNo" value="no" <?php checked($partyFirstDance, 'no'); ?>>
                        <label class="" for="partyFirstDanceNo">No</label>
                    </div>
                </div>
                <div id="partyFirstDanceDetails" class="<?php echo ($partyFirstDance === 'yes') ? '' : 'd-none'; ?>">
                    <label class="form-label small text-muted">La música comença abans d’entrar a la discoteca o parem música, entreu, us col·loqueu i després comença la cançó?</label>
                    <textarea class="form-control" name="partyFirstDanceMusic" rows="2" placeholder="Expliqueu com voleu fer-ho..."><?php echo esc_textarea($partyFirstDanceMusic); ?></textarea>
                </div>
            </div>

            <!-- Garter -->
            <div class="mb-4 bg-white p-3 rounded border">
                <label class="form-label fw-bold mb-3">Voleu fer entrega de la lliga?</label>
                <div class="d-flex align-items-center gap-5">
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="partyGarter" id="partyGarterYes" value="yes" <?php checked($partyGarter, 'yes'); ?>>
                        <label class="" for="partyGarterYes">Sí</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="partyGarter" id="partyGarterNo" value="no" <?php checked($partyGarter, 'no'); ?>>
                        <label class="" for="partyGarterNo">No</label>
                    </div>
                </div>
                <div id="partyGarterContainer" class="<?php echo ($partyGarter === 'yes') ? '' : 'd-none'; ?>">
                    <label class="form-label small text-muted">Com ho voleu fer i a qui li entregareu?</label>
                    <textarea class="form-control" name="partyGarterDetails" rows="2" placeholder="Detalls de l'entrega..."><?php echo esc_textarea($partyGarterDetails); ?></textarea>
                </div>
            </div>

            <!-- Extra Hours -->
            <div class="mb-4 bg-white p-3 rounded border">
                <label class="form-label fw-bold mb-3">Teniu previst afegir hores extres de discoteca?</label>
                <div class="d-flex align-items-center gap-5">
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="partyExtraHours" id="partyExtraHoursYes" value="yes" <?php checked($partyExtraHours, 'yes'); ?>>
                        <label class="" for="partyExtraHoursYes">Sí</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="" type="radio" name="partyExtraHours" id="partyExtraHoursNo" value="no" <?php checked($partyExtraHours, 'no'); ?>>
                        <label class="" for="partyExtraHoursNo">No</label>
                    </div>
                </div>
                <div id="partyExtraHoursContainer" class="<?php echo ($partyExtraHours === 'yes') ? '' : 'd-none'; ?>">
                    <label class="form-label small text-muted">Quantes hores?</label>
                    <select class="form-select w-auto" name="partyExtraHoursQty">
                        <option value="1" <?php selected($partyExtraHoursQty, '1'); ?>>1 hora extra</option>
                        <option value="2" <?php selected($partyExtraHoursQty, '2'); ?>>2 hores extres</option>
                        <option value="3" <?php selected($partyExtraHoursQty, '3'); ?>>3 hores extres</option>
                        <option value="4" <?php selected($partyExtraHoursQty, '4'); ?>>4 hores extres (màxim)</option>
                    </select>
                </div>
            </div>

            <hr class="my-4">

            <h5 class="fw-bold mb-3">EXTRES OPCIONALS DISCOTECA <a href="#" onclick="jQuery('#tab-5-tab').tab('show');" class="text-primary"><i class="bi bi-pencil-square fs-6"></i></a></h5>
            <div id="review-party-extras-selection" class="mb-3">
                <!-- Content populated by JS mirrorOptions / syncSelectedSummary -->
            </div>
            <input type="hidden" name="partyExtrasSyncTarget" value="true"> <!-- Helper hook if needed -->
        </div>
    </div>
    <!-- PARTY EXTRAS -  NEW SECTION -->

    <!-- EXTERNAL SUPPLIERS -->
    <div class="card mb-4" id="externalSuppliersSection_management">
        <div class="card-header bg-light">
            <h4 class="m-0 text-dark"><i class="bi bi-music-note-beamed me-2"></i>PROVEÏDORS EXTERNS</h4>
        </div>
        <div class="card-body">
            <?php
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

            foreach ($external_services as $key => $service):
                $type_val = isset($saved_data_mgmt["extProv_{$key}_type"]['value']) ? $saved_data_mgmt["extProv_{$key}_type"]['value'] : 'none';
                $ext_name = isset($saved_data_mgmt["extProv_{$key}_name"]['value']) ? $saved_data_mgmt["extProv_{$key}_name"]['value'] : '';
                $ext_phone = isset($saved_data_mgmt["extProv_{$key}_phone"]['value']) ? $saved_data_mgmt["extProv_{$key}_phone"]['value'] : '';
                $ext_ig = isset($saved_data_mgmt["extProv_{$key}_ig"]['value']) ? $saved_data_mgmt["extProv_{$key}_ig"]['value'] : '';
            ?>
                <div class="mb-4 bg-white p-3 rounded border">
                    <label class="form-label fw-bold mb-3"><?php echo esc_html($service['label']); ?></label>
                    <div class="d-flex flex-wrap align-items-center gap-4 mb-3">
                        <div class="form-check mb-0">
                            <input class="ext-prov-type" type="radio" name="extProv_<?php echo $key; ?>_type" id="extProv_<?php echo $key; ?>_our" value="our" <?php checked($type_val, 'our'); ?> data-key="<?php echo $key; ?>">
                            <label class="form-check-label" for="extProv_<?php echo $key; ?>_our">Nostre Proveïdor</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="ext-prov-type" type="radio" name="extProv_<?php echo $key; ?>_type" id="extProv_<?php echo $key; ?>_external" value="external" <?php checked($type_val, 'external'); ?> data-key="<?php echo $key; ?>">
                            <label class="form-check-label" for="extProv_<?php echo $key; ?>_external">Proveïdor Extern</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="ext-prov-type" type="radio" name="extProv_<?php echo $key; ?>_type" id="extProv_<?php echo $key; ?>_none" value="none" <?php checked($type_val, 'none'); ?> data-key="<?php echo $key; ?>">
                            <label class="form-check-label" for="extProv_<?php echo $key; ?>_none">No és necessari</label>
                        </div>
                    </div>

                    <div id="extProv_<?php echo $key; ?>_our_container" class="ext-prov-container <?php echo ($type_val === 'our') ? '' : 'd-none'; ?>">
                        <div class="">
                            <div class="mb-2"><i class="bi bi-info-circle me-1"></i> Seleccionat a la pestanya de <strong>Proveïdors</strong>:</div>
                            <div id="review-prov-sync-<?php echo $key; ?>">
                                <span class="text-muted fst-italic">Carregant proveïdors...</span>
                            </div>
                        </div>
                    </div>

                    <div id="extProv_<?php echo $key; ?>_external_container" class="ext-prov-container external-provider-repeater <?php echo ($type_val === 'external') ? '' : 'd-none'; ?>">
                        <div class="external-provider-rows" data-base-name="extProv_<?php echo $key; ?>">
                            <?php
                            // Handle both legacy string and new array format (try [] key first, fallback to non-[] key)
                            $raw_name  = isset($saved_data_mgmt["extProv_{$key}_name[]"]['value'])  ? $saved_data_mgmt["extProv_{$key}_name[]"]['value']
                                : (isset($saved_data_mgmt["extProv_{$key}_name"]['value'])   ? $saved_data_mgmt["extProv_{$key}_name"]['value']   : '');
                            $raw_phone = isset($saved_data_mgmt["extProv_{$key}_phone[]"]['value']) ? $saved_data_mgmt["extProv_{$key}_phone[]"]['value']
                                : (isset($saved_data_mgmt["extProv_{$key}_phone"]['value'])  ? $saved_data_mgmt["extProv_{$key}_phone"]['value']  : '');
                            $raw_ig    = isset($saved_data_mgmt["extProv_{$key}_ig[]"]['value'])    ? $saved_data_mgmt["extProv_{$key}_ig[]"]['value']
                                : (isset($saved_data_mgmt["extProv_{$key}_ig"]['value'])     ? $saved_data_mgmt["extProv_{$key}_ig"]['value']     : '');

                            $ext_names = is_array($raw_name) ? $raw_name : (!empty($raw_name) ? [$raw_name] : []);
                            $ext_phones = is_array($raw_phone) ? $raw_phone : (!empty($raw_phone) ? [$raw_phone] : []);
                            $ext_igs = is_array($raw_ig) ? $raw_ig : (!empty($raw_ig) ? [$raw_ig] : []);

                            $max_rows = max(count($ext_names), count($ext_phones), count($ext_igs), 1);

                            for ($i = 0; $i < $max_rows; $i++):
                                $n = isset($ext_names[$i]) ? $ext_names[$i] : '';
                                $p = isset($ext_phones[$i]) ? $ext_phones[$i] : '';
                                $ig = isset($ext_igs[$i]) ? $ext_igs[$i] : '';
                            ?>
                                <div class="external-provider-row mb-3 p-2 border rounded bg-light position-relative">
                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="remove-external-provider" title="Eliminar">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <label class="form-label small mb-1">Nom</label>
                                            <input type="text" class="form-control form-control-sm" name="extProv_<?php echo $key; ?>_name[]" value="<?php echo esc_attr($n); ?>" placeholder="Nom del proveïdor">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small mb-1">Telèfon</label>
                                            <input type="tel" class="form-control form-control-sm" name="extProv_<?php echo $key; ?>_phone[]" value="<?php echo esc_attr($p); ?>" placeholder="Telèfon">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small mb-1">Instagram (@)</label>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">@</span>
                                                <input type="text" class="form-control" name="extProv_<?php echo $key; ?>_ig[]" value="<?php echo esc_attr($ig); ?>" placeholder="usuari">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-external-provider">
                            <i class="bi bi-plus-circle me-1"></i> Afegir Proveïdor
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Optional Bride/Groom Details -->
            <div class="mt-5 border-top pt-4">
                <h5 class="fw-bold mb-4">DETALLS OPCIONALS I XARXES SOCIALS</h5>

                <div class="row g-4">
                    <!-- Bride -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded border h-100">
                            <h6 class="fw-bold mb-3 d-flex align-items-center"><i class="bi bi-person-heart me-2 text-danger"></i>LA NÚVIA</h6>
                            <div class="mb-3">
                                <label class="form-label small">Perruqueria</label>
                                <input type="text" class="form-control form-control-sm" name="bride_hairdressing" value="<?php echo isset($saved_data_mgmt['bride_hairdressing']['value']) ? esc_attr($saved_data_mgmt['bride_hairdressing']['value']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Maquillatge</label>
                                <input type="text" class="form-control form-control-sm" name="bride_makeup" value="<?php echo isset($saved_data_mgmt['bride_makeup']['value']) ? esc_attr($saved_data_mgmt['bride_makeup']['value']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Vestit</label>
                                <input type="text" class="form-control form-control-sm" name="bride_dress" value="<?php echo isset($saved_data_mgmt['bride_dress']['value']) ? esc_attr($saved_data_mgmt['bride_dress']['value']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Sabatilles</label>
                                <input type="text" class="form-control form-control-sm" name="bride_shoes" value="<?php echo isset($saved_data_mgmt['bride_shoes']['value']) ? esc_attr($saved_data_mgmt['bride_shoes']['value']) : ''; ?>">
                            </div>
                            <div class="mb-0">
                                <label class="form-label small">Instagram (@)</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">@</span>
                                    <input type="text" class="form-control" name="bride_instagram_handle" value="<?php echo isset($saved_data_mgmt['bride_instagram_handle']['value']) ? esc_attr($saved_data_mgmt['bride_instagram_handle']['value']) : ''; ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Groom -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded border h-100">
                            <h6 class="fw-bold mb-3 d-flex align-items-center"><i class="bi bi-person-check me-2 text-primary"></i>EL NUVI</h6>
                            <div class="mb-3">
                                <label class="form-label small">Perruqueria</label>
                                <input type="text" class="form-control form-control-sm" name="groom_hairdressing" value="<?php echo isset($saved_data_mgmt['groom_hairdressing']['value']) ? esc_attr($saved_data_mgmt['groom_hairdressing']['value']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Maquillatge</label>
                                <input type="text" class="form-control form-control-sm" name="groom_makeup" value="<?php echo isset($saved_data_mgmt['groom_makeup']['value']) ? esc_attr($saved_data_mgmt['groom_makeup']['value']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Traje</label>
                                <input type="text" class="form-control form-control-sm" name="groom_suit" value="<?php echo isset($saved_data_mgmt['groom_suit']['value']) ? esc_attr($saved_data_mgmt['groom_suit']['value']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Sabates</label>
                                <input type="text" class="form-control form-control-sm" name="groom_shoes" value="<?php echo isset($saved_data_mgmt['groom_shoes']['value']) ? esc_attr($saved_data_mgmt['groom_shoes']['value']) : ''; ?>">
                            </div>
                            <div class="mb-0">
                                <label class="form-label small">Instagram (@)</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">@</span>
                                    <input type="text" class="form-control" name="groom_instagram_handle" value="<?php echo isset($saved_data_mgmt['groom_instagram_handle']['value']) ? esc_attr($saved_data_mgmt['groom_instagram_handle']['value']) : ''; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-secondary mt-4 mb-0 small border-0 py-2">
                    <i class="bi bi-info-circle me-2"></i>Aquests perfils d'Instagram s'utilitzaran exclusivament per si voleu que us etiquetem en les publicacions de Torre Sever.
                </div>
            </div>
        </div>
    </div>
    <!-- EXTERNAL SUPPLIERS -->

    <!-- SORTIDA DE TORRE SEVER - UPDATED -->
    <div class="card mb-4" id="exitTorreSeverSection_management">
        <div class="card-header bg-light">
            <h4 class="m-0 text-dark">SORTIDA DE TORRE SEVER</h4>
        </div>
        <div class="card-body">

            <div class="alert alert-light border mb-4">
                <p><strong>NOMÉS INFORMATIU, NO HAN DE SELECCIONAR RES</strong></p>
                <p><strong>L’hora de sortida de Torre Sever serà:</strong></p>
                <ul class="mb-2">
                    <li>Si <strong>NO</strong> celebreu la cerimònia amb nosaltres: <strong>7 hores després de l’inici de la copa de benvinguda</strong></li>
                    <li>Si celebreu la cerimònia amb nosaltres: <strong>8 hores després de l’inici de la copa de benvinguda</strong></li>
                </ul>
                <p class="mb-0">En cas de contractar hores extres de barra lliure i discoteca, l’hora de sortida s’ampliarà segons les hores pagades. És possible ampliar la discoteca fins a 30 minuts abans de l’hora de sortida pactada.</p>
            </div>

            <div class="alert alert-warning text-center p-4 mb-4">
                <h3 class="fw-bold m-0"><i class="bi bi-clock-history me-2"></i> Un cop finalitzi la discoteca tindreu com a màxim 30 minuts per sortir de la finca amb els vostres convidats.</h3>
            </div>

            <!-- Rules Block (Highlighted in Yellow as requested) -->
            <div class="alert alert-warning">
                <h6 class="fw-bold mb-3">Normes de sortida:</h6>
                <ul>
                    <li>La sortida dels vehicles que estiguin a l’aparcament serà per la porta principal.</li>
                    <li>No està permès deixar cap vehicle dins les instal·lacions de Torre Sever.</li>
                    <li>En el cas que tingueu contractat servei de bus, acordarem amb el conductor del bus que la recollida sigui al costat de la discoteca i haurà d’estar a la finca vint minuts d’antelació a l’hora de sortida. A l’hora de sortida han de marxar tots els convidats, no està permès fer més d’un viatge amb busos ni taxis.</li>
                    <li>En el cas que desaparegui o es produeixi qualsevol desperfecte en el material i/o instal·lacions de Torre Sever, la parella s’haurà de fer càrrec del cost de la seva reposició.</li>
                </ul>

                <h6 class="fw-bold mt-4"><i class="bi bi-exclamation-triangle-fill me-2"></i> PROHIBICIONS:</h6>
                <p>No està permès llençar globus que no siguin biodegradables, confetti, cohets, petards o utilitzar sirenes o megàfons.</p>

                <h6 class="fw-bold mt-4">Recollida de Material:</h6>
                <p>Tot el material que porteu pel dia del casament us l’haureu d’endur el mateix dia del casament (excepte coses voluminoses, que haurem d’acordar un dia de la setmana següent per la seva recollida).</p>
                <p>Per tal de facilitar-vos la feina, Torre Sever anirà recollint aquest material durant l'esdeveniment i el tindreu preparat per quan acabi la discoteca perquè algú dels vostres convidats es faci càrrec per endur-se’l.</p>
                <p class="fst-italic">Torre Sever no es farà responsable del material que porteu, en cas de pèrdua o desperfectes.</p>
            </div>
        </div>
    </div>

    <!-- DOCUMENTS PEL TANCAMENT - UPDATED -->
    <div class="card mb-4" id="closingDocsSection_management">
        <div class="card-header bg-light">
            <h4 class="m-0 text-dark">DOCUMENTS PEL TANCAMENT</h4>
        </div>
        <div class="card-body">

            <div class="row">
                <!-- 1. GUIÓ CASAMENT -->
                <div class="col-12 mb-4">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-0">Guió casament omplert</h6>
                            <small class="text-muted">Aquest document que esteu omplint ara mateix.</small>
                        </div>
                    </div>
                </div>

                <!-- 2. EXCEL CONVIDATS -->
                <div class="col-md-6 mb-4">
                    <div class="doc-item border rounded p-3 h-100 bg-white" data-doc="excel_guests">
                        <h6 class="fw-bold mb-2">Excel de convidats</h6>
                        <p class="small text-muted mb-3">Si us plau, descarregueu la plantilla, ompliu-la i torneu-la a penjar.</p>

                        <div class="doc-upload custom-file-upload">
                            <label class="form-label small fw-bold">Penjar Excel completat:</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text btn btn-outline-primary mb-0 d-flex" for="doc_excel_guests">
                                    <i class="bi bi-upload me-2"></i><?php _e('Choose File', 'hello-elementor-child'); ?>
                                </label>
                                <input type="file" id="doc_excel_guests" class="form-control d-none file-input-translated" accept=".xlsx, .xls, .csv">
                                <span class="form-control file-name-display text-muted small"><?php _e('No file chosen', 'hello-elementor-child'); ?></span>
                            </div>
                            <small class="timer-text d-block mt-1 text-danger"></small>
                        </div>
                        <div class="doc-status mt-2 small"></div>
                    </div>
                </div>

                <!-- 3. PLANOL TAULES -->
                <div class="col-md-6 mb-4">
                    <div class="doc-item border rounded p-3 h-100 bg-white" data-doc="table_plan">
                        <h6 class="fw-bold mb-2">Plànol de taules</h6>
                        <p class="small text-muted mb-3">Fet amb bodes.net (si és exterior, també pla B interior).</p>

                        <div class="mb-3">
                            <a href="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/ARXIU 7.4.1.jpg'); ?>" target="_blank" class="btn btn-sm btn-outline-primary w-100 mb-2" download>
                                <i class="bi bi-download me-2"></i> Descarregar Plànol de taules
                            </a>
                        </div>

                        <div class="doc-upload custom-file-upload">
                            <label class="form-label small fw-bold">Penjar Plànol (PDF/JPG):</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text btn btn-outline-primary mb-0 d-flex" for="doc_table_plan">
                                    <i class="bi bi-upload me-2"></i><?php _e('Choose File', 'hello-elementor-child'); ?>
                                </label>
                                <input type="file" id="doc_table_plan" class="form-control d-none file-input-translated" accept="application/pdf, image/jpeg, image/png">
                                <span class="form-control file-name-display text-muted small"><?php _e('No file chosen', 'hello-elementor-child'); ?></span>
                            </div>
                            <small class="timer-text d-block mt-1 text-danger"></small>
                        </div>
                        <div class="doc-status mt-2 small"></div>
                    </div>
                </div>

                <!-- 4. ILSOTEC -->
                <div class="col-md-6 mb-4">
                    <div class="doc-item border rounded p-3 h-100 bg-white" data-doc="ilsotec_songs">
                        <h6 class="fw-bold mb-2">Formulari de cançons d’Ilsotec</h6>
                        <p class="small text-muted mb-3">Descarregueu el formulari, ompliu-lo i pengeu-lo.</p>

                        <div class="mb-3">
                            <a href="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/ARXIU 7.4.2.jpg'); ?>" target="_blank" class="btn btn-sm btn-outline-primary w-100 mb-2" download>
                                <i class="bi bi-download me-2"></i> Descarregar Formulari Ilsotec
                            </a>
                        </div>

                        <div class="doc-upload custom-file-upload">
                            <label class="form-label small fw-bold">Penjar Formulari:</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text btn btn-outline-primary mb-0 d-flex" for="doc_ilsotec_songs">
                                    <i class="bi bi-upload me-2"></i><?php _e('Choose File', 'hello-elementor-child'); ?>
                                </label>
                                <input type="file" id="doc_ilsotec_songs" class="form-control d-none file-input-translated" accept="application/pdf">
                                <span class="form-control file-name-display text-muted small"><?php _e('No file chosen', 'hello-elementor-child'); ?></span>
                            </div>
                            <small class="timer-text d-block mt-1 text-danger"></small>
                        </div>
                        <div class="doc-status mt-2 small"></div>
                    </div>
                </div>

                <!-- 5. DNI TESTIMONIS (Condicional: Cerimonia Real) -->
                <div class="col-md-6 mb-4" id="witnessDniWrapper">
                    <div class="doc-item border rounded p-3 h-100 bg-white" data-doc="witness_dni">
                        <h6 class="fw-bold mb-2">DNI Testimonis (Cerimònia Real)</h6>
                        <p class="small text-muted mb-3">Adjuntar fotos dels DNI per davant i darrera.</p>

                        <div class="doc-upload custom-file-upload">
                            <label class="form-label small fw-bold">Penjar DNI (PDF/JPG):</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text btn btn-outline-primary mb-0 d-flex" for="doc_witness_dni">
                                    <i class="bi bi-upload me-2"></i><?php _e('Choose File', 'hello-elementor-child'); ?>
                                </label>
                                <input type="file" id="doc_witness_dni" class="form-control d-none file-input-translated" accept="application/pdf, image/jpeg, image/png, .zip">
                                <span class="form-control file-name-display text-muted small"><?php _e('No file chosen', 'hello-elementor-child'); ?></span>
                            </div>
                        </div>
                        <div class="doc-status mt-2 small"></div>
                    </div>
                </div>

                <!-- 6. FOTOMATON LOGO (Condicional: Fotomaton TS) -->
                <div class="col-md-6 mb-4" id="photoboothLogoWrapper">
                    <div class="doc-item border rounded p-3 h-100 bg-white" data-doc="photobooth_logo">
                        <h6 class="fw-bold mb-2">Logo pel Fotomatón</h6>
                        <p class="small text-muted mb-3">Si teniu Fotomatón de Torre Sever, pengeu aqui el vostre logo.</p>

                        <div class="doc-upload custom-file-upload">
                            <label class="form-label small fw-bold">Penjar Logo (JPG/PNG):</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text btn btn-outline-primary mb-0 d-flex" for="doc_photobooth_logo">
                                    <i class="bi bi-upload me-2"></i><?php _e('Choose File', 'hello-elementor-child'); ?>
                                </label>
                                <input type="file" id="doc_photobooth_logo" class="form-control d-none file-input-translated" accept="image/jpeg, image/png">
                                <span class="form-control file-name-display text-muted small"><?php _e('No file chosen', 'hello-elementor-child'); ?></span>
                            </div>
                        </div>
                        <div class="doc-status mt-2 small"></div>
                    </div>
                </div>

                <!-- 7. ALTRA INFORMACIÓ -->
                <div class="col-md-6 mb-4">
                    <div class="doc-item border rounded p-3 h-100 bg-white" data-doc="other_info">
                        <h6 class="fw-bold mb-2">Altra informació</h6>
                        <p class="small text-muted mb-3">Afegeix qualsevol altre informació que cregueu rellevant.</p>

                        <div class="doc-upload custom-file-upload">
                            <label class="form-label small fw-bold">Penjar Document (PDF/JPG/PNG):</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text btn btn-outline-primary mb-0 d-flex" for="doc_other_info">
                                    <i class="bi bi-upload me-2"></i><?php _e('Choose File', 'hello-elementor-child'); ?>
                                </label>
                                <input type="file" id="doc_other_info" class="form-control d-none file-input-translated" accept="application/pdf, image/jpeg, image/png">
                                <span class="form-control file-name-display text-muted small"><?php _e('No file chosen', 'hello-elementor-child'); ?></span>
                            </div>
                        </div>
                        <div class="doc-status mt-2 small"></div>
                    </div>
                </div>

            </div>

            <!-- IMPORTANT INFO WARNING -->
            <div class="alert alert-warning mt-4">
                <h5 class="alert-heading text-danger fw-bold"><i class="bi bi-exclamation-circle-fill me-2"></i> INFORMACIÓ IMPORTANT</h5>
                <p class="mb-3">Recordeu que resta un mes per a la presentació de la documentació requerida. Preguem que es faci arribar dins del termini establert per tal de completar el procediment corresponent.</p>

                <p class="mb-2"><strong>Els documents que ens feu arribar 3 dilluns abans del casament contenen la informació definitiva sobre l’esdeveniment.</strong> Aquesta informació és la que es tindrà en compte i s’executarà el dia del vostre casament.</p>
                <p class="mb-0">Qualsevol modificació posterior o informació no recollida explícitament en aquest guió final (per exemple, comentaris fets de manera verbal en reunions, whats …) no serà responsabilitat de Torre Sever si no queda aplicada o reflectida el dia del casament.</p>
            </div>

        </div>
    </div>

    <div class="card mb-4" id="generateSummary">
        <div class="card-body text-center">
            <div class="d-flex flex-wrap gap-3 justify-content-center align-items-start">
                <button type="button" id="downloadPdfBtn" class="btn btn-primary btn-lg" style="display:none">
                    <i class="bi bi-file-earmark-pdf"></i> Descarregar PDF
                </button>
                <div class="text-center">
                    <button type="button" id="generateSummaryBtn" class="btn btn-success btn-lg">
                        <i class="bi bi-file-text"></i> Generar Resum Complet
                    </button>
                </div>
                <div id="finalSubmitCon" class="finalSubmitCon">
                    <button type="button" class="btn btn-primary btn-lg" id="finalSubmitBtn">
                        <i class="bi bi-send-check"></i> Finalitzar i Enviar
                    </button>
                </div>
            </div>
            <div class="errorMsgContainers">
            </div>
        </div>
    </div>

    <!-- Summary Modal -->
    <div class="modal fade" id="summaryModal" tabindex="-1" aria-labelledby="summaryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="summaryModalLabel">Resum del Casament</h5>
                </div>
                <div class="modal-body">
                    <div id="fullSummaryContent">
                        <!-- Content will be injected via JS -->
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tancar</button>
                    <button type="button" class="btn btn-success" id="saveSummaryBtn" style="display:none">
                        <i class="bi bi-save me-1"></i> Guardar Canvis
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- <button type="button" class="btn btn-success save-tab" data-tab="7">Save</button> -->
</div>