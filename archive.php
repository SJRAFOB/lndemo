<?php /* Rubriques, étiquettes, auteurs et dates. */ get_header(); ?>
<main id="contenu">
  <header class="page-entete">
    <h1><?php echo wp_kses_post(is_category() || is_tag() ? single_term_title('', false) : get_the_archive_title()); ?></h1>
    <p class="page-description"><?php
      /* translators: %s: number of stories */
      echo esc_html(sprintf(_n('%s story', '%s stories', $wp_query->found_posts, 'lndemo'), number_format_i18n($wp_query->found_posts)));
    ?></p>
    <?php the_archive_description('<div class="page-description">', '</div>'); ?>
  </header>
  <?php if (is_category()) get_template_part('template-parts/raccourcis'); ?>
  <?php get_template_part('template-parts/liste'); ?>
</main>
<?php get_footer(); ?>
