<?php
require get_template_directory() . '/inc/contact.php'; // formulaire de contact
require get_template_directory() . '/inc/partage.php'; // aperçu quand on partage un lien
require get_template_directory() . '/inc/lectures.php'; // compteur et articles les plus lus

/* Réglages du thème : ce que WordPress doit activer. */
function ln_demo_setup() {
  // Traductions : anglais par défaut, français dans languages/fr_FR.l10n.php
  load_theme_textdomain('lndemo', get_template_directory() . '/languages');

  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('automatic-feed-links');
  add_theme_support('responsive-embeds');
  add_theme_support('custom-logo', array('height' => 80, 'width' => 320, 'flex-width' => true, 'flex-height' => true));
  add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));

  register_nav_menus(array(
    'principal' => __('Header menu', 'lndemo'),
    'pied'      => __('Topics (header, side panel and footer)', 'lndemo'),
    'pages'     => __('Quick links (footer)', 'lndemo'),
  ));
}
add_action('after_setup_theme', 'ln_demo_setup');

/* CSS et JS. La version = date du fichier : le navigateur recharge dès qu'il change. */
function ln_demo_styles() {
  $dossier = get_template_directory();
  wp_enqueue_style('ln-demo-style', get_stylesheet_uri(), array(), filemtime($dossier . '/style.css'));
  wp_enqueue_script('ln-demo-menu', get_template_directory_uri() . '/js/menu.js', array(), filemtime($dossier . '/js/menu.js'), array('strategy' => 'defer'));

  if (is_front_page()) {
    wp_enqueue_script('ln-demo-accueil', get_template_directory_uri() . '/js/accueil.js', array(), filemtime($dossier . '/js/accueil.js'), array('strategy' => 'defer'));
  }

  if (is_singular() && comments_open() && get_option('thread_comments')) {
    wp_enqueue_script('comment-reply');
  }
}
add_action('wp_enqueue_scripts', 'ln_demo_styles');

/* La liste des rubriques, utilisée dans Topics, dans le panneau du burger et dans le pied de page. */
function ln_demo_menu_sujets() {
  wp_nav_menu(array(
    'theme_location' => 'pied',
    'container'      => false,
    'menu_class'     => 'menu-pied',
    'menu_id'        => '',
    'depth'          => 1,
    'fallback_cb'    => 'ln_demo_menu_secours',
  ));
}

/* Si aucun menu n'est choisi, on affiche toutes les rubriques, de la plus à la moins remplie. */
function ln_demo_menu_secours() {
  echo '<ul class="menu-pied">';
  wp_list_categories(array(
    'title_li' => '',
    'orderby'  => 'count',
    'order'    => 'DESC',
    'number'   => 16,
    'depth'    => -1,
    'exclude'  => array((int) get_option('default_category')),
  ));
  echo '</ul>';
}

/* Raccourci : une requête d'articles publiés, sans compter les pages (plus rapide). */
function ln_demo_articles($args) {
  return new WP_Query(array_merge(array(
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
  ), $args));
}

/* Transforme « politics, sports » en rubriques qui existent vraiment sur le site. */
function ln_demo_rubriques($slugs) {
  $trouvees = array();
  foreach (array_filter(array_map('trim', explode(',', $slugs))) as $slug) {
    $rubrique = get_category_by_slug($slug);
    if ($rubrique && $rubrique->count > 0) $trouvees[] = $rubrique;
  }
  return $trouvees;
}

/* Titre d'article, avec un texte de remplacement s'il est vide. */
function ln_demo_titre() {
  $titre = get_the_title();
  return $titre !== '' ? $titre : esc_html__('Untitled', 'lndemo');
}

/* Temps de lecture : environ 200 mots par minute. */
function ln_demo_temps_lecture() {
  $texte = wp_strip_all_tags(strip_shortcodes(get_post_field('post_content', get_the_ID())));
  $mots  = count(preg_split('/\s+/u', $texte, -1, PREG_SPLIT_NO_EMPTY));
  return max(1, (int) ceil($mots / 200));
}

