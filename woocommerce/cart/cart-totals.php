<?php
/**
 * Resumo do pedido na sacola (design/05 — Carrinho.png)
 * Sobrescreve cart/cart-totals.php do WooCommerce. O cart.js substitui
 * o .cart_totals inteiro depois de cada atualização.
 *
 * @version 2.3.6
 */
defined('ABSPATH') || exit;

$cart      = WC()->cart;
$pix_price = sd_cart_pix_total();
?>
<div class="cart_totals rounded-md border border-border-default bg-surface p-6 md:p-8 <?php echo WC()->customer->has_calculated_shipping() ? 'calculated_shipping' : ''; ?>">

  <?php do_action('woocommerce_before_cart_totals'); ?>

  <h2 class="font-display text-h3 font-medium">Resumo do pedido</h2>

  <dl class="mt-6 grid gap-4 text-body-m">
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
      <?php do_action('woocommerce_cart_totals_before_shipping'); ?>
      <?php wc_cart_totals_shipping_html(); ?>
      <?php do_action('woocommerce_cart_totals_after_shipping'); ?>
    <?php endif; ?>

    <?php foreach ($cart->get_fees() as $fee) : ?>
      <div class="fee flex justify-between gap-4">
        <dt class="text-text-secondary"><?php echo esc_html($fee->name); ?></dt>
        <dd><?php wc_cart_totals_fee_html($fee); ?></dd>
      </div>
    <?php endforeach; ?>

    <?php if (wc_tax_enabled() && !$cart->display_prices_including_tax()) : ?>
      <div class="tax-total flex justify-between gap-4">
        <dt class="text-text-secondary"><?php echo esc_html(WC()->countries->tax_or_vat()); ?></dt>
        <dd><?php wc_cart_totals_taxes_total_html(); ?></dd>
      </div>
    <?php endif; ?>

    <?php do_action('woocommerce_cart_totals_before_order_total'); ?>

    <div class="order-total flex items-baseline justify-between gap-4 border-t border-border-default pt-4">
      <dt class="text-body-l">Total</dt>
      <dd class="font-display text-[28px] leading-9"><?php wc_cart_totals_order_total_html(); ?></dd>
    </div>

    <?php do_action('woocommerce_cart_totals_after_order_total'); ?>
  </dl>

  <?php if ($pix_price !== null) : ?>
    <p class="mt-3 text-body-s text-text-secondary">
      ou <?php echo wp_kses_post(wc_price($pix_price)); ?> no Pix (<?php echo esc_html(SD_PIX_DISCOUNT); ?>% off)
    </p>
  <?php endif; ?>

  <div class="wc-proceed-to-checkout mt-6">
    <?php do_action('woocommerce_proceed_to_checkout'); ?>
  </div>

  <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-ghost btn-lg mt-2 w-full">Continuar comprando</a>

  <?php if ($note = sd_payment_note()) : ?>
    <p class="mt-4 text-center text-body-s text-text-muted"><?php echo esc_html($note); ?></p>
  <?php endif; ?>

  <?php do_action('woocommerce_after_cart_totals'); ?>
</div>
