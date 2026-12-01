# Step plans — site-search, Sprint 4

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 4, Step 1: The suggestions route   (status: implemented, awaiting verification)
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
