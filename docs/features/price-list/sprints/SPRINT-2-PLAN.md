# SPRINT 2 — PLAN (price-list)

## Plan — Sprint 2, Step 1: The row's one price and the service page   (status: closed)
### Branch
`price-list/sprint-2-one-price-code` ← `master`   (the **Branch** of `SPRINT-2.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The price a row shows.** `inc/features/price-list/RowPrice.php` (`dovira\PriceList\RowPrice`): a row's `price` when it is a number above zero, otherwise none → `feat(price-list): the price a row shows`
- [x] **2. One price list on the service page.** `single-service.php` prints one list of every row in the repeater's order: its price by `RowPrice` or this city's phone (`site-search`'s `SiteCity::current()->phone()`), its price-page link, «Записатись», its filter text and its address, with no city tab and no «More» of a linked page. The list keeps the class `service__price-list--active`, so the found-row arrival and the filter count read it as before. `PriceRowAddress::id()` takes only the row's place, every row of the one list carrying its address. `init-service-price-lists.js` starts the filter without the tabs, and its count for `search-stats` is the rows the filter left in the one list. `service.css` loses the tab rules, and `assets/` is rebuilt. Touches shared code — may affect other features: `single-service.php`, `init-service-price-lists.js` and `service.css` of `core` are consumed by `site-search` (row addresses, filter text, «Записатись», price-page link, the found-row arrival) and `search-stats` (the filter count, the opened-row attributes); `site-search`'s `PriceRowAddress::id()` has no other caller → `feat(price-list): one price list on the service page`
### Files to create/change
- `wp-content/themes/dovira/inc/features/price-list/RowPrice.php` (new)
- `wp-content/themes/dovira/single-service.php`
- `wp-content/themes/dovira/inc/features/site-search/PriceRowAddress.php`
- `wp-content/themes/dovira/source/scripts/modules/init-service-price-lists.js`
- `wp-content/themes/dovira/source/styles/components/service.css`
- `wp-content/themes/dovira/assets/**` (rebuilt)
- `wp-content/themes/dovira/tests/Unit/PriceList/RowPriceTest.php` (new), `tests/Unit/SiteSearch/PriceRowAddressTest.php`
- `docs/DESIGN.md`
- `docs/features/price-list/verification/sprint-2/step-1.md` (new, at the hand-over)
### Tests to write
- `RowPriceTest` (theme unit) — a row with a price above zero shows it; a row whose price is empty, zero or not a number shows none
- `PriceRowAddressTest` (theme unit, changed) — a row's address on the service page is the one a suggested or found row opens; the test of a row's address in one of several tabs goes with that rule
### Docs to update
- `docs/DESIGN.md` → Components: the row «Service price list with city tabs and search» becomes «Service price list with its filter» (`single-service.php`; `service.css`, `init-service-price-lists.js`, `services-search.js`), since the city tabs are removed (task 2)
- `docs/features/price-list/verification/sprint-2/step-1.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step's check wants «no «Детальніше»», but a row's price-page link also reads «Детальніше» (`PricePageLink::html()`, the string `More`) → only the «Детальніше» of a linked page goes, and the price-page link keeps its own
- Docs vs reality: mismatch: `DESIGN.md` → Components gives the service price list `city-toggle.css`, which only the vacancies and team blocks use → the replaced row drops it
- Docs vs reality: mismatch: the local database's rows are not migrated (`prices-migrate --dry-run`: 31 services to change), and the one list reads only the one price → the guide's first item runs `ddev wp dovira prices-migrate`
- Design: n/a — the page keeps its look without the tab (DECISIONS «The one-price rework of a service's price list has no UI design phase»)
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `single-service.php`, `init-service-price-lists.js`, `service.css` (`core`) and `PriceRowAddress::id()` (`site-search`) — consuming features: `site-search`, `search-stats` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- The re-planning chat's uncommitted `SPRINT-2.md`, `DECISIONS.md` and `TECH-STACK.md` were committed as the branch's first commit, apart from the step's code.
- The one list keeps `service__price-list--active`, so `site-search`'s found-row arrival reads it unchanged; its click on a city tab no longer fires and goes with `site-search`'s own step.
- The loader shown while a city tab switched went with the tabs.
- `RowPrice` is loaded by the feature's `bootstrap.php`, for the templates that print a price.
- The local database still held rows stored per city, and its migration deletes rows (Core rule 8), so the guide's first item is the user's run of `prices-migrate`, not this session's.

## Plan — Sprint 2, Step 2: The search and the price page   (status: implemented, awaiting verification)
### Branch
`price-list/sprint-2-one-price-code` ← `master`   (the **Branch** of `SPRINT-2.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. A kept list made by older code is made anew.** `site-search`'s `PriceRows` names its kept lists by the shape of the row they hold (`dovira_price_rows_v2_{lang}_{generation}`), so a list kept before this step is never read again and simply expires → `fix(price-list): a kept list of price rows made by older code is made anew`. Touches shared code — may affect other features: the kept list is `page-cache`'s rule, read by `site-search`'s results, suggestions and price pages.
- [x] **2. The search and the price page show a row's one price.** `PriceRow` loses `linked_page` and the stored row and carries its one price — `price-list`'s `RowPrice` of the Ukrainian row of the same position, or of the copy's own row when the copies differ in rows (`PriceRows`); `offered_in()` goes, so `PriceSearch::among()` and `PricePage::among()` keep every row of a published service; `SiteCity::shown()` takes the row's price and carries no linked page; `site-search`'s `bootstrap.php` no longer loads `content-mcp`'s `CityPrice`; `search.php` loses the «More» of a linked page; the box of what other services have and the suggestions follow through `PriceSearch` and `SiteCity::shown()` → `feat(price-list): the search and the price page show a row's one price`. Touches shared code — may affect other features: `site-search`'s classes and `core`'s `search.php`, consumed by `search-stats` (what the results page counts) and `page-cache` (the kept list's rows).
- [x] **3. The found row without tabs.** `price-row-logic.js` and `price-row.js` open a found row in the one list — clear the filter if it hides the row — with no city tab to open → `refactor(price-list): a found row opens in the one price list`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/PriceRow.php`, `PriceRows.php`, `SiteCity.php`, `PriceSearch.php`, `PricePage.php`, `bootstrap.php`
- `wp-content/themes/dovira/search.php`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/PriceRowsTest.php`, `PriceSearchTest.php`, `PricePageTest.php`, `SuggestionsTest.php`, `SuggestionsControllerTest.php`, `StaffSearchTest.php`, `PriceRowAddressTest.php`
- task 3: `wp-content/themes/dovira/source/scripts/features/site-search/price-row-logic.js`, `price-row.js`, `tests/js/site-search/price-row-logic.test.js`, `assets/**` (rebuilt)
- `docs/features/site-search/FEATURE.md`
- `docs/features/price-list/verification/sprint-2/step-2.md` (new, at the hand-over)
### Tests to write
- `PriceRowsTest` (theme unit, changed) — a kept list made by older code is made anew
- `PriceSearchTest` (theme unit, changed) — a found row shows its price, and without one the city's phone; every row of a published service is found, whatever was stored for its cities (its row ticked only for Kyiv, until now left out, is found)
- `PricePageTest` (theme unit, changed) — a price page shows the lowest price of the rows that name it, every one of them whatever was stored for its cities (its row «У Києві», until now left out, is listed)
- `SuggestionsTest`, `SuggestionsControllerTest`, `StaffSearchTest`, `PriceRowAddressTest` (theme unit, changed) — their rows lose the per-city fields and the linked page; `SuggestionsTest`'s «Стерилізація у Києві», until now not suggested, is suggested
- task 3: `price-row-logic.test.js` (theme JS unit, changed) — a row opened at its address is shown, the filter cleared when it hides the row
### Docs to update
- `docs/features/site-search/FEATURE.md` → Fit → Depends on: `content-mcp`'s `CityPrice::resolve()` gives way to `price-list`'s `RowPrice` (task 2)
- `docs/features/price-list/verification/sprint-2/step-2.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step lists `suggestions-logic.js`, which reads no city, price rule or linked page → unchanged
- Docs vs reality: mismatch: `price-row.js` and `price-row-logic.js` still work out a city tab (`WORKLOG.md` → Open), and the step does not name them → task 3, by the question below
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `site-search` (`PriceRow`, `PriceRows` with `page-cache`'s kept list, `SiteCity`, `PriceSearch`, `PricePage`, `bootstrap.php`; task 3 `price-row.js`, `price-row-logic.js`) and `core`'s `search.php` — consuming features: `site-search`, `page-cache`, `search-stats` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
- **The found row's city tab.** Since Step 1 the service page has one list, but `site-search`'s script that opens a found row still works out a city tab and clicks one that no longer exists (the click never fires). (a) Remove that tab code in this step (task 3; its test changes) — recommended: it is the search's last per-city code and the sprint's goal is that none is left. (b) Leave it to an `/adhoc` — task 3 is dropped.
  Resolved: as recommended — (a), task 3 in this step.
### Mid-step decisions
- `PriceSearch::among()` lost its city parameter, which no rule reads any more.
- A row on a Russian page keeps the price of the Ukrainian row of the same position when the copies have as many rows (DECISIONS 2026-11-05), now through `RowPrice`.
- A row's price-page link also reads «Детальніше» and stays on the results page, as on the service page; only the linked page's «More» went.
- `site-search`'s bootstrap loads `price-list`'s `RowPrice` itself, since `site-search` is loaded before `price-list` in `functions.php`.
- The local database was again holding rows stored per city (31 services to change), so the guide's first item is the user's run of `prices-migrate` (Core rule 8).
