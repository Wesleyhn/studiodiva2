<?php
/**
 * Agendamento: todos os botões "Agendar" levam à página /agendar/, que coleta
 * os dados e envia a cliente para o WhatsApp do salão com a mensagem pronta.
 *
 * Não grava nada no site: o formulário é enviado para admin-post.php, que monta
 * o texto e redireciona para wa.me (funciona também sem JavaScript).
 */

const SD_BOOKING_SLUG = 'agendar';

/** Link da página de agendamento, opcionalmente com o serviço já escolhido. */
function sd_booking_url(string $service = ''): string {
    $url = sd_page_url(SD_BOOKING_SLUG);
    return $service ? add_query_arg('servico', sanitize_title($service), $url) : $url;
}

/** Opções do campo "Serviço": [slug => título], agrupadas por categoria. */
function sd_booking_service_options(): array {
    $groups = [];
    foreach (sd_services() as $service) {
        $label = sd_service_categories()[$service['category']] ?? 'Outros';
        $groups[$label][sanitize_title($service['title'])] = $service['title'];
    }
    $groups['Outros']['avaliacao'] = 'Ainda não sei — quero uma avaliação';
    return $groups;
}

function sd_booking_days(): array {
    return ['terca' => 'Terça', 'quarta' => 'Quarta', 'quinta' => 'Quinta', 'sexta' => 'Sexta', 'sabado' => 'Sábado'];
}

function sd_booking_periods(): array {
    return ['manha' => 'Manhã', 'tarde' => 'Tarde', 'tanto-faz' => 'Tanto faz'];
}

/** Monta a mensagem do WhatsApp a partir dos dados do formulário. */
function sd_booking_message(array $data): string {
    $services = array_merge(...array_values(sd_booking_service_options()));
    $pick     = fn(array $options, $keys) => implode(', ', array_intersect_key($options, array_flip((array) $keys)));

    $lines = [
        'Olá! Quero agendar um horário pelo site.',
        '',
        '*Nome:* ' . $data['name'],
        '*WhatsApp:* ' . $data['phone'],
        '*Serviço:* ' . ($services[$data['service']] ?? $data['service']),
    ];
    if ($days = $pick(sd_booking_days(), $data['days'])) {
        $lines[] = '*Dias de preferência:* ' . $days;
    }
    if ($period = $pick(sd_booking_periods(), $data['period'])) {
        $lines[] = '*Período:* ' . $period;
    }
    if ($data['first'] !== '') {
        $lines[] = '*Primeira vez no salão:* ' . ($data['first'] === 'sim' ? 'Sim' : 'Não');
    }
    if ($data['history'] !== '') {
        $lines[] = '*Histórico do cabelo:* ' . $data['history'];
    }
    if ($data['notes'] !== '') {
        $lines[] = '*Observações:* ' . $data['notes'];
    }

    return implode("\n", $lines);
}

function sd_handle_booking_form(): void {
    // phpcs:disable WordPress.Security.NonceVerification -- sem nonce de propósito: nada é gravado e páginas em cache não quebram o envio
    $text = fn(string $key) => sanitize_text_field(wp_unslash($_POST[$key] ?? ''));
    $data = [
        'name'    => $text('sd_name'),
        'phone'   => $text('sd_phone'),
        'service' => sanitize_title(wp_unslash($_POST['sd_service'] ?? '')),
        'days'    => array_map('sanitize_key', (array) wp_unslash($_POST['sd_days'] ?? [])),
        'period'  => sanitize_key(wp_unslash($_POST['sd_period'] ?? '')),
        'first'   => sanitize_key(wp_unslash($_POST['sd_first'] ?? '')),
        'history' => sanitize_textarea_field(wp_unslash($_POST['sd_history'] ?? '')),
        'notes'   => sanitize_textarea_field(wp_unslash($_POST['sd_notes'] ?? '')),
    ];
    // phpcs:enable

    if ($data['name'] === '' || strlen(preg_replace('/\D/', '', $data['phone'])) < 10 || $data['service'] === '') {
        wp_safe_redirect(add_query_arg(['erro' => 1, 'servico' => $data['service']], sd_booking_url()) . '#agendar');
        exit;
    }

    // Redireciona direto pelo cabeçalho: o wp_redirect remove os %0A da URL (proteção contra
    // quebra de cabeçalho) e a mensagem perderia as quebras de linha. Aqui é seguro: o destino
    // é fixo (wa.me) e o texto sai inteiro do rawurlencode, sem \r ou \n crus.
    nocache_headers();
    header('Location: ' . sd_whatsapp_url(sd_booking_message($data)), true, 303);
    exit;
}
add_action('admin_post_sd_booking', 'sd_handle_booking_form');
add_action('admin_post_nopriv_sd_booking', 'sd_handle_booking_form');
