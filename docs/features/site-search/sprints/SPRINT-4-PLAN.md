# Step plans — site-search, Sprint 4

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 4, Step 1: The suggestions route   (status: closed)
### Branch
`site-search/sprint-4-suggestions` ← `master`
### Tasks (ordered)
- [x] **1. A price row has an address.** `PriceRow` carries the service copy it is shown from and its place in that copy's price list (`PriceRows`), and `PriceRowAddress` gives the address of the service's page at that row; the fragment is made in this one place, for 4.3 to print. → `feat(site-search): give a price row its address`
- [x] **2. What a query suggests.** `Suggestions` finds the price pages (by their own title or a found row that names them, with the price of `PricePage`), the price rows and the services without a parent (by their title or a found row, those with more found rows first) of this city, in this order, at most as many as the filter `dovira_site_search_suggestions_size` (default 3, per group) allows; a query shorter than the filter `dovira_site_search_suggestions_length` (default 3 letters) or of ignored words only is not searched. `PriceSearch` and `PricePage` share their rule with it. → `feat(site-search): find suggestions for a query`
- [x] **3. The route.** `SuggestionsController`: public `GET dovira/v1/site-search/suggestions` with `q` and `lang`, 400 before any read for a missing, overlong or non-text `q` or an unknown `lang`; registered in `inc/rest-api.php`, required by the feature's `bootstrap.php`. **Touches shared code — may affect other features:** `inc/rest-api.php` (`core`, `search-stats`) → `feat(site-search): answer suggestions over REST`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/{PriceRowAddress,Suggestions,SuggestionsController}.php` (new), `{PriceRow,PriceRows,PriceSearch,PricePage,bootstrap}.php`
- `wp-content/themes/dovira/inc/rest-api.php`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/{SuggestionsTest,SuggestionsControllerTest}.php` (new), `PriceRowsTest.php`
- `docs/API.md`, `docs/ARCHITECTURE.md`, `docs/DOMAIN.md`, `docs/features/site-search/FEATURE.md`
### Tests to write
- `PriceRowsTest` (theme unit) — a row's address is that of the copy it is shown from, at its place there, also when the copies differ in rows
- `SuggestionsTest` (theme unit) — the groups come in the order price pages, price rows, services; a price page is suggested by its title and through a found row, with the price, the lowest one «від», or none; a row not offered here is suggested nowhere and counts for nothing; a row without a price here carries no amount; a service is suggested by its title or a found row, at its first found row; the sizes and the shortest query are filter values; a short query or one of ignored words returns no group and reads nothing
- `SuggestionsControllerTest` (theme unit) — a malformed request is refused and nothing is read; a good one is answered with the groups and the results address
### Docs to update
- `docs/API.md` → Exposed row of the route (task 3)
- `docs/ARCHITECTURE.md` → Modules → row «REST `dovira/v1`»: Used by (task 3)
- `docs/DOMAIN.md` → Rules → Search: which service and which price page is suggested, what a too short query gets (task 2)
- `docs/features/site-search/FEATURE.md` → Fit → Exposes (the two filters), Structure → Suggestions route row (tasks 2, 3)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: match
- Design: deviation: `Suggestions--found` draws 2, 3 and 2 items and counts that are examples → 3 in a group by default, services with more found prices first as drawn; child services that are no price pages are not suggested, as the results page has no tile for them
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/rest-api.php` — consuming features: `core`, `search-stats` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none

### Mid-step decisions
- A list for a query that is too short must not say «Нічого не знайшли» → `results` is null for a query that is not searched, and an address with no groups for one that found nothing.
- A row has no id of its own → its address is its place in the price list of the copy shown, `#price-{n}` from 1 (`PriceRowAddress`).

