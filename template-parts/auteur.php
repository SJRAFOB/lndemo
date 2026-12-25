<?php /* Présentation de l'auteur. La biographie s'écrit dans Utilisateurs > Profil. */
$bio = get_the_author_meta('description'); ?>
<aside class="auteur">
  <?php echo get_avatar(get_the_author_meta('ID'), 56, '', ''); ?>
  <div>
    <p class="auteur-nom"><?php echo esc_html(get_the_author()); ?></p>
    <?php if ($bio) : ?><p><?php echo wp_kses_post($bio); ?></p><?php endif; ?>
    <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php esc_html_e('All stories by this author', 'lndemo'); ?></a>
  </div>
</aside>
