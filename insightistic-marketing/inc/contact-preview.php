<?php
/**
 * Contact validation on isolated preview sites only. No messages, records or
 * third-party calls are created here.
 *
 * @package Insightistic_Marketing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function insightistic_contact_is_preview() {
	return 'staging' === wp_get_environment_type() || in_array(
		strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ),
		array( 'staging.insightistic.com', 'website-dev.insightistic.com' ),
		true
	);
}

function insightistic_contact_topics() {
	return array(
		'support'     => array( __( 'Product support', 'insightistic-marketing' ), __( 'Account access, WordPress connections, and reports.', 'insightistic-marketing' ), 'activity' ),
		'sales'       => array( __( 'Sales & partnerships', 'insightistic-marketing' ), __( 'Plan fit, agency workflows, and working together.', 'insightistic-marketing' ), 'users' ),
		'feedback'    => array( __( 'Product feedback', 'insightistic-marketing' ), __( 'Tell us what would make Insightistic more useful.', 'insightistic-marketing' ), 'sparkles' ),
	);
}

function insightistic_preview_contact_handler() {
	if ( ! insightistic_contact_is_preview() ) {
		wp_send_json_error( array( 'message' => __( 'This preview handler is not available.', 'insightistic-marketing' ) ), 404 );
	}
	nocache_headers();
	$field = static function ( $key ) {
		$value = $_POST[ $key ] ?? ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return is_string( $value ) ? trim( wp_unslash( $value ) ) : '';
	};
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! wp_verify_nonce( sanitize_text_field( $field( 'preview_nonce' ) ), 'insightistic_contact_preview' ) || '' !== $field( 'website' ) ) {
		wp_send_json_error( array( 'message' => __( 'Refresh the preview and try again. Nothing was sent.', 'insightistic-marketing' ) ), 403 );
	}
	$valid = array(
		'name'    => '' !== sanitize_text_field( $field( 'name' ) ) && strlen( $field( 'name' ) ) <= 120,
		'email'   => is_email( $field( 'email' ) ) && strlen( $field( 'email' ) ) <= 254,
		'topic'   => array_key_exists( $field( 'topic' ), insightistic_contact_topics() ),
		'message' => strlen( sanitize_textarea_field( $field( 'message' ) ) ) >= 12 && strlen( $field( 'message' ) ) <= 6000,
	);
	$invalid = array_keys( array_filter( $valid, static function ( $value ) { return ! $value; } ) );
	if ( $invalid ) {
		wp_send_json_error( array(
			'message' => __( 'Check your name, email, topic and message, then try again.', 'insightistic-marketing' ),
			'fields'  => $invalid,
		), 422 );
	}
	wp_send_json_success( array( 'message' => __( 'Preview validated. Nothing was sent or saved.', 'insightistic-marketing' ) ) );
}
add_action( 'admin_post_insightistic_contact_preview', 'insightistic_preview_contact_handler' );
add_action( 'admin_post_nopriv_insightistic_contact_preview', 'insightistic_preview_contact_handler' );
