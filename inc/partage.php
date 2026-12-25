<?php
/* Aperçu de partage : l'image, le titre et le résumé que WhatsApp, Facebook et X affichent
   quand on envoie un lien. Ces sites lisent les balises « og: » placées dans le <head>. */

/* Une extension SEO ou Jetpack écrit déjà ces balises ? Alors le thème se tait, pour éviter les doublons. */
function ln_demo_partage_deja_gere() {
  return defined('AIOSEO_VERSION') || defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('SEOPRESS_VERSION')
    || has_action('wp_head', 'jetpack_og_tags');
}

function ln_demo_partage() {
  if (is_404() || is_search() || ln_demo_partage_deja_gere()) return;

  // Valeurs de départ : celles du site.
  $site   = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
  $type   = 'website';
  $titre  = $site;
  $resume = get_bloginfo('description');
  $lien   = home_url('/');
  $image  = array(get_template_directory_uri() . '/images/partage.jpg', 1200, 630);
  $alt    = $site;

  if (is_singular() && !is_front_page()) {
    $article = get_queried_object();
    $type    = is_single() ? 'article' : 'website';
    $titre   = get_the_title($article);
    $lien    = wp_get_canonical_url($article) ?: get_permalink($article);
    // Article protégé par mot de passe : on ne montre ni son texte ni son image.
    if (!post_password_required($article)) {
      $resume = get_the_excerpt($article) ?: $resume;
      $id     = get_post_thumbnail_id($article);
      $src    = $id ? wp_get_attachment_image_src($id, 'large') : false; // « large » : nette et assez légère pour WhatsApp
      if ($src && get_post_mime_type($id) !== 'image/svg+xml') { // les réseaux n'affichent pas les SVG
        $image = $src;
        $alt   = get_post_meta($id, '_wp_attachment_image_alt', true) ?: $titre;
      }
    }
  } elseif (is_home() && !is_front_page()) { // la page « Latest news »
    $titre = single_post_title('', false);
    $lien  = get_permalink(get_queried_object_id());
  } elseif (is_category() || is_tag()) {
    $titre  = single_term_title('', false);
    $resume = term_description() ?: $resume;
    $lien   = get_term_link(get_queried_object());
  } elseif (is_author()) {
    $titre = get_the_author_meta('display_name', get_queried_object_id());
    $lien  = get_author_posts_url(get_queried_object_id());
  }

  // On enlève le HTML et on raccourcit.
  $propre = function ($texte) { return trim(html_entity_decode(wp_strip_all_tags($texte, true), ENT_QUOTES, 'UTF-8')); };
  $titre  = $propre($titre) ?: $site;
  $resume = $propre($resume) ?: $site . ' – ' . $titre; // pas de slogan ni de description : texte de secours
  $resume = wp_trim_words($resume, 30, '…');

  $balises = array(
    'og:site_name'    => $site,
    'og:locale'       => get_locale(),
    'og:type'         => $type,
    'og:title'        => $titre,
    'og:description'  => $resume,
    'og:url'          => $lien,
    'og:image'        => $image[0],
    'og:image:width'  => $image[1],
    'og:image:height' => $image[2],
    'og:image:alt'    => $alt,
  );
  if ($type === 'article') {
    $balises['article:published_time'] = get_the_date('c', $article);
    $balises['article:modified_time']  = get_the_modified_date('c', $article);
  }

  echo "\n";
  printf('<meta name="description" content="%s">' . "\n", esc_attr($resume)); // aussi lu par Google
  foreach ($balises as $nom => $valeur) {
    if ((string) $valeur === '') continue;
    $valeur = in_array($nom, array('og:url', 'og:image'), true) ? esc_url($valeur) : esc_attr($valeur);
    printf('<meta property="%s" content="%s">' . "\n", esc_attr($nom), $valeur);
  }
  echo '<meta name="twitter:card" content="summary_large_image">' . "\n"; // X : grande image
}
add_action('wp_head', 'ln_demo_partage', 5);

/* Page Quotes : ajoute « Share on WhatsApp » sous chaque citation qui porte la classe « a-partager ».
   Le lien est créé à l'affichage : dans l'éditeur, on n'écrit que la phrase. */
function ln_demo_citation_partage($html, $bloc) {
  if (!in_array('a-partager', explode(' ', $bloc['attrs']['className'] ?? ''), true)) return $html;
  $phrase = trim(html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES, 'UTF-8'));
  $lien   = 'https://wa.me/?text=' . rawurlencode('“' . $phrase . '” ' . get_permalink());
  $ajout  = '<a class="citation-lien" href="' . esc_url($lien) . '" target="_blank" rel="noopener">' . esc_html__('Share on WhatsApp', 'lndemo') . '</a>';
  return str_replace('</blockquote>', $ajout . '</blockquote>', $html);
}
add_filter('render_block_core/quote', 'ln_demo_citation_partage', 10, 2);
