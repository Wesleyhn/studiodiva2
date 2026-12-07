<?php
/**
 * Componente "Product Card" (produto do WooCommerce).
 *
 * Args: product (WC_Product)
 */
$product = $args['product'] ?? null;
if (!$product instanceof WC_Product) {
    return;
}

$meta  = sd_product_meta_line($product);
$link  = $product->get_permalink();
?>
<article class="group flex flex-col">
  <a href="<?php echo esc_url($link); ?>" class="block overflow-hidden rounded-md bg-subtle">
    <?php if ($product->get_image_id()) : ?>
      <?php echo wp_get_attachment_image($product->get_image_id(), 'woocommerce_thumbnail', false, [
          'class' => 'aspect-square w-full object-cover transition-transform duration-500 group-hover:scale-105',
      ]); ?>
    <?php else : ?>
      <?php sd_placeholder('Foto do produto', 'aspect-square w-full bg-subtle'); ?>
    <?php endif; ?>
  </a>

  <?php if ($meta) : ?>
    <p class="mt-4 text-label-s uppercase text-text-muted"><?php echo esc_html($meta); ?></p>
  <?php endif; ?>

  <h3 class="mt-1 text-body-l">
    <a href="<?php echo esc_url($link); ?>"><?php echo esc_html($product->get_name()); ?></a>
  </h3>

  <p class="mt-1 text-body-m text-text-secondary"><?php echo wp_kses_post($product->get_price_html()); ?></p>

  <div class="mt-auto pt-4">
    <?php if ($product->is_purchasable() && $product->is_in_stock() && $product->is_type('simple')) : ?>
      <a
        href="<?php echo esc_url($product->add_to_cart_url()); ?>"
        data-product_id="<?php echo esc_attr($product->get_id()); ?>"
        data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
        data-quantity="1"
        class="btn btn-outline w-full px-2 add_to_cart_button ajax_add_to_cart"
        rel="nofollow"
        aria-label="<?php echo esc_attr(sprintf('Adicionar “%s” à sacola', $product->get_name())); ?>"
      ><span class="sm:hidden">Adicionar</span><span class="max-sm:hidden">Adicionar à sacola</span></a>
    <?php else : ?>
      <a href="<?php echo esc_url($link); ?>" class="btn btn-outline w-full">Ver produto</a>
    <?php endif; ?>
  </div>
</article>
