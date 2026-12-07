<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-surface focus:p-3" href="#conteudo">
  Pular para o conteúdo
</a>

<?php
$sd_links       = sd_menu_links('primary');
$sd_account_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : '';
$sd_cart_url    = function_exists('wc_get_cart_url') ? wc_get_cart_url() : '';
?>

<header class="sd-site-header sticky z-40 border-b border-border-default bg-page/95 backdrop-blur">
  <div class="container-site flex h-16 items-center justify-between gap-6 xl:h-20">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="shrink-0 font-display text-[26px] leading-none lg:text-[32px]" rel="home">
      <?php if (has_custom_logo()) : ?>
        <?php the_custom_logo(); ?>
      <?php else : ?>
        <?php bloginfo('name'); ?>
      <?php endif; ?>
    </a>

    <nav class="hidden xl:block" aria-label="Menu principal">
      <ul class="flex items-center gap-8 text-label-m uppercase">
        <?php foreach ($sd_links as $link) : ?>
          <li>
            <a
              href="<?php echo esc_url($link['url']); ?>"
              class="transition-colors hover:text-text-accent aria-[current=page]:text-text-accent"
              <?php echo $link['current'] ? 'aria-current="page"' : ''; ?>
            ><?php echo esc_html($link['label']); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="flex items-center gap-6">
      <div class="hidden items-center gap-6 text-label-m uppercase text-text-secondary xl:flex">
        <?php if ($sd_account_url) : ?>
          <a href="<?php echo esc_url($sd_account_url); ?>" class="hover:text-text-primary">Minha conta</a>
        <?php endif; ?>
        <?php if ($sd_cart_url) : ?>
          <a href="<?php echo esc_url($sd_cart_url); ?>" class="hover:text-text-primary">
            Sacola <span class="sd-cart-count">(<?php echo sd_cart_count(); ?>)</span>
          </a>
        <?php endif; ?>
      </div>

      <a href="<?php echo esc_url(sd_booking_url()); ?>" class="btn btn-primary hidden sm:inline-flex">
        Agendar
      </a>

      <div class="xl:hidden">
        <?php
        sd_island('mobilemenu', [
            'links'      => $sd_links,
            'accountUrl' => $sd_account_url,
            'cartUrl'    => $sd_cart_url,
            'cartCount'  => sd_cart_count(),
            'ctaUrl'     => sd_booking_url(),
        ], '<a href="' . esc_url($sd_cart_url) . '" class="text-label-m uppercase">Menu</a>');
        ?>
      </div>
    </div>
  </div>
</header>

<main id="conteudo">
