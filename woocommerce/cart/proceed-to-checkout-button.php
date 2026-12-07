<?php
/**
 * Botão "Finalizar compra" da sacola.
 *
 * @version 7.0.1
 */
defined('ABSPATH') || exit;
?>
<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="checkout-button btn btn-primary btn-lg wc-forward w-full">
  Finalizar compra
</a>
