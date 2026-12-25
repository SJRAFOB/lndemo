<?php /* Toutes les actus, de la plus récente à la plus ancienne. */ get_header(); ?>
<main id="contenu">
  <header class="page-entete"><h1><?php esc_html_e('Latest news', 'lndemo'); ?></h1></header>
  <?php get_template_part('template-parts/raccourcis'); ?>
  <?php get_template_part('template-parts/liste'); ?>
</main>
<?php get_footer(); ?>
