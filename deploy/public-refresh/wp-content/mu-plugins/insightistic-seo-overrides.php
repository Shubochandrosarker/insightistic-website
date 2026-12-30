<?php
/**
 * Plugin Name: Insightistic SEO Overrides
 * Description: Keeps the live marketing site schema and editorial metadata valid while the versioned theme is deployed.
 * Version:     1.3.3
 * Author:      WordPressistic
 * License:     GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Keep marketing routes on a stable, correctly-sized first-party share image.
 * Editorial posts retain their own featured artwork for article previews.
 */
function insightistic_live_featured_share_image() {
	if ( is_front_page() || is_page() || is_home() ) {
		$path = 'assets/images/insightistic-share-v4-2026-12-28.png';
		$url  = function_exists( 'insightistic_asset_url' )
			? insightistic_asset_url( $path )
			: get_template_directory_uri() . '/' . $path;

		return array(
			'url'    => $url,
			'width'  => 1200,
			'height' => 630,
			'alt'    => 'Insightistic brings business analytics, search visibility and website health together with Agent JOLLEY.',
		);
	}

	$id = 0;
	if ( is_singular() ) {
		$id = get_queried_object_id();
	}

	$attachment_id = $id ? get_post_thumbnail_id( $id ) : 0;
	$src = $attachment_id ? wp_get_attachment_image_src( $attachment_id, 'full' ) : false;
	if ( ! $src || 'https' !== wp_parse_url( $src[0], PHP_URL_SCHEME ) ) {
		return array();
	}
	return array(
		'url' => $src[0],
		'width' => (int) $src[1],
		'height' => (int) $src[2],
		'alt' => trim( wp_strip_all_tags( (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) ),
	);
}
add_filter( 'seoistic/schema_nodes', static function ( $nodes ) {
	if ( ! is_singular( 'post' ) ) {
		return $nodes;
	}
	$featured = insightistic_live_featured_share_image();
	if ( ! $featured ) {
		return $nodes;
	}
	foreach ( $nodes as &$node ) {
		if ( array_intersect( array( 'Article', 'BlogPosting' ), (array) ( $node['@type'] ?? array() ) ) ) {
			$node['image'] = $featured['url'];
		}
	}
	unset( $node );
	return $nodes;
}, 60 );

/** Use a stable first-party image for Product and Organization schema. */
function insightistic_live_seo_image() {
	if ( function_exists( 'insightistic_asset_url' ) ) {
		return insightistic_asset_url( 'assets/images/insightistic-brand-logo.png' );
	}

	return home_url( '/wp-content/uploads/2026/09/insightistic-logo-dark.png' );
}

function insightistic_live_seoistic_active() {
	if ( defined( 'SEOISTIC_VERSION' ) || class_exists( '\Wpistic\Seoistic\Plugin' ) ) {
		return true;
	}

	/* Composer/mu-plugin loading can register SEOISTIC filters before exposing
	 * its public constant/class. Detect the active owner by its public hooks. */
	foreach ( array( 'seoistic/open_graph', 'seoistic/twitter', 'seoistic/schema_nodes' ) as $hook ) {
		if ( false !== has_filter( $hook ) ) {
			return true;
		}
	}

	/* MU plugins load before normal plugins have finished registering every
	 * public hook, so also inspect the active-plugin option as a stable signal. */
	foreach ( (array) get_option( 'active_plugins', array() ) as $plugin_file ) {
		if ( false !== stripos( (string) $plugin_file, 'seoistic' ) ) {
			return true;
		}
	}
	foreach ( (array) get_site_option( 'active_sitewide_plugins', array() ) as $plugin_file => $timestamp ) {
		if ( false !== stripos( (string) $plugin_file, 'seoistic' ) ) {
			return true;
		}
	}

	return false;
}

function insightistic_live_seo_title() {
	if ( is_singular() ) {
		$title = get_post_meta( get_queried_object_id(), 'insightistic_seo_title', true );
		if ( $title ) {
			return wp_strip_all_tags( $title );
		}
	}

	return function_exists( 'insightistic_seo_title' ) ? insightistic_seo_title() : wp_get_document_title();
}

function insightistic_live_seo_description() {
	if ( is_singular() ) {
		$description = get_post_meta( get_queried_object_id(), 'insightistic_seo_description', true );
		if ( $description ) {
			return wp_trim_words( wp_strip_all_tags( $description ), 30, '…' );
		}
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$descriptions = array(
			'blog'            => 'Insightistic product updates, WordPress analytics guidance, WooCommerce reporting and practical AI business intelligence articles.',
			'woocommerce'     => 'WooCommerce analytics, revenue reporting, customer insights, product performance and store-growth guidance from Insightistic.',
			'analytics'       => 'Practical analytics guidance for WordPress, WooCommerce, traffic, revenue, customers, reports and business decisions.',
			'ai-insights'     => 'Explainable AI insights for WordPress and WooCommerce teams, including recommendations, workflows and responsible automation.',
			'product-updates' => 'Insightistic product updates, release notes, feature explanations and improvements to the analytics workspace.',
			'seo'             => 'SEO analytics, search visibility, technical SEO and AI-search guidance for WordPress and WooCommerce businesses.',
		);
		$term = get_queried_object();
		if ( $term && ! empty( $term->slug ) && isset( $descriptions[ $term->slug ] ) ) {
			return $descriptions[ $term->slug ];
		}
	}

	return function_exists( 'insightistic_seo_description' ) ? insightistic_seo_description() : 'Practical WordPress, WooCommerce and AI analytics guidance from Insightistic.';
}

/** Override the theme fallback only after its functions have loaded. */
function insightistic_live_seo_bootstrap() {
	if ( function_exists( 'insightistic_output_seo_meta' ) ) {
		remove_action( 'wp_head', 'insightistic_output_seo_meta', 1 );
	}
	if ( function_exists( 'insightistic_output_schema_graph' ) ) {
		remove_action( 'wp_head', 'insightistic_output_schema_graph', 20 );
	}
	if ( ! insightistic_live_seoistic_active() ) {
		remove_action( 'wp_head', 'rel_canonical' );
	} else {
		/* SEOISTIC owns robots output; remove WordPress core's extra tag. */
		remove_action( 'wp_head', 'wp_robots' );
	}
}
add_action( 'after_setup_theme', 'insightistic_live_seo_bootstrap', 100 );
/* Re-run after the active theme and normal plugins are fully initialized so
 * older live themes cannot leave a second fallback metadata block behind. */
add_action( 'wp', 'insightistic_live_seo_bootstrap', 0 );

function insightistic_live_seed_category_descriptions() {
	$version = '2026-11-12-category-copy-1';
	if ( $version === get_option( 'insightistic_category_copy_version' ) ) {
		return;
	}

	$descriptions = array(
		'blog'            => 'Insightistic product updates, WordPress analytics guidance, WooCommerce reporting and practical AI business intelligence articles.',
		'woocommerce'     => 'WooCommerce analytics, revenue reporting, customer insights, product performance and store-growth guidance from Insightistic.',
		'analytics'       => 'Practical analytics guidance for WordPress, WooCommerce, traffic, revenue, customers, reports and business decisions.',
		'ai-insights'     => 'Explainable AI insights for WordPress and WooCommerce teams, including recommendations, workflows and responsible automation.',
		'product-updates' => 'Insightistic product updates, release notes, feature explanations and improvements to the analytics workspace.',
		'seo'             => 'SEO analytics, search visibility, technical SEO and AI-search guidance for WordPress and WooCommerce businesses.',
	);

	foreach ( $descriptions as $slug => $description ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( ! $term || is_wp_error( $term ) ) {
			continue;
		}
		$current = trim( wp_strip_all_tags( (string) $term->description ) );
		if ( '' === $current || 'Your blog category' === $current ) {
			wp_update_term( $term->term_id, 'category', array( 'description' => $description ) );
		}
	}

	update_option( 'insightistic_category_copy_version', $version, false );
}
add_action( 'init', 'insightistic_live_seed_category_descriptions', 30 );

/** Apply controlled per-post titles before WordPress prints <title>. */
function insightistic_live_seo_document_title( $title ) {
	if ( insightistic_live_seoistic_active() ) {
		return $title;
	}

	if ( is_singular() ) {
		$custom = get_post_meta( get_queried_object_id(), 'insightistic_seo_title', true );
		if ( $custom ) {
			return wp_strip_all_tags( $custom );
		}
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'insightistic_live_seo_document_title', 1 );

/** Seed SEOISTIC with the existing verified page metadata once it is active. */
function insightistic_seed_seoistic_metadata() {
	if ( ! insightistic_live_seoistic_active() ) {
		return;
	}

	$version = '2026-11-12-seoistic-seed-3';
	if ( $version === get_option( 'insightistic_seoistic_seed_version' ) ) {
		return;
	}

	$defaults = function_exists( 'insightistic_seo_page_defaults' ) ? insightistic_seo_page_defaults() : array();
	$ids      = get_posts(
		array(
			'post_type'      => array( 'page', 'post' ),
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	foreach ( $ids as $post_id ) {
		$post_id = absint( $post_id );
		$slug    = (string) get_post_field( 'post_name', $post_id );
		$title   = (string) get_post_meta( $post_id, 'insightistic_seo_title', true );
		$desc    = (string) get_post_meta( $post_id, 'insightistic_seo_description', true );
		if ( ! $title && isset( $defaults[ $slug ][0] ) ) {
			$title = (string) $defaults[ $slug ][0];
		}
		if ( ! $desc && isset( $defaults[ $slug ][1] ) ) {
			$desc = (string) $defaults[ $slug ][1];
		}
		if ( ! $desc && 'post' === get_post_type( $post_id ) ) {
			$source = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : get_post_field( 'post_content', $post_id );
			$source = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $source ) ) );
			if ( $source ) {
				$desc = wp_html_excerpt( $source, 155, '…' );
			}
		}
		if ( $title && ! get_post_meta( $post_id, '_seoistic_title', true ) ) {
			update_post_meta( $post_id, '_seoistic_title', sanitize_text_field( $title ) );
		}
		if ( $desc && ! get_post_meta( $post_id, '_seoistic_description', true ) ) {
			update_post_meta( $post_id, '_seoistic_description', sanitize_textarea_field( $desc ) );
		}
	}

	if ( ! get_option( 'seoistic_default_share_image', '' ) ) {
		update_option( 'seoistic_default_share_image', esc_url_raw( insightistic_live_seo_image() ), false );
	}
	update_option( 'insightistic_seoistic_seed_version', $version, false );
}
add_action( 'init', 'insightistic_seed_seoistic_metadata', 20 );

/** Print one canonical metadata set with a fallback social image on every public page. */
function insightistic_live_seo_meta() {
	if ( insightistic_live_seoistic_active() || ( function_exists( 'insightistic_seo_plugin_active' ) && insightistic_seo_plugin_active() ) ) {
		return;
	}

	$title = insightistic_live_seo_title();
	$desc  = insightistic_live_seo_description();
	$url   = function_exists( 'insightistic_seo_canonical_url' ) ? insightistic_seo_canonical_url() : home_url( '/' );
	$image = insightistic_live_seo_image();
	if ( is_singular() && has_post_thumbnail() ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
		$image = $src ? $src[0] : $image;
	}

	printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $url ) );
	printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
	printf( "<meta property=\"og:type\" content=\"%s\">\n", is_singular( 'post' ) ? 'article' : 'website' );
	echo '<meta property="og:site_name" content="Insightistic">' . "\n";
	printf( "<meta property=\"og:title\" content=\"%s\">\n", esc_attr( $title ) );
	printf( "<meta property=\"og:description\" content=\"%s\">\n", esc_attr( $desc ) );
	printf( "<meta property=\"og:url\" content=\"%s\">\n", esc_url( $url ) );
	printf( "<meta property=\"og:image\" content=\"%s\">\n", esc_url( $image ) );
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	printf( "<meta name=\"twitter:title\" content=\"%s\">\n", esc_attr( $title ) );
	printf( "<meta name=\"twitter:description\" content=\"%s\">\n", esc_attr( $desc ) );
	printf( "<meta name=\"twitter:image\" content=\"%s\">\n", esc_url( $image ) );
}
add_action( 'wp_head', 'insightistic_live_seo_meta', 1 );

