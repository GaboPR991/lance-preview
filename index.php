<?php
// Plantilla de respaldo: cualquier cosa sin plantilla propia sale con el estilo del sitio.
get_header(); ?>
<div class="cab"><h1 class="pag"><?php echo is_singular() ? esc_html(get_the_title()) : esc_html(lance_name()); ?></h1></div>
<section style="padding-top:0">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article><?php if (!is_singular()) : ?><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><?php endif; ?><div style="max-width:46ch;font-weight:500"><?php is_singular() ? the_content() : the_excerpt(); ?></div></article>
<?php endwhile; endif; ?>
</section>
<?php get_footer();
