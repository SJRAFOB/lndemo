<?php
/**
 * Title: Quotes page
 * Slug: lndemo/quotes
 * Categories: about
 * Description: Short sentences grouped by theme. Use it with the "Wide page" template.
 */
$themes = array(
  'On growth' => array(
    'A small step still changes where you stand.',
    'Roots do their best work where nobody claps.',
    'Ask the simple question. It is usually the one the room was waiting for.',
  ),
  'On truth' => array(
    'A fact does not hurry. Rumours do.',
    'If you cannot say who told you, wait before you tell others.',
    'Correcting a mistake costs a minute. Hiding it costs a name.',
  ),
  'On faith' => array(
    'Hope is getting the chairs ready before the guests confirm.',
    'Some prayers are answered with work to do.',
    'Patience is not silence. It is listening for longer.',
  ),
);
?>
<!-- wp:group {"className":"about-une citations-une","layout":{"type":"default"}} -->
<div class="wp-block-group about-une citations-une"><!-- wp:group {"className":"about-une-texte","layout":{"type":"default"}} -->
<div class="wp-block-group about-une-texte"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Quotes</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Short sentences to keep for the day. They were all written for this demo.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<?php foreach ($themes as $theme => $phrases) : ?><!-- wp:group {"className":"about-bloc","layout":{"type":"default"}} -->
<div class="wp-block-group about-bloc"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html($theme); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"about-idees citations","layout":{"type":"default"}} -->
<div class="wp-block-group about-idees citations"><?php foreach ($phrases as $phrase) : ?><!-- wp:quote {"className":"a-partager"} -->
<blockquote class="wp-block-quote a-partager"><!-- wp:paragraph -->
<p><?php echo esc_html($phrase); ?></p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<?php endforeach; ?>
