<?php
/**
 * Página de produto (design/04 — Produto.png)
 * Sobrescreve o template single-product.php do WooCommerce.
 *
 * A galeria, o formulário de compra e as abas são os do WooCommerce
 * (zoom, lightbox, produtos variáveis e plugins continuam funcionando),
 * só com o visual do tema.
 */
defined('ABSPATH') || exit;

get_header();

while (have_posts()) :
    the_post();
    global $product;

    $badge       = sd_product_badge($product);
    $meta        = sd_product_meta_line($product);
    $payment     = sd_product_payment_line($product);
    $lead        = sd_product_lead($product);
    $indications = sd_product_indications($product);
    $contact     = sd_contact();
    ?>

    <div class="container-site pt-6">
      <?php get_template_part('template-parts/breadcrumb', null, ['items' => sd_product_breadcrumb($product)]); ?>
    </div>

    <div class="container-site"><?php do_action('woocommerce_before_single_product'); ?></div>

    <div id="product-<?php the_ID(); ?>" <?php wc_product_class('container-site', $product); ?>>
      <section class="grid gap-10 py-8 lg:grid-cols-[minmax(0,600px)_1fr] lg:gap-16 lg:py-12">
        <div class="sd-gallery min-w-0">
          <?php woocommerce_show_product_images(); ?>
        </div>

        <div class="summary entry-summary">
          <?php if ($badge) : ?>
            <span class="badge badge-accent"><?php echo esc_html($badge); ?></span>
          <?php endif; ?>

          <?php if ($meta) : ?>
            <p class="mt-6 text-label-s uppercase text-text-muted"><?php echo esc_html($meta); ?></p>
          <?php endif; ?>

          <h1 class="product_title mt-2 font-display text-h1 font-normal md:text-[44px] md:leading-[52px]"><?php the_title(); ?></h1>

          <div class="mt-6">
            <p class="price font-display text-[32px] leading-10"><?php echo wp_kses_post($product->get_price_html()); ?></p>
            <?php if ($payment) : ?>
              <p class="mt-1 text-body-s text-text-secondary"><?php echo esc_html($payment); ?></p>
            <?php endif; ?>
          </div>

          <?php if ($lead) : ?>
            <p class="mt-6 text-body-m text-text-secondary"><?php echo esc_html($lead); ?></p>
          <?php endif; ?>

          <?php if ($indications) : ?>
            <h2 class="mt-6 text-label-s uppercase">Indicado para</h2>
            <ul class="mt-2 grid gap-2 text-body-m text-text-secondary">
              <?php foreach ($indications as $item) : ?>
                <li>— <?php echo esc_html($item); ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>

          <div class="sd-add-to-cart mt-6">
            <?php woocommerce_template_single_add_to_cart(); ?>
          </div>

          <a
            href="<?php echo esc_url(sd_whatsapp_url(sprintf('Olá! Tenho uma dúvida sobre o produto: %s', $product->get_name()))); ?>"
            class="btn btn-outline btn-lg mt-6 w-full"
            target="_blank"
            rel="noopener"
          >Tirar dúvidas no WhatsApp</a>

          <div class="mt-6 rounded-md border border-border-default bg-surface p-6">
            <p class="text-body-m">Retirada grátis no salão em <?php echo esc_html(explode(' — ', $contact['city'])[0]); ?></p>
            <p class="mt-1 text-body-s text-text-secondary">Prefere receber em casa? O frete é calculado na sacola, pelo seu CEP.</p>
          </div>

          <?php
          // Ganchos padrão removidos em inc/woocommerce.php; mantém dados estruturados e plugins
          do_action('woocommerce_single_product_summary');
          ?>
        </div>
      </section>

      <section class="pb-16 lg:pb-20">
        <?php woocommerce_output_product_data_tabs(); ?>
      </section>
    </div>

    <?php
    $related = array_filter(array_map('wc_get_product', wc_get_related_products($product->get_id(), 4)));
    if ($related) :
        ?>
      <section class="section bg-subtle">
        <div class="container-site">
          <?php get_template_part('template-parts/section-header', null, [
              'eyebrow' => 'Combine com',
              'title'   => 'Complete sua rotina',
          ]); ?>
          <div class="mt-12 grid grid-cols-2 gap-x-4 gap-y-10 lg:grid-cols-4 lg:gap-x-6">
            <?php foreach ($related as $item) : ?>
              <?php get_template_part('template-parts/product-card', null, ['product' => $item]); ?>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php do_action('woocommerce_after_single_product'); ?>
<?php endwhile; ?>

<?php
get_footer();
