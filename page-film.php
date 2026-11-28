<?php
get_header();
$reel = lance_reel();
$card = function ($f) {
    $y = trim((string) get_post_meta($f->ID, 'anio', true));
    return '<a href="' . esc_url(get_permalink($f)) . '"><figure><span class="pl">' . lance_img(get_post_thumbnail_id($f), ['sizes' => '(min-width:861px) 25vw, 50vw'])
        . '</span><figcaption>' . esc_html(get_the_title($f)) . '<small>' . esc_html(lance_film_label(get_post_meta($f->ID, 'tipo', true))) . ', ' . ($y !== '' ? esc_html($y) : '[year]') . '</small></figcaption></figure></a>';
};
?>
<div class="cab"><h1 class="pag"><?php the_title(); ?></h1><p><?php echo esc_html(lance_intro('Fashion films, runway and commercials: direction, cinematography, edit and color.', '')); ?></p></div>
<section aria-labelledby="dr" style="padding-top:0">
  <h2 id="dr" style="position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)">Demo reel</h2>
  <?php if ($reel) : ?>
  <div class="video" data-video="<?php echo esc_url(lance_video_url(get_post_meta($reel->ID, 'video', true))); ?>" data-pendiente="[Vimeo/YouTube: demo reel link from Lance]">
    <?php echo lance_img(get_post_thumbnail_id($reel), ['sizes' => '100vw']); // phpcs:ignore ?>
    <button class="play" type="button" aria-label="Play the demo reel, 2020 to 2025"></button>
  </div>
  <p class="reelcap"><span>Demo reel</span><span>2020 to 2025</span></p>
  <?php endif; ?>
  <h3>Fashion films</h3>
  <div class="films"><?php foreach (lance_films('fashion') as $f) echo $card($f); // phpcs:ignore ?></div>
  <h3>Commercials</h3>
  <div class="films"><?php foreach (lance_films('comercial') as $f) echo $card($f); // phpcs:ignore ?></div>
</section>
<?php get_footer();