/**
 * Normalize head output from legacy theme/plugin combinations.
 *
 * SEOISTIC and the legacy marketing theme can both print valid-looking
 * metadata when their ownership checks run at different bootstrap phases.
 * This final HTML pass guarantees one description, canonical and robots tag
 * without changing feeds, JSON endpoints or machine-readable text files.
 */
function insightistic_live_normalize_head_output( $html ) {
	if ( ! is_string( $html ) || false === stripos( $html, '<head' ) || false === stripos( $html, '</head>' ) ) {
		return $html;
	}

	$commercial = function_exists( 'insightistic_commercial_metadata' ) ? insightistic_commercial_metadata() : array();
	if ( function_exists( 'insightistic_editorial_metadata' ) ) {
		$commercial = insightistic_editorial_metadata() ?: $commercial;
	}
	$description = $commercial[1] ?? insightistic_live_seo_description();
	$canonical   = function_exists( 'insightistic_seo_canonical_url' ) ? insightistic_seo_canonical_url() : home_url( '/' );
	$robots      = ( is_search() || is_404() || is_author() || is_date() || is_feed() || is_paged() ) ? 'noindex, follow' : 'index, follow';

	if ( function_exists( 'insightistic_editorial_archive_canonical' ) ) {
		$canonical = insightistic_editorial_archive_canonical( $canonical );
		$robots    = insightistic_editorial_robots( $robots );
		$html      = insightistic_editorial_feature_cta( $html );
	}

	$head_start = stripos( $html, '<head' );
	$head_end   = stripos( $html, '</head>', $head_start );
	$head       = substr( $html, $head_start, $head_end - $head_start );
	$head       = preg_replace( '/<meta\s+[^>]*name=["\']description["\'][^>]*>\s*/i', '', $head );
	$head       = preg_replace( '/<meta\s+[^>]*property=["\']og:description["\'][^>]*>\s*/i', '', $head );
	$head       = preg_replace( '/<meta\s+[^>]*name=["\']twitter:description["\'][^>]*>\s*/i', '', $head );
	$head       = preg_replace( '/<meta\s+[^>]*name=["\']robots["\'][^>]*>\s*/i', '', $head );
	$head       = preg_replace( '/<link\s+[^>]*rel=["\']canonical["\'][^>]*>\s*/i', '', $head );

	$tags  = '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	$tags .= '<meta name="robots" content="' . esc_attr( $robots ) . '">' . "\n";
	$tags .= '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	$tags .= '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	$tags .= '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
	if ( $commercial ) {
		$title = esc_html( $commercial[0] );
		$head = preg_replace( '~<title(?:\s[^>]*)?>.*?</title>~is', '', $head );
		$head .= '<title>' . $title . '</title>' . "\n";
		$head = preg_replace( '~<meta\s+[^>]*(?:property=["\']og:title["\']|name=["\']twitter:title["\'])[^>]*>\s*~i', '', $head );
		$tags .= '<meta property="og:title" content="' . esc_attr( $commercial[0] ) . '">' . "\n";
		$tags .= '<meta name="twitter:title" content="' . esc_attr( $commercial[0] ) . '">' . "\n";
	}
	$featured = insightistic_live_featured_share_image();
	if ( $featured ) {
		$head = preg_replace( '~<meta\b[^>]*\b(?:property|name)=["\'](?:og:image|twitter:image|twitter:card)(?::[a-z_]+)?["\'][^>]*>\s*~i', '', $head );
		$tags .= '<meta property="og:image" content="' . esc_url( $featured['url'] ) . '">' . "\n";
		$tags .= '<meta property="og:image:width" content="' . (int) $featured['width'] . '">' . "\n";
		$tags .= '<meta property="og:image:height" content="' . (int) $featured['height'] . '">' . "\n";
		$tags .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
		$tags .= '<meta name="twitter:image" content="' . esc_url( $featured['url'] ) . '">' . "\n";
		$image_alt = trim( wp_strip_all_tags( (string) ( $featured['alt'] ?? '' ) ) );
		if ( '' === $image_alt ) {
			$page_title = function_exists( 'insightistic_live_seo_title' ) ? insightistic_live_seo_title() : wp_get_document_title();
			$image_alt = sprintf(
				/* translators: %s is the current page or article title. */
				__( 'Preview image for %s on Insightistic', 'insightistic-marketing' ),
				wp_strip_all_tags( (string) $page_title )
			);
		}
		$tags .= '<meta property="og:image:alt" content="' . esc_attr( $image_alt ) . '">' . "\n";
		$tags .= '<meta name="twitter:image:alt" content="' . esc_attr( $image_alt ) . '">' . "\n";
	} else {
		/* Keep a useful SEO plugin image on archives while guaranteeing one
		 * consistent image and descriptive alternative text for both networks.
		 */
		$image_meta = array();
		if ( preg_match_all( '~<meta\b[^>]*>~i', $head, $meta_tags ) ) {
			foreach ( $meta_tags[0] as $meta_tag ) {
				if ( ! preg_match( '~\b(?:property|name)\s*=\s*(["\'])(.*?)\1~i', $meta_tag, $name_match ) || ! preg_match( '~\bcontent\s*=\s*(["\'])(.*?)\1~i', $meta_tag, $content_match ) ) {
					continue;
				}
				$name = strtolower( $name_match[2] );
				if ( in_array( $name, array( 'og:image', 'og:image:alt', 'twitter:image', 'twitter:image:alt' ), true ) && ! isset( $image_meta[ $name ] ) ) {
					$image_meta[ $name ] = html_entity_decode( $content_match[2], ENT_QUOTES, 'UTF-8' );
				}
			}
		}
		$image_url = $image_meta['og:image'] ?? $image_meta['twitter:image'] ?? insightistic_live_seo_image();
		if ( ! in_array( wp_parse_url( $image_url, PHP_URL_SCHEME ), array( 'http', 'https' ), true ) ) {
			$image_url = insightistic_live_seo_image();
		}
		$image_alt = trim( wp_strip_all_tags( (string) ( $image_meta['og:image:alt'] ?? $image_meta['twitter:image:alt'] ?? '' ) ) );
		if ( '' === $image_alt ) {
			$page_title = function_exists( 'insightistic_live_seo_title' ) ? insightistic_live_seo_title() : wp_get_document_title();
			$image_alt = sprintf(
				/* translators: %s is the current page or article title. */
				__( 'Preview image for %s on Insightistic', 'insightistic-marketing' ),
				wp_strip_all_tags( (string) $page_title )
			);
		}
		$head = preg_replace_callback(
			'~<meta\b[^>]*>\s*~i',
			static function ( $match ) {
				if ( ! preg_match( '~\b(?:property|name)\s*=\s*(["\'])(.*?)\1~i', $match[0], $name_match ) ) {
					return $match[0];
				}
				$name = strtolower( $name_match[2] );
				return ( 'twitter:card' === $name || 0 === strpos( $name, 'og:image' ) || 0 === strpos( $name, 'twitter:image' ) ) ? '' : $match[0];
			},
			$head
		);
		$tags .= '<meta property="og:image" content="' . esc_url( $image_url ) . '">' . "\n";
		$tags .= '<meta property="og:image:alt" content="' . esc_attr( $image_alt ) . '">' . "\n";
		$tags .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
		$tags .= '<meta name="twitter:image" content="' . esc_url( $image_url ) . '">' . "\n";
		$tags .= '<meta name="twitter:image:alt" content="' . esc_attr( $image_alt ) . '">' . "\n";
	}
	$head .= $tags;

	return substr( $html, 0, $head_start ) . $head . substr( $html, $head_end );
}

