<?php
/**
 * Post-only editorial components: section links and opted-in recommendations.
 *
 * @package Insightistic_Marketing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read headings from completed block/shortcode output while preserving HTML
 * and existing deep links. Older HTML APIs leave the body unmodified.
 */
function insightistic_editorial_outline( $html ) {
	$entries = array();
	if ( ! method_exists( 'WP_HTML_Tag_Processor', 'next_token' ) ) {
		return array( $html, $entries );
	}

	// Reserve authored IDs (including non-headings and later headings) before
	// generating new ones. Do not inject links to ambiguous authored anchors.
	$ids   = array();
	$probe = new WP_HTML_Tag_Processor( $html );
	while ( $probe->next_tag() ) {
		$id = $probe->get_attribute( 'id' );
		if ( is_string( $id ) && '' !== $id ) {
			$ids[ $id ] = 1 + ( $ids[ $id ] ?? 0 );
		}
	}

	$parser = new WP_HTML_Tag_Processor( $html );
	$pending = null;
	$suppressed = array();
	$ignored = array( 'SCRIPT', 'STYLE', 'NOSCRIPT', 'TEMPLATE', 'SVG', 'MATH', 'ASIDE', 'NAV', 'FIGURE', 'DETAILS' );
	while ( $parser->next_token() ) {
		$tag = $parser->get_tag();
		if ( $tag && in_array( $tag, $ignored, true ) ) {
			if ( $parser->is_tag_closer() ) {
				if ( end( $suppressed ) === $tag ) {
					array_pop( $suppressed );
				}
			} elseif ( ! in_array( $tag, array( 'SCRIPT', 'STYLE' ), true ) ) {
				$suppressed[] = $tag;
			}
			continue;
		}
		if ( $suppressed ) {
			continue;
		}
		if ( '#text' === $parser->get_token_type() && null !== $pending ) {
			$pending['text'] .= $parser->get_modifiable_text();
			continue;
		}
		if ( ! in_array( $tag, array( 'H2', 'H3' ), true ) ) {
			continue;
		}
		if ( ! $parser->is_tag_closer() ) {
			$parser->set_bookmark( 'editorial-heading' );
			$pending = array( 'tag' => $tag, 'id' => $parser->get_attribute( 'id' ), 'text' => '' );
			continue;
		}
		if ( ! $pending || $pending['tag'] !== $tag ) {
			continue;
		}
		$title = trim( preg_replace( '/\s+/u', ' ', $pending['text'] ) ?? $pending['text'] );
		$id    = $pending['id'];
		if ( '' !== $title && ( ! is_string( $id ) || '' === $id ) ) {
			$base = 'section-' . ( sanitize_title( $title ) ?: 'heading' );
			$id   = $base;
			for ( $suffix = 2; isset( $ids[ $id ] ); ++$suffix ) {
				$id = $base . '-' . $suffix;
			}
			$parser->set_bookmark( 'editorial-end' );
			if ( $parser->seek( 'editorial-heading' ) ) {
				$parser->set_attribute( 'id', $id );
				$ids[ $id ] = 1;
			}
			if ( ! $parser->seek( 'editorial-end' ) ) {
				break;
			}
			$parser->release_bookmark( 'editorial-end' );
		}
		$parser->release_bookmark( 'editorial-heading' );
		if ( '' !== $title && is_string( $id ) && 1 === ( $ids[ $id ] ?? 0 ) ) {
			$entries[] = array( 'id' => $id, 'label' => $title, 'level' => 'H3' === $tag ? 3 : 2 );
		}
		$pending = null;
		if ( count( $entries ) >= 60 ) {
			break;
		}
	}
	return array( $parser->get_updated_html(), $entries );
}

/** First-party choices verified against their public product homepages. */
function insightistic_editorial_products() {
	return array(
		'bridgistic'   => array( 'title' => 'Bridgistic', 'url' => 'https://bridgistic.app/', 'description' => __( 'Connect WordPress with AI tools and workflows.', 'insightistic-marketing' ) ),
		'bookingistic' => array( 'title' => 'Bookingistic', 'url' => 'https://www.bookingistic.com/', 'description' => __( 'Set up appointment booking on WordPress.', 'insightistic-marketing' ) ),
		'appistic'     => array( 'title' => 'Appistic', 'url' => 'https://appistic.com/', 'description' => __( 'Share a digital business card and capture leads.', 'insightistic-marketing' ) ),
	);
}

/** Accept explicit HTTPS destinations; reject credentials and relative URLs. */
function insightistic_editorial_link( $input ) {
	$url   = esc_url_raw( trim( (string) $input ), array( 'https' ) );
	$parts = wp_parse_url( $url );
	return $parts && 'https' === ( $parts['scheme'] ?? '' ) && ! empty( $parts['host'] ) && ! isset( $parts['user'] ) && ! isset( $parts['pass'] ) ? $url : '';
}

function insightistic_editorial_sanitize_card( $card ) {
	if ( ! is_array( $card ) ) {
		return array();
	}
	$type = sanitize_key( is_string( $card['type'] ?? null ) ? $card['type'] : '' );
	if ( ! in_array( $type, array_merge( array_keys( insightistic_editorial_products() ), array( 'affiliate', 'resource' ) ), true ) ) {
		return array();
	}
	$field = static function ( $key ) use ( $card ) {
		return is_string( $card[ $key ] ?? null ) ? $card[ $key ] : '';
	};
	$result = array(
		'type'        => $type,
		'title'       => sanitize_text_field( $field( 'title' ) ),
		'description' => sanitize_textarea_field( $field( 'description' ) ),
		'url'         => insightistic_editorial_link( $field( 'url' ) ),
		'image'       => absint( $field( 'image' ) ),
	);
	if ( in_array( $type, array( 'affiliate', 'resource' ), true ) && ( ! $result['url'] || ! $result['title'] ) ) {
		return array();
	}
	return $result;
}

