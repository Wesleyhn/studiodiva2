<?php
/**
 * Paginação no estilo do design: "1 2 Próxima".
 * Mantém os filtros da URL (?tipo[]=..., ?preco=...).
 */
$links = paginate_links([
    'type'      => 'array',
    'prev_text' => 'Anterior',
    'next_text' => 'Próxima',
    'end_size'  => 1,
    'mid_size'  => 1,
]);

if (!$links) {
    return;
}
?>
<nav class="mt-12" aria-label="Paginação">
  <ul class="flex flex-wrap items-center gap-2">
    <?php foreach ($links as $link) : ?>
      <li class="sd-page-link"><?php echo wp_kses_post($link); ?></li>
    <?php endforeach; ?>
  </ul>
</nav>
