<?php
/**
 * Integração com o WooCommerce: loja, filtros, página de produto.
 */

if (!class_exists('WooCommerce')) {
    return;
}

/** Parcelamento e desconto exibidos na página de produto. TODO: confirmar com a forma de pagamento configurada. */
const SD_INSTALLMENTS  = 3;  // 0 esconde
const SD_PIX_DISCOUNT  = 5;  // em %, 0 esconde
const SD_SHOP_PER_PAGE = 12;

/* -------------------------------------------------------------------------
 * Estilos: o tema estiliza tudo com Tailwind, então o CSS clássico do
 * WooCommerce sai (os blocos de carrinho/checkout têm CSS próprio).
 * ---------------------------------------------------------------------- */
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

add_filter('loop_shop_per_page', fn() => SD_SHOP_PER_PAGE);

/* -------------------------------------------------------------------------
 * Filtros da loja (?tipo[]=shampoo&linha[]=truss&preco=100-200)
 * tipo  = tags do produto (Shampoo, Máscara, Kits...)
 * linha = categorias do produto (TRUSS, Aneethun...)
 * ---------------------------------------------------------------------- */
function sd_shop_price_ranges(): array {
    return [
        'ate-100'    => ['Até R$ 100', 0, 100],
        '100-200'    => ['R$ 100 a R$ 200', 100, 200],
        'acima-200'  => ['Acima de R$ 200', 200, null],
    ];
}

/** Valores de filtro ativos na URL. */
function sd_shop_active_filters(): array {
    $clean = fn($v) => array_values(array_filter(array_map('sanitize_title', (array) $v)));
    $preco = sanitize_key($_GET['preco'] ?? '');

    return [
        'tipo'  => $clean($_GET['tipo'] ?? []),
        'linha' => $clean($_GET['linha'] ?? []),
        'preco' => isset(sd_shop_price_ranges()[$preco]) ? $preco : '',
    ];
}

add_action('woocommerce_product_query', function (WP_Query $q) {
    $active = sd_shop_active_filters();

    $tax_query = (array) $q->get('tax_query');
    if ($active['tipo']) {
        $tax_query[] = ['taxonomy' => 'product_tag', 'field' => 'slug', 'terms' => $active['tipo']];
    }
    if ($active['linha']) {
        $tax_query[] = ['taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $active['linha'], 'include_children' => true];
    }
    $q->set('tax_query', $tax_query);

    if ($active['preco']) {
        [, $min, $max] = sd_shop_price_ranges()[$active['preco']];
        $meta_query   = (array) $q->get('meta_query');
        $meta_query[] = $max === null
            ? ['key' => '_price', 'value' => $min, 'compare' => '>', 'type' => 'DECIMAL(10,2)']
            : ['key' => '_price', 'value' => [$min, $max], 'compare' => 'BETWEEN', 'type' => 'DECIMAL(10,2)'];
        $q->set('meta_query', $meta_query);
    }
});

/* -------------------------------------------------------------------------
 * Página de produto
 * ---------------------------------------------------------------------- */

// O template single-product.php monta o resumo manualmente; os ganchos padrão
// saem para não duplicar, mas a action continua rodando (dados estruturados, plugins).
add_action('init', function () {
    // Wrappers e breadcrumb padrão: o tema tem os próprios
    remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
    remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
    remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50);

    // Sacola: sem vitrine de cross-sells (o design não tem)
    remove_action('woocommerce_cart_collaterals', 'woocommerce_cross_sell_display');

    // Checkout: o pagamento vai para a coluna da esquerda (woocommerce/checkout/form-checkout.php)
    remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20);

    // Pedido recebido: o design mostra só o resumo (os itens ficam em Minha conta → Pedidos)
    remove_action('woocommerce_thankyou', 'woocommerce_order_details_table', 10);
});

// Botões − e + no campo de quantidade (comportamento em src/behaviors/quantity.ts)
add_action('woocommerce_before_quantity_input_field', function () {
    echo '<button type="button" class="sd-qty-btn" data-qty-step="-1" aria-label="Diminuir quantidade">&minus;</button>';
});
add_action('woocommerce_after_quantity_input_field', function () {
    echo '<button type="button" class="sd-qty-btn" data-qty-step="1" aria-label="Aumentar quantidade">+</button>';
});

