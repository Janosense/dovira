# Verification — site-search, Sprint 6, Step 2: The order of results

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-6-order`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- A private browser window.
- A terminal.
- About ten minutes.
- This computer holds every row and service the items name. Nothing has to be installed and nothing is changed in wp-admin, except in item 5.
- The labels of the site stand in English here: «Prices» («Ціни»), «Services found in» («Послуги»), «Pages found», «Team members found», «News found» (blog articles).

## What was built
- The results come in the order: the quick-link card, prices, services, pages, the team, blog articles. Before, the articles stood before the pages.
- Among the prices, and among the services, a title that is exactly what was searched comes first, then the titles that begin with it, then the rest as before.
- A service tile opens the price list at the first of its rows in this order.
- The heading of the services is shown only with a tile under it.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The empty heading of the services is hidden (your answer A).
- The Ukrainian and the Russian title both count: «исследование спермы» puts «Дослідження сперми» first on the Ukrainian site.
- Letter case and punctuation make no difference. A title found by the dictionary or in spite of a misspelling is among the rest, also when the misspelling is of the whole title.
- Services have no order of their own in a price list, so the rest of them stay in the order the search finds them.
- Pages, the team and articles keep their order inside their sections, and the suggestions under the header search keep theirs.
- The headings keep their texts; «Послуги», «Сторінки» and «Статті блогу» of the mockups are entered as their values in Polylang.

## What I saw myself
- In Chrome on the local site: «узд» with all five sections, the articles last, and «дослідження сперми» with the exact row first.
- From the terminal: the order of the results for the queries of items 2–4, and «контакти» without the empty heading.
- I did not press a service tile, and I did not see the production sites. My visits added two searches to the statistics of this computer.

## Items

### 1. The branch
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-6-order`.

### 2. The order of prices
1. In the private window open `https://dovira.ddev.site/?s=дослідження сперми`. **Must show:** under «Prices», «Дослідження сперми» first and «Дослідження сперми цитологічно» second.
2. Open `https://dovira.ddev.site/?s=мандібулектомія 3 категорія`. **Must show:** «Мандібулектомія: 3 категорія» first, then the categories 1, 2, 4 and 5.
3. Open `https://dovira.ddev.site/?s=прийом`. **Must show:** first the seven rows that begin with «Прийом», from «Прийом, огляд, консультація», then seven others, from «Екстрений прийом».
4. Open `https://dovira.ddev.site/?s=исследование спермы`. **Must show:** «Дослідження сперми» first.
5. Open `https://dovira.ddev.site/ru/?s=дослідження сперми`. **Must show:** «Исследование спермы» first, «Цитологическое исследование спермы» second.

### 3. The order of services
1. Open `https://dovira.ddev.site/?s=М'якотканинна хірургія`. **Must show:** under «Services found in», «М'якотканинна хірургія» first, «М'якотканинна хірургія: мастектомія» second.
2. Open `https://dovira.ddev.site/?s=дослідження сперми` and press the tile «Цитологічні дослідження». **Must show:** the page of that service at the marked row «Дослідження сперми».

### 4. The order of sections
1. Open `https://dovira.ddev.site/?s=узд`. **Must show:** the headings in the order «Prices», «Services found in», «Pages found», «Team members found», «News found».
2. Open `https://dovira.ddev.site/?s=вакцинація`. **Must show:** «Prices», «Services found in», «Pages found», and the article «Щеплення котів та собак: коли і як проводити» last.
3. Open `https://dovira.ddev.site/?s=контакти`. **Must show:** no heading «Services found in»; the first section is «Pages found».
4. Open `https://dovira.ddev.site/?s=радіологія`. **Must show:** «Services found in» with the tile «Радіологія».

### 5. The card stays above
1. If you keep a quick link for «контакти» from Step 1, or add one in «Settings» → «Search» now, open `https://dovira.ddev.site/?s=контакти`. **Must show:** the card above «Pages found».

### 6. The statistics
1. In a terminal run `curl -skG https://dovira.ddev.site/ --data-urlencode "s=узд" | grep -o 'data-search-stats-results="[0-9]*"'`. **Must show:** `data-search-stats-results="23"`: 12 prices, 4 services, 3 pages, 1 team member and 3 articles.

## Covered by tests
The check command passed: 317 plugin tests, 600 theme tests, 98 JS tests.
- Items 2.1–2.3: an exact title first, then those that begin with the query, then the rest in their order (`test_an_exact_title_comes_first_and_one_begun_with_the_query_second`, `test_the_row_that_is_exactly_the_query_is_listed_first`).
- Items 2.4, 2.5: either language of a title (`test_either_language_form_of_a_title_counts`).
- Item 3.1: services keep their own tile in the new order (`test_items_kept_by_id_keep_their_ids`).
- Item 3.2: the tile leads to the first of its rows in this order (`test_the_row_that_is_exactly_the_query_is_listed_first`).
- Item 6: the count does not depend on the order (`test_the_row_that_is_exactly_the_query_is_listed_first`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, expected and got, or `/fix-step <what failed>`; the fix lands on this branch.
