</main>
<footer>
  <img loading="lazy" src="<?php echo esc_url(get_theme_file_uri('assets/img/logo-firma.png')); ?>" width="2430" height="853" alt="<?php echo esc_attr(lt('Lance Gonzalez signature logo', 'Logo de firma de Lance Gonzalez')); ?>">
  <ul><?php echo lance_social_links(); // phpcs:ignore -- escapado adentro ?></ul>
  <small>Puerto Rico. <?php echo lance_email_label(); // phpcs:ignore ?>. © <span id="y"><?php echo esc_html(wp_date('Y')); ?></span> <?php echo esc_html(lance_name()); ?></small>
</footer>
<?php wp_footer(); ?>
</body>
</html>
