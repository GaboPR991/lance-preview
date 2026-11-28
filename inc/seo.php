<?php
// SEO basico: title, meta description, Open Graph, hreflang y schema.
defined('ABSPATH') || exit;

function lance_seo_title() {
    $p = get_queried_object();
    if ($p instanceof WP_Post) {
        $t = trim((string) get_post_meta($p->ID, 'titulo_seo', true));
        if ($t !== '') return $t;
        if (lance_is_home()) return lt('Lance Gonzalez: fashion photographer and filmmaker in Puerto Rico', 'Lance Gonzalez: fotógrafo de moda y cineasta en Puerto Rico');
        return (get_the_title($p) ?: 'Series') . ': ' . lance_name();
    }
    return null;
}
add_filter('pre_get_document_title', function ($t) {
    if (is_404()) return 'Page not found: ' . lance_name();
    return (is_singular() ? lance_seo_title() : null) ?: $t;
});

function lance_seo_desc() {
    $p = get_queried_object();
    if ($p instanceof WP_Post && !post_password_required($p)) {
        $d = trim(wp_strip_all_tags(get_the_excerpt($p)));
        if ($d !== '') return $d;
    }
    $t = get_bloginfo('description');
    return $t ?: 'Editorial and commercial photography, fashion films and graphic design by Lance Gonzalez, Puerto Rico.';
}

function lance_seo_image() {
    $p = get_queried_object();
    $open = ($p instanceof WP_Post) && !post_password_required($p);
    $id = $open ? get_post_thumbnail_id($p) : 0;
    if (!$id && $open && $p->post_type === 'serie') { $g = get_post_meta($p->ID, 'galeria', false); $id = $g ? (int) $g[0] : 0; }
    if (!$id) $id = (int) lance_opt('hero');
    if (!$id) $id = (int) lance_opt('retrato');
    return $id ? wp_get_attachment_image_src($id, 'large') : null;
}

add_action('wp_head', function () {
    $desc = lance_seo_desc();
    $title = wp_get_document_title();
    $url = is_singular() ? get_permalink() : home_url('/');
    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr(lance_name()) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:locale" content="' . (lance_lang() === 'es' ? 'es_PR' : 'en_US') . '">' . "\n";
    $img = lance_seo_image();
    if ($img) {
        echo '<meta property="og:image" content="' . esc_url($img[0]) . '">' . "\n";
        echo '<meta property="og:image:width" content="' . (int) $img[1] . '"><meta property="og:image:height" content="' . (int) $img[2] . '">' . "\n";
    }
    echo '<meta name="twitter:card" content="' . ($img ? 'summary_large_image' : 'summary') . '">' . "\n";
    // hreflang en Inicio y Reserva (y en cualquier pagina con pareja).
    $pair = lance_pareja_url();
    if ($pair && is_page()) {
        $en = lance_lang() === 'es' ? $pair : get_permalink();
        $es = lance_lang() === 'es' ? get_permalink() : $pair;
        echo '<link rel="alternate" hreflang="en" href="' . esc_url($en) . '">' . "\n";
        echo '<link rel="alternate" hreflang="es" href="' . esc_url($es) . '">' . "\n";
        echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($en) . '">' . "\n";
    }
    if (lance_is_home() || lance_current_slug() === 'sobre') lance_schema();
}, 2);

// Person y ProfessionalService. Solo lo que se sabe: nombre, oficio, zona y redes con valor.
function lance_schema() {
    $same = array_values(array_filter([lance_opt('instagram'), lance_opt('vimeo'), lance_opt('youtube'), lance_opt('facebook')]));
    $portrait = (int) lance_opt('retrato');
    $img = $portrait ? wp_get_attachment_image_url($portrait, 'large') : '';
    $person = ['@type' => 'Person', '@id' => home_url('/#lance'), 'name' => lance_name(), 'url' => home_url('/'), 'jobTitle' => 'Fashion photographer and filmmaker', 'homeLocation' => ['@type' => 'Place', 'name' => 'Puerto Rico']];
    if ($img) $person['image'] = $img;
    if ($same) $person['sameAs'] = $same;
    $svc = ['@type' => 'ProfessionalService', '@id' => home_url('/#servicio'), 'name' => lance_name(), 'url' => home_url('/'), 'areaServed' => 'Puerto Rico', 'founder' => ['@id' => home_url('/#lance')],
        'description' => 'Editorial and commercial photography, fashion films and graphic design.'];
    if ($same) $svc['sameAs'] = $same;
    if (lance_email_opt()) $svc['email'] = lance_email_opt();
    echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => [$person, $svc]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>' . "\n";
}
