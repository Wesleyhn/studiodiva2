<?php
/**
 * Conteúdo fixo do site (serviços, FAQ).
 * Fonte única usada pela Home e pela página Serviços.
 * TODO: tornar editável pelo painel (ACF ou post type) quando o conteúdo estabilizar.
 */

/** Valor do sinal de reserva para serviços de luzes. */
const SD_DEPOSIT = 125;

/** Categorias de serviço: chave => rótulo. */
function sd_service_categories(): array {
    return [
        'luzes'       => 'Luzes',
        'coloracao'   => 'Coloração',
        'tratamentos' => 'Tratamentos',
        'progressiva' => 'Progressiva',
    ];
}

/**
 * Serviços iniciais. Desde que os serviços passaram a ser editados no painel
 * (Serviços, em inc/content-types.php), esta lista só é usada para criar os
 * itens na primeira vez e como reserva se nenhum serviço estiver publicado.
 */
function sd_default_services(): array {
    return [
        [
            'category'    => 'luzes',
            'title'       => 'Moreno iluminado',
            'description' => 'Mechas suaves que iluminam o castanho natural, com tonalização e brilho.',
            'price'       => 'A partir de R$ 350',
            'home'        => true,
        ],
        [
            'category'    => 'luzes',
            'title'       => 'Mechas',
            'description' => 'Mechas finas ou marcadas, do loiro mel ao platinado, com matização.',
            'price'       => 'A partir de R$ 420',
        ],
        [
            'category'    => 'luzes',
            'title'       => 'Loiro global',
            'description' => 'Clareamento completo com proteção de fibra e matização do tom desejado.',
            'price'       => 'A partir de R$ 480',
            'home'        => true,
        ],
        [
            'category'    => 'coloracao',
            'title'       => 'Ruivos',
            'description' => 'Do acobreado ao vermelho intenso, com fixação de pigmento e brilho.',
            'price'       => 'Sob avaliação',
            'home'        => true,
        ],
        [
            'category'    => 'coloracao',
            'title'       => 'Coloração',
            'description' => 'Cobertura de brancos e mudança de tom com coloração profissional.',
            'price'       => 'Sob avaliação',
        ],
        [
            'category'    => 'tratamentos',
            'title'       => 'Hidratação TRUSS',
            'description' => 'Tratamento TRUSS para devolver maciez e brilho após a química.',
            'price'       => 'Sob avaliação',
        ],
    ];
}

/**
 * Grupos exibidos na página Serviços.
 */
function sd_service_groups(): array {
    return [
        [
            'eyebrow'    => 'Luzes',
            'title'      => 'Mechas e iluminados',
            'lead'       => 'Serviços de luzes exigem sinal de R$ ' . SD_DEPOSIT . ' para reservar o horário.',
            'categories' => ['luzes'],
        ],
        [
            'eyebrow'    => 'Coloração e tratamentos',
            'title'      => 'Cor, ruivos e reconstrução',
            'lead'       => '',
            'categories' => ['coloracao', 'tratamentos', 'progressiva'],
        ],
    ];
}

/** Perguntas frequentes da página Serviços. TODO: confirmar as respostas com o salão. */
function sd_faq(): array {
    return [
        [
            'question' => 'Preciso pagar sinal para agendar?',
            'answer'   => 'Para serviços de luzes, sim: um sinal de R$ ' . SD_DEPOSIT . ' via Pix ou link de cartão garante o horário e é abatido do valor final.',
        ],
        [
            'question' => 'Como sei o valor exato do meu serviço?',
            'answer'   => 'O orçamento final depende do comprimento, do volume e do histórico químico do cabelo. Envie uma foto pelo WhatsApp para uma pré-avaliação.',
        ],
        [
            'question' => 'Quanto tempo dura uma sessão de luzes?',
            'answer'   => 'Depende da técnica, do comprimento e do volume do cabelo. Informamos a duração estimada na pré-avaliação pelo WhatsApp.',
        ],
        [
            'question' => 'Posso fazer luzes em cabelo com química?',
            'answer'   => 'Na maioria dos casos, sim. Toda técnica começa com uma avaliação do fio para definir o que é seguro para o seu cabelo.',
        ],
    ];
}

/** Monta os args do Service Card a partir de um serviço. */
function sd_service_card_args(array $service): array {
    return [
        'category_key' => $service['category'],
        'category'     => sd_service_categories()[$service['category']] ?? '',
        'title'        => $service['title'],
        'description'  => $service['description'],
        'price'        => $service['price'],
        'image_id'     => $service['image_id'] ?? 0,
        'url'          => sd_booking_url($service['title']),
    ];
}