function insightistic_live_start_head_normalizer() {
	if ( ! is_admin() && ! wp_doing_ajax() && ! wp_doing_cron() ) {
		ob_start( 'insightistic_live_normalize_head_output' );
	}
}
add_action( 'template_redirect', 'insightistic_live_start_head_normalizer', 0 );

/** Add the machine-readable HTML sitemap to the existing legal footer row. */
function insightistic_live_inject_footer_sitemap( $html ) {
	if ( ! is_string( $html ) || false === stripos( $html, '</footer>' ) || false !== stripos( $html, '/sitemap/' ) ) {
		return $html;
	}

	$sitemap_url  = esc_url( home_url( '/sitemap/' ) );
	$sitemap_item = '<li class="menu-item menu-item-sitemap"><a href="' . $sitemap_url . '">Sitemap</a></li>';
	$updated      = preg_replace( '/(<ul[^>]*class=["\\\'][^"\\\']*menu-legal-menu[^"\\\']*["\\\'][^>]*>.*?)(<\\/ul>)/is', '$1' . $sitemap_item . '$2', $html, 1 );

	if ( null !== $updated && $updated !== $html ) {
		return $updated;
	}

	return str_ireplace( '</footer>', '<span class="ins-footer-sitemap"><a href="' . $sitemap_url . '">Sitemap</a></span></footer>', $html );
}

