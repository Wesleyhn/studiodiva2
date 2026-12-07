<?php
/**
 * Sacola vazia.
 * O cart.js procura .wc-empty-cart-message quando o último item é removido.
 *
 * @version 7.0.1
 */
defined('ABSPATH') || exit;
?>
<div class="mx-auto max-w-[560px] py-10 text-center lg:py-16">
  <h1 class="font-display text-h1 font-normal md:text-display-l">Sacola</h1>

  <div class="wc-empty-cart-message mt-6">
    <p class="cart-empty text-body-l text-text-secondary">Sua sacola está vazia por enquanto.</p>
  </div>

  <?php
  // Remove a mensagem padrão (já mostrada acima), mas mantém o gancho para plugins
  remove_action('woocommerce_cart_is_empty', 'wc_empty_cart_message', 10);
  do_action('woocommerce_cart_is_empty');
  ?>

  <?php if (wc_get_page_id('shop') > 0) : ?>
    <p class="return-to-shop mt-8 flex flex-wrap justify-center gap-3">
      <a class="btn btn-primary btn-lg wc-backward" href="<?php echo esc_url(apply_filters('woocommerce_return_to_shop_redirect', wc_get_page_permalink('shop'))); ?>">
        Ver produtos
      </a>
      <a class="btn btn-outline btn-lg" href="<?php echo esc_url(sd_page_url('servicos')); ?>">Agendar um serviço</a>
    </p>
  <?php endif; ?>
</div>
