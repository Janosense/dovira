# Verification — site-search, Sprint 7, Step 2: Staff members in the suggestions

Written by `/do-step` on 2026-12-09; followed on the task branch `site-search/sprint-7-staff-suggestions`, before `/close-step`.

## What you need
- The local Kharkiv site at https://dovira.ddev.site, running (it was running when this guide was written), and an ordinary browser window, with its window narrowed or the browser's phone view for item 3.
- Your own administrator account on the local site (`tymofii.s`) with its password, for wp-admin.
- About 15 minutes.
- What this computer holds: the local site already loads the new scripts (they were rebuilt in this step, and the site is set to use the built files). If you start the development server (`npm start`), it uses the same code.
- What it lacks: **every staff member's «Посада» (position) is empty again in the local database.** Item 1 has you fill in seven positions first; item 5 puts them back.
- The caption of the price group reads «Prices» in English on this computer, because its Ukrainian value has not been entered in Polylang yet (already in the list of strings to enter before a deploy); the staff caption «Команда» is already translated.

## What was built
- While you type in the header search, the suggestions now end with a group «Команда»: the staff members of this city whose name or position matches what you typed, each with the name in bold, the position under it, and no price.
- At most five staff members are suggested, in the same order as on the results page (found by name first, then by position, each in the team page's order). The results page still lists all of them.
- A suggested staff member opens their own page, and the arrow keys and Enter reach it like any other suggestion. The search in the mobile menu works the same way.
- Choosing a suggested staff member is recorded in the search statistics as a click on a staff member, and the count of suggestions shown includes the staff members.
- The "found in other services" list under a service's price list never offers a staff member.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- A position left empty in wp-admin is stored as a single space. The search now ignores that space, so a suggested staff member without a position shows just the name, with no empty line under it.
- The letters you typed are highlighted in the name only, not in the position, the same way they are highlighted in the title of a price and not in its service.

## What I saw myself
- On the local site I asked the suggestion service directly (not through the browser): «форк» returned the group of staff members with «Форкун Валерія Ігорівна» and her page address; «лаб» returned «Лабушняк Андрій Павлович»; the "other services" request from the dental services page for «форкун» returned nothing.
- I confirmed the pages load the newly built script, and that «Команда» is the caption printed for the staff group.
- I did not open the site in a browser, type in the header, use the keyboard, or open wp-admin; items 1–5 were not tried.

## Items

### 1. Suggestions — the beginning of a speciality: prices, then «Команда»
1. On the branch `site-search/sprint-7-staff-suggestions`, in wp-admin open «Працівники» and, one by one, type «Лікар-стоматолог» into «Посада» and press «Оновити» for these seven: «Форкун Валерія Ігорівна», «Суворов Роман Сергійович», «Кітіченко Андрій Сергійович», «Демченко Юрій Олександрович», «Щука Марина Олександрівна», «Казанцев Роман Геннадійович», «Борзаков Михайло Юрійович». **Must show:** «Запис оновлено.» after each.
2. Open https://dovira.ddev.site/ and type «стомат» into the header search field («Пошук...»), then wait a moment. **Must show:** a list opening under the field: «Всі результати →» first, then the price group with four rows starting with «Прийом стоматолога», then the caption «Команда».
3. Look at the «Команда» group. **Must show:** exactly five staff members, in this order: «Форкун Валерія Ігорівна», «Суворов Роман Сергійович», «Кітіченко Андрій Сергійович», «Демченко Юрій Олександрович», «Щука Марина Олександрівна»; each shows the name, «Лікар-стоматолог» under it, and no price on the right.
4. Press the Down arrow key repeatedly. **Must show:** the highlight moves through «Всі результати», the four prices, then the five staff members.
5. With «Щука Марина Олександрівна» highlighted, press Enter. **Must show:** her page, https://dovira.ddev.site/employees/shuka-maryna-oleksandrivna/, opens.
6. Go back, type «форк» into the header search field and click «Форкун Валерія Ігорівна» under «Команда». **Must show:** her page https://dovira.ddev.site/employees/forkun-valeriia-igorivna/ opens; the suggestions showed no price group, only «Команда» with her (with «Форк» highlighted in the name).

### 2. Suggestions — «лікар»: at most five, the results page lists all
1. On https://dovira.ddev.site/ type «лікар» into the header search field. **Must show:** the price group (three rows about «Супровід лікаря…») and under «Команда» exactly five staff members, the same five as in step 1.3, in the same order.
2. Press Enter with nothing highlighted (or click «Всі результати →»). **Must show:** the results page for «лікар», whose team section («Знайдені люди, що створюють довіру:») lists all seven: the five above, then «Казанцев Роман Геннадійович», then «Борзаков Михайло Юрійович».

### 3. Suggestions — the same in the mobile search
1. Narrow the browser window below 1024 pixels wide (or switch to the phone view), open https://dovira.ddev.site/ and open the menu (the three-line button). **Must show:** the mobile menu with its search field.
2. Type «стомат» into that search field. **Must show:** the same list as in item 1: the four prices and, under «Команда», the same five staff members with «Лікар-стоматолог» under each name and no price.
3. Tap «Форкун Валерія Ігорівна». **Must show:** her page opens.

### 4. A service's price-list filter offers no staff member
1. Open https://dovira.ddev.site/services/dental-services/ and type «грижі» into the field «Пошук по послугах:» above the price list. **Must show:** the price list empty and, under it, the box «This service has nothing for “грижі”. Found in other services:» with surgery rows (this shows the box works; its text is not translated on this computer).
2. Clear the field and type «форкун». **Must show:** the price list empty and no box under it: no staff member is offered.
3. Clear the field and type «стоматолог». **Must show:** the dental price rows that hold the word, and no staff member anywhere on the page.

### 5. Put the local data back
1. In wp-admin, clear «Посада» on the seven staff members of step 1.1 and press «Оновити» on each. **Must show:** on https://dovira.ddev.site/ typing «стомат» into the header search gives only the price group, with no «Команда».

## Covered by tests
`bin/check.sh` passed on the final tree of the step: 1,122 tests (317 in the plugin, 696 PHP tests of the theme, 109 JavaScript tests).
- Staff members come after the price rows, each with the name, the position, the page and the post (`SuggestionsTest::test_staff_members_are_suggested_after_the_price_rows_with_their_page`).
- At most five, the first of the order, and a query that finds only staff members suggests them (`SuggestionsTest::test_a_query_that_finds_only_staff_members_suggests_the_first_of_them_up_to_the_size`, `SuggestionsTest::test_the_filters_give_the_sizes_and_the_shortest_query`).
- The "other services" list of a price-list filter holds no staff member (`SuggestionsTest::test_the_answer_outside_a_service_holds_no_staff_member`).
- A suggested staff member shows under «Команда» with the name, the position and no price (`suggestions-logic.test.js` → «a suggested staff member is shown under «Команда» with the name as the title, the position as the note and no price»).
- A chosen staff member is recorded as a click on a staff member, and the count of suggestions includes the staff members (`suggestions-logic.test.js` → «a suggested staff member is recorded as a staff member without a row, with the number of every suggestion shown»).

## Done
Every item holds → run `/close-step`. An item fails → say what you did, what you expected and what you got (or run `/fix-step <what failed>`); the fix lands on this branch.
