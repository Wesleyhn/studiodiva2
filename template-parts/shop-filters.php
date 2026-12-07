<?php
/**
 * Barra lateral de filtros da loja.
 * Formulário GET comum: funciona sem JavaScript (botão "Filtrar") e envia
 * sozinho ao marcar uma opção (atributo data-autosubmit, ver src/behaviors).
 *
 * Args: action (URL do arquivo atual)
 */
$active  = sd_shop_active_filters();
$action  = $args['action'] ?? wc_get_page_permalink('shop');
$visible = 6; // itens antes do "Ver mais"

$groups = [
    [
        'name'  => 'tipo',
        'title' => 'Categoria',
        'terms' => get_terms(['taxonomy' => 'product_tag', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC']),
    ],
    [
        'name'  => 'linha',
        'title' => 'Linha',
        'terms' => get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'orderby' => 'count', 'order' => 'DESC', 'exclude' => [(int) get_option('default_product_cat')]]),
    ],
];

$has_active = $active['tipo'] || $active['linha'] || $active['preco'];
?>
<details class="group/filters border-y border-border-default lg:border-0" data-open-desktop>
  <summary class="flex cursor-pointer list-none items-center justify-between py-4 text-label-m uppercase lg:hidden [&::-webkit-details-marker]:hidden">
    Filtrar
    <span aria-hidden="true" class="transition-transform group-open/filters:rotate-45">+</span>
  </summary>

  <form method="get" action="<?php echo esc_url($action); ?>" data-autosubmit class="grid gap-8 pb-6 lg:pb-0">
    <?php if (!empty($_GET['orderby'])) : ?>
      <input type="hidden" name="orderby" value="<?php echo esc_attr(sanitize_key($_GET['orderby'])); ?>">
    <?php endif; ?>

    <?php foreach ($groups as $group) : ?>
      <?php if (is_wp_error($group['terms']) || !$group['terms']) continue; ?>
      <fieldset>
        <legend class="text-label-m uppercase"><?php echo esc_html($group['title']); ?></legend>
        <ul class="mt-3 grid gap-2">
          <?php foreach ($group['terms'] as $i => $term) : ?>
            <?php if ($i === $visible) : ?>
              </ul>
              <details class="group/more">
                <summary class="mt-2 cursor-pointer list-none text-body-s text-text-accent underline underline-offset-4 group-open/more:hidden [&::-webkit-details-marker]:hidden">Ver mais</summary>
                <ul class="mt-2 grid gap-2">
            <?php endif; ?>
            <li>
              <label class="flex cursor-pointer items-center gap-3 text-body-s text-text-secondary hover:text-text-primary">
                <input
                  type="checkbox"
                  class="check"
                  name="<?php echo esc_attr($group['name']); ?>[]"
                  value="<?php echo esc_attr($term->slug); ?>"
                  <?php checked(in_array($term->slug, $active[$group['name']], true)); ?>
                >
                <?php echo esc_html($term->name); ?>
              </label>
            </li>
          <?php endforeach; ?>
        </ul>
        <?php if (count($group['terms']) > $visible) : ?></details><?php endif; ?>
      </fieldset>
    <?php endforeach; ?>

    <fieldset>
      <legend class="text-label-m uppercase">Preço</legend>
      <ul class="mt-3 grid gap-2">
        <?php foreach (sd_shop_price_ranges() as $key => [$label]) : ?>
          <li>
            <label class="flex cursor-pointer items-center gap-3 text-body-s text-text-secondary hover:text-text-primary">
              <input type="radio" class="check" name="preco" value="<?php echo esc_attr($key); ?>" <?php checked($active['preco'], $key); ?>>
              <?php echo esc_html($label); ?>
            </label>
          </li>
        <?php endforeach; ?>
      </ul>
    </fieldset>

    <div class="flex items-center gap-4">
      <noscript><button type="submit" class="btn btn-primary">Filtrar</button></noscript>
      <?php if ($has_active) : ?>
        <a href="<?php echo esc_url($action); ?>" class="text-body-s text-text-accent underline underline-offset-4">Limpar filtros</a>
      <?php endif; ?>
    </div>
  </form>
</details>
