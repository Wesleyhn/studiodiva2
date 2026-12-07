<?php
/**
 * Componente "Testimonial".
 *
 * Args: quote, name, service
 */
$args = wp_parse_args($args ?? [], ['quote' => '', 'name' => '', 'service' => '']);
?>
<figure class="flex h-full flex-col rounded-md border border-border-default bg-surface p-8">
  <span aria-hidden="true" class="font-display text-[40px] leading-none text-brand-accent">&ldquo;</span>
  <blockquote class="mt-6 text-body-m text-text-primary">
    <p><?php echo esc_html($args['quote']); ?></p>
  </blockquote>
  <figcaption class="mt-auto pt-6">
    <span class="block text-label-s uppercase"><?php echo esc_html($args['name']); ?></span>
    <span class="mt-1 block text-body-s text-text-muted"><?php echo esc_html($args['service']); ?></span>
  </figcaption>
</figure>
