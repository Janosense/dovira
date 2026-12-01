# Step plans — search-stats, Sprint 3

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 3, Step 1: A filter query is recorded when the person leaves the field   (status: implemented, awaiting verification)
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
