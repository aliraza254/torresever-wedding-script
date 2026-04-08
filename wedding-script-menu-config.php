<?php
/**
 * Menu Structure Configuration
 */

function wedding_get_menu_structure() {
    $structure = array();

    /* =========================================
       GOURMET MENU
       ========================================= */
    $structure['gourmet'] = array(
        'label' => 'Menú Gourmet',
        'menu_intro' => "És imprescindible, per a poder realitzar la prova de menú que envieu per email (gestio@torresever.com), 10 dies abans de la data prevista, la següent informació: 
            <br><br>
            <ul>
                <li>El següent document amb la selecció de plats triats.</li>
                <li>Avisar de les al·lèrgies, intoleràncies o menús especials dels comensals que asistiràn a la prova de menú.</li>
                <li>Confirmar el número de comensals que assistireu*.</li>
            </ul>
            <br>
            *La prova de menú està inclosa per a 2 persones.
            El preu per persona extra és de 60.-€ més IVA. S'afegirà al pressupost final.
            <br><br>
            El dia de la prova de menú es decidirà conjuntament dins de les dates i horaris establerts. La prova de menú es realitzarà a Torre Sever, a la sala del banquet interior.
            <br><br>
            Preguem puntualitat.",
        'sections' => array(
            'gourmet-copa' => array(
                'label' => 'Copa de Benvinguda',
                'intro' => "A mesura que vagin arribant els convidats se'ls servirà una copa de benvinguda a la zona del bosc.",
                'description' => 'ESCOLLIR 1',
                'footer' => 'Aquests embotits no es provaran.',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                'items' => array(
                    'gourmet-copa-cava' => array( 'label' => 'COPA DE CAVA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-copa-aigua-llimona' => array( 'label' => 'AIGUA AMB LLIMONA I MENTA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-copa-fruits-del' => array( 'label' => 'AIGUA AMB FRUITS DEL BOSC', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-copa-amb-taronja' => array( 'label' => 'AIGUA AMB TARONJA I CANYELLA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            ),
            'gourmet-preaperitiu' => array(
                'label' => 'Pre Aperitiu',
                'intro' => "Una vegada finalitzi la cerimònia i arribin els convidats a la zona de l'aperitiu, s'obrirà la barra de begudes i es servirà mentre la parella aprofiteu per a fer-vos algunes fotos. 
                <ul>
                    <li>MINI BLINI DE CURRI AMB OVES DE TRUITA I LLIMONA</li>
                    <li>MINI BLINIAMB SALMÓ, RAVE I ANET</li>
                </ul>
                ",
                'description' => 'ESCOLLIR 1',
                'footer' => 'Aquests embotits no es provaran.',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                'items' => array(
                    'gourmet-preaperitiu-cirera' => array( 'label' => 'GASPATXO I CIRERA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-preaperitiu-sindria' => array( 'label' => 'GASPATXO I SINDRIA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-preaperitiu-sopa-melo' => array( 'label' => 'SOPA DE MELÓ I FINO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-preaperitiu-crema-tebia' => array( 'label' => 'CREMA TÈBIA DE CARBASSA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-preaperitiu-sense-alcohol' => array( 'label' => 'SAN FRANCISCO SENSE ALCOHOL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-preaperitiu-mexicaner' => array( 'label' => 'MEXICANER (SUC DE TOMÀQUET PICANT AMB VODKA)', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            ),
            'gourmet-aperitiu' => array(
                'title' => 'APERITIU',
                'group' => 'APERITIU',
                'label' => '',
                'intro' => "CARRO DE LLONGANISSA DE CALDES I PANS VARIATS 
                    <br><br>
                    Els embotits artesans de Caldes són molt coneguts i la seva fama no és perquè sí. La llonganissa de Cal Pedragosa, acompanyada de pans variats de Caldes de Montbui, són productes elaborats de qualitat des de fa generacions.
                    <br><br>
                    Els productes se serviran en un carro o bufet.
                    <ul>
                        <li>Oli d'oliva verge</li>
                        <li>Tomàquets cirerols</li>
                        <li>Variat de pans artesans de Caldes de Montbui</li>
                        <li>Llonganissa de Cal Pedragosa</li>
                    </ul>
                    Els productes se serviran en un carro o bufet.
                ",
                'items' => array()
            ),
            'gourmet-aperitiu-arros' => array(
                'title' => '',
                'group' => 'APERITIU',
                'label' => 'APERITIU ARROSSOS I FIDUEÀS',
                'intro' => "PARADA D'ARRÒS
                    <br>
                    Un racó on es podrà gaudir d'un arròs acabat de fer.
                ",
                'description' => 'ESCOLLIR 1',
                'footer' => 'Aquests embotits no es provaran.',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                    'items' => array(
                        'gourmet-aperitiu-arros-porc' => array( 'label' => 'ARRÒS DE PORC AMB PASTANAGA I PORRO AMB CALDO RAMEN', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-aperitiu-botifarra-negra' => array( 'label' => 'ARRÒS DE BOTIFARRA NEGRA DE CALDES I CEPS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-aperitiu-arros-melos' => array( 'label' => 'ARRÒS MELÓS DE POP I FOIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-aperitiu-fideua-de' => array( 'label' => 'FIDEUÀ DE PEIX', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-aperitiu-del-senyoret' => array( 'label' => 'ARRÒS DEL SENYORET', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-aperitiu-de-secret' => array( 'label' => 'ARRÒS DE SECRET, BOTIFARRA DE PAGÈS I TROMPETES DE LA MORT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'gourmet-aperitiu-peix' => array(
                'group' => 'APERITIU',
                'label' => 'APERITIU Peix',
                'intro' => "PLATS CALENTS I FREDS DE PEIX",
                'description' => 'Escollir 4 a la prova de menú Escollir 3 dia del casament',
                'constraints' => array( 'max_prova' => 4, 'max_casament' => 3 ),
                    'items' => array(
                        'gourmet-peix-header-calents' => array( 'label' => 'CALENTS:', 'type' => 'header' ),
                        
                        'gourmet-peix-calents-vieira' => array( 'label' => 'VIEIRA AMB PARMESÀ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-peix-calents-pop' => array( 'label' => 'POP AMB PARMENTIER DE PEBRE VERMELL DE LA VERA I OLI DE TÒFONA', 'image' => 'https://placeholder.pics/svg/800x800', 'type' => 'checkbox' ),
                        'gourmet-peix-calents-gamba-satay' => array( 'label' => 'BROTXETA DE GAMBA AMB SALSA SATAY', 'image' => 'https://placeholder.pics/svg/500x500', 'type' => 'checkbox' ),
                        'gourmet-peix-calents-gamba-oli-picant' => array( 'label' => 'BROTXETA DE GAMBA AMB OLI PICANT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-peix-calents-canelo-bacalla' => array( 'label' => 'CANELÓ DE BACALLÀ AMB SALSA DE PIQUILLOS I CRUMBLE D\'OLIVES NEGRES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-peix-calents-prawn-roll' => array( 'label' => '\'PRAWN ROLL\' (BRIOX AMB MANTEGA, GAMBA I MAIONESA DE KIMCHI)', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-peix-calents-pita-calamars' => array( 'label' => 'PITA DE CALAMARS A L\'ANDALUSA I MAIONESA DE KIMCHI', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'gourmet-peix-freds-header' => array( 'label' => 'FREDS:', 'type' => 'header' ),
                        
                        'gourmet-peix-freds-salmo' => array( 'label' => 'DAUS DE SALMÓ CARPIER MARINATS I CREMÓS DE FORMATGE I LLIMONA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-peix-freds-bacalla' => array( 'label' => 'DAUS DE BACALLÀ CARPIER MARINATS AMB OLIVADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-peix-freds-croissant-tonyina' => array( 'label' => 'CROISSANT DE CEREALS FARCIT DE TÀRTAR DE TONYINA AMB SIRACHA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-peix-freds-tataki-tonyina' => array( 'label' => 'TATAKI DE TONYINA, VINAGRETA JAPONESA I AMANIDA D’ALGUES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-peix-freds-cruixent-salmo' => array( 'label' => 'CRUIXENT D’ARRÒS AMB TÀRTAR DE SALMÓ I MISO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-peix-freds-cebiche-llagostins' => array( 'label' => 'CEBICHE DE LLAGOSTINS I QUICOS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-peix-freds-cebiche-corbina' => array( 'label' => 'CEBICHE DE CORBINA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'gourmet-aperitiu-carn' => array(
                'group' => 'APERITIU',
                'label' => 'APERITIU Carn',
                'intro' => 'PLATS CALENTS I FREDS DE CARN',
                'description' => 'Escollir 5 a la prova de menú Escollir 4 dia del casament',
                'constraints' => array( 'max_prova' => 5, 'max_casament' => 4 ),
                    'items' => array(
                        'gourmet-carn-header-calents' => array( 'label' => 'CALENTS:', 'type' => 'header' ),
                        'gourmet-carn-canelo-anec-1' => array( 'label' => 'CANELÓ DE CONFIT D’ÀNEC, PARMESÀ I FIGUES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-pork' => array( 'label' => 'PULLED PORK, CHEDDAR I CEBA CRUIXENT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'gourmet-carn-header-hamburgueses' => array( 'label' => 'MINI HAMBURGUESES:', 'type' => 'header' ),
                        'gourmet-carn-hamburguesa-poma' => array( 'label' => 'POMA I PARMESÀ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-hamburguesa-4formatges' => array( 'label' => '4 FORMATGES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-hamburguesa-ceba-cabra' => array( 'label' => 'CEBA I FORMATGE DE CABRA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-hamburguesa-barbacoa' => array( 'label' => 'BARBACOA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-hamburguesa-mcsever' => array( 'label' => 'MC SEVER', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-hamburguesa-bigmac' => array( 'label' => '“BIG MAC”', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'gourmet-carn-header-brotxetes' => array( 'label' => 'BROTXETES DE FILET DE VEDELLA:', 'type' => 'header' ),
                        'gourmet-carn-brotxeta-bolets' => array( 'label' => 'AMB SALSA DE BOLETS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-brotxeta-ximixurri' => array( 'label' => 'AMB XIMIXURRI', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-brotxeta-foie' => array( 'label' => 'AMB FOIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'gourmet-carn-header-pita' => array( 'label' => 'PITA:', 'type' => 'header' ),
                        'gourmet-carn-pita-kebab' => array( 'label' => 'KEBAB I SALSA IOGURT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-pita-chili' => array( 'label' => 'CHILI AMB CARN I TOMÀQUET PICANT AMB SOBRASSADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-pita-anec-hoisin' => array( 'label' => 'ÀNEC HOISIN', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-pita-anec-pico' => array( 'label' => 'ÀNEC AMB PICO DE GALLO I MAIONESA D’ALVOCAT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'gourmet-carn-header-freds' => array( 'label' => 'FREDS:', 'type' => 'header' ),
                        'gourmet-carn-freds-bombo-foie-nous' => array( 'label' => 'BOMBÓ DE FOIE I NOUS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-freds-bombo-foie-soja' => array( 'label' => 'BOMBÓ DE FOIE I SOJA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-freds-tartar-llonganissa' => array( 'label' => 'TÀRTAR DE LLONGANISSA I MAIONESA DE MOSTASSA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-freds-carpaccio-bou' => array( 'label' => 'CARPACCIO DE BOU AMB SALSA TÀRTARA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-carn-freds-straccistella' => array( 'label' => 'STRACCISTELLA AMB MORTADEL·LA AMPLE I PESTO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'gourmet-aperitiu-cruixents' => array(
                'group' => 'APERITIU',
                'label' => 'APERITIU Cruixents',
                'intro' => 'PLATS CALENTS',
                'description' => 'Escollir 3 a la prova de menú Escollir 2 dia del casament',
                'constraints' => array( 'max_prova' => 3, 'max_casament' => 2 ),
                    'items' => array(
                        'gourmet-cruixents-tartar-tomaquet' => array( 'label' => 'TÀRTAR DE TOMÀQUET AMB PESTO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-pita-heura' => array( 'label' => 'PITA D’HEURA, PICO DE GALLO I GUACAMOLE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-cebiche-coliflor' => array( 'label' => 'CEBICHE DE COLIFLOR', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-xupaxup-xai' => array( 'label' => 'XUPA XUP DE XAI AMB ROMANÍ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-llagostins-panko' => array( 'label' => 'LLAGOSTINS PANKO AMB SALSA AGREDOLÇA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'gourmet-cruixents-header-croquetes' => array( 'label' => 'CROQUETES:', 'type' => 'header' ),
                        'gourmet-cruixents-croqueta-bacalla' => array( 'label' => 'BRANDADA DE BACALLÀ I PEBROT DEL PIQUILLO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-croqueta-galtes' => array( 'label' => 'GALTES DE PORC I FOIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-croqueta-sobrassada' => array( 'label' => 'SOBRASSADA, MEL I BRIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-croqueta-bolets' => array( 'label' => 'BOLETS AMB FORMATGE IDIAZABAL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'gourmet-cruixents-header-raviolis' => array( 'label' => 'RAVIOLIS:', 'type' => 'header' ),
                        'gourmet-cruixents-ravioli-xistorra' => array( 'label' => 'XISTORRA I OU', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-ravioli-perol' => array( 'label' => 'BOTIFARRA DEL PEROL I CEBA CONFITADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-ravioli-negre' => array( 'label' => 'BOTIFARRA NEGRE I POMA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-ravioli-xai' => array( 'label' => 'XAI AL ROMANÍ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-ravioli-secret' => array( 'label' => 'SECRET IBÈRIC I PERNIL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-ravioli-bacalla' => array( 'label' => 'BACALLÀ A LA LLAUNA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'gourmet-cruixents-header-pollastre' => array( 'label' => 'BOLETES CRUIXENTS DE POLLASTRE:', 'type' => 'header' ),
                        'gourmet-cruixents-pollastre-sriracha' => array( 'label' => 'AMB SRIRACHA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-pollastre-mostassa' => array( 'label' => 'AMB MEL I MOSTASSA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'gourmet-cruixents-header-gyozes' => array( 'label' => 'GYOZES:', 'type' => 'header' ),
                        'gourmet-cruixents-gyoza-verdures' => array( 'label' => 'VERDURES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-gyoza-llagostins' => array( 'label' => 'LLAGOSTINS I GINGEBRE AMB SALSA TÀRTARA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-cruixents-gyoza-anec' => array( 'label' => 'ÀNEC AMB SALSA HOISIN', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'gourmet-banquet-entrant' => array(
                'group' => 'BANQUET',
                'label' => 'Entrant',
                'title' => 'BANQUET',
                'intro' => 'PLATS CALENTS I FREDS',
                'description' => 'Escollir 2 a la prova de menú Escollir 1 dia del casament',
                'constraints' => array( 'max_prova' => 2, 'max_casament' => 1 ),
                'items' => array(
                    'gourmet-banquet-entrant-tataki-tonyina' => array( 'label' => 'TATAKI DE TONYINA, VINAGRETA JAPONESA I LLIT D\'ALGUES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-banquet-entrant-bacalla-confitat' => array( 'label' => 'BACALLÀ CONFITAT AMB VERDURES AMB CUMBLE D’OLIVES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-banquet-entrant-daus-salmo-bacalla' => array( 'label' => 'DAUS DE SALMÓ I BACALLÀ MARINATS AMB DAUETS DE TOMÀQUET COR DE BOU I AROMES DE PESTO VERD I VERMELL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-banquet-entrant-pintada-farcida' => array( 'label' => 'PINTADA FARCIDA DE FOIE AMB LLIT DE POMA ÀCIDA, CEBA CONFITADA I REDUCCIÓ DE FIGUES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-banquet-entrant-salmo-forn' => array( 'label' => 'SALMÓ AL FORN AMB VERDURES BRASEJADES AMB SALSA DE FORMATGE I LLIMONA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-banquet-entrant-corbina-all-cremat' => array( 'label' => 'CORBINA A L’ALL CREMAT AMB GAMBETES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-banquet-entrant-carpaccio-peus-porc' => array( 'label' => 'CARPACCIO DE PEUS DE PORC, CEBA MORADA, TÀPERES I BOLETS ENOKI AMB SALSA DE CEPS I MOSTASSA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-banquet-entrant-tartar-gamba' => array( 'label' => 'TÀRTAR DE GAMBA MACERADA AMB KIMCHI, TÀPERES CRUIXENTS I LLIT D’AJOBLANCO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-banquet-entrant-tartar-tonyina-guacamole' => array( 'label' => 'TÀRTA DE TONYINA, OLI DE SÈSAM I CHIPLOTE AMB LLIT DE GUACAMOLE I LLET DE COCO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-banquet-entrant-tartar-viera-ajoblanco' => array( 'label' => 'TÀRTAR DE VIERA, LLIMA AMB LLIT D’AJOBLANCO AL CURRI', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-banquet-entrant-tartar-tonyina-blat-moro' => array( 'label' => 'TÀRTAR DE TONYINA, SÈSAM I SIRACHA AMB SALSA DE BLAT DE MORO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            ),
            'gourmet-banquet-plat' => array(
                'group' => 'BANQUET',
                'intro' => 'PLATS CALENTS',
                'label' => 'Banquet Plat Principal',
                    'description' => 'Escollir 2 a la prova de menú Escollir 1 dia del casament',
                    'constraints' => array( 'max_prova' => 2, 'max_casament' => 1 ),
                    'items' => array(
                        'gourmet-banquet-plat-garrinet-cruixent' => array( 'label' => 'GARRINET CRUIXENT, COMPOTA DE POMA ÀCIDA I PURÉ DE PATATES AMB UN TOC DE CANYELLA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-plat-melos-xai' => array( 'label' => 'MELÓS DE XAI, PASTANAGA BABY I PARMENTIER TRUFADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-plat-galta-porc' => array( 'label' => 'GALTA DE PORC CONFITADA, SALSA DE FOIE I PATATA VIOLETA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-plat-melos-ànec' => array( 'label' => 'MELÓS D\'ÀNEC, PARMENTIER DE PATATA I SALSA DE FRUITES DEL BOSC', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-plat-bacalla-confitat' => array( 'label' => 'BACALLÀ CONFITAT AMB VERDURES AMB CUMBLE D’OLIVES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-plat-corbina-all-cremat' => array( 'label' => 'CORBINA A L’”ALL CREMAT” AMB GAMBETES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-plat-salmo-forn' => array( 'label' => 'SALMÓ AL FORN AMB VERDURES BRASEJADES AMB SALSA DE FORMATGE I LLIMONA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-plat-pintada-farcida' => array( 'label' => 'PINTADA FARCIDA DE FOIE AMB LLIT DE POMA ÀCIDA, CEBA CONFITADA I REDUCCIÓ DE FIGUES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-plat-melos-vedella' => array( 'label' => 'MELÓS DE VEDELLA AMB PARMENTIER DE PATATA I SALSA DE FRUITES DEL BOSC', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-plat-header-extra' => array( 'label' => 'AMB COST EXTRA:', 'type' => 'header' ),
                        'gourmet-banquet-plat-extra-ventresca-bonitol' => array( 'label' => 'VENTRESCA DE BONÍTOL AMB PARMENTIER DE PORROS I TOMÀQUETS SECS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 8, 'price_suffix' => '€/ADULT' ),
                        'gourmet-banquet-plat-extra-filet-vedella' => array( 'label' => 'FILET DE VEDELLA AMB SALSA DE FOIE / CEPS / 4 PEBRES, DAUETS DE PATATA I CEPS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 7, 'price_suffix' => '€/ADULT' ),
                    )
                ),
            'gourmet-banquet-sorbet' => array(
                'label' => 'BANQUET Sorbet',
                'group' => 'BANQUET',
                    'description' => 'ESCOLLIR 1',
                    'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                    'items' => array(
                        'gourmet-banquet-sorbet-mandarina' => array( 'label' => 'MANDARINA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-sorbet-llimona' => array( 'label' => 'LLIMONA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-sorbet-maduixa' => array( 'label' => 'MADUIXA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-sorbet-iogurt-bg' => array( 'label' => 'IOGURT BÚLGAR AMB GROSSELLA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'gourmet-banquet-pastis' => array(
                'label' => 'BANQUET Pastís',
                'group' => 'BANQUET',
                'intro' => 'La prova del pastís es fa a l’obrador de la Dulce EMY. S’ha de demanar hora contactant amb la Noemí: 625 69 01 33.',
                    'description' => 'Escollir 2 a la prova de menú Escollir 1 dia del casament',
                    'constraints' => array( 'max_prova' => 2, 'max_casament' => 1 ),
                    'items' => array(
                        'gourmet-banquet-pastis-carrot-cake' => array( 'label' => 'CARROT CAKE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-pastis-lemon-pie' => array( 'label' => 'LEMON PIE: PA DE PESSIC DE LLIMONA AMB CREMÓS DE LLIMONA I MERENGA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-pastis-llimona-gerds' => array( 'label' => 'PA DE PESSIC DE LLIMONA AMB CREMA DE GERDS I COULISE DE NABIUS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-pastis-taronja-tofona' => array( 'label' => 'PA DE PESSIC DE TARONJA AMB CREMA DE TÒFONA DE XOCOLATA NEGRE I CREMÓS DE MANDARINA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-pastis-xocolata-passio' => array( 'label' => 'PA DE PESSIC DE XOCOLATA AMB CREMA DE FRUITA DE LA PASSIÓ I TEXTURES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-pastis-ferrero' => array( 'label' => 'FERRERO ROCHER', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-pastis-kinder' => array( 'label' => 'KINDER BUENO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-pastis-vainilla-mascarpone' => array( 'label' => 'PA DE PESSIC DE VAINILLA AMB CREMA DE MASCARPONE I MADUIXES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-pastis-xocolata-baileys' => array( 'label' => 'PA DE PESSIC DE XOCOLATA AMB CREMA DE XOCOLATA I BAILEYS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-pastis-xocolata-caramel-salat' => array( 'label' => 'PA DE PESSIC DE XOCOLATA AMB CARAMEL SALAT I CREMA DE MASCARPONE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-pastis-mousse-canyella-poma' => array( 'label' => 'MOUSSE DE CANYELLA AMB POMA CARAMEL·LITZADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                        'gourmet-banquet-pastis-mousse-red-velvet' => array( 'label' => 'MOUSSE DE RED VELVET CHEESCAKE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                        'gourmet-banquet-pastis-mousse-xoco-blanca-roses' => array( 'label' => 'MOUSSE DE XOCOLATA BLANCA AMB ROSES I COR DE GERDS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                        'gourmet-banquet-pastis-mousse-iogurt-passio' => array( 'label' => 'MOUSSE DE IOGURT AMB COR DE FRUITA DE LA PASSIÓ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                        'gourmet-banquet-pastis-cheesecake' => array( 'label' => 'CHEESCAKE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                        'gourmet-banquet-pastis-mousse-xoco-avellana' => array( 'label' => 'MOUSSE DE XOCOLATA AMB AVELLANA I CARAMEL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                    )
                ),
            'gourmet-banquet-blanc' => array(
                'label' => 'BANQUET Vi blanc',
                    'group' => 'BANQUET',
                    'description' => 'Escollir 2 a la prova de menú Escollir 1 dia del casament',
                    'constraints' => array( 'max_prova' => 2, 'max_casament' => 1 ),
                    'items' => array(
                        'gourmet-banquet-blanc-header-secs' => array( 'label' => 'VINS SECS:', 'type' => 'header' ),
                        'gourmet-banquet-blanc-clos-montblanc' => array( 'label' => 'CLOS MONTBLANC CASTELL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-blanc-sanz-clasico' => array( 'label' => 'SANZ CLASICO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-blanc-sanz-sauvignon' => array( 'label' => 'SANZ SAUVIGNON', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/ADULT' ),
                        'gourmet-banquet-blanc-pomell-blancs' => array( 'label' => 'POMELL DE BLANCS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-blanc-ramon-bilbao-verdejo' => array( 'label' => 'RAMÓN BILBAO VERDEJO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),

                        'gourmet-banquet-blanc-header-afruitats' => array( 'label' => 'VINS AFRUITATS:', 'type' => 'header' ),
                        'gourmet-banquet-blanc-vinya-d-irto' => array( 'label' => 'VINYA D’IRTO BLANC', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-blanc-sanz-verdejo' => array( 'label' => 'SANZ VERDEJO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-blanc-flos' => array( 'label' => 'FLOS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-blanc-pere-punyetes' => array( 'label' => 'PERE PUNYETES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'gourmet-banquet-negre' => array(
                'label' => 'BANQUET Vi negre',
                    'group' => 'BANQUET',
                    'description' => 'Escollir 2 a la prova de menú Escollir 1 dia del casament',
                    'constraints' => array( 'max_prova' => 2, 'max_casament' => 1 ),
                    'items' => array(
                        'gourmet-banquet-negre-header-suaus' => array( 'label' => 'VINS SUAUS I AFRUITATS:', 'type' => 'header' ),
                        'gourmet-banquet-negre-clos-montblanc' => array( 'label' => 'CLOS MONTBLANC CASTELL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-negre-negre-anyada' => array( 'label' => 'NEGRE D’ANYADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-negre-barret-nina-jove' => array( 'label' => 'BARRET DE LA NINA JOVE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-negre-valdhermoso-jove' => array( 'label' => 'VALDHERMOSO JOVE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'gourmet-banquet-negre-header-equilibrats' => array( 'label' => 'VINS EQUILIBRATS I AMB CARÀCTER:', 'type' => 'header' ),
                        'gourmet-banquet-negre-barret-nina-crianca' => array( 'label' => 'BARRET DE LA NINA CRIANÇA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 2, 'price_suffix' => '€/ADULT' ),
                        'gourmet-banquet-negre-sitio-valdhermoso' => array( 'label' => 'SITIO DE VALDHERMOSO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 2, 'price_suffix' => '€/ADULT' ),
                        'gourmet-banquet-negre-finca-marquesado-crianca' => array( 'label' => 'FINCA MARQUESADO CRIANÇA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-negre-campo-aldea-crianca' => array( 'label' => 'CAMPO ALDEA CRIANÇA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-negre-ramon-bilbao-crianca' => array( 'label' => 'RAMÓN BILBAO CRIANÇA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),

                        'gourmet-banquet-negre-header-intensos' => array( 'label' => 'VINS INTENSOS I ESTRUCTURATS:', 'type' => 'header' ),
                        'gourmet-banquet-negre-campo-aldea-reserva' => array( 'label' => 'CAMPO ALDEA RESERVA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'gourmet-banquet-negre-ramon-bilbao-reserva' => array( 'label' => 'RAMÓN BILBAO RESERVA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 3, 'price_suffix' => '€/ADULT' )
                    )
                ),
            'gourmet-infantil' => array(
                'label' => 'Menú Infantil',
                'title' => 'MENÚ INFANTIL',
                'intro' => 'Aquest menú no es provarà.',
                'description' => 'ESCOLLIR 1:',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                'items' => array(
                    'gourmet-infantil-macarrons-bolonyesa' => array( 'label' => 'MACARRONS A LA BOLONYESA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-infantil-llibrets-llom-cheddar' => array( 'label' => 'LLIBRETS DE LLOM AMB FORMATGE CHEDDAR', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-infantil-pollastre-rostit' => array( 'label' => 'POLLASTRE ROSTIT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'gourmet-infantil-tires-pollastre-arrebossat-patates' => array( 'label' => 'TIRES DE POLLASTRE ARREBOSSAT AMB PATATES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            )
        )
    );

    /* =========================================
       ESSENCIA MENU
       ========================================= */
    $structure['essencia'] = array(
        'label' => 'Menú Essència',  
        'menu_intro' => "És imprescindible, per a poder realitzar la prova de menú que envieu per email (gestio@torresever.com), 10 dies abans de la data prevista, la següent informació: 
            <br><br>
            <ul>
                <li>El següent document amb la selecció de plats triats.</li>
                <li>Avisar de les al·lèrgies, intoleràncies o menús especials dels comensals que asistiràn a la prova de menú.</li>
                <li>Confirmar el número de comensals que assistireu*.</li>
            </ul>
            <br>
            *La prova de menú està inclosa per a 2 persones.
            El preu per persona extra és de 60.-€ més IVA. S'afegirà al pressupost final.
            <br><br>
            El dia de la prova de menú es decidirà conjuntament dins de les dates i horaris establerts. La prova de menú es realitzarà a Torre Sever, a la sala del banquet interior.
            <br><br>
            Preguem puntualitat.",
        'sections' => array(
            'essencia-copa' => array(
                'label' => 'Copa de Benvinguda',
                'intro' => "A mesura que vagin arribant els convidats se'ls servirà una copa de benvinguda a la zona del bosc.",
                'description' => 'ESCOLLIR 1',
                'footer' => 'Aquests embotits no es provaran.',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                'items' => array(
                    'essencia-copa-cava' => array( 'label' => 'COPA DE CAVA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'essencia-copa-aigua-llimona' => array( 'label' => 'AIGUA AMB LLIMONA I MENTA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'essencia-copa-fruits-del' => array( 'label' => 'AIGUA AMB FRUITS DEL BOSC', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'essencia-copa-amb-taronja' => array( 'label' => 'AIGUA AMB TARONJA I CANYELLA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            ),
            'essencia-preaperitiu' => array(
                'label' => 'Pre Aperitiu',
                'intro' => "Una vegada finalitzi la cerimònia i arribin els convidats a la zona de l'aperitiu, s'obrirà la barra de begudes i es servirà mentre la parella aprofiteu per a fer-vos algunes fotos. 
                <ul>
                    <li>MINI BLINI DE CURRI AMB OVES DE TRUITA I LLIMONA</li>
                    <li>MINI BLINIAMB SALMÓ, RAVE I ANET</li>
                </ul>
                ",
                'description' => 'ESCOLLIR 1',
                'footer' => 'Aquests embotits no es provaran.',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                'items' => array(
                    'essencia-preaperitiu-cirera' => array( 'label' => 'GASPATXO I CIRERA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'essencia-preaperitiu-sindria' => array( 'label' => 'GASPATXO I SINDRIA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'essencia-preaperitiu-sopa-melo' => array( 'label' => 'SOPA DE MELÓ I FINO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'essencia-preaperitiu-crema-tebia' => array( 'label' => 'CREMA TÈBIA DE CARBASSA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'essencia-preaperitiu-sense-alcohol' => array( 'label' => 'SAN FRANCISCO SENSE ALCOHOL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'essencia-preaperitiu-mexicaner' => array( 'label' => 'MEXICANER (SUC DE TOMÀQUET PICANT AMB VODKA)', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            ),
            'essencia-aperitiu' => array(
                'title' => 'APERITIU',
                'group' => 'APERITIU',
                'label' => '',
                'intro' => "CARRO DE LLONGANISSA DE CALDES I PANS VARIATS 
                    <br><br>
                    Els embotits artesans de Caldes són molt coneguts i la seva fama no és perquè sí. La llonganissa de Cal Pedragosa, acompanyada de pans variats de Caldes de Montbui, són productes elaborats de qualitat des de fa generacions.
                    <br><br>
                    Els productes se serviran en un carro o bufet.
                    <ul>
                        <li>Oli d'oliva verge</li>
                        <li>Tomàquets cirerols</li>
                        <li>Variat de pans artesans de Caldes de Montbui</li>
                        <li>Llonganissa de Cal Pedragosa</li>
                    </ul>
                    Els productes se serviran en un carro o bufet.
                ",
                'items' => array()
            ),
            'essencia-aperitiu-arros' => array(
                'title' => '',
                'group' => 'APERITIU',
                'label' => 'APERITIU ARROSSOS I FIDUEÀS',
                'intro' => "PARADA D'ARRÒS
                    <br>
                    Un racó on es podrà gaudir d'un arròs acabat de fer.
                ",
                'description' => 'ESCOLLIR 1',
                'footer' => 'Aquests embotits no es provaran.',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                    'items' => array(
                        'essencia-aperitiu-arros-porc' => array( 'label' => 'ARRÒS DE PORC AMB PASTANAGA I PORRO AMB CALDO RAMEN', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-aperitiu-arros-botifarra-negra' => array( 'label' => 'ARRÒS DE BOTIFARRA NEGRA DE CALDES I CEPS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-aperitiu-arros-melos' => array( 'label' => 'ARRÒS MELÓS DE POP I FOIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-aperitiu-arros-fideua-peix' => array( 'label' => 'FIDEUÀ DE PEIX', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-aperitiu-del-senyoret' => array( 'label' => 'ARRÒS DEL SENYORET', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-aperitiu-de-secret' => array( 'label' => 'ARRÒS DE SECRET, BOTIFARRA DE PAGÈS I TROMPETES DE LA MORT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'essencia-aperitiu-peix' => array(
                'group' => 'APERITIU',
                'label' => 'APERITIU Peix',
                'intro' => "PLATS CALENTS I FREDS DE PEIX",
                'description' => 'Escollir 5 a la prova de menú Escollir 4 dia del casament',
                'constraints' => array( 'max_prova' => 5, 'max_casament' => 4 ),
                    'items' => array(
                        'essencia-peix-header-calents' => array( 'label' => 'CALENTS:', 'type' => 'header' ),
                        
                        'essencia-peix-calents-vieira' => array( 'label' => 'VIEIRA AMB PARMESÀ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-peix-calents-pop' => array( 'label' => 'POP AMB PARMENTIER DE PEBRE VERMELL DE LA VERA I OLI DE TÒFONA', 'image' => 'https://placeholder.pics/svg/800x800', 'type' => 'checkbox' ),
                        'essencia-peix-calents-gamba-satay' => array( 'label' => 'BROTXETA DE GAMBA AMB SALSA SATAY', 'image' => 'https://placeholder.pics/svg/500x500', 'type' => 'checkbox' ),
                        'essencia-peix-calents-gamba-oli-picant' => array( 'label' => 'BROTXETA DE GAMBA AMB OLI PICANT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-peix-calents-canelo-bacalla' => array( 'label' => 'CANELÓ DE BACALLÀ AMB SALSA DE PIQUILLOS I CRUMBLE D\'OLIVES NEGRES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-peix-calents-prawn-roll' => array( 'label' => '\'PRAWN ROLL\' (BRIOX AMB MANTEGA, GAMBA I MAIONESA DE KIMCHI)', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-peix-calents-pita-calamars' => array( 'label' => 'PITA DE CALAMARS A L\'ANDALUSA I MAIONESA DE KIMCHI', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'essencia-peix-freds-header' => array( 'label' => 'FREDS:', 'type' => 'header' ),
                        
                        'essencia-peix-freds-salmo' => array( 'label' => 'DAUS DE SALMÓ CARPIER MARINATS I CREMÓS DE FORMATGE I LLIMONA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-peix-freds-bacalla' => array( 'label' => 'DAUS DE BACALLÀ CARPIER MARINATS AMB OLIVADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-peix-freds-croissant-tonyina' => array( 'label' => 'CROISSANT DE CEREALS FARCIT DE TÀRTAR DE TONYINA AMB SIRACHA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-peix-freds-tataki-tonyina' => array( 'label' => 'TATAKI DE TONYINA, VINAGRETA JAPONESA I AMANIDA D’ALGUES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-peix-freds-cruixent-salmo' => array( 'label' => 'CRUIXENT D’ARRÒS AMB TÀRTAR DE SALMÓ I MISO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-peix-freds-cebiche-llagostins' => array( 'label' => 'CEBICHE DE LLAGOSTINS I QUICOS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-peix-freds-cebiche-corbina' => array( 'label' => 'CEBICHE DE CORBINA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'essencia-aperitiu-carn' => array(
                'group' => 'APERITIU',
                'label' => 'APERITIU Carn',
                'intro' => 'PLATS CALENTS I FREDS DE CARN',
                'description' => 'Escollir 5 a la prova de menú Escollir 4 dia del casament',
                'constraints' => array( 'max_prova' => 5, 'max_casament' => 4 ),
                    'items' => array(
                        'essencia-carn-header-calents' => array( 'label' => 'CALENTS:', 'type' => 'header' ),
                        'essencia-carn-canelo-anec-1' => array( 'label' => 'CANELÓ DE CONFIT D’ÀNEC, PARMESÀ I FIGUES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-pork' => array( 'label' => 'PULLED PORK, CHEDDAR I CEBA CRUIXENT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'essencia-carn-header-hamburgueses' => array( 'label' => 'MINI HAMBURGUESES:', 'type' => 'header' ),
                        'essencia-carn-hamburguesa-poma' => array( 'label' => 'POMA I PARMESÀ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-hamburguesa-4formatges' => array( 'label' => '4 FORMATGES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-hamburguesa-ceba-cabra' => array( 'label' => 'CEBA I FORMATGE DE CABRA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-hamburguesa-barbacoa' => array( 'label' => 'BARBACOA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-hamburguesa-mcsever' => array( 'label' => 'MC SEVER', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-hamburguesa-bigmac' => array( 'label' => '“BIG MAC”', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'essencia-carn-header-brotxetes' => array( 'label' => 'BROTXETES DE FILET DE VEDELLA:', 'type' => 'header' ),
                        'essencia-carn-brotxeta-bolets' => array( 'label' => 'AMB SALSA DE BOLETS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-brotxeta-ximixurri' => array( 'label' => 'AMB XIMIXURRI', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-brotxeta-foie' => array( 'label' => 'AMB FOIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'essencia-carn-header-pita' => array( 'label' => 'PITA:', 'type' => 'header' ),
                        'essencia-carn-pita-kebab' => array( 'label' => 'KEBAB I SALSA IOGURT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-pita-chili' => array( 'label' => 'CHILI AMB CARN I TOMÀQUET PICANT AMB SOBRASSADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-pita-anec-hoisin' => array( 'label' => 'ÀNEC HOISIN', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-pita-anec-pico' => array( 'label' => 'ÀNEC AMB PICO DE GALLO I MAIONESA D’ALVOCAT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'essencia-carn-header-freds' => array( 'label' => 'FREDS:', 'type' => 'header' ),
                        'essencia-carn-freds-bombo-foie-nous' => array( 'label' => 'BOMBÓ DE FOIE I NOUS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-freds-bombo-foie-soja' => array( 'label' => 'BOMBÓ DE FOIE I SOJA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-freds-tartar-llonganissa' => array( 'label' => 'TÀRTAR DE LLONGANISSA I MAIONESA DE MOSTASSA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-freds-carpaccio-bou' => array( 'label' => 'CARPACCIO DE BOU AMB SALSA TÀRTARA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-carn-freds-straccistella' => array( 'label' => 'STRACCISTELLA AMB MORTADEL·LA AMPLE I PESTO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'essencia-aperitiu-cruixents' => array(
                'group' => 'APERITIU',
                'label' => 'APERITIU Cruixents',
                'intro' => 'PLATS CALENTS',
                'description' => 'Escollir 5 a la prova de menú Escollir 4 dia del casament',
                'constraints' => array( 'max_prova' => 5, 'max_casament' => 4 ),
                    'items' => array(
                        'essencia-cruixents-tartar-tomaquet' => array( 'label' => 'TÀRTAR DE TOMÀQUET AMB PESTO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-pita-heura' => array( 'label' => 'PITA D’HEURA, PICO DE GALLO I GUACAMOLE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-cebiche-coliflor' => array( 'label' => 'CEBICHE DE COLIFLOR', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-xupaxup-xai' => array( 'label' => 'XUPA XUP DE XAI AMB ROMANÍ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-llagostins-panko' => array( 'label' => 'LLAGOSTINS PANKO AMB SALSA AGREDOLÇA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'essencia-cruixents-header-croquetes' => array( 'label' => 'CROQUETES:', 'type' => 'header' ),
                        'essencia-cruixents-croqueta-bacalla' => array( 'label' => 'BRANDADA DE BACALLÀ I PEBROT DEL PIQUILLO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-croqueta-galtes' => array( 'label' => 'GALTES DE PORC I FOIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-croqueta-sobrassada' => array( 'label' => 'SOBRASSADA, MEL I BRIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-croqueta-bolets' => array( 'label' => 'BOLETS AMB FORMATGE IDIAZABAL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'essencia-cruixents-header-raviolis' => array( 'label' => 'RAVIOLIS:', 'type' => 'header' ),
                        'essencia-cruixents-ravioli-xistorra' => array( 'label' => 'XISTORRA I OU', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-ravioli-perol' => array( 'label' => 'BOTIFARRA DEL PEROL I CEBA CONFITADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-ravioli-negre' => array( 'label' => 'BOTIFARRA NEGRE I POMA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-ravioli-xai' => array( 'label' => 'XAI AL ROMANÍ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-ravioli-secret' => array( 'label' => 'SECRET IBÈRIC I PERNIL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-ravioli-bacalla' => array( 'label' => 'BACALLÀ A LA LLAUNA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'essencia-cruixents-header-pollastre' => array( 'label' => 'BOLETES CRUIXENTS DE POLLASTRE:', 'type' => 'header' ),
                        'essencia-cruixents-pollastre-sriracha' => array( 'label' => 'AMB SRIRACHA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-pollastre-mostassa' => array( 'label' => 'AMB MEL I MOSTASSA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'essencia-cruixents-header-gyozes' => array( 'label' => 'GYOZES:', 'type' => 'header' ),
                        'essencia-cruixents-gyoza-verdures' => array( 'label' => 'VERDURES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-gyoza-llagostins' => array( 'label' => 'LLAGOSTINS I GINGEBRE AMB SALSA TÀRTARA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-cruixents-gyoza-anec' => array( 'label' => 'ÀNEC AMB SALSA HOISIN', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'essencia-banquet-plat' => array(
                'group' => 'BANQUET',
                'title' => 'BANQUET',
                'intro' => 'PLATS CALENTS',
                'label' => 'Banquet Plat Principal',
                    'description' => 'Escollir 2 a la prova de menú Escollir 1 dia del casament',
                    'constraints' => array( 'max_prova' => 2, 'max_casament' => 1 ),
                    'items' => array(
                        'essencia-banquet-plat-garrinet-cruixent' => array( 'label' => 'GARRINET CRUIXENT, COMPOTA DE POMA ÀCIDA I PURÉ DE PATATES AMB UN TOC DE CANYELLA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-plat-melos-xai' => array( 'label' => 'MELÓS DE XAI, PASTANAGA BABY I PARMENTIER TRUFADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-plat-galta-porc' => array( 'label' => 'GALTA DE PORC CONFITADA, SALSA DE FOIE I PATATA VIOLETA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-plat-melos-ànec' => array( 'label' => 'MELÓS D\'ÀNEC, PARMENTIER DE PATATA I SALSA DE FRUITES DEL BOSC', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-plat-bacalla-confitat' => array( 'label' => 'BACALLÀ CONFITAT AMB VERDURES AMB CUMBLE D’OLIVES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-plat-corbina-all-cremat' => array( 'label' => 'CORBINA A L’”ALL CREMAT” AMB GAMBETES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-plat-salmo-forn' => array( 'label' => 'SALMÓ AL FORN AMB VERDURES BRASEJADES AMB SALSA DE FORMATGE I LLIMONA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-plat-pintada-farcida' => array( 'label' => 'PINTADA FARCIDA DE FOIE AMB LLIT DE POMA ÀCIDA, CEBA CONFITADA I REDUCCIÓ DE FIGUES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-plat-melos-vedella' => array( 'label' => 'MELÓS DE VEDELLA AMB PARMENTIER DE PATATA I SALSA DE FRUITES DEL BOSC', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-plat-header-extra' => array( 'label' => 'AMB COST EXTRA:', 'type' => 'header' ),
                        'essencia-banquet-plat-extra-ventresca-bonitol' => array( 'label' => 'VENTRESCA DE BONÍTOL AMB PARMENTIER DE PORROS I TOMÀQUETS SECS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 8, 'price_suffix' => '€/ADULT' ),
                        'essencia-banquet-plat-extra-filet-vedella' => array( 'label' => 'FILET DE VEDELLA AMB SALSA DE FOIE / CEPS / 4 PEBRES, DAUETS DE PATATA I CEPS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 7, 'price_suffix' => '€/ADULT' ),
                    )
                ),
            'essencia-banquet-sorbet' => array(
                'label' => 'BANQUET Sorbet',
                'group' => 'BANQUET',
                    'description' => 'ESCOLLIR 1',
                    'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                    'items' => array(
                        'essencia-banquet-sorbet-mandarina' => array( 'label' => 'MANDARINA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-sorbet-llimona' => array( 'label' => 'LLIMONA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-sorbet-maduixa' => array( 'label' => 'MADUIXA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-sorbet-iogurt-bg' => array( 'label' => 'IOGURT BÚLGAR AMB GROSSELLA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'essencia-banquet-pastis' => array(
                'label' => 'BANQUET Pastís',
                'group' => 'BANQUET',
                'intro' => 'La prova del pastís es fa a l’obrador de la Dulce EMY. S’ha de demanar hora contactant amb la Noemí: 625 69 01 33.',
                    'description' => 'Escollir 2 a la prova de menú Escollir 1 dia del casament',
                    'constraints' => array( 'max_prova' => 2, 'max_casament' => 1 ),
                    'items' => array(
                        'essencia-banquet-pastis-carrot-cake' => array( 'label' => 'CARROT CAKE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-pastis-lemon-pie' => array( 'label' => 'LEMON PIE: PA DE PESSIC DE LLIMONA AMB CREMÓS DE LLIMONA I MERENGA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-pastis-llimona-gerds' => array( 'label' => 'PA DE PESSIC DE LLIMONA AMB CREMA DE GERDS I COULISE DE NABIUS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-pastis-taronja-tofona' => array( 'label' => 'PA DE PESSIC DE TARONJA AMB CREMA DE TÒFONA DE XOCOLATA NEGRE I CREMÓS DE MANDARINA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-pastis-xocolata-passio' => array( 'label' => 'PA DE PESSIC DE XOCOLATA AMB CREMA DE FRUITA DE LA PASSIÓ I TEXTURES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-pastis-ferrero' => array( 'label' => 'FERRERO ROCHER', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-pastis-kinder' => array( 'label' => 'KINDER BUENO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-pastis-vainilla-mascarpone' => array( 'label' => 'PA DE PESSIC DE VAINILLA AMB CREMA DE MASCARPONE I MADUIXES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-pastis-xocolata-baileys' => array( 'label' => 'PA DE PESSIC DE XOCOLATA AMB CREMA DE XOCOLATA I BAILEYS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-pastis-xocolata-caramel-salat' => array( 'label' => 'PA DE PESSIC DE XOCOLATA AMB CARAMEL SALAT I CREMA DE MASCARPONE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-pastis-mousse-canyella-poma' => array( 'label' => 'MOUSSE DE CANYELLA AMB POMA CARAMEL·LITZADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                        'essencia-banquet-pastis-mousse-red-velvet' => array( 'label' => 'MOUSSE DE RED VELVET CHEESCAKE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                        'essencia-banquet-pastis-mousse-xoco-blanca-roses' => array( 'label' => 'MOUSSE DE XOCOLATA BLANCA AMB ROSES I COR DE GERDS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                        'essencia-banquet-pastis-mousse-iogurt-passio' => array( 'label' => 'MOUSSE DE IOGURT AMB COR DE FRUITA DE LA PASSIÓ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                        'essencia-banquet-pastis-cheesecake' => array( 'label' => 'CHEESCAKE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                        'essencia-banquet-pastis-mousse-xoco-avellana' => array( 'label' => 'MOUSSE DE XOCOLATA AMB AVELLANA I CARAMEL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                    )
                ),
            'essencia-banquet-blanc' => array(
                'label' => 'BANQUET Vi blanc',
                    'group' => 'BANQUET',
                    'description' => 'Escollir 2 a la prova de menú Escollir 1 dia del casament',
                    'constraints' => array( 'max_prova' => 2, 'max_casament' => 1 ),
                    'items' => array(
                        'essencia-banquet-blanc-header-secs' => array( 'label' => 'VINS SECS:', 'type' => 'header' ),
                        'essencia-banquet-blanc-clos-montblanc' => array( 'label' => 'CLOS MONTBLANC CASTELL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-blanc-sanz-clasico' => array( 'label' => 'SANZ CLASICO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-blanc-sanz-sauvignon' => array( 'label' => 'SANZ SAUVIGNON', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/ADULT' ),
                        'essencia-banquet-blanc-pomell-blancs' => array( 'label' => 'POMELL DE BLANCS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-blanc-ramon-bilbao-verdejo' => array( 'label' => 'RAMÓN BILBAO VERDEJO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),

                        'essencia-banquet-blanc-header-afruitats' => array( 'label' => 'VINS AFRUITATS:', 'type' => 'header' ),
                        'essencia-banquet-blanc-vinya-d-irto' => array( 'label' => 'VINYA D’IRTO BLANC', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-blanc-sanz-verdejo' => array( 'label' => 'SANZ VERDEJO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-blanc-flos' => array( 'label' => 'FLOS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-blanc-pere-punyetes' => array( 'label' => 'PERE PUNYETES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'essencia-banquet-negre' => array(
                'label' => 'BANQUET Vi negre',
                    'group' => 'BANQUET',
                    'description' => 'Escollir 2 a la prova de menú Escollir 1 dia del casament',
                    'constraints' => array( 'max_prova' => 2, 'max_casament' => 1 ),
                    'items' => array(
                        'essencia-banquet-negre-header-suaus' => array( 'label' => 'VINS SUAUS I AFRUITATS:', 'type' => 'header' ),
                        'essencia-banquet-negre-clos-montblanc' => array( 'label' => 'CLOS MONTBLANC CASTELL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-negre-negre-anyada' => array( 'label' => 'NEGRE D’ANYADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-negre-barret-nina-jove' => array( 'label' => 'BARRET DE LA NINA JOVE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-negre-valdhermoso-jove' => array( 'label' => 'VALDHERMOSO JOVE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'essencia-banquet-negre-header-equilibrats' => array( 'label' => 'VINS EQUILIBRATS I AMB CARÀCTER:', 'type' => 'header' ),
                        'essencia-banquet-negre-barret-nina-crianca' => array( 'label' => 'BARRET DE LA NINA CRIANÇA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 2, 'price_suffix' => '€/ADULT' ),
                        'essencia-banquet-negre-sitio-valdhermoso' => array( 'label' => 'SITIO DE VALDHERMOSO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 2, 'price_suffix' => '€/ADULT' ),
                        'essencia-banquet-negre-finca-marquesado-crianca' => array( 'label' => 'FINCA MARQUESADO CRIANÇA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-negre-campo-aldea-crianca' => array( 'label' => 'CAMPO ALDEA CRIANÇA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-negre-ramon-bilbao-crianca' => array( 'label' => 'RAMÓN BILBAO CRIANÇA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),

                        'essencia-banquet-negre-header-intensos' => array( 'label' => 'VINS INTENSOS I ESTRUCTURATS:', 'type' => 'header' ),
                        'essencia-banquet-negre-campo-aldea-reserva' => array( 'label' => 'CAMPO ALDEA RESERVA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'essencia-banquet-negre-ramon-bilbao-reserva' => array( 'label' => 'RAMÓN BILBAO RESERVA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 3, 'price_suffix' => '€/ADULT' )
                    )
                ),
            'essencia-infantil' => array(
                'label' => 'Menú Infantil',
                'title' => 'MENÚ INFANTIL',
                'intro' => 'Aquest menú no es provarà.',
                'description' => 'ESCOLLIR 1:',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                'items' => array(
                    'essencia-infantil-macarrons-bolonyesa' => array( 'label' => 'MACARRONS A LA BOLONYESA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'essencia-infantil-llibrets-llom-cheddar' => array( 'label' => 'LLIBRETS DE LLOM AMB FORMATGE CHEDDAR', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'essencia-infantil-pollastre-rostit' => array( 'label' => 'POLLASTRE ROSTIT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'essencia-infantil-tires-pollastre-arrebossat-patates' => array( 'label' => 'TIRES DE POLLASTRE ARREBOSSAT AMB PATATES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            )
        )
    );

    /* =========================================
       SHOWCOOKING MENU
       ========================================= */
    $structure['showcooking'] = array(
        'label' => 'Menú Showcooking',
        'menu_intro' => "És imprescindible, per a poder realitzar la prova de menú que envieu per email (gestio@torresever.com), 10 dies abans de la data prevista, la següent informació: 
            <br><br>
            <ul>
                <li>El següent document amb la selecció de plats triats.</li>
                <li>Avisar de les al·lèrgies, intoleràncies o menús especials dels comensals que asistiràn a la prova de menú.</li>
                <li>Confirmar el número de comensals que assistireu*.</li>
            </ul>
            <br>
            *La prova de menú està inclosa per a 2 persones.
            El preu per persona extra és de 60.-€ més IVA. S'afegirà al pressupost final.
            <br><br>
            El dia de la prova de menú es decidirà conjuntament dins de les dates i horaris establerts. La prova de menú es realitzarà a Torre Sever, a la sala del banquet interior.
            <br><br>
            Preguem puntualitat.",
        'sections' => array(
            'showcooking-copa' => array(
                'label' => 'Copa de Benvinguda',
                'intro' => "A mesura que vagin arribant els convidats se'ls servirà una copa de benvinguda a la zona del bosc.",
                'description' => 'ESCOLLIR 1',
                'footer' => 'Aquests embotits no es provaran.',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                'items' => array(
                    'showcooking-copa-cava' => array( 'label' => 'COPA DE CAVA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-copa-aigua-llimona' => array( 'label' => 'AIGUA AMB LLIMONA I MENTA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-copa-fruits-del' => array( 'label' => 'AIGUA AMB FRUITS DEL BOSC', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-copa-amb-taronja' => array( 'label' => 'AIGUA AMB TARONJA I CANYELLA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            ),
            'showcooking-preaperitiu' => array(
                'label' => 'Pre Aperitiu',
                'intro' => "Una vegada finalitzi la cerimònia i arribin els convidats a la zona de l'aperitiu, s'obrirà la barra de begudes i es servirà mentre la parella aprofiteu per a fer-vos algunes fotos. 
                <ul>
                    <li>MINI BLINI DE CURRI AMB OVES DE TRUITA I LLIMONA</li>
                    <li>MINI BLINIAMB SALMÓ, RAVE I ANET</li>
                </ul>
                ",
                'description' => 'ESCOLLIR 1',
                'footer' => 'Aquests embotits no es provaran.',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                'items' => array(
                    'showcooking-preaperitiu-cirera' => array( 'label' => 'GASPATXO I CIRERA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-preaperitiu-sindria' => array( 'label' => 'GASPATXO I SINDRIA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-preaperitiu-sopa-melo' => array( 'label' => 'SOPA DE MELÓ I FINO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-preaperitiu-crema-tebia' => array( 'label' => 'CREMA TÈBIA DE CARBASSA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-preaperitiu-sense-alcohol' => array( 'label' => 'SAN FRANCISCO SENSE ALCOHOL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-preaperitiu-mexicaner' => array( 'label' => 'MEXICANER (SUC DE TOMÀQUET PICANT AMB VODKA)', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            ),
            'showcooking-estacions' => array(
                'title' => 'Estacions',
                'group' => 'Estacions',
                'label' => '',
                'footer' => 'Aquests embotits no es provaran.',
                'intro' => "CARRO DE LLONGANISSA DE CALDES I PANS VARIATS 
                    <br><br>
                    Els embotits artesans de Caldes són molt coneguts i la seva fama no és perquè sí. La llonganissa de Cal Pedragosa, acompanyada de pans variats de Caldes de Montbui, són productes elaborats de qualitat des de fa generacions.
                    <br><br>
                    Els productes se serviran en un carro o bufet.
                    <ul>
                        <li>Oli d'oliva verge</li>
                        <li>Tomàquets cirerols</li>
                        <li>Variat de pans artesans de Caldes de Montbui</li>
                        <li>Llonganissa de Cal Pedragosa</li>
                    </ul>
                    Els productes se serviran en un carro o bufet.
                ",
                'items' => array()
            ),
            'showcooking-estacions-racodelformatge' => array(
                'group' => 'Estacions',
                'label' => 'RACÓ DE FORMATGES CATALANS',
                'footer' => 'Aquests embotits no es provaran.',
                'intro' => "Un racó que no passarà desaparcebut, on els amants del formatge gaudiràn d’una selecció acurada de formatges catalans d’alta qualitat. 
                    <br><br>
                    El carro de formatges consta de:
                    <ul>
                        <li>Formatge d’ovella</li>
                        <li>Formatge de cabra</li>
                        <li>Formatge de vaca</li>
                        <li>Variat de pans artesans de Caldes de Montbui</li>
                        <li>Nous i raïm</li>
                    </ul>
                    Els productes se serviran en un carro o bufet.
                ",
                'items' => array()
            ),
            'showcooking-estacions-parada-arros' => array(
                'group' => 'Estacions',
                'label' => 'PARADA D\'ARRÒS',
                'intro' => "Un racó on es podrà gaudir d'un arròs acabat de fer.",
                'description' => 'ESCOLLIR 1',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                'items' => array(
                    'showcooking-aperitiu-arros-porc' => array( 'label' => 'ARRÒS DE PORC AMB PASTANAGA I PORRO AMB CALDO RAMEN', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-botifarra-negra' => array( 'label' => 'ARRÒS DE BOTIFARRA NEGRA DE CALDES I CEPS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-arros-melos' => array( 'label' => 'ARRÒS MELÓS DE POP I FOIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-fideua-de' => array( 'label' => 'FIDEUÀ DE PEIX', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-del-senyoret' => array( 'label' => 'ARRÒS DEL SENYORET', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-de-secret' => array( 'label' => 'ARRÒS DE SECRET, BOTIFARRA DE PAGÈS I TROMPETES DE LA MORT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            ),
            'showcooking-aperitiu-peix-calents' => array(
                'group' => 'APERITIU',
                'title' => 'APERITIU',
                'label' => 'APERITIU Peix CALENTS',
                'description' => 'Escollir 4 a la prova de menú Escollir 3 dia del casament',
                'constraints' => array( 'max_prova' => 4, 'max_casament' => 3 ),
                'items' => array(
                    'showcooking-aperitiu-peix-calents-canelo-bacalla' => array( 'label' => 'CANELÓ DE BACALLÀ AMB SALSA DE PIQUILLOS I CRUMBLE D\'OLIVES NEGRES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-peix-calents-prawn-roll' => array( 'label' => '\'PRAWN ROLL\' (BRIOX AMB MANTEGA, GAMBA I MAIONESA DE KIMCHI)', 'image' => 'https://placeholder.pics/svg/800x800', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-peix-calents-pita-calamars' => array( 'label' => 'PITA DE CALAMARS A L\'ANDALUSA I MAIONESA DE KIMCHI', 'image' => 'https://placeholder.pics/svg/500x500', 'type' => 'checkbox' ),
                )
            ),
            'showcooking-aperitiu-peix-freds' => array(
                'group' => 'APERITIU',
                'label' => 'APERITIU Peix FREDS',
                'description' => 'Escollir 2 a la prova de menú Escollir 1 dia del casament',
                'constraints' => array( 'max_prova' => 2, 'max_casament' => 1 ),
                    'items' => array(
                        'showcooking-aperitiu-peix-freds-salmo' => array( 'label' => 'DAUS DE SALMÓ CARPIER MARINATS I CREMÓS DE FORMATGE I LLIMONA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-peix-freds-bacalla' => array( 'label' => 'DAUS DE BACALLÀ CARPIER MARINATS AMB OLIVADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-peix-freds-croissant-tonyina' => array( 'label' => 'CROISSANT DE CEREALS FARCIT DE TÀRTAR DE TONYINA AMB SIRACHA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-peix-freds-tataki-tonyina' => array( 'label' => 'TATAKI DE TONYINA, VINAGRETA JAPONESA I AMANIDA D’ALGUES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-peix-freds-cruixent-salmo' => array( 'label' => 'CRUIXENT D’ARRÒS AMB TÀRTAR DE SALMÓ I MISO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-peix-freds-cebiche-llagostins' => array( 'label' => 'CEBICHE DE LLAGOSTINS I QUICOS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-peix-freds-cebiche-corbina' => array( 'label' => 'CEBICHE DE CORBINA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'showcooking-aperitiu-carn-calents' => array(
                'group' => 'APERITIU',
                'label' => 'APERITIU Carn CALENTS',
                'description' => 'Escollir 3 a la prova de menú Escollir 2 dia del casament',
                'constraints' => array( 'max_prova' => 3, 'max_casament' => 2 ),
                    'items' => array(
                        'showcooking-aperitiu-carn-calents-canelo-anec-1' => array( 'label' => 'CANELÓ DE CONFIT D’ÀNEC, PARMESÀ I FIGUES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-carn-calents-pork' => array( 'label' => 'PULLED PORK, CHEDDAR I CEBA CRUIXENT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'showcooking-aperitiu-carn-calents-header-hamburgueses' => array( 'label' => 'MINI HAMBURGUESES:', 'type' => 'header' ),
                        'showcooking-aperitiu-carn-calents-hamburguesa-poma' => array( 'label' => 'POMA I PARMESÀ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-carn-calents-hamburguesa-4formatges' => array( 'label' => '4 FORMATGES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-carn-calents-hamburguesa-ceba-cabra' => array( 'label' => 'CEBA I FORMATGE DE CABRA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-carn-calents-hamburguesa-barbacoa' => array( 'label' => 'BARBACOA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-carn-calents-hamburguesa-mcsever' => array( 'label' => 'MC SEVER', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-carn-calents-hamburguesa-bigmac' => array( 'label' => '“BIG MAC”', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'showcooking-aperitiu-carn-calents-header-brotxetes' => array( 'label' => 'BROTXETES DE FILET DE VEDELLA:', 'type' => 'header' ),
                        'showcooking-aperitiu-carn-calents-brotxeta-bolets' => array( 'label' => 'AMB SALSA DE BOLETS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-carn-calents-brotxeta-ximixurri' => array( 'label' => 'AMB XIMIXURRI', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-carn-calents-brotxeta-foie' => array( 'label' => 'AMB FOIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        
                        'showcooking-aperitiu-carn-calents-header-pita' => array( 'label' => 'PITA:', 'type' => 'header' ),
                        'showcooking-aperitiu-carn-calents-pita-kebab' => array( 'label' => 'KEBAB I SALSA IOGURT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-carn-calents-pita-chili' => array( 'label' => 'CHILI AMB CARN I TOMÀQUET PICANT AMB SOBRASSADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-carn-calents-pita-anec-hoisin' => array( 'label' => 'ÀNEC HOISIN', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                        'showcooking-aperitiu-carn-calents-pita-anec-pico' => array( 'label' => 'ÀNEC AMB PICO DE GALLO I MAIONESA D’ALVOCAT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    )
                ),
            'showcooking-aperitiu-carn-freds' => array(
                'group' => 'APERITIU',
                'label' => 'APERITIU Carn FREDS',
                'description' => 'Escollir 4 a la prova de menú Escollir 3 dia del casament',
                'constraints' => array( 'max_prova' => 4, 'max_casament' => 3 ),
                'items' => array(                        
                    'showcooking-aperitiu-carn-freds-bombo-foie-nous' => array( 'label' => 'BOMBÓ DE FOIE I NOUS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-carn-freds-bombo-foie-soja' => array( 'label' => 'BOMBÓ DE FOIE I SOJA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-carn-freds-tartar-llonganissa' => array( 'label' => 'TÀRTAR DE LLONGANISSA I MAIONESA DE MOSTASSA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-carn-freds-carpaccio-bou' => array( 'label' => 'CARPACCIO DE BOU AMB SALSA TÀRTARA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-carn-freds-straccistella' => array( 'label' => 'STRACCISTELLA AMB MORTADEL·LA AMPLE I PESTO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            ),
            'showcooking-aperitiu-cruixents' => array(
                'group' => 'APERITIU',
                'label' => 'Cruixents',
                'intro' => 'PLATS CALENTS',
                'description' => 'Escollir 5 a la prova de menú Escollir 4 dia del casament',
                'constraints' => array( 'max_prova' => 5, 'max_casament' => 4 ),
                'items' => array(
                    'showcooking-aperitiu-cruixents-tartar-tomaquet' => array( 'label' => 'TÀRTAR DE TOMÀQUET AMB PESTO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-pita-heura' => array( 'label' => 'PITA D’HEURA, PICO DE GALLO I GUACAMOLE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-cebiche-coliflor' => array( 'label' => 'CEBICHE DE COLIFLOR', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-xupaxup-xai' => array( 'label' => 'XUPA XUP DE XAI AMB ROMANÍ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-llagostins-panko' => array( 'label' => 'LLAGOSTINS PANKO AMB SALSA AGREDOLÇA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    
                    'showcooking-aperitiu-cruixents-header-croquetes' => array( 'label' => 'CROQUETES:', 'type' => 'header' ),
                    'showcooking-aperitiu-cruixents-croqueta-bacalla' => array( 'label' => 'BRANDADA DE BACALLÀ I PEBROT DEL PIQUILLO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-croqueta-galtes' => array( 'label' => 'GALTES DE PORC I FOIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-croqueta-sobrassada' => array( 'label' => 'SOBRASSADA, MEL I BRIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-croqueta-bolets' => array( 'label' => 'BOLETS AMB FORMATGE IDIAZABAL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    
                    'showcooking-aperitiu-cruixents-header-raviolis' => array( 'label' => 'RAVIOLIS:', 'type' => 'header' ),
                    'showcooking-aperitiu-cruixents-ravioli-xistorra' => array( 'label' => 'XISTORRA I OU', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-ravioli-perol' => array( 'label' => 'BOTIFARRA DEL PEROL I CEBA CONFITADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-ravioli-negre' => array( 'label' => 'BOTIFARRA NEGRE I POMA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-ravioli-xai' => array( 'label' => 'XAI AL ROMANÍ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-ravioli-secret' => array( 'label' => 'SECRET IBÈRIC I PERNIL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-ravioli-bacalla' => array( 'label' => 'BACALLÀ A LA LLAUNA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    
                    'showcooking-aperitiu-cruixents-header-pollastre' => array( 'label' => 'BOLETES CRUIXENTS DE POLLASTRE:', 'type' => 'header' ),
                    'showcooking-aperitiu-cruixents-pollastre-sriracha' => array( 'label' => 'AMB SRIRACHA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-pollastre-mostassa' => array( 'label' => 'AMB MEL I MOSTASSA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    
                    'showcooking-aperitiu-cruixents-header-gyozes' => array( 'label' => 'GYOZES:', 'type' => 'header' ),
                    'showcooking-aperitiu-cruixents-gyoza-verdures' => array( 'label' => 'VERDURES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-gyoza-llagostins' => array( 'label' => 'LLAGOSTINS I GINGEBRE AMB SALSA TÀRTARA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cruixents-gyoza-anec' => array( 'label' => 'ÀNEC AMB SALSA HOISIN', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            ),
            'showcooking-aperitiu-cuina-en-directe' => array(
                'group' => 'APERITIU',
                'label' => 'Cuina en directe',
                'description' => 'Escollir 4 a la prova de menú Escollir 3 dia del casament',
                'constraints' => array( 'max_prova' => 4, 'max_casament' => 3 ),
                'items' => array(
                    'showcooking-aperitiu-cuina-directe-header-peix' => array( 'label' => 'PEIX:', 'type' => 'header' ),
                    'showcooking-aperitiu-cuina-directe-vieira-parmesa' => array( 'label' => 'VIEIRA AMB PARMESÀ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cuina-directe-pop-parmentier' => array( 'label' => 'POP AMB PARMENTIER DE PEBRE VERMELL DE LA VERA I OLI DE TÒFONA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cuina-directe-brotxeta-gamba-satay' => array( 'label' => 'BROTXETA DE GAMBA AMB SALSA SATAY', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cuina-directe-brotxeta-gamba-oli-picant' => array( 'label' => 'BROTXETA DE GAMBA AMB OLI PICANT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cuina-directe-header-carn' => array( 'label' => 'CARN:', 'type' => 'header' ),
                    'showcooking-aperitiu-cuina-directe-brotxeta-vedella-bolets' => array( 'label' => 'BROTXETA DE FILET DE VEDELLA AMB SALSA DE BOLETS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cuina-directe-brotxeta-vedella-ximixurri' => array( 'label' => 'BROTXETA DE FILET DE VEDELLA AMB XIMIXURRI', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cuina-directe-brotxeta-vedella-foie' => array( 'label' => 'BROTXETA DE FILET DE VEDELLA AMB FOIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cuina-directe-pollastre-yakitori' => array( 'label' => 'BROTXETA DE POLLASTRE YAKITORI', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cuina-directe-pollastre-mel-mostassa' => array( 'label' => 'BROTXETA DE POLLASTRE MEL I MOSTASSA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-aperitiu-cuina-directe-tataki-entrecot' => array( 'label' => 'TATAKI D’ENTRECOT AMB SALSA DE FOIE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            ),
            'showcooking-banquet-pastis' => array(
                'title' => 'BANQUET',
                'label' => 'Pastís i infants',
                'group' => 'BANQUET',
                'intro' => 'La prova del pastís es fa a l’obrador de la Dulce EMY. S’ha de demanar hora contactant amb la Noemí: 625 69 01 33.',
                'description' => 'Escollir 2 a la prova de menú Escollir 1 dia del casament',
                'constraints' => array( 'max_prova' => 2, 'max_casament' => 1 ),
                'items' => array(
                    'showcooking-banquet-pastis-carrot-cake' => array( 'label' => 'CARROT CAKE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-banquet-pastis-lemon-pie' => array( 'label' => 'LEMON PIE: PA DE PESSIC DE LLIMONA AMB CREMÓS DE LLIMONA I MERENGA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-banquet-pastis-llimona-gerds' => array( 'label' => 'PA DE PESSIC DE LLIMONA AMB CREMA DE GERDS I COULISE DE NABIUS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-banquet-pastis-taronja-tofona' => array( 'label' => 'PA DE PESSIC DE TARONJA AMB CREMA DE TÒFONA DE XOCOLATA NEGRE I CREMÓS DE MANDARINA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-banquet-pastis-xocolata-passio' => array( 'label' => 'PA DE PESSIC DE XOCOLATA AMB CREMA DE FRUITA DE LA PASSIÓ I TEXTURES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-banquet-pastis-ferrero' => array( 'label' => 'FERRERO ROCHER', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-banquet-pastis-kinder' => array( 'label' => 'KINDER BUENO', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-banquet-pastis-vainilla-mascarpone' => array( 'label' => 'PA DE PESSIC DE VAINILLA AMB CREMA DE MASCARPONE I MADUIXES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-banquet-pastis-xocolata-baileys' => array( 'label' => 'PA DE PESSIC DE XOCOLATA AMB CREMA DE XOCOLATA I BAILEYS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-banquet-pastis-xocolata-caramel-salat' => array( 'label' => 'PA DE PESSIC DE XOCOLATA AMB CARAMEL SALAT I CREMA DE MASCARPONE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-banquet-pastis-mousse-canyella-poma' => array( 'label' => 'MOUSSE DE CANYELLA AMB POMA CARAMEL·LITZADA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                    'showcooking-banquet-pastis-mousse-red-velvet' => array( 'label' => 'MOUSSE DE RED VELVET CHEESCAKE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                    'showcooking-banquet-pastis-mousse-xoco-blanca-roses' => array( 'label' => 'MOUSSE DE XOCOLATA BLANCA AMB ROSES I COR DE GERDS', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                    'showcooking-banquet-pastis-mousse-iogurt-passio' => array( 'label' => 'MOUSSE DE IOGURT AMB COR DE FRUITA DE LA PASSIÓ', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                    'showcooking-banquet-pastis-cheesecake' => array( 'label' => 'CHEESCAKE', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                    'showcooking-banquet-pastis-mousse-xoco-avellana' => array( 'label' => 'MOUSSE DE XOCOLATA AMB AVELLANA I CARAMEL', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox', 'extra_price' => 1.5, 'price_suffix' => '€/persona'  ),
                )
            ),
            'showcooking-infantil' => array(
                'label' => 'Menú Infantil',
                'title' => 'MENÚ INFANTIL',
                'intro' => 'Aquest menú no es provarà.',
                'description' => 'ESCOLLIR 1:',
                'constraints' => array( 'max_prova' => 1, 'max_casament' => 1 ),
                'items' => array(
                    'showcooking-infantil-macarrons-bolonyesa' => array( 'label' => 'MACARRONS A LA BOLONYESA', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-infantil-llibrets-llom-cheddar' => array( 'label' => 'LLIBRETS DE LLOM AMB FORMATGE CHEDDAR', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-infantil-pollastre-rostit' => array( 'label' => 'POLLASTRE ROSTIT', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                    'showcooking-infantil-tires-pollastre-arrebossat-patates' => array( 'label' => 'TIRES DE POLLASTRE ARREBOSSAT AMB PATATES', 'image' => 'https://placeholder.pics/svg/400x400', 'type' => 'checkbox' ),
                )
            )
        )
    );

    // Merge Custom Items (User Added)
    $custom_items_option = get_option('wedding_menu_custom_items', array());
    if ( is_array($custom_items_option) && !empty($custom_items_option) ) {
        foreach($custom_items_option as $menu_key => $sections) {
            if( isset($structure[$menu_key]) && isset($structure[$menu_key]['sections']) && is_array($sections) ) {
                foreach($sections as $section_key => $items) {
                    if( isset($structure[$menu_key]['sections'][$section_key]) && is_array($items) ) {
                        foreach($items as $c_id => $c_data) {
                            if( !empty($c_data['label']) ) {
                                $new_item = array(
                                    'label' => $c_data['label'],
                                    'type' => 'checkbox',
                                    'image' => isset($c_data['image']) ? $c_data['image'] : '',
                                    'extra_price' => isset($c_data['price']) ? floatval($c_data['price']) : 0,
                                    'is_custom' => true
                                );
                                $structure[$menu_key]['sections'][$section_key]['items'][$c_id] = $new_item;
                            }
                        }
                    }
                }
            }
        }
    }

    // NEW: Merge Structure & Item Overrides
    $structure_overrides = get_option('wedding_menu_structure_overrides', array());
    $item_overrides = get_option('wedding_menu_item_overrides', array());
    $menu_titles = array(
        'gourmet' => get_option('wedding_menu_gourmet_title'),
        'essencia' => get_option('wedding_menu_essencia_title'),
        'showcooking' => get_option('wedding_menu_showcooking_title'),
    );

    foreach ($structure as $m_key => &$m_val) {
        // Override Menu Tier Title
        if (!empty($menu_titles[$m_key])) {
            $m_val['label'] = $menu_titles[$m_key];
        }

        if (empty($m_val['sections'])) continue;

        foreach ($m_val['sections'] as $s_key => &$s_val) {
            // Override Section Label
            if (!empty($structure_overrides[$m_key][$s_key]['label'])) {
                $s_val['label'] = $structure_overrides[$m_key][$s_key]['label'];
            }
            // Override Section Description
            if (!empty($structure_overrides[$m_key][$s_key]['description'])) {
                $s_val['description'] = $structure_overrides[$m_key][$s_key]['description'];
            }

            if (empty($s_val['items'])) continue;

            foreach ($s_val['items'] as $i_id => &$i_val) {
                // Determine current label (might be string or array)
                $current_label = is_array($i_val) ? $i_val['label'] : $i_val;

                // Override Item Label
                if (!empty($item_overrides[$i_id]['label'])) {
                    if (is_array($i_val)) {
                        $i_val['label'] = $item_overrides[$i_id]['label'];
                    } else {
                        $i_val = $item_overrides[$i_id]['label'];
                    }
                }

                // Override Item Description (only if array)
                if (is_array($i_val) && !empty($item_overrides[$i_id]['description'])) {
                    $i_val['description'] = $item_overrides[$i_id]['description'];
                }

                // Override Item Image (only if array)
                if (is_array($i_val) && !empty($item_overrides[$i_id]['image'])) {
                    $i_val['image'] = $item_overrides[$i_id]['image'];
                }

                // Override Item Price (only if array)
                if (is_array($i_val) && !empty($item_overrides[$i_id]['price'])) {
                    $i_val['extra_price'] = $item_overrides[$i_id]['price'];
                }
                
                // Handle Hide
                if (is_array($i_val) && !empty($item_overrides[$i_id]['hide'])) {
                    $i_val['hide'] = true;
                }
            }
        }
    }
    unset($m_val, $s_val, $i_val);

    return $structure;
}

function wedding_get_decoration_structure() {
    return array(
        'global' => array(
             'type' => 'global_intro',
             'title' => 'Decoració propia',
             'description' => "Aquesta és la decoració  inclosa dins del preu. En cas de no voler-la ens \n ho haureu de comunicar i dir quina altre opció voleu."
        ),
        'sections' => array(
            'copa' => array(
                'id' => 'copa',
                'label' => 'Copa Benvinguda',
                'type' => 'section',
                'included_title' => 'Inclou Decoració',
                'included_items' => "Cartell\nCavallet\nDues catifes d'espart\nCistella amb flor preservada",
                'image' => array( 'id' => 'decoration-welcome-image', 'default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/FOTO-4.1.png' )
            ),
             'cerimonia' => array(
                'id' => 'cerimonia',
                'label' => 'Cerimònia',
                'type' => 'section',
                'included_title' => 'Inclou Decoració',
                'included_items' => "Catifa groga\nTroncs amb detall de flors preservades\nCortines de tul",
                'image' => array( 'id' => 'decoration-ceremony-image', 'default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto_4.2-scaled.jpg' )
            ),
            'banquet' => array(
                'id' => 'banquet',
                'label' => 'Banquet',
                'type' => 'banquet_complex',
                'included_title' => 'Parament de taula',
                'description' => 'Cadira de fusta, estovalles beige, tovallons blanc trencat, coberts, copa d’aigua de color taronja i copes de vi i cava transparents.',
                'options' => array(
                     'indoor' => array(
                         'id' => 'indoor',
                         'label' => 'Parament de taula banquet interior',
                         'image' => array( 'id' => 'decoration-indoor-banquet', 'default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-4.3.1.1-scaled.jpg' ),
                         'sub_options_title' => 'Seating Plan',
                         'sub_options' => array(
                             'indoorBanquetChecks-1' => array( 'label' => 'Estructura Palots', 'image' => array('id'=>'decoration-indoor-palots', 'default'=>'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/FOTO-4.3.2.1.jpg') ),
                             'indoorBanquetChecks-2' => array( 'label' => 'Estructura Hivernacle', 'image' => array('id'=>'decoration-indoor-hivernacle', 'default'=>'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-4.3.2.2-scaled.jpg') ),
                             'indoorBanquetChecks-3' => array( 'label' => 'Estructura Caixes de fusta', 'image' => array('id'=>'decoration-indoor-caixes', 'default'=>'https://placeholder.pics/svg/400x400') ),
                             'indoorBanquetChecks-4' => array( 'label' => 'Estructura Biombo', 'image' => array('id'=>'decoration-indoor-biombo', 'default'=>'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-4.3.2.4.jpg') ),
                         )
                     ),
                     'outdoor' => array(
                         'id' => 'outdoor',
                         'label' => 'Parament de taula banquet exterior',
                         'image' => array( 'id' => 'decoration-outdoor-banquet', 'default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-4.3.1.2.jpg' ),
                         'sub_options_title' => 'Centres de taula',
                         'sub_options' => array(
                             'outdoorBanquetChecks-1' => array( 'label' => 'Centre blanc', 'image' => array('id'=>'decoration-outdoor-white', 'default'=>'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-4.3.3.4-scaled.jpg') ),
                             'outdoorBanquetChecks-2' => array( 'label' => 'Centre lila', 'image' => array('id'=>'decoration-outdoor-lila', 'default'=>'https://placeholder.pics/svg/400x400') ),
                             'outdoorBanquetChecks-3' => array( 'label' => 'Centre Marró-verd', 'image' => array('id'=>'decoration-outdoor-brown-green', 'default'=>'https://placeholder.pics/svg/400x400') ),
                             'outdoorBanquetChecks-4' => array( 'label' => 'Centre peixera', 'image' => array('id'=>'decoration-outdoor-peixera', 'default'=>'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-4.3.3.1-scaled.jpg') ),
                         )
                     )
                )
            )
        )
    );
}

function wedding_get_extra_structure() {
    $structure = array(
        'rooms' => array(
            'id' => 'rooms',
            'label' => 'Habitacions',
            'description' => "L’hora d’entrada a les habitacions és màxim 4 hores abans de l’inici de la cerimònia.",
            'infoBox' => "Trobareu a les habitacions una nevera amb begudes i una cafetera. Es recomana que màxim hi hagi 6 persones per habitació i que la núvia tingui maquilladora i perruquera només per ella. El dia abans del casament enviarem les indicacions de com entrar. És aconsellable que les habitacions quedin totalment recollides abans de l’inici de la cerimònia. Quan no hi sigueu han d’estar tancades amb clau i la heu de guardar vosaltres o un convidat.",
            'items' => array(
                'extra-room-bride' => array( 
                    'label' => 'Habitaci&oacute; de la n&uacute;via', 
                    'image' => array('default' => 'https://placeholder.pics/svg/400x400'),
                    'price' => '136',
                    'price_suffix' => ''
                ),
                'extra-room-groom' => array( 
                    'label' => 'Habitació del nuvi', 
                    'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.1.2-scaled.jpeg'),
                    'price' => '135',
                    'price_suffix' => ''
                ),
            )
        ),
        'welcome_drinks' => array(
            'id' => 'welcome_drinks',
            'label' => 'Copa Benvinguda',
            'description' => '(Selecciona diversos)',
            'items' => array(
                'extra-drink-beer' => array( 
                    'label' => 'Cubells de cervesa Damm', 
                    'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.2.1-scaled.jpeg'),
                    'pre_price' => 'Supl.',
                    'price' => '3,50',
                    'price_suffix' => '€* per persona',
                    'input_value' => 'beer',
                    'data_type' => 'per_person'
                ),
                'extra-drink-aperol' => array( 
                    'label' => 'Aperol Spritz', 
                    'image' => array('default' => 'https://placeholder.pics/svg/400x400'),
                    'pre_price' => 'Supl.',
                    'price' => '3,00',
                    'price_suffix' => '€* per persona',
                    'input_value' => 'aperol',
                    'data_type' => 'per_person'
                ),
            )
        ),
        'ceremony' => array(
            'id' => 'ceremony',
            'label' => 'Cerimònia',
            'description' => '(Selecciona diversos)',
            'items' => array(
                'extra-ceremony-espart' => array( 
                    'label' => 'Catifes espart', 
                    'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.3.1-scaled.jpg'), 
                    'pre_price' => 'Supl.',
                    'price' => '190', 
                    'price_suffix' => '€*',
                    'description' => '*Només catifes. No inclou flor ni altres elements.',
                    'input_value' => 'espart',
                    'data_type' => 'fixed'
                ),
                'extra-ceremony-beige' => array( 
                    'label' => 'Catifa beige', 
                    'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.3.2.jpeg'), 
                    'pre_price' => 'Supl.',
                    'price' => '220', 
                    'price_suffix' => '€*',
                    'description' => '*Només catifa. No inclou flor ni altres elements.',
                    'input_value' => 'beige',
                    'data_type' => 'fixed'
                ),
                'extra-ceremony-candles' => array( 
                    'label' => 'Espelmes a les escales', 
                    'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.3.3-scaled.jpeg'), 
                    'pre_price' => 'Supl.',
                    'price' => '50', 
                    'price_suffix' => '€*',
                    'input_value' => 'candles',
                    'data_type' => 'fixed'
                ),
                'extra-ceremony-macrame' => array( 
                    'label' => 'Cortines macramé', 
                    'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.3.4.jpeg'), 
                    'pre_price' => 'Supl.',
                    'price' => '80', 
                    'price_suffix' => '€*',
                    'description' => '*Només cortines. No inclou flor ni altres elements.',
                    'input_value' => 'macrame',
                    'data_type' => 'fixed'
                ),
            )
        ),
        'aperitif_decoration' => array(
            'id' => 'aperitif_decoration',
            'label' => 'Extres decoració aperitiu',
            'items' => array(
                'extra-aperitif-vespa' => array( 'label' => 'Entrada amb vespa + sidecar', 'image' => array('default' => 'https://placeholder.pics/svg/400x400'), 'pre_price' => 'Supl.', 'price' => '350', 'price_suffix' => '€*', 'input_value' => 'vespa', 'data_type' => 'fixed' ),
                'extra-aperitif-mirror' => array( 'label' => 'Mirall selfie', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.4.2-scaled.jpeg'), 'pre_price' => 'Supl.', 'price' => '130', 'price_suffix' => '€*', 'input_value' => 'mirror', 'data_type' => 'fixed' ),
                'extra-aperitif-hats' => array( 'label' => 'Barrets (50 unitats)', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.4.3-scaled.jpeg'), 'pre_price' => 'Supl.', 'price' => '95', 'price_suffix' => '€*', 'input_value' => 'hats', 'data_type' => 'fixed' ),
                'extra-aperitif-pai-pai' => array( 'label' => 'Pai Pai (20 unitats)', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.4.4-scaled.jpeg'), 'pre_price' => 'Supl.', 'price' => '60', 'price_suffix' => '€*', 'input_value' => 'pai_pai', 'data_type' => 'fixed' ),
                'extra-aperitif-photocall' => array( 'label' => 'Photocall sofà i neó', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.4.5-scaled.jpeg'), 'pre_price' => 'Supl.', 'price' => '250', 'price_suffix' => '€*', 'input_value' => 'photocall', 'data_type' => 'fixed' ),
                'extra-aperitif-polaroid' => array( 'label' => 'Càmera polaroid (60 fotos)', 'image' => array('default' => 'https://placeholder.pics/svg/400x400'), 'pre_price' => 'Supl.', 'price' => '200', 'price_suffix' => '€*', 'input_value' => 'polaroid', 'data_type' => 'fixed' ),
                'extra-aperitif-phone' => array( 'label' => 'Telèfon Ring Messages', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/FOTO-5.4.7.jpeg'), 'price' => '95', 'price_suffix' => 'per', 'description' => 'Rebreu els missatges via WeTransfer després del casament.', 'input_value' => 'ring_phone', 'data_type' => 'fixed' ),
            )
        ),
        'aperitif_food' => array(
            'id' => 'aperitif_food',
            'label' => 'Extres menjar i begudes aperitiu',
            'items' => array(
                 'extra-food-ham' => array( 'label' => 'Tallador de pernil', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/FOTO-5.5.1-scaled.jpeg'), 'pre_price' => 'Supl.', 'price' => '910', 'price_suffix' => '€*', 'input_value' => 'ham', 'data_type' => 'fixed' ),
                 'extra-food-cheese' => array( 'label' => 'Carro de formatges', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/FOTO-5.5.2.jpeg'), 'pre_price' => 'Supl.', 'price' => '6,50', 'price_suffix' => '€* per persona', 'input_value' => 'cheese_cart', 'data_type' => 'per_person' ),
                 'extra-food-beer' => array( 'label' => 'Carro de cerveses', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.5.3.jpg'), 'pre_price' => 'Supl.', 'price' => '4,50', 'price_suffix' => '€* per persona', 'input_value' => 'beer_cart', 'data_type' => 'per_person' ),
                 'extra-food-aperol' => array( 'label' => 'Aperol Spritz', 'image' => array('default' => 'https://placeholder.pics/svg/400x400'), 'pre_price' => 'Supl.', 'price' => '3,50', 'price_suffix' => '€* per persona', 'input_value' => 'aperol', 'data_type' => 'per_person' ),
                 'extra-food-sangria' => array( 'label' => 'Sangria', 'image' => array('default' => 'https://placeholder.pics/svg/400x400'), 'pre_price' => 'Supl.', 'price' => '3,50', 'price_suffix' => '€* per persona', 'input_value' => 'sangria', 'data_type' => 'per_person' ),
            )
        ),
        'banquet_extras' => array(
            'id' => 'banquet_extras',
            'label' => 'Extres Banquet',
            'items' => array(
                'extra-banquet-cava' => array( 
                    'label' => 'Torre de cava', 
                    'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/FOTO-5.6.1-1-scaled.jpg'), 
                    'pre_price' => 'Supl.',
                    'price' => '125', 
                    'price_suffix' => '€', 
                    'input_value' => 'cava_tower',
                    'data_type' => 'fixed',
                    'description' => "Si escolliu aquesta opció, el pastís no es tallarà sino que es presentarà en una taula de fusta al costat de la torre de copes. Quan arribeu a la taula tirareu el cava per sobre la torre i després fareu el brindis directament. *Si voleu estovalles a la taula les heu de portar vosaltres"
                ),
            )
        ),
        'party_extras' => array(
            'id' => 'party_extras',
            'label' => 'Extres Discoteca i Barra Lliure',
            'items' => array(
                'extra-party-photobooth' => array( 'label' => 'Fotomatón Torre Sever', 'image' => array('default' => 'https://placeholder.pics/svg/400x400'), 'pre_price' => 'Supl.', 'price' => '390', 'price_suffix' => '€*', 'input_value' => 'photobooth', 'data_type' => 'fixed', 'description' => "*Logo personalitzat opcional.\nEnviar JPG/PNG amb documents de tancament." ),
                'extra-party-mojitos' => array( 'label' => 'Mojitos', 'image' => array('default' => 'https://placeholder.pics/svg/400x400'), 'pre_price' => 'Supl.', 'price' => '5', 'price_suffix' => '€ per comensal*', 'input_value' => 'mojitos', 'data_type' => 'per_person' ),
                'extra-party-projector' => array( 'label' => 'Projector', 'image' => array('default' => 'https://placeholder.pics/svg/400x400'), 'pre_price' => 'Supl.', 'price' => '200', 'price_suffix' => '€*', 'input_value' => 'projector', 'data_type' => 'fixed', 'description' => "Vídeo a enviar 15 dies abans a gestio@torresever.com" ),
                'extra-party-sweet' => array( 'label' => 'Taula dolça Dulce Emy i croissants salats', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/FOTO-5.7.4-scaled.jpg'), 'pre_price' => 'Supl.', 'price' => '8,50', 'price_suffix' => '€ per comensal*', 'input_value' => 'sweet_table_premium', 'data_type' => 'per_person' ),
                'extra-party-candy' => array( 'label' => 'Candy bar i croissants salats', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-5.7.5-scaled.jpg'), 'pre_price' => 'Supl.', 'price' => '4,50', 'price_suffix' => '€ per comensal*', 'input_value' => 'candy_bar', 'data_type' => 'per_person' ),
                'extra-party-croissants' => array( 'label' => 'Croissants salats i dolços', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/FOTO-5.7.10-1.jpg'), 'pre_price' => 'Supl.', 'price' => '4,50', 'price_suffix' => '€ per comensal*', 'input_value' => 'croissants', 'data_type' => 'per_person' ),
                'extra-party-mcdonalds' => array( 'label' => 'Hamburgueses del McDonalds', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/FOTO-5.7.7.jpg'), 'price' => '0', 'price_display' => 'A consultar preu', 'input_value' => 'burgerMain', 'special_type' => 'mcdonalds' ),
                'extra-party-subway' => array( 'label' => 'Subway pizzas', 'image' => array('default' => 'https://placeholder.pics/svg/400x400'), 'price' => '5.50', 'price_suffix' => '€', 'input_value' => 'subway_pizza', 'data_type' => 'per_person' ),
                'extra-party-donuts' => array( 'label' => 'Donutera (50 donuts)', 'image' => array('default' => 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/FOTO-5.7.9-scaled.jpg'), 'price' => '200', 'price_suffix' => '€*', 'price_display' => 'Donuts extra 1€/u. Si trien aquesta opció quants donuts volen?', 'input_value' => 'donutsMain', 'special_type' => 'donuts' ),
            )
        )
    );

    // Merge in admin-added custom extras
    $saved_extras_data = get_option('wedding_extras_data', array());
    if ( !empty($saved_extras_data) && is_array($saved_extras_data) ) {
        foreach ( $saved_extras_data as $section_key => $section_data ) {
            if ( isset($section_data['items']) && is_array($section_data['items']) ) {
                foreach ( $section_data['items'] as $custom_item ) {
                    if ( empty($custom_item['label']) ) continue;
                    
                    $item_id = isset($custom_item['id']) ? $custom_item['id'] : 'custom_extra_' . uniqid();
                    $img_url = isset($custom_item['image']) ? $custom_item['image'] : '';
                    
                    $merged_item = array(
                        'label'       => $custom_item['label'],
                        'image'       => array('default' => $img_url),
                        'price'       => isset($custom_item['price']) ? $custom_item['price'] : '0',
                        'price_suffix'=> isset($custom_item['price_suffix']) ? $custom_item['price_suffix'] : '',
                        'input_value' => sanitize_title($item_id),
                        'data_type'   => isset($custom_item['data_type']) ? $custom_item['data_type'] : 'fixed',
                        'is_custom'   => true,
                    );

                    if ( !empty($custom_item['pre_price']) ) {
                        $merged_item['pre_price'] = $custom_item['pre_price'];
                    }
                    if ( !empty($custom_item['description']) ) {
                        $merged_item['description'] = $custom_item['description'];
                    }
                    if ( !empty($custom_item['tax']) ) {
                        $merged_item['tax'] = $custom_item['tax'];
                    }

                    if ( isset($structure[$section_key]) ) {
                        $structure[$section_key]['items'][$item_id] = $merged_item;
                    }
                }
            }
        }
    }

    return $structure;
}
// Function to define providers structure
function wedding_get_providers_structure() {
    return array(
        'prov_photographers' => array(
            'label' => 'Fotògrafs',
            'items' => array(
                array(
                    'id' => 'ivan-pujol',
                    'title' => 'IVAN PUJOL',
                    'subtitle' => 'FOTO',
                    'image' => 'https://placehold.net/400x400.png',
                    'web' => 'https://www.ivanpujolphoto.com/',
                    'phone' => '680 28 56 78',
                    'instagram' => '@ivanpujol',
                ),
                array(
                    'id' => 'marta-bacardit',
                    'title' => 'MARTA BACARDIT',
                    'subtitle' => 'FOTO+VIDEO',
                    'image' => 'https://placehold.net/400x400.png',
                    'web' => 'https://www.martabacarditweddings.com/',
                    'phone' => '649 96 96 08',
                    'instagram' => '@marta_bacardit_weddings',
                ),
                array(
                    'id' => 'abril-bodas',
                    'title' => 'ABRIL BODAS',
                    'subtitle' => 'FOTO+VIDEO',
                    'image' => 'https://placehold.net/400x400.png',
                    'web' => 'https://www.abrilbodas.es/',
                    'phone' => '93 756 29 90',
                    'instagram' => '@abrilbodas',
                ),
                array(
                    'id' => 'pere-cobacho',
                    'title' => 'PERE COBACHO',
                    'subtitle' => 'FOTO+VIDEO',
                    'image' => 'https://placehold.net/400x400.png',
                    'web' => 'https://www.perecobacho.com/',
                    'phone' => '647 74 14 26',
                    'instagram' => '@perecobacho',
                ),
                array(
                    'id' => 'wabisabi',
                    'title' => 'WABISABI',
                    'subtitle' => 'FOTO+VIDEO',
                    'image' => 'https://placehold.net/400x400.png',
                    'web' => 'https://www.wabisabifotografia.com/',
                    'phone' => '664 345 620',
                    'email' => 'info@wabisabi.cat',
                ),
                array(
                    'id' => 'ourwhiteday',
                    'title' => 'OURWHITEDAY',
                    'subtitle' => 'FOTO+VIDEO+DRON',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '659 30 62 70',
                    'email' => 'ourwhiteday@gmail.com',
                    'instagram' => '@ourwhiteday',
                ),
                array(
                    'id' => 'cerezo-en-flor',
                    'title' => 'CEREZO EN FLOR',
                    'subtitle' => 'FOTO',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '675 34 53 07 (Adri)',
                    'email' => 'hi@cerezoenflor.net',
                    'instagram' => '@cerezoenflor.studio',
                ),
            )
        ),
        'prov_florists' => array(
            'label' => 'Floristes',
            'items' => array(
                array(
                    'id' => 'kitina',
                    'title' => 'El Taller De La Kitina',
                    'subtitle' => '',
                    'image' => 'https://placehold.net/400x400.png',
                    'web' => 'https://www.eltallerdekitina.com/',
                    'phone' => '667 81 96 76',
                ),
                array(
                    'id' => 'blommor',
                    'title' => 'Blommor Floristes',
                    'subtitle' => '',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '938 49 75 51',
                    'email' => 'info@blommor.eu',
                ),
            )
        ),
        'prov_decoration' => array(
            'label' => 'Decoració',
            'items' => array(
                array(
                    'id' => 'komorebi',
                    'title' => 'Komorebi Events Flors',
                    'subtitle' => '',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '620 02 14 27',
                    'email' => 'komorebi@komorebi2024.com',
                ),
                array(
                    'id' => 'titins-things',
                    'title' => 'Elements Decoració',
                    'subtitle' => 'Titin\'s Things',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '654 44 27 24',
                    'instagram' => '@titinsthings',
                ),
            )
        ),
        'prov_beauty' => array(
            'label' => 'Maquillatge i Perruqueria',
            'items' => array(
                array(
                    'id' => 'anais-boada',
                    'title' => 'Anaïs Boada',
                    'subtitle' => '',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '613 19 97 19',
                    'instagram' => '@anaisboada',
                ),
                array(
                    'id' => 'one-mirror-please',
                    'title' => 'One Mirror Please',
                    'subtitle' => '',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '699 26 25 54 (Natàlia)',
                    'instagram' => '@one.mirror.please',
                ),
            )
        ),
        'prov_photobooth' => array(
            'label' => 'FOTOMATÓN',
            'items' => array(
                array(
                    'id' => 'kombi-with-love',
                    'title' => 'Kombi With Love',
                    'subtitle' => '',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '675 28 98 37 (Natàlia)',
                    'email' => 'info@kombiwithlove.com',
                ),
                array(
                    'id' => 'ilsotec',
                    'title' => 'Ilsotec Events',
                    'subtitle' => '',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '938 49 75 51',
                    'email' => 'bodas@ilsotec.com',
                ),
                array(
                    'id' => 'la-instant',
                    'title' => 'La Instant',
                    'subtitle' => 'Photocalls Polaroid vintage',
                    'image' => 'https://placehold.net/400x400.png',
                    'web' => 'https://www.lainstant.com/',
                    'phone' => '680 285 678',
                ),
            )
        ),
        'prov_music' => array(
            'label' => 'Música en Directe',
            'items' => array(
                array(
                    'id' => 'mar-exposito',
                    'title' => 'Solista o Grup Música',
                    'subtitle' => 'Mar Expósito',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '645 97 68 43',
                    'instagram' => '@mar.exposito',
                ),
                array(
                    'id' => 'music-for-events',
                    'title' => 'Grup Música',
                    'subtitle' => 'Music for events',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '646 05 96 53',
                    'instagram' => '@musicforevents.es',
                ),
            )
        ),
        'prov_transport' => array(
            'label' => 'Transport',
            'items' => array(
                array(
                    'id' => 'ivan-molist',
                    'title' => 'Autobus',
                    'subtitle' => 'Iván Molist Viatges',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '616 29 81 28',
                ),
                array(
                    'id' => 'taxi-adrian',
                    'title' => 'TAXI',
                    'subtitle' => 'Adrián',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '697 96 25 47',
                ),
            )
        ),
        'prov_accommodation' => array(
            'label' => 'Allotjament',
            'items' => array(
                array(
                    'id' => 'can-llevover',
                    'title' => 'Casa Rural',
                    'subtitle' => 'Can Llevover',
                    'description' => 'Capacitat 40 persones',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '675 28 98 37',
                    'email' => 'canllevorer@gmail.com',
                ),
                array(
                    'id' => 'la-cria',
                    'title' => 'Casa amb Piscina',
                    'subtitle' => 'La Cria de Caldes',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '663 82 03 19',
                ),
                array(
                    'id' => 'broquetas',
                    'title' => 'Hotel Spa Termal',
                    'subtitle' => 'Rv Hotel Broquetas',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '638 52 54 68 (Xavi)',
                ),
            )
        ),
        'prov_others' => array(
            'label' => 'Altres Proveïdors',
            'items' => array(
                array(
                    'id' => 'guspira',
                    'title' => 'Fums de Colors',
                    'subtitle' => 'Guspira Events',
                    'image' => 'https://placehold.net/400x400.png',
                    'web' => 'https://guspiraevents.com/',
                    'phone' => '608 72 22 27',
                ),
                array(
                    'id' => 'kikao',
                    'title' => 'Cuidadors de Mascotes',
                    'subtitle' => 'Kikao',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '670 61 35 16',
                    'instagram' => '@kikao.mascotas',
                ),
                array(
                    'id' => 'cotxe-antic',
                    'title' => 'Cotxe Antic',
                    'subtitle' => 'Entrades, sessions fotogràfiques',
                    'image' => 'https://placehold.net/400x400.png',
                    'phone' => '637 52 74 51',
                ),
            )
        ),
    );

    return $structure;
}
