=== Ethiopian Date Block ===
Contributors: nahombehailu22
Tags: ethiopian calendar, amharic, ethiopia, date, block
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show today's date, or any date, in the Ethiopian calendar with Amharic (Ge'ez script) or English month names.

== Description ==

Ethiopian Date Block adds one block, **Ethiopian Date**, to the block editor. It shows a date in the Ethiopian calendar, for example:

* ታኅሣሥ 13 ቀን 2019 ዓ.ም.
* Tahsas 13, 2019 E.C.

Block settings:

* **Date to show**: today (in your site's timezone, from Settings > General) or a fixed Gregorian date picked in the editor.
* **Month names**: Amharic in Ge'ez script, or English transliteration (Meskerem, Tikimt, Hidar, ...).
* **Also show the Gregorian date**: adds the Gregorian date in your site's date format.

The block also supports alignment, text and background colour, font size, line height, margin and padding.

How it works:

* The date is rendered on the server in PHP, so there is no front-end JavaScript.
* The conversion goes through the Julian Day Number and handles Ethiopian leap years: Pagume has 6 days in years where the Ethiopian year mod 4 is 3, and New Year (Meskerem 1) falls on 12 September before a Gregorian leap year and on 11 September otherwise.
* No external services, no tracking, no settings page, nothing stored in the database.

= Source code =

The editor script in `build/` is compiled from the unminified source in `src/`, which ships with the plugin. To rebuild it, run `npm install` and `npm run build` (uses @wordpress/scripts). Development, tests and issues: https://github.com/Nahombehailu22/ethiopian-date-block

== Installation ==

1. In your WordPress admin, go to Plugins > Add New, search for "Ethiopian Date Block", then install and activate it.
2. Or upload the `ethiopian-date-block` folder to `/wp-content/plugins/` and activate it on the Plugins screen.
3. In the block editor, add the **Ethiopian Date** block and choose its settings in the sidebar.

== Frequently Asked Questions ==

= Which timezone is "today" based on? =

Your site's timezone, set in Settings > General. The Ethiopian date changes at midnight in that timezone.

= I use a page cache. Will "today" go stale? =

The date is rendered when the page is generated. If a caching plugin or host serves a page generated yesterday, it will show yesterday's date until the cache is refreshed. Set your cache to expire at least daily for pages that use the block with "today".

= Does the day start at sunrise, as in traditional Ethiopian time keeping? =

No. The block follows civil practice and changes the date at midnight.

= Are the year and day numbers in Ge'ez numerals? =

No. Numbers are shown in Arabic numerals (1, 2, 3), which is how dates are usually written in Ethiopia today.

= Does the plugin send data anywhere? =

No. It makes no external requests and collects no data.

= Can I translate the English month names? =

Yes. All interface strings and the Latin month names are translatable with the text domain `ethiopian-date-block`.

== Screenshots ==

1. The Ethiopian Date block in the editor with its settings panel.
2. The block on the front end with Amharic month names and the Gregorian date.

== Changelog ==

= 1.0.0 =
* First release: Ethiopian Date block with today or fixed date, Amharic or English month names, and an optional Gregorian date.

== Upgrade Notice ==

= 1.0.0 =
First release.
