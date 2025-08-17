<?php

/**
 *
 * @link              https://github.com/d31a/faq-accordion
 * @since             1.0.0
 * @package           Faq_Accordion
 *
 * @wordpress-plugin
 * Plugin Name:       FAQ Accordion
 * Plugin URI:        https://github.com/d31a/faq-accordion
 * Description:      A lightweight, accessible FAQ accordion plugin. Add FAQs using the [faq_accordion] and [faq_item] shortcodes. Supports options like <code>first-item-open</code> and <code>close-on-open</code> for flexible behaviour. Built with progressive enhancement and ARIA support for accessibility.
 * Version:           1.0.0
 * Author:            Ben Bagley
 * Author URI:        http://benbagley.io
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       faq-accordion
 */

if (!defined('ABSPATH')) exit;

// constants
define('FAQ_ACCORDION_FILE', __FILE__);
define('FAQ_ACCORDION_DIR', plugin_dir_path(__FILE__));
define('FAQ_ACCORDION_URL', plugin_dir_url(__FILE__));
define('FAQ_ACCORDION_VER', '1.0.0');

//Memory store so that child shortcode can pass items to parent
function faq_items_reset()
{
	$GLOBALS['FAQ_ACCORDION_ITEMS'] = [];
}
function faq_items_push($q, $a)
{
	$GLOBALS['FAQ_ACCORDION_ITEMS'][] = ['q' => $q, 'a' => $a];
}
function faq_items_all()
{
	return $GLOBALS['FAQ_ACCORDION_ITEMS'] ?? [];
}


// register shortcodes for [faq_accordion] and [faq_item] on WordPress initiation
add_action('init', function () {
	add_shortcode('faq_accordion', 'faq_accordion_render_shortcode');
	add_shortcode('faq_item', 'faq_item_render_shortcode'); // [faq_item q="..."]Answer[/faq_item]
});


/**
 * [faq_item] callback
 */

function faq_item_render_shortcode($atts, $content = null)
{
	$atts = shortcode_atts(['q' => ''], $atts, 'faq_item');

	$q = (string) ($atts['q'] ?? '');
	$a = (string) ($content ?? '');

	// hand this item up to the parent
	faq_items_push($q, $a);

	// no-JS friendly markup (parent wraps everything)
	ob_start(); ?>
	<div class="faq-accordion__item">
		<h3 class="faq-accordion__heading">
			<button class="faq-accordion__button">
				<span class="faq-accordion__icon"></span>
				<span class="faq-accordion__question"><?php echo $q; ?></span>
			</button>
		</h3>
		<section class="faq-accordion__panel" role="region">
			<div class="faq-accordion__answer">
				<p><?php echo $a; ?></p>
			</div>
		</section>
	</div>
<?php
	return ob_get_clean();
}


function faq_accordion_render_shortcode($atts, $content = null)
{

	// Add attributes for different funcionality - close on opening new item & first item always open. Default behaviour is all items closed.
	// In JS we will create 'first-item-open' & 'close-on-open' classes
	$atts = shortcode_atts([
		'class' => '',
	], $atts, 'faq_accordion');

	// Render children and collect items from the child shortcode
	faq_items_reset();  // clear the in-memory store
	$raw = $content ?? '';

	// Remove <p> and <br> surrounding opening/closing [faq_item] tags
	$raw = preg_replace('/<p>\s*(\[(?:\/)?faq_item[^\]]*\])\s*<\/p>/i', '$1', $raw);
	$raw = preg_replace('/<br\s*\/?>\s*(\[(?:\/)?faq_item[^\]]*\])/i', '$1', $raw);
	$raw = preg_replace('/(\[(?:\/)?faq_item[^\]]*\])\s*<br\s*\/?>/i', '$1', $raw);

	$inner_markup = do_shortcode(shortcode_unautop($raw));  // renders [faq_item] blocks
	$items = faq_items_all();     // array of ['q' => ..., 'a' => ...]

	// If no child items were found, bail early
	if (empty($items)) {
		return '<div class="faq-accordion-empty">No FAQs found.</div>';
	}

	// Register + enqueue JS
	wp_register_script(
		'faq-accordion',
		FAQ_ACCORDION_URL . 'assets/faq-accordion.js',
		[],
		FAQ_ACCORDION_VER,
		true
	);

	wp_localize_script('faq-accordion', 'FAQAccordionData', [
		'items'    => $items,           // pass PHP array to JS 
		'selector' => '.faq-accordion', // hook for JS enhancement
		'atts'     => $atts,			// let JS see the attributes
	]);

	wp_enqueue_script('faq-accordion'); // enqueue the script to WordPress


	// Enqueue CSS only when shortcode is used
	wp_enqueue_style('faq-accordion', FAQ_ACCORDION_URL . 'assets/faq-accordion.css', [], FAQ_ACCORDION_VER);

	// Wrap the child markup and return
	return '<div class="faq-accordion ' . esc_attr($atts['class']) . '" data-faq-accordion>' .
		$inner_markup .
		'</div>';
}
