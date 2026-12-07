<?php
/**
 * Finalizar compra (design/06 — Checkout.png)
 * Sobrescreve checkout/form-checkout.php do WooCommerce.
 *
 * Coluna da esquerda: 1. Seus dados · 2. Entrega · 3. Pagamento (com termos e botão)
 * Coluna da direita: resumo "Seu pedido" (#order_review)
 *
 * O pagamento sai do #order_review (inc/woocommerce.php) e é impresso na
 * coluna da esquerda; o checkout.js continua atualizando os dois pelos
 * fragmentos .woocommerce-checkout-payment e .woocommerce-checkout-review-order-table.
 *
 * @version 9.4.0
 */
defined('ABSPATH') || exit;

if (!$checkout->is_registration_enabled() && $checkout->is_registration_required() && !is_user_logged_in()) {
    echo '<p class="text-body-l">' . esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', 'Entre na sua conta para finalizar a compra.')) . '</p>';
    return;
}

$needs_shipping = WC()->cart->needs_shipping();
$is_pickup      = sd_chosen_shipping_is_pickup();
$steps          = $needs_shipping ? ['Identificação', 'Entrega', 'Pagamento'] : ['Identificação', 'Pagamento'];
$contact        = sd_contact();
?>

<header class="mb-10 lg:mb-12">
  <h1 class="font-display text-h1 font-normal md:text-display-l">Finalizar compra</h1>
  <ol class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-label-m uppercase">
    <?php foreach ($steps as $i => $step) : ?>
      <?php if ($i > 0) : ?><li aria-hidden="true" class="h-px w-6 bg-border-strong md:w-10"></li><?php endif; ?>
      <li><?php echo esc_html(($i + 1) . '. ' . $step); ?></li>
    <?php endforeach; ?>
  </ol>
</header>

<?php do_action('woocommerce_before_checkout_form', $checkout); ?>

<form name="checkout" method="post" class="checkout woocommerce-checkout grid items-start gap-6 lg:grid-cols-[1fr_400px] lg:gap-12" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data" aria-label="Finalizar compra">

  <div class="grid min-w-0 gap-6">
    <?php if ($checkout->get_checkout_fields()) : ?>
      <?php do_action('woocommerce_checkout_before_customer_details'); ?>

      <div id="customer_details" class="grid gap-6">
        <section class="sd-card">
          <h2 class="sd-card-title">1. Seus dados</h2>
          <?php do_action('woocommerce_checkout_billing'); ?>
        </section>

        <?php if ($needs_shipping) : ?>
          <section class="sd-card">
            <h2 class="sd-card-title">2. Entrega</h2>

            <div class="sd-checkout-shipping"><?php sd_checkout_shipping_html(); ?></div>

            <div class="mt-6" data-delivery-only <?php echo $is_pickup ? 'hidden' : ''; ?>>
              <div class="sd-fields">
                <?php foreach (sd_checkout_address_fields($checkout) as $key => $field) : ?>
                  <?php woocommerce_form_field($key, $field, $checkout->get_value($key)); ?>
                <?php endforeach; ?>
              </div>
            </div>

            <p class="mt-6 text-body-s text-text-secondary" data-pickup-only <?php echo $is_pickup ? '' : 'hidden'; ?>>
              Endereço de retirada: <?php echo esc_html(get_bloginfo('name')); ?>, <?php echo esc_html($contact['city']); ?>. Avisamos pelo WhatsApp quando o pedido estiver separado.
            </p>

            <?php do_action('woocommerce_checkout_shipping'); ?>
          </section>
        <?php endif; ?>
      </div>

      <?php do_action('woocommerce_checkout_after_customer_details'); ?>
    <?php endif; ?>

    <?php woocommerce_checkout_payment(); ?>
  </div>

  <aside class="lg:sticky lg:top-28">
    <div class="sd-card">
      <?php do_action('woocommerce_checkout_before_order_review_heading'); ?>
      <h2 id="order_review_heading" class="sd-card-title">Seu pedido</h2>
      <?php do_action('woocommerce_checkout_before_order_review'); ?>

      <div id="order_review" class="woocommerce-checkout-review-order">
        <?php do_action('woocommerce_checkout_order_review'); ?>
      </div>

      <?php do_action('woocommerce_checkout_after_order_review'); ?>
    </div>
  </aside>
</form>

<?php do_action('woocommerce_after_checkout_form', $checkout); ?>
