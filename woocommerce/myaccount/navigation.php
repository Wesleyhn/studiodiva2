<?php
/**
 * Menu lateral de Minha conta (no celular vira uma faixa com rolagem horizontal).
 *
 * @version 9.3.0
 */
defined('ABSPATH') || exit;

do_action('woocommerce_before_account_navigation');
?>
<nav class="woocommerce-MyAccount-navigation -mx-6 overflow-x-auto px-6 md:mx-0 md:px-0" aria-label="Páginas da conta">
  <ul class="flex gap-1 lg:flex-col">
    <?php foreach (wc_get_account_menu_items() as $endpoint => $label) :
        $current = wc_is_current_account_menu_item($endpoint); ?>
      <li class="<?php echo esc_attr(wc_get_account_menu_item_classes($endpoint)); ?> shrink-0">
        <a
          href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>"
          class="block whitespace-nowrap rounded-sm px-4 py-3 text-body-m transition-colors <?php echo $current ? 'bg-subtle text-text-primary' : 'text-text-secondary hover:bg-subtle/60 hover:text-text-primary'; ?>"
          <?php echo $current ? 'aria-current="page"' : ''; ?>
        ><?php echo esc_html($label); ?></a>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>
<?php do_action('woocommerce_after_account_navigation'); ?>
