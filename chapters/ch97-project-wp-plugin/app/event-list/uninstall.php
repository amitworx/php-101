<?php
/**
 * Runs when somebody deletes the plugin, and not when it's only switched off.
 *
 * @package EventList
 */

declare(strict_types=1);

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$event_list_ids = get_posts(
	array(
		'post_type'   => 'event_list_event',
		'post_status' => array( 'any', 'trash', 'auto-draft' ),
		'numberposts' => -1,
		'fields'      => 'ids',
	)
);
foreach ( $event_list_ids as $event_list_id ) {
	wp_delete_post( $event_list_id, true );
}
