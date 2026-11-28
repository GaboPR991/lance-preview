<?php
defined('ABSPATH') || exit;

function lance_is_es_page($p) {
    if (!($p instanceof WP_Post) || $p->post_type !== 'page') return false;
    if ($p->post_name === 'es' && !$p->post_parent) return true;
    foreach (get_post_ancestors($p) as $a) {
        if (get_post_field('post_name', $a) === 'es') return true;
    }
    return false;
}

// 'en' en la raiz, 'es' bajo /es/.
function lance_lang() {
    static $l = null;
    if ($l === null) $l = lance_is_es_page(get_queried_object()) ? 'es' : 'en';
    return $l;
}

// Texto por idioma: lt('Photography', 'Fotografía').
function lt($en, $es) { return lance_lang() === 'es' ? $es : $en; }

function lance_is_home() {
    $p = get_queried_object();
    return is_front_page() || ($p instanceof WP_Post && $p->post_type === 'page' && $p->post_name === 'es' && !$p->post_parent);
}

function lance_is_reserva() {
    $p = get_queried_object();
    return $p instanceof WP_Post && $p->post_type === 'page' && $p->post_name === 'reserva';
}

// Fondo de cada pagina: rojo en Inicio y Reserva, blanco en Diseno y Sobre, negro en el resto.
function lance_fondo() {
    if (lance_is_home() || lance_is_reserva()) return 'rojo';
    $p = get_queried_object();
    if ($p instanceof WP_Post && $p->post_type === 'page' && in_array($p->post_name, ['diseno', 'sobre'], true)) return 'blanco';
    return 'negro';
}

function lance_name() { return get_bloginfo('name') ?: 'Lance Gonzalez'; }

// URL de cada seccion. Las internas de ES solo existen en ingles (Inicio y Reserva si tienen version).
function lance_url($k) {
    $es = lance_lang() === 'es';
    switch ($k) {
        case 'home': return $es ? home_url('/es/') : home_url('/');
        case 'reserva': return $es ? home_url('/es/reserva/') : home_url('/reserva/');
        case 'foto': return home_url('/fotografia/');
        case 'film': return home_url('/film/');
        case 'diseno': return home_url('/diseno/');
        case 'sobre': return home_url('/sobre/');
    }
    return home_url('/');
}

// Pareja EN/ES de la pagina actual (campo pareja), o null.
function lance_pareja_url() {
    $p = get_queried_object();
    if ($p instanceof WP_Post && $p->post_type === 'page') {
        $id = (int) get_post_meta($p->ID, 'pareja', true);
        if ($id && get_post_status($id) === 'publish') return get_permalink($id);
    }
    return null;
}

function lance_lang_urls() {
    $pair = lance_pareja_url();
    if (lance_lang() === 'es') return ['en' => $pair ?: home_url('/'), 'es' => get_permalink() ?: home_url('/es/')];
    $cur = (is_singular() || is_page()) ? get_permalink() : home_url('/');
    return ['en' => $cur, 'es' => $pair ?: home_url('/es/')];
}

// Opciones del sitio (Customizer).
function lance_opt($k, $d = '') {
    $v = get_theme_mod('lance_' . $k, null);
    if ($v === null && $k === 'instagram') $v = 'https://www.instagram.com/alexlancegonzalez/'; // por confirmar con Lance
    return ($v === null || $v === '' || $v === false) ? $d : $v;
}
function lance_opt_l($k, $d = '') { return lance_opt($k . '_' . lance_lang(), $d); }
function lance_lines($v) { return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $v)))); }

// Hueco del diseno: [texto] con borde punteado.
function lance_hole($t, $block = false) {
    return $block ? '<p class="hole">[' . esc_html($t) . ']</p>' : '<span class="hole">[' . esc_html($t) . ']</span>';
}

function lance_wa_url() {
    $n = preg_replace('/\D/', '', (string) lance_opt('whatsapp'));
    return $n ? 'https://wa.me/' . $n : '';
}
function lance_email_opt() { return sanitize_email((string) lance_opt('email')); }

// Texto del enlace de WhatsApp: numero o hueco.
function lance_wa_label() {
    $n = trim((string) lance_opt('whatsapp'));
    return $n !== '' ? esc_html($n) : lance_hole(lt('number', 'número'));
}
function lance_email_label() {
    $e = lance_email_opt();
    return $e ? esc_html($e) : lance_hole('email');
}

// Alt por idioma: el de la foto (EN) y alt_es (ES).
function lance_alt($id) {
    $en = (string) get_post_meta($id, '_wp_attachment_image_alt', true);
    if (lance_lang() === 'es') {
        $es = (string) get_post_meta($id, 'alt_es', true);
        if ($es !== '') return $es;
    }
    return $en;
}

