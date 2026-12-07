<?php
/**
 * Card "1. Seus dados": nome, e-mail, WhatsApp e CPF.
 * Os campos de endereço são impressos no card "2. Entrega" (form-checkout.php).
 *
 * @version 3.6.0
 */
defined('ABSPATH') || exit;
?>
<div class="woocommerce-billing-fields">
  <?php do_action('woocommerce_before_checkout_billing_form', $checkout); ?>

  <div class="sd-fields">
    <?php
    $address = array_keys(sd_checkout_address_fields($checkout));
    foreach ($checkout->get_checkout_fields('billing') as $key => $field) {
        if (!in_array($key, $address, true)) {
            woocommerce_form_field($key, $field, $checkout->get_value($key));
        }
    }
    ?>
  </div>

  <?php do_action('woocommerce_after_checkout_billing_form', $checkout); ?>
</div>

<?php if (!is_user_logged_in() && $checkout->is_registration_enabled()) : ?>
  <div class="woocommerce-account-fields mt-6">
    <?php if (!$checkout->is_registration_required()) : ?>
      <p class="form-row form-row-wide create-account">
        <label class="flex cursor-pointer items-center gap-3 text-body-s">
          <input class="check input-checkbox" id="createaccount" <?php checked((true === $checkout->get_value('createaccount') || (true === apply_filters('woocommerce_create_account_default_checked', false))), true); ?> type="checkbox" name="createaccount" value="1" />
          <span>Criar uma conta para acompanhar meus pedidos</span>
        </label>
      </p>
    <?php endif; ?>

    <?php do_action('woocommerce_before_checkout_registration_form', $checkout); ?>

    <?php if ($checkout->get_checkout_fields('account')) : ?>
      <div class="create-account sd-fields mt-4">
        <?php foreach ($checkout->get_checkout_fields('account') as $key => $field) : ?>
          <?php woocommerce_form_field($key, $field, $checkout->get_value($key)); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php do_action('woocommerce_after_checkout_registration_form', $checkout); ?>
  </div>
<?php endif; ?>
