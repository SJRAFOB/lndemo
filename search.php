<?php get_header(); ?>
<main id="contenu">
  <header class="page-entete">
    <h1><?php
      /* translators: %s: search terms */
      echo esc_html(sprintf(__('Search results for “%s”', 'lndemo'), get_search_query(false)));
    ?></h1>
    <?php if (have_posts()) : ?>
      <p class="page-description"><?php
        /* translators: %s: number of results */
        echo esc_html(sprintf(_n('%s result', '%s results', $wp_query->found_posts, 'lndemo'), number_format_i18n($wp_query->found_posts)));
      ?></p>
      <div class="page-recherche"><?php get_search_form(); ?></div>
    <?php endif; ?>
  </header>
  <?php get_template_part('template-parts/liste'); ?>
  <?php if ($wp_query->found_posts <= 3) get_template_part('template-parts/plus-lus'); // peu de résultats : on propose autre chose ?>
</main>
<?php get_footer(); ?>
