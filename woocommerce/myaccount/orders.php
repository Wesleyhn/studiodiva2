<?php
/**
 * Lista de pedidos de Minha conta.
 *
 * @version 9.5.0
 *
 * @var bool   $has_orders
 * @var object $customer_orders
 * @var int    $current_page
 */
defined('ABSPATH') || exit;

do_action('woocommerce_before_account_orders', $has_orders);
?>
<section class="sd-card">
  <h2 class="sd-card-title mb-2">Pedidos</h2>

  <?php get_template_part('template-parts/account-orders-table', null, [
      'orders' => $has_orders ? array_filter(array_map('wc_get_order', $customer_orders->orders)) : [],
  ]); ?>

  <?php do_action('woocommerce_before_account_orders_pagination'); ?>

  <?php if ($has_orders && 1 < $customer_orders->max_num_pages) : ?>
    <div class="woocommerce-pagination mt-6 flex justify-between gap-3">
      <?php if (1 !== $current_page) : ?>
        <a class="woocommerce-button--previous btn btn-outline" href="<?php echo esc_url(wc_get_endpoint_url('orders', $current_page - 1)); ?>">Anteriores</a>
      <?php endif; ?>
      <?php if ((int) $customer_orders->max_num_pages !== $current_page) : ?>
        <a class="woocommerce-button--next btn btn-outline ml-auto" href="<?php echo esc_url(wc_get_endpoint_url('orders', $current_page + 1)); ?>">Mais antigos</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</section>
<?php do_action('woocommerce_after_account_orders', $has_orders); ?>
