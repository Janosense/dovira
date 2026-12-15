# SPRINT 2 — PLAN (price-list)

## Plan — Sprint 2, Step 1: The row's one price and the service page   (status: implemented, awaiting verification)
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
