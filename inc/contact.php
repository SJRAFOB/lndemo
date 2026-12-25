<?php
/* Formulaires de contact et de stage, sans extension.
   Trajet d'un message : vérifier -> nettoyer -> enregistrer dans l'admin -> prévenir par e-mail -> rediriger. */

/* Les messages reçus sont rangés dans l'admin. Seuls les administrateurs peuvent les lire. */
function ln_demo_messages_type() {
  $droit = 'manage_options';
  register_post_type('ln_message', array(
    'labels'       => array('name' => __('Messages', 'lndemo'), 'singular_name' => __('Message', 'lndemo')),
    'public'       => false,  // jamais visible sur le site
    'show_ui'      => true,
    'show_in_rest' => false,  // jamais visible dans l'API
    'menu_icon'    => 'dashicons-email',
    'supports'     => array('title', 'editor'),
    'capabilities' => array(
      'edit_post' => $droit, 'read_post' => $droit, 'delete_post' => $droit,
      'edit_posts' => $droit, 'edit_others_posts' => $droit, 'delete_posts' => $droit,
      'publish_posts' => $droit, 'read_private_posts' => $droit, 'create_posts' => 'do_not_allow',
    ),
  ));
}
add_action('init', 'ln_demo_messages_type');

/* Les deux formulaires de la page. Pour ajouter un champ, il suffit d'ajouter une ligne ici. */
function ln_demo_formulaires() {
  $nom   = array('label' => __('Name', 'lndemo'), 'type' => 'text', 'auto' => 'name', 'max' => 100, 'requis' => true, 'erreur' => __('Enter your name (100 characters at most).', 'lndemo'));
  $email = array('label' => __('Email', 'lndemo'), 'type' => 'email', 'auto' => 'email', 'max' => 100, 'requis' => true, 'erreur' => __('Enter a valid email address, such as name@example.com.', 'lndemo'));
  $texte = array('type' => 'textarea', 'min' => 10, 'max' => 5000, 'requis' => true, 'erreur' => __('Write a message of 10 to 5,000 characters.', 'lndemo'));

  return array(
    'contact' => array(
      'onglet' => __('Send a message', 'lndemo'),
      'bouton' => __('Send message', 'lndemo'),
      'merci'  => __('Message sent. Thank you for writing.', 'lndemo'),
      'champs' => array(
        'nom'     => $nom,
        'email'   => $email,
        'sujet'   => array('label' => __('Subject', 'lndemo'), 'type' => 'text', 'max' => 150, 'erreur' => __('Use 150 characters at most.', 'lndemo')),
        'message' => array('label' => __('Message', 'lndemo')) + $texte,
      ),
    ),
    'internship' => array(
      'onglet' => __('Apply for an internship', 'lndemo'),
      'bouton' => __('Send application', 'lndemo'),
      'merci'  => __('Application sent. Thank you for applying.', 'lndemo'),
      'champs' => array(
        'nom'       => $nom,
        'email'     => $email,
        'domaine'   => array('label' => __('Internship', 'lndemo'), 'type' => 'select', 'requis' => true, 'erreur' => __('Choose an internship from the list.', 'lndemo'),
          'choix'   => array('web' => __('Web design', 'lndemo'), 'graphic' => __('Graphic design', 'lndemo'))),
        'portfolio' => array('label' => __('Link to your work', 'lndemo'), 'type' => 'url', 'auto' => 'url', 'max' => 300, 'erreur' => __('Enter a full link, such as https://example.com.', 'lndemo')),
        'message'   => array('label' => __('Why do you want this internship?', 'lndemo')) + $texte,
      ),
    ),
  );
}

/* Quel formulaire afficher ? ?form=internship ouvre celui de stage. Toute autre valeur donne le formulaire de contact. */
function ln_demo_formulaire_actif() {
  $choix = $_POST['ln_contact'] ?? $_GET['form'] ?? '';
  return is_string($choix) && isset(ln_demo_formulaires()[$choix]) ? $choix : 'contact';
}

function ln_demo_formulaire_lien($type) {
  return $type === 'contact' ? get_permalink() : add_query_arg('form', $type, get_permalink());
}

/* Garde les erreurs et les valeurs saisies, pour les réafficher dans le formulaire. */
function ln_demo_contact_etat($nouveau = null) {
  static $etat = array('erreurs' => array(), 'valeurs' => array());
  if ($nouveau !== null) $etat = $nouveau;
  return $etat;
}

/* Nettoie une valeur selon le type du champ.
   sanitize_text_field enlève aussi les retours à la ligne (injection d'en-têtes d'e-mail). */