function insightistic_editorial_cards( $post_id ) {
	$cards = get_post_meta( $post_id, '_insightistic_editorial_cards', true );
	$result = array();
	foreach ( array_slice( (array) $cards, 0, 3 ) as $raw ) {
		$clean = insightistic_editorial_sanitize_card( $raw );
		if ( ! $clean ) {
			continue;
		}
		$preset = insightistic_editorial_products()[ $clean['type'] ] ?? array();
		if ( $preset ) {
			$clean['title']       = $clean['title'] ?: $preset['title'];
			$clean['description'] = $clean['description'] ?: $preset['description'];
			$clean['url']         = $preset['url'];
		}
		$result[] = $clean;
	}
	return $result;
}

add_action( 'add_meta_boxes_post', function () {
	add_meta_box( 'insightistic-editorial-recommendations', __( 'Article sidebar recommendations', 'insightistic-marketing' ), 'insightistic_editorial_metabox', 'post', 'side', 'default' );
} );

function insightistic_editorial_metabox( $post ) {
	wp_nonce_field( 'insightistic_editorial_save', 'insightistic_editorial_nonce' );
	$saved = (array) get_post_meta( $post->ID, '_insightistic_editorial_cards', true );
	$types = array_map( static function ( $product ) {
		return $product['title'];
	}, insightistic_editorial_products() );
	$types['affiliate'] = __( 'Affiliate (disclosed)', 'insightistic-marketing' );
	$types['resource']  = __( 'Unpaid resource', 'insightistic-marketing' );
	echo '<p>' . esc_html__( 'Choose only relevant recommendations. For Hostinger, paste your verified affiliate link and choose Affiliate. Empty cards do not appear. First-party products use their verified destination.', 'insightistic-marketing' ) . '</p>';
	for ( $i = 0; $i < 3; ++$i ) {
		$card   = $saved[ $i ] ?? array();
		$prefix = 'insightistic-card-' . $i . '-';
		$name   = 'insightistic_editorial_cards[' . $i . ']';
		?>
		<fieldset class="ins-editorial-admin-card">
			<legend><strong><?php printf( esc_html__( 'Recommendation %d', 'insightistic-marketing' ), $i + 1 ); ?></strong></legend>
			<p><label for="<?php echo esc_attr( $prefix . 'type' ); ?>"><?php esc_html_e( 'Type', 'insightistic-marketing' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $prefix . 'type' ); ?>" name="<?php echo esc_attr( $name . '[type]' ); ?>">
				<option value=""><?php esc_html_e( 'None', 'insightistic-marketing' ); ?></option>
				<?php foreach ( $types as $type => $label ) : ?>
					<option value="<?php echo esc_attr( $type ); ?>" <?php selected( $card['type'] ?? '', $type ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select></p>
			<?php
			foreach ( array(
				'title'       => __( 'Card title', 'insightistic-marketing' ),
				'description' => __( 'Why it helps with this article', 'insightistic-marketing' ),
				'url'         => __( 'HTTPS link (affiliate or unpaid resource)', 'insightistic-marketing' ),
			) as $field => $label ) :
				?>
				<p><label for="<?php echo esc_attr( $prefix . $field ); ?>"><?php echo esc_html( $label ); ?></label>
				<input class="widefat" id="<?php echo esc_attr( $prefix . $field ); ?>" name="<?php echo esc_attr( $name . '[' . $field . ']' ); ?>" type="<?php echo 'url' === $field ? 'url' : 'text'; ?>" value="<?php echo esc_attr( $card[ $field ] ?? '' ); ?>"></p>
			<?php endforeach; ?>
			<p><label for="<?php echo esc_attr( $prefix . 'image' ); ?>"><?php esc_html_e( 'Optional banner (Media Library image ID)', 'insightistic-marketing' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $prefix . 'image' ); ?>" name="<?php echo esc_attr( $name . '[image]' ); ?>" type="number" min="1" step="1" value="<?php echo esc_attr( $card['image'] ?? '' ); ?>">
			<button class="button" type="button" data-ins-editorial-image="<?php echo esc_attr( $prefix . 'image' ); ?>"><?php esc_html_e( 'Choose banner', 'insightistic-marketing' ); ?></button></p>
		</fieldset>
		<?php
	}
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$screen = get_current_screen();
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && $screen && 'post' === $screen->post_type ) {
		wp_enqueue_media();
		wp_enqueue_script( 'insightistic-editorial-admin', INSIGHTISTIC_URI . '/assets/js/editorial-admin.js', array( 'media-editor' ), INSIGHTISTIC_MARKETING_VERSION, true );
	}
} );

add_action( 'save_post_post', function ( $post_id ) {
	if ( empty( $_POST['insightistic_editorial_nonce'] ) || ! is_string( $_POST['insightistic_editorial_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['insightistic_editorial_nonce'] ) ), 'insightistic_editorial_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$raw   = wp_unslash( $_POST['insightistic_editorial_cards'] ?? array() );
	$cards = array_map( 'insightistic_editorial_sanitize_card', array_slice( is_array( $raw ) ? $raw : array(), 0, 3 ) );
	// Preserve explicit slot choices, including holes, for the next edit.
	if ( array_filter( $cards ) ) {
		update_post_meta( $post_id, '_insightistic_editorial_cards', wp_slash( $cards ) );
	} else {
		delete_post_meta( $post_id, '_insightistic_editorial_cards' );
	}
} );
