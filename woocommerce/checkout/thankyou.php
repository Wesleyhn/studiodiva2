<?php
/**
 * Pedido recebido (design/07 — Pedido recebido.png)
 * Sobrescreve checkout/thankyou.php do WooCommerce.
 *
 * O card da esquerda mostra as instruções de pagamento que o gateway imprime
 * em woocommerce_thankyou_{gateway} (QR Code do Pix, dados bancários...).
 * Sem instruções, mostra os próximos passos do pedido.
 *
 * @version 8.1.0
 *
 * @var WC_Order|false $order
 */
defined('ABSPATH') || exit;

$contact = sd_contact();
?>
<div class="woocommerce-order mx-auto max-w-[824px]">
  <?php if (!$order) : ?>

    <?php get_template_part('template-parts/order-received-header', null, ['title' => 'Pedido recebido', 'lead' => 'Obrigada! Recebemos o seu pedido.']); ?>

  <?php else :
      do_action('woocommerce_before_thankyou', $order->get_id());

      if ($order->has_status('failed')) : ?>

        <?php get_template_part('template-parts/order-received-header', null, [
            'icon'  => '!',
            'title' => 'Pagamento não aprovado',
            'lead'  => 'O banco ou a operadora recusou a transação. Você pode tentar pagar de novo — o pedido continua guardado.',
        ]); ?>

        <p class="woocommerce-thankyou-order-failed-actions mt-8 flex flex-wrap justify-center gap-3">
          <a href="<?php echo esc_url($order->get_checkout_payment_url()); ?>" class="btn btn-primary btn-lg pay">Tentar pagar de novo</a>
          <a href="<?php echo esc_url(sd_whatsapp_url(sprintf('Olá! Tive um problema para pagar o pedido nº %s.', $order->get_order_number()))); ?>" class="btn btn-outline btn-lg" target="_blank" rel="noopener">Falar no WhatsApp</a>
        </p>

        <?php
        // Mantém os ganchos para plugins (o gateway pode mostrar o motivo da recusa)
        do_action('woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id());
        do_action('woocommerce_thankyou', $order->get_id());
        ?>

      <?php else :
          // Instruções do gateway (Pix, boleto, transferência). Capturadas para decidir o card.
          ob_start();
          do_action('woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id());
          $instructions = trim((string) ob_get_clean());

          $is_pix      = sd_is_pix_gateway($order->get_payment_method());
          $needs_pay   = $order->needs_payment() || $order->has_status('on-hold');
          $first_name  = $order->get_billing_first_name();
          $is_pickup   = (bool) array_filter($order->get_shipping_methods(), fn($item) => sd_is_pickup_method($item->get_method_id()));

          if ($instructions !== '') {
              $card_title = $is_pix ? 'Pague com Pix' : ($needs_pay ? 'Como pagar' : 'Pagamento');
          } else {
              $card_title = 'Próximos passos';
          }

          get_template_part('template-parts/order-received-header', null, [
              'title' => $first_name ? sprintf('Obrigada, %s!', $first_name) : 'Obrigada!',
              'lead'  => sprintf(
                  'Pedido nº %s recebido. Enviamos a confirmação para %s.',
                  $order->get_order_number(),
                  $order->get_billing_email() ?: 'o seu e-mail'
              ),
          ]);
          ?>

          <div class="mt-10 grid items-start gap-6 md:grid-cols-2">
            <section class="sd-card text-center">
              <h2 class="sd-card-title"><?php echo esc_html($card_title); ?></h2>

              <?php if ($instructions !== '') : ?>
                <div class="sd-order-instructions sd-content text-body-s text-text-secondary">
                  <?php echo $instructions; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML do gateway ?>
                </div>
              <?php else : ?>
                <ol class="grid gap-4 text-left text-body-m text-text-secondary">
                  <?php if ($needs_pay) : ?>
                    <li>1. Assim que o pagamento for confirmado, separamos os seus produtos.</li>
                  <?php else : ?>
                    <li>1. Pagamento confirmado. Já estamos separando os seus produtos.</li>
                  <?php endif; ?>
                  <?php if ($is_pickup) : ?>
                    <li>2. Avisamos pelo WhatsApp quando estiver pronto para retirada no salão, em <?php echo esc_html($contact['city']); ?>.</li>
                  <?php else : ?>
                    <li>2. Avisamos pelo WhatsApp quando o pedido for enviado.</li>
                  <?php endif; ?>
                </ol>
              <?php endif; ?>
            </section>

            <section class="sd-card">
              <h2 class="sd-card-title">Resumo</h2>
              <dl class="woocommerce-order-overview grid gap-4 text-body-m">
                <div class="flex justify-between gap-4">
                  <dt class="text-text-secondary">Pedido</dt>
                  <dd>nº <?php echo esc_html($order->get_order_number()); ?></dd>
                </div>
                <div class="flex justify-between gap-4">
                  <dt class="text-text-secondary">Data</dt>
                  <dd><?php echo esc_html(wc_format_datetime($order->get_date_created(), 'd/m/Y')); ?></dd>
                </div>
                <?php if ($order->get_shipping_method()) : ?>
                  <div class="flex justify-between gap-4">
                    <dt class="text-text-secondary">Entrega</dt>
                    <dd class="text-right"><?php echo esc_html($order->get_shipping_method()); ?></dd>
                  </div>
                <?php endif; ?>
                <?php if ($order->get_payment_method_title()) : ?>
                  <div class="flex justify-between gap-4">
                    <dt class="text-text-secondary">Pagamento</dt>
                    <dd class="text-right"><?php echo wp_kses_post($order->get_payment_method_title()); ?></dd>
                  </div>
                <?php endif; ?>
                <div class="flex items-baseline justify-between gap-4 border-t border-border-default pt-4">
                  <dt class="text-body-l">Total</dt>
                  <dd class="font-display text-[28px] leading-9"><?php echo wp_kses_post(wc_price($order->get_total(), ['currency' => $order->get_currency()])); ?></dd>
                </div>
              </dl>

              <?php if (is_user_logged_in() && $order->get_user_id() === get_current_user_id()) : ?>
                <a href="<?php echo esc_url($order->get_view_order_url()); ?>" class="btn btn-ghost mt-4 w-full">Ver detalhes do pedido</a>
              <?php endif; ?>
            </section>
          </div>

          <?php
          // Detalhes do pedido saem desta tela (inc/woocommerce.php); o gancho fica para plugins
          do_action('woocommerce_thankyou', $order->get_id());
          ?>

          <section class="mt-6 rounded-md bg-inverse p-8 text-text-inverse">
            <h2 class="font-display text-h2 font-normal">Aproveite e agende sua manutenção</h2>
            <p class="mt-3 text-body-m text-text-inverse/85">Clientes que usam o kit em casa mantêm o tom por mais tempo. Reserve o próximo horário com antecedência.</p>
            <div class="mt-6 flex flex-wrap gap-3">
              <a href="<?php echo esc_url(sd_booking_url()); ?>" class="btn btn-accent">Agendar horário</a>
              <a href="<?php echo esc_url(sd_page_url('servicos')); ?>" class="btn btn-outline-inverse">Ver serviços</a>
            </div>
          </section>

      <?php endif; ?>
  <?php endif; ?>
</div>
