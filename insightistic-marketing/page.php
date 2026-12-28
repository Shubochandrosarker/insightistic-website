<?php
/**
 * Default page template.
 *
 * @package Insightistic_Marketing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main" class="ins-main ins-page-single">
	<div class="ins-container ins-narrow">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<?php insightistic_breadcrumbs(); ?>
			<header class="ins-page-header">
				<h1 class="ins-page-title"><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="ins-page-featured"><?php the_post_thumbnail( 'insightistic-wide', array( 'class' => 'ins-rounded' ) ); ?></div>
			<?php endif; ?>

            <?php if ( is_page( 'product-tour' ) ) : ?>
                <section class="ins-section">
                    <p class="ins-lead">Start with a website, choose a reporting period and check which sources are connected. Use the workspace tour to see the screens before connecting an account.</p>
                    <h2>Explore the workflow</h2>
                    <ol>
                        <li>Review site traffic and search performance alongside store activity.</li>
                        <li>Investigate a change in rankings, page speed or orders with the relevant source open.</li>
                        <li>Use the evidence to prepare a report or review a suggestion from Agent JOLLEY.</li>
                    </ol>
                    <a class="ins-btn ins-btn--brand" href="<?php echo esc_url( home_url( '/#showcase' ) ); ?>">Open the workspace tour</a>
                </section>
            <?php elseif ( is_page( 'jolly-podcast' ) ) : ?>
                <p class="ins-lead">Explore how Agent JOLLEY helps interpret search, traffic and store data. Use the guides below to follow the workflow in your own account.</p>
                <p><a href="<?php echo esc_url( home_url( '/ai-insights/' ) ); ?>">Explore AI insights</a> · <a href="<?php echo esc_url( home_url( '/knowledgebase/' ) ); ?>">Read the knowledgebase</a></p>
            <?php endif; ?>
			<div class="ins-prose">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<nav class="ins-page-links">' . esc_html__( 'Pages:', 'insightistic-marketing' ),
						'after'  => '</nav>',
					)
				);
				?>
			</div>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
