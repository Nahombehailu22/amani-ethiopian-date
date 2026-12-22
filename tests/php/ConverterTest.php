<?php
/**
 * Tests for Amani_Ethiopian_Date_Converter.
 *
 * @package AmaniEthiopianDate
 */

use PHPUnit\Framework\TestCase;

/**
 * Converter tests.
 */
final class ConverterTest extends TestCase {

	/**
	 * Known Gregorian => Ethiopian pairs.
	 *
	 * Sources checked independently: Ethiopian New Year (Meskerem 1) fell on
	 * 12 Sep 2023 (E.C. 2016) and 11 Sep 2024 (E.C. 2017); Genna (7 Jan) is
	 * Tahsas 29, or Tahsas 28 in Gregorian leap years.
	 *
	 * @return array<string, int[]>
	 */
	public static function known_pairs() {
		return array(
			'Pagume 6, 2015 (leap)'             => array( 2023, 9, 11, 2015, 13, 6 ),
			'New Year 2016 on 12 Sep 2023'      => array( 2023, 9, 12, 2016, 1, 1 ),
			'Pagume 5, 2016 (not leap)'         => array( 2024, 9, 10, 2016, 13, 5 ),
			'New Year 2017 on 11 Sep 2024'      => array( 2024, 9, 11, 2017, 1, 1 ),
			'12 Sep 2024 is Meskerem 2'         => array( 2024, 9, 12, 2017, 1, 2 ),
			'New Year 2018 on 11 Sep 2025'      => array( 2025, 9, 11, 2018, 1, 1 ),
			'Genna 2023 Tahsas 29'              => array( 2023, 1, 7, 2015, 4, 29 ),
			'Genna 2024 Tahsas 28 (Greg. leap)' => array( 2024, 1, 7, 2016, 4, 28 ),
			'Genna 2025 Tahsas 29'              => array( 2025, 1, 7, 2017, 4, 29 ),
			'Genna 2027 Tahsas 29'              => array( 2027, 1, 7, 2019, 4, 29 ),
			'Pagume 6, 2019 (leap)'             => array( 2027, 9, 11, 2019, 13, 6 ),
			'New Year 2020 on 12 Sep 2027'      => array( 2027, 9, 12, 2020, 1, 1 ),
			'1 Jan 2000'                        => array( 2000, 1, 1, 1992, 4, 22 ),
			'29 Feb 2024'                       => array( 2024, 2, 29, 2016, 6, 21 ),
			'1 Jan 1900'                        => array( 1900, 1, 1, 1892, 4, 23 ),
		);
	}

	/**
	 * Gregorian to Ethiopian.
	 *
	 * @dataProvider known_pairs
	 */
	public function test_gregorian_to_ethiopian( $gy, $gm, $gd, $ey, $em, $ed ) {
		$this->assertSame(
			array(
				'year'  => $ey,
				'month' => $em,
				'day'   => $ed,
			),
			Amani_Ethiopian_Date_Converter::gregorian_to_ethiopian( $gy, $gm, $gd )
		);
	}

	/**
	 * Ethiopian to Gregorian.
	 *
	 * @dataProvider known_pairs
	 */
	public function test_ethiopian_to_gregorian( $gy, $gm, $gd, $ey, $em, $ed ) {
		$this->assertSame(
			array(
				'year'  => $gy,
				'month' => $gm,
				'day'   => $gd,
			),
			Amani_Ethiopian_Date_Converter::ethiopian_to_gregorian( $ey, $em, $ed )
		);
	}

	public function test_12_september_2023_vs_2024() {
		$y2023 = Amani_Ethiopian_Date_Converter::gregorian_to_ethiopian( 2023, 9, 12 );
		$y2024 = Amani_Ethiopian_Date_Converter::gregorian_to_ethiopian( 2024, 9, 12 );
		$this->assertSame( 1, $y2023['day'], '12 Sep 2023 is New Year after leap year 2015.' );
		$this->assertSame( 2, $y2024['day'], '12 Sep 2024 is the second day of the year.' );
	}

	public function test_leap_years() {
		foreach ( array( 2011, 2015, 2019, 2023 ) as $year ) {
			$this->assertTrue( Amani_Ethiopian_Date_Converter::is_ethiopian_leap_year( $year ), (string) $year );
			$this->assertSame( 6, Amani_Ethiopian_Date_Converter::days_in_ethiopian_month( $year, 13 ) );
			$this->assertTrue( Amani_Ethiopian_Date_Converter::is_valid_ethiopian_date( $year, 13, 6 ) );
		}
		foreach ( array( 2012, 2013, 2014, 2016, 2017, 2018 ) as $year ) {
			$this->assertFalse( Amani_Ethiopian_Date_Converter::is_ethiopian_leap_year( $year ), (string) $year );
			$this->assertSame( 5, Amani_Ethiopian_Date_Converter::days_in_ethiopian_month( $year, 13 ) );
			$this->assertFalse( Amani_Ethiopian_Date_Converter::is_valid_ethiopian_date( $year, 13, 6 ) );
		}
	}

