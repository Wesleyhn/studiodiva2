<?php
/**
 * Conteúdo editável no painel: Serviços e Resultados (antes e depois).
 *
 * Painel → Serviços: título, descrição, preço, categoria, "Mostrar na Home" e foto
 *                    (imagem destacada). A ordem segue o campo "Ordem".
 * Painel → Resultados: título (nome do serviço) e foto. A Home mostra os 4 primeiros.
 */

add_action('init', function () {
    $common = [
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => false, // editor clássico: campos e foto na mesma tela
        'exclude_from_search' => true,
        'hierarchical'        => false,
        'supports'            => ['title', 'thumbnail', 'page-attributes'],
        'menu_position'       => 21,
    ];

    register_post_type('sd_servico', $common + [
        'menu_icon' => 'dashicons-art',
        'labels'    => [
            'name'                  => 'Serviços',
            'singular_name'         => 'Serviço',
            'add_new'               => 'Adicionar serviço',
            'add_new_item'          => 'Adicionar serviço',
            'edit_item'             => 'Editar serviço',
            'all_items'             => 'Todos os serviços',
            'search_items'          => 'Buscar serviços',
            'not_found'             => 'Nenhum serviço encontrado',
            'featured_image'        => 'Foto do serviço',
            'set_featured_image'    => 'Definir foto do serviço',
            'remove_featured_image' => 'Remover foto',
            'use_featured_image'    => 'Usar como foto do serviço',
        ],
    ]);

    register_post_type('sd_resultado', $common + [
        'menu_icon' => 'dashicons-format-gallery',
        'labels'    => [
            'name'                  => 'Resultados',
            'singular_name'         => 'Resultado',
            'add_new'               => 'Adicionar resultado',
            'add_new_item'          => 'Adicionar resultado',
            'edit_item'             => 'Editar resultado',
            'all_items'             => 'Todos os resultados',
            'not_found'             => 'Nenhum resultado encontrado',
            'featured_image'        => 'Foto (antes e depois)',
            'set_featured_image'    => 'Definir foto',
            'remove_featured_image' => 'Remover foto',
            'use_featured_image'    => 'Usar como foto',
        ],
    ]);
});

/** Dica de tamanho dentro da caixa de foto. */
add_filter('admin_post_thumbnail_html', function (string $html, int $post_id) {
    $hints = [
        'sd_servico'   => 'Horizontal 5:3 — ideal 1200 × 720 px.',
        'sd_resultado' => 'Vertical 4:5, antes e depois na mesma imagem — ideal 800 × 1000 px.',
        'page'         => (int) get_option('page_on_front') === $post_id ? 'Topo da Home: vertical 7:8 — ideal 1120 × 1280 px.' : '',
    ];
    $hint = $hints[get_post_type($post_id)] ?? '';
    return $hint ? $html . '<p class="description">' . esc_html($hint) . '</p>' : $html;
}, 10, 2);

/* -------------------------------------------------------------------------
 * Campos do serviço
 * ---------------------------------------------------------------------- */
add_action('add_meta_boxes_sd_servico', function () {
    add_meta_box('sd-servico', 'Detalhes do serviço', function (WP_Post $post) {
        wp_nonce_field('sd_servico', 'sd_servico_nonce');
        $category = get_post_meta($post->ID, '_sd_category', true);
        ?>
        <p>
          <label for="sd_description"><strong>Descrição</strong></label><br>
          <textarea id="sd_description" name="sd_description" rows="3" style="width:100%"><?php echo esc_textarea($post->post_excerpt); ?></textarea>
          <span class="description">Uma ou duas frases. Aparece no card do serviço.</span>
        </p>
        <p>
          <label for="sd_price"><strong>Preço</strong></label><br>
          <input type="text" id="sd_price" name="sd_price" value="<?php echo esc_attr(get_post_meta($post->ID, '_sd_price', true)); ?>" style="width:100%" placeholder="A partir de R$ 350 · ou · Sob avaliação">
        </p>
        <p>
          <label for="sd_category"><strong>Categoria</strong></label><br>
          <select id="sd_category" name="sd_category">
            <?php foreach (sd_service_categories() as $key => $label) : ?>
              <option value="<?php echo esc_attr($key); ?>" <?php selected($category, $key); ?>><?php echo esc_html($label); ?></option>
            <?php endforeach; ?>
          </select>
        </p>
        <p>
          <label><input type="checkbox" name="sd_home" value="1" <?php checked((bool) get_post_meta($post->ID, '_sd_home', true)); ?>> <strong>Mostrar na Home</strong></label>
          <br><span class="description">A Home mostra até 3 serviços marcados.</span>
        </p>
        <p class="description">A foto fica em "Foto do serviço", na barra lateral. A ordem de exibição fica em "Atributos → Ordem" (menor primeiro).</p>
        <?php
    }, 'sd_servico', 'normal', 'high');
});

