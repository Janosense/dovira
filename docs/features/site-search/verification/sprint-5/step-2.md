# Verification — site-search, Sprint 5, Step 2: Both filters know the dictionary and the other language

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-5-filters`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- A private browser window, at least 1300 pixels wide. No account and no password are needed for it.
- An ordinary window signed in to `https://dovira.ddev.site/wp-admin/` as an administrator, for item 5, with your own password.
- A terminal.
- About fifteen minutes.
- This computer holds the dictionary you left in «Settings» → «Search»: «прививки, щеплення, вакцинація» and «УЗД серця, ЕХОкГ». The items rely on both. The front-end files are built, and nothing has to be installed.
- The labels stand in English here: the price-list filter is «Search services:», the filter of the services list is «Quick search of services:».

## What was built
- The filter of a service's price list finds a row by its title in Ukrainian or Russian, by its description, and by the dictionary's words for them.
- The filter of the services list finds a service by its key words, its title and the titles of its prices in both languages, and by the dictionary's words for them.
- In both filters letter case, apostrophes, quotes and other punctuation, «ґ» or «г», «ё» or «е», and spaces at the end no longer matter.
- Both filters still hand what is typed to the search statistics.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The filter of the services list does not look in the introductory text of a service, as you chose (A).
- A filter looks for the typed letters also in the middle of a word and within a phrase, as before. So «УЗД» in a price-list filter keeps the «ЕХОкГ» rows, because their group holds «УЗД серця»; in the header search «УЗД» alone does not find them.
- The three letters a filter needs are counted without spaces and punctuation: «а б» filters nothing.
- A text that ran from the title into the description no longer matches; each is looked in by itself.
- The services list is prepared a little longer: about a tenth of a second with your two groups on this computer, up to a quarter of a second with a dictionary of sixty words.

## What I saw myself
- In Chrome on the local site, at 1508 pixels: the price-list filter of «Приймальне відділення» and the filter of the services list with the queries of items 2 and 3, and the two rows these made in the statistics.
- From the terminal: the hidden search texts of the Russian services list, of «Діагностика» and of the Russian «Приёмное отделение».
- I did not look at a phone-sized window; the filters show and hide rows there as before.

## Items

### 1. The branch
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-5-filters`.
2. Open `https://dovira.ddev.site/services/reception-department/` in the private window and reload it with `Cmd+Shift+R`. **Must show:** the page as before, with 16 rows in its price list.

### 2. The filter of a price list
1. Type `прививки` into «Search services:». **Must show:** one row, «Вакцинація».
2. Change the text to `Вакцинация`. **Must show:** the same row.
3. Change the text to `ЩЕПЛ`. **Must show:** the same row.
4. Change the text to `чип`. **Must show:** five rows, «Чіпування (введення чіпа)» and four chips.
5. Change the text to `ва`. **Must show:** all rows.
6. Change the text to `вакценація`. **Must show:** no row, because a filter corrects no misspelling the dictionary does not list.
7. Press the × of the field. **Must show:** an empty field and all rows.
8. Open `https://dovira.ddev.site/services/diagnostics/` and type `узд серця`. **Must show:** «ЕХОкГ передопераційне» and «ЕХОкГ експертне».

### 3. The filter of the services list
1. Open `https://dovira.ddev.site/services/` and type `прививки` into «Quick search of services:». **Must show:** two tiles, «Приймальне відділення» and «Послуги, які надаються на дому».
2. Change the text to `эндоскопия`. **Must show:** one tile, «Ендоскопія».
3. Change the text to `rehabilitation`. **Must show:** one tile, «Реабілітація».
4. Press the × of the field. **Must show:** an empty field and all 34 tiles.

### 4. Russian
1. Open `https://dovira.ddev.site/ru/uslugi/` and type `щеплення`. **Must show:** two tiles, «Приёмное отделение» and «Услуги, которые предоставляются на дому».
2. Open «Приёмное отделение» and type `вакцинація` into the filter of its price list. **Must show:** one row, «Вакцинация».

### 5. Without a group
1. In wp-admin, with «Українська» in the language filter at the top, open «Вигляд» → «Settings» → «Search», change the first group to `прививки`, and press «Оновити». **Must show:** the page saved.
2. Reload `https://dovira.ddev.site/services/reception-department/` and type `прививки`. **Must show:** no row.
3. Change the text to `Вакцинация`. **Must show:** the row «Вакцинація».
4. In wp-admin put the group back as `прививки, щеплення, вакцинація` and press «Оновити». **Must show:** the page saved.
5. Reload the price list and type `прививки`. **Must show:** the row «Вакцинація».

### 6. A suggestion still clears the filter
1. On `https://dovira.ddev.site/services/endoscopy/` type `колоно` into «Search services:». **Must show:** one row, «Колоноскопія».
2. Type `Стери` in the header search and click «Стерилізація лапароскопічно кішки». **Must show:** all rows, the page scrolled to this row, marked, and the filter empty.

### 7. The statistics
1. On `https://dovira.ddev.site/services/diagnostics/` type `Узд серця` into «Search services:» and click on an empty place of the page. **Must show:** the two «ЕХОкГ» rows.
2. Run `ddev wp db query "select level, query_text from wp_dovira_search_queries order by id desc limit 1"`. **Must show:** `service` and `узд серця`.
3. On `https://dovira.ddev.site/services/` type `Щеплення` into the filter, click on an empty place of the page, and run the command again. **Must show:** `services` and `щеплення`.

## Covered by tests
The check command is green on this branch (317 plugin tests, 581 theme tests, 93 JavaScript tests).
- Items 2 and 4: the other title and the groups' words (`test_a_row_holds_the_other_title_and_the_words_of_its_groups`), the pairing of the copies (`test_the_rows_of_one_service_carry_both_titles_while_the_copies_pair_up`), what stays and what is hidden (`keeps the rows whose search text holds what is typed, and hides the others`), short texts (`keeps every row while fewer than three letters or digits are typed`).
- Item 3: `test_a_tile_holds_its_key_words_and_the_titles_of_its_rows`.
- The same normalization in the browser and on the server: `normalizes a text as the server does`, `test_the_words_of_a_text`.

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
