<?php
/**
 * Trigger for the shared display preferences dialog.
 *
 * @package Insightistic_Marketing
 */
defined( 'ABSPATH' ) || exit;
?>
<button type="button" class="ins-v4-prefs-trigger" data-ins-v4-preferences aria-controls="ins-v4-preferences" aria-haspopup="dialog" aria-label="<?php esc_attr_e( 'Display preferences', 'insightistic-marketing' ); ?>" hidden>
	<svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round">
		<circle cx="12" cy="12" r="4"/>
		<path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/>
	</svg>
</button>
