# Verification — price-list, Sprint 1, Step 3: The write

Written by `/do-step` on 2026-12-15; followed on the task branch `price-list/sprint-1-one-price-rows`, before `/close-step`.

## What you need
- About twenty-five minutes.
- A terminal in `/Users/tymofii/Projects/php/dovira`, an ordinary browser window, and a private window for item 4. A private window keeps no page from before.
- The local site running in DDEV (`https://dovira.ddev.site`), and your wp-admin sign-in for item 5.
- **Item 3 changes the local database:** it deletes 52 stored rows (26 per language) that this site does not show, and stores every other row with one price. A dump is taken first. Item 7 says how to get the old state back if you want it.
- What this computer holds, read from it: 34 services with price rows, 31 of them with something to change. The local site has no dump folder set, so the dump goes to `wp-content/backup-db/`, which git ignores. The folder does not exist yet; the first dump creates it. No database change is waiting and nothing has to be installed.

## What was built
`wp dovira prices-migrate`, run without `--dry-run`, now does the migration. It prints the same list as `--dry-run`. Then it takes a dump of the whole database and names the dump file. It then stores each service's rows with one price: every row this site shows keeps the price the page shows today, ticked for this city alone, and the rows this site does not show are deleted. In a service whose Russian copy has as many rows, the Russian rows follow the Ukrainian ones. Last, it clears the kept pages and the search's kept list of price rows, so the next visitor sees the stored rows. If the dump cannot be taken, it changes nothing and says so. Run a second time, it says «Nothing left to change» and takes no dump.

`docs/ops/price-list-production-checklist.md` takes dev, Kharkiv and Kyiv through the run after the deploy that brings the command:
- what to check first;
- the list and what to read in it;
- what to note on the site;
- the write and what to look at after it;
- a second run, how to undo, and a table to fill per site.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **«Linked page» links and the per-city prices stay stored for now.** The sprint said a kept row keeps its title, description and price page. It also says every page must look the same after the write, and a row's «Linked page» shows as «Детальніше». So the write keeps the link and the old per-city values as stored, and the page doesn't change. The clean-up in Sprint 2 deletes them.
- **The checklist covers only the first deploy.** The sprint asked for the runs after each of the two deploys. Sprint 2 adds the runs after the second deploy (the write once more, then the clean-up), so this checklist covers the first deploy only. It includes dev, where Sprint 2 checks the connector after the migration.
- **A second run takes no dump,** so it leaves no extra file behind.
- **The write stops before the dump** if a service's price fields are not the ones it expects, and changes nothing.
- **The services list will count fewer rows.** Each tile shows «Послуг: N», and before the write N also counts the rows this site does not show. After the write it equals the rows the service page shows. «Репродуктологія та допомога новонародженим» goes from «Послуг: 53» to «Послуг: 48». Item 4 checks it.
- **I did not run the write myself,** because it deletes rows of your local database. I ran only the list.

## What I saw myself
- `ddev wp dovira prices-migrate --dry-run` ended with «Services with rows: 34.», «Rows kept: 1380, of them with a price moved from the city column: 1108, with a price other than the copy shows today: 0.», «Rows deleted: 52.», «Linked-page links lost: 2.», «Services whose copies differ in rows: none.», «Services to change: 31.» and «Success: Dry run: nothing was changed.».
- From the terminal, before any write:
  - `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/` showed the tab «Харків» and 48 rows. Row 1 was «Прийом вузькопрофільного фахівця» at «500 грн». Row 13 was «Кастрація кішки / тхора» at «3000 грн» with «Детальніше».
  - The Russian page `https://dovira.ddev.site/ru/services/reproduktologiya-i-pomoshh-novorozhdennym/` showed the tab «Харьков» and 48 rows. Row 1 was «Приём узкопрофильного специалиста» at 500, and row 13 «Кастрация кошки / хорька» at 3000 with «Подробнее».
  - The price page `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/` showed «4000 грн». The services list `https://dovira.ddev.site/services/` showed «Послуг: 53» on «Репродуктологія та допомога новонародженим».
  - The search for «стерилізація» showed 12 rows under «Ціни:». The first were «Стерилізація лапароскопічно кішки» 4000, «…1 категорія – собака до 5 кг» 4000, «…2 категорія – собака від 5 до 10 кг» 5000 and «…3 категорія – собака від 10 до 25кг» 6300.
- I did not run the write, I did not open wp-admin, and I opened no page in a browser.

## Items

