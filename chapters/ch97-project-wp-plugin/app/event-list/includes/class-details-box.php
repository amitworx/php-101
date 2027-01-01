<?php
/**
 * The form for the date and the place.
 *
 * @package EventList
 */

declare(strict_types=1);

namespace EventList;

use InvalidArgumentException;

/** A box below the editor. */
final readonly class Details_Box {

	private const NONCE = 'event_list_details';

	/** Called only in the admin area. */
	public function register(): void {
		add_action( 'add_meta_boxes_' . Plugin::TYPE, array( $this, 'add' ) );
		add_action( 'save_post_' . Plugin::TYPE, array( $this, 'save' ) );
	}

	/** Adds the box. */
	public function add(): void {
		add_meta_box( 'event-list-details', __( 'When and where?', 'event-list' ), array( $this, 'show' ), Plugin::TYPE, 'normal', 'high' );
	}

	/**
	 * Prints the form.
	 *
	 * @param \WP_Post $post The event.
	 */
	public function show( \WP_Post $post ): void {
		$rejected = get_transient( self::draft_key( $post->ID ) );
		$values   = is_array( $rejected ) ? $rejected : $this->saved_values( $post->ID );
		$messages = array(
			'start' => __( 'Please enter a complete date and time for the start.', 'event-list' ),
			'end'   => __( 'The end must be after the start.', 'event-list' ),
			'place' => __( 'Please say where it is, in up to 200 characters.', 'event-list' ),
		);
		$wrong    = $values['wrong'] ?? '';

		wp_nonce_field( self::NONCE, self::NONCE );
		if ( '' !== $wrong ) {
			wp_admin_notice( __( 'The date and the place were not saved.', 'event-list' ) . ' ' . $messages[ $wrong ], array( 'type' => 'error' ) );
		}
		$this->field( 'start', 'datetime-local', __( 'Start (required)', 'event-list' ), '', $values['start'], 'start' === $wrong ? $messages['start'] : '' );
		$this->field( 'end', 'datetime-local', __( 'End', 'event-list' ), __( 'If you leave this empty, the event takes two hours.', 'event-list' ), $values['end'], 'end' === $wrong ? $messages['end'] : '' );
		$this->field( 'place', 'text', __( 'Place (required)', 'event-list' ), __( 'For example: Town hall, Room 2', 'event-list' ), $values['place'], 'place' === $wrong ? $messages['place'] : '' );
	}

	/**
	 * Saves what was typed, or keeps it for the next try.
	 *
	 * @param int $post_id The event.
	 */
	public function save( int $post_id ): void {
		$nonce = sanitize_key( wp_unslash( $_POST[ self::NONCE ] ?? '' ) );
		if ( ! wp_verify_nonce( $nonce, self::NONCE ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}
		$input = array();
		foreach ( array( 'start', 'end', 'place' ) as $name ) {
			$input[ $name ] = sanitize_text_field( wp_unslash( $_POST[ "event_list_$name" ] ?? '' ) );
		}
		try {
			Plugin::save( $post_id, Event_Details::from_input( $input['start'], $input['end'], $input['place'], wp_timezone() ) );
			delete_transient( self::draft_key( $post_id ) );
		} catch ( InvalidArgumentException $problem ) {
			set_transient( self::draft_key( $post_id ), $input + array( 'wrong' => $problem->getMessage() ), 10 * MINUTE_IN_SECONDS );
		}
	}

	/**
	 * Prints one field with its label, its help and its error.
	 *
	 * @param string $name  The field.
	 * @param string $type  The type of the input.
	 * @param string $label What it is called.
	 * @param string $help  A hint, or nothing.
	 * @param string $value What is in it.
	 * @param string $error What is wrong with it, or nothing.
	 */
	private function field( string $name, string $type, string $label, string $help, string $value, string $error ): void {
		$id   = "event-list-$name";
		$text = '' === $error ? $help : $error;
		printf( '<p><label for="%s"><strong>%s</strong></label><br>', esc_attr( $id ), esc_html( $label ) );
		printf(
			'<input id="%1$s" name="event_list_%2$s" type="%3$s" value="%4$s" class="regular-text"%5$s%6$s>',
			esc_attr( $id ),
			esc_attr( $name ),
			esc_attr( $type ),
			esc_attr( $value ),
			'' === $error ? '' : ' aria-invalid="true"',
			'' === $text ? '' : ' aria-describedby="' . esc_attr( $id ) . '-text"'
		);
		if ( '' !== $text ) {
			printf( '<br><span id="%s-text" class="description">%s</span>', esc_attr( $id ), esc_html( $text ) );
		}
		echo '</p>';
	}

	/**
	 * What is in the database, in the form that the fields understand.
	 *
	 * @param int $post_id The event.
	 * @return array<string, string>
	 */
	private function saved_values( int $post_id ): array {
		$start = (int) get_post_meta( $post_id, Plugin::START, true );

		return array(
			'start' => 0 === $start ? '' : (string) wp_date( 'Y-m-d\TH:i', $start ),
			'end'   => 0 === $start ? '' : (string) wp_date( 'Y-m-d\TH:i', (int) get_post_meta( $post_id, Plugin::END, true ) ),
			'place' => (string) get_post_meta( $post_id, Plugin::PLACE, true ),
		);
	}

	/**
	 * Where the rejected input waits. Every person has their own.
	 *
	 * @param int $post_id The event.
	 */
	private static function draft_key( int $post_id ): string {
		return 'event_list_draft_' . $post_id . '_' . get_current_user_id();
	}
}
