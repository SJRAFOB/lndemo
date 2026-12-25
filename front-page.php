<?php
/* Accueil. Fonctionne que le site affiche ses articles ou une page fixe en accueil. */

// /page/2/ et suivantes : simple liste des actus.
if (is_home() && is_paged()) {
  require get_template_directory() . '/index.php';
  return;
}

get_header();

// 1. Les 5 grandes publications : les articles « épinglés » d'abord, puis les plus récents.
$epingles = get_option('sticky_posts');
$une      = $epingles ? wp_list_pluck(ln_demo_articles(array('post__in' => $epingles, 'posts_per_page' => 5))->posts, 'ID') : array();
if (count($une) < 5) {
  $recents = ln_demo_articles(array('post__not_in' => $une, 'posts_per_page' => 5 - count($une)));
  $une     = array_merge($une, wp_list_pluck($recents->posts, 'ID'));
}
$grandes = ln_demo_articles(array('post__in' => $une ?: array(0), 'orderby' => 'post__in', 'posts_per_page' => 5));

// 2. La partie foi a son propre bloc : ses articles ne sont pas dans les 3 lignes.
$foi = ln_demo_rubriques(ln_demo_reglage('ln_foi'));

// 3. Les 24 articles suivants, partagés en 3 lignes.
$suite  = ln_demo_articles(array('post__not_in' => $une, 'category__not_in' => wp_list_pluck($foi, 'term_id'), 'posts_per_page' => 24));
$lignes = $suite->posts ? array_chunk($suite->posts, (int) ceil(count($suite->posts) / 3)) : array();
?>
<main id="contenu">
  <h1 class="screen-reader-text"><?php bloginfo('name'); ?></h1>

  <?php if ($grandes->have_posts()) : ?>
  <section class="une" aria-label="<?php esc_attr_e('Featured stories', 'lndemo'); ?>">
    <div class="une-piste">
      <?php while ($grandes->have_posts()) : $grandes->the_post();
        get_template_part('template-parts/carte', null, array('grande' => true, 'premiere' => $grandes->current_post === 0));
      endwhile; wp_reset_postdata(); ?>
    </div>
    <div class="une-boutons">
      <button type="button" data-sens="-1" aria-label="<?php esc_attr_e('Previous story', 'lndemo'); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
      <button type="button" data-sens="1" aria-label="<?php esc_attr_e('Next story', 'lndemo'); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
      <button type="button" class="bouton-pause" data-autre="<?php esc_attr_e('Play', 'lndemo'); ?>"><?php esc_html_e('Pause', 'lndemo'); ?></button>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($lignes) : ?>
  <section class="bloc defile">
    <h2 class="bloc-titre"><?php esc_html_e('Latest news', 'lndemo'); ?></h2>
    <?php get_template_part('template-parts/raccourcis'); ?>

    <?php foreach ($lignes as $ligne) : ?>
    <div class="ligne"><div class="ligne-piste">
      <?php foreach ($ligne as $post) : setup_postdata($post); // $post : la variable que WordPress utilise pour l'article en cours
        get_template_part('template-parts/carte', null, array('titre' => 'h3'));
      endforeach; ?>
    </div></div>
    <?php endforeach; wp_reset_postdata(); ?>

    <?php
    $page_actus = (int) get_option('page_for_posts');
    if (is_home()) $lien_actus = wp_count_posts()->publish > (int) get_option('posts_per_page') ? get_pagenum_link(2, false) : '';
    else $lien_actus = $page_actus ? get_permalink($page_actus) : '';
    if ($lien_actus) : ?>
      <p class="bloc-suite"><a href="<?php echo esc_url($lien_actus); ?>"><?php esc_html_e('More news', 'lndemo'); ?></a></p>
    <?php endif; ?>
  </section>
  <?php endif; ?>

  <?php get_template_part('template-parts/plus-lus'); // 4. Les plus lus ?>

  <?php /* 5. La partie foi. */
  if ($foi) :
    $articles = ln_demo_articles(array('cat' => $foi[0]->term_id, 'post__not_in' => $une, 'posts_per_page' => 8));
    if ($articles->have_posts()) : ?>
    <section class="bloc bloc-foi">
      <h2 class="bloc-titre"><a href="<?php echo esc_url(get_category_link($foi[0])); ?>"><?php echo esc_html($foi[0]->name); ?></a></h2>
      <div class="ligne"><div class="ligne-piste">
        <?php while ($articles->have_posts()) : $articles->the_post(); get_template_part('template-parts/carte', null, array('titre' => 'h3')); endwhile; ?>
      </div></div>
    </section>
    <?php endif; wp_reset_postdata();
  endif; ?>
</main>
<?php get_footer(); ?>
