<?php
/**
 * Sobre e contato (design/09 — Sobre e contato.png)
 * Usado pela página com slug "sobre".
 *
 * A foto do retrato é a imagem destacada da página. O texto da história
 * pode ser trocado escrevendo no editor da página (se houver conteúdo, ele
 * substitui o texto padrão abaixo).
 */
get_header();
the_post();

$contact = sd_contact();
$status  = sanitize_key($_GET['contato'] ?? ''); // phpcs:ignore WordPress.Security.NonceVerification
$story   = trim(get_the_content());

$features = [
    ['Diagnóstico antes da cor', 'Toda química começa pela avaliação do histórico e da saúde do fio.'],
    ['Um atendimento por vez', 'Sem encaixes: o horário é seu, do início ao fim.'],
    ['Produtos profissionais', 'Linha TRUSS no salão e em casa, para o resultado durar.'],
];

$info = [
    ['WhatsApp', $contact['whatsapp_label'], sd_whatsapp_url()],
    ['Instagram', '@' . $contact['instagram'], sd_instagram_url()],
    ['Endereço', $contact['address'] ? $contact['address'] . ' — ' . $contact['city'] : $contact['city'], ''],
    ['Horário', $contact['hours'], ''],
];
?>

<!-- Sobre -->
<section class="container-site grid items-center gap-10 py-12 lg:grid-cols-[560px_1fr] lg:gap-16 lg:py-16">
  <div class="overflow-hidden rounded-md">
    <?php if (has_post_thumbnail()) : ?>
      <?php the_post_thumbnail('large', ['class' => 'aspect-[7/8] w-full object-cover']); ?>
    <?php else : ?>
      <?php sd_placeholder('Foto: Diva no salão (retrato)', 'aspect-[7/8] w-full rounded-md'); ?>
    <?php endif; ?>
  </div>

  <div class="text-balance">
    <p class="eyebrow">Sobre o Studio Diva</p>
    <h1 class="mt-4 font-display text-h1 font-normal md:text-[44px] md:leading-13">Um salão de família, feito para quem quer ser atendida com tempo</h1>
    <div class="mt-6 grid gap-4 text-body-l text-text-secondary">
      <?php if ($story) : ?>
        <?php the_content(); ?>
      <?php else : ?>
        <p>O Studio Diva nasceu do trabalho da Diva com cor e luzes. Hoje, ao lado da Rayssa, atende cada cliente com hora marcada, do diagnóstico do fio à finalização.</p>
      <?php endif; ?>
    </div>
    <p class="mt-6 font-display text-accent italic">Seja uma diva todos os dias</p>
  </div>
</section>

<!-- Diferenciais -->
<section class="bg-subtle">
  <ul class="container-site grid gap-8 py-12 md:grid-cols-3 md:gap-12 lg:py-14">
    <?php foreach ($features as [$title, $text]) : ?>
      <li>
        <h2 class="font-display text-h3 font-medium"><?php echo esc_html($title); ?></h2>
        <p class="mt-2 text-body-m text-text-secondary"><?php echo esc_html($text); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- Contato -->
<section id="contato" class="container-site scroll-mt-24 py-16 lg:py-20">
  <?php get_template_part('template-parts/section-header', null, [
      'eyebrow' => 'Contato',
      'title'   => 'Fale com o Studio Diva',
      'align'   => 'left',
  ]); ?>

  <div class="mt-10 grid items-start gap-10 lg:grid-cols-2 lg:gap-12">
    <div>
      <dl class="grid gap-6">
        <?php foreach ($info as [$label, $value, $url]) : ?>
          <div>
            <dt class="text-label-s uppercase text-text-muted"><?php echo esc_html($label); ?></dt>
            <dd class="mt-1 text-body-l">
              <?php if ($url) : ?>
                <a href="<?php echo esc_url($url); ?>" class="hover:text-text-accent" target="_blank" rel="noopener"><?php echo esc_html($value); ?></a>
              <?php else : ?>
                <?php echo esc_html($value); ?>
              <?php endif; ?>
            </dd>
          </div>
        <?php endforeach; ?>
      </dl>

      <div class="mt-8 overflow-hidden rounded-md">
        <?php if ($contact['address']) : ?>
          <iframe
            title="Mapa: como chegar ao Studio Diva"
            src="<?php echo esc_url('https://www.google.com/maps?output=embed&q=' . rawurlencode($contact['address'] . ', ' . $contact['city'])); ?>"
            class="aspect-4/3 w-full border-0"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          ></iframe>
        <?php else : ?>
          <?php sd_placeholder('Mapa (Google Maps)', 'aspect-[4/3] w-full rounded-md bg-subtle'); ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="sd-card">
      <h2 class="sd-card-title">Envie uma mensagem</h2>

      <?php if ($status === 'enviado') : ?>
        <p class="woocommerce-message mb-6" role="status">Mensagem enviada! Respondemos pelo WhatsApp em breve.</p>
      <?php elseif ($status === 'erro') : ?>
        <p class="woocommerce-error mb-6" role="alert">Não foi possível enviar. Confira nome e WhatsApp, ou fale direto pelo <a class="underline" href="<?php echo esc_url(sd_whatsapp_url()); ?>">WhatsApp</a>.</p>
      <?php endif; ?>

      <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="sd-form grid gap-5">
        <input type="hidden" name="action" value="sd_contact" />
        <?php wp_nonce_field('sd_contact', 'sd_contact_nonce'); ?>
        <!-- Campo-armadilha para robôs: pessoas não veem -->
        <p class="sr-only" aria-hidden="true"><label>Site <input type="text" name="sd_site" tabindex="-1" autocomplete="off" /></label></p>

        <p class="form-row">
          <label for="sd_name">Nome</label>
          <input type="text" class="input-text" id="sd_name" name="sd_name" placeholder="Como você se chama?" autocomplete="name" required />
        </p>
        <p class="form-row">
          <label for="billing_phone">WhatsApp</label>
          <input type="tel" class="input-text" id="billing_phone" name="sd_phone" placeholder="(11) 90000-0000" autocomplete="tel" required />
        </p>
        <p class="form-row">
          <label for="sd_service">Serviço de interesse</label>
          <input type="text" class="input-text" id="sd_service" name="sd_service" placeholder="Ex.: moreno iluminado" />
        </p>
        <p class="form-row">
          <label for="sd_message">Mensagem</label>
          <textarea class="input-text" id="sd_message" name="sd_message" rows="4" placeholder="Conte sobre seu cabelo e o tom que deseja"></textarea>
        </p>
        <button type="submit" class="btn btn-primary btn-lg w-full">Enviar mensagem</button>
      </form>
    </div>
  </div>
</section>

<!-- Atendimentos em BH -->
<section class="container-site pb-16 lg:pb-20">
  <div class="flex flex-col gap-6 rounded-md bg-inverse p-8 text-text-inverse md:flex-row md:items-center md:justify-between lg:px-12 lg:py-14">
    <div>
      <h2 class="font-display text-h2 font-normal">Atendimentos em Belo Horizonte</h2>
      <p class="mt-2 text-body-m text-text-inverse/85">Periodicamente levamos a agenda para BH. Entre na lista para saber as próximas datas.</p>
    </div>
    <a href="<?php echo esc_url(sd_whatsapp_url('Olá! Quero ser avisada das próximas datas de atendimento em Belo Horizonte.')); ?>" class="btn btn-accent btn-lg shrink-0 self-start md:self-auto" target="_blank" rel="noopener">Quero ser avisada</a>
  </div>
</section>

<?php
get_footer();
