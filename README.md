# Ethiopian Date Block

A WordPress block that shows today's date, or a date you pick, in the Ethiopian calendar, with Amharic (Ge'ez script) or English month names.

```
ታኅሣሥ 13 ቀን 2019 ዓ.ም.  (December 22, 2026)
Tahsas 13, 2019 E.C.
```

- Dynamic block `ethiopian-date-block/today`, rendered in PHP (`render.php`). No front-end JavaScript.
- Attributes: date source (today in the site timezone, or a fixed Gregorian date), month-name language (`am` / `en`), and an option to also show the Gregorian date.
- Conversion through the Julian Day Number in a pure PHP class (`includes/class-ethiopian-date-block-converter.php`), with Ethiopian leap years (Pagume has 6 days when the year mod 4 is 3).
- Requires WordPress 6.3+ and PHP 7.4+. License: GPLv2 or later.

## Development

```bash
npm install
npm run build        # builds src/ into build/
npm run start        # watch mode
npm run test:js      # Jest tests for the editor preview helper
npm run lint:js

phpunit              # converter tests, no WordPress install needed (PHPUnit 9.6)
composer install && vendor/bin/phpcs   # WordPress Coding Standards
```

The PHPUnit bootstrap (`tests/php/bootstrap.php`) loads only the converter class, so the tests run without WordPress.

## Layout

```
ethiopian-date-block.php      Plugin header and block registration
includes/                     Converter class and formatting helpers
src/today/                    block.json, render.php, editor script, JS converter
build/today/                  Built block (committed, registered by the plugin)
tests/php, tests/js           PHPUnit and Jest tests
.github/workflows/ci.yml      PHPUnit on PHP 7.4 and 8.3, PHPCS, Jest and build on Node 20
```

## Release zip

Files listed in `.distignore` are left out of the WordPress.org package. Source (`src/`) and `package.json` are kept in the zip so reviewers can rebuild `build/`.

## License

GPLv2 or later. See [LICENSE](LICENSE).
