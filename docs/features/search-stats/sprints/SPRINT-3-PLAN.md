# Step plans — search-stats, Sprint 3

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 3, Step 1: A filter query is recorded when the person leaves the field   (status: closed)
### Branch
`search-stats/sprint-3-leave` ← `master`
### Tasks (ordered)
- [x] **1. The route and the report.** `RecordController` takes `results` for all three levels, required for `site` and optional for the two filters (a page cached with the former script sends none), and `Repository::insert()` stores it; `Repository::top()` marks "nothing found" for `site` only. → `feat(search-stats): store how many items a filter left`
- [x] **2. The filters.** `record-logic.js`, pure, decides what a left field records; `debouncedRecorder()` sends on blur and when the page is hidden, never after a pause, with the number of items the filter left, which `services-search.js` and `init-service-price-lists.js` hand it (for a price list: of the city tab that is open); `npm run build`. **Touches shared code — may affect other features:** the two filter modules (`core`, `site-search`), `assets/` (every feature) → `feat(search-stats): record a filter query when the field is left`
- [x] **3. The header search.** `suggestions-logic.js` decides whether a left field showed suggestions and was left without a choice, and `suggestions.js` records it once, with their number, when the focus leaves the form or the page is hidden — never for a chosen suggestion, «Всі результати» or a sent form, which are recorded as before; `npm run build`. **Touches shared code — may affect other features:** `suggestions.js`, `suggestions-logic.js` (`site-search`), `assets/` (every feature) → `feat(search-stats): record a header query left without a choice`
### Files to create/change
- `wp-content/themes/dovira/inc/features/search-stats/RecordController.php`, `Repository.php`
- `wp-content/themes/dovira/source/scripts/features/search-stats/record-logic.js` (new), `record.js`
- `wp-content/themes/dovira/source/scripts/modules/services-search.js`, `init-service-price-lists.js`
- `wp-content/themes/dovira/source/scripts/features/site-search/suggestions-logic.js`, `suggestions.js`, `assets/**`
- `wp-content/themes/dovira/tests/Unit/SearchStats/RecordControllerTest.php`, `RepositoryTopTest.php`
- `wp-content/themes/dovira/tests/js/search-stats/record-logic.test.js` (new), `tests/js/site-search/suggestions-logic.test.js`
- `docs/API.md`, `docs/ARCHITECTURE.md`, `docs/DATA-MODEL.md`, `docs/DOMAIN.md`, `docs/features/search-stats/FEATURE.md`
### Tests to write
- `RecordControllerTest` (Theme unit) — a filter row keeps its results count, and without one it is stored with none; a malformed count is refused for every level and nothing is stored (the two cases that refuse `results` for a filter become these)
- `RepositoryTopTest` (Theme unit) — only a header query is ever marked "nothing found"
- `record-logic.test.js` (Theme JS unit) — a left field is recorded once with its text and count; the same text is not recorded twice from one field, another one is; under three letters or digits nothing is recorded
- `suggestions-logic.test.js` (Theme JS unit) — a text whose suggestions were shown is recorded when left, with their number, once; a text without an answer or without suggestions is not; after a chosen suggestion, «Всі результати» or a sent form the same text is not recorded as left
### Docs to update
- `docs/API.md` → Exposed: the record route's row (task 1)
- `docs/DATA-MODEL.md` → `{prefix}dovira_search_queries`: `results` (task 1)
- `docs/ARCHITECTURE.md` → Flows: the block «Site search → statistics row» (tasks 2 and 3)
- `docs/features/search-stats/FEATURE.md` → Structure: the `record.js` row (task 2)
- `docs/DOMAIN.md` → Rules → Site search: the sentence about a header query left without a choice (task 3)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: `Repository::top()` marks "nothing found" by the count alone, the filters having none → by the level too (task 1)
- Docs vs reality: mismatch: "a pause in typing records nothing" is what the DOM glue does not do → an item of the guide, as TECH-STACK keeps glue out of the tests
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `services-search.js`, `init-service-price-lists.js`, `suggestions.js`, `suggestions-logic.js` and the built `assets/` — consuming features: `core`, `site-search`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
- Q1. A header text left after the suggestions answered «Нічого не знайшли»: **A (recommended)** — it is not recorded, as the step names a query "that showed suggestions": they do not look in pages and articles, so «контакти», which the results page finds, would be listed as found nothing. **B** — it is recorded with 0, as DOMAIN counts a query whose field was left. Resolved: A
- Q2. A price list with two city tabs: **A (recommended)** — the count is of the open tab, what the visitor sees. **B** — of both tabs together, where a row offered in both cities counts twice. Resolved: A
### Mid-step decisions
- `results` is optional for the two filters, so that a page kept open across a deploy still records.
- A hidden page records a filter only while its field has the focus: a field without it has been recorded already.
- The focus a pressed link of the list does not take (Safari) is told by the press inside the form, so a chosen suggestion is not recorded twice.
- A text under three letters or digits is not recorded, where the former gate counted characters.
- `debouncedRecorder()` keeps its name, by which ARCHITECTURE and the sprint call it.

