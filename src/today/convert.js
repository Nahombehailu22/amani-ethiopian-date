/**
 * Gregorian -> Ethiopian conversion for the editor preview label.
 *
 * Mirrors includes/class-amani-ethiopian-date-converter.php (Julian Day Number
 * method). The front end is rendered in PHP; this is only used in the editor.
 */

const JD_EPOCH_OFFSET = 1723856;

export const AMHARIC_MONTHS = [
	'መስከረም',
	'ጥቅምት',
	'ኅዳር',
	'ታኅሣሥ',
	'ጥር',
	'የካቲት',
	'መጋቢት',
	'ሚያዝያ',
	'ግንቦት',
	'ሰኔ',
	'ሐምሌ',
	'ነሐሴ',
	'ጳጉሜን',
];

export const LATIN_MONTHS = [
	'Meskerem',
	'Tikimt',
	'Hidar',
	'Tahsas',
	'Tir',
	'Yekatit',
	'Megabit',
	'Miazia',
	'Ginbot',
	'Sene',
	'Hamle',
	'Nehase',
	'Pagume',
];

const mod = ( a, b ) => ( ( a % b ) + b ) % b;

export function gregorianToJdn( year, month, day ) {
	const a = Math.floor( ( 14 - month ) / 12 );
	const y = year + 4800 - a;
	const m = month + 12 * a - 3;
	return (
		day +
		Math.floor( ( 153 * m + 2 ) / 5 ) +
		365 * y +
		Math.floor( y / 4 ) -
		Math.floor( y / 100 ) +
		Math.floor( y / 400 ) -
		32045
	);
}

export function jdnToEthiopian( jdn ) {
	const offset = jdn - JD_EPOCH_OFFSET;
	const r = mod( offset, 1461 );
	const n = ( r % 365 ) + 365 * Math.floor( r / 1460 );
	return {
		year:
			4 * Math.floor( offset / 1461 ) +
			Math.floor( r / 365 ) -
			Math.floor( r / 1460 ),
		month: Math.floor( n / 30 ) + 1,
		day: ( n % 30 ) + 1,
	};
}

export function gregorianToEthiopian( year, month, day ) {
	return jdnToEthiopian( gregorianToJdn( year, month, day ) );
}

/**
 * Parses a strict YYYY-MM-DD string. Returns null when invalid.
 *
 * @param {string} value Date string.
 * @return {{year:number,month:number,day:number}|null} Parsed date.
 */
export function parseIsoDate( value ) {
	const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec( value || '' );
	if ( ! match ) {
		return null;
	}
	const [ year, month, day ] = match.slice( 1 ).map( Number );
	const check = new Date( Date.UTC( year, month - 1, day ) );
	if (
		check.getUTCFullYear() !== year ||
		check.getUTCMonth() !== month - 1 ||
		check.getUTCDate() !== day
	) {
		return null;
	}
	return { year, month, day };
}

/**
 * Formats a label like the PHP renderer does.
 *
 * @param {{year:number,month:number,day:number}} eth         Ethiopian date.
 * @param {string}                                language    'am' or 'en'.
 * @param {string[]}                              latinMonths Optional translated Latin month names.
 * @return {string} Label.
 */
export function formatEthiopianDate(
	eth,
	language,
	latinMonths = LATIN_MONTHS
) {
	if ( language === 'am' ) {
		return `${ AMHARIC_MONTHS[ eth.month - 1 ] } ${ eth.day } ቀን ${
			eth.year
		} ዓ.ም.`;
	}
	return `${ latinMonths[ eth.month - 1 ] } ${ eth.day }, ${ eth.year } E.C.`;
}

/**
 * Preview label for an ISO Gregorian date string, or null when invalid.
 *
 * @param {string} isoDate  YYYY-MM-DD.
 * @param {string} language 'am' or 'en'.
 * @return {string|null} Label.
 */
export function previewLabel( isoDate, language ) {
	const g = parseIsoDate( isoDate );
	if ( ! g ) {
		return null;
	}
	return formatEthiopianDate(
		gregorianToEthiopian( g.year, g.month, g.day ),
		language
	);
}
