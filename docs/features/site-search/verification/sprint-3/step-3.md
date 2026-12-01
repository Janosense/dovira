# Verification — site-search, Sprint 3, Step 3: Price pages through the connector

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-3-price-pages`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira`, a terminal, and the right to push to the `dev` branch on GitHub.
- The connector `Dovira dev (editor)` or `Dovira dev (admin)` in claude.ai. Use one of them for all items, and allow the tool calls when claude.ai asks.
- An administrator account of `https://dev.dovira.vet/wp-admin/`. You type its password yourself.
- A private browser window as a visitor.
- About forty minutes, with the deploy.
- The branch `dev` on GitHub last moved on 2026-11-05 (commit `72ba53e0`). Pushing this branch there adds 94 commits: the rest of the connector, the search and its booking window, and updated plugins (among them Polylang and Yoast). If you brought newer files to dev in another way, they are overwritten by the same or newer ones.
- Before the push, dev's `wp-config.php` must hold `DOVIRA_MCP_DUMP_DIR`, and, for forms to reach Telegram, `DOVIRA_TELEGRAM_BOT_TOKEN`, `DOVIRA_TELEGRAM_JOIN_PASSWORD`, `DOVIRA_TELEGRAM_CHAT_ID` and `DOVIRA_TELEGRAM_THREAD_ID`. I cannot see that file.
- I could not see what content dev holds. The guide takes the service «Репродуктологія та допомога новонародженим» and its row «Стерилізація суки: 1 категорія – собаки вагою до 5 кг», and expects them in both languages. If dev has another service or row, use it throughout.
- The labels on dev's pages may stand in English until their texts are entered in Polylang.

## What was built
- From Claude, a person creates a price page under a service with a lead text and a picture, changes it later, and gets its Russian copy.
- A price page without a service above it, or under another price page, is refused. An existing one cannot lose its service. One whose service has no Russian copy cannot get a Russian copy.
- From Claude, a price row gets or loses its price page. This is done on the Ukrainian service. The Russian row in the same position gets the page's Russian copy.
- If the page has no Russian copy, Claude warns and the Russian row is left without a page. If the two services have different numbers of rows, Claude warns and only the Ukrainian row changes. A page that is not published gives a warning.
- Claude sees a page's template, the template's fields, and the page each row names.
- When a whole service is copied into Russian, by Claude or by the translation command, its rows name the Russian copies of their pages, or none.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- Your answer A is taken: both ways of copying a service keep the rows' pages in the copy's language.
- Through the connector, a page can be put on the template «Сторінка ціни», but not taken off it. That is done in wp-admin.
- A page whose Russian copy is made after it was named in a row has to be named in that row once more. Claude's instructions say so.
- A new service created by Claude with its rows at once does not name pages in them; they are named afterwards.
- A price page under another price page is also refused; the sprint's text only says «a child of a service».

## What I saw myself
- On this computer, without claude.ai, I ran the same code on the local data: it made a page under «Ендоскопія», made its Russian copy, and named it in row 23 together with a new price. The Ukrainian row named the Ukrainian page and the Russian row the Russian one, and both pages showed the new price. I undid all of it in the database, and checked that nothing was left.
- I read the refusals: no service above, a row of the Russian service, a page that is not a price page. I also read the warning about a missing Russian copy.
- I did not call the connector from claude.ai, because it cannot reach this computer. I deployed nothing. The question and consent of a chat are for you to see.
- The translation command was not run.

## Items

### 1. The branch on dev
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-3-price-pages`.
2. Run `git push origin site-search/sprint-3-price-pages:dev`. **Must show:** the push accepted without force. If it is refused, stop and say so.
3. On GitHub wait for «FTP deploy on push». **Must show:** green.
4. Open `https://dev.dovira.vet/`. **Must show:** the site without errors.
5. Reconnect the connector in claude.ai (it reads the tools again).

