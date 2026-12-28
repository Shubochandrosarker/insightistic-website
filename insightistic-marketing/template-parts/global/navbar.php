<?php
/**
 * Sticky, mobile-friendly site navigation.
 *
 * @package Insightistic_Marketing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// Use the homepage destinations in both layouts. Keep the owner's menu available below them on mobile.
$ins_links = array(
    '/features/'     => 'Features',
    '/integrations/' => 'Integrations',
    '/#showcase'     => 'Workspace',
    '/#tools'        => 'Free tools',
    '/pricing/'      => 'Pricing',
    '/changelog/'    => 'Changelog',
);
$ins_navigation = static function ( $class ) use ( $ins_links ) {
    printf( '<ul class="%s">', esc_attr( $class ) );
    foreach ( $ins_links as $path => $label ) {
        printf( '<li><a href="%s"%s>%s</a></li>', esc_url( home_url( $path ) ),
            is_page( trim( $path, '/' ) ) ? ' aria-current="page"' : '', esc_html( $label ) );
    }
    echo '</ul>';
};
?>
<div class="ins-v4-progress" aria-hidden="true"></div>
<header class="ins-header" id="ins-header">
	<div class="ins-container ins-header__inner">

		<div class="ins-header__brand">
			<a class="ins-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                <img width="34" height="34" decoding="async" class="ins-v4-mark" src="<?php echo esc_url( insightistic_asset_url( 'assets/images/insightistic-icon.png' ) ); ?>" alt="">
                <span><span class="ins-v4-name">Insightistic</span><span class="ins-v4-subtitle">AI Business Manager</span></span>
			</a>
		</div>

		<nav class="ins-nav" aria-label="<?php esc_attr_e( 'Primary', 'insightistic-marketing' ); ?>">
			<?php $ins_navigation( 'ins-menu' ); ?>
		</nav>

		<div class="ins-header__actions">
			<a class="ins-btn ins-btn--ghost ins-header__login" href="<?php echo esc_url( insightistic_login_url() ); ?>">
				<?php esc_html_e( 'Sign in', 'insightistic-marketing' ); ?>
			</a>
			<a class="ins-btn ins-btn--brand" href="<?php echo esc_url( insightistic_register_url() ); ?>">
				<?php esc_html_e( 'Start free', 'insightistic-marketing' ); ?>
			</a>
		</div>

		<?php get_template_part( 'template-parts/global/preferences-trigger' ); ?>

		<button class="ins-burger" id="ins-burger" aria-expanded="false" aria-controls="ins-mobile" aria-label="<?php esc_attr_e( 'Open menu', 'insightistic-marketing' ); ?>">
			<?php echo insightistic_icon( 'menu', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped — pre-escaped by insightistic_icon(). ?>
			<?php echo insightistic_icon( 'x', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
	</div>

	<!-- Mobile slide-down panel -->
	<div class="ins-mobile" id="ins-mobile" hidden>
		<nav aria-label="<?php esc_attr_e( 'Mobile', 'insightistic-marketing' ); ?>">
			<?php $ins_navigation( 'ins-mobile__menu' ); ?>
            <?php if ( has_nav_menu( 'primary' ) ) : ?>
                <details class="ins-v4-more"><summary><?php esc_html_e( 'More resources', 'insightistic-marketing' ); ?></summary>
                  <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'ins-mobile__menu', 'depth' => 2, 'fallback_cb' => false ) ); ?>
                </details>
            <?php endif; ?>
		</nav>
		<div class="ins-mobile__actions">
			<a class="ins-btn ins-btn--ghost" href="<?php echo esc_url( insightistic_login_url() ); ?>"><?php esc_html_e( 'Sign in', 'insightistic-marketing' ); ?></a>
			<a class="ins-btn ins-btn--brand" href="<?php echo esc_url( insightistic_register_url() ); ?>"><?php esc_html_e( 'Start free', 'insightistic-marketing' ); ?></a>
		</div>
	</div>
	<button class="ins-mobile__backdrop" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'insightistic-marketing' ); ?>" hidden></button>
</header>
