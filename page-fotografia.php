<?php
get_header();
$cards = function ($cat) {
    foreach (lance_series($cat) as $s) {
        $cl = trim((string) get_post_meta($s->ID, 'cliente', true));
        $yr = trim((string) get_post_meta($s->ID, 'anio', true));
        $sub = trim((string) get_post_meta($s->ID, 'subtitulo', true));
        $hole = $cat === 'comercial' ? 'Client' : 'Series name';
        $hole2 = $cat === 'comercial' ? 'Campaign, year' : 'Client, year';
        $line1 = get_the_title($s) !== '' ? esc_html(get_the_title($s)) : lance_hole($hole);
        if ($sub !== '') $line2 = esc_html($sub);
        elseif ($cl !== '' || $yr !== '') $line2 = esc_html(implode(', ', array_filter([$cl, $yr])));
        else $line2 = lance_hole($hole2);
        $wide = get_post_meta($s->ID, 'ancha', true);
        echo '<li' . ($wide ? ' class="ancha"' : '') . '><a href="' . esc_url(get_permalink($s)) . '"><figure>'
            . lance_img(get_post_thumbnail_id($s), ['sizes' => $wide ? '(min-width:861px) 50vw, 100vw' : '(min-width:861px) 25vw, 50vw'])
            . '<figcaption><b>' . $line1 . '</b><small>' . $line2 . '</small></figcaption></figure></a></li>';
    }
};
?>
<div class="cab"><h1 class="pag"><?php the_title(); ?></h1><p><?php echo esc_html(lance_intro('Editorial stories and commercial campaigns, in studio and on location. Each series opens as its own full-screen gallery.', '')); ?></p></div>
<div class="tabs" role="tablist" aria-label="Photography type">
  <button role="tab" id="t-ed" aria-controls="editorial" aria-selected="true" data-hash="editorial" type="button">Editorial</button>
  <button role="tab" id="t-co" aria-controls="comercial" aria-selected="false" data-hash="comercial" type="button" tabindex="-1">Commercial</button>
</div>
<section class="panel" id="editorial" role="tabpanel" aria-labelledby="t-ed" tabindex="0"><h2>Editorial</h2><ul class="series" style="grid-auto-flow:dense"><?php $cards('editorial'); ?></ul></section>
<section class="panel" id="comercial" role="tabpanel" aria-labelledby="t-co" tabindex="0"><h2>Commercial</h2><ul class="series" style="grid-auto-flow:dense"><?php $cards('comercial'); ?></ul></section>
<?php get_footer();
