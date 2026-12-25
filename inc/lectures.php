<?php
/* « Most read » : compter les lectures et trouver les 5 articles les plus lus.
   Le navigateur du lecteur prévient le site (js/lecture.js) : ça marche même si une extension met les pages en cache. */

const LN_DEMO_LECTURES = '_ln_lectures'; // le « _ » cache ce champ dans l'éditeur

/* L'adresse que le navigateur appelle : /wp-json/lndemo/v1/lecture/123 */
function ln_demo_lecture_route() {
  register_rest_route('lndemo/v1', '/lecture/(?P<id>\d+)', array(
    'methods'             => 'POST',
    'callback'            => 'ln_demo_compter_lecture',
    'permission_callback' => '__return_true', // public : les lecteurs n'ont pas de compte
  ));
}
add_action('rest_api_init', 'ln_demo_lecture_route');

function ln_demo_compter_lecture($requete) {
  global $wpdb;
  $rien = new WP_REST_Response(null, 204); // même réponse dans tous les cas : on ne donne aucun indice
  $id   = absint($requete['id']);

  // 1. Seulement un vrai article, publié et sans mot de passe.
  if (get_post_type($id) !== 'post' || get_post_status($id) !== 'publish' || post_password_required($id)) return $rien;

  // 2. Pas les robots.
  $navigateur = substr((string) $requete->get_header('user_agent'), 0, 300);
  if ($navigateur === '' || preg_match('/bot|crawl|spider|slurp|preview|headless|curl|wget|python/i', $navigateur)) return $rien;

  // 3. Une lecture par article, par visiteur et par jour. L'adresse IP est hachée, jamais gardée en clair.
  $ip       = $_SERVER['REMOTE_ADDR'] ?? '';
  $cle      = 'ln_lu_' . substr(wp_hash($ip . $navigateur . gmdate('Ymd')), 0, 20);
  $deja_lus = (array) (get_transient($cle) ?: array());
  if (in_array($id, $deja_lus, true)) return $rien;

  // 4. Au plus 100 lectures par heure pour une même connexion (plusieurs téléphones peuvent la partager).
  $cle_ip   = 'ln_ip_' . substr(wp_hash($ip . gmdate('YmdH')), 0, 20);
  $lectures = (int) get_transient($cle_ip);
  if ($lectures >= 100) return $rien;

  $deja_lus[] = $id;
  set_transient($cle, $deja_lus, DAY_IN_SECONDS);
  set_transient($cle_ip, $lectures + 1, HOUR_IN_SECONDS);

  // 5. +1 fait par la base elle-même : deux lecteurs au même instant comptent bien pour deux.
  add_post_meta($id, LN_DEMO_LECTURES, 0, true);
  $wpdb->query($wpdb->prepare(
    "UPDATE {$wpdb->postmeta} SET meta_value = meta_value + 1 WHERE post_id = %d AND meta_key = %s",
    $id, LN_DEMO_LECTURES
  ));
  wp_cache_delete($id, 'post_meta');
  return $rien;
}

/* Le script qui signale la lecture. Pas pour l'équipe du site : ses visites fausseraient le classement. */
function ln_demo_lecture_script() {
  if (!is_singular('post') || is_preview() || current_user_can('edit_posts')) return;
  $fichier = '/js/lecture.js';
  wp_enqueue_script('ln-demo-lecture', get_template_directory_uri() . $fichier, array(), filemtime(get_template_directory() . $fichier), array('strategy' => 'defer'));
  wp_add_inline_script('ln-demo-lecture', 'const lnLecture = ' . wp_json_encode(rest_url('lndemo/v1/lecture/' . get_queried_object_id())) . ';', 'before');
}
add_action('wp_enqueue_scripts', 'ln_demo_lecture_script');

/* Les plus lus parmi les articles des 30 derniers jours. S'il y en a trop peu, on regarde tout le site. */
function ln_demo_plus_lus($nombre = 5) {
  $demande = array(
    'posts_per_page' => $nombre,
    'has_password'   => false,
    'meta_query'     => array('lectures' => array('key' => LN_DEMO_LECTURES, 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC')),
    'orderby'        => array('lectures' => 'DESC', 'date' => 'DESC'),
  );
  $recents = ln_demo_articles($demande + array('date_query' => array(array('after' => '30 days ago'))));
  return $recents->post_count >= $nombre ? $recents : ln_demo_articles($demande);
}
