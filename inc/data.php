<?php
/**
 * Conteúdo fixo do site (serviços, FAQ).
 * Fonte única usada pela Home e pela página Serviços.
 */

/** Valor do sinal de reserva para serviços de luzes. */
const SD_DEPOSIT = 125;

/** Categorias de serviço: chave => rótulo (na ordem da tabela de preços). */
function sd_service_categories(): array {
    return [
        'luzes'       => 'Luzes',
        'coloracao'   => 'Coloração',
        'tratamentos' => 'Tratamentos',
        'pacotes'     => 'Pacotes',
        'alisamentos' => 'Alisamentos',
        'basicos'     => 'Corte e escova',
    ];
}

/**
 * Tabela de preços do salão. Os serviços são editados no painel (Serviços, em
 * inc/content-types.php); esta lista cria e atualiza os itens pelo
 * sd_sync_services() e serve de reserva se nenhum serviço estiver publicado.
 *
 * 'aliases': títulos antigos do mesmo serviço, para renomear em vez de duplicar.
 */
function sd_default_services(): array {
    $from = fn(int $value) => 'A partir de R$' . "\u{00A0}" . $value; // espaço que não quebra entre R$ e o valor

    return [
        // Luzes
        ['category' => 'luzes', 'title' => 'Morena iluminada', 'aliases' => ['Moreno iluminado'], 'price' => $from(350), 'home' => true,
         'description' => 'Mechas suaves que iluminam o castanho natural, com tonalização e brilho.'],
        ['category' => 'luzes', 'title' => 'Luzes', 'aliases' => ['Mechas'], 'price' => $from(380),
         'description' => 'Mechas finas ou marcadas, do loiro mel ao platinado, com matização.'],
        ['category' => 'luzes', 'title' => 'Loiro de tinta', 'aliases' => ['Loiro global'], 'price' => $from(560), 'home' => true,
         'description' => 'Clareamento completo com proteção de fibra e matização do tom desejado.'],

        // Coloração
        ['category' => 'coloracao', 'title' => 'Ruivos', 'price' => $from(560), 'home' => true,
         'description' => 'Do acobreado ao vermelho intenso, com fixação de pigmento e brilho.'],
        ['category' => 'coloracao', 'title' => 'Coloração', 'price' => $from(180),
         'description' => 'Cobertura de brancos e mudança de tom com coloração profissional.'],
        ['category' => 'coloracao', 'title' => 'Coloração raiz', 'price' => $from(140),
         'description' => 'Retoque da raiz para cobrir os brancos e manter a cor uniforme.'],
        ['category' => 'coloracao', 'title' => 'Tonalização', 'price' => $from(130),
         'description' => 'Ajusta o tom e devolve o brilho, sem clarear os fios.'],

        // Tratamentos
        ['category' => 'tratamentos', 'title' => 'Hidratação', 'aliases' => ['Hidratação TRUSS'], 'price' => $from(95),
         'description' => 'Repõe a água dos fios e devolve maciez e brilho, com produtos TRUSS.'],
        ['category' => 'tratamentos', 'title' => 'Nutrição', 'price' => $from(110),
         'description' => 'Repõe os lipídios do fio para controlar o frizz e as pontas secas.'],
        ['category' => 'tratamentos', 'title' => 'Reconstrução', 'price' => $from(110),
         'description' => 'Repõe a massa do fio em cabelos fragilizados pela química.'],
        ['category' => 'tratamentos', 'title' => 'Cauterização', 'price' => $from(110),
         'description' => 'Sela a cutícula com calor para reduzir a quebra e as pontas duplas.'],
        ['category' => 'tratamentos', 'title' => 'Reparação', 'price' => $from(110),
         'description' => 'Tratamento intensivo para recuperar fios danificados.'],

        // Pacotes
        ['category' => 'pacotes', 'title' => 'Cronograma capilar', 'price' => $from(400),
         'description' => 'Sequência de hidratação, nutrição e reconstrução montada para o seu cabelo.'],
        ['category' => 'pacotes', 'title' => 'Terapia capilar', 'price' => $from(500),
         'description' => 'Acompanhamento completo para recuperar a saúde do fio e do couro cabeludo.'],

        // Alisamentos
        ['category' => 'alisamentos', 'title' => 'Progressiva com formol', 'price' => $from(180),
         'description' => 'Alisamento duradouro com redução de volume e frizz.'],
        ['category' => 'alisamentos', 'title' => 'Progressiva sem formol', 'price' => $from(230),
         'description' => 'Alisamento com ativos sem formol, para reduzir volume e frizz.'],
        ['category' => 'alisamentos', 'title' => 'Botox com formol', 'price' => $from(150),
         'description' => 'Reduz o volume e alinha os fios, com brilho e maciez.'],
        ['category' => 'alisamentos', 'title' => 'Botox sem formol', 'price' => $from(180),
         'description' => 'Reduz o volume e o frizz com ativos sem formol.'],
        ['category' => 'alisamentos', 'title' => 'Selagem', 'price' => $from(150),
         'description' => 'Sela a cutícula para controlar o frizz e alinhar os fios.'],
        ['category' => 'alisamentos', 'title' => 'Alisamento térmico', 'price' => $from(250),
         'description' => 'Alisamento com calor para fios lisos e alinhados.'],

        // Corte e escova
        ['category' => 'basicos', 'title' => 'Corte', 'price' => $from(90),
         'description' => 'Corte pensado para o formato do rosto e para a cor do cabelo.'],
        ['category' => 'basicos', 'title' => 'Escova', 'price' => $from(55),
         'description' => 'Escova modelada, lisa ou com movimento.'],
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
            'eyebrow'    => 'Coloração',
            'title'      => 'Cor, ruivos e tonalização',
            'lead'       => '',
            'categories' => ['coloracao'],
        ],
        [
            'eyebrow'    => 'Tratamentos',
            'title'      => 'Tratamentos e pacotes',
            'lead'       => 'Tratamentos com produtos TRUSS para recuperar o fio antes e depois da química.',
            'categories' => ['tratamentos', 'pacotes'],
        ],
        [
            'eyebrow'    => 'Alisamentos',
            'title'      => 'Progressivas e alisamentos',
            'lead'       => '',
            'categories' => ['alisamentos'],
        ],
        [
            'eyebrow'    => 'Básicos',
            'title'      => 'Corte e escova',
            'lead'       => '',
            'categories' => ['basicos'],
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
