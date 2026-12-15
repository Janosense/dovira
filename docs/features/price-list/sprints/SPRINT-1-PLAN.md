# SPRINT 1 — PLAN (price-list)

## Plan — Sprint 1, Step 1: Delta-audit and the feature's skeleton   (status: closed)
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

## Plan — Sprint 1, Step 2: The list of what the migration changes   (status: closed)
### Branch
`price-list/sprint-1-one-price-rows` ← `master`   (the **Branch** of `SPRINT-1.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The price a stored row shows today.** `inc/features/price-list/StoredRow.php` (`dovira\PriceList\StoredRow`): for a formatted `prices` row and this install's `service-city` term, whether the install shows it (ticked in `cities`) and the price it shows — the general `price` when `is_price_general`, otherwise `city_prices.price_city_{term}`, none when that is empty or not a number, as the service page shows the phone for it → `feat(price-list): the price a stored row shows today`
- [x] **2. A service's plan.** `inc/features/price-list/ServicePlan.php` (`dovira\PriceList\ServicePlan`): from a service's Ukrainian rows and its Russian copy's rows, each copy's kept rows with their one price, the rows deleted and the rows whose «Linked page» is lost; copies with as many rows are decided by the Ukrainian rows (the Russian row of the same position takes its price and is deleted with it), otherwise each copy by its own values and the plan is marked unpaired → `feat(price-list): plan a service's rows for one price`
- [x] **3. The dry-run command.** `inc/features/price-list/Migration.php` (`dovira\PriceList\Migration`) finds this install's term through `city-popup`'s `Sites::city()` and refuses without one, and plans every `service` with stored rows in every status, the trash included, Ukrainian copies with their Russian copy through `pll_get_post()` and a Russian service with no Ukrainian copy by its own values, writing nothing; `inc/features/price-list/MigrateCommand.php` prints, service by service, the rows to delete, the prices moved from a city column and the links lost, the unpaired services by name, and the totals, and without `--dry-run` stops with an error naming the flag, since the write comes in Step 3. Registered in `inc/cli.php` as `wp dovira prices-migrate` (one `require_once` and one `WP_CLI::add_command()`) — touches shared code — may affect other features: `core`'s `wp dovira translate*` commands load from the same file → `feat(price-list): wp dovira prices-migrate --dry-run lists what the migration changes`
### Files to create/change
- `wp-content/themes/dovira/inc/features/price-list/StoredRow.php` (new)
- `wp-content/themes/dovira/inc/features/price-list/ServicePlan.php` (new)
- `wp-content/themes/dovira/inc/features/price-list/Migration.php` (new)
- `wp-content/themes/dovira/inc/features/price-list/MigrateCommand.php` (new)
- `wp-content/themes/dovira/inc/cli.php`
- `wp-content/themes/dovira/tests/Unit/PriceList/StoredRowTest.php`, `ServicePlanTest.php`, `MigrationTest.php` (new; `.gitkeep` removed)
- `docs/TECH-STACK.md`, `docs/DOMAIN.md`
- `docs/features/price-list/verification/sprint-1/step-2.md` (new, at the hand-over)
### Tests to write
- `StoredRowTest` (theme unit) — a general row keeps its price; a per-city row takes the price of this install's city; a row without a price in this city has none; a row not ticked for this install's city is not shown
- `ServicePlanTest` (theme unit) — a row not ticked for this city is deleted and its link listed as lost; in a service whose copies have as many rows the Russian row takes the Ukrainian row's price and is deleted with it; a service whose copies differ in rows is planned copy by copy and marked unpaired
- `MigrationTest` (theme unit, WordPress functions stubbed) — the list writes nothing (no `update_field`, `update_post_meta`, `delete_post_meta` or `wp_update_post`); an install without a term of its own city is refused
### Docs to update
- `docs/TECH-STACK.md` → one CONVENTIONS sentence: a feature's WP-CLI command class lives in its own directory and is registered in `inc/cli.php` under `wp dovira …` (`MigrateCommand`) — the first command of a theme feature (task 3)
- `docs/DOMAIN.md` → Glossary row «Перенесення цін (price migration)»: bringing an install's stored price rows to one price each, listed first and written after a dump — `wp dovira prices-migrate` (task 3)
- `docs/features/price-list/verification/sprint-1/step-2.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the theme's `CLAUDE.md` puts CLI classes in `inc/cli/`, its Feature isolation puts a feature's code in `inc/features/{name}/` → the command class stays in the feature's directory and only its registration is in `inc/cli.php`, as `FEATURE.md` → Fit → Entry point says; the rule is recorded in `TECH-STACK.md` → CONVENTIONS
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/cli.php` (one `require_once`, one `add_command`) — consuming features: `core` (`wp dovira translate`, `translate-options`, `translations-export`, `translations-import`) — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- A kept row is listed when its price moves out of the city column or when its copy shows another price today (a Russian row following a Ukrainian one), and the totals count both → no Russian row of the local data changes its price.
- The list numbers rows from 1, as wp-admin shows them, and prints in English like the other `wp dovira` commands; a row without a title shows as «».
- Brain\Monkey stubs of the write functions record a call instead of `expect()->never()`, so the "writes nothing" rule is asserted once over every write function.

## Plan — Sprint 1, Step 3: The write   (status: implemented, awaiting verification)
### Branch
`price-list/sprint-1-one-price-rows` ← `master`   (the **Branch** of `SPRINT-1.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. A copy's rows for one price.** `inc/features/price-list/MigratedRows.php` (`dovira\PriceList\MigratedRows`) turns a copy's raw `prices` rows (keyed by field key, as `get_field( $key, $id, false )` gives them) and its plan into the rows to store: the deleted rows gone, each kept row `is_price_general` on, `price` its one price (empty for none) and `cities` this install's city alone, every other value — `title`, `description`, `price_page`, `linked_page`, the city columns — as stored; `ServicePlan` tells whether a copy has anything left to change, a kept row already general, ticked for this city alone and stored with its price being settled → `feat(price-list): a copy's rows rewritten for one price`
- [x] **2. The write.** `Migration` writes the plan: with nothing left to change it takes no dump and writes nothing; otherwise it takes a dump through `content-mcp`'s `Dump::ensure( '' )` (its file required by path, unchanged) and writes nothing when that throws, then stores each changed copy's whole repeater with `update_field()` by its field key and fires `dovira_content_changed` once. `MigrateCommand` runs it without `--dry-run`, names the dump file and prints what it wrote with the totals, and both modes say «Nothing left to change» on migrated rows → `feat(price-list): wp dovira prices-migrate writes one price per row after a dump`
- [x] **3. The installs' checklist.** `docs/ops/price-list-production-checklist.md`: for `dovira.vet` and `kyiv.dovira.vet`, after the deploy that brings the command — the dump folder, `--dry-run` read and kept, the write, its dump file, what to look at (a service page, a price page, a search, the services list's «Послуг: N», the rows in wp-admin), a second run saying nothing is left, and a table to fill per install → `docs(price-list): the installs' checklist for the price migration`
### Files to create/change
- `wp-content/themes/dovira/inc/features/price-list/MigratedRows.php` (new)
- `wp-content/themes/dovira/inc/features/price-list/ServicePlan.php`, `Migration.php`, `MigrateCommand.php`
- `wp-content/themes/dovira/tests/Unit/PriceList/MigratedRowsTest.php` (new), `MigrationTest.php`
- `docs/ops/price-list-production-checklist.md` (new)
- `docs/features/content-mcp/FEATURE.md`
- `docs/features/price-list/verification/sprint-1/step-3.md` (new, at the hand-over)
### Tests to write
- `MigratedRowsTest` (theme unit) — a migrated row is shown by the untouched code (the service page's rule, `StoredRow`; the search's and the connector's, `CityPrice` with the row's ticks) with the price it had before, the rows not shown are gone; a kept row keeps its title, description and price page; a second plan over the written rows has nothing left to change
- `MigrationTest` (theme unit, WordPress functions stubbed) — no dump, no write; a write stores each changed copy's whole repeater and fires `dovira_content_changed` once, which drops the page copies and the kept list of price rows; a run with nothing left to change takes no dump and writes nothing
### Docs to update
- `docs/features/content-mcp/FEATURE.md` → Fit → Exposes: `Dump::ensure()`, the database dump another feature takes before its write (task 2)
- `docs/features/price-list/verification/sprint-1/step-3.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step's checklist covers "each of the two deploys", while Sprint 2 Step 4 adds the runs after the second deploy (the write once more, then the clean-up) → this step writes the runs after the first deploy only
- Docs vs reality: mismatch: the step keeps "`title`, `description` and `price_page` as they were", while the goal asks for the same rows on every page — a dropped «Linked page» would remove its «Детальніше» → `linked_page` and the city columns stay as stored, for the clean-up of Sprint 2 Step 4 to delete (DECISIONS «Stored rows are brought to one price by a WP-CLI command between two deploys…»)
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: none — `content-mcp`'s `Dump` and `page-cache`'s `dovira_content_changed` are used, not changed
- Not locally verifiable: the runs on `dovira.vet` and `kyiv.dovira.vet` — verified by the owner's runs after the next deploy from `main`, by `docs/ops/price-list-production-checklist.md`
### Questions / ambiguities
none
### Mid-step decisions
- The write on the local database deletes stored rows, an irreversible action (Core rule 8), so this session ran only the list, and the write stays the user's run in the guide, which also keeps their before-and-after comparison.
- A run with nothing left to change takes no dump, and both modes then answer «Nothing left to change», so a second run leaves no dump file behind.
- A copy whose repeater lacks `is_price_general`, `price` or `cities` stops the write before the dump, with nothing changed.
- The checklist covers dev too, since Sprint 2 Step 3 verifies the connector on `dev.dovira.vet` after its rows were migrated.
