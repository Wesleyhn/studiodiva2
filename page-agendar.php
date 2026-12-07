<?php
/**
 * Agendar horário: usado pela página com slug "agendar".
 * Coleta os dados e abre o WhatsApp do salão com a mensagem pronta (inc/booking.php).
 */
get_header();

$selected = sanitize_title(wp_unslash($_GET['servico'] ?? '')); // phpcs:ignore WordPress.Security.NonceVerification
$error    = !empty($_GET['erro']); // phpcs:ignore WordPress.Security.NonceVerification

// Cliente logada: já preenche nome e WhatsApp
$name  = '';
$phone = '';
if (is_user_logged_in() && function_exists('WC')) {
    $customer = new WC_Customer(get_current_user_id());
    $name     = trim($customer->get_first_name() . ' ' . $customer->get_last_name());
    $phone    = $customer->get_billing_phone();
}

$steps = [
    ['Preencha os dados', 'Conte o serviço e os dias que funcionam para você.'],
    ['Envie pelo WhatsApp', 'A mensagem abre pronta no WhatsApp do salão. É só tocar em enviar.'],
    ['Confirmamos o horário', sprintf('Respondemos com as vagas. Para luzes, o horário é reservado com sinal de R$ %d via Pix.', SD_DEPOSIT)],
];

get_template_part('template-parts/page-hero', null, [
    'title' => 'Agendar horário',
    'lead'  => 'Preencha os dados abaixo e enviamos tudo para o WhatsApp do salão. Atendimento de terça a sábado, somente com hora marcada.',
]);
?>

<section id="agendar" class="container-site grid scroll-mt-24 items-start gap-10 py-12 lg:grid-cols-[1fr_400px] lg:gap-12 lg:py-16">
  <div class="sd-card">
    <h2 class="sd-card-title">Seus dados</h2>

    <?php if ($error) : ?>
      <p class="woocommerce-error mb-6" role="alert">Preencha nome, WhatsApp com DDD e o serviço para continuar.</p>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="sd-form sd-fields">
      <input type="hidden" name="action" value="sd_booking" />

      <p class="form-row form-row-first">
        <label for="sd_name">Nome</label>
        <input type="text" class="input-text" id="sd_name" name="sd_name" value="<?php echo esc_attr($name); ?>" placeholder="Como você se chama?" autocomplete="name" required />
      </p>
      <p class="form-row form-row-last">
        <label for="billing_phone">WhatsApp</label>
        <input type="tel" class="input-text" id="billing_phone" name="sd_phone" value="<?php echo esc_attr($phone); ?>" placeholder="(11) 90000-0000" autocomplete="tel" required />
      </p>

      <p class="form-row">
        <label for="sd_service">Serviço</label>
        <select id="sd_service" name="sd_service" required>
          <option value="" disabled <?php selected($selected, ''); ?>>Escolha o serviço</option>
          <?php foreach (sd_booking_service_options() as $group => $options) : ?>
            <optgroup label="<?php echo esc_attr($group); ?>">
              <?php foreach ($options as $value => $label) : ?>
                <option value="<?php echo esc_attr($value); ?>" <?php selected($selected, $value); ?>><?php echo esc_html($label); ?></option>
              <?php endforeach; ?>
            </optgroup>
          <?php endforeach; ?>
        </select>
      </p>

      <fieldset class="form-row">
        <legend class="mb-3 text-body-s">Dias de preferência</legend>
        <div class="flex flex-wrap gap-2">
          <?php foreach (sd_booking_days() as $value => $label) : ?>
            <label class="sd-pill">
              <input type="checkbox" name="sd_days[]" value="<?php echo esc_attr($value); ?>" class="sr-only" />
              <?php echo esc_html($label); ?>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <fieldset class="form-row form-row-first">
        <legend class="mb-3 text-body-s">Período</legend>
        <div class="flex flex-wrap gap-2">
          <?php foreach (sd_booking_periods() as $value => $label) : ?>
            <label class="sd-pill">
              <input type="radio" name="sd_period" value="<?php echo esc_attr($value); ?>" class="sr-only" />
              <?php echo esc_html($label); ?>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <fieldset class="form-row form-row-last">
        <legend class="mb-3 text-body-s">Primeira vez no salão?</legend>
        <div class="flex flex-wrap gap-2">
          <?php foreach (['sim' => 'Sim', 'nao' => 'Já sou cliente'] as $value => $label) : ?>
            <label class="sd-pill">
              <input type="radio" name="sd_first" value="<?php echo esc_attr($value); ?>" class="sr-only" />
              <?php echo esc_html($label); ?>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <p class="form-row">
        <label for="sd_history">Histórico do cabelo <span class="optional">(opcional)</span></label>
        <textarea class="input-text" id="sd_history" name="sd_history" rows="3" placeholder="Fez coloração, descoloração ou progressiva nos últimos meses? Conte aqui."></textarea>
      </p>
      <p class="form-row">
        <label for="sd_notes">Observações <span class="optional">(opcional)</span></label>
        <textarea class="input-text" id="sd_notes" name="sd_notes" rows="3" placeholder="Tom que deseja, foto de referência que vai mandar, dúvidas..."></textarea>
      </p>

      <div class="form-row">
        <button type="submit" class="btn btn-primary btn-lg w-full">Enviar pelo WhatsApp</button>
        <p class="mt-3 text-center text-body-s text-text-muted">O WhatsApp abre com a mensagem pronta. Nada é enviado sem você confirmar.</p>
      </div>
    </form>
  </div>

  <aside class="grid gap-6 lg:sticky lg:top-28">
    <div class="sd-card">
      <h2 class="sd-card-title">Como funciona</h2>
      <ol class="grid gap-5">
        <?php foreach ($steps as $i => [$title, $text]) : ?>
          <li class="flex gap-4">
            <span class="font-display text-h3 leading-none text-text-accent"><?php echo esc_html($i + 1); ?></span>
            <div>
              <p class="text-body-m"><?php echo esc_html($title); ?></p>
              <p class="mt-1 text-body-s text-text-secondary"><?php echo esc_html($text); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
    <p class="px-2 text-body-s text-text-secondary">
      Prefere conversar direto? <a href="<?php echo esc_url(sd_whatsapp_url()); ?>" class="underline underline-offset-2 hover:text-text-primary" target="_blank" rel="noopener">Abrir o WhatsApp</a>
    </p>
  </aside>
</section>

<?php
get_footer();
