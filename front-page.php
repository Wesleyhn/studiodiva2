<?php
/**
 * Home (design/01 — Home.png)
 *
 * Os textos fixos estão nos arrays abaixo para facilitar a edição.
 * TODO: tornar editável pelo painel (ACF ou blocos) quando o conteúdo estabilizar.
 */
get_header();

$diferenciais = [
    ['Especialistas em luzes', 'Mechas, iluminado, loiro global e ruivos.'],
    ['Avaliação do fio', 'Diagnóstico antes de qualquer química.'],
    ['Linha TRUSS', 'Produtos profissionais no salão e em casa.'],
    ['Atendimento um a um', 'Sem pressa e sem encaixe de horário.'],
];

$servicos = array_slice(array_filter(sd_services(), fn($s) => !empty($s['home'])), 0, 3);

$resultados = sd_results(4);

$passos = [
    ['Escolha o serviço', 'Veja as técnicas e os valores iniciais aqui no site.'],
    ['Fale com a gente no WhatsApp', 'Envie uma foto do seu cabelo para uma pré-avaliação.'],
    ['Garanta o horário', 'Para luzes, um sinal de R$ 125 confirma a reserva e é abatido no dia.'],
];

$depoimentos = [
    ['quote' => 'Saí do salão com o loiro que sempre quis. A Diva entendeu exatamente o tom e o cabelo continua macio.', 'name' => 'Juliana M.', 'service' => 'Loiro global'],
    ['quote' => 'Meu moreno iluminado ficou natural, do jeito que eu pedi. Atendimento com calma e muito cuidado.', 'name' => 'Camila R.', 'service' => 'Moreno iluminado'],
    ['quote' => 'Finalmente um ruivo que não desbota em duas semanas. Já marquei a manutenção.', 'name' => 'Patrícia S.', 'service' => 'Ruivo'],
];

$produtos = function_exists('wc_get_products')
    ? wc_get_products(['limit' => 4, 'status' => 'publish', 'orderby' => 'popularity', 'stock_status' => 'instock'])
    : [];
?>

<!-- Hero -->
<section class="container-site grid items-center gap-12 py-12 lg:grid-cols-2 lg:gap-16 lg:py-16 xl:grid-cols-[1fr_560px] text-balance">
  <div>
    <p class="eyebrow">Salão em São Bernardo do Campo</p>
    <h1 class="mt-6 font-display text-[44px] leading-13 font-light md:text-display-l xl:text-display-xl">
      Loiro, ruivo e moreno iluminado com assinatura Diva
    </h1>
    <p class="mt-6 max-w-xl text-body-l text-text-secondary">
      Cor personalizada a partir da avaliação do seu fio, com atendimento exclusivo e hora marcada.
      Você sai com o tom que pediu e o cabelo saudável.
    </p>
    <div class="mt-8 flex flex-wrap gap-3">
      <a href="<?php echo esc_url(sd_booking_url()); ?>" class="btn btn-primary btn-lg">Agendar horário</a>
      <a href="<?php echo esc_url(sd_page_url('servicos')); ?>" class="btn btn-outline btn-lg">Ver serviços</a>
    </div>
    <p class="mt-6 text-body-s text-text-muted">Atendimento exclusivo · Hora marcada · Linha profissional TRUSS</p>
  </div>

  <?php
  // Foto do topo = imagem destacada da página definida como inicial (Configurações → Leitura)
  $hero_image = get_post_thumbnail_id((int) get_option('page_on_front'));
  if ($hero_image) :
      echo wp_get_attachment_image($hero_image, 'full', false, [
          'class'         => 'aspect-[560/640] w-full rounded-md object-cover',
          'sizes'         => '(min-width: 1280px) 560px, (min-width: 1024px) 50vw, 100vw',
          'loading'       => 'eager',
          'fetchpriority' => 'high',
      ]);
  else :
      sd_placeholder('Foto: cliente com moreno iluminado (retrato vertical)', 'aspect-[560/640] w-full rounded-md');
  endif;
  ?>
</section>

<!-- Diferenciais -->
<section class="bg-inverse text-text-inverse" aria-label="Diferenciais">
  <ul class="container-site grid gap-8 py-8 sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ($diferenciais as [$titulo, $texto]) : ?>
      <li>
        <p class="font-display text-h3 font-normal text-brand-accent"><?php echo esc_html($titulo); ?></p>
        <p class="mt-1 text-body-s text-text-inverse/90"><?php echo esc_html($texto); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- Serviços -->