/* Réglages dans Apparence > Personnaliser, modifiables sans toucher au code. */
function ln_demo_reglages() {
  return array(
    'ln_blocs'    => array(__('Homepage topic shortcuts (category slugs, separated by commas)', 'lndemo'), 'politics, business, entertainment, sports, health', 'text'),
    'ln_foi'      => array(__('Faith section (category slugs, separated by commas)', 'lndemo'), 'faith-spirituality, devotional, simple-reminder', 'text'),
    'ln_whatsapp' => array(__('WhatsApp link', 'lndemo'), '', 'url'),
    'ln_facebook' => array(__('Facebook link', 'lndemo'), '', 'url'),
    'ln_x'        => array(__('X link', 'lndemo'), '', 'url'),
    'ln_instagram' => array(__('Instagram link', 'lndemo'), '', 'url'),
    'ln_linkedin' => array(__('LinkedIn link', 'lndemo'), '', 'url'),
    'ln_email'    => array(__('Newsroom email', 'lndemo'), '', 'email'),
    'ln_telephone' => array(__('Newsroom phone', 'lndemo'), '', 'text'),
    'ln_editeur'  => array(__('Copyright name in the footer', 'lndemo'), '', 'text'),
    'ln_avis'     => array(__('Notice in the footer (optional)', 'lndemo'), '', 'text'),
  );
}

function ln_demo_reglage($nom) {
  return get_theme_mod($nom, ln_demo_reglages()[$nom][1]);
}

/* Les réseaux sociaux renseignés : utilisés sous les articles et dans le pied de page. */
function ln_demo_reseaux() {
  return array_filter(array(
    'Facebook'  => ln_demo_reglage('ln_facebook'),
    'X'         => ln_demo_reglage('ln_x'),
    'Instagram' => ln_demo_reglage('ln_instagram'),
    'LinkedIn'  => ln_demo_reglage('ln_linkedin'),
    'WhatsApp'  => ln_demo_reglage('ln_whatsapp'),
  ));
}

function ln_demo_customizer($wp_customize) {
  $wp_customize->add_section('ln_demo', array('title' => __('LN Reporters settings', 'lndemo'), 'priority' => 30));
  foreach (ln_demo_reglages() as $nom => list($label, $defaut, $type)) {
    $wp_customize->add_setting($nom, array(
      'default'           => $defaut,
      'sanitize_callback' => array('url' => 'esc_url_raw', 'email' => 'sanitize_email')[$type] ?? 'sanitize_text_field', // sécurité : on nettoie avant d'enregistrer
    ));
    $wp_customize->add_control($nom, array('label' => $label, 'section' => 'ln_demo', 'type' => $type));
  }
}
add_action('customize_register', 'ln_demo_customizer');

/* L'image d'une carte : image à la une, sinon première image du texte, sinon un fond avec le nom du site. */
function ln_demo_image_carte($taille = 'medium_large', $attributs = array()) {
  if (!post_password_required()) {
    if (has_post_thumbnail()) {
      the_post_thumbnail($taille, $attributs);
      return;
    }
    $contenu = get_post_field('post_content', get_the_ID());
    // Image de la médiathèque : WordPress fournit la bonne taille pour chaque écran.
    if (preg_match('/wp-image-(\d+)/', $contenu, $id)) {
      $image = wp_get_attachment_image((int) $id[1], $taille, false, $attributs);
      $nom   = pathinfo((string) get_attached_file((int) $id[1]), PATHINFO_FILENAME);
      // On vérifie que ce numéro correspond bien à une image citée dans le texte (il peut changer après un import).
      if ($image && $nom && str_contains($contenu, preg_replace('/-scaled$/', '', $nom))) {
        echo $image;
        return;
      }
    }
    // Autre image : on nettoie son adresse avant de l'afficher.
    if (preg_match('/<img[^>]+src=["\'](https?:[^"\']+)["\']/i', $contenu, $src)) {
      echo '<img src="' . esc_url($src[1]) . '" alt="" loading="lazy">';
      return;
    }
  }
  echo '<div class="carte-sans-image" aria-hidden="true">' . esc_html(get_bloginfo('name')) . '</div>';
}
