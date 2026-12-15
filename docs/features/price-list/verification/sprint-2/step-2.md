# Verification — price-list, Sprint 2, Step 2: The search and the price page

Written by `/do-step` on 2026-12-15; followed on the task branch `price-list/sprint-2-one-price-code`, before `/close-step`.

## What you need
- About twenty minutes.
- A terminal in `/Users/tymofii/Projects/php/dovira`, and a private browser window, which keeps no page from before.
- The local site running in DDEV (`https://dovira.ddev.site`).
- **The local database is not migrated again.** Its rows are stored per city: `ddev wp dovira prices-migrate --dry-run` says «Services to change: 31.». The search now reads only a row's one price and lists every row, so item 2 runs the migration first, as in the previous step. Until it runs, the search lists rows this site does not show and the wrong prices. For example, «Стерилізація суки: 1 категорія – собаки вагою до 5 кг» shows 3500, an old value, instead of 4200.
- Contact forms for «Записатись» are set in the local «Settings» → «Booking».

## What was built
These now take a row's one price, and the city's phone where a row has none:
- the results page;
- the header suggestions;
- the box of what other services have under a price list's filter;
- the price page.

They list every row of a published service, whatever the old ticked cities say. On the results page, the «Детальніше» of a «Linked page» is gone. The search's kept list of price rows was saved under a new name, so a list kept by the old code is never read again. Opening a found row opens it in the service's one list, clearing its filter if the filter hides the row, with no city tab to open.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **Two kinds of «Детальніше» on the results page.** The sprint says «none with «Детальніше»». As on the service page, a row's link to its price page also reads «Детальніше» and stays. Only the «Linked page» one is gone. «Стерилізація лапароскопічно кішки» keeps its «Детальніше» to its price page.
- **The found-row script was changed too.** It no longer looks for a city tab to open. The sprint did not name it; you approved it with this step's plan.
- **The Russian page shows the Ukrainian row's price.** In a service whose Ukrainian and Russian copies have as many rows, a row on a Russian page shows the price of the Ukrainian row at the same position, as before.

## What I saw myself
- Before the migration, from the terminal, `https://dovira.ddev.site/?s=стерилізація` answered without an error. Because the rows are not migrated, it listed 16 rows: the 12 of Sprint 1's check plus the four «Стерилізація суки … до 10 кг» to «… від 40 кг» rows this site does not show. Those four show the phone.
- The price page `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/` showed 4000 and «Записатись» naming 4000.
- The other-services answer for «кастрація кішки» outside «Ендоскопія» offered «Кастрація кішки / тхора» of «Репродуктологія та допомога новонародженим», row 13. Before the migration it has no price; after it, the row's price is 3000.
- I did not run the migration, and I opened no page in a browser.

## Items

### 1. The branch
1. In the terminal, run `git checkout price-list/sprint-2-one-price-code`. **Must show:** `Switched to branch 'price-list/sprint-2-one-price-code'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. The local rows migrated
1. Run `ddev wp dovira prices-migrate | tail -3`. **Must show:** «Database dump: dovira-dovira.ddev.site-2026-…-….sql.gz» and «Success: Written: 62 copies of 31 services.». If it says «Nothing left to change», the rows were already migrated; go on.
2. Run `ddev wp dovira prices-migrate --dry-run | tail -1`. **Must show:** «Success: Nothing left to change: every row already has one price. Nothing was changed.».

### 3. The results page
1. In a private window, open `https://dovira.ddev.site/?s=стерилізація`. **Must show:** under «Ціни:» the same 12 rows and prices as in Sprint 1's check:
   - «Стерилізація лапароскопічно кішки» 4000;
   - «Стерилізація лапароскопічно: 1 категорія – собака до 5 кг» 4000;
   - «…2 категорія – собака від 5 до 10 кг» 5000;
   - «…3 категорія – собака від 10 до 25кг» 6300;
   - «…4 категорія – собака від 25 до 40 кг» 7500;
   - «…5 категорія – собака від 40 кг» 8700;
   - then the six «Стерилізація суки» rows from «1 категорія – собаки вагою до 5 кг» to «6 категорія – собаки вагою від 40 до 60 кг», each with its price.

   No «Стерилізація суки … до 10 кг» row is listed.
2. Look at each row. **Must show:** «Записатись» on every row, and «Детальніше» only on a row that has a price page, such as «Стерилізація лапароскопічно кішки».
3. Press «Записатись» on «Стерилізація лапароскопічно кішки». **Must show:** the booking dialog naming «Стерилізація лапароскопічно кішки» and 4000.

### 4. The header suggestions
1. Type `штучне запліднення` into the header's search field. **Must show:** «Штучне запліднення» of «Репродуктологія та допомога новонародженим» at 1500.
2. Choose it. **Must show:** the service page opened at row 5, marked, with no city tab and the address ending `#price-kharkiv-5`.
3. Type `стерил` into that list's filter field, then choose the same suggestion from the header again. **Must show:** the filter cleared and row 5 shown and marked.
4. Type `кастрація кішки` into the header's search field. **Must show:** «Кастрація кішки / тхора» of «Репродуктологія та допомога новонародженим» at 3000.

### 5. The two filters
1. Open `https://dovira.ddev.site/services/` and type `ендо` into the search field above the services. **Must show:** the services list narrowed to «Ендоскопія», as before.
2. Open `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`, type `кесарів` into «Пошук по послугах:», then press «Скинути». **Must show:** the list narrowed while typed, all 48 rows after «Скинути», and row 7 with «Дізнатись ціну:» and the phone in place of an amount.
3. Open `https://dovira.ddev.site/services/endoscopy/` and type `кастрація кішки` into «Пошук по послугах:». **Must show:** no row of «Ендоскопія», and below it the box of what other services have, offering «Кастрація кішки / тхора» of «Репродуктологія та допомога новонародженим» at 3000. Choosing it opens that service at row 13.

### 6. The price page
1. Open `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/`. **Must show:** «Стерилізація кішки в Харкові» with «4000 грн» and both clinic addresses, «вул. Клочківська, 191 Д» and «просп. Перемоги 53-А», each with its schedule and phone.
2. Press «Записатись» on it. **Must show:** the booking dialog naming «Стерилізація лапароскопічно кішки» and 4000.

### 7. The Russian pages
1. Open `https://dovira.ddev.site/ru/?s=стерилизация`. **Must show:** the same 12 rows in Russian, with the same prices as item 3.1.

### 8. A kept list made by the old code
Not checkable by hand: the old code's kept list is gone once any page changes. A test proves it (see below).

## Covered by tests
The check command ran all green: 317 plugin tests, 786 theme tests and 108 browser-script tests.
- A found row shows its price, and without one the city's phone (PriceSearchTest).
- Every row of a published service is found and suggested, whatever was stored for its cities (PriceSearchTest, SuggestionsTest).
- A price page shows the lowest price of the rows that name it, every one of them (PricePageTest).
- A kept list made by the older code is made anew (PriceRowsTest).
- A found row opens in the one list, the filter cleared when it hides the row (price-row-logic.test.js).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
