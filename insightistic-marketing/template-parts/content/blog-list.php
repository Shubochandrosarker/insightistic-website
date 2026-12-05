<?php
/** Blog archive with the same layout for the assigned posts page or a standalone Blog. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$listing = $args['query'] ?? $GLOBALS['wp_query'];
$heading = insightistic_current_title();
if ( is_home() ) {
	$page_id = (int) get_option( 'page_for_posts' );
	$heading = $page_id ? get_the_title( $page_id ) : __( 'Blog', 'insightistic-marketing' );
}
?>
<main id="main" class="ins-main ins-blog ins-editorial">
	<div class="ins-container">
		<?php insightistic_breadcrumbs(); ?>
		<header class="ins-editorial-landing">
			<p class="ins-eyebrow"><?php esc_html_e( 'Insightistic Journal', 'insightistic-marketing' ); ?></p>
			<h1 class="ins-page-title"><?php echo esc_html( $heading ?: __( 'Blog', 'insightistic-marketing' ) ); ?></h1>
			<p class="ins-lead"><?php esc_html_e( 'Free walkthroughs, research and product updates for WordPress and WooCommerce teams.', 'insightistic-marketing' ); ?></p>
			<ul><li><a class="ins-btn ins-btn--ghost" href="<?php echo esc_url( home_url( '/knowledgebase/' ) ); ?>"><?php esc_html_e( 'Find a setup guide', 'insightistic-marketing' ); ?></a></li></ul>
		</header>
		<div class="ins-blog__layout">
			<div class="ins-blog__main">
				<?php if ( $listing->have_posts() ) : ?>
					<div class="ins-grid ins-grid--posts">
						<?php while ( $listing->have_posts() ) : $listing->the_post(); ?>
							<?php get_template_part( 'template-parts/content/post-card' ); ?>
						<?php endwhile; ?>
					</div>
					<?php if ( $listing === $GLOBALS['wp_query'] ) : ?>
						<?php insightistic_pagination(); ?>
					<?php else : ?>
						<?php
						wp_reset_postdata();
						$links = paginate_links( array(
							'current'   => max( 1, (int) get_query_var( 'paged' ) ),
							'total'     => (int) $listing->max_num_pages,
							'type'      => 'list',
							'prev_text' => __( 'Previous', 'insightistic-marketing' ),
							'next_text' => __( 'Next', 'insightistic-marketing' ),
						) );
						if ( $links ) {
							echo '<nav class="ins-pagination" aria-label="' . esc_attr__( 'Posts navigation', 'insightistic-marketing' ) . '">' . wp_kses_post( $links ) . '</nav>';
						}
						?>
					<?php endif; ?>
				<?php else : ?>
					<p class="ins-empty"><?php esc_html_e( 'No posts yet. You can start with the setup guides in the Knowledgebase.', 'insightistic-marketing' ); ?></p>
				<?php endif; ?>
			</div>
			<aside class="ins-blog__sidebar" aria-label="<?php esc_attr_e( 'Blog sidebar', 'insightistic-marketing' ); ?>">
				<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
					<?php dynamic_sidebar( 'blog-sidebar' ); ?>
				<?php else : ?>
					<div class="widget ins-sidebar-cta">
						<h2 class="widget-title"><?php esc_html_e( 'Keep up with Insightistic', 'insightistic-marketing' ); ?></h2>
						<p><?php esc_html_e( 'Get product developments and useful ideas for running a WordPress business.', 'insightistic-marketing' ); ?></p>
						<div class="ins-sidebar-newsletter"><?php insightistic_formistic_form( 'newsletter' ); ?></div>
					</div>
				<?php endif; ?>
			</aside>
		</div>
	</div>
</main>
