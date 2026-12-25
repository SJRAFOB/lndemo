<?php
/**
 * Title: About page
 * Slug: lndemo/about
 * Categories: about
 * Description: Opening, mission, history, team and contact button. Use it with the "Wide page" template.
 */
// Une « composition » WordPress : des blocs prêts à insérer, puis modifiables dans l'éditeur sans toucher au code.
$images = get_template_directory_uri() . '/images/about/';
$equipe = array(
  array('editor', 'Adaeze Holloway-Obi', 'Editor-in-chief', 'Reads every headline aloud before it goes out.'),
  array('politics', 'Tobi Marchetti-Ade', 'Politics reporter', 'Explains a new law in the time it takes to drink a coffee.'),
  array('business', 'Halima Brooks-Sani', 'Business and money reporter', 'Turns market prices into advice you can use.'),
  array('health', 'Emeka Fairweather-Udo', 'Health and sports reporter', 'Asks doctors and coaches the same question: why?'),
  array('photo', 'Zainab Coker-Lune', 'Photo and video journalist', 'Arrives first, leaves last, never forgets a spare battery.'),
  array('web', 'Dayo Penrose-Alli', 'Web and IT manager', 'Keeps the site quick, safe and online.'),
);
?>
<!-- wp:group {"className":"about-une","layout":{"type":"default"}} -->
<div class="wp-block-group about-une"><!-- wp:group {"className":"about-une-texte","layout":{"type":"default"}} -->
<div class="wp-block-group about-une-texte"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">The news, clearly told.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>LN Reporters Démo is an unofficial redesign of a Nigerian news website, built as a hand-made WordPress theme. It keeps the same topics and makes them easier to find and read.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url($images . 'newsroom.svg'); ?>" alt="Illustration of three journalists at work in a newsroom"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"about-bloc about-mission","layout":{"type":"default"}} -->
<div class="wp-block-group about-bloc about-mission"><!-- wp:heading -->
<h2 class="wp-block-heading">What matters here</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"about-idees","layout":{"type":"default"}} -->
<div class="wp-block-group about-idees"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Checked first</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A second person reads each story before it is published.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Made for your phone</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Light pages, large text and no endless menus.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Room for faith</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Daily news and quiet reflection share the same home page.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"about-bloc about-histoire","layout":{"type":"default"}} -->
<div class="wp-block-group about-bloc about-histoire"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url($images . 'logo.png'); ?>" alt="LN Démo logo"/></figure>
<!-- /wp:image -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">How it all began</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>LN Reporters Démo was created in 2016, at a kitchen table in Lagos. Adaeze Holloway-Obi had a notebook, a borrowed laptop and one rule: if a neighbour cannot understand the story, write it again.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The first edition was a message sent to 40 friends. They passed it on. Within a year, readers were sending in their own questions, and the kitchen table became a small newsroom above a tailor’s shop.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Today six people cover politics, business, health, sports and faith. The notebook is still on the desk, and so is the rule.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"about-note"} -->
<p class="about-note">This story is invented for the demo. It is not the history of LN Reporters.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"about-bloc","layout":{"type":"default"}} -->
<div class="wp-block-group about-bloc"><!-- wp:heading -->
<h2 class="wp-block-heading">The team</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>These six people are invented for the demo. They are not the staff of LN Reporters.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"about-equipe","layout":{"type":"default"}} -->
<div class="wp-block-group about-equipe"><?php foreach ($equipe as $i => list($image, $nom, $role, $phrase)) : ?><?php if ($i) echo "\n\n"; ?><!-- wp:group {"className":"about-profil","layout":{"type":"default"}} -->
<div class="wp-block-group about-profil"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url($images . $image . '.svg'); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html($nom); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"about-role"} -->
<p class="about-role"><?php echo esc_html($role); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html($phrase); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"about-contact","layout":{"type":"default"}} -->
<div class="wp-block-group about-contact"><!-- wp:heading -->
<h2 class="wp-block-heading">Seen something we should cover?</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/contact/')); ?>">Contact us</a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/internships/')); ?>">See the internships</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
