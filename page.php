<?php get_header(); ?>
<main id="contenu">
<?php while (have_posts()) : the_post(); ?>
  <article <?php post_class('article'); ?>>
    <header class="article-entete"><h1><?php echo wp_kses_post(ln_demo_titre()); ?></h1></header>
    <?php if (has_post_thumbnail() && !post_password_required()) : ?>
      <figure class="article-image"><?php the_post_thumbnail('large'); ?></figure>
    <?php endif; ?>
    <div class="contenu"><?php the_content(); ?></div>
    <?php wp_link_pages(array(
      'before' => '<nav class="pages-article"><span>' . esc_html__('Pages', 'lndemo') . '</span>',
      'after'  => '</nav>',
    )); ?>
  </article>
  <?php if (comments_open() || get_comments_number()) comments_template(); ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
