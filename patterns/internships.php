<?php
/**
 * Title: Internships page
 * Slug: lndemo/internships
 * Categories: about
 * Description: Opening, two internships, how to apply and a button to the form. Use it with the "Wide page" template.
 */
$candidature = add_query_arg('form', 'internship', home_url('/contact/')); // ouvre directement le formulaire de stage
$stages = array(
  array('Web design', 'web', 'Work on the site itself, from the newsroom or from home.', array('Publish stories and pictures in WordPress', 'Write titles that search engines understand', 'Check that every page works on a phone', 'Find what is broken and help to repair it')),
  array('Graphic design', 'graphic', 'Give each story an image people remember, from home.', array('Draw covers for daily stories', 'Prepare posts for social networks', 'Design banners and video thumbnails', 'Keep the colours and logo consistent')),
);
$etapes = array(
  array('Choose', 'Pick the internship that matches what you want to learn.'),
  array('Show', 'Add a link to something you made. A school project is fine.'),
  array('Explain', 'Tell us in a few lines why you want to learn here.'),
);
?>
<!-- wp:group {"className":"about-une","layout":{"type":"default"}} -->
<div class="wp-block-group about-une"><!-- wp:group {"className":"about-une-texte","layout":{"type":"default"}} -->
<div class="wp-block-group about-une-texte"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Learn by doing.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Two internships for people who like to build things: one on the website, one on the images.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>This page is part of an unofficial demo. No internship is open here.</strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url(get_template_directory_uri() . '/images/about/internship.svg'); ?>" alt="Illustration of a desk with a website on a screen, a poster and a pot of pencils"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"about-bloc","layout":{"type":"default"}} -->
<div class="wp-block-group about-bloc"><!-- wp:heading -->
<h2 class="wp-block-heading">What you will do</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"stages","layout":{"type":"default"}} -->
<div class="wp-block-group stages"><?php foreach ($stages as list($nom, $code, $phrase, $taches)) : ?><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html($nom); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html($phrase); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><?php foreach ($taches as $tache) : ?><!-- wp:list-item -->
<li><?php echo esc_html($tache); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(add_query_arg('role', $code, $candidature) . '#formulaire'); ?>">Apply for <?php echo esc_html(strtolower($nom)); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"about-bloc","layout":{"type":"default"}} -->
<div class="wp-block-group about-bloc"><!-- wp:heading -->
<h2 class="wp-block-heading">How to apply</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"about-idees etapes","layout":{"type":"default"}} -->
<div class="wp-block-group about-idees etapes"><?php foreach ($etapes as $i => list($nom, $phrase)) : ?><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html(($i + 1) . '. ' . $nom); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html($phrase); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"about-contact","layout":{"type":"default"}} -->
<div class="wp-block-group about-contact"><!-- wp:heading -->
<h2 class="wp-block-heading">Try the application form</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url($candidature . '#formulaire'); ?>">Open the form</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
