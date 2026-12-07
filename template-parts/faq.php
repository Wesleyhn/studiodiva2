<?php
/**
 * Componente "FAQ Item" em lista. Usa <details> nativo:
 * funciona sem JavaScript, é acessível e o conteúdo fica indexável.
 * name="..." faz só um item ficar aberto por vez.
 *
 * Args: items (array de [question, answer]), open_first (bool)
 */
$args = wp_parse_args($args ?? [], ['items' => [], 'open_first' => true]);
$group = 'faq-' . wp_unique_id();
?>
<div class="border-t border-border-default">
  <?php foreach ($args['items'] as $i => $item) : ?>
    <details
      name="<?php echo esc_attr($group); ?>"
      class="group border-b border-border-default"
      <?php echo ($args['open_first'] && $i === 0) ? 'open' : ''; ?>
    >
      <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-7 text-body-l [&::-webkit-details-marker]:hidden">
        <?php echo esc_html($item['question']); ?>
        <span aria-hidden="true" class="relative size-3 shrink-0 text-text-secondary">
          <span class="absolute top-1/2 left-0 h-px w-3 bg-current"></span>
          <span class="absolute top-0 left-1/2 h-3 w-px bg-current transition-transform group-open:scale-y-0"></span>
        </span>
      </summary>
      <p class="-mt-2 pb-7 text-body-m text-text-secondary"><?php echo esc_html($item['answer']); ?></p>
    </details>
  <?php endforeach; ?>
</div>