## Plan — Sprint 3, Step 2: A click on a result is recorded   (status: closed)
### Branch
`search-stats/sprint-3-clicks` ← `master`
### Tasks (ordered)
- [x] **1. The table.** `Schema` (version 2) creates `{prefix}dovira_search_clicks` beside the first table — level, query text, kind, post, row position (a price row only), time — and `Purge` deletes from both by the one retention. → `feat(search-stats): create a table of clicks on results`
- [x] **2. The route.** `ClickController`, registered in `inc/rest-api.php`, takes `POST dovira/v1/search-stats/click`: the level and the query by the rules of the record route, one of the kinds `price_page`, `price`, `service`, `page`, `post`, `employee`, `quick_link`, a published post that fits the kind, and the row's position for a price and for nothing else; `ClickRepository` inserts the one row. **Touches shared code — may affect other features:** `inc/rest-api.php` (`core`, `site-search`) → `feat(search-stats): record a click through a public route`
- [x] **3. The results page and the filters.** `ResultLink` prints what an item is as `data-result-*` attributes on the items of `search.php`, the tiles of the `services` block, the rows of `single-service.php`, `ServiceTile` (only where it is found), `QuickLink` and `PricePageLink`; `recordClicks()` of `record.js` records a followed link of such an item with the page's query, or with a filter's text while it filters; `npm run build`. **Touches shared code — may affect other features:** `search.php`, `single-service.php`, `inc/acf/blocks/services/template.php`, `services-search.js`, `init-service-price-lists.js`, `app.js` (`core`, `site-search`), the three classes (`site-search`), `assets/` (every feature) → `feat(search-stats): record an opened result of the results page and the filters`
- [x] **4. The suggestions and the other services' list.** The items of the suggestions route name their post and, for a price, their row; `suggestions.js` records a chosen one, and `elsewhere.js` marks its rows so that the price list's listener records them; `npm run build`. **Touches shared code — may affect other features:** `Suggestions.php`, `suggestions.js`, `suggestions-logic.js`, `elsewhere.js`, `elsewhere-logic.js` (`site-search`), `assets/` (every feature) → `feat(search-stats): record a chosen suggestion`
### Files to create/change
- `wp-content/themes/dovira/inc/features/search-stats/Schema.php`, `Purge.php`, `RecordController.php`, `bootstrap.php`, `ClickController.php`, `ClickRepository.php`, `ResultLink.php` (new); `inc/rest-api.php`
- `wp-content/themes/dovira/search.php`, `single-service.php`, `inc/acf/blocks/services/template.php`
- `wp-content/themes/dovira/inc/features/site-search/ServiceTile.php`, `QuickLink.php`, `PricePageLink.php`, `PriceSearch.php`, `Suggestions.php`
- `wp-content/themes/dovira/source/scripts/features/search-stats/record.js`, `record-logic.js`, `source/scripts/app.js`, `source/scripts/modules/services-search.js`, `init-service-price-lists.js`, `source/scripts/features/site-search/suggestions.js`, `suggestions-logic.js`, `elsewhere.js`, `elsewhere-logic.js`, `assets/**`
- `wp-content/themes/dovira/tests/Unit/SearchStats/SchemaTest.php`, `PurgeTest.php`, `ClickControllerTest.php` (new), `ResultLinkTest.php` (new); `tests/Unit/SiteSearch/SuggestionsTest.php`, `PricePageLinkTest.php`, `QuickLinkTest.php`, `PriceSearchTest.php`, `EmptyResultsTest.php`; `tests/js/search-stats/record-logic.test.js`, `tests/js/site-search/suggestions-logic.test.js`, `elsewhere-logic.test.js`
- `docs/DATA-MODEL.md`, `docs/API.md`, `docs/ARCHITECTURE.md`, `docs/features/search-stats/FEATURE.md`, `docs/features/site-search/FEATURE.md`
### Tests to write
- `SchemaTest` (Theme unit) — both tables are created with every column and key, the second with no column that names a visitor; the version is written once, after both, and not after a failure of either
- `PurgeTest` (Theme unit) — rows of both tables older than the retention are deleted
- `ClickControllerTest` (Theme unit) — a click is stored with its normalized query and what was opened, a price with its row; every malformed field, a post that is unpublished or of another kind, and a row where it does not belong are refused and store nothing; a failed insert answers 500
- `ResultLinkTest` (Theme unit) — an item names its kind and post, and a price its row
- `record-logic.test.js` (Theme JS unit) — what an item's attributes record; a filter that does not filter yet records no click
- `suggestions-logic.test.js` (Theme JS unit) — what a chosen suggestion of each group records; «Всі результати» records none
- `SuggestionsTest`, `PricePageLinkTest`, `QuickLinkTest`, `PriceSearchTest`, `EmptyResultsTest`, `elsewhere-logic.test.js` — their expectations carry the post and the row; a popular service of the empty page names none
### Docs to update
- `docs/DATA-MODEL.md` → `{prefix}dovira_search_clicks` (new block), `dovira_search_stats_db_version`; Relations: what `post_id` names (task 1)
- `docs/features/search-stats/FEATURE.md` → Data, Structure (tasks 1–3), Fit → Depends on / Exposes (tasks 2–4)
- `docs/ARCHITECTURE.md` → Jobs: the purge (task 1); Flows: a block «Opened result → click row» (task 3)
- `docs/API.md` → Exposed: the new route (task 2), the suggestions row (task 4)
- `docs/features/site-search/FEATURE.md` → Fit → Depends on: `search-stats` (task 3)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the suggestions route answers no id of what it suggests → its items get `post` and `row` (task 4)
- Docs vs reality: mismatch: "a click keeps no address, device, cookie or user" is proven by the table's columns and the stored row, not by a test of its own (Core rule 7)
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/rest-api.php`, `search.php`, `single-service.php`, `inc/acf/blocks/services/template.php`, `services-search.js`, `init-service-price-lists.js`, `app.js`, six classes and modules of `site-search` and the built `assets/` — consuming features: `core`, `site-search`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- A row's position is counted from 1, as in its address, and the index of `PriceRow` stays from 0.
- A price row is opened by a link inside it, the only ones being its own link and its price page; a plain row of a price list has none.
- Only a `click` event counts, as in the suggestions; a middle click does not.
- `price_page` is checked as a `service`, not by its template: a page that left the template since the list was printed is still what was opened.

## Plan — Sprint 3, Step 3: The weekly «шукали й не знайшли» block   (status: implemented, awaiting verification)
### Branch
`search-stats/sprint-3-weekly` ← `master`
### Tasks (ordered)
- [x] **1. The week's list.** `Periods` gains the seven whole local days that end at today's midnight and whether a moment falls on a given ISO weekday in the site's zone; `Repository::not_found()` reads the header-search queries of a period whose every search found nothing (`MAX(results) = 0`), by count, then by the latest search, at most twenty; `Stats::build()` reads it only on the weekday of the filter `dovira_search_stats_not_found_weekday` (ISO 1–7, Monday by default, anything else Monday), and `SearchStats` carries it as a seventh list. → `feat(search-stats): read the week's queries that found nothing`
- [x] **2. The block.** `Renderer::blocks()` adds, after the three search blocks, «🕳 <b>Шукали й не знайшли за тиждень</b>» with the rows `{n}. {query} — {count}`, the same cut and escaping of a query, and no block for an empty list. → `feat(search-stats): add the weekly «шукали й не знайшли» block to the report`
### Files to create/change
- `wp-content/themes/dovira/inc/features/search-stats/Periods.php`, `Repository.php`, `Stats.php`, `SearchStats.php`, `Renderer.php`
- `wp-content/themes/dovira/tests/Unit/SearchStats/PeriodsTest.php`, `RepositoryNotFoundTest.php` (new), `StatsTest.php`, `RendererTest.php`
- `docs/features/search-stats/FEATURE.md`, `docs/ARCHITECTURE.md`
### Tests to write
- `PeriodsTest` (Theme unit) — the week is the seven local days before the report's day, across a clock change; the weekday is the site zone's, not UTC's
- `RepositoryNotFoundTest` (Theme unit) — the query reads the header search of the period, keeps only queries whose every search found nothing, orders by count then the latest search and holds at most twenty; rows become the list in the order given
- `StatsTest` (Theme unit) — the week's list is read only on the filter's weekday, Monday by default, and an invalid value means Monday; on another day it is empty and not queried
- `RendererTest` (Theme unit) — the weekly block comes after the three search blocks in the template's shape, with a long query cut and values escaped; an empty list adds no block
### Docs to update
- `docs/features/search-stats/FEATURE.md` → Scope, UI (the template gains the weekly block), Fit → Exposes (the filter `dovira_search_stats_not_found_weekday`), Structure (`Periods` … row)
- `docs/ARCHITECTURE.md` → Flows block «Daily report → search blocks»
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: match
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: none
- Not locally verifiable: n/a
### Questions / ambiguities
none
