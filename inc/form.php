<?php
// Formulario de reserva: sin plugin, por admin-post.php.
// Nonce, honeypot, sanitize_*, misma validacion que sitio.js, wp_mail. No guarda nada en la base de datos.
defined('ABSPATH') || exit;

function lance_tipos($lang) {
    return $lang === 'es'
        ? ['Fotografía: editorial', 'Fotografía: comercial', 'Film: fashion film', 'Film: comercial', 'Diseño gráfico', 'Postproducción']
        : ['Photography: editorial', 'Photography: commercial', 'Film: fashion film', 'Film: commercial', 'Graphic design', 'Post-production'];
}

// Misma regla que sitio.js: con @ debe ser un email; si no, 7 o mas digitos.
function lance_valida($v) {
    $out = [];
    $type = in_array($v['type'], array_merge(lance_tipos('en'), lance_tipos('es')), true);
    if (!$type) $out[] = 'type';
    if (mb_strlen(trim($v['name'])) < 2) $out[] = 'name';
    $c = trim($v['contact']);
    $ok = strpos($c, '@') !== false ? (bool) preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $c) : strlen(preg_replace('/\D/', '', $c)) >= 7;
    if (!$ok) $out[] = 'contact';
    return $out;
}

function lance_reserva_handler() {
    $nonce = isset($_POST['n']) ? sanitize_text_field(wp_unslash($_POST['n'])) : '';
    if (!wp_verify_nonce($nonce, 'lance_reserva')) wp_die('This form expired. Go back, reload the page and send it again.', 'Form expired', ['response' => 403, 'back_link' => true]);

    $from = isset($_POST['from']) ? wp_validate_redirect(esc_url_raw(wp_unslash($_POST['from'])), home_url('/reserva/')) : home_url('/reserva/');
    $from = remove_query_arg(['r', 'e'], $from);
    $lang = (isset($_POST['lang']) && $_POST['lang'] === 'es') ? 'es' : 'en';

    // Honeypot: un bot llena el campo oculto. Se le responde como si hubiera salido bien.
    if (!empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('r', 'ok', $from) . '#enviado');
        exit;
    }

    $g = function ($k) { return isset($_POST[$k]) ? sanitize_text_field(wp_unslash($_POST[$k])) : ''; };
    $date = $g('date');
    if ($date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) $date = '';
    $v = ['type' => $g('type'), 'date' => $date, 'budget' => mb_substr($g('budget'), 0, 200), 'name' => mb_substr($g('name'), 0, 120), 'contact' => mb_substr($g('contact'), 0, 120)];

    // Limite simple contra spam: 5 envios por hora por IP (transient, sin datos personales; la IP solo sale en un hash).
    $rk = 'lance_rl_' . md5(isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '');
    $hits = (int) get_transient($rk);
    if ($hits >= 5) {
        wp_safe_redirect(add_query_arg('r', 'fail', $from) . '#error');
        exit;
    }

    $errs = lance_valida($v);
    if ($errs) {
        // Los valores vuelven por una cookie de 5 minutos en el navegador de quien escribio. No van a la base de datos.
        setcookie('lance_f', rawurlencode(wp_json_encode($v)), ['expires' => time() + 300, 'path' => '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax']);
        wp_safe_redirect(add_query_arg(['r' => 'err', 'e' => implode('.', $errs)], $from) . '#error');
        exit;
    }

    $to = lance_email_opt() ?: get_option('admin_email');
    $body = "Project type: {$v['type']}\nDate: " . ($v['date'] ?: '-') . "\nBudget: " . ($v['budget'] ?: '-') . "\nName: {$v['name']}\nContact: {$v['contact']}\nLanguage: " . strtoupper($lang) . "\nSent from: $from\n";
    $headers = ['Content-Type: text/plain; charset=UTF-8'];
    // Sin saltos de linea (sanitize_text_field ya los quita) y sin <>",; en el nombre, para que no abra otra direccion en Reply-To.
    $rname = trim(str_replace(['<', '>', '"', ',', ';', "\r", "\n"], '', $v['name']));
    if (strpos($v['contact'], '@') !== false && is_email($v['contact'])) $headers[] = 'Reply-To: ' . ($rname !== '' ? $rname . ' ' : '') . '<' . sanitize_email($v['contact']) . '>';
    set_transient($rk, $hits + 1, HOUR_IN_SECONDS);
    $sent = wp_mail($to, 'Booking inquiry: ' . $v['type'] . ' (' . $v['name'] . ')', $body, $headers);

    if ($sent) wp_safe_redirect(add_query_arg('r', 'ok', $from) . '#enviado');
    else wp_safe_redirect(add_query_arg('r', 'fail', $from) . '#error');
    exit;
}
add_action('admin_post_nopriv_lance_reserva', 'lance_reserva_handler');
add_action('admin_post_lance_reserva', 'lance_reserva_handler');

// Estado del formulario al pintar la pagina: 'ok', 'err', 'fail' o ''. Con errores y valores.
function lance_form_state() {
    $r = isset($_GET['r']) ? sanitize_key(wp_unslash($_GET['r'])) : '';
    $s = ['r' => in_array($r, ['ok', 'err', 'fail'], true) ? $r : '', 'errs' => [], 'v' => ['type' => '', 'date' => '', 'budget' => '', 'name' => '', 'contact' => '']];
    if ($s['r'] === 'err' || $s['r'] === 'fail') {
        $e = isset($_GET['e']) ? sanitize_text_field(wp_unslash($_GET['e'])) : '';
        $s['errs'] = array_values(array_intersect(explode('.', $e), ['type', 'name', 'contact']));
        if (!empty($_COOKIE['lance_f'])) {
            $c = json_decode(rawurldecode(wp_unslash($_COOKIE['lance_f'])), true);
            if (is_array($c)) foreach ($s['v'] as $k => $_) if (isset($c[$k])) $s['v'][$k] = sanitize_text_field($c[$k]);
        }
    }
    return $s;
}
