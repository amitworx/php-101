<?php
/**
 * Plugin Name:       Event List
 * Description:       Events with a date and a place, a list for your pages, and an API.
 * Version:           1.0.0
 * Requires at least: 6.8
 * Requires PHP:      8.4
 * Author:            Modern PHP
 * License:           GPL-2.0-or-later
 * Text Domain:       event-list
 *
 * @package EventList
 */

declare(strict_types=1);

namespace EventList;

defined( 'ABSPATH' ) || exit;

foreach ( array( 'event-details', 'event-query', 'details-box', 'events-controller', 'event-list', 'plugin' ) as $event_list_file ) {
	require_once __DIR__ . "/includes/class-$event_list_file.php";
}

( new Plugin() )->register();

register_activation_hook( __FILE__, array( Plugin::class, 'activate' ) );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
