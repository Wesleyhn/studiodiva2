<?php
/**
 * Componente "Section Header" (Align=Left | Align=Center).
 *
 * get_template_part('template-parts/section-header', null, [
 *     'eyebrow' => 'Nossos serviços',
 *     'title'   => 'Cor sob medida para o seu cabelo',
 *     'lead'    => 'Texto de apoio opcional',
 *     'align'   => 'center', // ou 'left'
 *     'tag'     => 'h2',
 * ]);
 */
$args = wp_parse_args($args ?? [], [
    'eyebrow' => '',
    'title'   => '',
    'lead'    => '',
    'align'   => 'left',
    'tag'     => 'h2',
]);

$center = $args['align'] === 'center';
$tag    = in_array($args['tag'], ['h1', 'h2', 'h3'], true) ? $args['tag'] : 'h2';
?>
<div class="<?php echo $center ? 'mx-auto max-w-3xl text-center' : 'max-w-3xl'; ?>">
  <?php if ($args['eyebrow']) : ?>
    <p class="eyebrow <?php echo $center ? 'justify-center' : ''; ?>"><?php echo esc_html($args['eyebrow']); ?></p>
  <?php endif; ?>

  <<?php echo $tag; ?> class="mt-4 font-display text-h1 font-normal lg:text-[44px] lg:leading-[52px]">
    <?php echo esc_html($args['title']); ?>
  </<?php echo $tag; ?>>

  <?php if ($args['lead']) : ?>
    <p class="mt-4 text-body-l text-text-secondary"><?php echo esc_html($args['lead']); ?></p>
  <?php endif; ?>
</div>
