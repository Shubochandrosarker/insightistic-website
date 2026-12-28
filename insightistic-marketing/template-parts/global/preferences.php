<?php
/**
 * Shared website display preferences, opened only by an explicit click.
 *
 * @package Insightistic_Marketing
 */
defined( 'ABSPATH' ) || exit;
?>
<dialog class="ins-v4-dialog" id="ins-v4-preferences" aria-labelledby="ins-v4-preferences-title">
	<div class="ins-v4-dialog__head">
		<h2 id="ins-v4-preferences-title"><?php esc_html_e( 'Display preferences', 'insightistic-marketing' ); ?></h2>
		<form method="dialog">
			<button class="ins-v4-dialog__close" aria-label="<?php esc_attr_e( 'Close display preferences', 'insightistic-marketing' ); ?>" autofocus>&times;</button>
		</form>
	</div>
	<div class="ins-v4-dialog__body">
		<fieldset>
			<legend><?php esc_html_e( 'Theme', 'insightistic-marketing' ); ?></legend>
			<label><input type="radio" name="ins-v4-theme" value="paper" checked> <?php esc_html_e( 'Paper', 'insightistic-marketing' ); ?></label>
			<label><input type="radio" name="ins-v4-theme" value="ink"> <?php esc_html_e( 'Ink', 'insightistic-marketing' ); ?></label>
		</fieldset>
		<label><input type="checkbox" name="ins-v4-motion"> <?php esc_html_e( 'Reduce motion', 'insightistic-marketing' ); ?></label>
		<p><?php esc_html_e( 'Your device’s reduced-motion setting also applies.', 'insightistic-marketing' ); ?></p>
	</div>
</dialog>
