<?php
/**
 * First-party metadata, robots and JSON-LD graph.
 *
 * A recognised SEO plugin remains the owner of meta/schema output. When no
 * SEO plugin is active, this module provides complete sensible fallbacks.
 * It deliberately avoids ratings, awards, customer counts and performance
 * claims that the site cannot substantiate.
 *
 * @package Insightistic_Marketing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function insightistic_seo_plugin_active() {
	return defined( 'SEOISTIC_VERSION' )
		|| defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| class_exists( 'All_in_One_SEO_Pack' )
		|| class_exists( 'SEOPress' );
}

function insightistic_seo_page_defaults() {
	return array(
		''                       => array( 'AI Business Intelligence for Teams | Insightistic', 'Connect website, search, analytics and store signals in one workspace. Agent JOLLEY explains what changed, shows the evidence and helps teams choose a next step.' ),
		'ltd'                    => array( 'Insightistic Lifetime Deal | Compare AppSumo Tiers', 'Compare Insightistic lifetime tiers for search visibility, site audits, reports and Agent JOLLEY. Review the site limits and monthly allowances before buying.' ),
		'agency'                 => array( 'Client Analytics and White-Label Reports for Agencies | Insightistic', 'Review search, website health and business performance across client workspaces. Agency Pro adds branded client dashboards, custom domains and reports.' ),
		'product-tour'           => array( 'Insightistic Product Tour | Explore the Sample Workspace', 'See sample search, site health, WooCommerce and Agent JOLLEY workflows in the public product tour before connecting a site.' ),
		'why-insightistic'        => array( 'Why Insightistic | A Clearer View of Your Business', 'Understand how Insightistic connects business signals, keeps recommendations tied to evidence and helps teams decide what deserves attention.' ),
		'changelog'              => array( 'Insightistic Changelog | Product Updates', 'Review dated Insightistic releases and updates to the WordPress connector, analytics workspace, reporting and Agent JOLLEY.' ),
		'features'               => array( 'Insightistic Features | One View of Your Business', 'Explore business analytics, search visibility, website health, AI explanations, connected tools, client reports and agency workflows.' ),
		'pricing'                => array( 'Insightistic Pricing | Plans for Growing Teams', 'Compare Insightistic plans by connected sites, reporting, AI usage and team workflows. Review current subscription and lifetime-offer terms before you choose.' ),
		'woocommerce-analytics'  => array( 'WooCommerce analytics that explains the numbers | Insightistic', 'Track revenue, orders, AOV, refunds, products and customers in a focused WooCommerce analytics workspace.' ),
		'traffic-analytics'      => array( 'Traffic analytics for WordPress & WooCommerce | Insightistic', 'Connect traffic and engagement signals with store outcomes so WordPress teams can see which channels deserve attention.' ),
		'seo-analytics'          => array( 'SEO analytics for WordPress & WooCommerce | Insightistic', 'Bring search visibility, landing-page and commerce context together for clearer SEO reporting and decisions.' ),
		'performance-monitoring' => array( 'WordPress performance monitoring | Insightistic', 'Monitor performance signals across WordPress and WooCommerce and give your team a repeatable way to investigate changes.' ),
		'ai-insights'            => array( 'AI Business Insights with Agent JOLLEY | Insightistic', 'Ask Agent JOLLEY to explain changes in connected business data, show the evidence behind an insight and suggest a next step for your team to review.' ),
		'reports'                => array( 'Client-Ready Business Reports for Agencies | Insightistic', 'Create and share recurring business reports with clear source context. Eligible Agency Pro workspaces can add their own brand and custom domain.' ),
		'integrations'           => array( 'Business Integrations | Connect Your Tools to Insightistic', 'Connect supported analytics, CRM, messaging and file tools to an Insightistic workspace. Review each connector’s permissions and available actions.' ),
		'knowledgebase'          => array( 'Insightistic Knowledgebase | WordPress analytics guides', 'Practical guides for WooCommerce analytics, traffic, SEO, performance, AI insights, reporting and privacy-safe connections.' ),
		'about'                  => array( 'About Insightistic | AI Business Intelligence for Teams', 'Learn why Insightistic brings website, search, store and business data together so teams can investigate changes and decide what to do next.' ),
		'contact'                => array( 'Contact Insightistic | Talk to Our Team', 'Contact Insightistic about the product, your account, an integration or an agency workflow. The team usually replies within one business day.' ),
		'ecosystem'              => array( 'WordPressistic ecosystem | Insightistic', 'See how Insightistic fits into the WordPressistic ecosystem of WordPress-first business automation products.' ),
		'sitemap'                => array( 'Insightistic sitemap | Product, guides and legal pages', 'Browse the canonical Insightistic product, learning, company, ecosystem and legal pages.' ),
		'security'               => array( 'Insightistic Security & Trust Center', 'Read Insightistic’s public security, privacy and data-boundary overview for WordPress and WooCommerce connections.' ),
		'privacy-policy'         => array( 'Privacy Policy | Insightistic', 'Read how WordPressistic LLC handles information across the Insightistic website, app and connected WordPress services.' ),
		'terms'                  => array( 'Terms of Service | Insightistic', 'The terms that govern use of the Insightistic website and application.' ),
		'cookies'                => array( 'Cookie Policy | Insightistic', 'How Insightistic uses cookies and similar technologies across the public website.' ),
		'data-processing'        => array( 'Data Processing Information | Insightistic', 'Roles, instructions, data-subject requests, subprocessors and deletion information for Insightistic customers.' ),
		'accessibility'          => array( 'Accessibility Statement | Insightistic', 'Insightistic’s accessibility commitment, known limitations and feedback channel.' ),
		'refunds'                => array( 'Refund & Cancellation Policy | Insightistic', 'Current guidance for Insightistic cancellation, refund requests, billing issues and plan guarantees.' ),
		'acceptable-use'         => array( 'Acceptable Use Policy | Insightistic', 'Allowed and prohibited uses for the Insightistic website, app, API and connected data.' ),
		'subprocessors'          => array( 'Subprocessors | Insightistic', 'Current service categories that may process information to operate Insightistic.' ),
		'legal-notices'          => array( 'Legal Notices | Insightistic', 'Public legal operator, address, entity and contact information for Insightistic.' ),
	);
}

function insightistic_seo_description() {
    if ( is_singular() && post_password_required() ) {
        return 'This resource requires access from its publisher.';
    }
	if ( is_front_page() ) {
		return insightistic_seo_page_defaults()[''][1];
	}
	if ( is_singular( 'post' ) && has_excerpt() ) {
		return wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 30, '…' );
	}
	if ( is_singular() ) {
		$slug     = get_post_field( 'post_name', get_queried_object_id() );
		$defaults = insightistic_seo_page_defaults();
		if ( isset( $defaults[ $slug ] ) ) {
			return $defaults[ $slug ][1];
		}
        if ( ! has_excerpt() ) {
            $summaries = array(
                'ai-powered-wordpress-analytics-a-smarter-way-to-grow' => 'Learn how to use AI with WordPress analytics to interpret traffic patterns, investigate changes and choose what to improve next.',
                'ecommerce-kpis-track-and-grow-with-insightistic' => 'Choose ecommerce KPIs for your WooCommerce store and use revenue, orders and customer activity to understand changes in performance.',
                'white-label-seo-reporting-for-agencies-insightistic' => 'Plan a client SEO report with your agency branding, clear search metrics and recommended actions for the next reporting period.',
                'jolly-podcast' => 'Explore the Insightistic podcast on WordPress analytics, SEO and the role of AI in reviewing business performance.',
                'blackfriday' => 'Review the Insightistic campaign page and check the current pricing and availability of analytics tools for WordPress and WooCommerce.',
            );
            if ( isset( $summaries[ $slug ] ) ) {
                return $summaries[ $slug ];
            }
            $text = wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', get_queried_object_id() ) ), true );
            return $text ? wp_trim_words( $text, 28, '…' ) : sprintf( 'Explore %s and related Insightistic resources and support.', wp_strip_all_tags( get_the_title() ) );
        }
		if ( has_excerpt() ) {
			return wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 30, '…' );
		}
	}
	$defaults = insightistic_seo_page_defaults();
	if ( is_front_page() || is_home() ) {
		return $defaults[''][1];
	}
	if ( is_category() || is_tag() || is_archive() ) {
		return wp_trim_words( wp_strip_all_tags( get_the_archive_description() ), 30, '…' ) ?: 'Practical WordPress, WooCommerce and AI analytics guidance from Insightistic.';
	}
	return 'Insightistic product information, WordPress analytics guides and trust documentation.';
}

function insightistic_seo_title() {
	$defaults = insightistic_seo_page_defaults();
	if ( is_front_page() ) {
		return $defaults[''][0];
	}
	if ( is_singular() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $defaults[ $slug ] ) ) {
			return $defaults[ $slug ][0];
		}
	}
	return wp_get_document_title();
}

function insightistic_seo_canonical_url() {
	if ( is_paged() && ( is_home() || is_archive() || is_page( 'blog' ) ) ) {
		return get_pagenum_link( (int) get_query_var( 'paged' ), false );
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return wp_get_canonical_url() ?: get_permalink();
	}
	if ( is_home() ) {
		$page = get_option( 'page_for_posts' );
		return $page ? get_permalink( $page ) : home_url( '/blog/' );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? home_url( '/' ) : $link;
	}
	return home_url( '/' );
}

function insightistic_output_seo_meta() {
	// There must be only one canonical. Core handles singular pages only;
	// the recognised plugin (when present) or the theme owns the full graph.
	remove_action( 'wp_head', 'rel_canonical' );
	if ( insightistic_seo_plugin_active() || is_404() || is_search() || is_feed() ) {
		return;
	}
	$title = insightistic_seo_title();
	$desc  = insightistic_seo_description();
	$url   = insightistic_seo_canonical_url();
	$image = get_template_directory_uri() . '/assets/images/insightistic-share-v4-2026-12-28.png';
	$image_alt = __( 'Insightistic business analytics with search, website health, store signals and Agent JOLLEY', 'insightistic-marketing' );
	if ( is_singular( 'post' ) && has_post_thumbnail() ) {
		$image_id = get_post_thumbnail_id();
		$src = wp_get_attachment_image_src( $image_id, 'large' );
		$image = $src ? $src[0] : $image;
		$attachment_alt = trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) );
		if ( '' !== $attachment_alt ) {
			$image_alt = $attachment_alt;
		}
	}

	printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $url ) );
	printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
	printf( "<meta property=\"og:type\" content=\"%s\">\n", is_singular( 'post' ) ? 'article' : 'website' );
	echo '<meta property="og:site_name" content="Insightistic">' . "\n";
	printf( "<meta property=\"og:title\" content=\"%s\">\n", esc_attr( $title ) );
	printf( "<meta property=\"og:description\" content=\"%s\">\n", esc_attr( $desc ) );
	printf( "<meta property=\"og:locale\" content=\"%s\">\n", esc_attr( str_replace( '-', '_', get_locale() ) ) );
	printf( "<meta property=\"og:url\" content=\"%s\">\n", esc_url( $url ) );
	if ( $image ) {
		printf( "<meta property=\"og:image\" content=\"%s\">\n", esc_url( $image ) );
		printf( "<meta property=\"og:image:alt\" content=\"%s\">\n", esc_attr( $image_alt ) );
	}
	printf( "<meta name=\"twitter:card\" content=\"%s\">\n", $image ? 'summary_large_image' : 'summary' );
	printf( "<meta name=\"twitter:title\" content=\"%s\">\n", esc_attr( $title ) );
	printf( "<meta name=\"twitter:description\" content=\"%s\">\n", esc_attr( $desc ) );
	if ( $image ) {
		printf( "<meta name=\"twitter:image\" content=\"%s\">\n", esc_url( $image ) );
		printf( "<meta name=\"twitter:image:alt\" content=\"%s\">\n", esc_attr( $image_alt ) );
	}
}
add_action( 'wp_head', 'insightistic_output_seo_meta', 1 );

/** Advertise the stable machine-readable discovery surfaces in document head. */
function insightistic_output_discovery_links() {
	echo '<link rel="sitemap" type="application/xml" href="' . esc_url( home_url( '/sitemap.xml' ) ) . '">' . "\n";
	echo '<link rel="alternate" type="text/plain" href="' . esc_url( home_url( '/llms.txt' ) ) . '" title="Insightistic machine-readable overview">' . "\n";
	echo '<link rel="alternate" type="text/plain" href="' . esc_url( home_url( '/llms-full.txt' ) ) . '" title="Insightistic full machine-readable overview">' . "\n";
}
add_action( 'wp_head', 'insightistic_output_discovery_links', 2 );

