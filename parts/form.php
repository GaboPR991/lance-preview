<?php
// Formulario de reserva. Variables: $titulo (true = lleva el titulo "Tell Lance about the shoot"), $labelled (id del titulo de la seccion).
$es = lance_lang() === 'es';
$st = lance_form_state();
$sent = $st['r'] === 'ok';
$bad = $st['r'] === 'err' || $st['r'] === 'fail';
$errs = $st['errs'];
$v = $st['v'];
$aria = !empty($titulo) ? 'fq' : $labelled;
$here = is_singular() ? get_permalink() : home_url('/');
$reply = lance_opt_l('resp');
$err_attr = function ($n) use ($bad, $errs) { return $bad && in_array($n, $errs, true) ? ' aria-invalid="true"' : ''; };
$err_hidden = function ($n) use ($bad, $errs) { return $bad && in_array($n, $errs, true) ? '' : ' hidden'; };
?>
<form class="reserva" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" novalidate aria-labelledby="<?php echo esc_attr($aria); ?>" data-enviado="enviado"<?php echo $sent ? ' hidden' : ''; ?>>
  <input type="hidden" name="action" value="lance_reserva">
  <input type="hidden" name="lang" value="<?php echo esc_attr(lance_lang()); ?>">
  <input type="hidden" name="from" value="<?php echo esc_url($here); ?>">
  <?php wp_nonce_field('lance_reserva', 'n', false); ?>
  <div class="trampa" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <?php if (!empty($titulo)) : ?><p class="tit cartel" id="fq"><?php echo esc_html(lt('Tell Lance about the shoot', 'Cuéntale a Lance del proyecto')); ?></p><?php endif; ?>
  <p class="resumen" id="error" tabindex="-1" role="alert"<?php echo $bad ? '' : ' hidden'; ?>><?php
    if ($st['r'] === 'fail') echo esc_html(lt('The message could not be sent. Please write to Lance on WhatsApp or email.', 'No se pudo enviar el mensaje. Escríbele a Lance por WhatsApp o email.'));
    else echo esc_html(lt('Fields to fix before sending:', 'Campos por corregir antes de enviar:')) . ' <b>' . (int) count($errs) . '</b>';
  ?></p>
  <div class="campo full"><label for="f-type"><?php echo esc_html(lt('Project type', 'Tipo de proyecto')); ?></label>
    <select id="f-type" name="type" required aria-describedby="f-type-err"<?php echo $err_attr('type'); ?>><option value=""><?php echo esc_html(lt('Choose one', 'Escoge uno')); ?></option><?php foreach (lance_tipos(lance_lang()) as $o) : ?><option<?php selected($v['type'], $o); ?>><?php echo esc_html($o); ?></option><?php endforeach; ?></select>
    <p class="err" id="f-type-err"<?php echo $err_hidden('type'); ?>><?php echo esc_html(lt('Choose the type of project.', 'Escoge el tipo de proyecto.')); ?></p></div>
  <div class="campo"><label for="f-date"><?php echo esc_html(lt('Date', 'Fecha')); ?> <span class="opc"><?php echo esc_html(lt('(optional)', '(opcional)')); ?></span></label><input type="date" id="f-date" name="date" value="<?php echo esc_attr($v['date']); ?>" aria-describedby="f-date-h"><p class="ayuda" id="f-date-h"><?php echo esc_html(lt('An approximate date works.', 'Una fecha aproximada sirve.')); ?></p></div>
  <div class="campo"><label for="f-budget"><?php echo esc_html(lt('Budget', 'Presupuesto')); ?> <span class="opc"><?php echo esc_html(lt('(optional)', '(opcional)')); ?></span></label><input type="text" id="f-budget" name="budget" value="<?php echo esc_attr($v['budget']); ?>" maxlength="200" aria-describedby="f-budget-h"><p class="ayuda" id="f-budget-h"><?php echo esc_html(lt('Free text: a number, a range or not sure yet.', 'Texto libre: una cifra, un rango o todavía no sé.')); ?></p></div>
  <div class="campo"><label for="f-name"><?php echo esc_html(lt('Name', 'Nombre')); ?></label><input type="text" id="f-name" name="name" value="<?php echo esc_attr($v['name']); ?>" maxlength="120" autocomplete="name" required aria-describedby="f-name-err"<?php echo $err_attr('name'); ?>><p class="err" id="f-name-err"<?php echo $err_hidden('name'); ?>><?php echo esc_html(lt('Write your name.', 'Escribe tu nombre.')); ?></p></div>
  <div class="campo"><label for="f-contact"><?php echo esc_html(lt('Email or WhatsApp', 'Email o WhatsApp')); ?></label><input type="text" id="f-contact" name="contact" value="<?php echo esc_attr($v['contact']); ?>" maxlength="120" required aria-describedby="f-contact-h f-contact-err"<?php echo $err_attr('contact'); ?>><p class="ayuda" id="f-contact-h"><?php echo esc_html(lt('Lance replies wherever you prefer.', 'Lance te contesta por donde prefieras.')); ?></p><p class="err" id="f-contact-err"<?php echo $err_hidden('contact'); ?>><?php echo esc_html(lt('Write an email (name@site.com) or a WhatsApp number with area code.', 'Escribe un email (nombre@sitio.com) o un número de WhatsApp con código de área.')); ?></p></div>
  <div class="actions"><button type="submit"><?php echo esc_html(lt('Send inquiry', 'Enviar')); ?></button><?php $wa = lance_wa_url(); ?><a class="wa" href="<?php echo $wa ? esc_url($wa) : '#whatsapp'; ?>"><?php echo esc_html(lt('Or write on WhatsApp', 'O escríbele por WhatsApp')); ?> <?php echo lance_wa_label(); // phpcs:ignore ?></a></div>
</form>
<div class="enviado" id="enviado" tabindex="-1" role="status"<?php echo $sent ? '' : ' hidden'; ?>>
  <p class="tit cartel"><?php echo esc_html(lt('Inquiry sent', 'Mensaje enviado')); ?></p>
  <p><?php echo esc_html(lt('Thanks. Lance has your details and will reply by email or WhatsApp.', 'Gracias. Lance recibió tus datos y te contesta por email o WhatsApp.')); ?></p>
  <?php echo $reply !== '' ? '<p>' . esc_html($reply) . '</p>' : lance_hole(lt('How soon Lance replies', 'Cuánto tarda Lance en contestar'), true); // phpcs:ignore ?>
  <p><a href="<?php echo esc_url(lance_url('foto')); ?>"><?php echo esc_html(lt('Meanwhile, see the photography', 'Mientras, mira la fotografía')); ?></a></p>
</div>
