<?php
get_header();
the_post();
if (post_password_required()) {
    echo '<div class="cab"><h1 class="pag">' . esc_html(get_the_title()) . '</h1></div><section style="padding-top:0">' . get_the_password_form() . '</section>';
    get_footer();
    return;
}
$id = get_the_ID();
$tipo = get_post_meta($id, 'tipo', true) ?: 'fashion';
$grupo = $tipo === 'comercial' ? 'comercial' : 'fashion';
$f = function ($k, $h) use ($id) { $v = trim((string) get_post_meta($id, $k, true)); return $v !== '' ? esc_html($v) : lance_hole($h); };
$texto = trim((string) get_post_meta($id, 'texto', true));
$cred = [];
foreach (lance_lines(get_post_meta($id, 'creditos', true)) as $l) {
    $p = array_map('trim', explode('|', $l, 2));
    $cred[] = [$p[0], $p[1] ?? ''];
}
if (!$cred) foreach ([['Director', '[name]'], ['Camera', '[name]'], ['Edit and color', '[name]'], ['Styling', '[name]'], ['Models', '[names]']] as $c) $cred[] = $c;
$label = lance_film_label($tipo);
$title = get_the_title();
?>
<div class="ficha">
  <div><p class="migas"><a href="<?php echo esc_url(lance_url('film')); ?>">Film</a> / <?php echo $grupo === 'comercial' ? 'Commercials' : 'Fashion films'; ?></p><h1 class="pag"><?php echo esc_html($title); ?></h1></div>
  <dl class="datos"><dt>Type</dt><dd><?php echo esc_html($label); ?></dd><dt>Client</dt><dd><?php echo $f('cliente', 'client'); // phpcs:ignore ?></dd><dt>Year</dt><dd><?php echo $f('anio', 'year'); // phpcs:ignore ?></dd><dt>Role</dt><dd><?php echo $f('rol', 'role'); // phpcs:ignore ?></dd></dl>
</div>
<section style="padding-top:0" aria-label="Video">
  <div class="video" data-video="<?php echo esc_url(lance_video_url(get_post_meta($id, 'video', true))); ?>" data-pendiente="[Vimeo/YouTube: link from Lance]">
    <?php echo lance_img(get_post_thumbnail_id(), ['sizes' => '100vw', 'eager' => true]); // phpcs:ignore ?>
    <button class="play" type="button" aria-label="<?php echo esc_attr('Play ' . $title . ', ' . strtolower($label)); ?>"></button>
  </div>
  <div class="hire" style="margin-top:clamp(2rem,4vw,3rem)">
    <?php echo $texto !== '' ? '<p>' . esc_html($texto) . '</p>' : lance_hole('About the film: 2 to 3 lines from Lance', true); // phpcs:ignore ?>
    <dl class="datos"><?php foreach ($cred as $c) : ?><dt><?php echo esc_html($c[0]); ?></dt><dd><?php echo $c[1] !== '' && $c[1][0] !== '[' ? esc_html($c[1]) : lance_hole(trim((string) $c[1], '[]') ?: 'name'); // phpcs:ignore ?></dd><?php endforeach; ?></dl>
  </div>
  <?php $more = lance_films($grupo, ['limit' => 4, 'exclude' => [$id]]); if ($more) : ?>
  <h3>More <?php echo $grupo === 'comercial' ? 'commercials' : 'fashion films'; ?> <a href="<?php echo esc_url(lance_url('film')); ?>">All films</a></h3>
  <div class="films"><?php foreach ($more as $m) : ?><a href="<?php echo esc_url(get_permalink($m)); ?>"><figure><span class="pl"><?php echo lance_img(get_post_thumbnail_id($m), ['sizes' => '(min-width:861px) 25vw, 50vw']); // phpcs:ignore ?></span><figcaption><?php echo esc_html(get_the_title($m)); ?><small><?php echo esc_html(lance_film_label(get_post_meta($m->ID, 'tipo', true))); ?></small></figcaption></figure></a><?php endforeach; ?></div>
  <?php endif; ?>
</section>
<?php get_footer();
