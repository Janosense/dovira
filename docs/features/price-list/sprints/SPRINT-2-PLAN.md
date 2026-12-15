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

## Plan — Sprint 2, Step 2: The search and the price page   (status: closed)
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

## Plan — Sprint 2, Step 3: The connector reads and writes the plain row   (status: closed)
### Branch
`price-list/sprint-2-one-price-code` ← `master`   (the **Branch** of `SPRINT-2.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The connector reads a row's one price.** `content-mcp`'s `PostReader` gives a service's `prices` rows as `{title, description, price, price_page}` with `price` by `price-list`'s `RowPrice`; `PriceRows::find()` (`find-price-rows`) returns the row's price by the same rule and no `per_city` (`FindPriceRows`'s output schema too); `Schema` shows a `prices` row as title, description, price and price page, `price` described as the row's one price → `feat(price-list): the connector reads a row's one price`. Touches shared code — may affect other features: `content-mcp`'s read tools, consumed by `site-search` (its price-page tools) and `page-cache` (none of its hooks change).
- [x] **2. The connector writes a row's one price.** `PriceRows::update()` (`update-price-row`) writes `price` and reads the old one by `RowPrice`, the Ukrainian price still following into the Russian row of the same position; `PostWriter` (`create-post`) stores a new service's rows `{title, description, price, price_page?}` as given — `price_page` checked as `update-price-row` checks it — with no city, general flag or linked page; `Translator` (`create-translation`) keeps copying the source's rows with the source's prices, checked against the reader's one price → `feat(price-list): the connector writes a row's one price`. Touches shared code — may affect other features: `content-mcp`'s writers, after which `page-cache` drops the copies and the kept list.
- [x] **3. No city price left in the connector.** `CityPrice` and `CityPriceTest` go with the `require` in `content-mcp`'s bootstrap and in the tests; `FindPriceRows`, `UpdatePriceRow`, `CreatePost`, `Schema` and `Server::INSTRUCTIONS` no longer speak of a city's price or a linked page → `refactor(price-list): the connector no longer knows a city's price`
### Files to create/change
- `wp-content/themes/dovira/inc/features/content-mcp/PostReader.php`, `PriceRows.php`, `FindPriceRows.php`, `Schema.php`, `PostWriter.php`, `Translator.php`, `UpdatePriceRow.php`, `CreatePost.php`, `Server.php`, `bootstrap.php`
- `wp-content/themes/dovira/inc/features/content-mcp/CityPrice.php` (removed)
- `wp-content/themes/dovira/tests/Unit/ContentMcp/PriceRowsTest.php`, `PostReaderTest.php`, `SchemaTest.php`, `PostWriterTest.php`, `TranslatorTest.php`, `WriteAbilityTest.php`, `ServerTest.php`, `TermWriterTest.php`, `ReadAbilitiesTest.php`, `PostAbilitiesTest.php`, `CreatePostTest.php`; `CityPriceTest.php` (removed)
- `docs/features/content-mcp/FEATURE.md`, `docs/features/price-list/FEATURE.md`
- `docs/features/price-list/verification/sprint-2/step-3.md` (new, at the hand-over)
### Tests to write
- `PriceRowsTest` (theme unit, changed) — a found row is returned with its price or none; a price changed in the Ukrainian copy is the row's `price` and follows into the Russian row of the same position (its test of a per-city row's city column becomes this one)
- `PostReaderTest` (theme unit, changed) — a service read through the connector shows each row's one price or none, and no old field
- `SchemaTest` (theme unit, changed) — a `prices` row is described as title, description, price and price page
- `PostWriterTest` (theme unit, changed) — a new service's rows are stored as the person gave them, each with one price or none, a price page only when it is one
- `TranslatorTest` (theme unit, changed) — a Russian copy gets the source's rows with the source's prices
- `WriteAbilityTest`, `ServerTest`, `TermWriterTest`, `ReadAbilitiesTest`, `PostAbilitiesTest`, `CreatePostTest` (theme unit, changed) — their rows and requires lose the per-city fields and `CityPrice`; `CityPriceTest` goes with its class
### Docs to update
- `docs/features/content-mcp/FEATURE.md` → Fit: Depends on gains `price-list`'s `RowPrice`; Exposes loses `CityPrice::resolve()` (tasks 1, 3)
- `docs/features/price-list/FEATURE.md` → Fit → Depends on: `content-mcp`'s `CityPrice` leaves the list (task 3)
- `docs/features/price-list/verification/sprint-2/step-3.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: `create-post` takes `linked_page` today and no `price_page`, while the step names `{title, description, price, price_page?}` → `linked_page` is refused as an unknown key and `price_page` is checked as `update-price-row` checks it
- Docs vs reality: mismatch: a row `create-post` stores from now on has no `cities` and no general flag, which `prices-migrate`'s rule reads as «not shown here» — its run after the second deploy would delete such rows, and so would it rows saved in wp-admin after Step 4 → no task here; Step 4's plan must make the command take a row without those stored values as migrated (`WORKLOG.md` → Open at close)
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `content-mcp` (`PostReader`, `PriceRows`, `FindPriceRows`, `Schema`, `PostWriter`, `Translator`, the tools' descriptions, `Server::INSTRUCTIONS`, `CityPrice` removed) — consuming features: `site-search` (its price-page tools and `PricePageFields`), `page-cache` (drops the copies after each write) — approved
- Not locally verifiable: the connector called from Claude — verified on `dev.dovira.vet` after the user's push to `dev` and that install's run of `docs/ops/price-list-production-checklist.md`; locally the same tools are called through WP-CLI as an administrator
### Questions / ambiguities
none
### Mid-step decisions
- `update-price-row`'s write of the one `price` came into task 1, since the rebuilt `PriceRowsTest` no longer loads the city rule its old path needed.
- `PriceRows::price_page()` is public, so `create-post` checks a row's price page as `update-price-row` does; `create-post` refuses any row field but `title`, `description`, `price` and `price_page`.
- `Server::INSTRUCTIONS` named no city price and no linked page, so it is unchanged; `get-post`'s description, which did, is reworded.
- `price-list`'s `MigratedRowsTest` compares a migrated row with `RowPrice` instead of the removed `CityPrice`.
- Locally the tools were called through WP-CLI as an administrator — reads and a preview only; the write and the creation stay the user's runs on `dev.dovira.vet` (Core rule 8).

## Plan — Sprint 2, Step 4: The translate commands, and the old fields leave the admin   (status: closed)
### Branch
`price-list/sprint-2-one-price-code` ← `master`   (the **Branch** of `SPRINT-2.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The translate commands copy plain rows.** `inc/cli/PostCopier.php` copies a service's price rows with the source's titles translated, its prices and the Russian copies of its price pages, and leaves out the stored `cities`, `is_price_general`, `city_prices` and `linked_page` values (and their `_` key rows); `wp dovira translate`, `translations-export` and `translations-import` all copy through it → `feat(price-list): the translate commands copy a service's rows as plain rows`. Touches shared code — may affect other features: `core`'s `inc/cli/`, a way content changes that `page-cache` follows.
- [x] **2. The migration keeps reading the old values.** `price-list` registers, for `prices-migrate`'s own run only, the removed sub-fields `is_price_general`, `cities` (whose missing value reads as this install's city alone), `city_prices` with one column per `service-city` term and `linked_page`, under the keys the field group gave them, so its list and its write read stored rows as before; a row with no stored city ticks and no general flag — stored by `create-post` or saved in wp-admin once the fields are gone — is kept with its price and has nothing left to change (`WORKLOG.md` → Open) → `feat(price-list): prices-migrate reads the old values without the old fields`
- [x] **3. The old fields leave the admin.** `inc/acf/fields/post-type-service.php` loses `city_prices`, `linked_page`, `cities` and `is_price_general`, the condition on `price` and the query of the city terms; `price` is a plain number field; `image` shows its picture at thumbnail size (`preview_size`); nothing but `prices-migrate` reads the four fields → `feat(price-list): a price row in wp-admin is title, description, price and price page`. Touches shared code — may affect other features: the field group is read by `site-search` (rows, filter text), `content-mcp` (`Schema`, `PriceRows`, `PostWriter`, `Translator`) and `price-list`.
### Files to create/change
- `wp-content/themes/dovira/inc/cli/PostCopier.php`
- `wp-content/themes/dovira/inc/features/price-list/LegacyFields.php` (new), `Migration.php`, `ServicePlan.php`, `MigrateCommand.php`
- `wp-content/themes/dovira/inc/acf/fields/post-type-service.php`
- `wp-content/themes/dovira/tests/Unit/Cli/PostCopierTest.php`, `tests/Unit/PriceList/LegacyFieldsTest.php` (new), `ServicePlanTest.php`, `MigrationTest.php`
- `docs/DATA-MODEL.md`
- `docs/features/price-list/verification/sprint-2/step-4.md` (new, at the hand-over)
### Tests to write
- `PostCopierTest` (theme unit, changed) — a translated service has the source's rows, in its order, with its prices and the Russian copies of its price pages, and none of the old stored values
- `LegacyFieldsTest` (theme unit) — the migration reads a stored row's old values after the fields left the field group: during its run `prices` carries the four removed sub-fields under their old keys, a missing city tick reading as this install's city
- `ServicePlanTest` (theme unit, changed) — a row with no stored city ticks and no general flag is kept with its price and has nothing left to change
- `MigrationTest` (theme unit, changed) — the list registers the old definitions before it reads and removes them after
### Docs to update
- `docs/DATA-MODEL.md` → the `service` block, replaced: a `prices` row is `title`, `description`, `price` (the row's one price; empty — none), `price_page`; the stored values of the removed sub-fields stay until `prices-migrate --clean-up` (task 3)
- `docs/features/price-list/verification/sprint-2/step-4.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step's test «a row saved in wp-admin after the removal keeps its title, description, price and price page» is ACF's own saving, which Core rule 7 leaves untested → an item of the verification guide
- Docs vs reality: mismatch: the step does not name the migration's reading of a row with no stored city ticks or general flag, which `WORKLOG.md` → Open asks of this step's plan → task 2, by the question below
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/cli/PostCopier.php` and `inc/acf/fields/post-type-service.php` (`core`) — consuming features: `site-search`, `content-mcp`, `page-cache` (the translate commands are a way content changes) — approved
- Not locally verifiable: n/a
### Questions / ambiguities
- **Rows stored without the old values.** A row `create-post` stores since Step 3, and a row saved in wp-admin once the fields are gone, has no stored city ticks; `prices-migrate`'s run after the second deploy reads that as «not shown here» and would delete it. (a) In this step, the migration takes such a row as already migrated: kept with its price, nothing to change (task 2's second half) — recommended: this step is the one that gives the command its old definitions, and the run after the second deploy needs it. (b) Leave it to Step 5 — the clean-up step; the write after the second deploy comes before the clean-up and would already have deleted those rows.
  Resolved: as recommended — (a), in task 2.
