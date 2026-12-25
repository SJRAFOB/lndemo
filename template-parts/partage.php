<?php
/* Boutons de partage : de simples liens, donc aucun script externe ni pistage.
   Si Jetpack affiche déjà les siens, on ne les met pas en double. */
if (function_exists('sharing_display')) return;

$url   = rawurlencode(get_permalink());
$titre = rawurlencode(html_entity_decode(wp_strip_all_tags(get_the_title()), ENT_QUOTES, 'UTF-8'));
$liens = array(
  'WhatsApp' => "https://wa.me/?text={$titre}%20{$url}",
  'Facebook' => "https://www.facebook.com/sharer/sharer.php?u={$url}",
  'X'        => "https://x.com/intent/post?text={$titre}&url={$url}",
);
?>
<div class="partage">
  <span><?php esc_html_e('Share', 'lndemo'); ?></span>
  <?php foreach ($liens as $nom => $lien) : ?>
    <a href="<?php echo esc_url($lien); ?>" target="_blank" rel="noopener"><?php echo esc_html($nom); ?></a>
  <?php endforeach; ?>
  <button type="button" class="copier" hidden data-lien="<?php echo esc_url(get_permalink()); ?>" data-fait="<?php esc_attr_e('Link copied', 'lndemo'); ?>" aria-live="polite"><?php esc_html_e('Copy link', 'lndemo'); ?></button>
</div>
