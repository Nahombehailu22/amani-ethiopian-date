<?php
/**
 * Gregorian <-> Ethiopian calendar conversion.
 *
 * Pure PHP, no WordPress functions and no PHP extensions required, so it can be
 * unit tested without a WordPress install.
 *
 * Both calendars are converted through the Julian Day Number (JDN).
 *
 * The Ethiopian calendar has 12 months of 30 days plus Pagume, which has
 * 5 days, or 6 days in an Ethiopian leap year. An Ethiopian year Y is a leap
 * year when Y mod 4 = 3 (the year before Gregorian leap-year February).
 *
 * @package EthiopianDateBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Ethiopian_Date_Block_Converter' ) ) {

	/**
	 * Calendar converter.
	 */
	final class Ethiopian_Date_Block_Converter {

		/**
		 * JDN of the Ethiopian (Amete Mihret) epoch, minus 365.
		 *
		 * Meskerem 1, year 1 = JDN 1724221 (29 August 8 CE, Julian calendar).
		 *
		 * @var int
		 */
		const JD_EPOCH_OFFSET = 1723856;

		/**
		 * Whether an Ethiopian year is a leap year (Pagume has 6 days).
		 *
		 * @param int $year Ethiopian year.
		 * @return bool
		 */
		public static function is_ethiopian_leap_year( $year ) {
			return 3 === self::mod( (int) $year, 4 );
		}

		/**
		 * Whether a Gregorian year is a leap year.
		 *
		 * @param int $year Gregorian year.
		 * @return bool
		 */
		public static function is_gregorian_leap_year( $year ) {
			$year = (int) $year;
			return ( 0 === $year % 4 && 0 !== $year % 100 ) || 0 === $year % 400;
		}

		/**
		 * Number of days in an Ethiopian month.
		 *
		 * @param int $year  Ethiopian year.
		 * @param int $month Ethiopian month, 1-13.
		 * @return int
		 */
		public static function days_in_ethiopian_month( $year, $month ) {
			if ( 13 === (int) $month ) {
				return self::is_ethiopian_leap_year( $year ) ? 6 : 5;
			}
			return 30;
		}

		/**
		 * Whether an Ethiopian date is valid.
		 *
		 * @param int $year  Ethiopian year.
		 * @param int $month Ethiopian month, 1-13.
		 * @param int $day   Day of month.
		 * @return bool
		 */
		public static function is_valid_ethiopian_date( $year, $month, $day ) {
			$month = (int) $month;
			$day   = (int) $day;
			if ( $month < 1 || $month > 13 || $day < 1 ) {
				return false;
			}
			return $day <= self::days_in_ethiopian_month( (int) $year, $month );
		}

		/**
		 * Whether a Gregorian date is valid.
		 *
		 * @param int $year  Gregorian year.
		 * @param int $month Month, 1-12.
		 * @param int $day   Day of month.
		 * @return bool
		 */
		public static function is_valid_gregorian_date( $year, $month, $day ) {
			$month = (int) $month;
			$day   = (int) $day;
			if ( $month < 1 || $month > 12 || $day < 1 ) {
				return false;
			}
			$days = array( 31, self::is_gregorian_leap_year( $year ) ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31 );
			return $day <= $days[ $month - 1 ];
		}

		/**
		 * Gregorian date to Julian Day Number.
		 *
		 * @param int $year  Gregorian year.
		 * @param int $month Month, 1-12.
		 * @param int $day   Day of month.
		 * @return int
		 */
		public static function gregorian_to_jdn( $year, $month, $day ) {
			$a = intdiv( 14 - (int) $month, 12 );
			$y = (int) $year + 4800 - $a;
			$m = (int) $month + 12 * $a - 3;
			return (int) $day + intdiv( 153 * $m + 2, 5 ) + 365 * $y
				+ self::floor_div( $y, 4 ) - self::floor_div( $y, 100 ) + self::floor_div( $y, 400 ) - 32045;
		}

		/**
		 * Julian Day Number to Gregorian date.
		 *
		 * @param int $jdn Julian Day Number.
		 * @return array{year:int,month:int,day:int}
		 */
		public static function jdn_to_gregorian( $jdn ) {
			$a = (int) $jdn + 32044;
			$b = self::floor_div( 4 * $a + 3, 146097 );
			$c = $a - self::floor_div( 146097 * $b, 4 );
			$d = self::floor_div( 4 * $c + 3, 1461 );
			$e = $c - self::floor_div( 1461 * $d, 4 );
			$m = self::floor_div( 5 * $e + 2, 153 );

			return array(
				'year'  => 100 * $b + $d - 4800 + self::floor_div( $m, 10 ),
				'month' => $m + 3 - 12 * self::floor_div( $m, 10 ),
				'day'   => $e - self::floor_div( 153 * $m + 2, 5 ) + 1,
			);
		}

		/**
		 * Ethiopian date to Julian Day Number.
		 *
		 * @param int $year  Ethiopian year.
		 * @param int $month Ethiopian month, 1-13.
		 * @param int $day   Day of month.
		 * @return int
		 */
		public static function ethiopian_to_jdn( $year, $month, $day ) {
			$year = (int) $year;
			return self::JD_EPOCH_OFFSET + 365 + 365 * ( $year - 1 ) + self::floor_div( $year, 4 )
				+ 30 * (int) $month + (int) $day - 31;
		}

		/**
		 * Julian Day Number to Ethiopian date.
		 *
		 * @param int $jdn Julian Day Number.
		 * @return array{year:int,month:int,day:int}
		 */
		public static function jdn_to_ethiopian( $jdn ) {
			$offset = (int) $jdn - self::JD_EPOCH_OFFSET;
			$r      = self::mod( $offset, 1461 );
			$n      = ( $r % 365 ) + 365 * intdiv( $r, 1460 );

			return array(
				'year'  => 4 * self::floor_div( $offset, 1461 ) + intdiv( $r, 365 ) - intdiv( $r, 1460 ),
				'month' => intdiv( $n, 30 ) + 1,
				'day'   => ( $n % 30 ) + 1,
			);
		}

		/**
		 * Gregorian date to Ethiopian date.
		 *
		 * @param int $year  Gregorian year.
		 * @param int $month Month, 1-12.
		 * @param int $day   Day of month.
		 * @return array{year:int,month:int,day:int}
		 */
		public static function gregorian_to_ethiopian( $year, $month, $day ) {
			return self::jdn_to_ethiopian( self::gregorian_to_jdn( $year, $month, $day ) );
		}

		/**
		 * Ethiopian date to Gregorian date.
		 *
		 * @param int $year  Ethiopian year.
		 * @param int $month Ethiopian month, 1-13.
		 * @param int $day   Day of month.
		 * @return array{year:int,month:int,day:int}
		 */
		public static function ethiopian_to_gregorian( $year, $month, $day ) {
			return self::jdn_to_gregorian( self::ethiopian_to_jdn( $year, $month, $day ) );
		}

		/**
		 * Parses a strict YYYY-MM-DD Gregorian date string.
		 *
		 * @param mixed $value Raw value.
		 * @return array{year:int,month:int,day:int}|null Null when invalid.
		 */
		public static function parse_gregorian_string( $value ) {
			if ( ! is_string( $value ) || ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m ) ) {
				return null;
			}
			$year  = (int) $m[1];
			$month = (int) $m[2];
			$day   = (int) $m[3];
			if ( ! self::is_valid_gregorian_date( $year, $month, $day ) ) {
				return null;
			}
			return array(
				'year'  => $year,
				'month' => $month,
				'day'   => $day,
			);
		}

		/**
		 * Floor division for integers (rounds toward negative infinity).
		 *
		 * @param int $a Dividend.
		 * @param int $b Divisor (positive).
		 * @return int
		 */
		private static function floor_div( $a, $b ) {
			return (int) floor( $a / $b );
		}

		/**
		 * Non-negative modulo.
		 *
		 * @param int $a Dividend.
		 * @param int $b Divisor (positive).
		 * @return int
		 */
		private static function mod( $a, $b ) {
			return ( ( $a % $b ) + $b ) % $b;
		}
	}
}
