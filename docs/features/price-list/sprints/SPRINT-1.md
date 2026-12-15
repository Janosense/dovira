# SPRINT 1 — One price per stored row (from 2026-12-15)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `price-list/sprint-1-one-price-rows` task branches → `master`
**Goal:** A command lists what the migration changes on an install and, when
told to write, saves a database dump and brings every stored price row to
one price: the price the site shows for it today, with the rows the install
does not show deleted and the Russian copy following the Ukrainian one. The
code that reads the rows is untouched, and every service page, price page
and search result shows the same rows and prices after the write as before
it.

## Fixed decisions
- The rework is the feature `price-list`, and other features' code is changed as plan tasks that touch another feature's code — `docs/DECISIONS.md` → «2026-12-15 — [price-list] The one-price rework is a feature of its own, with the price a row shows as its code».
- The migration is the command `wp dovira prices-migrate`, shipped before the fields are removed; a migrated row is a general row with its price, ticked for this install's city, which the untouched code shows correctly; a dump precedes the write — «2026-12-15 — [price-list] Stored rows are brought to one price by a WP-CLI command between two deploys, in a shape the old code shows correctly».
- In a service whose copies have as many rows the Russian row follows the Ukrainian row of the same position; otherwise each copy is migrated by its own values and the service is reported — «2026-12-15 — [price-list] At the migration a Russian row follows the Ukrainian row of the same position».
- Nothing is designed before coding — «2026-12-15 — The one-price rework of a service's price list has no UI design phase».
- A stored ACF value is read and written by name through `get_field()` / `update_field()` on the whole repeater — `docs/TECH-STACK.md` → ANTI-PATTERNS.

## Steps

### [x] Step 1 — Delta-audit and the feature's skeleton
- **Tasks:**
  - Read the `FEATURE.md` of `core`, `site-search`, `content-mcp`, `search-stats`, `page-cache` and `city-popup` and the shared code this feature's Fit → Depends on names, and confirm that the three sprints conflict with none of them.
  - Note in the plan every place — PHP, JavaScript, tests — that reads or writes `is_price_general`, `city_prices`, `cities` or `linked_page` of a price row: the touchpoints of Sprint 2.
  - Create `inc/features/price-list/bootstrap.php`, required by one line in `functions.php` (touches shared code), and the test directory `tests/Unit/PriceList/`.
- **Tests:** —
- **Verification (manual):** the home page, a service page and the results of a search open as before.
- **Depends on:** —

### [x] Step 2 — The list of what the migration changes
- **Tasks:**
  - A class of `price-list` that decides, for a stored row and this install's city, the price the site shows for it today — the general price, or the row's value for this city — and whether the install shows the row at all.
  - A class that plans a service: for each language copy the rows kept with their one price, the rows deleted and the «Linked page» links lost; a service whose copies have as many rows is decided by its Ukrainian rows, another one copy by copy.
  - The command `wp dovira prices-migrate --dry-run`, registered in `inc/cli.php` (touches shared code): it prints the plan service by service with its totals, names the services whose copies differ in rows, and writes nothing; an install without a `service-city` term of its own city is refused.
- **Tests:**
  - a general row keeps its price
  - a per-city row takes the price of this install's city
  - a row without a price in this city has none
  - a row not ticked for this install's city is deleted
  - in a service whose copies have as many rows, the Russian row takes the Ukrainian row's price and is deleted with it
  - a service whose copies differ in rows is planned copy by copy and reported
  - the list writes nothing
  - an install without a term of its own city is refused
- **Verification (manual):** `ddev wp dovira prices-migrate --dry-run` prints, per service, the rows to delete, the prices to move and the links lost — «Кастрація кішки / тхора» of «Репродуктологія та допомога новонародженим» among the lost links — and the totals; a service page opened before and after the run is the same.
- **Depends on:** Step 1

### [ ] Step 3 — The write
- **Tasks:**
  - Without `--dry-run` the command takes a database dump through `content-mcp`'s `Dump` (touches another feature's code) and writes nothing when the dump cannot be taken.
  - It then writes every planned copy through `update_field()` on the whole `prices` repeater — each kept row a general row with its price, ticked for this install's city, the deleted rows gone, `title`, `description` and `price_page` as they were — and fires `dovira_content_changed` once.
  - A run on migrated rows reports that nothing is left to change and writes nothing.
  - `docs/ops/price-list-production-checklist.md`: for each install, the order of the runs after each of the two deploys and what to look at after each.
- **Tests:**
  - no dump, no write
  - a migrated row is shown by the untouched code with the price it had before
  - a kept row keeps its title, description and price page
  - a second run changes nothing
  - a write drops the page copies and the kept list of price rows
- **Verification (manual):** note the rows and prices of «Репродуктологія та допомога новонародженим» in both languages and the results of a search for «стерилізація»; run `ddev wp dovira prices-migrate`; a dump file is named in its output, the pages and the search show the same rows and prices, the rows the list named for deletion are gone from the service in wp-admin, and a second run says nothing is left to change. The production installs are verified by the owner's runs after the next deploy from `main`.
- **Depends on:** Step 2
