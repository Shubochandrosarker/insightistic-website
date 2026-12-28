<?php
/**
 * Single blog article.
 *
 * @package Insightistic_Marketing
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="ins-main ins-single ins-editorial">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		$restricted = post_password_required();
		$content = str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) );
        // The template supplies the page title. Keep in-article headings in the outline.
        if ( ! $restricted && false !== stripos( $content, '<h1' ) ) {
            $content = preg_replace( '~<(/?)h1(?=[\s>])~i', '<$1h2', $content );
        }
		list( $content, $outline ) = $restricted ? array( $content, array() ) : insightistic_editorial_outline( $content );
		$cards = $restricted ? array() : insightistic_editorial_cards( get_the_ID() );
		$categories = get_the_category();
		$hero_theme = abs( crc32( (string) get_post_field( 'post_name' ) ) % 4 );
		?>
		<div class="ins-container">
			<?php insightistic_breadcrumbs(); ?>
			<article <?php post_class( 'ins-article' ); ?>>
				<header class="ins-article__hero" data-editorial-accent="<?php echo esc_attr( $hero_theme ); ?>">
					<div class="ins-article__intro">
						<p class="ins-eyebrow"><?php echo esc_html( $categories ? $categories[0]->name : __( 'Insightistic Journal', 'insightistic-marketing' ) ); ?></p>
						<h1 class="ins-article__title"><?php the_title(); ?></h1>
						<?php if ( ! $restricted && has_excerpt() ) : ?>
							<p class="ins-lead"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
						<?php endif; ?>
						<?php insightistic_post_meta(); ?>
					</div>
					<?php if ( ! $restricted && has_post_thumbnail() ) : ?>
						<figure class="ins-article__featured"><?php the_post_thumbnail( 'insightistic-wide', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></figure>
					<?php else : ?>
						<div class="ins-article__art" aria-hidden="true">
							<?php echo insightistic_icon( array( 'bar-chart', 'file-text', 'globe', 'sparkles' )[ $hero_theme ], 72 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					<?php endif; ?>
				</header>

				<div class="ins-editorial__layout<?php echo $cards ? '' : ' ins-editorial__layout--reading'; ?>">
					<div class="ins-editorial__reading">
						<?php if ( count( $outline ) >= 2 ) : ?>
							<details class="ins-article__contents" open>
								<summary><?php esc_html_e( 'On this page', 'insightistic-marketing' ); ?></summary>
								<nav aria-label="<?php esc_attr_e( 'Article contents', 'insightistic-marketing' ); ?>">
									<ol>
										<?php foreach ( $outline as $heading ) : ?>
											<li class="<?php echo 3 === $heading['level'] ? 'ins-article__subsection' : ''; ?>">
												<a href="#<?php echo esc_attr( rawurlencode( $heading['id'] ) ); ?>"><?php echo esc_html( $heading['label'] ); ?></a>
											</li>
										<?php endforeach; ?>
									</ol>
								</nav>
							</details>
						<?php endif; ?>
						<div class="ins-prose ins-article__body">
							<?php
							echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Same trusted rendered body as the_content().
							wp_link_pages( array(
								'before' => '<nav class="ins-page-links">' . esc_html__( 'Pages:', 'insightistic-marketing' ),
								'after'  => '</nav>',
							) );
							?>
						</div>
						<?php if ( ! $restricted && has_tag() ) : ?>
							<nav class="ins-article__tags" aria-label="<?php esc_attr_e( 'Article topics', 'insightistic-marketing' ); ?>">
								<?php echo wp_kses_post( get_the_tag_list( '<ul class="ins-tags"><li>', '</li><li>', '</li></ul>' ) ); ?>
							</nav>
						<?php endif; ?>
					</div>
					<?php if ( $cards ) : ?>
						<aside class="ins-editorial__aside" aria-labelledby="ins-recommended-tools">
							<h2 id="ins-recommended-tools"><?php esc_html_e( 'Tools for this topic', 'insightistic-marketing' ); ?></h2>
							<?php foreach ( $cards as $card ) : ?>
								<section class="ins-editorial__card">
									<?php if ( $card['image'] && wp_attachment_is_image( $card['image'] ) ) : ?>
										<?php echo wp_get_attachment_image( $card['image'], 'medium', false, array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core image builder. ?>
									<?php endif; ?>
									<?php if ( 'affiliate' === $card['type'] ) : ?>
										<p class="ins-editorial__disclosure"><?php esc_html_e( 'Affiliate link. We may earn a commission if you buy.', 'insightistic-marketing' ); ?></p>
									<?php elseif ( 'resource' !== $card['type'] ) : ?>
										<p class="ins-editorial__disclosure"><?php esc_html_e( 'From the WordPressistic ecosystem', 'insightistic-marketing' ); ?></p>
									<?php endif; ?>
									<h3><a href="<?php echo esc_url( $card['url'] ); ?>"<?php echo 'affiliate' === $card['type'] ? ' rel="sponsored nofollow"' : ''; ?>><?php echo esc_html( $card['title'] ); ?></a></h3>
									<?php if ( $card['description'] ) : ?>
										<p><?php echo esc_html( $card['description'] ); ?></p>
									<?php endif; ?>
								</section>
							<?php endforeach; ?>
						</aside>
					<?php endif; ?>
				</div>
			</article>

			<?php
			$cats = $restricted ? array() : wp_get_post_categories( get_the_ID() );
			if ( $cats ) {
				$related = new WP_Query( array(
					'category__in'        => $cats,
					'post__not_in'        => array( get_the_ID() ),
					'posts_per_page'      => 3,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
					'has_password'        => false,
				) );
				if ( $related->have_posts() ) :
					?>
					<section class="ins-related" aria-label="<?php esc_attr_e( 'Related posts', 'insightistic-marketing' ); ?>">
						<h2 class="ins-related__title"><?php esc_html_e( 'Related reading', 'insightistic-marketing' ); ?></h2>
						<div class="ins-grid ins-grid--posts">
							<?php while ( $related->have_posts() ) : $related->the_post(); ?>
								<?php get_template_part( 'template-parts/content/post-card' ); ?>
							<?php endwhile; ?>
						</div>
					</section>
					<?php
					wp_reset_postdata();
				endif;
			}
			if ( ! $restricted && ( comments_open() || get_comments_number() ) ) {
				comments_template();
			}
			?>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
