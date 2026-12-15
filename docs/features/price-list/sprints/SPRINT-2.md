# SPRINT 2 — One price in the code and the admin (after Sprint 1)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `price-list/sprint-2-one-price-code` task branches → `master`
**Goal:** In wp-admin a price row has a title, a description, a price and a
price page, and a service's cover is shown as a thumbnail. A service page
shows one price list without a city tab; the search, the suggestions, both
filters, the price page, «Записатись», the connector and the translate
commands show and write the same rows and prices as before, a row without a
price showing the city's phone. No code reads a per-city price, a row's
cities or its «Linked page», and the command's clean-up removes their stored
values.

## Fixed decisions
- A price row is `title`, `description`, `price`, `price_page`; every row of a service is shown on its install; the price a row shows is decided by `price-list`'s rule, which replaces `content-mcp`'s `CityPrice` — `docs/DECISIONS.md` → «2026-12-15 — [price-list] The one-price rework is a feature of its own, with the price a row shows as its code».
- A field leaves the field group only after every reader of it reads the row's one price, and `prices-migrate` registers the removed sub-fields' definitions for its own run — «2026-12-15 — [price-list] A price row's old fields leave the field group only after their last reader, and the migration command carries their definitions»; `docs/TECH-STACK.md` → ANTI-PATTERNS.
- The fields are removed only after the stored rows were migrated, and the clean-up deletes the removed fields' stored values with `delete_post_meta()` after a dump — «2026-12-15 — [price-list] Stored rows are brought to one price by a WP-CLI command between two deploys, in a shape the old code shows correctly».
- `create-post` writes a new service's rows as plain rows, and `find-price-rows` no longer says whether a row is priced per city — «2026-12-15 — [price-list] The connector changes a price list through one tool that takes a list of actions».
- A price and a price page are changed in the Ukrainian copy and follow into the Russian row of the same position — «2026-11-05 — [content-mcp] Only a row's price follows into the Russian copy, and a price is changed only in the Ukrainian copy», «2026-12-01 — [site-search] A row's price page is stored in the row of each language copy, and the connector sets the Russian row from the Ukrainian one».
- A suggestion without a price says «за телефоном» and prints no phone — «2026-12-01 — [site-search] A suggestion without a price says «за телефоном» and prints no phone».
- The list of price rows the search reads is kept until content changes — «2026-12-11 — [page-cache] The list of price rows the search reads is built once and kept until content changes».
- Nothing is designed before coding — «2026-12-15 — The one-price rework of a service's price list has no UI design phase».

## Steps

### [x] Step 1 — The row's one price and the service page
- **Tasks:**
  - The rule of `price-list`: the price a row shows is its `price` when that is a number above zero, otherwise none.
  - `single-service.php`, `init-service-price-lists.js` and the price list's styles (touch shared code): one list of every row in the repeater's order, read by that rule, without city tabs and without the «More» link of a linked page; a row keeps its price or the city's phone, its price-page link, «Записатись», its filter text and the address the search's links open (`PriceRowAddress`).
  - The price-list filter's count for `search-stats` is the number of rows the filter left in the one list.
  - The field group of `inc/acf/fields/post-type-service.php` is not touched in this step.
- **Tests:**
  - a row with a price above zero shows it
  - a row whose price is empty, zero or not a number shows none
  - a row's address on the service page is the one a suggested or found row opens
- **Verification (manual):** «Репродуктологія та допомога новонародженим» shows one list without a city tab, in both languages, with the same rows and prices as before the step, the city's phone where a row has no price, the price-page link and «Записатись» on each row, and no «Детальніше»; the list's filter narrows it and a suggestion of the header search opens the list at its row; the search, the price page and wp-admin are as before the step.
- **Depends on:** —