## Plan — Sprint 4, Step 2: The list under the header search   (status: closed)
### Branch
`site-search/sprint-4-list` ← `master`
### Tasks (ordered)
- [x] **1. «Записатись» without a row.** `BookingButton` prints a button that carries no row, under the same rule of the form setting, and the dialog hides its row when there is none (`booking-logic.js`, `booking.js`). → `feat(site-search): offer «Записатись» without a price row`
- [x] **2. The list's place and strings.** `SuggestionsBox` in `inc/features/site-search/` prints, under a search form, the closed list with its strings, the route's address, the language and the shortest query in `data-*` attributes, and the closed «nothing found» block: the message, this city's phone as a link, «Записатись»; `site-header.php` prints it in the desktop and in the mobile form and turns the browser's own completion of the two inputs off. New strings, keyed in English, in `inc/utils/polylang-string-translations.php`. **Touches shared code — may affect other features:** `template-parts/header/site-header.php`, `inc/utils/polylang-string-translations.php` (every feature) → `feat(site-search): print the place of the suggestions in the header`
- [x] **3. The list's logic.** `suggestions-logic.js`, pure: when a text is asked for, which answer is shown, the groups, the marked letters of a title, the words of a price and of a number of prices, the moves of the keys, what Enter opens, what a chosen item records. → `feat(site-search): decide what the suggestions list shows`
- [x] **4. The list on the page.** `suggestions.js`, the thin glue (pause, request, real links, keys, click outside, `recordSearch()` of `search-stats` on a chosen item), imported in `app.js` in its own `try`/`catch`; `suggestions.css` for the header and the mobile menu; `npm run build`. **Touches shared code — may affect other features:** `source/scripts/app.js`, `source/styles/app.css`, `assets/` (every feature) → `feat(site-search): suggest under the header search while typing`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/SuggestionsBox.php` (new), `BookingButton.php`, `bootstrap.php`
- `wp-content/themes/dovira/template-parts/header/site-header.php`, `inc/utils/polylang-string-translations.php`
- `wp-content/themes/dovira/source/scripts/features/site-search/suggestions-logic.js`, `suggestions.js` (new), `booking-logic.js`, `booking.js`, `source/scripts/app.js`
- `wp-content/themes/dovira/source/styles/features/site-search/suggestions.css` (new), `source/styles/app.css`, `assets/**`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/BookingButtonTest.php`, `tests/js/site-search/booking-logic.test.js`, `tests/js/site-search/suggestions-logic.test.js` (new)
- `docs/features/site-search/FEATURE.md`, `docs/DESIGN.md`
### Tests to write
- `BookingButtonTest` (Theme unit) — a button without a row carries none, and is not printed without a form
- `booking-logic.test.js` (Theme JS unit) — opened without a row, the dialog hides the row and sends an empty one, also after one opened with a row
- `suggestions-logic.test.js` (Theme JS unit) — a text shorter than the shortest query is not asked for and closes the list; an answer for an older text is never shown; the groups keep the order of the answer; an answer that was not searched opens nothing, one without groups opens «nothing found»; the keys move through the items and «Всі результати»; Enter with nothing marked goes to the results page, with an item marked opens it; Escape closes the list; a typed word is marked where a word of the title begins with it, whatever the letter case; a row without a price is «за телефоном», a lowest price has «від»; the number of prices takes the form of its language; a chosen item is recorded with the number of items shown, «Всі результати» is not
### Docs to update
- `docs/features/site-search/FEATURE.md` → Structure: the Suggestions row (task 2) and the Browser modules row (tasks 3, 4)
- `docs/DESIGN.md` → Components: the suggestions list row (task 4)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: match
- Design: deviation: `Suggestions--found` draws the first item marked → nothing is marked until an arrow key or the pointer marks it (the step's Tests)
- Design: deviation: `Suggestions--found` draws no price page without an amount → «за телефоном», as for a row (Domain invariant 6)
- Design: deviation: a service found only by its title has no number of prices → its line has no second text
- Design: deviation: no artboard draws the dialog without a row → the dialog without its grey row
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `template-parts/header/site-header.php`, `inc/utils/polylang-string-translations.php`, `source/scripts/app.js`, `source/styles/app.css` and the built `assets/` — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
1. Domain invariant 6 asks for the city's phone instead of a missing amount; the step, the brief and the artboard show the words «за телефоном» in the list. **A (recommended):** the words alone, as drawn — the phone is on the page the item opens and in the header (in the mobile menu, below the list). **B:** the words with the city's phone under them, which makes the line taller than drawn.
   Resolved: A
### Mid-step decisions
- An answer for an older text is never shown → the list closes with every change of the text and opens with the new answer.
- The list is one native element per search form, printed closed with every text by `SuggestionsBox`, so the booking dialog is printed on every page with the ordinary header while a booking form is named.
- A suggestion may lead to the page already open, only at another row → choosing one closes the list; the opened mobile menu is left to 4.3.
- The number of prices needs three plural forms → three Polylang strings, chosen by `Intl.PluralRules` of the page's language.

## Plan — Sprint 4, Step 3: A suggestion opens the price list at its row   (status: implemented, awaiting verification)
### Branch
`site-search/sprint-4-row-address` ← `master`
### Tasks (ordered)
- [x] **1. The row's address on the price list.** `PriceRowAddress` names this install's city in the fragment, so that an address carried to the other city's site by city-popup meets no row there, and gives the one tab that prints it: this city's, or the first that lists the row. `single-service.php` keeps each row's place and prints the address as the row's `id`. **Touches shared code — may affect other features:** `single-service.php` (`core`, `search-stats`, `city-popup`) → `feat(site-search): give every row of a price list its address`
- [x] **2. A page opened at a row.** `price-row-logic.js`, pure (whether an address is a row's, which tab it opens, whether the filter hides it), and `price-row.js`, the thin glue: at load, on a changed address and on a plain click on a row's address of the open page it opens the tab, clears a filter that hides the row, closes the opened mobile menu and scrolls; `price-row.css` marks the addressed row (`:target`) and keeps it clear of the fixed header. Imported in `app.js` in its own `try`/`catch`; `npm run build`. **Touches shared code — may affect other features:** `source/scripts/app.js`, `source/styles/app.css`, `assets/` (every feature) → `feat(site-search): open a price list at the addressed row`
- [x] **3. The service tiles of the results.** `PriceSearch` gives each found row its service and its address; a tile of `search.php` whose service has found rows leads to the first of them, any other tile to its service as before. **Touches shared code — may affect other features:** `search.php` (`core`, `search-stats`) → `feat(site-search): lead a service tile to its first found row`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/PriceRowAddress.php`, `PriceSearch.php`
- `wp-content/themes/dovira/single-service.php`, `search.php`
- `wp-content/themes/dovira/source/scripts/features/site-search/price-row-logic.js`, `price-row.js` (new), `source/scripts/app.js`
- `wp-content/themes/dovira/source/styles/features/site-search/price-row.css` (new), `source/styles/app.css`, `assets/**`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/PriceRowAddressTest.php` (new), `PriceSearchTest.php`, `PriceRowsTest.php`, `SuggestionsTest.php`, `tests/js/site-search/price-row-logic.test.js` (new)
- `docs/features/site-search/FEATURE.md`, `docs/features/city-popup/FEATURE.md`, `docs/DOMAIN.md`
### Tests to write
- `PriceRowAddressTest` (Theme unit) — the address of a row is the same in the route's answer and on the price list; a row listed in several tabs is addressed in one, this city's or else the first; the same row of the other city's site has another address
- `PriceSearchTest` (Theme unit) — a found row carries its service and the address of its place in the copy shown; the first found row of a service gives the tile's address
- `SuggestionsTest`, `PriceRowsTest` (Theme unit) — their expected addresses follow the new fragment; no new test
- `price-row-logic.test.js` (Theme JS unit) — a page opened without a row's address, or at an address no row has, opens and marks nothing; a row in a tab that is not active opens that tab; a row in the active tab changes no tab; a row the filter hides clears the filter
### Docs to update
- `docs/features/site-search/FEATURE.md` → Structure: the Browser modules row; Fit → Depends on: `toggle-mobile-nav.js`, `isPlainClick()` of `city-popup` (task 2)
- `docs/features/city-popup/FEATURE.md` → Fit → Exposes: `isPlainClick()` of `logic.js` (task 2)
- `docs/DOMAIN.md` → Rules → Site search: the sentence about a service tile of the results (task 3)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: `city-popup` carries an address's fragment to the other city's site, where the same place is another row → the fragment names the city (task 1)
- Design: deviation: `Service--row-highlighted` draws the city above each amount → the shipped price list is kept, its tab names the city
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `single-service.php`, `search.php`, `source/scripts/app.js`, `source/styles/app.css` and the built `assets/` — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- The mark is the browser's own `:target`, so it lasts as long as the address and goes with it; the browser module only opens the tab, clears the filter, closes the mobile menu and scrolls when it changed something.
- The tab, the filter and the mobile menu are changed by clicking their own buttons, so that `init-service-price-lists.js` and `toggle-mobile-nav.js` keep their state and stay as they are.
