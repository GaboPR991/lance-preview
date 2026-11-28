<?php
$blocks = [
    ['foto', lt('Photography Production', 'Producción fotográfica')],
    ['film', lt('Film Production', 'Producción de film')],
    ['post', lt('Post-Production', 'Postproducción')],
];
$any = false;
ob_start();
foreach ($blocks as $b) {
    $items = lance_lines(lance_opt_l('svc_' . $b[0]));
    if (!$items) continue;
    $any = true;
    echo '<div><b>' . esc_html($b[1]) . '</b><ul>';
    foreach ($items as $i) echo '<li>' . esc_html($i) . '</li>';
    echo '</ul></div>';
}
$html = ob_get_clean();
if ($any) echo '<div class="svc">' . $html . '</div>'; // phpcs:ignore
else echo lance_hole(lt('Services: three lists from Lance', 'Servicios: tres listas de Lance'), true); // phpcs:ignore
