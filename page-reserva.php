<?php
get_header();
$bio = lance_opt_l('bio');
$wa = lance_wa_url();
$em = lance_email_opt();
$ig = lance_opt('instagram');
?>
<section aria-labelledby="bk" style="padding-top:clamp(2rem,5vw,4rem)">
  <div class="hire r">
    <div class="intro">
      <h1 id="bk" class="pag"><?php the_title(); ?></h1>
      <p style="margin-top:1rem;max-width:34ch;font-weight:500;font-size:1.25rem"><?php echo esc_html(lance_intro('Photography, film or design. Five fields and Lance gets back to you.', 'Fotografía, film o diseño. Cinco campos y Lance te contesta.')); ?></p>
      <p style="margin-top:1rem"><a class="wa" href="<?php echo $wa ? esc_url($wa) : '#whatsapp'; ?>"><?php echo esc_html(lt('In a hurry? WhatsApp', '¿Tienes prisa? WhatsApp')); ?> <?php echo lance_wa_label(); // phpcs:ignore ?></a></p>
    </div>
    <div class="otros">
      <h2 style="font-size:1.25rem;margin-top:2.5rem;font-variation-settings:'wdth' 112"><?php echo esc_html(lt('Or reach Lance directly', 'O escríbele directo')); ?></h2>
      <ul class="canales">
        <li><a href="<?php echo $wa ? esc_url($wa) : '#whatsapp'; ?>" id="whatsapp"><span><b>WhatsApp</b></span><span><?php echo lance_wa_label(); // phpcs:ignore ?></span></a></li>
        <li><a href="<?php echo $em ? esc_url('mailto:' . $em) : '#email'; ?>" id="email"><span><b>Email</b></span><span><?php echo lance_email_label(); // phpcs:ignore ?></span></a></li>
        <?php if ($ig) : ?><li><a href="<?php echo esc_url($ig); ?>" id="instagram"><span><b>Instagram</b></span><span>@<?php echo esc_html(trim((string) wp_parse_url($ig, PHP_URL_PATH), '/')); ?></span></a></li><?php endif; ?>
      </ul>
      <div class="me">
        <?php echo lance_img((int) lance_opt('retrato'), ['sizes' => '128px']); // phpcs:ignore ?>
        <div><?php echo $bio !== '' ? '<p>' . esc_html($bio) . '</p>' : lance_hole(lt("Lance's bio: 2 to 3 lines", 'Bio de Lance: 2 a 3 líneas'), true); // phpcs:ignore ?><p style="margin-top:.8rem"><a href="<?php echo esc_url(lance_url('sobre')); ?>"><?php echo esc_html(lt('More about Lance', 'Más sobre Lance')); ?></a></p></div>
      </div>
    </div>
    <div class="forma"><?php $titulo = false; $labelled = 'bk'; include locate_template('parts/form.php'); ?></div>
  </div>
</section>
<?php get_footer();
