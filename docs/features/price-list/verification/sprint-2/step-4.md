# Verification — price-list, Sprint 2, Step 4: The translate commands, and the old fields leave the admin

Written by `/do-step` on 2026-12-15; followed on the task branch `price-list/sprint-2-one-price-code`, before `/close-step`.

## What you need
- About twenty minutes.
- A terminal in `/Users/tymofii/Projects/php/dovira`, the local site running in DDEV, a private browser window, and your wp-admin sign-in.
- The local rows are migrated: `ddev wp dovira prices-migrate --dry-run` says «Nothing left to change». Every service has its Russian copy: 37 services in each language. No database change is waiting.
- Item 6 adds a test row to a service and removes it again.

## What was built
- **In wp-admin**, a service's price row has four fields: «Title», «Description», «Price» and «Price page». «Price» is always shown. «Prices by city:», «Linked page», «Cities» and «Is price general?» are gone. The service's cover shows as a small thumbnail above the rows.
- **On the site**, nothing changes: every page, the search and the suggestions show the same rows and prices.
- **The migration command** still reads the old values stored in the database, because it gives itself the old fields back for its own run. A row stored without them, by the connector or by wp-admin from now on, counts as already migrated: it keeps its price and is not deleted.
- **The translation commands** give a Russian copy the source's rows, with:
  - their translated titles;
  - the source's prices;
  - the Russian copies of their price pages;
  - none of the old per-city values.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **Rows saved without the old values count as migrated.** You approved this with the plan. The sprint did not name it, but without it the migration's run after the second deploy would delete those rows.
- **The «Price page» column kept its width** in the admin table, and nothing else about the row's look was changed.
- **Saving a row in wp-admin** is WordPress's own work, which the project does not test. Item 6 checks it by hand.
- **I did not run the translation command's dry run.** It calls the paid translation service, so item 7 is yours. Every service here already has its Russian copy, so it should skip them all without translating anything.

## What I saw myself
- After the change, the `prices` field group has the sub-fields `title`, `description`, `price` and `price_page`.
- `ddev wp dovira prices-migrate --dry-run` still ended with «Linked-page links lost: 2.», «Services whose copies differ in rows: none.» and «Success: Nothing left to change: every row already has one price. Nothing was changed.». It still reads the old stored links though the field is gone.
- From the terminal, `…/services/reproductive-medicine-and-newborn-care/` showed 48 rows, `?s=стерилізація` showed 12 rows, and the price page `…/services/endoscopy/sterilization-of-a-cat-in-kharkiv/` answered normally.
- I did not open wp-admin and did not run the translation command.

## Items

### 1. The branch
1. In the terminal, run `git checkout price-list/sprint-2-one-price-code`. **Must show:** `Switched to branch 'price-list/sprint-2-one-price-code'` (or `Already on …`).

### 2. A price row in wp-admin
1. Sign in at `https://dovira.ddev.site/wp-admin/` and open Services → «Репродуктологія та допомога новонародженим». **Must show:** the cover image as a small thumbnail, not full width.
2. Look at the «Prices» table. **Must show:** four columns, «Title», «Description», «Price» and «Price page». There is no «Prices by city:», «Linked page», «Cities» or «Is price general?».
3. Look at row 1, «Прийом вузькопрофільного фахівця». **Must show:** «Price» 500.

### 3. Saving keeps every row
1. Without changing anything, press «Оновити». **Must show:** the service saved, still with 48 rows.
2. Open `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/` in a private window. **Must show:** the same 48 rows and prices as before. Row 1 is at 500, row 7 shows «Дізнатись ціну:» and the phone, and row 13 «Кастрація кішки / тхора» is at 3000.

### 4. The search, the suggestions and a price page as before
1. Search for `стерилізація`. **Must show:** 12 rows under «Ціни:», starting with «Стерилізація лапароскопічно кішки» 4000.
2. Type `штучне запліднення` into the header's search field. **Must show:** «Штучне запліднення» at 1500.
3. Open `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/`. **Must show:** «4000 грн».

### 5. The migration still reads the old values
1. Run `ddev wp dovira prices-migrate --dry-run | tail -4`. **Must show:** «Linked-page links lost: 2.», «Services whose copies differ in rows: none.» and «Success: Nothing left to change: every row already has one price. Nothing was changed.».

### 6. A row added in wp-admin
1. On «Репродуктологія та допомога новонародженим» in wp-admin, add a row at the end: «Title» `Тестовий рядок`, «Price» `123`. Press «Оновити». **Must show:** the service saved with 49 rows, the last «Тестовий рядок» at 123.
2. Open the service page in a private window. **Must show:** «Тестовий рядок» at 123 at the end of the list.
3. Run `ddev wp dovira prices-migrate --dry-run | tail -2`. **Must show:** «Success: Nothing left to change: …». The new row, stored without the old values, is not listed for deletion.
4. Remove «Тестовий рядок» in wp-admin and press «Оновити». **Must show:** 48 rows again.

### 7. The translation command runs as before
1. Run `ddev wp dovira translate --post-type=service --dry-run`. **Must show:** one line «[n/37] Skipped (translation #… exists): …» per service, then the table of results with every status `skipped`, and no error. The translation key is set in the theme's `.env` on this computer, and nothing is sent to the translation service, because every service is skipped.

## Covered by tests
The check command ran all green: 317 plugin tests, 774 theme tests and 108 browser-script tests.
- A translated service has the source's rows, in its order, with its prices and the Russian copies of its price pages, and none of the old values (PostCopierTest).
- The migration reads a stored row's old values after the fields left wp-admin, and only during its own run (LegacyFieldsTest, MigrationTest).
- A row stored without the old values is kept with its price and has nothing left to change (LegacyFieldsTest, ServicePlanTest).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
