<?php
/**
 * Sacola (design/05 — Carrinho.png)
 * Sobrescreve cart/cart.php do WooCommerce (versão 10.8.0).
 *
 * Mantém as classes e nomes de campo que o cart.js do WooCommerce usa
 * (.woocommerce-cart-form, .product-remove > a, cart[key][qty], update_cart),
 * então remover, cupom e atualizar quantidade funcionam via AJAX.
 *
 * @version 10.8.0
 */
defined('ABSPATH') || exit;

$count = WC()->cart->get_cart_contents_count();

do_action('woocommerce_before_cart'); ?>

<header class="mb-10 lg:mb-12">
  <h1 class="font-display text-h1 font-normal md:text-display-l">Sacola</h1>
  <p class="mt-2 text-body-m text-text-secondary" data-cart-count-label>
    <?php echo esc_html(sprintf(_n('%d item', '%d itens', $count), $count)); ?>
  </p>
</header>

<div class="grid items-start gap-10 lg:grid-cols-[1fr_400px] lg:gap-12">
  <form class="woocommerce-cart-form min-w-0" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post" data-cart-count="<?php echo esc_attr($count); ?>">
    <?php do_action('woocommerce_before_cart_table'); ?>

    <table class="shop_table cart woocommerce-cart-form__contents sd-cart-table w-full">
      <thead class="max-md:sr-only">
        <tr class="border-b border-border-default text-left text-label-s uppercase text-text-secondary">
          <th scope="col" class="product-name pb-4 font-medium">Produto</th>
          <th scope="col" class="product-quantity w-[156px] pb-4 font-medium">Quantidade</th>
          <th scope="col" class="product-subtotal w-[120px] pb-4 font-medium">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php do_action('woocommerce_before_cart_contents'); ?>

        <?php
        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
            $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
            $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
            $visible    = apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key);

            if (!($_product instanceof WC_Product) || !$_product->exists() || $cart_item['quantity'] <= 0 || !$visible) {
                continue;
            }

            $product_name      = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);
            $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
            $thumbnail         = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image('woocommerce_thumbnail', ['class' => 'size-full object-cover']), $cart_item, $cart_item_key);
            $meta_line         = sd_product_meta_line(wc_get_product($product_id) ?: $_product);
            ?>
            <tr class="woocommerce-cart-form__cart-item border-b border-border-default <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">
              <td class="product-name align-middle md:py-6 md:pr-4" scope="row" role="rowheader">
                <div class="flex gap-4">
                  <div class="product-thumbnail size-20 shrink-0 overflow-hidden rounded-sm bg-subtle md:size-24">
                    <?php
                    if ($product_permalink) {
                        printf('<a href="%s" tabindex="-1" aria-hidden="true">%s</a>', esc_url($product_permalink), $thumbnail); // phpcs:ignore WordPress.Security.EscapeOutput
                    } else {
                        echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput
                    }
                    ?>
                  </div>

                  <div class="min-w-0">
                    <?php if ($meta_line) : ?>
                      <p class="text-label-s uppercase text-text-muted"><?php echo esc_html($meta_line); ?></p>
                    <?php endif; ?>

                    <p class="mt-1 text-body-l">
                      <?php
                      if ($product_permalink) {
                          echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s" class="hover:text-text-accent">%s</a>', esc_url($product_permalink), $_product->get_name()), $cart_item, $cart_item_key));
                      } else {
                          echo wp_kses_post($product_name);
                      }
                      ?>
                    </p>

                    <?php
                    do_action('woocommerce_after_cart_item_name', $cart_item, $cart_item_key);
                    echo wc_get_formatted_cart_item_data($cart_item); // phpcs:ignore WordPress.Security.EscapeOutput

                    if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) {
                        echo wp_kses_post(apply_filters('woocommerce_cart_item_backorder_notification', '<p class="backorder_notification text-body-s text-text-secondary">Disponível por encomenda</p>', $product_id));
                    }
                    ?>

                    <p class="product-price mt-1 text-body-s text-text-secondary">
                      <?php echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); // phpcs:ignore WordPress.Security.EscapeOutput ?> cada
                    </p>

                    <div class="product-remove mt-1">
                      <?php
                      echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput
                          'woocommerce_cart_item_remove_link',
                          sprintf(
                              '<a role="button" href="%s" class="remove text-body-s text-text-muted underline-offset-4 hover:text-text-primary hover:underline" aria-label="%s" data-product_id="%s" data-product_sku="%s">Remover</a>',
                              esc_url(wc_get_cart_remove_url($cart_item_key)),
                              esc_attr(sprintf('Remover %s da sacola', wp_strip_all_tags($product_name))),
                              esc_attr($product_id),
                              esc_attr($_product->get_sku())
                          ),
                          $cart_item_key
                      );
                      ?>
                    </div>

                  </div>
                </div>
              </td>

              <td class="product-quantity align-middle max-md:pl-24 md:py-6" data-title="Quantidade">
                <?php
                if ($_product->is_sold_individually()) {
                    $min_quantity = 1;
                    $max_quantity = 1;
                } else {
                    $min_quantity = 0;
                    $max_quantity = $_product->get_max_purchase_quantity();
                }

                $product_quantity = woocommerce_quantity_input([
                    'input_name'   => "cart[{$cart_item_key}][qty]",
                    'input_value'  => $cart_item['quantity'],
                    'max_value'    => $max_quantity,
                    'min_value'    => $min_quantity,
                    'product_name' => $product_name,
                ], $_product, false);

                echo apply_filters('woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item); // phpcs:ignore WordPress.Security.EscapeOutput
                ?>
              </td>

              <td class="product-subtotal align-middle text-body-l max-md:text-right md:py-6" data-title="Subtotal">
                <?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); // phpcs:ignore WordPress.Security.EscapeOutput ?>
              </td>
            </tr>
            <?php
        }
        ?>

        <?php do_action('woocommerce_cart_contents'); ?>

        <tr>
          <td colspan="3" class="actions pt-6">
            <?php if (wc_coupons_enabled()) : ?>
              <div class="coupon">
                <label for="coupon_code" class="block text-body-s">Cupom de desconto</label>
                <div class="mt-2 flex gap-3">
                  <input type="text" name="coupon_code" class="input-text input min-w-0 max-w-[320px] flex-1" id="coupon_code" value="" placeholder="Digite o código" />
                  <button type="submit" class="btn btn-outline" name="apply_coupon" value="Aplicar">Aplicar</button>
                </div>
                <?php do_action('woocommerce_cart_coupon'); ?>
              </div>
            <?php endif; ?>

            <!-- A sacola atualiza sozinha ao mudar a quantidade (src/behaviors); o botão é usado pelo cart.js -->
            <button type="submit" class="sr-only" name="update_cart" value="Atualizar sacola">Atualizar sacola</button>

            <?php do_action('woocommerce_cart_actions'); ?>
            <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
          </td>
        </tr>

        <?php do_action('woocommerce_after_cart_contents'); ?>
      </tbody>
    </table>

    <?php do_action('woocommerce_after_cart_table'); ?>
  </form>

  <div class="lg:sticky lg:top-28">
    <?php do_action('woocommerce_before_cart_collaterals'); ?>

    <div class="cart-collaterals">
      <?php
      /**
       * @hooked woocommerce_cart_totals - 10
       * (a vitrine de cross-sells sai em inc/woocommerce.php)
       */
      do_action('woocommerce_cart_collaterals');
      ?>
    </div>
  </div>
</div>

<?php do_action('woocommerce_after_cart'); ?>
