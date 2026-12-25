<?php get_header(); ?>
<main id="contenu">
  <header class="page-entete"><h1><?php esc_html_e('This page does not exist', 'lndemo'); ?></h1></header>
  <div class="vide">
    <p><?php esc_html_e('The link may be old or mistyped. Search for the story, or go back to the homepage.', 'lndemo'); ?></p>
    <?php get_search_form(); ?>
    <p><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back to the homepage', 'lndemo'); ?></a></p>
  </div>
  <?php get_template_part('template-parts/plus-lus'); ?>
</main>
<?php get_footer(); ?>
