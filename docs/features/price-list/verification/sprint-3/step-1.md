# Verification — price-list, Sprint 3, Step 1: One tool that changes, deletes and moves rows

Written by `/do-step` on 2026-12-15; followed on the task branch `price-list/sprint-3-connector-price-rows`, before `/close-step`.

## What you need
- About twenty minutes on this computer for items 1–6, and about twenty minutes on `dev.dovira.vet` for items 7–8.
- A terminal in `/Users/tymofii/Projects/php/dovira`, the local site running in DDEV, and a browser.
- **What the local database holds.** «Ендоскопія» (id 60, Russian copy 1646) has 27 rows in each language. Its row 22 is «Стерилізація лапароскопічно кішки» at 4000. Rows 23–27 are «Стерилізація лапароскопічно: 1 категорія – собака до 5 кг» … «5 категорія – собака від 40 кг», at 4000, 5000, 6300, 7500 and 8700. «Репродуктологія та допомога новонародженим» (id 75, Russian copy 1654) has 48 rows in each language, and the local copy has no laparoscopic sterilization rows. The local items therefore delete the five dog rows from «Ендоскопія» and move row 47 of «Репродуктологія», «Кесарів розтин у собаки вагою від 40 до 60 кг при багатоплідній вагітності (понад 5 плодів)» at 10400, to the top.
- **Rows in the commands.** The commands count rows from 0, as Claude does, so row 22 on the page is `row_index` 21.
- **Item 4 changes your local database.** It takes a dump first, and item 6 says how to get the old rows back.
- The commands run as a local administrator. `$(ddev wp user list --role=administrator --field=user_login | head -1)` gives one (`EugeneForkun` on this computer).
- For items 7–8: claude.ai with the Dovira connector added for `dev.dovira.vet`, signed in as your own user there.
- **`dev.dovira.vet` is far behind.** `origin/dev` still stands at the commit of 2026-11-05, before the whole price-list feature. Items 7–8 need, in this order:
  1. this branch pushed to `dev`, which deploys it by itself;
  2. `dev`'s `wp-config.php` with its dump folder, as the open list already says;
  3. `dev` taken through `docs/ops/price-list-production-checklist.md` A–H, so its rows are migrated.

  Pushing to `dev` is your own action, as every deploy is.

## What was built
Claude's tool for prices now takes a whole request at once. One call can:
- change a row's title, description, price or price page;
- delete rows;
- move a row to another place.

The actions can cover rows of several services. Claude shows one preview of all of it, and everything is written after one «так».

