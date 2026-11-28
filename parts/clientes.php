<?php $c = lance_lines(lance_opt('clientes')); ?>
<?php if ($c) : ?><ul><?php foreach ($c as $n) : ?><li><?php echo esc_html($n); ?></li><?php endforeach; ?></ul><?php else : echo lance_hole(lt('Clients', 'Clientes'), true); // phpcs:ignore ?><?php endif; ?>
