<?php
// Inicio (EN en la raiz, ES en /es/). header.php dejo abierto <header class="hero">.
$es = lance_lang() === 'es';
$hero = (int) lance_opt('hero');
$onred = [1 => (int) lance_opt('onred_1'), 2 => (int) lance_opt('onred_2'), 3 => (int) lance_opt('onred_3')];
$onred_style = [1 => '', 2 => 'object-position:40% 50%', 3 => 'object-position:55% 50%'];
$onred_dim = [1 => '(min-width:861px) 40vw, 100vw', 2 => '(min-width:861px) 30vw, 50vw', 3 => '(min-width:861px) 25vw, 50vw'];
$reel = lance_reel();
$bio = lance_opt_l('bio');
$portrait = (int) lance_opt('retrato');
?>
  <div class="txt">
    <div>
      <h1 class="x"><span>Lance</span><span>Gonzalez</span></h1>
      <p class="what"><?php echo esc_html(lt('Fashion photographer and filmmaker in Puerto Rico.', 'Fotógrafo de moda y cineasta en Puerto Rico.')); ?></p>
    </div>
    <figure class="shot"><?php echo lance_img($hero, ['eager' => true, 'sizes' => '(min-width:861px) 66vw, 100vw']); // phpcs:ignore ?></figure>
    <ul class="crafts">
      <li><a href="<?php echo esc_url(lance_url('foto')); ?>"><b><?php echo esc_html(lt('Photography', 'Fotografía')); ?></b><span><?php echo esc_html(lt('Editorial, commercial', 'Editorial, comercial')); ?></span></a></li>
      <li><a href="<?php echo esc_url(lance_url('film')); ?>"><b>Film</b><span><?php echo esc_html(lt('Fashion films, commercials', 'Fashion films, comerciales')); ?></span></a></li>
      <li><a href="<?php echo esc_url(lance_url('diseno')); ?>"><b><?php echo esc_html(lt('Design', 'Diseño')); ?></b><span><?php echo esc_html(lt('Graphic design, cover art', 'Diseño gráfico, portadas')); ?></span></a></li>
    </ul>
  </div>
</header>

<main id="main">
<section id="photography" aria-labelledby="ph">
  <div class="sh"><h2 id="ph"><?php echo esc_html(lt('Photography', 'Fotografía')); ?></h2><p><?php echo esc_html(lt('Editorial stories and commercial campaigns, in studio and on location.', 'Historias editoriales y campañas comerciales, en estudio y en locación.')); ?></p></div>
  <div class="onred">
    <?php foreach ([1 => 'a', 2 => 'b', 3 => 'c'] as $i => $cls) : ?>
      <figure class="<?php echo $cls; ?>"><?php echo $onred[$i] ? lance_img($onred[$i], ['sizes' => $onred_dim[$i], 'attr' => $onred_style[$i] ? ['style' => $onred_style[$i]] : []]) : lance_hole(lt('Photo', 'Foto')); // phpcs:ignore ?></figure>
    <?php endforeach; ?>
  </div>
  <?php foreach (['editorial' => ['Editorial', 'Editorial', 'editorial'], 'comercial' => ['Commercial', 'Comercial', 'comercial']] as $cat => $lab) :
      $list = lance_series($cat, ['home' => true, 'limit' => 4]); ?>
  <h3><?php echo esc_html(lt($lab[0], $lab[1])); ?> <a href="<?php echo esc_url(lance_url('foto') . '#' . $lab[2]); ?>"><?php echo esc_html(lt('See all', 'Ver todo')); ?></a></h3>
  <div class="row4"><?php foreach ($list as $s) : ?><figure><?php echo lance_img(get_post_thumbnail_id($s), ['sizes' => '(min-width:861px) 25vw, 50vw']); // phpcs:ignore ?></figure><?php endforeach; ?></div>
  <?php endforeach; ?>
</section>

