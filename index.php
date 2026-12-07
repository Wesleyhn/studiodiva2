<?php
/**
 * Template padrão (fallback para qualquer página sem template específico).
 */
get_header();
?>

<div class="mx-auto max-w-[1440px] px-6 py-16 lg:px-24">
  <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
      <article <?php post_class('mb-16'); ?>>
        <?php if (is_singular()) : ?>
          <h1 class="font-display text-h1 lg:text-display-l"><?php the_title(); ?></h1>
        <?php else : ?>
          <h2 class="font-display text-h2">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          </h2>
        <?php endif; ?>

        <div class="sd-content mt-8">
          <?php is_singular() ? the_content() : the_excerpt(); ?>
        </div>
      </article>
    <?php endwhile; ?>

    <?php the_posts_pagination(); ?>
  <?php else : ?>
    <p>Nenhum conteúdo encontrado.</p>
  <?php endif; ?>
</div>

<?php
get_footer();
