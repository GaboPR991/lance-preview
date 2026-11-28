<?php
// Tipos de contenido (serie, film, pieza) y sus campos con Meta Box (gratis).
// Meta Box guarda en meta normal de WordPress; el tema solo lee con get_post_meta.
defined('ABSPATH') || exit;

add_action('init', function () {
    $common = ['show_in_rest' => true, 'has_archive' => false, 'menu_position' => 20, 'supports' => ['title', 'thumbnail', 'excerpt', 'page-attributes']];
    register_post_type('serie', $common + [
        'labels' => ['name' => 'Series', 'singular_name' => 'Serie', 'add_new_item' => 'Add serie', 'edit_item' => 'Edit serie'],
        'public' => true, 'menu_icon' => 'dashicons-format-gallery', 'rewrite' => ['slug' => 'serie'],
    ]);
    register_post_type('film', $common + [
        'labels' => ['name' => 'Films', 'singular_name' => 'Film', 'add_new_item' => 'Add film', 'edit_item' => 'Edit film'],
        'public' => true, 'menu_icon' => 'dashicons-video-alt3', 'rewrite' => ['slug' => 'film'],
    ]);
    register_post_type('pieza', [
        'labels' => ['name' => 'Design pieces', 'singular_name' => 'Design piece', 'add_new_item' => 'Add piece', 'edit_item' => 'Edit piece'],
        'public' => false, 'show_ui' => true, 'show_in_rest' => true, 'menu_position' => 21, 'menu_icon' => 'dashicons-art',
        'supports' => ['title', 'thumbnail', 'page-attributes'], 'has_archive' => false,
    ]);
});

add_filter('rwmb_meta_boxes', function ($boxes) {
    $boxes[] = [
        'title' => 'Serie', 'id' => 'serie', 'post_types' => ['serie'], 'context' => 'normal', 'priority' => 'high',
        'fields' => [
            ['id' => 'categoria', 'name' => 'Category', 'type' => 'select', 'options' => ['editorial' => 'Editorial', 'comercial' => 'Commercial'], 'std' => 'editorial'],
            ['id' => 'cliente', 'name' => 'Client', 'type' => 'text'],
            ['id' => 'anio', 'name' => 'Year', 'type' => 'text', 'size' => 6],
            ['id' => 'rol', 'name' => 'Role', 'type' => 'text'],
            ['id' => 'subtitulo', 'name' => 'Card subtitle', 'type' => 'text', 'desc' => 'Optional. Replaces "client, year" under the card title.'],
            ['id' => 'ancha', 'name' => 'Wide card', 'type' => 'checkbox', 'desc' => 'Spans two columns in the Photography grid.'],
            ['id' => 'inicio', 'name' => 'Home position', 'type' => 'number', 'min' => 0, 'desc' => 'Empty or 0 = not on Home. 1 to 4 = order in the Home row of its category.'],
            ['id' => 'galeria', 'name' => 'Gallery', 'type' => 'image_advanced', 'image_size' => 'thumbnail', 'desc' => 'Drag to reorder. Alt text lives in each photo (and "Alt text (Spanish)").'],
        ],
    ];
    $boxes[] = [
        'title' => 'Film', 'id' => 'film', 'post_types' => ['film'], 'context' => 'normal', 'priority' => 'high',
        'fields' => [
            ['id' => 'tipo', 'name' => 'Type', 'type' => 'select', 'options' => ['fashion' => 'Fashion film', 'documental' => 'Documentary, fashion film', 'comercial' => 'Commercial'], 'std' => 'fashion'],
            ['id' => 'demo_reel', 'name' => 'Demo reel', 'type' => 'checkbox', 'desc' => 'Mark ONE film as the demo reel. It shows on top and not in the lists.'],
            ['id' => 'cliente', 'name' => 'Client', 'type' => 'text'],
            ['id' => 'anio', 'name' => 'Year', 'type' => 'text', 'size' => 6],
            ['id' => 'rol', 'name' => 'Role', 'type' => 'text'],
            ['id' => 'video', 'name' => 'Video URL (Vimeo or YouTube embed)', 'type' => 'url', 'desc' => 'Embed form, e.g. https://player.vimeo.com/video/123 or https://www.youtube.com/embed/ID. Empty keeps the gap.'],
            ['id' => 'texto', 'name' => 'About the film', 'type' => 'textarea', 'rows' => 3],
            ['id' => 'creditos', 'name' => 'Credits', 'type' => 'textarea', 'rows' => 6, 'desc' => 'One per line: Role | Name. Example: Director | Jane Doe'],
        ],
    ];
    $boxes[] = [
        'title' => 'Design piece', 'id' => 'pieza', 'post_types' => ['pieza'], 'context' => 'normal', 'priority' => 'high',
        'fields' => [
            ['id' => 'tipo', 'name' => 'Type of work', 'type' => 'text', 'desc' => 'Example: Poster, Logo, Cover art.'],
            ['id' => 'cliente', 'name' => 'Client', 'type' => 'text'],
        ],
    ];
    $boxes[] = [
        'title' => 'Language', 'id' => 'idioma', 'post_types' => ['page'], 'context' => 'side',
        'fields' => [
            ['id' => 'pareja', 'name' => 'Translation (EN/ES pair)', 'type' => 'post', 'post_type' => 'page', 'field_type' => 'select_advanced', 'placeholder' => 'None', 'desc' => 'Links the English and Spanish pages (language switch and hreflang).'],
        ],
    ];
    $boxes[] = [
        'title' => 'SEO title', 'id' => 'seo', 'post_types' => ['page', 'serie', 'film'], 'context' => 'side',
        'fields' => [
            ['id' => 'titulo_seo', 'name' => 'Title tag', 'type' => 'text', 'desc' => 'Optional. The summary (excerpt) is the meta description.'],
        ],
    ];
    return $boxes;
});

add_action('admin_notices', function () {
    if (!function_exists('rwmb_meta') && current_user_can('install_plugins')) {
        echo '<div class="notice notice-warning"><p><strong>Lance Seamless:</strong> install and activate the free <em>Meta Box</em> plugin to edit the fields of series, films and pieces.</p></div>';
    }
});

// Alt en espanol por foto (campo extra en la mediateca).
add_filter('attachment_fields_to_edit', function ($f, $post) {
    $f['alt_es'] = ['label' => 'Alt text (Spanish)', 'input' => 'text', 'value' => get_post_meta($post->ID, 'alt_es', true)];
    return $f;
}, 10, 2);
add_filter('attachment_fields_to_save', function ($post, $att) {
    if (isset($att['alt_es'])) update_post_meta($post['ID'], 'alt_es', sanitize_text_field($att['alt_es']));
    return $post;
}, 10, 2);

// La pareja EN/ES va en los dos sentidos.
add_action('save_post_page', function ($id) {
    static $busy = false;
    if ($busy || wp_is_post_revision($id)) return;
    $pair = (int) get_post_meta($id, 'pareja', true);
    if ($pair && $pair !== $id && get_post_type($pair) === 'page' && current_user_can('edit_post', $pair)) {
        $busy = true;
        update_post_meta($pair, 'pareja', $id);
        $busy = false;
    }
}, 30);

// serie y film traen enlaces propios: al activar el tema se refrescan las URLs (si no, dan 404 hasta guardar Ajustes > Enlaces permanentes).
add_action('after_switch_theme', 'flush_rewrite_rules');
