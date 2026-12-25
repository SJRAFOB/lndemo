<?php get_header(); ?>
<main id="contenu">
<?php while (have_posts()) : the_post(); $rubriques = get_the_category(); ?>
  <article <?php post_class('article'); ?>>
    <header class="article-entete">
      <?php if ($rubriques) : ?>
        <a class="rubrique" href="<?php echo esc_url(get_category_link($rubriques[0])); ?>"><?php echo esc_html($rubriques[0]->name); ?></a>
      <?php endif; ?>
      <h1><?php echo wp_kses_post(ln_demo_titre()); ?></h1>
      <?php if (has_excerpt() && !post_password_required()) : ?><p class="chapeau"><?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?></p><?php endif; ?>
      <p class="article-infos">
        <?php the_author_posts_link(); ?>
        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
        <span><?php
          /* translators: %d: number of minutes */
          echo esc_html(sprintf(__('%d min read', 'lndemo'), ln_demo_temps_lecture()));
        ?></span>
      </p>
      <?php get_template_part('template-parts/partage'); ?>
    </header>

    <?php if (has_post_thumbnail() && !post_password_required()) : ?>
      <figure class="article-image">
        <?php the_post_thumbnail('large'); ?>
        <?php if (get_the_post_thumbnail_caption()) : ?>
          <figcaption><?php echo wp_kses_post(get_the_post_thumbnail_caption()); ?></figcaption>
        <?php endif; ?>
      </figure>
    <?php endif; ?>

    <div class="contenu">
      <?php the_content(); ?>
    </div>

    <?php /* Articles découpés en plusieurs pages (diaporamas) : numéros de page simples. */
    wp_link_pages(array(
      'before' => '<nav class="pages-article"><span>' . esc_html__('Pages', 'lndemo') . '</span>',
      'after'  => '</nav>',
    )); ?>

    <footer class="article-pied">
      <?php the_tags('<p class="etiquettes">', ' ', '</p>'); ?>
      <?php get_template_part('template-parts/auteur'); ?>
      <?php get_template_part('template-parts/suivre'); ?>
      <?php the_post_navigation(array(
        'prev_text' => '<span>' . esc_html__('Previous story', 'lndemo') . '</span> %title',
        'next_text' => '<span>' . esc_html__('Next story', 'lndemo') . '</span> %title',
      )); ?>
    </footer>
  </article>

  <?php /* Articles liés : même rubrique, sans l'article en cours. */
  if ($rubriques) :
    $lies = ln_demo_articles(array('cat' => $rubriques[0]->term_id, 'post__not_in' => array(get_the_ID()), 'posts_per_page' => 3));
    if ($lies->have_posts()) : ?>
    <section class="bloc">
      <h2 class="bloc-titre"><?php esc_html_e('Related stories', 'lndemo'); ?></h2>
      <div class="fil">
        <?php while ($lies->have_posts()) : $lies->the_post(); get_template_part('template-parts/carte', null, array('titre' => 'h3')); endwhile; ?>
      </div>
    </section>
    <?php endif; wp_reset_postdata(); // on revient à l'article principal
  endif; ?>

  <?php if (comments_open() || get_comments_number()) comments_template(); ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
