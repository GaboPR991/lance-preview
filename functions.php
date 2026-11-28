<?php
// Tema Lance Seamless. Clasico, sin page builder, sin jQuery.
defined('ABSPATH') || exit;

define('LANCE_V', '1.0.0');

require_once __DIR__ . '/inc/helpers.php';
require_once __DIR__ . '/inc/types.php';
require_once __DIR__ . '/inc/options.php';
require_once __DIR__ . '/inc/form.php';
require_once __DIR__ . '/inc/seo.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_post_type_support('page', 'excerpt');
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('lance-archivo', 'https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..900&display=swap', [], null);
    wp_enqueue_style('lance', get_theme_file_uri('assets/estilos.css'), [], filemtime(get_theme_file_path('assets/estilos.css')));
    wp_enqueue_script('lance', get_theme_file_uri('assets/sitio.js'), [], filemtime(get_theme_file_path('assets/sitio.js')), ['in_footer' => false, 'strategy' => 'defer']);
}, 5);

// Quita lo que WordPress mete y el tema no usa.
add_action('wp_enqueue_scripts', function () {
    foreach (['wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles'] as $h) {
        wp_dequeue_style($h);
    }
}, 100);
remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
remove_action('wp_footer', 'wp_enqueue_global_styles', 1);
remove_action('wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles');
remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');
remove_filter('the_content_feed', 'wp_staticize_emoji');
remove_filter('comment_text_rss', 'wp_staticize_emoji');
remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
add_filter('emoji_svg_url', '__return_false');
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', 'wp_oembed_add_host_js');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'feed_links', 2);
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('wp_head', 'rest_output_link_wp_head');
remove_action('template_redirect', 'rest_output_link_header', 11);
add_filter('the_generator', '__return_empty_string');

// El tema lleva sus propias etiquetas de enlace; evita el dns-prefetch a s.w.org.
add_filter('wp_resource_hints', function ($urls, $rel) {
    if ($rel === 'preconnect') {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous'];
    }
    if ($rel === 'dns-prefetch') {
        $urls = array_filter($urls, function ($u) { return strpos(is_array($u) ? $u['href'] : $u, 's.w.org') === false; });
    }
    return $urls;
}, 10, 2);

// Clase de fondo (rojo, negro o blanco) y clase js para el CSS.
add_filter('body_class', function ($c) {
    $c[] = lance_fondo();
    return $c;
});
add_action('wp_head', function () {
    echo '<script>document.documentElement.classList.add("js")</script>' . "\n";
}, 1);
add_action('wp_head', function () {
    echo '<meta name="color-scheme" content="light">' . "\n";
}, 1);
