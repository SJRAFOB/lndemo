<?php
/* Article protégé par mot de passe : on ne montre pas les commentaires. */
if (post_password_required()) return;
?>
<section id="comments" class="commentaires">
  <?php if (have_comments()) : ?>
    <h2><?php
      /* translators: %s: number of comments */
      echo esc_html(sprintf(__('Comments (%s)', 'lndemo'), number_format_i18n(get_comments_number())));
    ?></h2>
    <ol class="liste-commentaires">
      <?php wp_list_comments(array('style' => 'ol', 'avatar_size' => 40, 'short_ping' => true)); ?>
    </ol>
    <?php the_comments_pagination(); ?>
  <?php endif; ?>
  <?php comment_form(); ?>
</section>
