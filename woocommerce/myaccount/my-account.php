<?php
/**
 * Minha conta (design/08 — Minha conta.png)
 * Sobrescreve myaccount/my-account.php do WooCommerce.
 *
 * @version 3.5.0
 */
defined('ABSPATH') || exit;

$user = wp_get_current_user();
$name = $user->first_name ?: $user->display_name;
?>
<header class="mb-10 lg:mb-12">
  <h1 class="font-display text-h1 font-normal md:text-display-l">Minha conta</h1>
  <p class="mt-2 text-body-l text-text-secondary">
    <?php echo esc_html(sprintf('Olá, %s. Acompanhe seus pedidos e agende seus horários.', $name)); ?>
  </p>
</header>

<div class="grid items-start gap-8 lg:grid-cols-[240px_1fr] lg:gap-12">
  <?php do_action('woocommerce_account_navigation'); ?>

  <div class="woocommerce-MyAccount-content sd-form grid min-w-0 gap-6">
    <?php do_action('woocommerce_account_content'); ?>
  </div>
</div>
