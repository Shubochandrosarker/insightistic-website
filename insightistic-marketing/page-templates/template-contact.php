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
?>
<main id="main" class="ins-main ins-page-template ins-contact">
	<header class="ins-section ins-page-hero">
		<div class="ins-container ins-narrow ins-center">
			<p class="ins-eyebrow"><?php esc_html_e( 'Contact Insightistic', 'insightistic-marketing' ); ?></p>
			<h1 class="ins-page-hero__title"><?php esc_html_e( 'Talk to a human. Fast.', 'insightistic-marketing' ); ?></h1>
			<p class="ins-lead"><?php esc_html_e( 'Tell us what you are trying to connect, understand or improve. The Insightistic team replies within one business day.', 'insightistic-marketing' ); ?></p>
		</div>
	</header>

	<section class="ins-section" aria-labelledby="ins-contact-message-title">
		<div class="ins-container ins-contact__grid">
			<div class="ins-contact__form">
				<div class="ins-section__head">
					<p class="ins-eyebrow"><?php esc_html_e( 'Send a message', 'insightistic-marketing' ); ?></p>
					<h2 id="ins-contact-message-title"><?php esc_html_e( 'How can we help?', 'insightistic-marketing' ); ?></h2>
					<p class="ins-lead"><?php esc_html_e( 'Questions about the product, an integration, your account or a partnership are welcome.', 'insightistic-marketing' ); ?></p>
				</div>
				<div class="ins-panel-card">
					<h3><?php esc_html_e( 'Help us route your request', 'insightistic-marketing' ); ?></h3>
					<p><?php esc_html_e( 'For connection or reporting issues, include the site URL, the dashboard page, the date range and what you expected to see. For account access, describe where activation stopped.', 'insightistic-marketing' ); ?></p>
					<p><?php esc_html_e( 'Leave passwords, API keys, verification codes and full license codes out of the form.', 'insightistic-marketing' ); ?> <a href="<?php echo esc_url( home_url( '/knowledgebase/' ) ); ?>"><?php esc_html_e( 'Read the setup and troubleshooting guides', 'insightistic-marketing' ); ?></a></p>
				</div>
				<?php insightistic_formistic_form( 'contact' ); ?>
				<p class="ins-consent"><?php esc_html_e( 'By submitting this form, you agree to our', 'insightistic-marketing' ); ?> <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'insightistic-marketing' ); ?></a>.</p>
			</div>

			<aside class="ins-contact__aside" aria-label="Contact and account help">
				<div class="ins-panel-card">
					<h2><?php esc_html_e( 'Contact the team', 'insightistic-marketing' ); ?></h2>
					<p><strong><?php esc_html_e( 'Email', 'insightistic-marketing' ); ?></strong><br><a href="mailto:hello@insightistic.com">hello@insightistic.com</a></p>
					<p><?php esc_html_e( 'We usually reply within one business day.', 'insightistic-marketing' ); ?></p>
					<p><strong><?php esc_html_e( 'WhatsApp', 'insightistic-marketing' ); ?></strong><br><a href="https://wa.me/15055201914">+1 (505) 520-1914</a></p>
					<p><?php esc_html_e( 'Available Monday through Friday during US business hours.', 'insightistic-marketing' ); ?></p>
				</div>
				<div class="ins-panel-card">
					<h2><?php esc_html_e( 'Already a customer?', 'insightistic-marketing' ); ?></h2>
					<p><?php esc_html_e( 'Sign in to your dashboard or open a support request from inside your workspace so the team can see the relevant account context.', 'insightistic-marketing' ); ?></p>
					<p><a class="ins-btn ins-btn--ghost ins-btn--block" href="<?php echo esc_url( insightistic_login_url() ); ?>"><?php esc_html_e( 'Sign in', 'insightistic-marketing' ); ?></a></p>
					<p><a class="ins-btn ins-btn--brand ins-btn--block" href="<?php echo esc_url( insightistic_register_url() ); ?>"><?php esc_html_e( 'Start free', 'insightistic-marketing' ); ?></a></p>
				</div>
			</aside>
		</div>
	</section>
</main>
<?php
get_footer();

