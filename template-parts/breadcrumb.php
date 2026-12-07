<?php
/**
 * Breadcrumb. Args: items (array de [label, url]; o último item, sem url, é a página atual)
 */
$items = $args['items'] ?? [];
if (!$items) {
    return;
}
?>
<nav aria-label="Breadcrumb">
  <ol class="flex flex-wrap gap-1 text-body-s text-text-muted">
    <?php foreach ($items as $i => [$label, $url]) : ?>
      <li class="flex gap-1">
        <?php if ($i > 0) : ?><span aria-hidden="true">/</span><?php endif; ?>
        <?php if ($url) : ?>
          <a href="<?php echo esc_url($url); ?>" class="hover:text-text-primary"><?php echo esc_html($label); ?></a>
        <?php else : ?>
          <span aria-current="page"><?php echo esc_html($label); ?></span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</nav>
