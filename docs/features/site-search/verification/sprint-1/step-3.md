# Verification — site-search, Sprint 1, Step 3: Price rows on the results page

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-1-prices-in-search`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- One ordinary browser window, a terminal, and your own administrator account of the local site for item 5 only.
- The two mockups, opened by double click: `docs/features/site-search/design/site-search-v1/SearchResults--found--desktop.html` and `SearchResults--found--mobile.html`.
- About fifteen minutes.
- This computer already holds everything needed: no database change is waiting, nothing has to be installed, and the site's front-end files are built. It lacks the Ukrainian and Russian texts of many page labels, so you see «Search results for», «Prices», «Get a price», «UAH», «Services found in» in English on both languages. Item 5 enters the new one.

## What was built
- The search results page shows a section «Prices:» («Ціни:») with the price rows the new rule finds: whatever the letter case, in Ukrainian or Russian, with one mistake in a long word, or with only the beginning of a word.
- A row shows its service above its title, its description, the name of this site's city and that city's price; without a price, the city's phone.
- A row that is not offered in this site's city is not shown.
- On a Ukrainian page a row is in Ukrainian and on a Russian page in Russian, whichever language was typed.
- What a visitor types is printed in the heading as plain text.
- Service tiles, articles, pages and the team section are found and shown as before.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The other sections keep their headings and their order; the mockup titles them «Послуги:» and «Статті блогу:». The sprint says everything else stays as before.
- The link to a price page and «Записатись» are not there yet; they come in Sprints 3 and 2. The ordinary link a row may carry stays.
- The price stands a little further left than in the mockup; its column keeps the page's present width, where «Записатись» will be added.
- The row's title is one size smaller than before, as in the mockup.
- On a Russian page a row shows the Ukrainian row's price. On this computer 12 price settings differ between the Ukrainian and the Russian copies.
- If the two copies of a service have a different number of rows, each language finds and shows only its own rows. A service without a published Russian copy shows no prices on Russian pages.
- «Реанімація», which used to appear for «Стерилізація» because the words look alike, is no longer found.
- The service tiles are still found the old way, so «Стерилизация» on a Ukrainian page shows the price rows but no tiles.

## What I saw myself
- In a browser I opened the results of «Стерилизация» at desktop width, of «вакцинація» at desktop width and at a narrow width of 500 points, «вакцинация» on the Russian site, and `<b>x</b>`. They looked as described below. I could not make the window as narrow as a phone (390 points).
- From a terminal I requested the results of «стерилізація», «Стерилізація», «Стерилизация», «стерелізація» and «стери»: each held the same 18 price rows.
- From a terminal I compared the other sections of «Стерилізація», «вакцинація» and «контакти» before and after: they are the same.
- I did not sign in to wp-admin and did not open the site on a Kyiv install, because this computer has none.

## Items

### 1. Every spelling shows the same price rows
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-1-prices-in-search`.
2. Open `https://dovira.ddev.site/?s=стерилізація`. **Must show:** the section «Prices:» first, with 18 rows, from «Стерилізація лапароскопічно кішки» (3500) to «Стерилізація суки: 6 категорія – собаки вагою від 40 до 60 кг» (8700).
3. Look at the first row. **Must show:** «Ендоскопія» in small grey letters above the title, the description below it, and on the right «Харків» and «3500 UAH», with no second city.
4. Scroll below the price rows. **Must show:** «Services found in:» with the tiles «Репродуктологія та допомога новонародженим» and «Ендоскопія».
5. Open `https://dovira.ddev.site/?s=Стерилізація`. **Must show:** the same 18 rows and the same two tiles.
6. Open `https://dovira.ddev.site/?s=Стерилизация`. **Must show:** the same 18 rows, in Ukrainian.
7. Open `https://dovira.ddev.site/?s=стерелізація`. **Must show:** the same 18 rows.
8. Open `https://dovira.ddev.site/?s=стери`. **Must show:** the same 18 rows, the same two tiles, and «Pages found:» with «Франшиза» and «Про нас».
9. Negative check: open `https://dovira.ddev.site/?s=стерелезація` (two mistakes). **Must show:** no section «Prices:».

### 2. The look
1. Put the page of `?s=Стерилизация` beside `SearchResults--found--desktop.html` in a window about 1280 wide. **Must show:** the same white list of rows with the service above the title, the description and the city with its price, without «Записатись» and without the link with an arrow.
2. Narrow the window to a phone's width (or open the page with the browser's phone view, 390 wide) and put it beside `SearchResults--found--mobile.html`. **Must show:** the same row with the city and price below the text, and nothing that needs scrolling sideways.

### 3. A row without a price, and the Russian site
1. Open `https://dovira.ddev.site/?s=вакцинація`. **Must show:** two rows: «Вакцинація» with «400 UAH», and «Вакцинація в розпліднику» with «Харків», «Get a price:» and `+38 (068) 079-39-82`.
2. Scroll further on the same page. **Must show:** «Services found in:» with «Послуги, які надаються на дому» and «Приймальне відділення», «News found:» with one article, and «Pages found:» with «План навчання», «Франшиза» and «Головна сторінка».
3. Open `https://dovira.ddev.site/ru/?s=Стерилизация`. **Must show:** 18 rows in Russian, the first one «Стерилизация лапароскопически кошки» under «Эндоскопия» with «Харьков» and «3500 UAH».
4. Open `https://dovira.ddev.site/ru/?s=стерилізація`. **Must show:** the same 18 rows in Russian.
5. Open `https://dovira.ddev.site/ru/?s=вакцинация`. **Must show:** «Вакцинация» with «400 UAH», and «Вакцинация в питомнике» with «Харьков» and `+38 (068) 079-39-82`.

### 4. The query is printed safely
1. Type `<b>x</b>` into the search field of the header and press Enter. **Must show:** the heading «Search results for: <b>x</b>» with the signs visible and the «x» not bold, and the same text in the search field.

### 5. The heading «Ціни»
1. Sign in at `https://dovira.ddev.site/wp-admin/` and open Languages → Translations (in Ukrainian: «Мови» → «Переклади»). **Must show:** the list of texts, with «Prices» found by its search field.
2. Enter «Ціни» for Ukrainian and «Цены» for Russian and save. **Must show:** the saved values.
3. Open `https://dovira.ddev.site/?s=стери`. **Must show:** the section heading «Ціни:».
4. Open `https://dovira.ddev.site/ru/?s=стери`. **Must show:** the section heading «Цены:».

## Covered by tests
The check command is green on this branch (317 plugin tests, 496 theme tests, 59 JavaScript tests).
- Items 1 and 3: a row found by its Russian title is in Ukrainian on a Ukrainian page, and in Russian on a Russian one (`test_a_found_row_is_shown_in_the_language_of_the_page`).
- Item 1: a row not offered in this city is not listed (`test_a_row_not_offered_in_this_city_is_not_listed`).
- Item 3: a row without a price shows the city's phone, also in Russian (`test_a_row_without_a_price_here_carries_the_phone_of_the_city`).
- Item 1: which spellings find a row (the tests of Step 2).
- Not an item of yours: the number handed to the statistics counts the rows listed (`test_the_statistics_count_the_rows_listed`), and how the two copies' rows pair up (`PriceRowsTest`).

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
