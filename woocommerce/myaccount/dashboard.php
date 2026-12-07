<?php
/**
 * Painel de Minha conta: agendamento + últimos pedidos.
 *
 * @version 4.4.0
 */
defined('ABSPATH') || exit;

$orders = wc_get_orders([
    'customer' => get_current_user_id(),
    'limit'    => 5,
    'orderby'  => 'date',
    'order'    => 'DESC',
    'type'     => 'shop_order',
]);
?>

<?php get_template_part('template-parts/account-appointment'); ?>

<section class="sd-card">
  <div class="mb-2 flex items-baseline justify-between gap-4">
    <h2 class="sd-card-title mb-0">Pedidos</h2>
    <?php if ($orders) : ?>
      <a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>" class="text-label-s uppercase underline-offset-4 hover:underline">Ver todos</a>
    <?php endif; ?>
  </div>
  <?php get_template_part('template-parts/account-orders-table', null, ['orders' => $orders]); ?>
</section>

<?php
// Gancho padrão do painel (plugins)
do_action('woocommerce_account_dashboard');
