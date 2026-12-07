<?php
/**
 * Página Serviços (design/02 — Serviços.png)
 * Aplicado automaticamente à página com slug "servicos".
 */
get_header();

$services   = sd_services();
$categories = sd_service_categories();

// Filtros: só as categorias que têm algum serviço
$used    = array_unique(array_column($services, 'category'));
$filters = [];
foreach ($categories as $key => $label) {
    if (in_array($key, $used, true)) {
        $filters[] = ['key' => $key, 'label' => $label];
    }
}

// HTML exibido antes do React carregar (mesma aparência, evita salto de layout)
$filters_fallback = '<div class="flex flex-wrap gap-2"><span class="btn btn-primary">Todos</span>';
foreach ($filters as $filter) {
    $filters_fallback .= '<span class="btn btn-outline">' . esc_html($filter['label']) . '</span>';
}
$filters_fallback .= '</div>';

get_template_part('template-parts/page-hero', null, [
    'title' => 'Serviços',
    'lead'  => 'Técnicas de cor e tratamento com produtos profissionais. Valores iniciais: o orçamento final depende do comprimento, volume e histórico químico do cabelo.',
]);
?>

<!-- Filtros -->
<div class="container-site pt-6">
  <?php sd_island('servicefilter', ['filters' => $filters, 'target' => '#servicos-lista'], $filters_fallback); ?>
</div>

<!-- Grupos de serviços -->
<div id="servicos-lista">
  <?php foreach (sd_service_groups() as $group) : ?>
    <?php
    $items = array_filter($services, fn($s) => in_array($s['category'], $group['categories'], true));
    if (!$items) {
        continue;
    }
    ?>
    <section class="section pb-0 lg:pb-0" data-service-group>
      <div class="container-site">
        <?php get_template_part('template-parts/section-header', null, [
            'eyebrow' => $group['eyebrow'],
            'title'   => $group['title'],
            'lead'    => $group['lead'],
        ]); ?>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <?php foreach ($items as $service) : ?>
            <?php get_template_part('template-parts/service-card', null, sd_service_card_args($service)); ?>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endforeach; ?>
</div>

<!-- Política de sinal -->
<section class="container-site py-16 lg:py-20">
  <div class="flex flex-col gap-6 rounded-md border border-border-default bg-surface p-8 lg:flex-row lg:items-center lg:justify-between lg:gap-16">
    <div>
      <h2 class="font-display text-h3 font-medium">Como funciona o sinal de reserva</h2>
      <p class="mt-2 text-body-m text-text-secondary">
        Para serviços de luzes, o horário é confirmado com um sinal de R$ <?php echo esc_html(SD_DEPOSIT); ?> via Pix ou link de cartão.
        O valor é abatido no dia do atendimento. Reagendamentos com 48 h de antecedência mantêm o sinal;
        emergências de saúde são tratadas caso a caso.
      </p>
    </div>
    <a href="<?php echo esc_url(sd_booking_url()); ?>" class="btn btn-primary shrink-0 self-start lg:self-auto">
      Agendar horário
    </a>
  </div>
</section>

<!-- FAQ -->
<section class="section bg-subtle">
  <div class="container-site">
    <?php get_template_part('template-parts/section-header', null, [
        'eyebrow' => 'Dúvidas',
        'title'   => 'Perguntas frequentes',
        'align'   => 'center',
    ]); ?>

    <div class="mx-auto mt-12 max-w-[720px]">
      <?php get_template_part('template-parts/faq', null, ['items' => sd_faq()]); ?>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/cta-final'); ?>

<?php
get_footer();
