<?php
/**
 * Card "3. Pagamento" + aceite dos termos + botão de pagar.
 * Sobrescreve checkout/payment.php do WooCommerce. O #payment inteiro é
 * substituído pelo checkout.js a cada atualização (fragmento .woocommerce-checkout-payment).
 *
 * O aceite usa id/name "terms" + "terms-field": o WooCommerce valida e o
 * checkout.js mantém marcado depois das atualizações.
 *
 * @version 9.8.0
 */
defined('ABSPATH') || exit;

$step = WC()->cart && WC()->cart->needs_shipping() ? 3 : 2;

if (!wp_doing_ajax()) {
    do_action('woocommerce_review_order_before_payment');
}
?>
<div id="payment" class="woocommerce-checkout-payment">
  <?php if (WC()->cart && WC()->cart->needs_payment()) : ?>
    <section class="sd-card">
      <h2 class="sd-card-title"><?php echo esc_html($step); ?>. Pagamento</h2>
      <ul class="wc_payment_methods payment_methods methods grid gap-3">
        <?php
        if (!empty($available_gateways)) {
            foreach ($available_gateways as $gateway) {
                wc_get_template('checkout/payment-method.php', ['gateway' => $gateway]);
            }
        } else {
            echo '<li>';
            wc_print_notice(apply_filters('woocommerce_no_available_payment_methods_message', 'Nenhuma forma de pagamento disponível no momento. Fale com a gente pelo WhatsApp para finalizar o pedido.'), 'notice'); // phpcs:ignore WooCommerce.Commenting.CommentHooks.MissingHookComment
            echo '</li>';
        }
        ?>
      </ul>
    </section>
  <?php endif; ?>

  <div class="form-row place-order mt-6">
    <noscript>
      <p class="text-body-s">Seu navegador está com o JavaScript desligado. Clique em <em>Atualizar totais</em> antes de finalizar, para conferir o valor.</p>
      <button type="submit" class="btn btn-outline mt-2" name="woocommerce_checkout_update_totals" value="Atualizar totais">Atualizar totais</button>
    </noscript>

    <div class="woocommerce-terms-and-conditions-wrapper">
      <p class="form-row validate-required">
        <label class="flex cursor-pointer items-start gap-3 text-body-s text-text-secondary">
          <input type="checkbox" class="check input-checkbox mt-0.5" name="terms" id="terms" <?php checked(apply_filters('woocommerce_terms_is_checked_default', isset($_POST['terms'])), true); // phpcs:ignore WordPress.Security.NonceVerification ?> />
          <span><?php echo wp_kses_post(sd_terms_label()); ?></span>
        </label>
        <input type="hidden" name="terms-field" value="1" />
      </p>
    </div>

    <?php do_action('woocommerce_review_order_before_submit'); ?>

    <?php
    $order_button_text = sd_order_button_text($order_button_text ?? '');
    echo apply_filters('woocommerce_order_button_html', '<button type="submit" class="btn btn-primary btn-lg mt-6 w-full" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr($order_button_text) . '" data-value="' . esc_attr($order_button_text) . '">' . esc_html($order_button_text) . '</button>'); // phpcs:ignore WordPress.Security.EscapeOutput
    ?>

    <?php do_action('woocommerce_review_order_after_submit'); ?>

    <?php wp_nonce_field('woocommerce-process_checkout', 'woocommerce-process-checkout-nonce'); ?>
  </div>
</div>
<?php
if (!wp_doing_ajax()) {
    do_action('woocommerce_review_order_after_payment');
}
