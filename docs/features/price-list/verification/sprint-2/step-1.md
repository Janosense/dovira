# Verification — price-list, Sprint 2, Step 1: The row's one price and the service page

Written by `/do-step` on 2026-12-15; followed on the task branch `price-list/sprint-2-one-price-code`, before `/close-step`.

## What you need
- About twenty minutes.
- A terminal in `/Users/tymofii/Projects/php/dovira`, and a private browser window, which keeps no page from before.
- The local site running in DDEV (`https://dovira.ddev.site`), and your wp-admin sign-in for item 6.
- **The local database is not migrated.** Its rows are still stored per city: `ddev wp dovira prices-migrate --dry-run` says «Services to change: 31.». The service page now reads only a row's one price, so item 2 runs the migration first. That deletes 26 rows per language that this site does not show, after a dump, as in Sprint 1. Until it runs, the service pages show the phone on most rows.
- Contact forms for «Записатись» are set in the local «Settings» → «Booking», so every row has the button.

## What was built
A service page shows one price list without the city tab above it. It lists every row of the service in its order. Each row shows its one price, or «Дізнатись ціну:» with the city's phone when it has none. Each row also keeps:
- its link to its price page, which also reads «Детальніше»;
- «Записатись»;
- its place for the search's links.

The «Детальніше» that led to a row's «Linked page» is gone. The list's filter narrows the one list. The search statistics count the rows the filter left in it. The search, the suggestions, the price page and wp-admin are unchanged: the price fields in wp-admin come out in a later step.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **Two kinds of «Детальніше».** The sprint says «no «Детальніше»», but a row's link to its price page also reads «Детальніше». Only the «Детальніше» of a «Linked page» is gone, and a row's price-page link stays. On «Ендоскопія», row 22 «Стерилізація лапароскопічно кішки» keeps it.
- **The loading spinner is gone.** It showed briefly while a city tab switched, and went with the tabs.
- **Sprint 2 was re-planned before this step.** The old fields stay in wp-admin until Step 4, after every part of the site reads the one price. The re-planned sprint and its decision are the first commit of this branch.

## What I saw myself
- Before any migration, in the terminal, `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`, its Russian page and `https://dovira.ddev.site/services/endoscopy/` each showed one price list and no city tab. They showed no «Linked page» «Детальніше», and every row had its address. «Репродуктологія» showed 53 rows, 42 of them with the phone, because the rows are not migrated yet.
- From the not-yet-migrated rows, I worked out what the migration leaves: «Репродуктологія та допомога новонародженим» 48 rows in each language, only row 7 without a price; «Ендоскопія» 27 rows, all priced.
- The header suggestions for «штучне запліднення» offer «Штучне запліднення» of «Репродуктологія та допомога новонародженим» at 1500, opening `…/reproductive-medicine-and-newborn-care/#price-kharkiv-5`.
- I did not run the migration, and I opened no page in a browser.

## Items

### 1. The branch
1. In the terminal, run `git checkout price-list/sprint-2-one-price-code`. **Must show:** `Switched to branch 'price-list/sprint-2-one-price-code'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. The local rows migrated
1. Run `ddev wp dovira prices-migrate | tail -3`. **Must show:** «Database dump: dovira-dovira.ddev.site-2026-…-….sql.gz» and «Success: Written: 62 copies of 31 services.». If it says «Nothing left to change», the rows were already migrated; go on.
2. Run `ddev wp dovira prices-migrate --dry-run | tail -1`. **Must show:** «Success: Nothing left to change: every row already has one price. Nothing was changed.».

### 3. One list on the service page
1. In a private window, open `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`. **Must show:** under «Послуги та вартість» one list and no «Харків» tab above it.
2. Count the rows of the list. **Must show:** 48 rows. Row 1 is «Прийом вузькопрофільного фахівця» at «500 грн», row 5 is «Штучне запліднення» at «1500 грн», and row 13 is «Кастрація кішки / тхора» at «3000 грн». These are the same rows and prices as in Sprint 1's check.
3. Look at row 7. **Must show:** no amount but «Дізнатись ціну:» with the city's phone.
4. Look at row 13, «Кастрація кішки / тхора». **Must show:** no «Детальніше» link: it was its «Linked page».
5. Look at the right of any row. **Must show:** «Записатись». Press it on row 1. **Must show:** the booking dialog naming «Прийом вузькопрофільного фахівця» and 500.
6. Open `https://dovira.ddev.site/ru/services/reproduktologiya-i-pomoshh-novorozhdennym/`. **Must show:** one list, no «Харьков» tab, 48 rows. Row 1 is «Приём узкопрофильного специалиста» at 500, row 7 shows the phone, and row 13 «Кастрация кошки / хорька» has no «Подробнее».
7. Open `https://dovira.ddev.site/services/endoscopy/` and find row 22, «Стерилізація лапароскопічно кішки». **Must show:** its price, 4000, and its «Детальніше», which opens the price page «Стерилізація кішки в Харкові».

### 4. The list's filter
1. Back on `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`, type `стерил` into the field «Пошук по послугах:» above the list. **Must show:** the list narrowed to the rows about sterilisation, each with its price, and «Скинути» active.
2. Press «Скинути». **Must show:** all 48 rows again.
3. Type `зззз`. **Must show:** no row of the list, and the box of what other services have (or nothing, if no other service has it).

### 5. A suggestion opens the list at its row
1. Type `штучне запліднення` into the search field of the header. **Must show:** in the suggestions, «Штучне запліднення» of «Репродуктологія та допомога новонародженим» at 1500.
2. Choose it. **Must show:** the service page opens at row 5, «Штучне запліднення», marked, and the address ends with `#price-kharkiv-5`.
3. Type `стерил` into the list's filter, then choose the same suggestion again from the header. **Must show:** the filter clears and the page shows row 5, marked.

### 6. The search, the price page and wp-admin as before
1. Search for `стерилізація` in the header and press Enter. **Must show:** 12 rows under «Ціни:», starting with «Стерилізація лапароскопічно кішки» 4000. These are the same rows and prices as in Sprint 1's check.
2. Open `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/`. **Must show:** «4000 грн».
3. In wp-admin, open Services → «Репродуктологія та допомога новонародженим». **Must show:** the price rows with the same fields as before this step: «Title», «Description», «Prices by city:», «Price», «Linked page», «Price page», «Cities», «Is price general?».

### 7. The statistics count of the filter
Not checkable without reading the statistics table. After item 4.1, run `ddev mysql -e "SELECT query_text, results FROM wp_dovira_search_queries ORDER BY id DESC LIMIT 1"`. **Must show:** `стерил` with the number of rows item 4.1 left.

## Covered by tests
The check command ran all green: 317 plugin tests, 785 theme tests and 109 browser-script tests.
- A row with a price above zero shows it; a row whose price is empty, zero or not a number shows none and the phone (RowPriceTest).
- A row's place on the service page is the one a suggested or found row opens (PriceRowAddressTest).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
