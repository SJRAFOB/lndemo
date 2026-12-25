<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script>document.documentElement.classList.add('js');</script>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="lien-evitement" href="#contenu"><?php esc_html_e('Skip to content', 'lndemo'); ?></a>

<header class="site-entete">
  <div class="entete-ligne">
    <div class="entete-gauche">
    <button class="icone" type="button" data-ouvre-panneau aria-label="<?php esc_attr_e('Open the menu', 'lndemo'); ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h14M3 18h18"/></svg>
    </button>

    <?php if (has_custom_logo()) : ?>
      <?php the_custom_logo(); ?>
    <?php else : ?>
      <a class="site-nom" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
    <?php endif; ?>
    </div>

    <nav class="entete-menu" aria-label="<?php esc_attr_e('Main menu', 'lndemo'); ?>">
      <?php if (has_nav_menu('principal')) wp_nav_menu(array('theme_location' => 'principal', 'container' => false, 'menu_class' => 'menu-entete', 'depth' => 1)); ?>
      <div class="sujets">
        <button type="button" aria-expanded="false" aria-controls="sujets-liste"><?php esc_html_e('Topics', 'lndemo'); ?>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <div id="sujets-liste" class="sujets-liste">
          <?php ln_demo_menu_sujets(); ?>
        </div>
      </div>
    </nav>

    <button class="icone icone-recherche" type="button" data-ouvre-panneau="recherche">
      <span class="icone-texte"><?php esc_html_e('Search', 'lndemo'); ?></span>
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg>
    </button>
  </div>
</header>

<?php /* Panneau du burger : recherche, About, Contact et Topics.
   <dialog> gère tout seul la touche Échap et garde le focus à l'intérieur. */ ?>
<dialog id="panneau" class="panneau" aria-label="<?php esc_attr_e('Menu', 'lndemo'); ?>">
  <div class="panneau-haut">
    <?php if (has_custom_logo()) the_custom_logo(); else echo '<span class="site-nom">' . esc_html(get_bloginfo('name')) . '</span>'; ?>
    <button class="panneau-fermer" type="button" aria-label="<?php esc_attr_e('Close', 'lndemo'); ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19"/></svg>
    </button>
  </div>
  <?php get_search_form(); ?>
  <nav aria-label="<?php esc_attr_e('Main menu', 'lndemo'); ?>">
    <?php if (has_nav_menu('principal')) wp_nav_menu(array('theme_location' => 'principal', 'container' => false, 'menu_class' => 'menu-panneau', 'menu_id' => 'menu-panneau', 'depth' => 1)); ?>
    <?php /* <details> se déplie tout seul quand on appuie : pas besoin de JavaScript. */ ?>
    <details class="panneau-sujets">
      <summary><?php esc_html_e('Topics', 'lndemo'); ?>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
      </summary>
      <?php ln_demo_menu_sujets(); ?>
    </details>
  </nav>
</dialog>
