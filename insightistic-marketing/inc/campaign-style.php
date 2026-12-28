<?php
/**
 * Presentation assets for standalone WordPress campaign templates.
 *
 * These documents own their head and footer and intentionally skip wp_head()
 * and wp_footer(). Load only the shared presentation resources.
 *
 * @package Insightistic_Marketing
 */
defined( 'ABSPATH' ) || exit;

function insightistic_v4_campaign_assets() {
	$asset_base = INSIGHTISTIC_URI . '/assets/';
	foreach ( array( 'v4-foundation', 'v4-campaigns' ) as $stylesheet ) {
		$url = add_query_arg( 'ver', INSIGHTISTIC_MARKETING_VERSION, $asset_base . 'css/' . $stylesheet . '.css' );
		printf( '<link rel="stylesheet" href="%s">' . "\n", esc_url( $url ) );
	}
	$url = add_query_arg( 'ver', INSIGHTISTIC_MARKETING_VERSION, $asset_base . 'js/v4-preferences.js' );
	printf( '<script data-cfasync="false" bv-exclude="true" src="%s"></script>' . "\n", esc_url( $url ) );
}

function insightistic_v4_campaign_control( $part ) {
	if ( 'progress' === $part ) {
		echo '<div class="ins-v4-progress" aria-hidden="true"></div>';
	} else {
		get_template_part( 'template-parts/global/' . $part );
	}
}