### 2. The page
1. In a new chat write: «Створи сторінку ціни «Стерилізація собаки» під послугою «Репродуктологія та допомога новонародженим», коротко опиши операцію, опублікуй». **Must show:** a preview naming the title, the status «publish», the parent, the template `templates/price-page.php` and the text `acf.lead`, and a question whether you agree. No picture is required.
2. Answer «так». **Must show:** the page created, with its id.
3. Open the page in the private window. **Must show:** the title, the text, the address, the schedule and the phone; no price and no «Записатись».
4. In the same chat: «Зроби її російську копію, опублікуй». **Must show:** a preview with the Russian title and text and the Russian service as the parent; after «так», the copy created. If the Russian service does not exist on dev, **must show** a refusal saying so, and the Russian parts of items 3 and 4 are left out.

### 3. The row
1. In the same chat: «Прив'яжи цю сторінку до рядка «Стерилізація суки: 1 категорія – собаки вагою до 5 кг»». **Must show:** a preview with two lines, the Ukrainian row getting the Ukrainian page and the Russian row getting the Russian one.
2. Answer «ні». Open the Ukrainian service. **Must show:** no link in the row.
3. Ask again and answer «так». **Must show:** the link «Стерилізація собаки →» in the row of the Ukrainian service, and the Russian title's link in the same row of the Russian service.
4. Open both pages. **Must show:** the row's price with «грн» (or «UAH») and its description on each.
5. Ask «Яку сторінку ціни має цей рядок?». **Must show:** the page's name.

### 4. A price and clearing
1. «Зміни ціну цього рядка на 4300», agree. **Must show:** the new price on both pages. Then put the old price back the same way.
2. «Прибери сторінку з цього рядка», agree. **Must show:** no link in both services, and no price on both pages. Then name it again as in item 3.

### 5. Refusals and warnings
1. «Створи сторінку ціни «Тест» без послуги, чернетка». **Must show:** Claude asks for the service, or a refusal that a price page needs one. Nothing is created.
2. «Створи сторінку ціни «Тест 2» під «Репродуктологія та допомога новонародженим», чернетка» and agree; then «Прив'яжи її до рядка «Стерилізація суки: 2 категорія – собаки вагою від 5 до 10 кг»». **Must show:** in the preview, warnings that the page has no Russian copy and is not published. Answer «ні».
3. «Прив'яжи до цього рядка сторінку «Репродуктологія та допомога новонародженим»». **Must show:** a refusal that it is not a price page.

### 6. What stays as it was
1. «Знайди ціну екстреного прийому» (or another price you know). **Must show:** the price as on the site.
2. «Зміни заголовок сторінки «Тест 2» на «Тест 3»», agree. **Must show:** the new title.
3. In wp-admin move «Тест 3» to the trash. Keep or trash «Стерилізація собаки» as you like.

### 7. The translation command
1. Not verifiable on dev from a chat. The next time you run `wp dovira translate` for a service with named rows, its Russian rows **Must show** the Russian pages in wp-admin.

## Covered by tests
The check command is green on this branch (317 plugin tests, 542 theme tests, 62 JavaScript tests).
- Item 2: the page, its fields, its place (`test_a_price_page_is_created_under_a_service_with_its_own_fields`, `test_a_price_page_is_only_a_child_of_a_service`, `test_an_existing_price_page_keeps_its_parent_and_takes_its_own_fields`); its Russian copy (`test_a_price_page_is_copied_under_the_russian_service_with_its_own_fields`).
- Item 3: the two rows (`test_a_row_names_a_page_and_the_russian_row_its_russian_copy`), and nothing without agreement (`test_without_a_token_nothing_is_written_and_the_preview_carries_a_token`).
- Item 4: one write for both values (`test_a_price_and_a_page_are_one_write_per_copy`).
- Item 5: no Russian copy (`test_a_page_without_a_russian_copy_leaves_the_russian_row_without_one`), other rows (`test_a_page_is_not_mirrored_into_a_copy_with_other_rows`), not published (`test_a_page_that_is_not_published_is_named_with_a_warning`), the refusals (`test_an_invalid_change_is_refused_before_anything_is_planned`).
- Copying a service: `test_a_copied_row_names_the_russian_copy_of_its_page_or_none`, `test_a_copied_price_row_names_the_translation_of_its_page_or_none` (item 7).

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