// "Sacola" em vez de "carrinho", como no design
add_filter('woocommerce_product_single_add_to_cart_text', fn() => 'Adicionar à sacola');

// Sem o título "Descrição" repetido dentro da aba
add_filter('woocommerce_product_description_heading', '__return_empty_string');

// Abas: Descrição, Modo de uso, Composição, Avaliações
add_filter('woocommerce_product_tabs', function (array $tabs) {
    global $product;
    if (!$product instanceof WC_Product) {
        return $tabs;
    }

    if (isset($tabs['description'])) {
        $tabs['description']['title'] = 'Descrição';
    }

    $extra = [
        'modo_de_uso' => ['Modo de uso', '_sd_modo_de_uso', 20],
        'composicao'  => ['Composição', '_sd_composicao', 25],
    ];
    foreach ($extra as $key => [$title, $meta, $priority]) {
        $content = get_post_meta($product->get_id(), $meta, true);
        if ($content) {
            $tabs[$key] = [
                'title'    => $title,
                'priority' => $priority,
                'callback' => fn() => print(wpautop(wp_kses_post($content))),
            ];
        }
    }

    return $tabs;
}, 20);

/** Linhas do campo "Indicado para" (uma por linha no painel). */
function sd_product_indications(WC_Product $product): array {
    $raw = (string) get_post_meta($product->get_id(), '_sd_indicado_para', true);
    return array_values(array_filter(array_map('trim', explode("\n", $raw))));
}

/** Texto de apoio do produto: descrição curta ou o começo da descrição. */
function sd_product_lead(WC_Product $product): string {
    $text = $product->get_short_description() ?: $product->get_description();
    return wp_trim_words(wp_strip_all_tags(strip_shortcodes($text)), 40);
}

/** Linha de categorias exibida acima do nome ("TRUSS · Blond Revolution"). */
function sd_product_meta_line(WC_Product $product): string {
    $terms = get_the_terms($product->get_id(), 'product_cat') ?: [];
    return implode(' · ', wp_list_pluck($terms, 'name'));
}

