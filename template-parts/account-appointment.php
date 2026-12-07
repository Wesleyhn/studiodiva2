<?php
/**
 * Faixa escura do painel: próximo agendamento ou convite para agendar.
 *
 * Os agendamentos são feitos pelo WhatsApp, então o tema não tem como saber o
 * próximo horário. Um sistema de agenda pode preencher pelo filtro:
 *   add_filter('sd_next_appointment', fn($a, $user_id) => [
 *       'title'  => 'Moreno iluminado · sábado, 06/12 às 9h',
 *       'detail' => 'Sinal de R$ 125 pago via Pix · restante no dia',
 *   ], 10, 2);
 */
$appointment = apply_filters('sd_next_appointment', null, get_current_user_id());

if (is_array($appointment) && !empty($appointment['title'])) {
    $eyebrow = 'Próximo agendamento';
    $title   = $appointment['title'];
    $detail  = $appointment['detail'] ?? '';
    $button  = 'Reagendar pelo WhatsApp';
    // Reagendar um horário que já existe vai direto para a conversa
    $url     = sd_whatsapp_url(sprintf('Olá! Preciso reagendar meu horário: %s.', $appointment['title']));
    $external = true;
} else {
    $eyebrow = 'Agendamentos';
    $title   = 'Hora de agendar sua manutenção?';
    $detail  = sprintf('Confirmamos pelo WhatsApp. Para luzes, o horário é reservado com sinal de R$ %d via Pix.', SD_DEPOSIT);
    $button  = 'Agendar horário';
    $url      = sd_booking_url();
    $external = false;
}
?>
<section class="flex flex-col gap-6 rounded-md bg-inverse p-6 text-text-inverse md:flex-row md:items-center md:justify-between md:p-8">
  <div>
    <p class="text-label-s uppercase text-brand-accent"><?php echo esc_html($eyebrow); ?></p>
    <h2 class="mt-2 font-display text-h3 font-normal md:text-[32px] md:leading-10"><?php echo esc_html($title); ?></h2>
    <?php if ($detail) : ?>
      <p class="mt-2 text-body-s text-text-inverse/85"><?php echo esc_html($detail); ?></p>
    <?php endif; ?>
  </div>
  <a href="<?php echo esc_url($url); ?>" class="btn btn-accent shrink-0 self-start md:self-auto" <?php echo $external ? 'target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html($button); ?></a>
</section>