// <img> con srcset de WordPress. Lazy salvo que se pida eager (hero).
function lance_img($id, $o = []) {
    if (!$id) return '';
    $o = wp_parse_args($o, ['size' => 'full', 'sizes' => '100vw', 'eager' => false, 'attr' => []]);
    $a = ['alt' => lance_alt($id), 'sizes' => $o['sizes'], 'decoding' => 'async'];
    if ($o['eager']) { $a['loading'] = 'eager'; $a['fetchpriority'] = 'high'; }
    else $a['loading'] = 'lazy';
    return wp_get_attachment_image($id, $o['size'], false, array_merge($a, $o['attr']));
}

function lance_cover($post = null) { return get_post_thumbnail_id($post); }

// Series (Photography): por categoria, o las marcadas para Inicio.
function lance_series($cat, $o = []) {
    $o = wp_parse_args($o, ['home' => false, 'limit' => -1]);
    $args = [
        'post_type' => 'serie', 'post_status' => 'publish', 'posts_per_page' => $o['limit'], 'no_found_rows' => true, 'has_password' => false,
        'meta_query' => [['key' => 'categoria', 'value' => $cat]],
        'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
    ];
    if ($o['home']) {
        $args['meta_query'][] = ['key' => 'inicio', 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC'];
        $args['meta_key'] = 'inicio';
        $args['orderby'] = 'meta_value_num';
        $args['order'] = 'ASC';
    }
    return get_posts($args);
}

// URL de video solo de Vimeo o YouTube (forma embed, https). Otra cosa = '' y sale el hueco.
function lance_video_url($v) {
    $u = esc_url_raw(trim((string) $v), ['https']);
    $h = strtolower((string) wp_parse_url($u, PHP_URL_HOST));
    return in_array($h, ['player.vimeo.com', 'www.youtube.com', 'www.youtube-nocookie.com'], true) ? $u : '';
}

function lance_film_group($g) { return $g === 'comercial' ? 'comercial' : 'fashion'; }

function lance_films($g, $o = []) {
    $o = wp_parse_args($o, ['limit' => -1, 'exclude' => []]);
    $q = $g === 'comercial'
        ? ['key' => 'tipo', 'value' => 'comercial']
        : ['key' => 'tipo', 'value' => 'comercial', 'compare' => '!='];
    return get_posts([
        'post_type' => 'film', 'post_status' => 'publish', 'posts_per_page' => $o['limit'], 'no_found_rows' => true, 'has_password' => false,
        'post__not_in' => $o['exclude'],
        'meta_query' => [$q, ['relation' => 'OR', ['key' => 'demo_reel', 'compare' => 'NOT EXISTS'], ['key' => 'demo_reel', 'value' => '1', 'compare' => '!=']]],
        'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
    ]);
}

function lance_reel() {
    $r = get_posts(['post_type' => 'film', 'post_status' => 'publish', 'posts_per_page' => 1, 'meta_key' => 'demo_reel', 'meta_value' => '1', 'no_found_rows' => true, 'has_password' => false]);
    return $r ? $r[0] : null;
}

function lance_film_label($tipo) {
    $m = [
        'fashion' => ['Fashion film', 'Fashion film'],
        'documental' => ['Documentary, fashion film', 'Documental, fashion film'],
        'comercial' => ['Commercial', 'Comercial'],
    ];
    $t = $m[$tipo] ?? $m['fashion'];
    return lt($t[0], $t[1]);
}

// Titulo o hueco (series sin nombre todavia).
function lance_title_or_hole($post, $hole) {
    $t = get_the_title($post);
    return $t !== '' ? esc_html($t) : lance_hole($hole);
}

function lance_menu_items() {
    $es = lance_lang() === 'es';
    return [
        [lance_url('foto'), $es ? 'Fotografía' : 'Photography', 'fotografia'],
        [lance_url('film'), 'Film', 'film'],
        [lance_url('diseno'), $es ? 'Diseño' : 'Design', 'diseno'],
        [lance_url('sobre'), $es ? 'Sobre Lance' : 'About', 'sobre'],
        [lance_url('reserva'), $es ? 'Reserva' : 'Book', 'reserva'],
    ];
}

function lance_current_slug() {
    $p = get_queried_object();
    if ($p instanceof WP_Post) {
        if ($p->post_type === 'page') return $p->post_name;
        if ($p->post_type === 'serie') return 'fotografia';
        if ($p->post_type === 'film') return 'film';
    }
    return '';
}

// Contenido de una pagina como una sola linea de intro.
function lance_intro($default_en, $default_es) {
    if (post_password_required(get_queried_object_id())) return lt($default_en, $default_es);
    $t = trim(wp_strip_all_tags(get_post_field('post_content', get_queried_object_id())));
    return $t !== '' ? $t : lt($default_en, $default_es);
}
