# Verification — page-cache, Sprint 2, Step 1: The kept list of price rows

Written by `/do-step` on 2026-12-11; followed on the task branch `page-cache/sprint-2-search-list-set-up`, before `/close-step`.

## What you need
- The local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- One private browser window for the search, and one ordinary window in which you sign in to wp-admin as `tymofii.s`, with your own password.
- A terminal in `/Users/tymofii/Projects/php/dovira`, for item 5.
- About twenty minutes.
- The local synonym dictionary is empty. Item 2 adds one group of words and removes it again at the end.
- Every change below is put back at the end of its item, so the local database ends as it began. The exceptions are the searches you make, which the search statistics record as usual.

## What was built
- The header search's suggestions and the results page give the same items, in the same order and with the same prices, as before. They now come from a list of price rows the site keeps, one for each language, instead of reading every service on each search.
- A repeated search is answered faster: the suggestions for «вакц» came back in 0.10 s instead of 0.41 s.
- Any saved change of content throws the kept lists away together with the page copies, so the next search reads the services again and shows the change. Examples: a price, a row's title, a service, a price page.
- The kept list also expires by itself after one day.
- A search made while a change is being saved never leaves an old list behind.
- What the search finds, the order of what it shows, how many suggestions it shows, the synonym dictionary, the filters of the services list and of a price list, and the search statistics all work exactly as before.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The sprint has you check the synonym dictionary "as before". The local dictionary is empty, so item 2 adds one group, checks that it works, and removes it.
- The sprint has you see the new searches in the report's *Preview*. The report shows a day's searches only from the next day, so today's cannot appear there yet. Item 5 reads them in the terminal instead, from the table the report reads.
- Changing a row's title in Ukrainian changes only the Ukrainian title: the Russian copy has its own title, which you change on the Russian copy. Its price follows by itself. Item 3 therefore changes the Russian title on the Russian copy.
- The kept list of each language is about 1.5 MB in the database. It is never loaded with every page: it is read only when someone searches.

## What I saw myself
- Before changing anything, I saved what the site answered to «вакц»: the suggestions in Ukrainian and in Russian, and the headings of the results page. After the change, the answers were the same byte for byte, two runs in a row.
- In Ukrainian the suggestions are «Вакцинація» (Приймальне відділення, 400 грн) and «Вакцинація в розпліднику» (Послуги, які надаються на дому, no amount). In Russian they are «Вакцинация» (Приёмное отделение, 400) and «Вакцинация в питомнике».
- The first run read the services in 0.41 s; the second was answered from the kept list in 0.10 s.
- I saved the service «Анестезіологічний супровід» again with its title unchanged, from the command line. Both kept lists were gone at once, and the next search kept a new one.
- I did not open the site in a browser window, did not change a price or a title, and did not touch the synonym dictionary; those are items 2–4.
- The check command is green on this branch.

## Items

### 1. Start
1. In the terminal, run `git status`. **Must show:** `On branch page-cache/sprint-2-search-list-set-up` and `nothing to commit, working tree clean`.

### 2. The header search suggests as before, a synonym included
1. In the private window, open `https://dovira.ddev.site/` and type `вакц` in the header search. **Must show:** under the prices, «Вакцинація» of «Приймальне відділення» with `400 грн`, then «Вакцинація в розпліднику» of «Послуги, які надаються на дому».
2. Press Enter. **Must show:** the results page for «вакц», with «Вакцинація» and «Вакцинація в розпліднику» among the prices.
3. Open `https://dovira.ddev.site/ru/` and type `вакц` in the header search. **Must show:** «Вакцинация» of «Приёмное отделение» with `400 грн`, then «Вакцинация в питомнике».
4. In wp-admin open «Settings» (the English one in the left menu) and find «Synonym dictionary» → «Groups». Press «Add a group», type `щеплення, вакцинація` and press «Оновити». **Must show:** the notice that the options were updated.
5. In the private window, on `https://dovira.ddev.site/`, type `щепл` in the header search. **Must show:** «Вакцинація» of «Приймальне відділення» with `400 грн` among the suggestions.
6. In wp-admin remove that group and press «Оновити». **Must show:** «Groups» empty again.

### 3. A changed price and title are in the next search, in both languages
1. In wp-admin go to «Послуги», open «Приймальне відділення», and in its prices find the row «Вакцинація» (the 11th row). **Must show:** the price for Харків is `400`.
2. Change its title to `Вакцинація тест` and its price for Харків to `410`, then press «Оновити». **Must show:** «Запис оновлено.»
3. In the private window, on `https://dovira.ddev.site/`, type `вакц` in the header search. **Must show:** «Вакцинація тест» with `410 грн`.
4. In wp-admin open the Russian copy, «Приёмное отделение» (the «ru» column of «Послуги», or the language switch at the top of the list). In its row «Вакцинация» change the title to `Вакцинация тест` and press «Оновити». **Must show:** the price of that row is already `410`.
5. In the private window, on `https://dovira.ddev.site/ru/`, type `вакц` in the header search. **Must show:** «Вакцинация тест» with `410 грн`.
6. Put everything back:
   - on the Ukrainian copy, the title `Вакцинація` and the price `400`, then «Оновити»;
   - on the Russian copy, the title `Вакцинация`, then «Оновити».
   Then type `вакц` in the Ukrainian header search again. **Must show:** «Вакцинація» with `400 грн`.

### 4. The filters of the services list and of a price list find as before
1. In the private window, open `https://dovira.ddev.site/services/` and type `вакц` in the search field above the services. **Must show:** the list narrowed to the services with vaccination, «Приймальне відділення» among them.
2. Open `https://dovira.ddev.site/services/reception-department/` and type `вакц` in the search field of its price list. **Must show:** only the row «Вакцинація».

### 5. The searches you made are recorded as before
1. In the terminal, run `ddev wp db query "SELECT level, query_text, results, created_at FROM wp_dovira_search_queries ORDER BY id DESC LIMIT 6"`. **Must show:**
   - rows of today with `вакц` (and `щепл`) at the level `site`, from the results page and the header;
   - rows at the levels `services` and `service`, from the two filters of item 4.
   The report counts these from tomorrow.

## Covered by tests
The check command is green: 317 plugin tests, 760 theme tests and 109 JavaScript tests.
- The kept list is the same as a list read anew, and a search answered from it reads no service (item 2) (`PriceRowsTest::test_the_kept_list_is_the_list_read_anew_and_answers_without_reading_the_services`).
- After a change the next search reads the services again (item 3) (`PriceRowsTest::test_after_a_change_the_next_read_reads_the_services_again`).
- A list being read while a change is saved is not the one used after it (`PriceRowsTest::test_a_list_whose_reading_spans_a_change_is_not_read_after_it`).
- The suggestions, the results page and the price pages find, order and price as before. Their existing tests are unchanged and run with no kept list (`SuggestionsTest`, `PriceSearchTest`, `PricePageTest`, `PriceRowsTest`).

## Done
Every item holds → run `/close-step`. An item fails → write what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
