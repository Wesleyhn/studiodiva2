<?php
require_once get_theme_file_path('inc/vite.php');
require_once get_theme_file_path('inc/islands.php');
require_once get_theme_file_path('inc/helpers.php');
require_once get_theme_file_path('inc/data.php');
require_once get_theme_file_path('inc/content-types.php');
require_once get_theme_file_path('inc/booking.php');
require_once get_theme_file_path('inc/woocommerce.php');

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);

    // WooCommerce
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'primary' => 'Menu principal',
        'footer'  => 'Menu do rodapé',
    ]);
});

// Dados do WordPress para as ilhas React
add_action('wp_head', function () {
    $data = [
        'apiUrl'  => esc_url_raw(rest_url()),
        'nonce'   => wp_create_nonce('wp_rest'),
        'siteUrl' => home_url(),
    ];
    echo '<script>window.studioDiva = ' . wp_json_encode($data) . ';</script>';
}, 1);

// Atualiza o contador do carrinho no header via AJAX ao adicionar produtos
add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
    $fragments['span.sd-cart-count'] = '<span class="sd-cart-count">(' . sd_cart_count() . ')</span>';
    return $fragments;
});

// Fontes do Design System: Cormorant Garamond (títulos) e Jost (texto)
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'studiodiva-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Jost:wght@400;500&display=swap',
        [],
        null
    );
});

add_filter('wp_resource_hints', function ($urls, $relation) {
    if ($relation === 'preconnect') {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin'];
    }
    return $urls;
}, 10, 2);