	public function test_pagume_6_followed_by_new_year() {
		$jdn = Amani_Ethiopian_Date_Converter::ethiopian_to_jdn( 2015, 13, 6 );
		$this->assertSame(
			array(
				'year'  => 2016,
				'month' => 1,
				'day'   => 1,
			),
			Amani_Ethiopian_Date_Converter::jdn_to_ethiopian( $jdn + 1 )
		);
	}

	public function test_invalid_dates() {
		$this->assertFalse( Amani_Ethiopian_Date_Converter::is_valid_ethiopian_date( 2016, 14, 1 ) );
		$this->assertFalse( Amani_Ethiopian_Date_Converter::is_valid_ethiopian_date( 2016, 1, 31 ) );
		$this->assertFalse( Amani_Ethiopian_Date_Converter::is_valid_ethiopian_date( 2016, 0, 1 ) );
		$this->assertFalse( Amani_Ethiopian_Date_Converter::is_valid_gregorian_date( 2023, 2, 29 ) );
		$this->assertTrue( Amani_Ethiopian_Date_Converter::is_valid_gregorian_date( 2000, 2, 29 ) );
		$this->assertFalse( Amani_Ethiopian_Date_Converter::is_valid_gregorian_date( 1900, 2, 29 ) );
	}

	public function test_parse_gregorian_string() {
		$this->assertSame(
			array(
				'year'  => 2024,
				'month' => 2,
				'day'   => 29,
			),
			Amani_Ethiopian_Date_Converter::parse_gregorian_string( '2024-02-29' )
		);
		foreach ( array( '', '2023-02-29', '2023-9-1', '2023-09-01 ', '<script>', null, 20230901 ) as $bad ) {
			$this->assertNull( Amani_Ethiopian_Date_Converter::parse_gregorian_string( $bad ) );
		}
	}

	/**
	 * Every day from 1900-01-01 to 2100-12-31 round-trips, is a valid
	 * Ethiopian date, and follows the previous day without gaps.
	 */
	public function test_round_trip_1900_to_2100() {
		$start  = Amani_Ethiopian_Date_Converter::gregorian_to_jdn( 1900, 1, 1 );
		$end    = Amani_Ethiopian_Date_Converter::gregorian_to_jdn( 2100, 12, 31 );
		$prev   = null;
		$checks = 0;

		for ( $jdn = $start; $jdn <= $end; $jdn++ ) {
			$g = Amani_Ethiopian_Date_Converter::jdn_to_gregorian( $jdn );
			$e = Amani_Ethiopian_Date_Converter::gregorian_to_ethiopian( $g['year'], $g['month'], $g['day'] );

			if ( Amani_Ethiopian_Date_Converter::ethiopian_to_gregorian( $e['year'], $e['month'], $e['day'] ) !== $g ) {
				$this->fail( "Round trip failed at JDN $jdn" );
			}
			if ( ! Amani_Ethiopian_Date_Converter::is_valid_ethiopian_date( $e['year'], $e['month'], $e['day'] ) ) {
				$this->fail( "Invalid Ethiopian date at JDN $jdn" );
			}
			if ( null !== $prev ) {
				$next_day   = $e['year'] === $prev['year'] && $e['month'] === $prev['month'] && $e['day'] === $prev['day'] + 1;
				$next_month = $e['year'] === $prev['year'] && $e['month'] === $prev['month'] + 1 && 1 === $e['day'] && 30 === $prev['day'];
				$next_year  = $e['year'] === $prev['year'] + 1 && 1 === $e['month'] && 1 === $e['day'] && 13 === $prev['month']
					&& Amani_Ethiopian_Date_Converter::days_in_ethiopian_month( $prev['year'], 13 ) === $prev['day'];
				if ( ! ( $next_day || $next_month || $next_year ) ) {
					$this->fail( "Discontinuity at JDN $jdn" );
				}
			}
			$prev = $e;
			++$checks;
		}

		$this->assertSame( $end - $start + 1, $checks );
	}

	/**
	 * Cross-check Gregorian JDN against PHP's calendar extension when present.
	 */
	public function test_gregorian_jdn_matches_calendar_extension() {
		if ( ! function_exists( 'gregoriantojd' ) ) {
			$this->markTestSkipped( 'calendar extension not installed' );
		}
		for ( $year = 1900; $year <= 2100; $year += 7 ) {
			foreach ( array( array( 1, 1 ), array( 2, 28 ), array( 3, 1 ), array( 9, 11 ), array( 12, 31 ) ) as $md ) {
				$this->assertSame(
					gregoriantojd( $md[0], $md[1], $year ),
					Amani_Ethiopian_Date_Converter::gregorian_to_jdn( $year, $md[0], $md[1] )
				);
			}
		}
	}
}
