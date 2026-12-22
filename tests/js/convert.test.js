import {
	gregorianToEthiopian,
	gregorianToJdn,
	jdnToEthiopian,
	parseIsoDate,
	previewLabel,
	formatEthiopianDate,
} from '../../src/today/convert';

describe( 'gregorianToEthiopian', () => {
	it.each( [
		// [ gYear, gMonth, gDay, eYear, eMonth, eDay ]
		[ 2023, 9, 11, 2015, 13, 6 ], // Pagume 6 (leap year 2015).
		[ 2023, 9, 12, 2016, 1, 1 ], // New Year 2016 on 12 Sep.
		[ 2024, 9, 11, 2017, 1, 1 ], // New Year 2017 on 11 Sep.
		[ 2024, 9, 10, 2016, 13, 5 ], // Pagume 5 (2016 not leap).
		[ 2024, 1, 7, 2016, 4, 28 ], // Genna in a Gregorian leap year.
		[ 2025, 1, 7, 2017, 4, 29 ], // Genna, usual date.
		[ 2027, 1, 7, 2019, 4, 29 ],
		[ 2000, 1, 1, 1992, 4, 22 ],
	] )( '%i-%i-%i => %i/%i/%i', ( gy, gm, gd, ey, em, ed ) => {
		expect( gregorianToEthiopian( gy, gm, gd ) ).toEqual( {
			year: ey,
			month: em,
			day: ed,
		} );
	} );

	it( 'matches consecutive days with no gaps 1900-2100', () => {
		const start = gregorianToJdn( 1900, 1, 1 );
		const end = gregorianToJdn( 2100, 12, 31 );
		let prev = jdnToEthiopian( start );
		for ( let jdn = start + 1; jdn <= end; jdn++ ) {
			const cur = jdnToEthiopian( jdn );
			const sameMonth =
				cur.year === prev.year &&
				cur.month === prev.month &&
				cur.day === prev.day + 1;
			const nextMonth =
				cur.year === prev.year &&
				cur.month === prev.month + 1 &&
				cur.day === 1;
			const nextYear =
				cur.year === prev.year + 1 &&
				cur.month === 1 &&
				cur.day === 1 &&
				prev.month === 13 &&
				prev.day === ( prev.year % 4 === 3 ? 6 : 5 );
			expect( sameMonth || nextMonth || nextYear ).toBe( true );
			prev = cur;
		}
	} );
} );

describe( 'parseIsoDate', () => {
	it( 'accepts valid dates', () => {
		expect( parseIsoDate( '2024-02-29' ) ).toEqual( {
			year: 2024,
			month: 2,
			day: 29,
		} );
	} );
	it.each( [ '', '2023-02-29', '2023-13-01', '2023-9-1', 'abc', undefined ] )(
		'rejects %p',
		( value ) => {
			expect( parseIsoDate( value ) ).toBeNull();
		}
	);
} );

describe( 'labels', () => {
	it( 'formats Amharic', () => {
		expect( previewLabel( '2023-09-12', 'am' ) ).toBe(
			'መስከረም 1 ቀን 2016 ዓ.ም.'
		);
	} );
	it( 'formats English', () => {
		expect( previewLabel( '2025-01-07', 'en' ) ).toBe(
			'Tahsas 29, 2017 E.C.'
		);
	} );
	it( 'formats Pagume', () => {
		expect(
			formatEthiopianDate( { year: 2015, month: 13, day: 6 }, 'am' )
		).toBe( 'ጳጉሜን 6 ቀን 2015 ዓ.ም.' );
	} );
	it( 'returns null for invalid input', () => {
		expect( previewLabel( 'nope', 'en' ) ).toBeNull();
	} );
} );
