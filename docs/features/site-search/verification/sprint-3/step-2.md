# Verification — site-search, Sprint 3, Step 2: A row links to its price page

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-3-price-pages`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- Your own administrator account of the local site. You type its password yourself.
- Two browser windows: an ordinary one signed in to wp-admin, and a private one as a visitor.
- A terminal.
- The mockups, opened by double click, in `docs/features/site-search/design/site-search-v1/`: `SearchResults--found--desktop.html`, `SearchResults--found--mobile.html`, `Service--row-highlighted.html`.
- About fifteen minutes.
- This computer holds the published page «Перевірка ціни» under «Ендоскопія», named by row 22 «Стерилізація лапароскопічно кішки». The booking forms are chosen.
- This computer lacks the Russian copy of that page. Item 3 makes it. The Ukrainian texts of several labels are also missing, so they stand in English here.
- The front-end files are built. Nothing has to be installed.

## What was built
- A price row that names a price page shows a link «{the page's title} →» under its text, in the service's price list and in the search results.
- The search finds a price page by its title, in Ukrainian or Russian, and shows the rows that name it. The page itself is never a result of its own.
- On a Russian page the link leads to the page the Russian row names.
- A row whose page is not published, is no longer on the template or is in the other language shows no link.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The link's text is the page's own title; the mockup shortens it.
- A row with an ordinary «Linked page» and a price page shows both links, the price page's second.
- The words of one search are all looked for either in the row's name or in the page's title. A search with one word from each finds nothing by them.
- The highlighted row of `Service--row-highlighted.html` belongs to Sprint 4; here only its link is built.
- A page on the template made without a parent service is not shown as a tile in the results.
- The service's own filter looks in the rows' names and descriptions as before, not in the pages' titles.

## What I saw myself
- In a browser, at desktop width: the link in the results of «лапароскопічно кішки» and in the price list of «Ендоскопія». At 390 points: the results of «перевірка» with the row, the link and the button, without a sideways scroll.
- «перевірка» lists one price row and the page «План навчання»; the number given to the statistics is 2.
- «стерилізація» still lists 18 rows, and «стерилизация» on the Russian site 18.
- I did not see a Russian link, because the Russian page does not exist here. I saved nothing in wp-admin and did not press the link.

## Items

### 1. The link
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-3-price-pages`.
2. In the private window open `https://dovira.ddev.site/services/endoscopy/` and find «Стерилізація лапароскопічно кішки». **Must show:** the pink link «Перевірка ціни →» under its description, as the link on `Service--row-highlighted.html`; no such link in the other 26 rows.
3. Press it. **Must show:** the page «Перевірка ціни» with «3500 UAH».
4. Open `https://dovira.ddev.site/?s=стерилізація`. **Must show:** 18 rows; the one of «Ендоскопія» named «Стерилізація лапароскопічно кішки» has the link, as on `SearchResults--found--desktop.html`; the others have none.
5. Use the browser's phone view (390 wide). **Must show:** the row as on `SearchResults--found--mobile.html`; nothing needs a sideways scroll.

### 2. Found by the page's title
1. Search `https://dovira.ddev.site/?s=перевірка`. **Must show:** under «Prices» one row, «Стерилізація лапароскопічно кішки», with the link; no tile and no row named «Перевірка ціни»; under «Pages found» «План навчання».
2. In `https://dovira.ddev.site/wp-admin/post.php?post=60&action=edit` choose «Перевірка ціни» in row 23 too and save. Search `перевірка` again. **Must show:** two rows with the link.
3. Remove the page from row 23 and save. **Must show:** one row again.

### 3. Russian
1. Open `https://dovira.ddev.site/wp-admin/edit.php?post_type=service&lang=uk` and press + in the Russian column of «Перевірка ціни». Title `Проверка цены`, «Предок» «Эндоскопия», «Шаблон» «Сторінка ціни»; publish. **Must show:** the page published.
2. In the private window open `https://dovira.ddev.site/ru/services/endoskopiya/`. **Must show:** no link in any row, because no Russian row names the page yet.
3. Open `https://dovira.ddev.site/wp-admin/post.php?post=1646&action=edit`, row 22 «Стерилизация лапароскопически кошки». **Must show:** in the drop-down «Вибрати» only «Проверка цены». Choose it and save.
4. Reload the Russian service. **Must show:** «Проверка цены →» in that row; pressed, it opens the Russian page with «3500», the address «ул. Клочковская, 191 Д» and «Ветклиника круглосуточно».
5. Open `https://dovira.ddev.site/ru/?s=проверка`. **Must show:** that row with the Russian link. Then `https://dovira.ddev.site/?s=проверка`. **Must show:** the Ukrainian row with the Ukrainian link.

### 4. No link where there is nothing to open
1. In the editor of «Перевірка ціни» switch the page to a draft. In the private window reload `https://dovira.ddev.site/services/endoscopy/` and `https://dovira.ddev.site/?s=перевірка`. **Must show:** no link in the row, and no price row found.
2. Publish the page again. **Must show:** the link back.

## Covered by tests
The check command is green on this branch (317 plugin tests, 522 theme tests, 62 JavaScript tests).
- Items 1 and 4: the link and when there is none (`test_a_row_links_to_the_page_in_its_language`, `test_a_row_links_to_nothing_else`).
- Item 2: found by the page's title, only in this city (`test_a_price_page_is_found_by_its_title_through_the_rows_that_name_it`), the words never split (`test_a_query_is_not_split_between_the_row_and_its_page`).
- Item 3: the page the row's own copy names (`test_a_row_links_to_the_page_its_own_copy_names`).

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
