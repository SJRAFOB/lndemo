<?php /* Bloc « Most read ». Il reste caché tant que moins de 3 articles ont été lus. */
$lus = ln_demo_plus_lus();
if ($lus->post_count < 3) return;
?>
<section class="bloc">
  <h2 class="bloc-titre"><?php esc_html_e('Most read', 'lndemo'); ?></h2>
  <ol class="plus-lus">
    <?php while ($lus->have_posts()) : $lus->the_post(); $rubriques = get_the_category(); ?>
    <li>
      <?php if ($lus->current_post === 0) : ?><div class="plus-lus-image"><?php ln_demo_image_carte('medium_large', array('alt' => '')); ?></div><?php endif; ?>
      <div class="plus-lus-texte">
        <h3><a href="<?php the_permalink(); ?>"><?php echo wp_kses_post(ln_demo_titre()); ?></a></h3>
        <?php if ($rubriques) : ?><p><?php echo esc_html($rubriques[0]->name); ?></p><?php endif; ?>
      </div>
    </li>
    <?php endwhile; wp_reset_postdata(); ?>
  </ol>
</section>