- **Positions:** every position means the price lists as they were before the request, whatever order the actions come in.
- **Moving:** a moved row takes the place of the row that stood there before: above it when moving up, below it when moving down.
- **The Russian copy follows:** a deleted or moved row is deleted or moved at the same place in the Russian copy. A price and a price page follow into the Russian row as before. A title or description changes only in the language named.
- **When the copies differ:** if the two copies of a service don't have the same number of rows, only the Ukrainian copy changes and the preview says so.
- **When the whole request is refused:** nothing is written if any action names a row that does not exist, or if two actions can't both hold for one row. Examples: deleting and changing the same row, moving one row twice, moving two rows to one place, giving the same field twice.
- **The old one-row tool is gone:** every place the connector named it now names the new one, «change price rows».

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **A delete or a move on the Russian copy alone is refused,** as a price is (your answer (a) to the plan's question). Claude is told to make it on the Ukrainian copy. Copies that already differ are brought back into line in wp-admin.
- **A row can be changed and moved in one request.** Only deleting a row together with anything else on it counts as a conflict.
- **What the preview shows:**
  - a deleted row appears with its title and price;
  - a moved row appears as its old place and its new place, counted from 0 like the commands.

  The preview lists each language copy separately, so the Russian lines of one service can come after another service's lines.
- **Only the tool's name changed in Claude's instructions and in the other tools' descriptions.** Telling Claude to send a whole request in one call, and to give a new row's Russian texts, is Step 2.
- **I changed no data, locally or on dev.** Locally I only previewed. The write in item 4 and everything on `dev.dovira.vet` are yours.

## What I saw myself
- From the terminal as administrator, I previewed one request: «Ендоскопія» row 22 to 4100, delete its rows 23–27, and move row 47 of «Репродуктологія» to the top. The preview showed:
  - the price change for the Ukrainian and the Russian «Ендоскопія», each «4000 → 4100»;
  - the five dog rows deleted in both languages, each with its title and price;
  - «Репродуктологія» row 46 moved to place 0, in Ukrainian and in Russian.

  It had no warning and came with a confirmation token. Nothing was written: the price stayed at 4000.
- The full check passed with everything green.
- I did not push to `dev` and did not open claude.ai.

## Items

### 1. The branch
1. In the terminal, run `git checkout price-list/sprint-3-connector-price-rows`. **Must show:** `Switched to branch 'price-list/sprint-3-connector-price-rows'` (or `Already on …`).
2. Run `ddev wp --user=$(ddev wp user list --role=administrator --field=user_login | head -1) eval 'echo wp_get_ability( "dovira/update-price-row" ) ? "old tool present" : "old tool gone";'`. **Must show:** `old tool gone` (WordPress may also print a notice that the ability is not found).

### 2. Note the pages before the change
1. Open `https://dovira.ddev.site/services/endoscopy/`. **Must show:** row 22 «Стерилізація лапароскопічно кішки» at 4000, followed by the five rows «Стерилізація лапароскопічно: 1 категорія – собака до 5 кг» … «5 категорія – собака від 40 кг».
2. Open `https://dovira.ddev.site/ru/services/endoskopiya/`. **Must show:** row 22 «Стерилизация лапароскопически кошки» at 4000, followed by the five Russian dog rows.
3. Open `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`. **Must show:** the list starts with «Прийом вузькопрофільного фахівця». Its last two rows are «Кесарів розтин у собаки вагою від 40 до 60 кг при багатоплідній вагітності (понад 5 плодів)» at 10400 and «Допомога при пологах під контролем УЗД (1 година)» at 400.

### 3. One preview of a request over two services
1. Run:
   ```
   ddev wp --user=$(ddev wp user list --role=administrator --field=user_login | head -1) eval '$a = [ [ "service_id" => 60, "row_index" => 21, "action" => "change", "price" => 4100 ] ]; foreach ( range( 22, 26 ) as $r ) { $a[] = [ "service_id" => 60, "row_index" => $r, "action" => "delete" ]; } $a[] = [ "service_id" => 75, "row_index" => 46, "action" => "move", "to" => 0 ]; $res = wp_get_ability( "dovira/change-price-rows" )->execute( [ "actions" => $a ] ); echo wp_json_encode( $res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );'
   ```
   **Must show:**
   - 14 diff lines:
     - `prices[21].price` from 4000 to 4100, for 60 (`uk`) and for 1646 (`ru`);
     - `prices[22]` to `prices[26]` each to `null`, with their titles and prices, for 60 and for 1646;
     - `prices[46].position` from 46 to 0, for 75 and for 1654;
   - `"warnings": []`;
   - a `"confirmation"` token: a long string.
2. Reload `https://dovira.ddev.site/services/endoscopy/`. **Must show:** row 22 still at 4000 and the five dog rows still there: a preview writes nothing.

### 4. The same request written after its preview
1. Copy the `confirmation` token from item 3.1. Run the same command again, with `"actions" => $a` replaced by `"actions" => $a, "confirmation" => "PASTE_TOKEN"` and your token in place of `PASTE_TOKEN`. Do it within 15 minutes of item 3. **Must show:** `"written": [60, 1646, 75, 1654]` in some order, `"dump": "dovira-dovira.ddev.site-2026-…sql.gz"` and `"warnings": []`.
2. Run the same command with the same token once more. **Must show:** the code `dovira_confirmation_invalid`, because a token writes only once.

### 5. The pages, the search and the suggestions after the write
1. Open `https://dovira.ddev.site/services/endoscopy/`. **Must show:** 22 rows. The last is «Стерилізація лапароскопічно кішки» at 4100. No «Стерилізація лапароскопічно: … собака» row is left.
2. Open `https://dovira.ddev.site/ru/services/endoskopiya/`. **Must show:** 22 rows. The last is «Стерилизация лапароскопически кошки» at 4100. No Russian dog row is left.
3. Open `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`. **Must show:** the first row is «Кесарів розтин у собаки вагою від 40 до 60 кг при багатоплідній вагітності (понад 5 плодів)» at 10400, then «Прийом вузькопрофільного фахівця» and the rest in their old order, ending with «Допомога при пологах під контролем УЗД (1 година)».
4. Open `https://dovira.ddev.site/ru/services/reproduktologiya-i-pomoshh-novorozhdennym/`. **Must show:** «Кесарево сечение у собаки весом от 40 до 60 кг при многоплодной беременности (более 5 плодов)» first, then «Приём узкопрофильного специалиста».
5. Open `https://dovira.ddev.site/?s=лапароскопічно`. **Must show:** «Стерилізація лапароскопічно кішки» at 4100, and no «… категорія – собака …» row.
6. On any page, type `лапароскопічно` into the header search and wait for the suggestions. **Must show:** «Стерилізація лапароскопічно кішки» with 4100, and no dog row.

### 6. A refused request, and the old rows back
1. Run:
   ```
   ddev wp --user=$(ddev wp user list --role=administrator --field=user_login | head -1) eval '$res = wp_get_ability( "dovira/change-price-rows" )->execute( [ "actions" => [ [ "service_id" => 60, "row_index" => 0, "action" => "delete" ], [ "service_id" => 60, "row_index" => 0, "action" => "change", "price" => 1 ] ] ] ); echo $res->get_error_code(), " — ", $res->get_error_message();'
   ```
   **Must show:** `dovira_price_actions_conflict — Дія 2: рядок 0 послуги 60 уже має дію, з якою ця не може виконатися разом …`, and no token.
2. Run the same command with the second action replaced by `[ "service_id" => 1646, "row_index" => 0, "action" => "delete" ]`, a delete on the Russian copy. **Must show:** `dovira_price_row_order_in_source — Дія 2: рядки видаляють і переставляють в українській копії послуги — російська повторює її сама.`, and no token.
3. To get the old rows back, run `ddev exec "gunzip -c wp-content/backup-db/{the dump of item 4.1} | wp db import -"`. **Must show:** «Success: Imported from 'STDIN'.», and `https://dovira.ddev.site/services/endoscopy/` with 27 rows and row 22 at 4000 again.

### 7. The owner's request through Claude on dev
Not checkable on this computer: claude.ai reaches only `dev.dovira.vet`. After the push to `dev`, its dump folder and its migration (see «What you need»):
1. In claude.ai, send in one message: «Стерилізація лапароскопічно кішки — в Ендоскопії 4000; з Репродуктології видали п'ять рядків "Стерилізація лапароскопічно: 1–5 категорія, собака" і "Стерилізація лапароскопічно кішки"». **Must show:** one preview, before anything is changed. It names the price of «Ендоскопія» (or says it is already 4000) and the six rows of «Репродуктологія та допомога новонародженим», in Ukrainian and in Russian.
2. Answer «так». **Must show:** Claude reports the change and names a dump file.
3. Open «Ендоскопія» on `dev.dovira.vet` in Ukrainian and in Russian. **Must show:** «Стерилізація лапароскопічно кішки» at 4000 on both.
4. Open «Репродуктологія та допомога новонародженим» on `dev.dovira.vet` in Ukrainian and in Russian. **Must show:** six rows fewer on each, none of them a laparoscopic sterilization.
5. Search `лапароскопічно` on `dev.dovira.vet`, on the results page and in the header suggestions. **Must show:** no row of «Репродуктологія» among the found rows.

### 8. A row moved through Claude on dev
1. Ask Claude «постав рядок "Стерилізація лапароскопічно кішки" в Ендоскопії першим». **Must show:** a preview that moves it to place 0 in both languages.
2. Agree, then open «Ендоскопія» in Ukrainian and in Russian. **Must show:** the row is first on both pages.
3. Ask Claude to put it back where it was, and agree. **Must show:** the old order on both pages.

## Covered by tests
The check command ran all green: 317 plugin tests, 786 theme tests and 108 browser-script tests.
- Positions mean the lists before the call, whatever the order of the actions (PriceRowActionsTest) — items 3, 4, 7.
- A deleted row is gone from both copies, and the rows after it keep their order (PriceRowActionsTest) — items 5, 7.
- A moved row stands at its new position in both copies (PriceRowActionsTest) — items 5, 8.
- Where the copies differ in rows, only the Ukrainian copy changes and the preview warns (PriceRowActionsTest).
- A missing row or two actions in conflict refuse the whole call, as does a price, a page, a delete or a move on a Russian copy (PriceRowActionsTest) — item 6.
- A price follows into the Russian row, and a text changes only the copy named (PriceRowActionsTest).
- Actions on two services are written after one preview, one confirmation and one dump (WriteAbilityTest) — item 4.
- The tool list has «change price rows» in place of the old tool, and Claude's instructions name it (ServerTest) — item 1.

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
