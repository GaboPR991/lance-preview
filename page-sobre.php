<?php
get_header();
$bio = lance_opt_l('bio');
$res = lance_resume_url();
?>
<section style="padding-top:clamp(2rem,5vw,4rem)" aria-labelledby="ab">
  <div class="sobre">
    <figure class="retrato"><?php echo lance_img((int) lance_opt('retrato'), ['eager' => true, 'sizes' => '(min-width:861px) 40vw, 100vw']); // phpcs:ignore ?></figure>
    <div>
      <h1 id="ab" class="pag"><?php echo esc_html(lance_name()); ?></h1>
      <p style="margin-top:1rem;font-size:1.25rem;font-weight:500">Fashion photographer and filmmaker in Puerto Rico.</p>
      <?php echo $bio !== '' ? '<p style="margin-top:1.5rem">' . esc_html($bio) . '</p>' : '<p class="hole" style="margin-top:1.5rem">[' . esc_html("Lance's bio: 2 to 3 lines") . ']</p>'; // phpcs:ignore ?>
      <h2 style="font-size:1.5rem;margin:2.5rem 0 1rem;font-variation-settings:'wdth' 112">Services</h2>
      <?php get_template_part('parts/servicios'); ?>
      <p style="margin-top:2rem;display:flex;gap:1rem;flex-wrap:wrap"><?php echo $res ? '<a href="' . esc_url($res) . '">Resume (PDF)</a>' : lance_hole('Resume (PDF)'); // phpcs:ignore ?><a class="boton" href="<?php echo esc_url(lance_url('reserva')); ?>" style="background:var(--rojo);border-color:var(--rojo)">Book a shoot</a></p>
    </div>
  </div>
</section>
<section class="clientes" style="padding-top:0" aria-labelledby="cl">
  <h2 id="cl" style="margin-top:0">Clients</h2>
  <?php get_template_part('parts/clientes'); ?>
</section>
<?php get_footer();
