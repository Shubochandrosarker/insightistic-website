<?php
/**
 * Plugin Name: Insightistic Giveaway Landing
 * Description: Serves the giveaway landing template only on the existing Giveaway page (slug: giveaway).
 * Version: 1.0.0
 * Author: WordPressistic LLC
 * Requires PHP: 7.4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render the campaign template whenever a published page with the slug
 * "giveaway" is requested. Keyed on the slug (not a hard-coded ID) so the
 * page can be recreated without touching this file. Preview requests keep
 * the normal editor view.
 */
add_filter(
	'template_include',
	static function ( $template ) {
		if ( ! is_main_query() || ! is_page() ) {
			return $template;
		}

		if ( 'giveaway' !== get_post_field( 'post_name' ) || is_preview() ) {
			return $template;
		}

		return __DIR__ . '/landing.php';
	},
	99
);

