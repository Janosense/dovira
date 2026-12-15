# Verification — price-list, Sprint 1, Step 2: The list of what the migration changes

Written by `/do-step` on 2026-12-15; followed on the task branch `price-list/sprint-1-one-price-rows`, before `/close-step`.

## What you need
- About fifteen minutes.
- A terminal in `/Users/tymofii/Projects/php/dovira` and an ordinary browser window.
- The local site running in DDEV (`https://dovira.ddev.site`). It was running when this guide was written.
- The local database already holds what the items rely on: 34 services with price rows, each with a Russian copy that has as many rows as the Ukrainian one. 26 Ukrainian rows are not ticked for Kharkiv: 21 are ticked only for a city this site has no term for, and 5 for no city at all. One row of «Репродуктологія та допомога новонародженим», «Кастрація кішки / тхора», has a «Linked page». No database change is waiting and nothing has to be installed.

## What was built
The site has a new terminal command, `wp dovira prices-migrate --dry-run`. It lists, service by service, what the coming migration to one price per row would change on this site. The list shows:
- which rows it would delete, because they are not ticked for this site's city;
- which prices it would move from the city's own column into the row's single price, and what that price is («none (the city's phone)» where the site shows the phone instead);
- which «Linked page» links would go;
- the totals and the services whose Ukrainian and Russian copies have different numbers of rows.

It changes nothing on the site. Run without `--dry-run`, it stops with a message and changes nothing, because the write comes in the next step. On a site with no city of its own in «Cities», it stops and names the missing city.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **Every service is listed, drafts and the trash included,** so a service restored from the trash later cannot bring back the old rows.
- **The list also names a Russian row whose price would change,** that is, a row where the Russian copy shows a different price today than the Ukrainian row it follows. On this computer there is none, so the totals say «0».
- **Rows are numbered from 1,** as wp-admin shows them. A row without a title shows as «». The list is in English, like the other `wp dovira` commands; service and row names are as typed.
- **A row with nothing to change is not printed.** A row that already has one price and is ticked for this city is only counted in the totals.
- **A new rule for future commands:** a feature's terminal command lives with the feature and only prints what the feature's own parts decide, so those decisions are tested without the terminal.

## What I saw myself
- In the terminal I ran `ddev wp dovira prices-migrate --dry-run`. It printed 1293 lines and ended with: «Services with rows: 34.», «Rows kept: 1380, of them with a price moved from the city column: 1108, with a price other than the copy shows today: 0.», «Rows deleted: 52.», «Linked-page links lost: 2.», «Services whose copies differ in rows: none.» and «Success: Dry run: nothing was changed.».
- For «Репродуктологія та допомога новонародженим» it listed 48 rows kept and 5 deleted in each language: row 49 (no title) and rows 50–53 «Стерилізація суки: 1 категорія …» to «… 4 категорія – собаки вагою від 40 кг». It also listed «link lost on row 13 «Кастрація кішки / тхора»» in Ukrainian and «… «Кастрация кошки / хорька»» in Russian.
- I compared the database's posts and fields before and after a run. They were identical.
- `ddev wp dovira prices-migrate` without the flag ended with «Error: Only the list is available: run "wp dovira prices-migrate --dry-run". Nothing was changed.».
- `ddev wp help dovira` lists `prices-migrate` beside the four translation commands, and `ddev wp dovira translate --help` still shows its help.
- I did not open the service page in a browser.

## Items

### 1. The branch
1. In the terminal, run `git checkout price-list/sprint-1-one-price-rows`. **Must show:** `Switched to branch 'price-list/sprint-1-one-price-rows'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. The service page before the list
1. In the browser, open `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`. **Must show:** «Репродуктологія та допомога новонародженим» with the city tab «Харків» and a price list of 48 rows. Row 1 is «Прийом вузькопрофільного фахівця» at 500, and row 13 is «Кастрація кішки / тхора» with a «Детальніше» link.
2. Keep this tab open for item 4.

### 3. The list
1. In the terminal, run `ddev wp dovira prices-migrate --dry-run > ~/prices-dry-run.txt; tail -7 ~/prices-dry-run.txt`. **Must show:** the totals «Services with rows: 34.», «Rows kept: 1380, of them with a price moved from the city column: 1108, with a price other than the copy shows today: 0.», «Rows deleted: 52.», «Linked-page links lost: 2.», «Services whose copies differ in rows: none.» and «Success: Dry run: nothing was changed.».
2. Run `grep -A6 "Репродуктологія та допомога" ~/prices-dry-run.txt`. **Must show:** «Репродуктологія та допомога новонародженим (#75, ru #1654, publish)», then «uk #75: 48 kept, 5 deleted», then the deleted rows «delete row 49 «»» and «delete row 50 «Стерилізація суки: 1 категорія – собаки вагою до 10 кг»» to row 53.
3. Run `grep "link lost" ~/prices-dry-run.txt`. **Must show:** two lines: «link lost on row 13 «Кастрація кішки / тхора»: https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/sterilization-of-a-cat-in-kharkiv/» and «link lost on row 13 «Кастрация кошки / хорька»: https://dovira.ddev.site/ru/services/…».
4. Run `grep "price of row 1 «Прийом вузькопрофільного фахівця»" ~/prices-dry-run.txt | head -1`. **Must show:** «price of row 1 «Прийом вузькопрофільного фахівця»: 500, from the city column», the same 500 the page showed in item 2.

### 4. The list changes nothing
1. Back in the browser tab of item 2, reload the page. **Must show:** the same page: the tab «Харків», 48 rows, row 1 at 500 and row 13 «Кастрація кішки / тхора» with «Детальніше». The rows the list named for deletion are still stored, and wp-admin still shows all 53 rows of this service.
2. In the terminal, run `ddev wp dovira prices-migrate`, without the flag. **Must show:** «Error: Only the list is available: run "wp dovira prices-migrate --dry-run". Nothing was changed.».
3. Run `ddev wp help dovira`. **Must show:** under SUBCOMMANDS the line «prices-migrate  Lists what the migration to one price per row changes on this install.» beside `translate`, `translate-options`, `translations-export` and `translations-import`.

### 5. A site without its own city is refused
Not checked on this computer: the local site has the Kharkiv city, and removing it from «Cities» would break the site's prices. A test proves this item (see below). On a site without its own city, the command answers «Error: This install has no "service-city" term with the slug "…", so it cannot tell which rows it shows. Nothing was changed.».

## Covered by tests
The check command ran all green: 317 plugin tests, 773 theme tests and 109 browser-script tests.
- A row that has one price for every city keeps that price; a row priced per city takes this city's price; a row with no price in this city has none and shows the phone; a row not ticked for this city is not shown (StoredRowTest).
- A row not ticked for this city is deleted and its link listed as lost; the Russian row takes the price of the Ukrainian row at the same position and is deleted with it; a service whose copies differ in rows is decided copy by copy and named (ServicePlanTest).
- The list writes nothing, and a site without its own city is refused (MigrationTest).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
