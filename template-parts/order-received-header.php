<?php
/**
 * Cabeçalho centralizado de "Pedido recebido": selo + título + texto.
 *
 * Args: title, lead, icon (padrão ✓)
 */
$args = wp_parse_args($args ?? [], ['title' => '', 'lead' => '', 'icon' => '✓']);
?>
<header class="text-center">
  <span class="mx-auto flex size-18 items-center justify-center rounded-full bg-brand-accent-soft font-display text-[40px] leading-none" aria-hidden="true"><?php echo esc_html($args['icon']); ?></span>
  <h1 class="mt-8 font-display text-h1 font-normal md:text-display-l"><?php echo esc_html($args['title']); ?></h1>
  <?php if ($args['lead']) : ?>
    <p class="mt-3 text-body-l text-text-secondary"><?php echo esc_html($args['lead']); ?></p>
  <?php endif; ?>
</header>
