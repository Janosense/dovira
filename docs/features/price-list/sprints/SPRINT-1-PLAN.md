# SPRINT 1 — PLAN (price-list)

## Plan — Sprint 1, Step 1: Delta-audit and the feature's skeleton   (status: implemented, awaiting verification)
### Branch
`price-list/sprint-1-one-price-rows` ← `master`   (the **Branch** of `SPRINT-1.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. Delta-audit.** Read `FEATURE.md` → Fit of `core`, `site-search`, `content-mcp`, `search-stats`, `page-cache` and `city-popup`, `SPRINT-2.md` and `SPRINT-3.md`, and the shared code `docs/features/price-list/FEATURE.md` → Fit → Depends on names, and confirm the three sprints conflict with none of those features (the kept list of price rows and `dovira_content_changed` of `page-cache`, the count of a price-list filter of `search-stats`, `Sites::city()` of `city-popup`, the connector's preview/confirmation of `content-mcp`). List every place — PHP, JavaScript, tests — that reads or writes `is_price_general`, `city_prices`, `cities` or `linked_page` of a price row (already seen: `post-type-service.php`, `single-service.php`, `search.php`, `site-search`'s `PriceRow`, `PriceRows`, `SiteCity`, `PriceSearch`, `PricePage`, `price-row.js`, `price-row-logic.js`, `content-mcp`'s `CityPrice`, `PriceRows`, `PostReader`, `PostWriter`, `Schema`, `Translator`, `CreatePost`, `Server`, `inc/cli/MetaExtractor.php`, `PostCopier`, and the tests `PricePageTest`, `PriceSearchTest`, `SuggestionsTest`, `CityPriceTest`, `PriceRowsTest`, `PostReaderTest`, `PostWriterTest`, `SchemaTest`, `TranslatorTest`, `WriteAbilityTest`, `PostCopierTest`), each with the Sprint 2 step that changes it; the findings go into the verification guide. No code changes; the one docs change is the Fit line below → `docs(price-list): name every reader of the price row's city fields in the feature's fit`
- [x] **2. Skeleton.** Create `inc/features/price-list/bootstrap.php` (the feature's docblock, no hook yet), required by one `require_once` under a `Feature: price-list` comment after `page-cache`'s in `functions.php`, and `tests/Unit/PriceList/.gitkeep`, since git keeps no empty directory → `feat(price-list): the feature's bootstrap and its test directory`. Touches shared code — may affect other features: `functions.php` of `core` loads every theme feature (`search-stats`, `city-popup`, `content-mcp`, `site-search`, `page-cache`).
### Files to create/change
- `docs/features/price-list/FEATURE.md`
- `wp-content/themes/dovira/inc/features/price-list/bootstrap.php` (new)
- `wp-content/themes/dovira/functions.php`
- `wp-content/themes/dovira/tests/Unit/PriceList/.gitkeep` (new)
- `docs/features/price-list/verification/sprint-1/step-1.md` (new, at the hand-over)
### Tests to write
none — the step adds no rule
### Docs to update
- `docs/features/price-list/FEATURE.md` → Fit → Depends on: `content-mcp`'s `CreatePost` (its tool description names `linked_page`), `site-search`'s `price-row.js` and `price-row-logic.js` (open the city tab of a found row), and any other reader task 1 finds unnamed (task 1)
- `docs/features/price-list/verification/sprint-1/step-1.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step asks to note the touchpoints "in the plan", whose section holds only its fixed subsections → they go into the step's verification guide, as `page-cache` Sprint 1 Step 1 did
- Docs vs reality: mismatch: `FEATURE.md` → Fit → Depends on does not name `content-mcp`'s `CreatePost` or `site-search`'s `price-row.js` / `price-row-logic.js`, which read the fields Sprint 2 removes → named in task 1
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `functions.php` (one `require_once` line) — consuming features: `search-stats`, `city-popup`, `content-mcp`, `site-search`, `page-cache` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- The audit found that Sprint 2 Step 1 removes `cities`, `is_price_general` and `city_prices` from the field group while the search (`PriceRow::offered_in()`, Sprint 2 Step 2) and the connector (`CityPrice`, `content-mcp`'s `PriceRows`, Sprint 2 Step 3) still read them through ACF, which returns no removed sub-field, so between those steps the search finds no row and the connector shows no price → reported in the guide for a re-planning chat before Sprint 2 starts; no task of this step changes.
- The services list's «Послуг: N» counter and its filter text count and read every stored row, the rows this install hides included, so after Sprint 1 Step 3's write they shrink by the deleted rows → reported in the guide; no task of this step changes.
- `WORKLOG.md` → Open still says the local `wp-config.php` sets `DOVIRA_MCP_DUMP_DIR` to dev's path, but it no longer defines it and `Dump` falls back to `wp-content/backup-db` → noted in the guide for Sprint 1 Step 3.
