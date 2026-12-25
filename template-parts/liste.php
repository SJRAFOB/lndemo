<?php /* La liste de cartes + pagination, commune à l'archive, la recherche et « toutes les actus ». */ ?>
<?php if (have_posts()) : ?>
  <div class="fil">
    <?php while (have_posts()) : the_post(); get_template_part('template-parts/carte'); endwhile; ?>
  </div>
  <?php the_posts_pagination(array('mid_size' => 1)); ?>
<?php else : ?>
  <div class="vide">
    <p><?php esc_html_e('Nothing found here. Try a search.', 'lndemo'); ?></p>
    <?php get_search_form(); ?>
  </div>
<?php endif; ?>
