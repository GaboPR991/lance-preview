<?php
get_header();
the_post();
if (post_password_required()) {
    echo '<div class="cab"><h1 class="pag">' . esc_html(get_the_title()) . '</h1></div><section style="padding-top:0">' . get_the_password_form() . '</section>';
    get_footer();
    return;
}
$id = get_the_ID();
$cat = get_post_meta($id, 'categoria', true) === 'comercial' ? 'comercial' : 'editorial';
$g = array_map('intval', get_post_meta($id, 'galeria', false));
if (!$g && has_post_thumbnail()) $g = [get_post_thumbnail_id()];
$n = count($g);
$f = function ($k, $h) use ($id) { $v = trim((string) get_post_meta($id, $k, true)); return $v !== '' ? esc_html($v) : lance_hole($h); };
$pad = function ($i) { return str_pad((string) $i, 2, '0', STR_PAD_LEFT); };
?>
<div class="ficha">
  <div><p class="migas"><a href="<?php echo esc_url(lance_url('foto') . '#' . $cat); ?>">Photography</a> / <?php echo $cat === 'comercial' ? 'Commercial' : 'Editorial'; ?></p><h1 class="pag"><?php echo lance_title_or_hole(get_post(), 'Series name'); // phpcs:ignore ?></h1></div>
  <dl class="datos"><dt>Client</dt><dd><?php echo $f('cliente', 'client'); // phpcs:ignore ?></dd><dt>Year</dt><dd><?php echo $f('anio', 'year'); // phpcs:ignore ?></dd><dt>Role</dt><dd><?php echo $f('rol', 'role'); // phpcs:ignore ?></dd><dt>Photos</dt><dd><?php echo (int) $n; ?></dd></dl>
</div>
<ol class="galeria" aria-label="Gallery, <?php echo (int) $n; ?> photos"><?php foreach ($g as $i => $pid) : ?><li><figure><?php echo lance_img($pid, ['eager' => $i === 0, 'sizes' => '(min-width:861px) 80vw, 100vw']); // phpcs:ignore ?><figcaption><?php echo $pad($i + 1) . ' / ' . $pad($n); ?></figcaption></figure></li><?php endforeach; ?></ol>
<nav class="sigue" aria-label="More series"><a href="<?php echo esc_url(lance_url('foto') . '#editorial'); ?>">All editorial series</a><a href="<?php echo esc_url(lance_url('foto') . '#comercial'); ?>">Commercial work</a></nav>
<?php get_footer();
