<?php
/* « Suivez-nous » automatique : plus besoin de l'écrire à la main dans chaque article.
   Les liens se règlent dans Apparence > Personnaliser. Sans lien, le bloc est caché. */
$reseaux = ln_demo_reseaux();
if (!$reseaux) return;
?>
<aside class="suivre">
  <p><?php esc_html_e('Follow us for more news', 'lndemo'); ?></p>
  <?php foreach ($reseaux as $nom => $lien) : ?>
    <a href="<?php echo esc_url($lien); ?>" target="_blank" rel="noopener"><?php echo esc_html($nom); ?></a>
  <?php endforeach; ?>
</aside>
