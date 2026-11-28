<?php
/**
 * Solo para la vista previa en WordPress Playground (no va al website en vivo).
 * Playground no puede enviar correo: este mu-plugin atrapa wp_mail, lo guarda en el log
 * y lo muestra en /?lance_mail_log=1 para poder probar el formulario de reserva.
 */
// Seguro extra: si por error llega a un sitio real, no hace nada.
if (!in_array(strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]), ['127.0.0.1', 'localhost', '[::1]'], true)) return;

add_filter('pre_wp_mail', function ($null, $atts) {
    $f = WP_CONTENT_DIR . '/lance-mail-log.json';
    $log = is_file($f) ? json_decode((string) file_get_contents($f), true) : [];
    $log[] = ['to' => $atts['to'], 'subject' => $atts['subject'], 'message' => $atts['message'], 'headers' => $atts['headers']];
    file_put_contents($f, wp_json_encode($log));
    return true;
}, 10, 2);
add_action('init', function () {
    if (isset($_GET['lance_mail_log'])) {
        header('Content-Type: application/json');
        $f = WP_CONTENT_DIR . '/lance-mail-log.json';
        echo is_file($f) ? file_get_contents($f) : '[]';
        exit;
    }
});