add_action('save_post_sd_servico', function (int $post_id) {
    if (
        !isset($_POST['sd_servico_nonce'])
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sd_servico_nonce'])), 'sd_servico')
        || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        || !current_user_can('edit_post', $post_id)
    ) {
        return;
    }

    $category = sanitize_key(wp_unslash($_POST['sd_category'] ?? ''));
    update_post_meta($post_id, '_sd_price', sanitize_text_field(wp_unslash($_POST['sd_price'] ?? '')));
    update_post_meta($post_id, '_sd_category', isset(sd_service_categories()[$category]) ? $category : 'luzes');
    update_post_meta($post_id, '_sd_home', empty($_POST['sd_home']) ? '' : '1');

    // A descrição fica no resumo do post (sem disparar save_post de novo)
    remove_all_actions('save_post_sd_servico');
    wp_update_post([
        'ID'           => $post_id,
        'post_excerpt' => sanitize_textarea_field(wp_unslash($_POST['sd_description'] ?? '')),
    ]);
});

/* -------------------------------------------------------------------------
 * Colunas da lista no painel (foto, categoria, preço, Home)
 * ---------------------------------------------------------------------- */
foreach (['sd_servico', 'sd_resultado'] as $type) {
    add_filter("manage_{$type}_posts_columns", function (array $columns) use ($type) {
        $new = ['cb' => $columns['cb'], 'sd_photo' => 'Foto', 'title' => $columns['title']];
        if ($type === 'sd_servico') {
            $new += ['sd_category' => 'Categoria', 'sd_price' => 'Preço', 'sd_home' => 'Home'];
        }
        return $new + ['menu_order' => 'Ordem'];
    });

    add_action("manage_{$type}_posts_custom_column", function (string $column, int $post_id) {
        switch ($column) {
            case 'sd_photo':
                echo has_post_thumbnail($post_id)
                    ? get_the_post_thumbnail($post_id, [60, 60], ['style' => 'width:60px;height:60px;object-fit:cover;border-radius:4px'])
                    : '<span style="color:#b32d2e">Sem foto</span>';
                break;
            case 'sd_category':
                echo esc_html(sd_service_categories()[get_post_meta($post_id, '_sd_category', true)] ?? '—');
                break;
            case 'sd_price':
                echo esc_html(get_post_meta($post_id, '_sd_price', true) ?: '—');
                break;
            case 'sd_home':
                echo get_post_meta($post_id, '_sd_home', true) ? '✓' : '';
                break;
            case 'menu_order':
                echo (int) get_post_field('menu_order', $post_id);
                break;
        }
    }, 10, 2);
}

// Lista do painel na ordem do site
add_action('pre_get_posts', function (WP_Query $q) {
    if (is_admin() && $q->is_main_query() && in_array($q->get('post_type'), ['sd_servico', 'sd_resultado'], true) && !$q->get('orderby')) {
        $q->set('orderby', ['menu_order' => 'ASC', 'date' => 'ASC']);
    }
});

/* -------------------------------------------------------------------------
 * Leitura no site
 * ---------------------------------------------------------------------- */

/** Serviços publicados no painel (ou a lista inicial, se ainda não houver nenhum). */
function sd_services(): array {
    $posts = get_posts([
        'post_type'   => 'sd_servico',
        'post_status' => 'publish',
        'numberposts' => -1,
        'orderby'     => ['menu_order' => 'ASC', 'date' => 'ASC'],
    ]);

    if (!$posts) {
        return sd_default_services();
    }

    return array_map(fn(WP_Post $p) => [
        'category'    => get_post_meta($p->ID, '_sd_category', true) ?: 'luzes',
        'title'       => get_the_title($p),
        'description' => $p->post_excerpt,
        'price'       => get_post_meta($p->ID, '_sd_price', true),
        'home'        => (bool) get_post_meta($p->ID, '_sd_home', true),
        'image_id'    => (int) get_post_thumbnail_id($p),
    ], $posts);
}

