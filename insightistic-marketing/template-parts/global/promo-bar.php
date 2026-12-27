<?php
/** Dismissible, date-neutral announcement shared with the homepage. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$promo_url = function_exists( 'insightistic_promo_url' )
	? insightistic_promo_url()
	: 'https://appsumo.com/';
?>
<div
	id="ins-promo-bar"
	class="ins-promo-bar"
	role="region"
	aria-label="<?php esc_attr_e( 'AppSumo lifetime deal', 'insightistic-marketing' ); ?>"
	hidden
>
	<div class="ins-promo-bar__inner">
		<span class="ins-promo-bar__badge"><?php esc_html_e( 'LIFETIME DEAL', 'insightistic-marketing' ); ?></span>

		<p class="ins-promo-bar__text">
            <span class="ins-promo-bar__headline"><?php esc_html_e( 'Explore current Insightistic lifetime offers on AppSumo.', 'insightistic-marketing' ); ?></span>
        </p>
		<a class="ins-promo-bar__cta" href="<?php echo esc_url( $promo_url ); ?>" rel="noopener sponsored">
			<?php esc_html_e( 'Get the Lifetime Deal', 'insightistic-marketing' ); ?>
			<span aria-hidden="true">&rarr;</span>
		</a>

		<button
			type="button"
			class="ins-promo-bar__close"
			data-promo-dismiss
			aria-label="<?php esc_attr_e( 'Dismiss the AppSumo announcement', 'insightistic-marketing' ); ?>"
		>
			<span aria-hidden="true">&times;</span>
		</button>
	</div>
</div>