/**
 * Also enforce staging noindex in HTTP responses (XML, HTML, 404 and pages
 * whose SEO plugins do not render WordPress' wp_robots).
 */
function insightistic_editorial_is_staging() {
	$host = strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );
	return 'staging' === wp_get_environment_type() || 'staging.insightistic.com' === $host;
}
add_filter( 'wp_headers', function ( $headers ) {
	if ( insightistic_editorial_is_staging() ) {
		$headers['X-Robots-Tag'] = 'noindex, nofollow';
	}
	return $headers;
}, 99 );

/** Noindex utility/search/duplicate states that should not compete in SERPs. */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( insightistic_editorial_is_staging() ) {
			unset( $robots['index'], $robots['follow'] );
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
			return $robots;
		}
		if ( is_search() || is_404() || is_author() || is_date() || is_feed() || is_paged() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

function insightistic_schema_graph() {
	$details = insightistic_business_details();
	$author  = insightistic_editorial_author();
	$catalog = is_page( 'pricing' ) ? insightistic_public_catalog() : array();
	$brand   = home_url( '/#organization' );
	// sameAs identifies the publisher. Its other products belong in the ecosystem directory.
	$same_as = array( 'https://www.linkedin.com/company/wordpressistic/', 'https://github.com/Wordpressistic/' );
	$offers = array();
	$visible_plans = (array) ( $catalog['plans'] ?? array() );
	foreach ( $visible_plans as $plan ) {
		$price = preg_replace( '/[^0-9.]/', '', (string) ( $plan['monthly'] ?? '' ) );
		if ( is_page( 'pricing' ) && '' !== $price ) {
			$offers[] = array( '@type' => 'Offer', 'name' => $plan['name'], 'price' => $price, 'priceCurrency' => 'USD', 'url' => home_url( '/pricing/' ), 'availability' => 'https://schema.org/InStock' );
		}
	}
	$nodes   = array(
		array( '@type' => 'Organization', '@id' => $brand, 'name' => 'WordPressistic LLC', 'legalName' => 'WordPressistic LLC', 'url' => 'https://wordpressistic.com/', 'email' => $details['email'], 'address' => array( '@type' => 'PostalAddress', 'streetAddress' => $details['address'], 'addressLocality' => $details['city'], 'addressRegion' => $details['state'], 'postalCode' => $details['postal_code'], 'addressCountry' => $details['country'] ), 'identifier' => array( '@type' => 'PropertyValue', 'propertyID' => 'Entity ID', 'value' => $details['entity_id'] ), 'sameAs' => $same_as, 'brand' => array( '@type' => 'Brand', 'name' => 'Insightistic', 'url' => home_url( '/' ) ) ),
		array( '@type' => 'WebSite', '@id' => home_url( '/#website' ), 'url' => home_url( '/' ), 'name' => 'Insightistic', 'description' => insightistic_seo_page_defaults()[''][1], 'publisher' => array( '@id' => $brand ), 'inLanguage' => get_bloginfo( 'language' ) ),
		array( '@type' => array( 'SoftwareApplication', 'Product' ), '@id' => home_url( '/#product' ), 'name' => 'Insightistic', 'description' => insightistic_seo_page_defaults()[''][1], 'url' => home_url( '/' ), 'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Web', 'publisher' => array( '@id' => $brand ), 'isPartOf' => array( '@id' => home_url( '/#website' ) ) ) + ( $offers ? array( 'offers' => $offers ) : array() ),
	);

	if ( is_singular( 'post' ) ) {
		$nodes[] = array( '@type' => 'BlogPosting', '@id' => get_permalink() . '#article', 'headline' => get_the_title(), 'description' => insightistic_seo_description(), 'url' => get_permalink(), 'datePublished' => get_the_date( DATE_W3C ), 'dateModified' => get_the_modified_date( DATE_W3C ), 'author' => array( '@type' => 'Person', 'name' => $author['name'], 'jobTitle' => $author['title'], 'url' => $author['url'] ), 'publisher' => array( '@id' => $brand ), 'mainEntityOfPage' => array( '@id' => get_permalink() ), 'isPartOf' => array( '@id' => home_url( '/#website' ) ), 'inLanguage' => get_bloginfo( 'language' ) );
	} elseif ( ! is_404() && ! is_search() && ! is_feed() ) {
		$nodes[] = array( '@type' => is_archive() || is_home() ? 'CollectionPage' : 'WebPage', '@id' => insightistic_seo_canonical_url() . '#webpage', 'url' => insightistic_seo_canonical_url(), 'name' => insightistic_seo_title(), 'description' => insightistic_seo_description(), 'isPartOf' => array( '@id' => home_url( '/#website' ) ), 'about' => array( '@id' => home_url( '/#product' ) ), 'inLanguage' => get_bloginfo( 'language' ) );
	}

	if ( ! is_front_page() && ! is_404() && ! is_search() ) {
		$items = array();
		foreach ( insightistic_breadcrumb_items() as $index => $crumb ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $index + 1, 'name' => $crumb['name'], 'item' => $crumb['url'] );
		}
		$nodes[] = array( '@type' => 'BreadcrumbList', '@id' => insightistic_seo_canonical_url() . '#breadcrumb', 'itemListElement' => $items );
	}

	if ( is_front_page() && function_exists( 'insightistic_home_faqs' ) ) {
		$questions = array();
		foreach ( insightistic_home_faqs() as $faq ) {
			$questions[] = array( '@type' => 'Question', 'name' => wp_strip_all_tags( $faq['q'] ), 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $faq['a'] ) ) );
		}
		if ( $questions ) {
			$nodes[] = array( '@type' => 'FAQPage', '@id' => home_url( '/#faq' ), 'mainEntity' => $questions );
		}
	}

	return array( '@context' => 'https://schema.org', '@graph' => $nodes );
}

function insightistic_output_schema_graph() {
	if ( insightistic_seo_plugin_active() || is_404() || is_search() || is_feed() ) {
		return;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( insightistic_schema_graph(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON-LD is encoded by wp_json_encode().
}
add_action( 'wp_head', 'insightistic_output_schema_graph', 20 );

function insightistic_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}
	foreach ( array( insightistic_app_base(), insightistic_api_url() ) as $origin ) {
		$host = wp_parse_url( $origin, PHP_URL_HOST );
		if ( $host ) {
			$urls[] = array( 'href' => 'https://' . $host, 'crossorigin' => '' );
		}
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'insightistic_resource_hints', 10, 2 );

