<?php
/**
 * Tabela de pedidos (Painel e Pedidos de Minha conta).
 *
 * Args: orders (WC_Order[])
 */
$orders = array_filter($args['orders'] ?? [], fn($o) => $o instanceof WC_Order);

if (!$orders) : ?>
  <div class="py-6">
    <p class="text-body-m text-text-secondary">Você ainda não fez nenhum pedido.</p>
    <a href="<?php echo esc_url(apply_filters('woocommerce_return_to_shop_redirect', wc_get_page_permalink('shop'))); ?>" class="btn btn-outline mt-4">Ver produtos</a>
  </div>
  <?php return;
endif;
?>
<table class="woocommerce-orders-table sd-orders-table w-full text-left">
  <thead class="max-md:sr-only">
    <tr class="border-b border-border-default text-label-s uppercase text-text-secondary">
      <th scope="col" class="py-4 pr-4 font-medium">Pedido</th>
      <th scope="col" class="py-4 pr-4 font-medium">Data</th>
      <th scope="col" class="py-4 pr-4 font-medium">Status</th>
      <th scope="col" class="py-4 pr-4 font-medium">Total</th>
      <th scope="col" class="py-4"><span class="sr-only">Ações</span></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($orders as $order) :
        [$status, $badge] = sd_order_status_badge($order);
        $actions          = wc_get_account_orders_actions($order); ?>
      <tr class="woocommerce-orders-table__row woocommerce-orders-table__row--status-<?php echo esc_attr($order->get_status()); ?> order border-b border-border-default text-body-m">
        <th scope="row" class="py-6 pr-4 font-normal max-md:pb-1">
          <a href="<?php echo esc_url($order->get_view_order_url()); ?>" class="hover:text-text-accent">nº <?php echo esc_html($order->get_order_number()); ?></a>
        </th>
        <td class="py-6 pr-4 max-md:py-1 max-md:text-body-s max-md:text-text-secondary">
          <time datetime="<?php echo esc_attr($order->get_date_created()->date('c')); ?>"><?php echo esc_html(wc_format_datetime($order->get_date_created(), 'd/m/Y')); ?></time>
        </td>
        <td class="py-6 pr-4 max-md:py-1">
          <span class="badge <?php echo esc_attr($badge); ?> whitespace-nowrap"><?php echo esc_html($status); ?></span>
        </td>
        <td class="py-6 pr-4 whitespace-nowrap max-md:py-1"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></td>
        <td class="py-6 text-right max-md:pt-2 max-md:text-left">
          <div class="flex flex-wrap gap-x-4 gap-y-2 md:justify-end">
            <?php foreach ($actions as $key => $action) : ?>
              <a href="<?php echo esc_url($action['url']); ?>" class="<?php echo esc_attr(sanitize_html_class($key)); ?> text-label-m uppercase underline-offset-4 hover:underline <?php echo $key === 'cancel' ? 'text-text-muted' : ''; ?>">
                <?php echo esc_html(['view' => 'Ver', 'pay' => 'Pagar', 'cancel' => 'Cancelar'][$key] ?? $action['name']); ?>
              </a>
            <?php endforeach; ?>
          </div>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
