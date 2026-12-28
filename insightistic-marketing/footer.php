<?php
/**
 * Site footer + closing body.
 *
 * @package Insightistic_Marketing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'template-parts/global/footer-main' );

get_template_part( 'template-parts/global/preferences' );

wp_footer();
?>
</body>
</html>
