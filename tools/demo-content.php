<?php
/**
 * Contenido demo de Lance Seamless: paginas, series, films, piezas, opciones y fotos de ejemplo.
 * Todo lo que crea lleva la meta _lance_demo para poder borrarlo.
 *
 * Crear:   wp eval-file tools/demo-content.php          (o el paso runPHP del blueprint)
 * Borrar:  wp eval 'define("LANCE_DEMO_REMOVE", true); require "tools/demo-content.php";'
 * Borradores (para el sitio en vivo): define("LANCE_DEMO_STATUS", "draft") antes de cargarlo.
 *
 * Los huecos se quedan como huecos: sin bio, sin email, sin WhatsApp, sin anios ni clientes inventados.
 */
if (!defined('ABSPATH')) {
    exit;
}
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$status = defined('LANCE_DEMO_STATUS') ? LANCE_DEMO_STATUS : 'publish';

// --- Borrar lo demo ---
$demo_ids = get_posts(['post_type' => 'any', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_lance_demo', 'meta_value' => '1']);
if (defined('LANCE_DEMO_REMOVE') || $demo_ids) {
    foreach ($demo_ids as $id) {
        wp_delete_post($id, true);
    }
    foreach (array_keys(lance_demo_mods()) as $k) {
        remove_theme_mod($k);
    }
    if (defined('LANCE_DEMO_REMOVE')) {
        echo "Demo removed.\n";
        return;
    }
}

function lance_demo_mods() {
    return ['lance_hero' => 0, 'lance_onred_1' => 0, 'lance_onred_2' => 0, 'lance_onred_3' => 0, 'lance_retrato' => 0, 'lance_clientes' => 0,
        'lance_svc_foto_en' => 0, 'lance_svc_foto_es' => 0, 'lance_svc_film_en' => 0, 'lance_svc_film_es' => 0, 'lance_svc_post_en' => 0, 'lance_svc_post_es' => 0];
}

// --- Fotos ---
$alts = require __DIR__ . '/demo-alts.php';
$att = [];
foreach ($alts as $rel => $alt) {
    $src = __DIR__ . '/demo-fotos/' . $rel;
    if (!is_file($src)) {
        continue;
    }
    $tmp = wp_tempnam(basename($rel));
    copy($src, $tmp);
    $id = media_handle_sideload(['name' => basename($rel), 'tmp_name' => $tmp], 0);
    if (is_wp_error($id)) {
        @unlink($tmp);
        echo 'Skip ' . $rel . ': ' . $id->get_error_message() . "\n";
        continue;
    }
    update_post_meta($id, '_lance_demo', '1');
    update_post_meta($id, '_wp_attachment_image_alt', $alt[0]);
    if ($alt[1] !== '') {
        update_post_meta($id, 'alt_es', $alt[1]);
    }
    $att[$rel] = $id;
}
$A = function ($rel) use ($att) {
    return $att[$rel] ?? 0;
};

function lance_demo_post($args, $meta = [], $thumb = 0) {
    $id = wp_insert_post(wp_slash($args + ['post_status' => 'publish']), true);
    if (is_wp_error($id)) {
        echo 'Error: ' . $id->get_error_message() . "\n";
        return 0;
    }
    update_post_meta($id, '_lance_demo', '1');
    foreach ($meta as $k => $v) {
        if (is_array($v)) {
            foreach ($v as $one) {
                add_post_meta($id, $k, $one);
            }
        } elseif ($v !== '' && $v !== null) {
            update_post_meta($id, $k, $v);
        }
    }
    if ($thumb) {
        set_post_thumbnail($id, $thumb);
    }
    return $id;
}

// --- Ajustes del sitio ---
update_option('blogname', 'Lance Gonzalez');
update_option('blogdescription', 'Editorial and commercial photography, fashion films and graphic design by Lance Gonzalez, Puerto Rico.');
update_option('permalink_structure', '/%postname%/');
if (get_post(1) && get_post(1)->post_name === 'hello-world') {
    wp_delete_post(1, true);
}
if (get_post(2) && get_post(2)->post_name === 'sample-page') {
    wp_delete_post(2, true);
}

// --- Paginas ---
$pg = function ($slug, $title, $excerpt, $extra = [], $meta = []) use ($status) {
    return lance_demo_post(['post_type' => 'page', 'post_name' => $slug, 'post_title' => $title, 'post_excerpt' => $excerpt, 'post_status' => $status] + $extra, $meta);
};
$home = $pg('inicio', 'Home', 'Editorial and commercial photography, fashion films and graphic design by Lance Gonzalez, Puerto Rico.', [], ['titulo_seo' => 'Lance Gonzalez: fashion photographer and filmmaker in Puerto Rico']);
$pg('fotografia', 'Photography', 'Editorial and commercial photography by Lance Gonzalez, Puerto Rico.');
$pg('film', 'Film', 'Fashion films, runway and commercials directed and shot by Lance Gonzalez.');
$pg('diseno', 'Design', 'Branding, product art and cover art by Lance Gonzalez.');
$pg('sobre', 'About', 'Lance Gonzalez: fashion photographer and filmmaker in Puerto Rico. Services, clients and resume.', [], ['titulo_seo' => 'About Lance Gonzalez']);
$reserva = $pg('reserva', 'Book', 'Tell Lance about your shoot: project type, date and budget. Or write on WhatsApp.', [], ['titulo_seo' => 'Book a shoot with Lance Gonzalez']);
$es = $pg('es', 'Inicio', 'Fotografía editorial y comercial, fashion films y diseño gráfico de Lance Gonzalez, Puerto Rico.', [], ['titulo_seo' => 'Lance Gonzalez: fotógrafo de moda y cineasta en Puerto Rico']);
$es_reserva = $pg('reserva', 'Reserva', 'Cuéntale a Lance de tu proyecto: tipo, fecha y presupuesto. O escríbele por WhatsApp.', ['post_parent' => $es], ['titulo_seo' => 'Reserva con Lance Gonzalez']);
update_post_meta($home, 'pareja', $es);
update_post_meta($es, 'pareja', $home);
update_post_meta($reserva, 'pareja', $es_reserva);
update_post_meta($es_reserva, 'pareja', $reserva);
if ($status === 'publish') {
    update_option('show_on_front', 'page');
    update_option('page_on_front', $home);
}

// --- Series ---
$ed = 'editorial/';
$co = 'comercial/';
$series = [
    // [categoria, foto, titulo, ancha, inicio, subtitulo, galeria]
    ['editorial', $ed . 'ed-3-2-1024x986.jpg', '', 0, 0, '4 photos, red studio', [$ed . 'ed-1-2-1024x740.jpg', $ed . 'ed-3-2-1024x986.jpg', $co . 'co-92-min.jpg', $ed . 'ed-39-1024x661.jpg']],
    ['editorial', $ed . 'ed-21-1024x839.jpg', '', 0, 2],
    ['editorial', $ed . 'ed-22-683x1024.jpg', '', 0, 0],
    ['editorial', $ed . 'ed-27-793x1024.jpg', '', 0, 0],
    ['editorial', $ed . 'ed-32-1024x683.jpg', '', 1, 0],
    ['editorial', $ed . 'ed-36-1024x683.jpg', '', 1, 0],
    ['editorial', $ed . 'ed-35-683x1024.jpg', '', 0, 0],
    ['editorial', $ed . 'ed-37-683x1024.jpg', '', 0, 4],
    ['editorial', $ed . 'ed-38-1024x683.jpg', '', 1, 0],
    ['editorial', $ed . 'ed-42-683x1024.jpg', '', 0, 0],
    ['editorial', $ed . 'ed-52-708x1024.jpg', '', 0, 0],
    ['editorial', $ed . 'ed-45-1024x681.jpg', '', 1, 0],
    ['editorial', $ed . 'ed-54-685x1024.jpg', '', 0, 0],
    ['editorial', $ed . 'ed-76-682x1024.jpg', '', 0, 1],
    ['editorial', $ed . 'ed-9-1.jpg', '', 0, 0],
    ['editorial', $ed . 'ed-93-1024x780.jpg', '', 0, 3],
    ['comercial', $co . 'co-92-min.jpg', '', 1, 0],
    ['comercial', $co . 'co-8-min.jpg', 'Capodarte', 0, 2],
    ['comercial', $co . 'co-27-min.jpg', 'Macadamia Professional', 0, 3],
    ['comercial', $co . 'co-97-min.jpg', '', 0, 1],
    ['comercial', $co . 'co-5-min.jpg', '', 0, 4],
    ['comercial', $co . 'co-33-min-1024x683.jpg', '', 1, 0],
    ['comercial', $co . 'co-6-min-1.jpg', '', 0, 0],
    ['comercial', $co . 'co-95-min-686x1024.jpg', '', 0, 0],
    ['comercial', $co . 'co-85-min.jpg', '', 0, 0],
    ['comercial', $co . 'co-93-min.jpg', '', 0, 0],
];
foreach ($series as $i => $s) {
    $gal = $s[6] ?? [$s[1]];
    lance_demo_post([
        'post_type' => 'serie', 'post_status' => $status, 'post_title' => $s[2], 'post_name' => 'demo-serie-' . ($i + 1), 'menu_order' => $i + 1,
        'post_excerpt' => $s[0] === 'comercial' ? 'A commercial campaign by Lance Gonzalez.' : ($i === 0 ? 'An editorial series by Lance Gonzalez on a red studio backdrop.' : 'An editorial series by Lance Gonzalez.'),
    ], [
        'categoria' => $s[0], 'ancha' => $s[3] ? '1' : '', 'inicio' => $s[4] ?: '', 'subtitulo' => $s[5] ?? '',
        'galeria' => array_values(array_filter(array_map($A, $gal))),
    ], $A($s[1]));
}

// --- Films ---
$f = 'films/';
$films = [
    // [titulo, miniatura, tipo, demo_reel, cliente]
    ['Demo reel', '2025_05_Thumnails-lance-03.jpg', 'fashion', 1, ''],
    ['Summer Sirens', '2025_05_Thumnails-lance-01.jpg', 'fashion', 0, ''],
    ['Puerto Rico Fashion Week', '2025_05_Thumnails-lance-02-02.jpg', 'documental', 0, ''],
    ['Atelier Patricia Rivera', '2025_05_Thumnails-lance-04.jpg', 'fashion', 0, 'Atelier Patricia Rivera'],
    ['Miss Mundo', '2025_05_Thumnails-lance-07.jpg', 'fashion', 0, ''],
    ['Poison Ivy', '2025_05_Thumnails-lance-05.jpg', 'fashion', 0, ''],
    ['Expo Moda Puerto Rico', '2025_06_Thumnail-expo-moda-2048x1152.jpg', 'comercial', 0, ''],
    ['Chick-fil-A', '2025_06_Thumnails-07.jpg', 'comercial', 0, ''],
    ['Chavela', '2025_06_Thumnails-03.jpg', 'comercial', 0, ''],
    ['Karate', '2025_06_Thumnails-04.jpg', 'comercial', 0, ''],
    ['El Churry', '2025_06_Thumnails-01.jpg', 'comercial', 0, ''],
    ["Woody's for Men", '2025_06_Thumnails-05.jpg', 'comercial', 0, ''],
    ['Air-Con', '2025_06_Thumnails-10.jpg', 'comercial', 0, ''],
    ['Parque de las Ciencias', '2025_06_Thumnails-09.jpg', 'comercial', 0, ''],
];
foreach ($films as $i => $fm) {
    $seo = $fm[0] === 'Atelier Patricia Rivera' ? ['titulo_seo' => 'Atelier Patricia Rivera, fashion film: Lance Gonzalez'] : [];
    lance_demo_post([
        'post_type' => 'film', 'post_status' => $status, 'post_title' => $fm[0], 'menu_order' => $i + 1,
        'post_excerpt' => $fm[0] === 'Atelier Patricia Rivera' ? 'Atelier Patricia Rivera, a fashion film by Lance Gonzalez.' : $fm[0] . ', a film by Lance Gonzalez.',
    ], ['tipo' => $fm[2], 'demo_reel' => $fm[3] ? '1' : '', 'cliente' => $fm[4]] + $seo, $A($f . $fm[1]));
}

// --- Piezas de diseno ---
foreach ([['Black Ananas', 'gd-08.jpg', 'Product art'], ['La Chancla de Abuela', 'gd-14.jpg', 'Poster'], ['Locura Colectiva', 'gd-15.jpg', 'Logo, video podcast'], ['Cual fue mi pecado', 'gd-22.jpg', 'Cover art']] as $i => $pz) {
    lance_demo_post(['post_type' => 'pieza', 'post_status' => $status, 'post_title' => $pz[0], 'menu_order' => $i + 1], ['tipo' => $pz[2]], $A('diseno/' . $pz[1]));
}

// --- Opciones del sitio (solo lo que ya esta en el diseno; el resto queda como hueco) ---
set_theme_mod('lance_hero', $A($ed . 'ed-1-2-1024x740.jpg'));
set_theme_mod('lance_onred_1', $A($ed . 'ed-3-2-1024x986.jpg'));
set_theme_mod('lance_onred_2', $A($co . 'co-92-min.jpg'));
set_theme_mod('lance_onred_3', $A($ed . 'ed-39-1024x661.jpg'));
set_theme_mod('lance_retrato', $A($f . '2017_06_362237701_7022560007758697_818298976327676539_n.jpg'));
set_theme_mod('lance_clientes', "Puerto Rico Fashion Week\nExpo Moda Puerto Rico\nMiss Mundo\nAtelier Patricia Rivera\nChick-fil-A\nParque de las Ciencias\nWoody's for Men\nAir-Con\nEl Churry\nCapodarte\nMacadamia Professional\nEgo Shoes");
set_theme_mod('lance_svc_foto_en', "Commercial and advertising\nFashion and editorial\nLifestyle and brand\nFood and beverage\nCorporate and headshots\nPrint-ready formatting");
set_theme_mod('lance_svc_foto_es', "Comercial y publicidad\nModa y editorial\nLifestyle y marca\nComida y bebida\nCorporativo y headshots\nArchivos listos para imprenta");
set_theme_mod('lance_svc_film_en', "Music video\nDirection and cinematography\nOn-set management\nLighting, grip and electric\nSocial media content bundles");
set_theme_mod('lance_svc_film_es', "Videos musicales\nDirección y cinematografía\nManejo de set\nIluminación, grip y eléctrico\nPaquetes de contenido para redes");
set_theme_mod('lance_svc_post_en', "Video editing\nColor correction and grading\nMotion graphics and animation\nVisual effects (VFX)\nHigh-end retouching\nEditorial storytelling projects");
set_theme_mod('lance_svc_post_es', "Edición de video\nCorrección y gradación de color\nMotion graphics y animación\nEfectos visuales (VFX)\nRetoque high-end\nProyectos de storytelling editorial");

flush_rewrite_rules();
echo "Demo content ready.\n";
