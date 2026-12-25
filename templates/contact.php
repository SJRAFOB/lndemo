<?php
/* Template Name: Contact form */
get_header();
$formulaires = ln_demo_formulaires();
$actif       = ln_demo_formulaire_actif();
$etat        = ln_demo_contact_etat();
$erreurs     = $etat['erreurs'];
$valeurs     = $etat['valeurs'];
// Lien « Apply for web design » : le stage est déjà choisi (la liste refuse toute valeur inconnue).
if (!$valeurs && isset($_GET['role']) && is_string($_GET['role'])) $valeurs['domaine'] = sanitize_key($_GET['role']);
$premiere_erreur = array_key_first(array_diff_key($erreurs, array('general' => 1)));
$reseaux     = ln_demo_reseaux();
$courriel    = ln_demo_reglage('ln_email');
$telephone   = ln_demo_reglage('ln_telephone');
?>
<main id="contenu">
<?php while (have_posts()) : the_post(); ?>
  <article <?php post_class('article page-contact'); ?>>
    <header class="article-entete"><h1><?php echo wp_kses_post(ln_demo_titre()); ?></h1></header>
    <div class="contenu"><?php the_content(); ?></div>

    <div class="contact-zones">
      <div id="formulaire" class="contact">
        <?php /* Le choix du formulaire : de simples liens, donc ça marche même sans JavaScript. */ ?>
        <nav class="contact-choix" aria-label="<?php esc_attr_e('Choose a form', 'lndemo'); ?>">
          <?php foreach ($formulaires as $type => $formulaire) : ?>
            <a href="<?php echo esc_url(ln_demo_formulaire_lien($type)); ?>#formulaire"<?php if ($type === $actif) echo ' aria-current="true"'; ?>><?php echo esc_html($formulaire['onglet']); ?></a>
          <?php endforeach; ?>
        </nav>

        <?php if (isset($_GET['envoye']) && !$erreurs) : ?>
          <p class="avis avis-ok" role="status"><?php echo esc_html($formulaires[$actif]['merci']); ?></p>
        <?php else : ?>
          <?php if ($erreurs) : ?>
            <p class="avis avis-erreur" role="alert"><?php echo esc_html($erreurs['general'] ?? __('Your message was not sent. Check the fields below.', 'lndemo')); ?></p>
          <?php endif; ?>
          <form method="post" action="<?php echo esc_url(ln_demo_formulaire_lien($actif)); ?>#formulaire">
            <input type="hidden" name="ln_contact" value="<?php echo esc_attr($actif); ?>">
            <?php wp_nonce_field('ln_contact', 'ln_jeton'); // jeton de sécurité contre les envois depuis un autre site ?>
            <p class="piege" aria-hidden="true"><label>Website <input type="text" name="ln_site" tabindex="-1" autocomplete="off"></label></p>
            <?php foreach ($formulaires[$actif]['champs'] as $cle => $champ) :
              $valeur    = $valeurs[$cle] ?? '';
              $attributs = sprintf('id="ln_%1$s" name="ln_%1$s" autocomplete="%2$s"', esc_attr($cle), esc_attr($champ['auto'] ?? 'off'));
              if (!empty($champ['requis'])) $attributs .= ' required';
              if (isset($champ['max']))     $attributs .= sprintf(' maxlength="%d"', $champ['max']);
              if (isset($champ['min']))     $attributs .= sprintf(' minlength="%d"', $champ['min']);
              if (isset($erreurs[$cle]))    $attributs .= sprintf(' aria-invalid="true" aria-describedby="erreur-%s"', esc_attr($cle));
              if ($cle === $premiere_erreur) $attributs .= ' autofocus'; // le curseur va sur le premier champ à corriger ?>
              <p>
                <label for="ln_<?php echo esc_attr($cle); ?>"><?php echo esc_html($champ['label']); ?><?php if (empty($champ['requis'])) : ?> <small><?php esc_html_e('(optional)', 'lndemo'); ?></small><?php endif; ?></label>
                <?php if ($champ['type'] === 'textarea') : ?>
                  <textarea <?php echo $attributs; ?> rows="7"><?php echo esc_textarea($valeur); ?></textarea>
                <?php elseif ($champ['type'] === 'select') : ?>
                  <select <?php echo $attributs; ?>>
                    <option value=""><?php esc_html_e('Choose', 'lndemo'); ?></option>
                    <?php foreach ($champ['choix'] as $code => $nom) : ?>
                      <option value="<?php echo esc_attr($code); ?>"<?php selected($valeur, $code); ?>><?php echo esc_html($nom); ?></option>
                    <?php endforeach; ?>
                  </select>
                <?php else : ?>
                  <input type="<?php echo esc_attr($champ['type']); ?>" <?php echo $attributs; ?> value="<?php echo esc_attr($valeur); ?>">
                <?php endif; ?>
                <?php if (isset($erreurs[$cle])) : ?><span class="erreur" id="erreur-<?php echo esc_attr($cle); ?>"><?php echo esc_html($erreurs[$cle]); ?></span><?php endif; ?>
              </p>
            <?php endforeach; ?>
            <button type="submit"><?php echo esc_html($formulaires[$actif]['bouton']); ?></button>
          </form>
        <?php endif; ?>
      </div>

      <?php if ($reseaux || $courriel || $telephone) : ?>
      <aside class="contact-reseaux">
        <h2><?php esc_html_e('Contact LN Reporters', 'lndemo'); ?></h2>
        <ul>
          <?php if ($courriel) : ?>
            <li><a href="<?php echo esc_url('mailto:' . $courriel); ?>"><span><?php esc_html_e('Email', 'lndemo'); ?><small><?php echo esc_html($courriel); ?></small></span></a></li>
          <?php endif; ?>
          <?php if ($telephone) : ?>
            <li><a href="<?php echo esc_url('tel:' . preg_replace('/[^0-9+]/', '', $telephone)); ?>"><span><?php esc_html_e('Phone', 'lndemo'); ?><small><?php echo esc_html($telephone); ?></small></span></a></li>
          <?php endif; ?>
          <?php foreach ($reseaux as $nom => $lien) : ?>
            <li><a href="<?php echo esc_url($lien); ?>" target="_blank" rel="noopener"><?php echo esc_html($nom); ?><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg></a></li>
          <?php endforeach; ?>
        </ul>
      </aside>
      <?php endif; ?>
    </div>
  </article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
