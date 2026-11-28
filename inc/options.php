<?php
// Opciones del sitio en el Customizer (Appearance > Customize > Lance). Vacio = se ve el hueco [...].
defined('ABSPATH') || exit;

function lance_option_fields() {
    return [
        'lance_contacto' => ['Contact and links', [
            'whatsapp' => ['WhatsApp number (with country code)', 'text'],
            'email' => ['Email (receives the booking form)', 'text'],
            'instagram' => ['Instagram URL', 'url'],
            'vimeo' => ['Vimeo URL', 'url'],
            'youtube' => ['YouTube URL', 'url'],
            'facebook' => ['Facebook URL', 'url'],
            'resume' => ['Resume (PDF)', 'file'],
        ]],
        'lance_sobre' => ['About Lance', [
            'retrato' => ['Portrait', 'image'],
            'bio_en' => ['Bio (English, 2 to 3 lines)', 'textarea'],
            'bio_es' => ['Bio (Spanish)', 'textarea'],
            'resp_en' => ['How soon Lance replies (English)', 'text'],
            'resp_es' => ['How soon Lance replies (Spanish)', 'text'],
            'clientes' => ['Clients (one per line)', 'textarea'],
        ]],
        'lance_servicios' => ['Services (one per line)', [
            'svc_foto_en' => ['Photography Production (EN)', 'textarea'],
            'svc_foto_es' => ['Photography Production (ES)', 'textarea'],
            'svc_film_en' => ['Film Production (EN)', 'textarea'],
            'svc_film_es' => ['Film Production (ES)', 'textarea'],
            'svc_post_en' => ['Post-Production (EN)', 'textarea'],
            'svc_post_es' => ['Post-Production (ES)', 'textarea'],
        ]],
        'lance_portada' => ['Home photos', [
            'hero' => ['Hero photo', 'image'],
            'onred_1' => ['Photography block, photo 1 (square)', 'image'],
            'onred_2' => ['Photography block, photo 2', 'image'],
            'onred_3' => ['Photography block, photo 3', 'image'],
        ]],
    ];
}

add_action('customize_register', function ($wp) {
    $wp->add_panel('lance', ['title' => 'Lance site options', 'priority' => 30]);
    foreach (lance_option_fields() as $sid => $sec) {
        $wp->add_section($sid, ['title' => $sec[0], 'panel' => 'lance']);
        foreach ($sec[1] as $k => $f) {
            $id = 'lance_' . $k;
            $san = $f[1] === 'url' ? 'esc_url_raw' : (in_array($f[1], ['image', 'file'], true) ? 'absint' : ($f[1] === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field'));
            $default = $k === 'instagram' ? 'https://www.instagram.com/alexlancegonzalez/' : '';
            $wp->add_setting($id, ['default' => $default, 'sanitize_callback' => $san, 'type' => 'theme_mod']);
            $args = ['label' => $f[0], 'section' => $sid, 'settings' => $id];
            if ($f[1] === 'image') $wp->add_control(new WP_Customize_Media_Control($wp, $id, $args + ['mime_type' => 'image']));
            elseif ($f[1] === 'file') $wp->add_control(new WP_Customize_Media_Control($wp, $id, $args + ['mime_type' => 'application']));
            else $wp->add_control($id, $args + ['type' => $f[1]]);
        }
    }
});

// URL del resume (PDF) o ''.
function lance_resume_url() {
    $id = (int) lance_opt('resume');
    return $id ? (string) wp_get_attachment_url($id) : '';
}

// Redes del pie: Instagram, Vimeo, YouTube, Facebook y resume. Vacio = hueco.
function lance_social_links() {
    $out = [];
    foreach ([['instagram', 'Instagram'], ['vimeo', 'Vimeo'], ['youtube', 'YouTube'], ['facebook', 'Facebook']] as $s) {
        $u = lance_opt($s[0]);
        $out[] = $u ? '<li><a href="' . esc_url($u) . '">' . $s[1] . '</a></li>' : '<li>' . lance_hole($s[1]) . '</li>';
    }
    $r = lance_resume_url();
    $lbl = lance_lang() === 'es' ? 'Resumé' : 'Resume';
    $out[] = $r ? '<li><a href="' . esc_url($r) . '">' . $lbl . ' (PDF)</a></li>' : '<li>' . lance_hole($lbl . ' (PDF)') . '</li>';
    return implode('', $out);
}
