<?php
/**
 * Connects the plugin with WordPress.
 *
 * @package EventList
 */

declare(strict_types=1);

namespace EventList;

/** The only class that knows all the others. */
final readonly class Plugin {

	public const TYPE  = 'event_list_event';
	public const START = '_event_list_start';
	public const END   = '_event_list_end';
	public const PLACE = '_event_list_place';

	/** Hangs everything up on its hook. Nothing else happens here. */
	public function register(): void {
		$query = new Event_Query();
		add_action( 'init', array( self::class, 'register_type' ) );
		add_action( 'rest_api_init', array( new Events_Controller( $query ), 'register_routes' ) );
		add_shortcode( 'event_list', array( new Event_List( $query ), 'render' ) );
		if ( is_admin() ) {
			( new Details_Box() )->register();
		}
	}

	/** Tells WordPress about the new kind of content. */
	public static function register_type(): void {
		register_post_type(
			self::TYPE,
			array(
				'labels'       => array(
					'name'          => __( 'Events', 'event-list' ),
					'singular_name' => __( 'Event', 'event-list' ),
					'add_new_item'  => __( 'Add an event', 'event-list' ),
					'edit_item'     => __( 'Change the event', 'event-list' ),
				),
				'public'       => true,
				'has_archive'  => true,
				'menu_icon'    => 'dashicons-calendar-alt',
				'supports'     => array( 'title', 'editor', 'thumbnail' ),
				'rewrite'      => array( 'slug' => 'events' ),
				'show_in_rest' => true,
			)
		);
	}

	/** The new addresses work only after the rules have been written again. */
	public static function activate(): void {
		self::register_type();
		flush_rewrite_rules();
	}

	/**
	 * Saves the details of an event.
	 *
	 * @param int           $post_id The event.
	 * @param Event_Details $details What to save.
	 */
	public static function save( int $post_id, Event_Details $details ): void {
		update_post_meta( $post_id, self::START, $details->start->getTimestamp() );
		update_post_meta( $post_id, self::END, $details->end->getTimestamp() );
		update_post_meta( $post_id, self::PLACE, wp_slash( $details->place ) );
	}
}