### Mid-step decisions
- `LegacyFields` gives the old sub-fields back through `acf/load_field/key=field_service_prices` and drops ACF's kept copy of the field on registering and unregistering, since ACF keeps a loaded field for the whole request.
- A missing city tick reads as this install's city through the registered `cities` sub-field's default, which ACF applies only to a value never stored — a row ticked for no city keeps its stored empty value and is still deleted, as in Sprint 1.
- `price_page` kept its width in the admin table; no other look of the row was changed.
- `wp dovira translate --dry-run` translates through the Anthropic API, a paid call, so this session did not run it; the guide's item is the user's run.

## Plan — Sprint 2, Step 5: The clean-up of the old stored values   (status: implemented, awaiting verification)
### Branch
`price-list/sprint-2-one-price-code` ← `master`   (the **Branch** of `SPRINT-2.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The clean-up.** `inc/features/price-list/CleanUp.php` (`dovira\PriceList\CleanUp`): refused while `Migration::plan()` has a service left to change; with no old value stored it takes no dump and deletes nothing; otherwise a dump through `content-mcp`'s `Dump::ensure( '' )` (none — nothing deleted), then `delete_post_meta()` on every stored `prices_{i}_city_prices…`, `prices_{i}_cities`, `prices_{i}_is_price_general` and `prices_{i}_linked_page` value and its `_` key row of every service copy the migration lists, leaving `title`, `description`, `price` and `price_page`. `MigrateCommand` runs it on `--clean-up`, naming the dump and the number of values deleted, or that nothing is left → `feat(price-list): prices-migrate --clean-up deletes the old stored values after a dump`
- [x] **2. The checklist after the second deploy.** `docs/ops/price-list-production-checklist.md` gains, per install, the runs after the deploy that removes the old fields: the list and the write once more, then the clean-up, what to look at after each, a second clean-up saying nothing is left, and their columns in table E → `docs(price-list): the installs' runs after the second deploy`
### Files to create/change
- `wp-content/themes/dovira/inc/features/price-list/CleanUp.php` (new), `MigrateCommand.php`
- `wp-content/themes/dovira/tests/Unit/PriceList/CleanUpTest.php` (new)
- `docs/ops/price-list-production-checklist.md`
- `docs/features/price-list/verification/sprint-2/step-5.md` (new, at the hand-over)
### Tests to write
- `CleanUpTest` (theme unit, WordPress functions stubbed) — the clean-up is refused while a row is unmigrated; no dump, no clean-up; after the clean-up a row has its title, description, price and price page and nothing else; a second clean-up changes nothing
### Docs to update
- `docs/features/price-list/verification/sprint-2/step-5.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: conflict: ANTI-PATTERNS forbid writing an ACF value other than through `update_field()`, while the values deleted belong to sub-fields ACF no longer has → `delete_post_meta()`, as DECISIONS «Stored rows are brought to one price by a WP-CLI command between two deploys…» fixes
- Docs vs reality: match
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: none — `content-mcp`'s `Dump` is used, not changed
- Not locally verifiable: the clean-up on `dev.dovira.vet`, `dovira.vet` and `kyiv.dovira.vet` — verified by the owner's runs after the next deploy from `main`, by `docs/ops/price-list-production-checklist.md`
### Questions / ambiguities
none
### Mid-step decisions
- The clean-up walks every service copy in every status and language, not only those the migration lists, so the values left by rows removed in wp-admin go too.
- With no old value stored it takes no dump and says «Nothing left to clean up».
- The local clean-up deletes 15 600 stored values from 68 service copies, data outside a test database (Core rule 8), so it is the user's run in the guide.
