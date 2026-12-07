<?php
/**
 * Páginas comuns (Sobre, termos, política...) e as páginas do WooCommerce
 * (Sacola, Finalizar compra, Minha conta), que trazem título e layout
 * nos próprios templates em woocommerce/.
 */
get_header();

while (have_posts()) :
    the_post();

    if (function_exists('is_woocommerce') && (is_cart() || is_checkout() || is_account_page())) : ?>
      <div class="container-site pb-16 pt-10 lg:pb-24 lg:pt-14">
        <?php the_content(); ?>
      </div>
    <?php else :
        get_template_part('template-parts/page-hero', null, [
            'title'      => get_the_title(),
            'breadcrumb' => [['Início', home_url('/')], [get_the_title(), '']],
        ]); ?>
      <div class="container-site py-12 lg:py-16">
        <div class="sd-content max-w-190">
          <?php the_content(); ?>
        </div>
      </div>
    <?php endif;
endwhile;

get_footer();
