<?php
/* Template Name: Wide page (title written in the content) */
get_header(); ?>
<main id="contenu">
<?php while (have_posts()) : the_post(); ?>
  <article <?php post_class('page-large'); ?>><?php the_content(); ?></article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
