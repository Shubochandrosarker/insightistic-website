<?php
/** In-page setup instructions work even before the private staging content import. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$steps = array(
	array( __( 'Connect WordPress and WooCommerce', 'insightistic-marketing' ), __( 'From the Insightistic workspace, open the site connections and follow the WordPress connector instructions for the correct store. Once the first sync finishes, compare an individual WooCommerce order and its currency before interpreting a total.', 'insightistic-marketing' ) ),
	array( __( 'Connect Google Analytics and Search Console', 'insightistic-marketing' ), __( 'Choose the Google properties that correspond to your store. Use GA4 for measured visits and purchase events, Search Console for organic search, and WooCommerce for the orders themselves. Keep the source attached when sharing a number.', 'insightistic-marketing' ) ),
	array( __( 'Check revenue and refunds before reporting', 'insightistic-marketing' ), __( 'Use the same store time zone, reporting window and currency when comparing sources. Check refunds separately and only compare Stripe settlement dates with payout records. A gap is a reason to investigate, not to overwrite a store total.', 'insightistic-marketing' ) ),
	array( __( 'Use Agent JOLLEY and prepare a report', 'insightistic-marketing' ), __( 'Ask a narrow question about one store and date range. Open the cited records, verify any material change, and review totals and interpretation before exporting or sharing a report.', 'insightistic-marketing' ) ),
);
?>
<section class="ins-section ins-editorial-setup" id="setup-guides" aria-labelledby="ins-setup-heading">
	<div class="ins-container">
		<div class="ins-section__head">
			<p class="ins-eyebrow"><?php esc_html_e( 'Set up Insightistic', 'insightistic-marketing' ); ?></p>
			<h2 id="ins-setup-heading"><?php esc_html_e( 'From connecting a store to checking your first report', 'insightistic-marketing' ); ?></h2>
		</div>
		<ol class="ins-editorial-setup__steps">
			<?php foreach ( $steps as $step ) : ?>
				<li><h3><?php echo esc_html( $step[0] ); ?></h3><p><?php echo esc_html( $step[1] ); ?></p></li>
			<?php endforeach; ?>
		</ol>
		<a class="ins-link" href="<?php echo esc_url( home_url( '/integrations/' ) ); ?>"><?php esc_html_e( 'Browse supported connections', 'insightistic-marketing' ); ?></a>
	</div>
</section>