<section class="section">
  <div class="container-site">
    <?php get_template_part('template-parts/section-header', null, [
        'eyebrow' => 'Nossos serviços',
        'title'   => 'Cor sob medida para o seu cabelo',
        'lead'    => 'Cada técnica começa com uma avaliação do fio, para chegar ao tom certo sem abrir mão da saúde do cabelo.',
        'align'   => 'center',
    ]); ?>

    <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($servicos as $servico) : ?>
        <?php get_template_part('template-parts/service-card', null, sd_service_card_args($servico)); ?>
      <?php endforeach; ?>
    </div>

    <p class="mt-12 text-center">
      <a href="<?php echo esc_url(sd_page_url('servicos')); ?>" class="btn btn-ghost">Ver todos os serviços</a>
    </p>
  </div>
</section>

<!-- Resultados -->
<section class="section bg-subtle">
  <div class="container-site">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <?php get_template_part('template-parts/section-header', null, [
          'eyebrow' => 'Resultados reais',
          'title'   => 'Resultados de clientes que passaram pelo salão',
      ]); ?>
      <a href="<?php echo esc_url(sd_instagram_url()); ?>" class="btn btn-outline shrink-0 self-start md:self-auto" target="_blank" rel="noopener">Ver mais no Instagram</a>
    </div>

    <div class="mt-12 grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-6">
      <?php foreach ($resultados as $resultado) : ?>
        <figure>
          <?php if ($resultado['image_id']) : ?>
            <?php
            $alt = get_post_meta($resultado['image_id'], '_wp_attachment_image_alt', true) ?: 'Antes e depois — ' . $resultado['title'];
            echo wp_get_attachment_image($resultado['image_id'], 'large', false, [
                'class' => 'aspect-[294/368] w-full rounded-md object-cover',
                'sizes' => '(min-width: 1024px) 25vw, 50vw',
                'alt'   => $alt,
            ]);
            ?>
          <?php else : ?>
            <?php sd_placeholder('Antes e depois — ' . $resultado['title'], 'aspect-[294/368] w-full rounded-md'); ?>
          <?php endif; ?>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($produtos) : ?>
<!-- Loja -->
<section class="section">
  <div class="container-site">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <?php get_template_part('template-parts/section-header', null, [
          'eyebrow' => 'Loja',
          'title'   => 'Cuidado de salão em casa',
          'lead'    => 'Kits TRUSS indicados para manter o tom e a hidratação entre as visitas.',
      ]); ?>
      <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-outline shrink-0 self-start md:self-auto">Ver loja</a>
    </div>

    <div class="mt-12 grid grid-cols-2 gap-x-4 gap-y-10 lg:grid-cols-4 lg:gap-x-6">
      <?php foreach ($produtos as $produto) : ?>
        <?php get_template_part('template-parts/product-card', null, ['product' => $produto]); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Como agendar -->
<section class="section bg-surface">
  <div class="container-site">
    <?php get_template_part('template-parts/section-header', null, [
        'eyebrow' => 'Como agendar',
        'title'   => 'Seu horário em três passos',
        'align'   => 'center',
    ]); ?>

    <ol class="mt-12 grid gap-10 md:grid-cols-3 md:gap-8">
      <?php foreach ($passos as $i => [$titulo, $texto]) : ?>
        <li>
          <span class="font-display text-[48px] leading-none text-brand-accent"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
          <h3 class="mt-6 font-display text-h3 font-medium"><?php echo esc_html($titulo); ?></h3>
          <p class="mt-3 text-body-s text-text-secondary"><?php echo esc_html($texto); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- Depoimentos -->
<section class="section">
  <div class="container-site">
    <?php get_template_part('template-parts/section-header', null, [
        'eyebrow' => 'Depoimentos',
        'title'   => 'Quem é diva, recomenda',
        'align'   => 'center',
    ]); ?>

    <div class="mt-12 grid items-start gap-6 md:grid-cols-3">
      <?php foreach ($depoimentos as $depoimento) : ?>
        <?php get_template_part('template-parts/testimonial', null, $depoimento); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA final -->
<?php get_template_part('template-parts/cta-final'); ?>

<?php
get_footer();
