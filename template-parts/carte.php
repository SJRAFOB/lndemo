<?php
/* Une carte d'article, réutilisée partout : la photo remplit la carte,
   la date et la rubrique sont en haut, le titre est posé sur la photo.
   $args['titre'] : niveau du titre (h2 par défaut, h3 sous un titre de bloc).
   $args['grande'] : true pour la grande publication de l'accueil (avec résumé). */
$balise    = ($args['titre'] ?? 'h2') === 'h3' ? 'h3' : 'h2';
$grande    = !empty($args['grande']);
$premiere  = !empty($args['premiere']);
$rubriques = get_the_category();
?>
<article <?php post_class($grande ? 'carte carte-grande' : 'carte'); ?>>
  <?php
  if ($grande) ln_demo_image_carte('large', array('sizes' => '100vw', 'loading' => $premiere ? 'eager' : 'lazy', 'fetchpriority' => $premiere ? 'high' : 'auto'));
  else ln_demo_image_carte();
  ?>
  <p class="carte-haut">
    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
    <?php if ($rubriques) : ?><a class="rubrique" href="<?php echo esc_url(get_category_link($rubriques[0])); ?>"><?php echo esc_html($rubriques[0]->name); ?></a><?php endif; ?>
  </p>
  <div class="carte-texte">
    <<?php echo $balise; ?> class="carte-titre"><a href="<?php the_permalink(); ?>"><?php echo wp_kses_post(ln_demo_titre()); ?></a></<?php echo $balise; ?>>
    <?php if ($grande) : ?><p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p><?php endif; ?>
  </div>
</article>
