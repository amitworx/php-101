<?php
/**
 * Finds events.
 *
 * @package EventList
 */

declare(strict_types=1);

namespace EventList;

/** Used by the list and by the API. */
final readonly class Event_Query {

	/**
	 * Published events that are not over yet, the next one first.
	 *
	 * @param int $now    Seconds, UTC.
	 * @param int $number How many at most.
	 * @param int $page   Which page, from 1.
	 */
	public function coming( int $now, int $number, int $page = 1 ): \WP_Query {
		return new \WP_Query(
			array(
				'post_type'      => Plugin::TYPE,
				'post_status'    => 'publish',
				'has_password'   => false,
				'posts_per_page' => $number,
				'paged'          => $page,
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- A club has hundreds of events, not millions.
				'meta_query'     => array(
					'end'   => array(
						'key'     => Plugin::END,
						'value'   => $now,
						'compare' => '>=',
						'type'    => 'NUMERIC',
					),
					'start' => array(
						'key'  => Plugin::START,
						'type' => 'NUMERIC',
					),
				),
				'orderby'        => array(
					'start' => 'ASC',
					'ID'    => 'ASC',
				),
			)
		);
	}
}
