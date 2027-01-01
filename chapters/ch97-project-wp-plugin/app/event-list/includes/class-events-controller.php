<?php
/**
 * The REST API.
 *
 * @package EventList
 */

declare(strict_types=1);

namespace EventList;

use InvalidArgumentException;

/** Everyone may read. Only people who may publish can write. */
final readonly class Events_Controller {

	/**
	 * Needs somebody who finds events.
	 *
	 * @param Event_Query $query Finds them.
	 */
	public function __construct( private Event_Query $query ) {}

	/** Tells WordPress about the two routes. */
	public function register_routes(): void {
		register_rest_route(
			'event-list/v1',
			'/events',
			array(
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $this, 'read' ),
					'permission_callback' => '__return_true',
					'args'                => array(
						'page'     => array(
							'type'    => 'integer',
							'minimum' => 1,
							'default' => 1,
						),
						'per_page' => array(
							'type'    => 'integer',
							'minimum' => 1,
							'maximum' => 50,
							'default' => 10,
						),
					),
				),
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'create' ),
					'permission_callback' => static fn (): bool => current_user_can( 'publish_posts' ),
					'args'                => array(
						'title' => array(
							'type'      => 'string',
							'required'  => true,
							'minLength' => 1,
							'maxLength' => 200,
						),
						'start' => array(
							'type'     => 'string',
							'required' => true,
						),
						'end'   => array(
							'type'    => 'string',
							'default' => '',
						),
						'place' => array(
							'type'     => 'string',
							'required' => true,
						),
					),
				),
			)
		);
	}

	/**
	 * The coming events.
	 *
	 * @param \WP_REST_Request $request The checked request.
	 */
	public function read( \WP_REST_Request $request ): \WP_REST_Response {
		$found    = $this->query->coming( time(), $request['per_page'], $request['page'] );
		$response = new \WP_REST_Response( array_map( $this->to_array( ... ), $found->posts ) );
		$response->header( 'X-WP-Total', (string) $found->found_posts );
		$response->header( 'X-WP-TotalPages', (string) $found->max_num_pages );

		return $response;
	}

	/**
	 * Adds an event.
	 *
	 * @param \WP_REST_Request $request The checked request.
	 */
	public function create( \WP_REST_Request $request ): \WP_REST_Response|\WP_Error {
		try {
			$details = Event_Details::from_input( $request['start'], $request['end'], sanitize_text_field( $request['place'] ), wp_timezone() );
		} catch ( InvalidArgumentException $problem ) {
			/* translators: %s: the name of a field */
			return new \WP_Error( 'event_list_invalid', sprintf( __( 'Please check the field "%s".', 'event-list' ), $problem->getMessage() ), array( 'status' => 400 ) );
		}
		$id = wp_insert_post(
			array(
				'post_type'   => Plugin::TYPE,
				'post_status' => 'publish',
				'post_title'  => wp_slash( sanitize_text_field( $request['title'] ) ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		Plugin::save( $id, $details );

		return new \WP_REST_Response( $this->to_array( get_post( $id ) ), 201 );
	}

	/**
	 * What the outside world may see of an event.
	 *
	 * @param \WP_Post $event The event.
	 * @return array<string, int|string>
	 */
	private function to_array( \WP_Post $event ): array {
		return array(
			'id'    => $event->ID,
			'title' => html_entity_decode( get_the_title( $event ), ENT_QUOTES ),
			'start' => (string) wp_date( 'c', (int) get_post_meta( $event->ID, Plugin::START, true ) ),
			'end'   => (string) wp_date( 'c', (int) get_post_meta( $event->ID, Plugin::END, true ) ),
			'place' => (string) get_post_meta( $event->ID, Plugin::PLACE, true ),
			'link'  => (string) get_permalink( $event ),
		);
	}
}
