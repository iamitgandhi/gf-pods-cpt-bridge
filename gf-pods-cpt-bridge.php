<?php
/**
 * Plugin Name:       GF PODS CPT Bridge
 * Plugin URI:        https://github.com/iamitgandhi/gf-pods-cpt-bridge
 * Description:       Automatically maps Gravity Forms submissions into Custom Post Types and PODS fields with pending editorial review.
 * Version:           1.0.0
 * Author:            Amit Kumar Gandhi
 * Author URI:        https://www.amitkumargandhi.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gf-pods-cpt-bridge
 * Requires at least: 6.0
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'gform_after_submission', 'gf_pods_cpt_bridge_handle_submission', 10, 2 );

/**
 * Create a pending CPT entry from a Gravity Forms submission.
 *
 * Filter `gf_pods_cpt_bridge_mapping` to customize form IDs, CPT slug, and field IDs.
 *
 * @param array $entry Gravity Forms entry array.
 * @param array $form  Gravity Forms form object.
 */
function gf_pods_cpt_bridge_handle_submission( $entry, $form ) {
	$default_mapping = [
		'form_id'    => 0, // Set to your Gravity Form ID via filter.
		'post_type'  => 'post',
		'title_id'   => '1',
		'content_id' => '2',
		'email_id'   => '3',
	];

	$mapping = apply_filters( 'gf_pods_cpt_bridge_mapping', $default_mapping, $form );

	if ( empty( $mapping['form_id'] ) || (int) $form['id'] !== (int) $mapping['form_id'] ) {
		return;
	}

	$title   = sanitize_text_field( rgar( $entry, $mapping['title_id'] ) );
	$content = wp_kses_post( rgar( $entry, $mapping['content_id'] ) );
	$email   = sanitize_email( rgar( $entry, $mapping['email_id'] ) );

	if ( empty( $title ) ) {
		return;
	}

	$post_id = wp_insert_post(
		[
			'post_type'    => sanitize_key( $mapping['post_type'] ),
			'post_title'   => $title,
			'post_content' => $content,
			'post_status'  => 'pending',
		]
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}

	if ( ! empty( $email ) ) {
		update_post_meta( $post_id, 'contact_email', $email );

		if ( function_exists( 'pods' ) ) {
			$pod = pods( sanitize_key( $mapping['post_type'] ), $post_id );
			if ( $pod ) {
				$pod->save( [ 'contact_email' => $email ] );
			}
		}
	}
}
