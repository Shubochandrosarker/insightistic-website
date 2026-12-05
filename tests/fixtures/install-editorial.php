<?php
/**
 * CLI-only synthetic fixture; execute only in the disposable WordPress container.
 */
if ( PHP_SAPI !== 'cli' || getenv( 'WORDPRESS_DB_NAME' ) !== 'editorial' || getenv( 'WORDPRESS_DB_HOST' ) !== 'ins-editorial-db-20261205' ) {
	exit( 1 );
}
define( 'WP_INSTALLING', true );
$_SERVER['HTTP_HOST']   = '127.0.0.1:8099';
$_SERVER['REQUEST_URI'] = '/';
require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
if ( ! is_blog_installed() ) {
	wp_install( 'Local editorial fixture', 'fixture-admin', 'editorial@example.test', false, '', (string) getenv( 'INS_FIXTURE_PASSWORD' ) );
}
update_option( 'home', 'http://127.0.0.1:8099' );
update_option( 'siteurl', 'http://127.0.0.1:8099' );
update_option( 'permalink_structure', '/%postname%/' );
switch_theme( 'insightistic-marketing' );
if ( ! function_exists( 'insightistic_provision_public_pages' ) ) {
	require_once WP_CONTENT_DIR . '/themes/insightistic-marketing/functions.php';
}

insightistic_provision_public_pages();
$fixtures = array(
	'editorial-fixture' => array(
		'post_title'   => 'An editorial article with affiliate and product choices',
		'post_excerpt' => 'Read how your WooCommerce data has changed over time.',
		'post_content' => '<h2 id="existing-anchor">A &amp; B</h2><p>Proof paragraph.</p><span id="section-repeat"></span><h3>Repeat</h3><h3>Repeat</h3><h3 id="español">Guía en español</h3><aside><h2>Do not include me</h2></aside><h2>What should I check next?</h2>',
	),
	'editorial-no-affiliate' => array( 'post_title' => 'Article without recommendations', 'post_content' => '<p>Editorial body with no headings.</p>' ),
	'editorial-private' => array( 'post_title' => 'Password-protected article', 'post_excerpt' => 'Private article intro', 'post_password' => 'fixture-private', 'post_content' => '<h2>Restricted secret section</h2><h2>Restricted second section</h2>' ),
);
foreach ( $fixtures as $slug => $input ) {
	$old = get_page_by_path( $slug, OBJECT, 'post' );
	$id = wp_insert_post( array_merge( array( 'ID' => $old ? $old->ID : 0, 'post_name' => $slug, 'post_type' => 'post', 'post_status' => 'publish', 'post_author' => 1 ), $input ) );
	wp_set_object_terms( $id, 'Reconciliation', 'post_tag' );
	if ( in_array( $slug, array( 'editorial-fixture', 'editorial-private' ), true ) ) {
		update_post_meta( $id, '_insightistic_editorial_cards', array(
			array( 'type' => 'affiliate', 'title' => 'Fixture Host', 'description' => 'Synthetic promotion explanation.', 'url' => 'https://affiliate.example.test/visit?source=blog&currency=EUR' ),
			array( 'type' => 'appistic', 'title' => '', 'description' => '', 'url' => 'https://wrong.example.test/' ),
			array( 'type' => 'affiliate', 'title' => 'Bad destination', 'url' => 'javascript:alert(1)' ),
		) );
	}
}
flush_rewrite_rules();
echo "Synthetic posts installed.\n";
