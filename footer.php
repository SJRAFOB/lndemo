<?php $reseaux = ln_demo_reseaux(); ?>
<footer class="site-pied">
  <div class="pied-colonnes">
    <section class="pied-marque">
      <a class="site-nom" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
      <?php if (get_bloginfo('description')) : ?><p><?php bloginfo('description'); ?></p><?php endif; ?>
      <?php if ($reseaux) : ?>
        <ul class="pied-reseaux">
          <?php foreach ($reseaux as $nom => $lien) : ?>
            <li><a href="<?php echo esc_url($lien); ?>" target="_blank" rel="noopener"><?php echo esc_html($nom); ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php if (ln_demo_reglage('ln_avis')) : ?><p><?php echo esc_html(ln_demo_reglage('ln_avis')); ?></p><?php endif; ?>
    </section>

    <nav class="pied-rubriques" aria-labelledby="pied-rubriques-titre">
      <h2 id="pied-rubriques-titre"><?php esc_html_e('Sections', 'lndemo'); ?></h2>
      <?php ln_demo_menu_sujets(); ?>
    </nav>

    <?php if (has_nav_menu('pages')) : ?>
    <nav class="pied-pages" aria-labelledby="pied-pages-titre">
      <h2 id="pied-pages-titre"><?php esc_html_e('Quick links', 'lndemo'); ?></h2>
      <?php wp_nav_menu(array('theme_location' => 'pages', 'container' => false, 'menu_class' => 'menu-pied', 'depth' => 1)); ?>
    </nav>
    <?php endif; ?>
  </div>

  <div class="pied-bas">
    <p>Copyright &copy; <?php echo esc_html(wp_date('Y') . ' ' . (ln_demo_reglage('ln_editeur') ?: get_bloginfo('name'))); ?>. <?php esc_html_e('All rights reserved.', 'lndemo'); ?></p>
    <p><?php esc_html_e('Site by', 'lndemo'); ?> <a href="https://sjrafob.github.io" target="_blank" rel="noopener">SJRAFOB</a></p>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
