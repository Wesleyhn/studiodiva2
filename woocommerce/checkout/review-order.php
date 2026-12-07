<?php
/**
 * Resumo "Seu pedido" do checkout.
 * Sobrescreve checkout/review-order.php do WooCommerce. A raiz mantém a classe
 * .woocommerce-checkout-review-order-table, que o checkout.js substitui a cada atualização.
 * As opções de entrega ficam no card "2. Entrega"; aqui aparece só o valor escolhido.
 *
 * @version 5.2.0
 */
defined('ABSPATH') || exit;

$cart = WC()->cart;
?>
<div class="woocommerce-checkout-review-order-table">
  <ul class="grid gap-4">
    <?php
    do_action('woocommerce_review_order_before_cart_contents');

    foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
        $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);

        if (!$_product || !$_product->exists() || $cart_item['quantity'] <= 0 || !apply_filters('woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key)) {
            continue;
        }
        ?>
        <li class="<?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?> flex items-center gap-4">
          <div class="size-14 shrink-0 overflow-hidden rounded-sm bg-subtle">
            <?php echo $_product->get_image('woocommerce_gallery_thumbnail', ['class' => 'size-full object-cover']); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          </div>
          <div class="product-name min-w-0 flex-1 text-body-s">
            <?php echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key)); ?>
            <?php echo apply_filters('woocommerce_checkout_cart_item_quantity', '<span class="product-quantity block">' . sprintf('%s un.', $cart_item['quantity']) . '</span>', $cart_item, $cart_item_key); // phpcs:ignore WordPress.Security.EscapeOutput ?>
            <?php echo wc_get_formatted_cart_item_data($cart_item); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          </div>
          <div class="product-total text-body-s">
            <?php echo apply_filters('woocommerce_cart_item_subtotal', $cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          </div>
        </li>
        <?php
    }

    do_action('woocommerce_review_order_after_cart_contents');
    ?>
  </ul>

  <dl class="mt-6 grid gap-4 border-t border-border-default pt-6 text-body-m">
    <div class="cart-subtotal flex justify-between gap-4">
      <dt class="text-text-secondary">Subtotal</dt>
      <dd><?php wc_cart_totals_subtotal_html(); ?></dd>
    </div>

    <?php foreach ($cart->get_coupons() as $code => $coupon) : ?>
      <div class="cart-discount coupon-<?php echo esc_attr(sanitize_title($code)); ?> flex justify-between gap-4">
        <dt class="text-text-secondary"><?php wc_cart_totals_coupon_label($coupon); ?></dt>
        <dd class="text-right"><?php wc_cart_totals_coupon_html($coupon); ?></dd>
      </div>
    <?php endforeach; ?>

    <?php if ($cart->needs_shipping() && $cart->show_shipping()) : ?>
      <?php do_action('woocommerce_review_order_before_shipping'); ?>
      <div class="shipping flex justify-between gap-4">
        <dt class="text-text-secondary">Entrega</dt>
        <dd><?php echo wp_kses_post(sd_cart_shipping_total_html()); ?></dd>
      </div>
      <?php do_action('woocommerce_review_order_after_shipping'); ?>
    <?php endif; ?>

    <?php foreach ($cart->get_fees() as $fee) : ?>
      <div class="fee flex justify-between gap-4">
        <dt class="text-text-secondary"><?php echo esc_html($fee->name); ?></dt>
        <dd><?php echo wp_kses_post(sd_fee_html($fee)); ?></dd>
      </div>
    <?php endforeach; ?>

    <?php if (wc_tax_enabled() && !$cart->display_prices_including_tax()) : ?>
      <div class="tax-total flex justify-between gap-4">
        <dt class="text-text-secondary"><?php echo esc_html(WC()->countries->tax_or_vat()); ?></dt>
        <dd><?php wc_cart_totals_taxes_total_html(); ?></dd>
      </div>
    <?php endif; ?>

    <?php do_action('woocommerce_review_order_before_order_total'); ?>

    <div class="order-total flex items-baseline justify-between gap-4 border-t border-border-default pt-4">
      <dt class="text-body-l">Total</dt>
      <dd class="font-display text-[28px] leading-9"><?php wc_cart_totals_order_total_html(); ?></dd>
    </div>

    <?php do_action('woocommerce_review_order_after_order_total'); ?>
  </dl>
</div>
