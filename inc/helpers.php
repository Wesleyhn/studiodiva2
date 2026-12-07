<?php
/**
 * Funções auxiliares do tema.
 */

/** Dados de contato do salão (usados no header, footer e CTAs). */
function sd_contact(): array {
    return [
        'whatsapp'       => '5511973246790',
        'whatsapp_label' => '(11) 97324-6790',
        'instagram'      => 'studiodivahair',
        'city'           => 'São Bernardo do Campo — SP',
        'address'        => '', // TODO: endereço completo (rua, número, bairro). Preenchido, aparece na página Sobre e liga o mapa.
        'hours'          => 'Terça a sábado, somente com hora marcada',
        'cnpj'           => '00.000.000/0001-00', // TODO: CNPJ real
    ];
}

/** Link do WhatsApp com mensagem opcional. */
function sd_whatsapp_url(string $message = 'Olá! Gostaria de agendar um horário.'): string {
    return 'https://wa.me/' . sd_contact()['whatsapp'] . '?text=' . rawurlencode($message);
}

function sd_instagram_url(): string {
    return 'https://instagram.com/' . sd_contact()['instagram'];
}

/** URL de uma página pelo slug (usa home_url como fallback se ainda não existir). */
function sd_page_url(string $slug): string {
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page) : home_url("/$slug/");
}

/**
 * Itens de um menu como array simples [label, url, current].
 * Se nenhum menu estiver atribuído ao local, usa os links padrão do design.
 */
function sd_menu_links(string $location): array {
    $locations = get_nav_menu_locations();

    if (!empty($locations[$location])) {
        $items = wp_get_nav_menu_items($locations[$location]) ?: [];

        return array_values(array_map(fn($item) => [
            'label'   => $item->title,
            'url'     => $item->url,
            'current' => sd_is_current_url($item->url),
        ], array_filter($items, fn($item) => !$item->menu_item_parent)));
    }

    $defaults = [
        ['Início',   home_url('/')],
        ['Serviços', sd_page_url('servicos')],
        ['Loja',     function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/loja/')],
        ['Sobre',    sd_page_url('sobre')],
        // Sem página "contato" própria, aponta para a seção de contato da página Sobre
        ['Contato',  get_page_by_path('contato') ? sd_page_url('contato') : sd_page_url('sobre') . '#contato'],
    ];

    return array_map(fn($link) => [
        'label'   => $link[0],
        'url'     => $link[1],
        'current' => sd_is_current_url($link[1]),
    ], $defaults);
}

/** Compara uma URL com a página atual (ignora query string e barra final). */
function sd_is_current_url(string $url): bool {
    if (str_contains($url, '#')) {
        return false; // links para uma seção (ex.: Sobre#contato) não marcam a página
    }
    $path    = fn(string $u) => untrailingslashit((string) wp_parse_url($u, PHP_URL_PATH)) ?: '/';
    $request = $path($_SERVER['REQUEST_URI'] ?? '/');
    return $path($url) === $request;
}

/** Quantidade de itens na sacola. */
function sd_cart_count(): int {
    return function_exists('WC') && WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/** Espaço reservado para foto ainda não enviada. */
function sd_placeholder(string $label, string $class = ''): void {
    printf(
        '<div class="placeholder %s" role="img" aria-label="%s">%s</div>',
        esc_attr($class),
        esc_attr($label),
        esc_html($label)
    );
}

/* -------------------------------------------------------------------------
 * Formulário de contato (página Sobre): envia por e-mail para o salão.
 * Destino: e-mail do administrador, ou o filtro sd_contact_email.
 * ---------------------------------------------------------------------- */
function sd_handle_contact_form(): void {
    $back = wp_get_referer() ?: sd_page_url('sobre');
    $back = remove_query_arg('contato', $back);
    $go   = function (string $status) use ($back): never {
        wp_safe_redirect(add_query_arg('contato', $status, strtok($back, '#')) . '#contato');
        exit;
    };

    if (!isset($_POST['sd_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sd_contact_nonce'])), 'sd_contact')) {
        $go('erro');
    }
    // Robô preencheu o campo-armadilha: finge sucesso
    if (!empty($_POST['sd_site'])) {
        $go('enviado');
    }

    $name    = sanitize_text_field(wp_unslash($_POST['sd_name'] ?? ''));
    $phone   = sanitize_text_field(wp_unslash($_POST['sd_phone'] ?? ''));
    $service = sanitize_text_field(wp_unslash($_POST['sd_service'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['sd_message'] ?? ''));

    if ($name === '' || strlen(preg_replace('/\D/', '', $phone)) < 10) {
        $go('erro');
    }

    $digits = preg_replace('/\D/', '', $phone);
    $body   = implode("\n", [
        "Nome: $name",
        "WhatsApp: $phone (https://wa.me/55" . ltrim($digits, '0') . ')',
        'Serviço de interesse: ' . ($service ?: '—'),
        '',
        $message ?: '(sem mensagem)',
    ]);

    $to   = apply_filters('sd_contact_email', get_option('admin_email'));
    $sent = wp_mail($to, sprintf('Nova mensagem pelo site — %s', $name), $body);

    $go($sent ? 'enviado' : 'erro');
}
add_action('admin_post_sd_contact', 'sd_handle_contact_form');
add_action('admin_post_nopriv_sd_contact', 'sd_handle_contact_form');
