<?php
/**
 * Template Name: About
 *
 * @package Insightistic_Marketing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main" class="ins-main ins-page-template ins-about">
	<header class="ins-section ins-page-hero">
		<div class="ins-container ins-narrow ins-center">
			<p class="ins-eyebrow"><?php esc_html_e( 'About Insightistic', 'insightistic-marketing' ); ?></p>
			<h1 class="ins-page-hero__title"><?php esc_html_e( 'A clearer view of the whole business', 'insightistic-marketing' ); ?></h1>
			<p class="ins-lead"><?php esc_html_e( 'Insightistic brings business signals into one workspace, then helps teams see what changed, why it matters and what deserves attention next.', 'insightistic-marketing' ); ?></p>
		</div>
	</header>

	<section class="ins-section" aria-labelledby="ins-about-story-title">
		<div class="ins-container">
			<div class="ins-section__head ins-narrow">
				<p class="ins-eyebrow"><?php esc_html_e( 'Our purpose', 'insightistic-marketing' ); ?></p>
				<h2 id="ins-about-story-title"><?php esc_html_e( 'From scattered reports to useful decisions', 'insightistic-marketing' ); ?></h2>
				<p class="ins-lead"><?php esc_html_e( 'Growing teams work across analytics, search, website health, commerce and client reporting. Insightistic helps connect those signals so people can investigate a change without stitching together another set of dashboards.', 'insightistic-marketing' ); ?></p>
			</div>
			<div class="ins-grid ins-grid--features" aria-label="How Insightistic helps teams">
				<article class="ins-feature">
					<h3><?php esc_html_e( 'See the business together', 'insightistic-marketing' ); ?></h3>
					<p><?php esc_html_e( 'Bring the website, search, store and connected business data your team uses into a shared operating view.', 'insightistic-marketing' ); ?></p>
				</article>
				<article class="ins-feature">
					<h3><?php esc_html_e( 'Follow the evidence', 'insightistic-marketing' ); ?></h3>
					<p><?php esc_html_e( 'Review where a metric comes from and what changed before deciding how to respond.', 'insightistic-marketing' ); ?></p>
				</article>
				<article class="ins-feature">
					<h3><?php esc_html_e( 'Use AI with context', 'insightistic-marketing' ); ?></h3>
					<p><?php esc_html_e( 'Agent JOLLEY explains patterns from connected sources and offers a next step for a person to review.', 'insightistic-marketing' ); ?></p>
				</article>
				<article class="ins-feature">
					<h3><?php esc_html_e( 'Keep people in control', 'insightistic-marketing' ); ?></h3>
					<p><?php esc_html_e( 'Teams choose their connections, review recommendations and decide what action to take.', 'insightistic-marketing' ); ?></p>
				</article>
			</div>
		</div>
	</section>

	<section class="ins-section ins-about-trust" aria-labelledby="ins-about-trust-title">
		<div class="ins-container ins-narrow">
			<p class="ins-eyebrow"><?php esc_html_e( 'Who builds Insightistic', 'insightistic-marketing' ); ?></p>
			<h2 id="ins-about-trust-title"><?php esc_html_e( 'Product decisions grounded in real operating work', 'insightistic-marketing' ); ?></h2>
			<p class="ins-lead"><?php
				$author = insightistic_editorial_author();
				printf(
					esc_html__( '%1$s is the %2$s behind Insightistic. The product is developed by WordPressistic LLC as part of a practical software ecosystem for businesses and agencies.', 'insightistic-marketing' ),
					esc_html( $author['name'] ),
					esc_html( $author['title'] )
				);
			?></p>
			<p class="ins-about-entity"><?php
				$details = insightistic_business_details();
				printf(
					esc_html__( 'Operator: %1$s · %2$s · Entity ID %3$s', 'insightistic-marketing' ),
					esc_html( $details['legal_name'] ),
					esc_html( $details['city'] . ', ' . $details['state'] . ' ' . $details['postal_code'] ),
					esc_html( $details['entity_id'] )
				);
			?></p>
		</div>
	</section>

	<?php
	// Legacy editor content is intentionally not rendered here. It contains a
	// pasted CSS block. The source remains intact in WordPress for rollback.
	get_template_part( 'template-parts/sections/features' );
	get_template_part( 'template-parts/sections/final-cta' );
	?>
</main>
<?php
get_footer();

