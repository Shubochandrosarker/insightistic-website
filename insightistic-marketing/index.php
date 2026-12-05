<?php
/** Blog index / fallback archive. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
get_template_part( 'template-parts/content/blog-list' );
get_footer();
