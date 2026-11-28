<?php
// Cabecera comun. En Inicio queda abierto el <header class="hero"> y parts/home.php lo cierra.
$home = lance_is_home();
$es = lance_lang() === 'es';
$cur = lance_current_slug();
$lu = lance_lang_urls();
$reserva = lance_is_reserva();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="salto" href="#main"><?php echo esc_html(lt('Skip to content', 'Saltar al contenido')); ?></a>
<?php if (!$reserva) : ?><a class="book" href="<?php echo esc_url(lance_url('reserva')); ?>"><?php echo esc_html($home && $es ? 'Reserva' : lt('Book a shoot', 'Reserva')); ?></a><?php endif; ?>
<header<?php echo $home ? ' class="hero"' : ''; ?>>
  <div class="bar">
    <?php if (!$home) : ?><a class="marca" href="<?php echo esc_url(lance_url('home')); ?>"><?php echo esc_html(lance_name()); ?></a><?php endif; ?>
    <nav class="nav" id="nav" aria-label="<?php echo esc_attr(lt('Main', 'Principal')); ?>"><ul><?php foreach (lance_menu_items() as $m) : ?><li><a href="<?php echo esc_url($m[0]); ?>"<?php echo $m[2] === $cur ? ' aria-current="page"' : ''; ?>><?php echo esc_html($m[1]); ?></a></li><?php endforeach; ?></ul></nav>
    <div class="der"><div class="lang" role="group" aria-label="<?php echo esc_attr(lt('Language', 'Idioma')); ?>"><a href="<?php echo esc_url($lu['en']); ?>" lang="en"<?php echo $es ? ' hreflang="en"' : ' aria-current="true"'; ?>>EN</a><a href="<?php echo esc_url($lu['es']); ?>" lang="es"<?php echo $es ? ' aria-current="true"' : ' hreflang="es"'; ?>>ES</a></div><button class="menu-btn" type="button" aria-expanded="false" aria-controls="nav"><i aria-hidden="true"></i><span class="mt"><?php echo esc_html(lt('Menu', 'Menú')); ?></span></button></div>
  </div>
<?php if (!$home) : ?></header>
<main id="main">
<?php endif; ?>
