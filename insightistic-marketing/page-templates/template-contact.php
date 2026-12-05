<?php
/**
 * Template Name: Contact
 *
 * @package Insightistic_Marketing
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$preview = insightistic_contact_is_preview();
$topics  = insightistic_contact_topics();
?>
<main id="main" class="ins-main ins-page-template ins-contact ins-contact-studio">
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="ins-container">
			<?php insightistic_breadcrumbs(); ?>
			<div class="ins-contact-studio__grid">
				<a class="ins-contact-studio__close" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Back to Insightistic home', 'insightistic-marketing' ); ?>"><?php echo insightistic_icon( 'x', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<div class="ins-contact-studio__left">
					<header class="ins-contact-studio__hero">
						<p class="ins-contact-studio__kicker"><?php echo insightistic_icon( 'mail', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( '005 · Contact', 'insightistic-marketing' ); ?></p>
						<div class="ins-contact-studio__orb" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
						<h1><?php esc_html_e( 'Let’s talk about', 'insightistic-marketing' ); ?> <em><?php esc_html_e( 'your business.', 'insightistic-marketing' ); ?></em></h1>
						<p><?php esc_html_e( 'Get help with data connections and reporting, explore the right plan, or tell us what you’d like to see next.', 'insightistic-marketing' ); ?></p>
					</header>
					<aside aria-label="<?php esc_attr_e( 'Ways to get help', 'insightistic-marketing' ); ?>">
					<p class="ins-eyebrow"><?php esc_html_e( 'Where should we start?', 'insightistic-marketing' ); ?></p>
					<h2><?php esc_html_e( 'Find the right team.', 'insightistic-marketing' ); ?></h2>
					<div class="ins-contact-studio__topics">
						<?php foreach ( $topics as $slug => $topic ) : ?>
							<a class="ins-contact-studio__topic" href="#contact-message" <?php if ( $preview ) : ?>data-contact-topic="<?php echo esc_attr( $slug ); ?>"<?php endif; ?>>
								<span class="ins-contact-studio__icon"><?php echo insightistic_icon( $topic[2], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span><strong><?php echo esc_html( $topic[0] ); ?></strong><small><?php echo esc_html( $topic[1] ); ?></small></span>
								<?php echo insightistic_icon( 'arrow-right', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endforeach; ?>
					</div>
					<div class="ins-contact-studio__guide">
						<h3><?php esc_html_e( 'Prefer to look it up?', 'insightistic-marketing' ); ?></h3>
						<p><?php esc_html_e( 'Start with our WordPress connection, revenue and reporting guides.', 'insightistic-marketing' ); ?></p>
						<a class="ins-link" href="<?php echo esc_url( home_url( '/knowledgebase/' ) ); ?>"><?php esc_html_e( 'Open the Knowledgebase', 'insightistic-marketing' ); ?> <?php echo insightistic_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					</div>
					</aside>
				</div>
				<section class="ins-contact-studio__panel" id="contact-message" aria-labelledby="contact-message-title">
					<p class="ins-contact-studio__kicker"><?php echo insightistic_icon( 'mail', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Get in touch', 'insightistic-marketing' ); ?></p>
					<h2 id="contact-message-title"><?php esc_html_e( 'Send us', 'insightistic-marketing' ); ?> <em><?php esc_html_e( 'a message.', 'insightistic-marketing' ); ?></em></h2>
					<p><?php esc_html_e( 'Tell us what you’re trying to do and where you got stuck. Please don’t include passwords, API keys or license codes.', 'insightistic-marketing' ); ?></p>
					<?php if ( $preview ) : ?>
						<p class="ins-contact-studio__notice" id="contact-preview-notice"><?php esc_html_e( 'Staging preview. Use sample details only. This form validates your entry without sending or storing it.', 'insightistic-marketing' ); ?></p>
						<form class="ins-contact-studio__form" data-ins-contact-preview method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" aria-describedby="contact-preview-notice">
							<input type="hidden" name="action" value="insightistic_contact_preview">
							<?php wp_nonce_field( 'insightistic_contact_preview', 'preview_nonce', false ); ?>
							<div class="ins-contact-studio__fields">
								<label for="contact-name"><?php esc_html_e( 'Your name', 'insightistic-marketing' ); ?>
									<input id="contact-name" name="name" autocomplete="name" maxlength="100" required>
								</label>
								<label for="contact-email"><?php esc_html_e( 'Email', 'insightistic-marketing' ); ?>
									<input id="contact-email" name="email" type="email" autocomplete="email" maxlength="254" placeholder="reviewer@example.test" required>
								</label>
							</div>
							<label for="contact-topic"><?php esc_html_e( 'What can we help with?', 'insightistic-marketing' ); ?>
								<select name="topic" id="contact-topic" required>
									<option value=""><?php esc_html_e( 'Choose a topic', 'insightistic-marketing' ); ?></option>
									<?php foreach ( $topics as $slug => $topic ) : ?>
										<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $topic[0] ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label for="contact-details"><?php esc_html_e( 'Your message', 'insightistic-marketing' ); ?>
								<textarea id="contact-details" name="message" required minlength="12" maxlength="2000" rows="5"></textarea>
							</label>
							<label hidden aria-hidden="true">Website <input name="website" type="text" tabindex="-1" autocomplete="off"></label>
							<button class="ins-btn ins-btn--brand ins-contact-studio__submit" type="submit"><?php esc_html_e( 'Validate preview message', 'insightistic-marketing' ); ?> <?php echo insightistic_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
							<p class="ins-contact-studio__status" data-contact-status role="status" aria-live="polite" data-default-error="<?php esc_attr_e( 'Could not validate this preview. Nothing was sent.', 'insightistic-marketing' ); ?>"></p>
						</form>
					<?php else : ?>
						<?php insightistic_formistic_form( 'contact', __( 'Send us a message', 'insightistic-marketing' ) ); ?>
					<?php endif; ?>
					<a class="ins-contact-studio__privacy" href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy policy', 'insightistic-marketing' ); ?></a>
				</section>
			</div>
			<?php if ( ! $preview && trim( get_the_content() ) ) : ?>
				<div class="ins-contact-studio__content ins-prose">
					<?php
					$contact_content = str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) );
					echo preg_replace( '~<(/?)h1(?=[\s>])~i', '<$1h2', $contact_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Matches WordPress the_content() output.
					?>
				</div>
			<?php endif; ?>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
