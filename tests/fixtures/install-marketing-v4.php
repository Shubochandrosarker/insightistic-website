<?php
/**
 * Add the marketing V4 routes to the disposable editorial fixture.
 * Copy the two campaign plugins and Formistic to the fixture first.
 */
if ( PHP_SAPI !== 'cli' || 'editorial' !== getenv( 'WORDPRESS_DB_NAME' ) || 'ins-editorial-db-20261205' !== getenv( 'WORDPRESS_DB_HOST' ) ) {
	exit( 1 );
}

require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';

foreach ( array( 'insightistic-blackfriday-landing/insightistic-blackfriday-landing.php', 'formistic/formistic.php' ) as $plugin ) {
	$result = activate_plugin( $plugin );
	if ( is_wp_error( $result ) ) {
		throw new RuntimeException( $result->get_error_message() );
	}
}

$pages = array(
	'pricing'           => array( 'Pricing', 'pricing' ),
	'agency'            => array( 'Agency', 'agency' ),
	'about'             => array( 'About', 'about' ),
	'contact'           => array( 'Contact', 'contact' ),
	'privacy-policy'    => array( 'Privacy Policy', 'privacy' ),
	'ltd'               => array( 'Lifetime Deal', '' ),
	'giveaway'          => array( 'Giveaway', '' ),
	'blackfriday'       => array( 'Black Friday', '' ),
	'editorial-general' => array( 'General page', '' ),
);

foreach ( $pages as $slug => list( $title, $template ) ) {
	$page = get_page_by_path( $slug );
	$post = array(
		'post_title'  => $title,
		'post_name'   => $slug,
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_author' => 1,
	);
	if ( $page ) {
		$post['ID'] = $page->ID;
	}
	if ( 'blackfriday' === $slug ) {
		$post['import_id'] = 605; // The real campaign loader matches this known page ID.
	}
	if ( 'editorial-general' === $slug ) {
		$post['post_content'] = '<p>Synthetic general page.</p>';
	}
	if ( 'about' === $slug ) {
		$post['post_content'] = '<p>Legacy editor content used for the About template regression.</p><p>body.insx-theme .insx-about{max-width:1080px;margin:0 auto}</p>';
	}
	if ( 'contact' === $slug ) {
		$post['post_content'] = '<p>Legacy contact content used for the single-form regression.</p>[wpistic_contact_form]';
	}
	$id = wp_insert_post( $post, true );
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( $id->get_error_message() );
	}
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', 'page-templates/template-' . $template . '.php' );
	}
}
flush_rewrite_rules();

