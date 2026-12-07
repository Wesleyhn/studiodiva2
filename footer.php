</main>

<?php $sd_contact = sd_contact(); ?>

<footer class="bg-inverse text-text-inverse">
  <div class="container-site grid gap-12 pt-16 pb-12 md:grid-cols-2 lg:grid-cols-[1.8fr_1fr_1fr_1fr] lg:pt-20">
    <div>
      <p class="font-display text-[32px] leading-10"><?php bloginfo('name'); ?></p>
      <p class="mt-4 font-display text-accent italic text-brand-accent">Seja uma diva todos os dias</p>
      <p class="mt-4 max-w-xs text-body-s text-text-inverse/80">
        Especialistas em loiro, ruivo e moreno iluminado. Atendimento exclusivo com hora marcada.
      </p>
    </div>

    <nav aria-label="Navegação do rodapé">
      <h2 class="text-label-s uppercase text-brand-accent">Navegação</h2>
      <ul class="mt-4 grid gap-3 text-body-s">
        <?php foreach (sd_menu_links('footer') as $link) : ?>
          <li><a href="<?php echo esc_url($link['url']); ?>" class="hover:text-brand-accent"><?php echo esc_html($link['label']); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div>
      <h2 class="text-label-s uppercase text-brand-accent">Atendimento</h2>
      <ul class="mt-4 grid gap-3 text-body-s">
        <li><a href="<?php echo esc_url(sd_whatsapp_url()); ?>" target="_blank" rel="noopener" class="hover:text-brand-accent">WhatsApp <?php echo esc_html($sd_contact['whatsapp_label']); ?></a></li>
        <li><a href="<?php echo esc_url(sd_instagram_url()); ?>" target="_blank" rel="noopener" class="hover:text-brand-accent">Instagram @<?php echo esc_html($sd_contact['instagram']); ?></a></li>
        <li><?php echo esc_html($sd_contact['city']); ?></li>
      </ul>
    </div>

    <div>
      <h2 class="text-label-s uppercase text-brand-accent">Horários</h2>
      <ul class="mt-4 grid gap-3 text-body-s">
        <li>Terça a sábado</li>
        <li>Somente com hora marcada</li>
        <li>Agenda online 24h</li>
      </ul>
    </div>
  </div>

  <div class="container-site">
    <div class="flex flex-col gap-4 border-t border-text-inverse/15 py-8 text-body-s text-text-inverse/60 md:flex-row md:items-center md:justify-between">
      <p>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?> · CNPJ <?php echo esc_html($sd_contact['cnpj']); ?></p>
      <ul class="flex flex-wrap gap-6">
        <li><a href="<?php echo esc_url(get_privacy_policy_url() ?: sd_page_url('politica-de-privacidade')); ?>" class="hover:text-text-inverse">Política de privacidade</a></li>
        <li><a href="<?php echo esc_url(sd_page_url('trocas-e-devolucoes')); ?>" class="hover:text-text-inverse">Trocas e devoluções</a></li>
        <li><a href="<?php echo esc_url(sd_page_url('termos-de-uso')); ?>" class="hover:text-text-inverse">Termos de uso</a></li>
      </ul>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
