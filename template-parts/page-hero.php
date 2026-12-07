<?php
/**
 * "Page hero": breadcrumb + título + texto de apoio (Serviços, Loja, etc.).
 *
 * Args: title (padrão: título da página), lead, breadcrumb (array de [label, url]; o último item é a página atual)
 */
$args = wp_parse_args($args ?? [], [
    'title'      => get_the_title(),
    'lead'       => '',
    'breadcrumb' => null,
]);

$crumbs = $args['breadcrumb'] ?? [
    ['Início', home_url('/')],
    [$args['title'], ''],
];
?>
<section class="bg-subtle">
  <div class="container-site py-12 lg:py-14">
    <?php get_template_part('template-parts/breadcrumb', null, ['items' => $crumbs]); ?>

    <h1 class="mt-4 font-display text-h1 font-normal md:text-display-l"><?php echo esc_html($args['title']); ?></h1>

    <?php if ($args['lead']) : ?>
      <p class="mt-4 max-w-3xl text-body-l text-text-secondary"><?php echo esc_html($args['lead']); ?></p>
    <?php endif; ?>
  </div>
</section>
