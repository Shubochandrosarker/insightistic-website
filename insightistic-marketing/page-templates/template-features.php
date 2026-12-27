<?php
/**
 * Template Name: Features
 *
 * @package Insightistic_Marketing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main" class="ins-main ins-page-template">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="ins-section ins-page-hero">
			<div class="ins-container ins-narrow ins-center">
				<p class="ins-eyebrow"><?php esc_html_e( 'Features', 'insightistic-marketing' ); ?></p>
				<h1 class="ins-page-hero__title"><?php esc_html_e( 'Track search, traffic and store performance together', 'insightistic-marketing' ); ?></h1>
                <p class="ins-lead"><?php echo esc_html( has_excerpt() ? get_the_excerpt() : 'Check which pages bring visitors, how orders and refunds affect revenue, and where your site needs attention.' ); ?></p>
                <div class="ins-hero__actions ins-center">
                    <a class="ins-btn ins-btn--brand" href="<?php echo esc_url( home_url( '/#showcase' ) ); ?>">See the workspace</a>
                    <a class="ins-btn ins-btn--ghost" href="<?php echo esc_url( home_url( '/integrations/' ) ); ?>">Explore integrations</a>
                </div>
			</div>
		</header>
		<?php if ( trim( get_the_content() ) ) : ?><div class="ins-container ins-narrow ins-prose"><?php the_content(); ?></div><?php endif; ?>
	<?php endwhile; ?>

	<?php
	get_template_part( 'template-parts/sections/features' );
	get_template_part( 'template-parts/sections/woo-insights' );
	get_template_part( 'template-parts/sections/ai-insights' );
	get_template_part( 'template-parts/sections/reports' );
	get_template_part( 'template-parts/sections/connector' );
	get_template_part( 'template-parts/sections/final-cta' );
	?>
</main>
<?php
get_footer();
