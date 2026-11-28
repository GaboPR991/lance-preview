<?php get_header(); ?>
<div class="cab"><h1 class="pag"><?php the_title(); ?></h1><p><?php echo esc_html(lance_intro('Branding, product art and cover art.', '')); ?></p></div>
<section style="padding-top:0" aria-label="Design pieces">
  <div class="gd grande"><?php foreach (get_posts(['post_type' => 'pieza', 'posts_per_page' => -1, 'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'], 'no_found_rows' => true]) as $pz) :
      $t = trim((string) get_post_meta($pz->ID, 'tipo', true)); $c = trim((string) get_post_meta($pz->ID, 'cliente', true)); ?><figure><?php echo lance_img(get_post_thumbnail_id($pz), ['sizes' => '(min-width:861px) 50vw, 100vw']); // phpcs:ignore ?><figcaption><b><?php echo esc_html(get_the_title($pz)); ?></b><small><?php echo $t !== '' ? esc_html($t) : lance_hole('type'); ?>. Client: <?php echo $c !== '' ? esc_html($c) : lance_hole('client'); // phpcs:ignore ?></small></figcaption></figure><?php endforeach; ?></div>
  <p class="hole" style="margin-top:2.5rem;max-width:40ch">[More pieces from Lance, each with client and type of work]</p>
</section>
<?php get_footer();
