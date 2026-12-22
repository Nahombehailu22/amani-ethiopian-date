<?php
/**
 * Formatting helpers for the Ethiopian Date block.
 *
 * @package EthiopianDateBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ethiopian month names in Ge'ez script (Amharic), indexed 1-13.
 *
 * These are proper nouns in a fixed script and are shown only when the
 * Amharic option is chosen, so they are not passed through translation.
 *
 * @return string[]
 */
function ethiopian_date_block_month_names_amharic() {
	return array(
		1  => 'መስከረም',
		2  => 'ጥቅምት',
		3  => 'ኅዳር',
		4  => 'ታኅሣሥ',
		5  => 'ጥር',
		6  => 'የካቲት',
		7  => 'መጋቢት',
		8  => 'ሚያዝያ',
		9  => 'ግንቦት',
		10 => 'ሰኔ',
		11 => 'ሐምሌ',
		12 => 'ነሐሴ',
		13 => 'ጳጉሜን',
	);
}

/**
 * Ethiopian month names in Latin transliteration, indexed 1-13.
 *
 * @return string[]
 */
function ethiopian_date_block_month_names_latin() {
	return array(
		1  => _x( 'Meskerem', 'Ethiopian month 1', 'ethiopian-date-block' ),
		2  => _x( 'Tikimt', 'Ethiopian month 2', 'ethiopian-date-block' ),
		3  => _x( 'Hidar', 'Ethiopian month 3', 'ethiopian-date-block' ),
		4  => _x( 'Tahsas', 'Ethiopian month 4', 'ethiopian-date-block' ),
		5  => _x( 'Tir', 'Ethiopian month 5', 'ethiopian-date-block' ),
		6  => _x( 'Yekatit', 'Ethiopian month 6', 'ethiopian-date-block' ),
		7  => _x( 'Megabit', 'Ethiopian month 7', 'ethiopian-date-block' ),
		8  => _x( 'Miazia', 'Ethiopian month 8', 'ethiopian-date-block' ),
		9  => _x( 'Ginbot', 'Ethiopian month 9', 'ethiopian-date-block' ),
		10 => _x( 'Sene', 'Ethiopian month 10', 'ethiopian-date-block' ),
		11 => _x( 'Hamle', 'Ethiopian month 11', 'ethiopian-date-block' ),
		12 => _x( 'Nehase', 'Ethiopian month 12', 'ethiopian-date-block' ),
		13 => _x( 'Pagume', 'Ethiopian month 13', 'ethiopian-date-block' ),
	);
}

/**
 * Formats an Ethiopian date as text.
 *
 * Amharic: "ታኅሣሥ 13 ቀን 2019 ዓ.ም."; English: "Tahsas 13, 2019 E.C.".
 *
 * @param array  $ethiopian Array with year, month and day keys.
 * @param string $language  'am' or 'en'.
 * @return string Unescaped text.
 */
function ethiopian_date_block_format( array $ethiopian, $language ) {
	$month = (int) $ethiopian['month'];
	$day   = (int) $ethiopian['day'];
	$year  = (int) $ethiopian['year'];

	if ( 'am' === $language ) {
		$names = ethiopian_date_block_month_names_amharic();
		return sprintf( '%1$s %2$d ቀን %3$d ዓ.ም.', $names[ $month ], $day, $year );
	}

	$names = ethiopian_date_block_month_names_latin();
	return sprintf(
		/* translators: 1: Ethiopian month name, 2: day of month, 3: Ethiopian year. "E.C." means Ethiopian calendar. */
		__( '%1$s %2$d, %3$d E.C.', 'ethiopian-date-block' ),
		$names[ $month ],
		$day,
		$year
	);
}

/**
 * Sanitizes block attributes and fills defaults.
 *
 * @param array $attributes Raw block attributes.
 * @return array{dateSource:string,fixedDate:string,language:string,showGregorian:bool}
 */
function ethiopian_date_block_sanitize_attributes( $attributes ) {
	$attributes = is_array( $attributes ) ? $attributes : array();

	$source = isset( $attributes['dateSource'] ) ? sanitize_key( $attributes['dateSource'] ) : 'today';
	$lang   = isset( $attributes['language'] ) ? sanitize_key( $attributes['language'] ) : 'am';
	$fixed  = isset( $attributes['fixedDate'] ) ? sanitize_text_field( (string) $attributes['fixedDate'] ) : '';

	return array(
		'dateSource'    => in_array( $source, array( 'today', 'fixed' ), true ) ? $source : 'today',
		'fixedDate'     => null !== Ethiopian_Date_Block_Converter::parse_gregorian_string( $fixed ) ? $fixed : '',
		'language'      => in_array( $lang, array( 'am', 'en' ), true ) ? $lang : 'am',
		'showGregorian' => ! empty( $attributes['showGregorian'] ),
	);
}

/**
 * Builds the data needed to render the block.
 *
 * @param array $attributes Block attributes.
 * @return array{ethiopian:array,ethiopian_text:string,gregorian_text:string,datetime:string,language:string}
 */
function ethiopian_date_block_get_render_data( $attributes ) {
	$atts     = ethiopian_date_block_sanitize_attributes( $attributes );
	$timezone = wp_timezone();

	if ( 'fixed' === $atts['dateSource'] && '' !== $atts['fixedDate'] ) {
		// Noon avoids any edge case around midnight/DST when formatting.
		$date = new DateTimeImmutable( $atts['fixedDate'] . ' 12:00:00', $timezone );
	} else {
		$date = current_datetime();
	}

	$ethiopian = Ethiopian_Date_Block_Converter::gregorian_to_ethiopian(
		(int) $date->format( 'Y' ),
		(int) $date->format( 'n' ),
		(int) $date->format( 'j' )
	);

	return array(
		'ethiopian'      => $ethiopian,
		'ethiopian_text' => ethiopian_date_block_format( $ethiopian, $atts['language'] ),
		'gregorian_text' => $atts['showGregorian']
			? wp_date( get_option( 'date_format', 'F j, Y' ), $date->getTimestamp(), $timezone )
			: '',
		'datetime'       => $date->format( 'Y-m-d' ),
		'language'       => $atts['language'],
	);
}
