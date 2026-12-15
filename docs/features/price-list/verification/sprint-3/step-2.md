# Verification — price-list, Sprint 3, Step 2: Adding rows, and the connector's instructions

Written by `/do-step` on 2026-12-15; followed on the task branch `price-list/sprint-3-connector-price-rows`, before `/close-step`.

## What you need
- About fifteen minutes on this computer for items 1–5, and about fifteen minutes on `dev.dovira.vet` for item 6.
- A terminal in `/Users/tymofii/Projects/php/dovira`, the local site running in DDEV, and a browser.
- **What the local database holds.** «Ендоскопія» (id 60, Russian copy 1646) has 27 rows in each language. Its first row is «Ларинготрахеобронхоскопія» (Russian «Ларинготрахеобронхоскопия»), and its second is «Езофагогастроскопія». No row is called «Тестовий рядок».
- **Items 3 and 4 change your local database.** Item 3 adds a row and item 4 deletes it again, each after a dump.
- The commands run as a local administrator. `$(ddev wp user list --role=administrator --field=user_login | head -1)` gives one (`EugeneForkun` on this computer).
- **Rows in the commands.** The commands count rows from 0, as Claude does: position 1 is the second place.
- For item 6: claude.ai with the Dovira connector added for `dev.dovira.vet`, signed in as your own user there.
- **`dev.dovira.vet` is far behind.** `origin/dev` still stands at the commit of 2026-11-05. Item 6 needs, in this order:
  1. this branch pushed to `dev`;
  2. `dev`'s dump folder;
  3. `dev` taken through `docs/ops/price-list-production-checklist.md` A–H.

  These are the same as Step 1's items 7–8 on the open list. Pushing to `dev` is your own action.

## What was built
- **Adding a row:** Claude's price tool can now add a row at a chosen place. The row has:
  - a Ukrainian and a Russian title, and a description in each language;
  - a price, or none, in which case the site shows the phone;
  - a price page, or none.
- **Where it goes:** the new row stands before the row that held that place, or last when the place is the end of the list. It appears at the same place on the Ukrainian and the Russian page, with the same price. The Russian row points to the Russian copy of the price page, or to none, with a warning, when the page has no Russian copy.
- **Both languages are required:** when a service's two copies have the same rows, an added row without its Russian title is refused. So is one without its Russian description when the Ukrainian row has a description.
- **When only Ukrainian changes:** if a service has no Russian copy, or its copies differ in rows, only the Ukrainian row is added and the preview says so.
- **Combined requests:** rows added and deleted in one request land where the positions before the request put them.
- **Claude's instructions** now tell it to:
  - find the rows first, or open the service for its whole list;
  - send every row change of one request, even across several services, in a single call;
  - always write a new row's Russian title and description.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **A Russian description is needed only when there is a Ukrainian one.** A new row with no description in either language is fine.
- **A new row and a moved row aimed at the same place:** the moved row comes first and the new row right after it. Several new rows at one place keep the order they were asked in.
- **An add on the Russian page alone is refused,** like a delete or a move there (your answer (a) in Step 1).
- **What the preview shows:** an added row appears with its final place, counted from 0, and its title, price, description and price page, once per language.
- **I changed no data, locally or on dev.** Locally I only previewed. The writes in items 3–4 and everything on `dev.dovira.vet` are yours.

## What I saw myself
- From the terminal as administrator, I previewed adding «Тестовий рядок» at 500 at position 1 of «Ендоскопія», with the Russian «Тестовая строка». The preview showed two lines, Ukrainian and Russian, each at position 1 with price 500, with no warning and a confirmation token. Nothing was written: the list still had 27 rows.
- The same add without the Russian title was refused: «Дія 1: у послуги є російська копія (id 1646) з тими самими рядками — дайте новому рядку title_ru і description_ru.»
- The full check passed with everything green.
- I did not push to `dev` and did not open claude.ai.

## Items

### 1. The branch
1. In the terminal, run `git checkout price-list/sprint-3-connector-price-rows`. **Must show:** `Switched to branch 'price-list/sprint-3-connector-price-rows'` (or `Already on …`).

### 2. The preview of an added row
1. Run:
   ```
   ddev wp --user=$(ddev wp user list --role=administrator --field=user_login | head -1) eval '$res = wp_get_ability( "dovira/change-price-rows" )->execute( [ "actions" => [ [ "service_id" => 60, "action" => "add", "position" => 1, "title" => "Тестовий рядок", "description" => "", "price" => 500, "title_ru" => "Тестовая строка", "description_ru" => "" ] ] ] ); echo wp_json_encode( $res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );'
   ```
   **Must show:**
   - two diff lines `prices.added`: one for 60 (`uk`) with `"title": "Тестовий рядок"`, and one for 1646 (`ru`) with `"title": "Тестовая строка"`. Both have `"position": 1` and `"price": 500`;
   - `"warnings": []`;
   - a `"confirmation"` token.