### 1. The branch
1. In the terminal, run `git checkout price-list/sprint-1-one-price-rows`. **Must show:** `Switched to branch 'price-list/sprint-1-one-price-rows'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. Note the rows, the prices and the search before the write
1. In the browser, open `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`. **Must show:** the tab «Харків» and 48 rows. Row 1 is «Прийом вузькопрофільного фахівця» at «500 грн», and row 13 is «Кастрація кішки / тхора» at «3000 грн» with «Детальніше». Row 7 shows no amount but the phone. Note three more rows and their prices.
2. Open `https://dovira.ddev.site/ru/services/reproduktologiya-i-pomoshh-novorozhdennym/`. **Must show:** the tab «Харьков» and 48 rows. Row 1 is «Приём узкопрофильного специалиста» at 500, and row 13 is «Кастрация кошки / хорька» at 3000 with «Подробнее». Note the same three rows.
3. Open `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/`. **Must show:** the price page «Стерилізація кішки в Харкові» with «4000 грн».
4. Type `стерилізація` into the header's search field and press Enter. **Must show:** 12 rows under «Ціни:», starting with «Стерилізація лапароскопічно кішки» 4000 and «Стерилізація лапароскопічно: 1 категорія – собака до 5 кг» 4000. Note the 12 prices.
5. Open `https://dovira.ddev.site/services/`. **Must show:** «Послуг: 53» on the tile «Репродуктологія та допомога новонародженим».

### 3. The write
1. In the terminal, run `ddev wp dovira prices-migrate --dry-run | grep -A6 "Репродуктологія та допомога"`. **Must show:** «uk #75: 48 kept, 5 deleted» and the rows to delete, «delete row 49 «»» and «delete row 50 «Стерилізація суки: 1 категорія – собаки вагою до 10 кг»» to row 53. Keep this list on screen for item 5.
2. Run `ddev wp dovira prices-migrate | tail -11`. **Must show:** the totals of the list, then «Services to change: 31.», «Database dump: dovira-dovira.ddev.site-2026-…-….sql.gz» and «Success: Written: 62 copies of 31 services.». (31 services, each with a Ukrainian and a Russian copy to change.)
3. Run `ls -la wp-content/backup-db/`. **Must show:** the dump file that step 2 named, with a size above zero, and the files `.htaccess` and `index.php`.

### 4. Every page as before
1. In a **private** window, open `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`. **Must show:** the same as item 2.1: the tab «Харків», 48 rows in the same order, the same prices, the phone on row 7, and «Детальніше» on «Кастрація кішки / тхора».
2. Open `https://dovira.ddev.site/ru/services/reproduktologiya-i-pomoshh-novorozhdennym/`. **Must show:** the same as item 2.2.
3. Open `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/`. **Must show:** «4000 грн».
4. Search for `стерилізація`. **Must show:** the same 12 rows under «Ціни:» with the same prices as in item 2.4.
5. Open `https://dovira.ddev.site/services/`. **Must show:** «Послуг: 48» on «Репродуктологія та допомога новонародженим». That is the number of rows its page shows, where before it was 53.

### 5. The deleted rows are gone in wp-admin
1. Sign in at `https://dovira.ddev.site/wp-admin/` and open Services → «Репродуктологія та допомога новонародженим». **Must show:** 48 rows under «Prices». The last is the one before «Стерилізація суки: 1 категорія – собаки вагою до 10 кг», which is gone with rows 49–53.
2. Open row 2 of «Prices». **Must show:** «Is price general?» on, its «Price» filled with the price the page shows for it, and under «Cities» only «Харків» ticked.
3. In the language switcher of the edit screen, open the Russian copy. **Must show:** 48 rows as well, with the same prices row by row.

### 6. A second run changes nothing
1. Run `ddev wp dovira prices-migrate | tail -2`. **Must show:** «Success: Nothing left to change: every row already has one price. Nothing was changed.».
2. Run `ls wp-content/backup-db/ | grep -c sql.gz`. **Must show:** `1`, so the second run took no dump.

### 7. No dump, no write
Not checked on this computer, because it would mean making the dump folder unwritable. A test proves it (see below). On a site where the dump fails, the command ends with «Error: No database dump could be taken, so nothing was changed: …», and the rows stay as they were.

### 8. If you want the old state back
Optional, after items 2–6. Run `ddev exec "gunzip -c wp-content/backup-db/{the file of item 3.2} | wp db import -"`. **Must show:** «Success: Imported from 'STDIN'.», and `ddev wp dovira prices-migrate --dry-run | tail -3` shows «Services to change: 31.» again. `ddev import-db --file=mysql.sql` also gives back the repository's snapshot.

### 9. On dev and the two production sites
Not checkable on this computer. The runs on `dev.dovira.vet`, `dovira.vet` and `kyiv.dovira.vet` are done by the owner after the next deploy from `main`, by `docs/ops/price-list-production-checklist.md`, and their table E is filled there.

## Covered by tests
The check command ran all green: 317 plugin tests, 779 theme tests and 109 browser-script tests.
- A migrated row is shown by today's service page, search and connector with the price it had before, and the rows not shown here are gone (MigratedRowsTest).
- A kept row keeps its title, description and price page, and its «Linked page» and per-city prices stay stored (MigratedRowsTest).
- A second run has nothing left to change (MigratedRowsTest), takes no dump and writes nothing (MigrationTest).
- No dump, no write (MigrationTest).
- A write stores each changed copy's whole list of rows and clears the kept pages and the search's kept list once (MigrationTest).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
