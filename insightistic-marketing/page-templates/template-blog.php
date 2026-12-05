<?php
/**
 * Template Name: Blog listing
 *
 * WordPress uses index.php when this page is assigned as Settings > Reading's posts page.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$paged = max( 1, (int) get_query_var( 'paged' ) );
get_header();
get_template_part(
	'template-parts/content/blog-list',
	null,
	array( 'query' => new WP_Query( array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'has_password'   => false,
		'paged'          => $paged,
	) ) )
);
get_footer();