/** IDs dos produtos mais vendidos (para o selo "Mais vendido"). */
function sd_best_seller_ids(): array {
    $ids = get_transient('sd_best_sellers');
    if ($ids === false) {
        $ids = wc_get_products([
            'limit'      => 8,
            'status'     => 'publish',
            'orderby'    => 'popularity',
            'return'     => 'ids',
            'meta_query' => [['key' => 'total_sales', 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC']],
        ]);
        set_transient('sd_best_sellers', $ids, DAY_IN_SECONDS);
    }
    return $ids;
}

/** Selo do produto: Oferta, Mais vendido ou nenhum. */
function sd_product_badge(WC_Product $product): string {
    if ($product->is_on_sale()) {
        return 'Oferta';
    }
    return in_array($product->get_id(), sd_best_seller_ids(), true) ? 'Mais vendido' : '';
}

/** "ou 3x de R$ 96,63 sem juros · 5% off no Pix" */
function sd_product_payment_line(WC_Product $product): string {
    $price = (float) wc_get_price_to_display($product);
    if ($price <= 0) {
        return '';
    }
    $parts = [];
    if (SD_INSTALLMENTS > 1) {
        $parts[] = sprintf('ou %dx de %s sem juros', SD_INSTALLMENTS, wp_strip_all_tags(wc_price($price / SD_INSTALLMENTS)));
    }
    if (SD_PIX_DISCOUNT > 0 && sd_pix_available()) {
        $parts[] = SD_PIX_DISCOUNT . '% off no Pix';
    }
    return implode(' · ', $parts);
}

/** Breadcrumb [label, url] de um produto: Início / Loja / Categoria / Produto. */
function sd_product_breadcrumb(WC_Product $product): array {
    $crumbs = [
        ['Início', home_url('/')],
        ['Loja', wc_get_page_permalink('shop')],
    ];
    $terms = get_the_terms($product->get_id(), 'product_cat') ?: [];
    if ($terms) {
        // Prefere a categoria mais específica (com pai)
        usort($terms, fn($a, $b) => ($b->parent > 0) <=> ($a->parent > 0));
        $crumbs[] = [$terms[0]->name, get_term_link($terms[0])];
    }
    $crumbs[] = [$product->get_name(), ''];
    return $crumbs;
}

/* -------------------------------------------------------------------------
 * Campos extras no painel do produto
 * ---------------------------------------------------------------------- */
function sd_product_fields(): array {
    return [
        '_sd_indicado_para' => ['Indicado para', 'Um item por linha. Aparece abaixo da descrição curta.'],
        '_sd_modo_de_uso'   => ['Modo de uso', 'Aba "Modo de uso". Deixe vazio para esconder a aba.'],
        '_sd_composicao'    => ['Composição', 'Aba "Composição". Deixe vazio para esconder a aba.'],
    ];
}

add_action('add_meta_boxes_product', function () {
    add_meta_box('sd-product-details', 'Studio Diva — detalhes do produto', function (WP_Post $post) {
        wp_nonce_field('sd_product_details', 'sd_product_details_nonce');
        foreach (sd_product_fields() as $key => [$label, $help]) {
            printf(
                '<p><label for="%1$s"><strong>%2$s</strong></label><br><textarea id="%1$s" name="%1$s" rows="4" style="width:100%%">%3$s</textarea><span class="description">%4$s</span></p>',
                esc_attr($key),
                esc_html($label),
                esc_textarea(get_post_meta($post->ID, $key, true)),
                esc_html($help)
            );
        }
    }, 'product', 'normal');
});

add_action('save_post_product', function (int $post_id) {
    if (
        !isset($_POST['sd_product_details_nonce'])
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sd_product_details_nonce'])), 'sd_product_details')
        || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        || !current_user_can('edit_post', $post_id)
    ) {
        return;
    }
    foreach (array_keys(sd_product_fields()) as $key) {
        $value = wp_kses_post(wp_unslash($_POST[$key] ?? ''));
        $value ? update_post_meta($post_id, $key, $value) : delete_post_meta($post_id, $key);
    }
});

/* -------------------------------------------------------------------------
 * Pix: desconto de SD_PIX_DISCOUNT% quando a forma de pagamento é Pix.
 * Vale para qualquer gateway com "pix" no ID (Mercado Pago, Pagar.me, etc.);
 * para outro ID use o filtro sd_is_pix_gateway.
 * ---------------------------------------------------------------------- */
function sd_is_pix_gateway(string $id): bool {
    return (bool) apply_filters('sd_is_pix_gateway', str_contains(strtolower($id), 'pix'), $id);
}

function sd_pix_available(): bool {
    if (SD_PIX_DISCOUNT <= 0 || !WC()->payment_gateways()) {
        return false;
    }
    foreach (array_keys(WC()->payment_gateways()->get_available_payment_gateways()) as $id) {
        if (sd_is_pix_gateway((string) $id)) {
            return true;
        }
    }
    return false;
}

/** Valor do desconto Pix sobre os produtos (frete fora). */
function sd_pix_discount_amount(WC_Cart $cart): float {
    $base = (float) $cart->get_cart_contents_total() + (float) $cart->get_cart_contents_tax();
    return round($base * SD_PIX_DISCOUNT / 100, wc_get_price_decimals());
}

/** Total da sacola pagando no Pix, ou null se não houver Pix. */
function sd_cart_pix_total(): ?float {
    $cart = WC()->cart;
    if (!$cart || !sd_pix_available()) {
        return null;
    }
    return max(0, (float) $cart->get_total('edit') - sd_pix_discount_amount($cart));
}

add_action('woocommerce_cart_calculate_fees', function (WC_Cart $cart) {
    // Só no checkout: na sacola o desconto aparece como "ou R$ X no Pix"
    if (!is_checkout() || SD_PIX_DISCOUNT <= 0) {
        return;
    }
    $method = (string) WC()->session?->get('chosen_payment_method');
    if ($method && sd_is_pix_gateway($method)) {
        $amount = sd_pix_discount_amount($cart);
        if ($amount > 0) {
            $cart->add_fee('Desconto Pix', -$amount, false);
        }
    }
});

/** "− R$ 19,49" para descontos, valor normal para taxas. */
function sd_fee_html(object $fee): string {
    $amount = (float) $fee->total + (WC()->cart->display_prices_including_tax() ? (float) $fee->tax : 0);
    return $amount < 0 ? '&minus; ' . wc_price(abs($amount)) : wc_price($amount);
}

/** Texto de rodapé do resumo: "Pagamento seguro · Pix ou cartão em até 3x". */
function sd_payment_note(): string {
    $methods = [];
    if (sd_pix_available()) {
        $methods[] = 'Pix';
    }
    if (SD_INSTALLMENTS > 1) {
        $methods[] = sprintf('cartão em até %dx', SD_INSTALLMENTS);
    }
    return $methods ? 'Pagamento seguro · ' . ucfirst(implode(' ou ', $methods)) : 'Pagamento seguro';
}

/* -------------------------------------------------------------------------
 * Entrega
 * ---------------------------------------------------------------------- */
function sd_is_pickup_method(string $rate_id): bool {
    return str_starts_with($rate_id, 'local_pickup') || str_starts_with($rate_id, 'pickup_location');
}

/** O método de entrega escolhido é retirada no salão? */
function sd_chosen_shipping_is_pickup(): bool {
    // phpcs:ignore WordPress.Security.NonceVerification -- só leitura, o WooCommerce valida o envio
    $posted = isset($_POST['shipping_method']) ? (array) wp_unslash($_POST['shipping_method']) : null;
    $chosen = $posted ?? (array) (WC()->session ? WC()->session->get('chosen_shipping_methods') : []);
    $first  = (string) (reset($chosen) ?: '');
    return $first !== '' && sd_is_pickup_method($first);
}

function sd_shipping_rate_title(WC_Shipping_Rate $rate): string {
    return wp_strip_all_tags($rate->get_label());
}

/** "Grátis · pronto em 1 dia útil" / "R$ 20,00" (curto: "grátis"). */
function sd_shipping_rate_detail(WC_Shipping_Rate $rate, bool $short = false): string {
    $cost = (float) $rate->get_cost();
    if (WC()->cart->display_prices_including_tax()) {
        $cost += (float) $rate->get_shipping_tax();
    }
    if ($cost > 0) {
        return wc_price($cost);
    }
    if ($short) {
        return 'grátis';
    }
    return sd_is_pickup_method($rate->get_id()) ? 'Grátis · pronto em 1 dia útil' : 'Grátis';
}

/** Valor da entrega escolhida, para o resumo do checkout. */
function sd_cart_shipping_total_html(): string {
    $cart  = WC()->cart;
    $total = (float) $cart->get_shipping_total() + ($cart->display_prices_including_tax() ? (float) $cart->get_shipping_tax() : 0);
    return $total > 0 ? wc_price($total) : 'Grátis';
}

/** Opções de entrega do card "2. Entrega" (também devolvidas como fragmento). */
function sd_checkout_shipping_html(): void {
    $cart = WC()->cart;
    if ($cart->needs_shipping() && $cart->show_shipping()) {
        wc_cart_totals_shipping_html();
    } else {
        echo '<p class="text-body-m text-text-secondary">Informe o CEP para ver as opções de entrega.</p>';
    }
}

add_filter('woocommerce_update_order_review_fragments', function (array $fragments) {
    ob_start();
    echo '<div class="sd-checkout-shipping">';
    sd_checkout_shipping_html();
    echo '</div>';
    $fragments['.sd-checkout-shipping'] = ob_get_clean();
    return $fragments;
});

add_filter('woocommerce_shipping_package_name', fn() => 'Entrega');

// O endereço de entrega é sempre o mesmo dos dados (sem "Enviar para outro endereço?")
add_filter('pre_option_woocommerce_ship_to_destination', fn() => 'billing_only');

// Sem campo de observações do pedido
add_filter('woocommerce_enable_order_notes_field', '__return_false');

/* -------------------------------------------------------------------------
 * Campos do checkout
 * ---------------------------------------------------------------------- */

/** CPF próprio do tema, a menos que um plugin brasileiro já cuide disso. */
function sd_theme_handles_cpf(): bool {
    return !class_exists('Extra_Checkout_Fields_For_Brazil');
}

const SD_ADDRESS_FIELDS = [
    'billing_country', 'billing_postcode', 'billing_address_1', 'billing_number',
    'billing_address_2', 'billing_neighborhood', 'billing_city', 'billing_state',
];

/** Campos de endereço (vão para o card "2. Entrega"). */
function sd_checkout_address_fields(WC_Checkout $checkout): array {
    return array_intersect_key($checkout->get_checkout_fields('billing'), array_flip(SD_ADDRESS_FIELDS));
}

add_filter('woocommerce_checkout_fields', function (array $fields) {
    $b = $fields['billing'] ?? [];

    unset($b['billing_last_name'], $b['billing_company']);

    $set = function (string $key, array $args) use (&$b) {
        if (isset($b[$key])) {
            $b[$key] = array_merge($b[$key], $args);
        }
    };

    // 1. Seus dados
    $set('billing_first_name', ['label' => 'Nome completo', 'placeholder' => 'Como você se chama?', 'autocomplete' => 'name', 'class' => ['form-row-first'], 'priority' => 10]);
    $set('billing_email', ['label' => 'E-mail', 'placeholder' => 'voce@email.com', 'class' => ['form-row-last'], 'priority' => 20]);
    $set('billing_phone', ['label' => 'WhatsApp', 'placeholder' => '(11) 90000-0000', 'required' => true, 'class' => ['form-row-first'], 'priority' => 30]);

    if (sd_theme_handles_cpf()) {
        $b['billing_cpf'] = [
            'label'             => 'CPF',
            'placeholder'       => '000.000.000-00',
            'required'          => true,
            'class'             => ['form-row-last'],
            'priority'          => 40,
            'custom_attributes' => ['inputmode' => 'numeric', 'maxlength' => '14'],
        ];
    }

    // 2. Entrega (endereço só é obrigatório quando não é retirada)
    $set('billing_country', ['class' => ['form-row-wide', 'hidden'], 'priority' => 50]);
    $set('billing_postcode', ['label' => 'CEP', 'placeholder' => '00000-000', 'class' => ['form-row-first'], 'priority' => 60]);
    $set('billing_address_1', ['label' => 'Endereço', 'placeholder' => 'Rua e número', 'class' => ['form-row-wide'], 'priority' => 70]);
    $set('billing_address_2', ['label' => 'Complemento', 'label_class' => [], 'placeholder' => 'Apto, bloco, bairro (opcional)', 'class' => ['form-row-wide'], 'priority' => 80]);
    $set('billing_city', ['label' => 'Cidade', 'class' => ['form-row-first'], 'priority' => 90]);
    $set('billing_state', ['label' => 'Estado', 'class' => ['form-row-last'], 'priority' => 100]);

    // Relaxa só na validação do envio: na tela os campos aparecem como obrigatórios,
    // porque o bloco de endereço só fica visível quando a opção é entrega.
    $posted_pickup = isset($_POST['shipping_method']) && sd_chosen_shipping_is_pickup(); // phpcs:ignore WordPress.Security.NonceVerification
    if ($posted_pickup || !WC()->cart?->needs_shipping()) {
        foreach (SD_ADDRESS_FIELDS as $key) {
            if (isset($b[$key]) && $key !== 'billing_country') {
                $b[$key]['required'] = false;
            }
        }
    }

    $fields['billing'] = $b;
    return $fields;
}, 20);

// "Nome completo" vira nome + sobrenome no pedido
add_filter('woocommerce_checkout_posted_data', function (array $data) {
    if (!empty($data['billing_first_name']) && empty($data['billing_last_name'])) {
        $parts = preg_split('/\s+/', trim($data['billing_first_name']), 2);
        $data['billing_first_name'] = $parts[0];
        $data['billing_last_name']  = $parts[1] ?? '';

        if (isset($data['shipping_first_name'])) {
            $data['shipping_first_name'] = $data['billing_first_name'];
            $data['shipping_last_name']  = $data['billing_last_name'];
        }
    }
    if (isset($data['billing_cpf'])) {
        $data['billing_cpf'] = sd_format_cpf($data['billing_cpf']);
    }
    return $data;
});

function sd_format_cpf(string $cpf): string {
    $digits = preg_replace('/\D/', '', $cpf);
    return strlen($digits) === 11
        ? preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $digits)
        : $cpf;
}

function sd_is_valid_cpf(string $cpf): bool {
    $digits = preg_replace('/\D/', '', $cpf);
    if (strlen($digits) !== 11 || preg_match('/^(\d)\1{10}$/', $digits)) {
        return false;
    }
    for ($t = 9; $t < 11; $t++) {
        $sum = 0;
        for ($i = 0; $i < $t; $i++) {
            $sum += (int) $digits[$i] * (($t + 1) - $i);
        }
        $check = ((10 * $sum) % 11) % 10;
        if ((int) $digits[$t] !== $check) {
            return false;
        }
    }
    return true;
}

add_action('woocommerce_after_checkout_validation', function (array $data, WP_Error $errors) {
    if (!empty($data['billing_cpf']) && !sd_is_valid_cpf($data['billing_cpf'])) {
        $errors->add('validation', '<strong>CPF</strong> inválido. Confira os números.', ['id' => 'billing_cpf']);
    }
}, 10, 2);

// CPF no painel do pedido (o WooCommerce salva como _billing_cpf)
add_action('woocommerce_admin_order_data_after_billing_address', function (WC_Order $order) {
    $cpf = $order->get_meta('_billing_cpf');
    if ($cpf && sd_theme_handles_cpf()) {
        printf('<p><strong>CPF:</strong> %s</p>', esc_html($cpf));
    }
});

// Selects nativos (estilizados pelo tema) em vez do selectWoo
add_action('wp_enqueue_scripts', function () {
    wp_dequeue_script('selectWoo');
    wp_dequeue_style('select2');
}, 100);

/* -------------------------------------------------------------------------
 * Termos e botão de pagar
 * ---------------------------------------------------------------------- */
function sd_terms_label(): string {
    $terms   = wc_terms_and_conditions_page_id() ? get_permalink(wc_terms_and_conditions_page_id()) : sd_page_url('termos-de-uso');
    $privacy = get_privacy_policy_url();
    $link    = fn(string $url, string $label) => $url
        ? sprintf('<a href="%s" target="_blank" class="underline underline-offset-2 hover:text-text-primary">%s</a>', esc_url($url), esc_html($label))
        : esc_html($label);

    return sprintf('Li e aceito os %s e a %s.', $link($terms, 'termos de uso'), $link($privacy, 'política de privacidade'));
}

/** "Pagar R$ 370,31 com Pix" */
function sd_order_button_text(string $default): string {
    $cart = WC()->cart;
    if (!$cart || !$cart->needs_payment()) {
        return 'Finalizar pedido';
    }
    $chosen = null;
    foreach (WC()->payment_gateways()->get_available_payment_gateways() as $gateway) {
        if ($gateway->chosen) {
            $chosen = $gateway;
            break;
        }
    }
    $total = wp_strip_all_tags(wc_price((float) $cart->get_total('edit')));
    return $chosen
        ? sprintf('Pagar %s com %s', $total, wp_strip_all_tags($chosen->get_title()))
        : ($default ?: sprintf('Pagar %s', $total));
}

/** Linha à direita do card de pagamento. */
function sd_gateway_detail(WC_Payment_Gateway $gateway): string {
    if (sd_is_pix_gateway($gateway->id)) {
        return SD_PIX_DISCOUNT > 0 ? SD_PIX_DISCOUNT . '% de desconto · aprovação imediata' : 'Aprovação imediata';
    }
    $detail = '';
    if (SD_INSTALLMENTS > 1 && preg_match('/card|cart[aã]o|credit|cr[eé]dito/iu', $gateway->id . ' ' . $gateway->get_title())) {
        $detail = sprintf('Em até %dx sem juros', SD_INSTALLMENTS);
    }
    return (string) apply_filters('sd_gateway_detail', $detail, $gateway);
}

/* -------------------------------------------------------------------------
 * Minha conta
 * ---------------------------------------------------------------------- */
add_filter('woocommerce_account_menu_items', function (array $items) {
    unset($items['downloads']); // a loja não vende produtos digitais

    $labels = [
        'dashboard'       => 'Painel',
        'orders'          => 'Pedidos',
        'edit-address'    => 'Endereços',
        'payment-methods' => 'Cartões salvos',
        'edit-account'    => 'Dados da conta',
        'customer-logout' => 'Sair',
    ];
    foreach ($labels as $key => $label) {
        if (isset($items[$key])) {
            $items[$key] = $label;
        }
    }
    return $items;
}, 20);

// O endereço de cobrança é usado também para entrega (checkout), então vira só "Endereço"
add_filter('woocommerce_my_account_get_addresses', fn(array $addresses) => isset($addresses['billing'])
    ? array_merge($addresses, ['billing' => 'Endereço'])
    : $addresses);

/** [rótulo, classe do badge] do status do pedido, no tom do design. */
function sd_order_status_badge(WC_Order $order): array {
    $pickup = (bool) array_filter($order->get_shipping_methods(), fn($item) => sd_is_pickup_method($item->get_method_id()));

    return match ($order->get_status()) {
        'pending'    => ['Aguardando pagamento', 'badge-default'],
        'on-hold'    => ['Aguardando confirmação', 'badge-default'],
        'processing' => [$pickup ? 'Em separação' : 'Em preparo', 'badge-default'],
        'completed'  => [$pickup ? 'Retirado' : 'Entregue', 'badge-accent'],
        'cancelled'  => ['Cancelado', 'badge-default'],
        'refunded'   => ['Reembolsado', 'badge-default'],
        'failed'     => ['Pagamento recusado', 'badge-default'],
        default      => [wc_get_order_status_name($order->get_status()), 'badge-default'],
    };
}

// Cadastro: nome completo e WhatsApp (o texto de privacidade padrão sai; o template tem o próprio)
remove_action('woocommerce_register_form', 'wc_registration_privacy_policy_text', 20);

add_action('woocommerce_register_post', function (string $username, string $email, WP_Error $errors) {
    // phpcs:disable WordPress.Security.NonceVerification -- o WooCommerce já validou o nonce
    if (!isset($_POST['sd_name'])) {
        return; // cadastro vindo de outro formulário (ex.: checkout)
    }
    if (trim(sanitize_text_field(wp_unslash($_POST['sd_name']))) === '') {
        $errors->add('sd_name_error', 'Informe seu <strong>nome</strong>.');
    }
    if (strlen(preg_replace('/\D/', '', (string) wp_unslash($_POST['sd_phone'] ?? ''))) < 10) {
        $errors->add('sd_phone_error', 'Informe um <strong>WhatsApp</strong> com DDD.');
    }
    // phpcs:enable
}, 10, 3);

add_action('woocommerce_created_customer', function (int $customer_id) {
    // phpcs:disable WordPress.Security.NonceVerification
    if (!isset($_POST['sd_name'])) {
        return;
    }
    $parts = preg_split('/\s+/', trim(sanitize_text_field(wp_unslash($_POST['sd_name']))), 2);
    $phone = sanitize_text_field(wp_unslash($_POST['sd_phone'] ?? ''));
    // phpcs:enable

    $customer = new WC_Customer($customer_id);
    $customer->set_first_name($parts[0]);
    $customer->set_last_name($parts[1] ?? '');
    $customer->set_display_name($parts[0]);
    $customer->set_billing_first_name($parts[0]);
    $customer->set_billing_last_name($parts[1] ?? '');
    $customer->set_billing_phone($phone);
    $customer->save();
});
