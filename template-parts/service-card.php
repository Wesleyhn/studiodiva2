<?php
/**
 * Componente "Service Card".
 *
 * Args: category (rótulo), category_key (usada pelo filtro), title, description, price, image_id (opcional), url
 */
$args = wp_parse_args($args ?? [], [
    'category'     => '',
    'category_key' => '',
    'title'       => '',
    'description' => '',
    'price'       => '',
    'image_id'    => 0,
    'url'         => sd_booking_url(),
]);
?>
<article class="flex flex-col overflow-hidden rounded-md border border-border-default bg-surface" data-service-category="<?php echo esc_attr($args['category_key']); ?>">
  <?php if ($args['image_id']) : ?>
    <?php echo wp_get_attachment_image($args['image_id'], 'large', false, ['class' => 'aspect-[400/240] w-full object-cover']); ?>
  <?php else : ?>
    <?php sd_placeholder('Foto: ' . $args['title'], 'aspect-[400/240] w-full'); ?>
  <?php endif; ?>

  <div class="flex flex-1 flex-col p-6">
    <?php if ($args['category']) : ?>
      <span class="badge badge-accent self-start"><?php echo esc_html($args['category']); ?></span>
    <?php endif; ?>

    <h3 class="mt-4 font-display text-h3 font-medium"><?php echo esc_html($args['title']); ?></h3>
    <p class="mt-3 text-body-s text-text-secondary"><?php echo esc_html($args['description']); ?></p>

    <div class="mt-auto flex items-center justify-between gap-4 pt-6">
      <span class="text-body-m"><?php echo esc_html($args['price']); ?></span>
      <a href="<?php echo esc_url($args['url']); ?>" class="btn btn-primary">
        Agendar
      </a>
    </div>
  </div>
</article>
