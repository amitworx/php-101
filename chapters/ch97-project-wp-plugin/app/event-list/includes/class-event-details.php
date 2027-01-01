<?php
/**
 * The date and the place of an event.
 *
 * @package EventList
 */

declare(strict_types=1);

namespace EventList;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

/** Can't be wrong: whoever has one doesn't need to check it again. */
final readonly class Event_Details {

	private const FORMAT = 'Y-m-d\TH:i';

	/**
	 * Use from_input() instead.
	 *
	 * @param DateTimeImmutable $start When it begins.
	 * @param DateTimeImmutable $end   When it ends.
	 * @param string            $place Where it is.
	 */
	private function __construct(
		public DateTimeImmutable $start,
		public DateTimeImmutable $end,
		public string $place,
	) {}

	/**
	 * Checks what somebody has typed.
	 *
	 * @param string       $start Such as 2027-03-01T19:00.
	 * @param string       $end   The same. Empty means: two hours later.
	 * @param string       $place Where it is.
	 * @param DateTimeZone $zone  The time zone of the website.
	 * @throws InvalidArgumentException With the name of the field as its message.
	 */
	public static function from_input( string $start, string $end, string $place, DateTimeZone $zone ): self {
		$from  = self::moment( $start, $zone ) ?? throw new InvalidArgumentException( 'start' );
		$until = '' === $end ? $from->modify( '+2 hours' ) : self::moment( $end, $zone );
		if ( null === $until || $until <= $from ) {
			throw new InvalidArgumentException( 'end' );
		}
		$place = trim( $place );
		if ( '' === $place || mb_strlen( $place ) > 200 ) {
			throw new InvalidArgumentException( 'place' );
		}

		return new self( $from, $until, $place );
	}

	/**
	 * Reads a date and refuses 31 February.
	 *
	 * @param string       $text What was typed.
	 * @param DateTimeZone $zone The time zone.
	 */
	private static function moment( string $text, DateTimeZone $zone ): ?DateTimeImmutable {
		$moment = DateTimeImmutable::createFromFormat( '!' . self::FORMAT, $text, $zone );

		return false !== $moment && $moment->format( self::FORMAT ) === $text ? $moment : null;
	}
}
