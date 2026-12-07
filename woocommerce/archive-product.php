<?php
/**
 * Loja, categorias, tags e busca de produtos (design/03 — Loja.png)
 * Sobrescreve o template archive-product.php do WooCommerce.
 */
defined('ABSPATH') || exit;

get_header();

$shop_url = wc_get_page_permalink('shop');
$term     = is_product_taxonomy() ? get_queried_object() : null;

if ($term instanceof WP_Term) {
    $title  = $term->name;
    $lead   = wp_strip_all_tags(term_description($term));
    $action = get_term_link($term);
    $crumbs = [['Início', home_url('/')], ['Loja', $shop_url], [$title, '']];
} elseif (is_search()) {
    $title  = sprintf('Busca: %s', get_search_query());
    $lead   = '';
    $action = $shop_url;
    $crumbs = [['Início', home_url('/')], ['Loja', $shop_url], ['Busca', '']];
} else {
    $title  = 'Loja';
    $lead   = '';
    $action = $shop_url;
    $crumbs = [['Início', home_url('/')], ['Loja', '']];
}

$lead = $lead ?: 'Linha profissional para manter cor, brilho e hidratação em casa. Retirada no salão ou entrega.';

get_template_part('template-parts/page-hero', null, [
    'title'      => $title,
    'lead'       => $lead,
    'breadcrumb' => $crumbs,
]);

global $wp_query;
?>

<section class="container-site grid gap-8 py-10 lg:grid-cols-[240px_1fr] lg:gap-12 lg:py-12">
  <aside aria-label="Filtros">
    <?php get_template_part('template-parts/shop-filters', null, ['action' => $action]); ?>
  </aside>

  <div>
    <?php do_action('woocommerce_before_main_content'); ?>
    <?php woocommerce_output_all_notices(); ?>

    <?php if (woocommerce_product_loop()) : ?>
      <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-body-s text-text-secondary">
          <?php
          printf(
              'Mostrando %d de %d %s',
              (int) $wp_query->post_count,
              (int) $wp_query->found_posts,
              _n('produto', 'produtos', (int) $wp_query->found_posts)
          );
          ?>
        </p>
        <?php woocommerce_catalog_ordering(); ?>
      </div>

      <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 lg:gap-x-6">
        <?php while (have_posts()) : the_post(); ?>
          <?php get_template_part('template-parts/product-card', null, ['product' => wc_get_product(get_the_ID())]); ?>
        <?php endwhile; ?>
      </div>

      <?php get_template_part('template-parts/pagination'); ?>
    <?php else : ?>
      <div class="rounded-md border border-border-default bg-surface p-8 text-center">
        <p class="font-display text-h3">Nenhum produto encontrado</p>
        <p class="mt-2 text-body-m text-text-secondary">Tente remover algum filtro.</p>
        <a href="<?php echo esc_url($action); ?>" class="btn btn-outline mt-6">Limpar filtros</a>
      </div>
    <?php endif; ?>

    <?php do_action('woocommerce_after_main_content'); ?>
  </div>
</section>

<!-- Banner -->
<section class="container-site pb-16 lg:pb-20">
  <div class="flex flex-col gap-6 rounded-md bg-inverse p-8 text-text-inverse md:flex-row md:items-center md:justify-between lg:px-12 lg:py-14">
    <div>
      <h2 class="font-display text-h1 font-normal">Fez química no salão?</h2>
      <p class="mt-2 text-body-m text-text-inverse/85">Leve o kit de manutenção indicado para o seu serviço. Retirada no salão sem frete.</p>
    </div>
    <a href="<?php echo esc_url(add_query_arg('tipo[]', 'kits', $shop_url)); ?>" class="btn btn-accent btn-lg shrink-0 self-start md:self-auto">Ver kits</a>
  </div>
</section>

<?php
get_footer();