<section id="film" class="negro" aria-labelledby="fi">
  <div class="sh"><h2 id="fi">Film</h2><p><?php echo esc_html(lt('Fashion films, runway and commercials: direction, cinematography, edit and color.', 'Fashion films, pasarela y comerciales: dirección, cinematografía, edición y color.')); ?></p></div>
  <?php if ($reel) : ?>
  <a class="pl reel" href="<?php echo esc_url(lance_url('film')); ?>" aria-label="<?php echo esc_attr(lt('Watch the demo reel, 2020 to 2025', 'Ver el demo reel, 2020 a 2025')); ?>"><?php echo lance_img(get_post_thumbnail_id($reel), ['sizes' => '100vw', 'attr' => ['alt' => '', 'style' => 'width:100%;aspect-ratio:16/9;object-fit:cover']]); // phpcs:ignore ?></a>
  <p class="reelcap"><span>Demo reel</span><span><?php echo esc_html(lt('2020 to 2025', '2020 a 2025')); ?></span></p>
  <?php endif; ?>
  <?php foreach (['fashion' => ['Fashion films', 'Fashion films', null], 'comercial' => ['Commercials', 'Comerciales', ['All films', 'Todos los films']]] as $g => $lab) : ?>
  <h3><?php echo esc_html(lt($lab[0], $lab[1])); ?><?php if ($lab[2]) : ?> <a href="<?php echo esc_url(lance_url('film')); ?>"><?php echo esc_html(lt($lab[2][0], $lab[2][1])); ?></a><?php endif; ?></h3>
  <div class="films"><?php foreach (lance_films($g, ['limit' => 4]) as $f) : ?><a href="<?php echo esc_url(get_permalink($f)); ?>"><figure><span class="pl"><?php echo lance_img(get_post_thumbnail_id($f), ['sizes' => '(min-width:861px) 25vw, 50vw']); // phpcs:ignore ?></span><figcaption><?php echo esc_html(get_the_title($f)); ?><small><?php echo esc_html(lance_film_label(get_post_meta($f->ID, 'tipo', true))); ?></small></figcaption></figure></a><?php endforeach; ?></div>
  <?php endforeach; ?>
</section>

<section id="design" class="blanco" aria-labelledby="gd">
  <div class="sh"><h2 id="gd"><?php echo esc_html(lt('Design', 'Diseño')); ?></h2><p><?php echo esc_html(lt('Branding, product art and cover art.', 'Branding, arte de producto y portadas.')); ?> <a href="<?php echo esc_url(lance_url('diseno')); ?>"><?php echo esc_html(lt('See all design', 'Ver todo el diseño')); ?></a></p></div>
  <div class="gd"><?php foreach (get_posts(['post_type' => 'pieza', 'posts_per_page' => 4, 'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'], 'no_found_rows' => true]) as $pz) : ?><a href="<?php echo esc_url(lance_url('diseno')); ?>"><figure><?php echo lance_img(get_post_thumbnail_id($pz), ['sizes' => '(min-width:861px) 25vw, 50vw']); // phpcs:ignore ?><figcaption><?php echo esc_html(get_the_title($pz)); ?></figcaption></figure></a><?php endforeach; ?></div>
</section>

<section class="blanco clientes" aria-labelledby="cl" style="padding-top:0">
  <h3 id="cl" style="margin-top:0"><?php echo esc_html(lt('Clients', 'Clientes')); ?></h3>
  <?php get_template_part('parts/clientes'); ?>
</section>

<section id="book" aria-labelledby="bk">
  <div class="hire">
    <div>
      <h2 id="bk"><?php echo esc_html(lt('Book', 'Reserva')); ?></h2>
      <div class="me">
        <?php echo lance_img($portrait, ['sizes' => '128px']); // phpcs:ignore ?>
        <div><?php echo $bio !== '' ? '<p>' . esc_html($bio) . '</p>' : lance_hole(lt("Lance's bio: 2 to 3 lines", 'Bio de Lance: 2 a 3 líneas'), true); // phpcs:ignore ?><p style="margin-top:.8rem"><a href="<?php echo esc_url(lance_url('sobre')); ?>"><?php echo esc_html(lt('More about Lance', 'Más sobre Lance')); ?></a></p></div>
      </div>
      <?php get_template_part('parts/servicios'); ?>
    </div>
    <div><?php $titulo = true; include locate_template('parts/form.php'); ?></div>
  </div>
</section>
