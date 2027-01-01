<?php
/**
 * The list for visitors.
 *
 * @package EventList
 */

declare(strict_types=1);

namespace EventList;

/** The shortcode [event_list number="5"]. */
final readonly class Event_List {

	/**
	 * Needs somebody who finds events.
	 *
	 * @param Event_Query $query Finds them.
	 */
	public function __construct( private Event_Query $query ) {}

	/**
	 * Returns the HTML. A shortcode never prints anything itself.
	 *
	 * @param array<string, string>|string $attributes What the author wrote.
	 */
	public function render( array|string $attributes ): string {
		$attributes = shortcode_atts( array( 'number' => '5' ), $attributes, 'event_list' );
		$events     = $this->query->coming( time(), max( 1, min( 50, (int) $attributes['number'] ) ) )->posts;
		if ( array() === $events ) {
			return '<p>' . esc_html__( 'There are no events at the moment.', 'event-list' ) . '</p>';
		}
		$items = '';
		foreach ( $events as $event ) {
			$start  = (int) get_post_meta( $event->ID, Plugin::START, true );
			$items .= sprintf(
				'<li><a href="%s">%s</a><br><time datetime="%s">%s</time>, %s</li>',
				esc_url( (string) get_permalink( $event ) ),
				esc_html( get_the_title( $event ) ),
				esc_attr( (string) wp_date( 'c', $start ) ),
				esc_html( (string) wp_date( get_option( 'date_format' ) . ', ' . get_option( 'time_format' ), $start ) ),
				esc_html( (string) get_post_meta( $event->ID, Plugin::PLACE, true ) )
			);
		}

		return '<ul class="event-list">' . $items . '</ul>';
	}
}
