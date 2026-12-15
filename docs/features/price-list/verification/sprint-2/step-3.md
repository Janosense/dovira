# Verification — price-list, Sprint 2, Step 3: The connector reads and writes the plain row

Written by `/do-step` on 2026-12-15; followed on the task branch `price-list/sprint-2-one-price-code`, before `/close-step`.

## What you need
- About ten minutes on this computer for items 1–3, and about thirty minutes on `dev.dovira.vet` for items 4–6.
- A terminal in `/Users/tymofii/Projects/php/dovira` and the local site running in DDEV. Its rows are already migrated: `ddev wp dovira prices-migrate --dry-run` says «Nothing left to change».
- For items 4–6: claude.ai with the Dovira connector added for `dev.dovira.vet`, signed in as your own user there.
- **`dev.dovira.vet` is far behind.** `origin/dev` still stands at the commit of 2026-11-05, before the whole price-list feature. Items 4–6 need, in this order:
  1. this branch pushed to `dev`, which deploys it by itself;
  2. `dev`'s `wp-config.php` with its dump folder, as the open list already says;
  3. `dev` taken through `docs/ops/price-list-production-checklist.md` A–D, so its rows are migrated.

  Pushing to `dev` is your own action, as every deploy is.

## What was built
The connector Claude uses now knows a price row as title, description, price and price page:
- **Reading:** «find price rows» and «get post» give each row's one price, or none when the site shows the phone. «Find price rows» no longer says whether a row is priced per city.
- **The field description** Claude reads shows the same four fields, with price described as the row's one price.
- **Changing a price** writes the row's one price. A price changed in the Ukrainian copy still follows into the Russian row at the same position.
- **Creating a service** stores its rows exactly as given: title, description, a price or none, and a price page only when it is a Ukrainian price page. A «Linked page» is refused.
- **A Russian copy** still gets the source's rows with the source's prices.
- **Cleaned up:** the connector's old «price in this city» rule is gone, and the tools' descriptions no longer mention a city's price or a linked page.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **The instructions to Claude are unchanged.** They never mentioned a city's price or a «Linked page». The «get post» tool's description did, and it was reworded.
- **A row created with an unknown field is refused,** «Linked page» included, rather than having the field dropped silently.
- **I did not change any data, locally or on dev.** Locally I only read and previewed. The write, the creation and every step on `dev.dovira.vet` are yours.
- **A risk for Step 4.** Rows created through the connector from now on carry no city tick. The migration command reads that as «this site does not show the row», so its planned re-run after the second deploy would delete them. Rows saved in wp-admin after Step 4 would go the same way. This is put on the open list at the close, for Step 4's plan to handle.

## What I saw myself
- As an administrator from the terminal, «find price rows» for «Стерилізація лапароскопічно кішки» returned one row of «Ендоскопія», row 22, with price 4000, its price page «Стерилізація кішки в Харкові», and no «per city» flag.
- «Get post» for «Ендоскопія» gave rows 21 and 22 with only title, description, price (1000 and 4000) and price page.
- A preview of «update price row» on that row with 4100 showed two lines, Ukrainian «Ендоскопія» and Russian copy 1646, each «from 4000 to 4100», with no warning. No price was written.
- I did not push to `dev` and did not open claude.ai.

## Items

### 1. The branch
1. In the terminal, run `git checkout price-list/sprint-2-one-price-code`. **Must show:** `Switched to branch 'price-list/sprint-2-one-price-code'` (or `Already on …`).

### 2. The connector's read and preview, locally
1. Run `ddev wp --user=$(ddev wp user list --role=administrator --field=user_login | head -1) eval 'echo wp_json_encode( wp_get_ability( "dovira/find-price-rows" )->execute( [ "text" => "Стерилізація лапароскопічно кішки" ] ), JSON_UNESCAPED_UNICODE );'`. **Must show:** one item of «Ендоскопія» with `"row_index":21`, `"price":4000`, `"price_page":{"id":1823,"title":"Стерилізація кішки в Харкові"}`, and no `per_city`.
2. Run `ddev wp --user=$(ddev wp user list --role=administrator --field=user_login | head -1) eval 'echo wp_json_encode( wp_get_ability( "dovira/update-price-row" )->execute( [ "service_id" => 60, "row_index" => 21, "price" => 4100 ] ), JSON_UNESCAPED_UNICODE );'`. **Must show:** a preview with two lines, `prices[21].price` from 4000 to 4100 for `uk` and for `ru`, and a confirmation token. No price is written, because no confirmation was sent.

### 3. The site is unchanged
1. Open `https://dovira.ddev.site/services/endoscopy/`. **Must show:** row 22 «Стерилізація лапароскопічно кішки» still at 4000.

### 4. A price asked through Claude on dev
Not checkable on this computer: claude.ai reaches only `dev.dovira.vet`. After the push to `dev`, its dump folder and its migration (see «What you need»):
1. In claude.ai, ask «яка ціна на "Стерилізація лапароскопічно кішки"?». **Must show:** the answer names the row of «Ендоскопія» with the same price as `https://dev.dovira.vet/services/endoscopy/sterilization-of-a-cat-in-kharkiv/` shows, and says nothing about a price per city.

### 5. A price changed through Claude on dev
1. Ask «зміни її на 4100». **Must show:** a preview naming the Ukrainian and the Russian row, each from the old price to 4100, before anything is changed.
2. Answer «так». **Must show:** Claude reports the change and names a dump file.
3. Open the Ukrainian and the Russian «Ендоскопія» page on `dev.dovira.vet`. **Must show:** row 22 at 4100 on both.
4. Ask «поверни 4000» and agree. **Must show:** 4000 again on both pages.

### 6. A service created with two price rows on dev
1. Ask Claude to create a draft service «Тестова послуга» with the cover of «Ендоскопія» and two price rows, «Тест 1» for 100 and «Тест 2» without a price. **Must show:** a preview listing both rows, «Тест 1» with 100 and «Тест 2» without a price, and nothing about a city or a linked page.
2. Agree, then open the draft's preview from wp-admin. **Must show:** one list with «Тест 1» at 100 and «Тест 2» with «Дізнатись ціну:» and the phone.
3. Move the draft to the trash through wp-admin.

## Covered by tests
The check command ran all green: 317 plugin tests, 770 theme tests and 108 browser-script tests.
- A found row is returned with its price or none (PriceRowsTest).
- A price changed in the Ukrainian copy is the row's price and follows into the Russian row of the same position (PriceRowsTest).
- A service read through the connector shows each row's one price and no old field (PostReaderTest), and a price row is described as title, description, price and price page (SchemaTest).
- A new service's rows are stored as given, each with one price or none; a «Linked page», a bad price or a page that is no price page is refused (PostWriterTest).
- A Russian copy gets the source's rows with the source's prices (TranslatorTest).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