function ln_demo_champ_nettoyer($champ, $valeur) {
  switch ($champ['type']) {
    case 'email':    return sanitize_email($valeur);
    case 'url':      return esc_url_raw(trim($valeur), array('http', 'https')); // refuse javascript: et les autres
    case 'textarea': return sanitize_textarea_field($valeur);
    default:         return sanitize_text_field($valeur);
  }
}

/* Dit si la valeur nettoyée est acceptable. $brut sert à repérer un lien saisi mais refusé au nettoyage. */
function ln_demo_champ_valide($champ, $valeur, $brut) {
  if ($valeur === '') return empty($champ['requis']) && trim($brut) === '';
  if ($champ['type'] === 'email')  return (bool) is_email($valeur);
  if ($champ['type'] === 'select') return isset($champ['choix'][$valeur]); // seulement un choix de la liste
  if ($champ['type'] === 'url' && !wp_http_validate_url($valeur)) return false;
  $longueur = mb_strlen($valeur);
  return $longueur >= ($champ['min'] ?? 1) && $longueur <= $champ['max'];
}

function ln_demo_contact_traiter() {
  if (!is_page_template('templates/contact.php') || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !isset($_POST['ln_contact'])) return;

  // Un champ envoyé sous forme de tableau est refusé : on n'accepte que du texte.
  $lire = function ($champ) {
    $valeur = $_POST[$champ] ?? '';
    return is_string($valeur) ? wp_unslash($valeur) : '';
  };
  $type       = ln_demo_formulaire_actif();
  $formulaire = ln_demo_formulaires()[$type];
  $merci      = add_query_arg('envoye', '1', ln_demo_formulaire_lien($type)) . '#formulaire';

  // 1. Piège à robots : ce champ est invisible, un humain le laisse vide.
  if ($lire('ln_site') !== '') {
    wp_safe_redirect($merci);
    exit;
  }

  // 2. Nettoyer et vérifier chaque champ.
  $erreurs = array();
  $valeurs = array();
  if (!wp_verify_nonce($lire('ln_jeton'), 'ln_contact')) $erreurs['general'] = __('This form expired. Send it again.', 'lndemo');
  foreach ($formulaire['champs'] as $cle => $champ) {
    $brut          = $lire('ln_' . $cle);
    $valeurs[$cle] = ln_demo_champ_nettoyer($champ, $brut);
    if (!ln_demo_champ_valide($champ, $valeurs[$cle], $brut)) $erreurs[$cle] = $champ['erreur'];
  }

  // 3. Limite : 3 messages par quart d'heure. L'adresse IP est hachée, jamais gardée en clair.
  $cle_ip = 'ln_contact_' . substr(wp_hash($_SERVER['REMOTE_ADDR'] ?? ''), 0, 20);
  $envois = (int) get_transient($cle_ip);
  if (!$erreurs && $envois >= 3) $erreurs['general'] = __('Too many messages. Try again in 15 minutes.', 'lndemo');

  if (!$erreurs) {
    // 4. Écrire le message : une ligne par champ rempli.
    $lignes = array();
    foreach ($formulaire['champs'] as $cle => $champ) {
      if ($valeurs[$cle] === '') continue;
      $valeur   = $champ['type'] === 'select' ? $champ['choix'][$valeurs[$cle]] : $valeurs[$cle];
      $lignes[] = $champ['label'] . ($champ['type'] === 'textarea' ? "\n" : ' : ') . $valeur;
    }
    $texte = implode("\n\n", $lignes);

    // 5. Enregistrer, puis prévenir par e-mail.
    $id = wp_insert_post(wp_slash(array(
      'post_type'    => 'ln_message',
      'post_status'  => 'private',
      'post_title'   => $valeurs['nom'] . ' – ' . $formulaire['onglet'],
      'post_content' => esc_html($texte),
    )));
    if ($id) {
      set_transient($cle_ip, $envois + 1, 15 * MINUTE_IN_SECONDS);
      wp_mail(
        get_option('admin_email'),
        /* translators: %s: site name */
        sprintf(__('New message from %s', 'lndemo'), wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES)) . ' – ' . $formulaire['onglet'],
        $texte,
        array('Reply-To: ' . $valeurs['email'])
      );
      // 6. Rediriger : recharger la page n'envoie pas le message deux fois.
      wp_safe_redirect($merci);
      exit;
    }
    $erreurs['general'] = __('Your message was not saved. Try again.', 'lndemo');
  }
  ln_demo_contact_etat(array('erreurs' => $erreurs, 'valeurs' => $valeurs));
}
add_action('template_redirect', 'ln_demo_contact_traiter');