/** Resultados para a Home: [title, image_id]. */
function sd_results(int $limit = 4): array {
    $posts = get_posts([
        'post_type'   => 'sd_resultado',
        'post_status' => 'publish',
        'numberposts' => $limit,
        'orderby'     => ['menu_order' => 'ASC', 'date' => 'DESC'],
    ]);

    if (!$posts) {
        return array_map(fn($t) => ['title' => $t, 'image_id' => 0], ['Moreno iluminado', 'Loiro global', 'Ruivo', 'Mechas']);
    }

    return array_map(fn(WP_Post $p) => [
        'title'    => get_the_title($p),
        'image_id' => (int) get_post_thumbnail_id($p),
    ], $posts);
}

/* -------------------------------------------------------------------------
 * Tabela de preços: cria e atualiza os serviços do painel
 *
 * Roda uma vez por versão, na primeira visita de quem edita o site (no local e
 * no site do ar). Para aplicar uma tabela nova: altere sd_default_services()
 * em inc/data.php e aumente SD_SERVICES_VERSION.
 * ---------------------------------------------------------------------- */
const SD_SERVICES_VERSION = 2;

/**
 * Atualiza título, preço, categoria e ordem; cria os que faltam.
 * Mantém foto, "Mostrar na Home" e descrições escritas no painel.
 * Serviços do painel que não estão na tabela ficam como estão, no fim da lista.
 */
function sd_sync_services(): void {
    $posts = get_posts(['post_type' => 'sd_servico', 'post_status' => 'any', 'numberposts' => -1]);
    $by_slug = [];
    foreach ($posts as $post) {
        $by_slug[sanitize_title($post->post_title)] = $post;
    }

    // Descrições antigas do tema que podem ser trocadas pelas novas
    $old_descriptions = ['Tratamento TRUSS para devolver maciez e brilho após a química.'];
    $synced = [];

    foreach (sd_default_services() as $i => $service) {
        $post = null;
        foreach (array_merge([$service['title']], $service['aliases'] ?? []) as $title) {
            $slug = sanitize_title($title);
            if (isset($by_slug[$slug]) && !isset($synced[$by_slug[$slug]->ID])) {
                $post = $by_slug[$slug];
                break;
            }
        }

        if ($post) {
            $synced[$post->ID] = true;
            $data = ['ID' => $post->ID, 'post_title' => $service['title'], 'menu_order' => $i + 1];
            if ($post->post_excerpt === '' || in_array($post->post_excerpt, $old_descriptions, true)) {
                $data['post_excerpt'] = $service['description'];
            }
            wp_update_post($data);
            update_post_meta($post->ID, '_sd_price', $service['price']);
            update_post_meta($post->ID, '_sd_category', $service['category']);
            continue;
        }

        wp_insert_post([
            'post_type'    => 'sd_servico',
            'post_status'  => 'publish',
            'post_title'   => $service['title'],
            'post_excerpt' => $service['description'],
            'menu_order'   => $i + 1,
            'meta_input'   => [
                '_sd_price'    => $service['price'],
                '_sd_category' => $service['category'],
                '_sd_home'     => empty($service['home']) ? '' : '1',
            ],
        ]);
    }

    // Os que não estão na tabela vão para o fim
    $order = count(sd_default_services());
    foreach ($posts as $post) {
        if (!isset($synced[$post->ID])) {
            wp_update_post(['ID' => $post->ID, 'menu_order' => ++$order]);
        }
    }
}

add_action('init', function () {
    if (!current_user_can('edit_posts')) {
        return;
    }

    if ((int) get_option('sd_services_version') < SD_SERVICES_VERSION) {
        update_option('sd_services_version', SD_SERVICES_VERSION);
        sd_sync_services();
    }

    // Resultados de exemplo, só na primeira vez
    if (get_option('sd_content_seeded')) {
        return;
    }
    update_option('sd_content_seeded', 1);

    if (!get_posts(['post_type' => 'sd_resultado', 'post_status' => 'any', 'numberposts' => 1])) {
        foreach (['Moreno iluminado', 'Loiro global', 'Ruivo', 'Mechas'] as $i => $title) {
            wp_insert_post([
                'post_type'   => 'sd_resultado',
                'post_status' => 'publish',
                'post_title'  => $title,
                'menu_order'  => $i + 1,
            ]);
        }
    }
}, 20);