2. Run the same command with `, "title_ru" => "Тестовая строка", "description_ru" => ""` taken out. **Must show:** the code `dovira_price_row_russian_missing` and «Дія 1: у послуги є російська копія (id 1646) з тими самими рядками — дайте новому рядку title_ru і description_ru.», and no token.

### 3. The row added
1. Run the command of item 2.1 again with `"actions" => [ … ]` followed by `, "confirmation" => "PASTE_TOKEN"` (your token from item 2.1 in place of `PASTE_TOKEN`), within 15 minutes. **Must show:** `"written"` with 60 and 1646, a `"dump"` file name and `"warnings": []`.
2. Open `https://dovira.ddev.site/services/endoscopy/`. **Must show:** 28 rows. The second is «Тестовий рядок» at 500, between «Ларинготрахеобронхоскопія» and «Езофагогастроскопія».
3. Open `https://dovira.ddev.site/ru/services/endoskopiya/`. **Must show:** «Тестовая строка» at 500 as the second row, after «Ларинготрахеобронхоскопия».
4. Open `https://dovira.ddev.site/?s=Тестовий`. **Must show:** «Тестовий рядок» of «Ендоскопія» at 500.

### 4. The row deleted again
1. Run:
   ```
   ddev wp --user=$(ddev wp user list --role=administrator --field=user_login | head -1) eval '$res = wp_get_ability( "dovira/change-price-rows" )->execute( [ "actions" => [ [ "service_id" => 60, "row_index" => 1, "action" => "delete" ] ] ] ); echo wp_json_encode( $res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );'
   ```
   **Must show:** two diff lines `prices[1]` from «Тестовий рядок» (`uk`) and «Тестовая строка» (`ru`), each at 500, to `null`, and a token.
2. Run it again with `, "confirmation" => "PASTE_TOKEN"` added after the actions, as in item 3.1. **Must show:** `"written"` with 60 and 1646.
3. Reload both «Ендоскопія» pages and `https://dovira.ddev.site/?s=Тестовий`. **Must show:** 27 rows again, with «Езофагогастроскопія» second, and no «Тестовий рядок» or «Тестовая строка» anywhere.

### 5. A service without a Russian copy (optional)
Not on this computer's data: every local service with prices has its Russian copy. A test proves that such a service gets the Ukrainian row and a warning «Послуга … не має російської копії — нові рядки додано лише в українську.» (see below).

### 6. Adding and deleting through Claude on dev
Not checkable on this computer: claude.ai reaches only `dev.dovira.vet`. After the push to `dev`, its dump folder and its migration (see «What you need»):
1. In claude.ai, ask «додай в Ендоскопію рядок "Тестовий рядок" за 500 після першого». **Must show:** one preview with the Ukrainian row «Тестовий рядок» and a Russian row Claude has translated, both at 500 and both at the second place, before anything is changed.
2. Answer «так». **Must show:** Claude reports the change and names a dump file.
3. Open «Ендоскопія» on `dev.dovira.vet` in Ukrainian and in Russian. **Must show:** the new row second on both, at 500.
4. Search `Тестовий` on `dev.dovira.vet`. **Must show:** «Тестовий рядок» of «Ендоскопія».
5. Ask «видали "Тестовий рядок"» and agree to the preview. **Must show:** the row gone from both pages and from the search.

## Covered by tests
The check command ran all green: 317 plugin tests, 796 theme tests and 108 browser-script tests.
- An added row stands at its position in both copies, each with its own language's text and the same price (PriceRowActionsTest) — items 2, 3, 6.
- An added row without its Russian texts is refused where the copies are paired (PriceRowActionsTest) — item 2.2.
- A service without a Russian copy, or whose copies differ, gets the Ukrainian row and a warning (PriceRowActionsTest) — item 5.
- Rows added and deleted in one call land where the positions before the call put them (PriceRowActionsTest).
- An added row that names a price page names its Russian copy in the Russian row, or none with a warning (PriceRowActionsTest).
- An add on a Russian copy, beyond the list, without a title or with a zero price is refused (PriceRowActionsTest).
- The tool takes «add» with the Russian texts (WriteAbilityTest), and Claude's instructions say to find the rows first, send one request's changes in one call and give a new row's Russian texts (ServerTest) — item 6.

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