function insightistic_live_start_footer_sitemap_buffer() {
	if ( ! is_admin() && ( ! function_exists( 'wp_doing_ajax' ) || ! wp_doing_ajax() ) && ! ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() ) ) {
		ob_start( 'insightistic_live_inject_footer_sitemap' );
	}
}
add_action( 'template_redirect', 'insightistic_live_start_footer_sitemap_buffer', 1 );

/** Match the homepage by WordPress state or request path for early negotiation. */
function insightistic_live_agent_is_home_request() {
	if ( function_exists( 'is_front_page' ) && is_front_page() ) {
		return true;
	}

	$request_path = wp_parse_url( 'https://insightistic.invalid' . (string) ( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH );
	$home_path    = wp_parse_url( home_url( '/' ), PHP_URL_PATH );

	return untrailingslashit( '/' . ltrim( (string) $request_path, '/' ) ) === untrailingslashit( '/' . ltrim( (string) $home_path, '/' ) );
}

/** Parse Markdown negotiation without treating q=0 as a valid preference. */
function insightistic_live_agent_accepts_markdown() {
	$accept = strtolower( (string) ( $_SERVER['HTTP_ACCEPT'] ?? '' ) );
	foreach ( explode( ',', $accept ) as $part ) {
		$part = trim( $part );
		$type = trim( (string) strtok( $part, ';' ) );
		if ( ! in_array( $type, array( 'text/markdown', 'application/markdown' ), true ) ) {
			continue;
		}
		if ( preg_match( '/(?:^|;)\s*q\s*=\s*([0-9.]+)/', $part, $matches ) && (float) $matches[1] <= 0 ) {
			continue;
		}
		return true;
	}

	return false;
}

/** Provide a compact public Markdown representation without indexing a duplicate page. */
function insightistic_live_agent_home_markdown() {
	if ( function_exists( 'insightistic_agent_home_markdown' ) ) {
		return insightistic_agent_home_markdown();
	}

	return "# Insightistic\n\n" . wp_strip_all_tags( get_bloginfo( 'description' ) ) . "\n\n## Public resources\n\n" .
		'- [Machine-readable overview](' . home_url( '/llms.txt' ) . ")\n" .
		'- [Full machine-readable overview](' . home_url( '/llms-full.txt' ) . ")\n" .
		'- [HTML sitemap](' . home_url( '/sitemap/' ) . ")\n" .
		'- [XML sitemap](' . home_url( '/sitemap.xml' ) . ")\n";
}

/** Advertise llms.txt and the negotiated Markdown representation on the homepage. */
function insightistic_live_agent_response_headers( $headers ) {
	if ( ! insightistic_live_agent_is_home_request() ) {
		return $headers;
	}

	$headers['Vary'] = empty( $headers['Vary'] ) ? 'Accept' : $headers['Vary'] . ', Accept';
	$headers['Link'] = '<' . esc_url_raw( home_url( '/llms.txt' ) ) . '>; rel="alternate"; type="text/plain"; title="Insightistic machine-readable overview", <' . esc_url_raw( home_url( '/' ) ) . '>; rel="alternate"; type="text/markdown"; title="Insightistic homepage Markdown"';

	return $headers;
}
add_filter( 'wp_headers', 'insightistic_live_agent_response_headers', 20 );

function insightistic_live_agent_content_negotiation() {
	if ( ! insightistic_live_agent_is_home_request() || ! insightistic_live_agent_accepts_markdown() ) {
		return;
	}

	status_header( 200 );
	header( 'Cache-Control: public, max-age=300, s-maxage=300' );
	header( 'Content-Type: text/markdown; charset=' . get_bloginfo( 'charset' ) );
	header( 'Vary: Accept', false );
	header( 'X-Robots-Tag: noindex, follow' );
	header( 'Link: <' . esc_url_raw( home_url( '/llms.txt' ) ) . '>; rel="alternate"; type="text/plain"; title="Insightistic machine-readable overview", <' . esc_url_raw( home_url( '/' ) ) . '>; rel="alternate"; type="text/markdown"; title="Insightistic homepage Markdown"', false );
	echo insightistic_live_agent_home_markdown();
	exit;
}
add_action( 'template_redirect', 'insightistic_live_agent_content_negotiation', -1 );

/** Add the missing image and richer article fields without duplicating the theme graph. */
function insightistic_live_seo_schema() {
	if ( ( function_exists( 'insightistic_seo_plugin_active' ) && insightistic_seo_plugin_active() ) || is_404() || is_search() || is_feed() ) {
		return;
	}
	if ( ! function_exists( 'insightistic_schema_graph' ) ) {
		return;
	}

	$graph = insightistic_schema_graph();
	$image = insightistic_live_seo_image();
	if ( isset( $graph['@graph'] ) && is_array( $graph['@graph'] ) ) {
		foreach ( $graph['@graph'] as &$node ) {
		$types = (array) ( $node['@type'] ?? array() );
		if ( in_array( 'Product', $types, true ) || in_array( 'SoftwareApplication', $types, true ) ) {
			$node['image'] = $image;
		}
		if ( in_array( 'Organization', $types, true ) ) {
			$node['image'] = $image;
			$node['logo']  = array( '@type' => 'ImageObject', '@id' => $image . '#logo', 'url' => $image );
		}
		if ( in_array( 'BlogPosting', $types, true ) ) {
			$article_image = $image;
			if ( has_post_thumbnail() ) {
				$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
				$article_image = $src ? $src[0] : $article_image;
			}
			$node['image'] = $article_image;
			$node['wordCount'] = str_word_count( wp_strip_all_tags( get_the_content() ) );
			$tags = wp_get_post_tags( get_the_ID(), array( 'fields' => 'names' ) );
			if ( $tags ) {
				$node['keywords'] = implode( ', ', $tags );
			}
		}
		}
	}
	unset( $node );

	echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON-LD is encoded by wp_json_encode().
}
add_action( 'wp_head', 'insightistic_live_seo_schema', 20 );

/** Keep SEOISTIC Open Graph and Twitter output complete even if its Social addon is off. */
function insightistic_seoistic_open_graph( $tags ) {
	if ( insightistic_live_seoistic_active() && empty( $tags['og:image'] ) ) {
		$tags['og:image'] = insightistic_live_seo_image();
	}
	return $tags;
}
add_filter( 'seoistic/open_graph', 'insightistic_seoistic_open_graph', 20 );

function insightistic_seoistic_twitter( $tags ) {
	if ( insightistic_live_seoistic_active() && empty( $tags['twitter:image'] ) ) {
		$tags['twitter:image'] = insightistic_live_seo_image();
	}
	return $tags;
}
add_filter( 'seoistic/twitter', 'insightistic_seoistic_twitter', 20 );

/** Keep SaaS application schema descriptive without creating Merchant listing data. */
function insightistic_seoistic_product_schema( $nodes ) {
	if ( ! insightistic_live_seoistic_active() || ! ( is_front_page() || is_page( array( 'pricing', 'lifetime-deal', 'ltd' ) ) ) ) {
		return $nodes;
	}
	// The pricing table is already visible HTML. Do not emit Offer/Product
	// nodes for a SaaS application: Google Merchant listings require physical-
	// product fields such as shipping, returns and identifiers that do not apply.
	return $nodes;
}
add_filter( 'seoistic/schema_nodes', 'insightistic_seoistic_product_schema', 20 );

/** Remove any residual commercial nodes from SEOISTIC on SaaS marketing pages. */
function insightistic_seoistic_scrub_commercial_schema( $nodes ) {
	if ( ! insightistic_live_seoistic_active() || ! ( is_front_page() || is_page( array( 'pricing', 'lifetime-deal', 'ltd' ) ) ) ) {
		return $nodes;
	}

	foreach ( (array) $nodes as $index => $node ) {
		if ( ! is_array( $node ) ) {
			continue;
		}
		$types = (array) ( $node['@type'] ?? array() );
		if ( in_array( 'Product', $types, true ) ) {
			if ( in_array( 'SoftwareApplication', $types, true ) ) {
				$types = array_values( array_diff( $types, array( 'Product' ) ) );
				$node['@type'] = 1 === count( $types ) ? $types[0] : $types;
			} else {
				unset( $nodes[ $index ] );
				continue;
			}
		}
		if ( in_array( 'SoftwareApplication', $types, true ) ) {
			unset( $node['offers'], $node['review'], $node['aggregateRating'], $node['shippingDetails'], $node['hasMerchantReturnPolicy'], $node['gtin'], $node['gtin8'], $node['gtin12'], $node['gtin13'], $node['gtin14'], $node['mpn'], $node['sku'] );
		}
		$nodes[ $index ] = $node;
	}

	return array_values( $nodes );
}
add_filter( 'seoistic/schema_nodes', 'insightistic_seoistic_scrub_commercial_schema', 999 );

/** Keep SEOISTIC's Organization node aligned with the verified public contact data. */
function insightistic_seoistic_organization_schema( $nodes ) {
	if ( ! insightistic_live_seoistic_active() || ! function_exists( 'insightistic_business_details' ) ) {
		return $nodes;
	}

	$details = insightistic_business_details();
	foreach ( $nodes as &$node ) {
		$types = (array) ( $node['@type'] ?? array() );
		if ( ! in_array( 'Organization', $types, true ) || empty( $details['telephone'] ) ) {
			continue;
		}
		$node['telephone']    = $details['telephone'];
		$node['contactPoint'] = array(
			'@type'             => 'ContactPoint',
			'contactType'       => 'customer support',
			'telephone'         => $details['telephone'],
			'email'             => $details['email'],
			'url'               => home_url( '/contact/' ),
			'availableLanguage' => 'English',
		);
	}
	unset( $node );

	return $nodes;
}
add_filter( 'seoistic/schema_nodes', 'insightistic_seoistic_organization_schema', 21 );

function insightistic_live_legacy_seo_target_url( $path ) {
	$path = trim( (string) $path, '/' );
	if ( 'ltd' === $path ) {
		return home_url( '/lifetime-deal/' );
	}
	if ( ! preg_match( '#^(?:woocommerce-analytics-plugin|woocommerce-analytics-guide|woocommerce-analytics-pricing|woocommerce-analytics-free|woocommerce-analytics-dashboard)/([^/]+)\.md$#i', $path, $matches ) ) {
		return '';
	}
	$map = array(
		'woocommerce-analytics-free'          => '/woocommerce-analytics/',
		'woocommerce-analytics-dashboard'     => '/woocommerce-analytics/',
		'white-label-wordpress-analytics'     => '/agency/',
		'white-label-woocommerce-reports'     => '/reports/',
		'white-label-analytics-dashboard'     => '/agency/',
		'monsterinsights-alternative'         => '/woocommerce-analytics/',
		'metorik-alternative'                 => '/woocommerce-analytics/',
		'ecommerce-analytics'                => '/woocommerce-analytics/',
		'customer-lifetime-value-woocommerce' => '/customer-lifetime-value-woocommerce/',
		'best-woocommerce-analytics-plugin'   => '/woocommerce-analytics/',
		'ai-business-analytics'               => '/ai-insights/',
		'agency-woocommerce-reporting'        => '/agency-analytics-reporting-workflow/',
		'woocommerce-sales-reports'           => '/woocommerce-analytics-kpis/',
		'woocommerce-reports'                 => '/woocommerce-analytics-kpis/',
		'woocommerce-reports-for-clients'     => '/agency-analytics-reporting-workflow/',
		'woocommerce-profit-reports'          => '/woocommerce-analytics-kpis/',
		'woocommerce-reporting-plugin'        => '/woocommerce-analytics/',
		'woocommerce-analytics-pricing'       => '/pricing/',
		'woocommerce-analytics'               => '/woocommerce-analytics/',
	);
	$slug = sanitize_title( $matches[1] );
	return home_url( $map[ $slug ] ?? '/woocommerce-analytics/' );
}

function insightistic_live_legacy_seo_redirects() {
	if ( ! is_404() ) {
		return;
	}
	$path   = wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	$target = insightistic_live_legacy_seo_target_url( $path );
	if ( $target ) {
		wp_safe_redirect( $target, 301 );
		exit;
	}
}
add_action( 'template_redirect', 'insightistic_live_legacy_seo_redirects', 1 );

function insightistic_live_rewrite_legacy_seo_links( $content ) {
	if ( ! is_string( $content ) || false === stripos( $content, '.md' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'/(<a\b[^>]*\bhref\s*=\s*)(["\'])([^"\']+)\2/i',
		function ( $matches ) {
			$url  = html_entity_decode( $matches[3], ENT_QUOTES, 'UTF-8' );
			$host = wp_parse_url( $url, PHP_URL_HOST );
			$home = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
			if ( $host && $home && strtolower( $host ) !== strtolower( $home ) ) {
				return $matches[0];
			}
			$target = insightistic_live_legacy_seo_target_url( wp_parse_url( $url, PHP_URL_PATH ) );
			return $target ? $matches[1] . $matches[2] . esc_url( $target ) . $matches[2] : $matches[0];
		},
		$content
	);
}
add_filter( 'the_content', 'insightistic_live_rewrite_legacy_seo_links', 20 );

/** Add a consistent contextual pathway from every article to the product hubs. */
function insightistic_live_editorial_pathways( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$links = array(
		array( 'url' => home_url( '/woocommerce-analytics/' ), 'label' => 'WooCommerce analytics overview', 'text' => 'measure revenue, orders, refunds and customer signals' ),
		array( 'url' => home_url( '/seo-analytics/' ), 'label' => 'SEO analytics for WordPress and WooCommerce', 'text' => 'connect search visibility with landing-page and commerce context' ),
		array( 'url' => home_url( '/ai-insights/' ), 'label' => 'explainable AI business insights', 'text' => 'turn changes in the data into reviewable next actions' ),
		array( 'url' => home_url( '/reports/' ), 'label' => 'branded analytics reports for agencies', 'text' => 'send repeatable client-ready reporting without rebuilding the same deck' ),
		array( 'url' => home_url( '/pricing/' ), 'label' => 'Insightistic pricing and plans', 'text' => 'compare the plan and reporting workflow for your team' ),
	);
	$list = '<ul class="ins-editorial-pathways">';
	foreach ( $links as $link ) {
		$list .= '<li><a href="' . esc_url( $link['url'] ) . '">' . esc_html( $link['label'] ) . '</a> — ' . esc_html( $link['text'] ) . '.</li>';
	}
	$list .= '</ul>';

	return $content . '<aside class="ins-editorial-links" aria-label="Related Insightistic resources"><h2>Continue with Insightistic</h2><p>Use these related resources to connect the question in this article to a practical analytics workflow.</p>' . $list . '</aside>';
}
add_filter( 'the_content', 'insightistic_live_editorial_pathways', 25 );

