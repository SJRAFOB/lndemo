<?php /* Boutons de rubriques : accueil, « Latest news » et pages de rubrique. Réglables dans Personnaliser. */
$sujets = array_merge(ln_demo_rubriques(ln_demo_reglage('ln_blocs')), array_slice(ln_demo_rubriques(ln_demo_reglage('ln_foi')), 0, 1));
if (!$sujets) return;
?>
<ul class="raccourcis" aria-label="<?php esc_attr_e('Topics', 'lndemo'); ?>">
  <?php foreach ($sujets as $sujet) : ?>
    <li><a href="<?php echo esc_url(get_category_link($sujet)); ?>"<?php if (is_category($sujet->term_id)) echo ' aria-current="page"'; ?>><?php echo esc_html($sujet->name); ?></a></li>
  <?php endforeach; ?>
</ul>
