<?php
/**
 * Opções de entrega.
 * Sobrescreve cart/cart-shipping.php do WooCommerce, usado em dois lugares:
 *  - na sacola: lista compacta de rádios dentro do resumo;
 *  - no checkout (card "2. Entrega"): cards selecionáveis.
 * Os rádios mantêm name="shipping_method[i]" e data-index, que o cart.js e o
 * checkout.js usam para recalcular os totais.
 *
 * @version 8.8.0
 */
defined('ABSPATH') || exit;

$formatted_destination = $formatted_destination ?? WC()->countries->get_formatted_address($package['destination'], ', ');
$is_checkout           = is_checkout();
$methods               = is_array($available_methods ?? null) ? $available_methods : [];
$single                = count($methods) === 1;

$radio = function (WC_Shipping_Rate $method) use ($index, $chosen_method, $single): string {
    $id = sprintf('shipping_method_%d_%s', $index, sanitize_title($method->id));
    return sprintf(
        '<input type="%1$s" name="shipping_method[%2$d]" data-index="%2$d" id="%3$s" value="%4$s" class="shipping_method %5$s" %6$s />',
        $single ? 'hidden' : 'radio',
        $index,
        esc_attr($id),
        esc_attr($method->id),
        $single ? '' : 'check rounded-full',
        $single ? '' : checked($method->id, $chosen_method, false)
    );
};
?>

<?php if ($is_checkout) : ?>

  <div class="woocommerce-shipping-totals shipping">
    <?php if ($methods) : ?>
      <ul id="shipping_method" class="woocommerce-shipping-methods grid gap-3">
        <?php foreach ($methods as $method) :
            $id = sprintf('shipping_method_%d_%s', $index, sanitize_title($method->id)); ?>
          <li>
            <label for="<?php echo esc_attr($id); ?>" class="sd-choice">
              <?php echo $radio($method); // phpcs:ignore WordPress.Security.EscapeOutput ?>
              <span class="flex-1 text-body-l"><?php echo esc_html(sd_shipping_rate_title($method)); ?></span>
              <span class="text-body-s text-text-secondary max-md:w-full max-md:pl-8 md:text-right"><?php echo wp_kses_post(sd_shipping_rate_detail($method)); ?></span>
            </label>
            <?php do_action('woocommerce_after_shipping_rate', $method, $index); ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else : ?>
      <p class="text-body-m text-text-secondary">
        <?php echo wp_kses_post(apply_filters('woocommerce_no_shipping_available_html', 'Não encontramos opções de entrega para este endereço. Confira o CEP ou fale com a gente pelo WhatsApp.')); ?>
      </p>
    <?php endif; ?>
  </div>

<?php else : ?>

  <div class="woocommerce-shipping-totals shipping">
    <dt class="text-text-secondary"><?php echo wp_kses_post($package_name); ?></dt>
    <dd class="mt-3">
      <?php if ($methods) : ?>
        <ul id="shipping_method" class="woocommerce-shipping-methods grid gap-2">
          <?php foreach ($methods as $method) :
              $id = sprintf('shipping_method_%d_%s', $index, sanitize_title($method->id)); ?>
            <li class="flex items-center gap-3">
              <?php echo $radio($method); // phpcs:ignore WordPress.Security.EscapeOutput ?>
              <label for="<?php echo esc_attr($id); ?>" class="cursor-pointer text-body-s">
                <?php echo esc_html(sd_shipping_rate_title($method)); ?> — <?php echo wp_kses_post(sd_shipping_rate_detail($method, true)); ?>
              </label>
              <?php do_action('woocommerce_after_shipping_rate', $method, $index); ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else : ?>
        <p class="text-body-s text-text-secondary">Calculado na finalização da compra.</p>
      <?php endif; ?>

      <?php if (!empty($show_package_details)) : ?>
        <p class="woocommerce-shipping-contents mt-2 text-body-s text-text-muted"><?php echo esc_html($package_details); ?></p>
      <?php endif; ?>
    </dd>
  </div>

<?php endif; ?>
