<?php
/**
 * Forma de pagamento como card selecionável.
 * Mantém input.input-radio[name=payment_method] e .payment_box, usados pelo checkout.js.
 *
 * @version 3.5.0
 */
defined('ABSPATH') || exit;

$detail = sd_gateway_detail($gateway);
?>
<li class="wc_payment_method payment_method_<?php echo esc_attr($gateway->id); ?>">
  <label for="payment_method_<?php echo esc_attr($gateway->id); ?>" class="sd-choice">
    <input id="payment_method_<?php echo esc_attr($gateway->id); ?>" type="radio" class="input-radio check rounded-full" name="payment_method" value="<?php echo esc_attr($gateway->id); ?>" <?php checked($gateway->chosen, true); ?> data-order_button_text="<?php echo esc_attr($gateway->order_button_text); ?>" />
    <span class="flex flex-1 items-center gap-2 text-body-l"><?php echo $gateway->get_title(); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo $gateway->get_icon(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
    <?php if ($detail) : ?>
      <span class="text-body-s text-text-secondary max-md:w-full max-md:pl-8 md:text-right"><?php echo esc_html($detail); ?></span>
    <?php endif; ?>
  </label>

  <?php if ($gateway->has_fields() || $gateway->get_description()) : ?>
    <div class="payment_box payment_method_<?php echo esc_attr($gateway->id); ?> sd-content mt-3 px-4 text-body-s text-text-secondary" <?php if (!$gateway->chosen) : ?>style="display:none;"<?php endif; ?>>
      <?php $gateway->payment_fields(); ?>
    </div>
  <?php endif; ?>
</li>