### [x] Step 2 — The search and the price page
- **Tasks:**
  - `site-search` (touches another feature's code): `PriceRow`, `PriceRows`, `SiteCity::shown()`, `PriceSearch`, `Suggestions`, `PricePage`, the box of what other services have, `search.php`, `templates/price-page.php` and `suggestions-logic.js` take a row's price from `price-list`'s rule, find every row of a published service, and carry no linked page.
  - A kept list of price rows made by the code before this step is not read (touches `page-cache`'s rule for the list).
- **Tests:**
  - a found row shows its price, and without one the city's phone
  - every row of a published service is found, whatever was stored for its cities
  - a price page shows the lowest price of the rows that name it
  - a kept list made by older code is made anew
- **Verification (manual):** a search for «стерилізація» lists the same price rows with the same prices as before the step, each with «Записатись» and none with «Детальніше»; the header suggestions, the filter of the services list and a price list's filter with the rows of other services behave as before; a price page shows its price, its rows and the addresses; the booking dialog names the row and its price.
- **Depends on:** Step 1

### [x] Step 3 — The connector reads and writes the plain row
- **Tasks:**
  - `content-mcp` (touches another feature's code): `PostReader` and `find-price-rows` return the row's price by `price-list`'s rule, without `per_city`; `update-price-row` writes `price`; `create-post` stores a new service's rows `{title, description, price, price_page?}` as given; `create-translation` copies the source's rows with their prices; `Schema` and `describe-site` show a price row as title, description, price and price page.
  - Remove `CityPrice` and its uses; the tools' descriptions and `Server::INSTRUCTIONS` no longer speak of a city's price or a linked page.
- **Tests:**
  - a price changed in the Ukrainian copy is the row's price and follows into the Russian row of the same position
  - a new service's rows are stored as the person gave them, each with one price or none
  - a found row is returned with its price or none
  - a Russian copy gets the source's rows with the source's prices
- **Verification (manual):** on `dev.dovira.vet`, after its rows were migrated, from Claude: «яка ціна на "Стерилізація лапароскопічно кішки"?» answers with the price of the page; «зміни її на …» shows a preview and, after the yes, the service page shows the new price in both languages; a service created with two price rows shows both on its page.
- **Depends on:** Step 2

### [ ] Step 4 — The translate commands, and the old fields leave the admin
- **Tasks:**
  - `inc/cli/` (touches shared code): `wp dovira translate`, `translations-export` and `translations-import` copy a service's price rows as plain rows with the source's prices and the Russian copies of their price pages.
  - Confirm from the audit's list of readers that nothing but `prices-migrate` still reads `city_prices`, `cities`, `is_price_general` or `linked_page`; a reader that is left is switched here.
  - `inc/acf/fields/post-type-service.php` (touches shared code): remove `city_prices`, `linked_page`, `cities` and `is_price_general` with the condition on `price` and the query of the city terms; the `image` field shows its picture in wp-admin at thumbnail size.
  - `prices-migrate` registers the removed sub-fields' definitions for its own run, so its list and its write read stored rows as before.
- **Tests:**
  - a translated service has the source's rows, in its order, with its prices
  - the migration reads a stored row's old values after the fields left the field group
  - a row saved in wp-admin after the removal keeps its title, description, price and price page
- **Verification (manual):** in wp-admin a service's price row has four fields — title, description, price, price page — and the cover above them is a thumbnail; saving the service keeps every row; the service pages, the search, the suggestions and a price page show the same rows and prices as before the step; `ddev wp dovira prices-migrate --dry-run` still prints its list and says nothing is left to change; `ddev wp dovira translate --post-type=service --dry-run` runs as before.
- **Depends on:** Step 3

### [ ] Step 5 — The clean-up of the old stored values
- **Tasks:**
  - `wp dovira prices-migrate --clean-up`: refused while a stored row is still unmigrated; otherwise it takes a dump and deletes, with `delete_post_meta()`, every stored value of `city_prices`, `cities`, `is_price_general` and `linked_page` of the services' rows, leaving `title`, `description`, `price` and `price_page`.
  - `docs/ops/price-list-production-checklist.md` gains the runs after the second deploy: the write once more, then the clean-up.
- **Tests:**
  - the clean-up is refused while a row is unmigrated
  - no dump, no clean-up
  - after the clean-up a row has its title, description, price and price page and nothing else
  - a second clean-up changes nothing
- **Verification (manual):** `ddev wp dovira prices-migrate --clean-up` names its dump and the number of values deleted; the service pages, the search and wp-admin show the same rows and prices as before it, and a second run says nothing is left. The production installs are verified by the owner's runs after the next deploy from `main`.
- **Depends on:** Step 4
