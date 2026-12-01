# Verification — search-stats, Sprint 3, Step 1: A filter query is recorded when the person leaves the field

Written by `/do-step` on 2026-12-01; followed on the task branch `search-stats/sprint-3-leave`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- A private browser window for the site.
- A terminal. After every action the rows are read with this command, called **the table** below:
  `ddev wp db query "SELECT id, level, query_text, context_id, results FROM wp_dovira_search_queries ORDER BY id DESC LIMIT 5"`
- About fifteen minutes.
- This computer's table holds about 139 rows, the last nine from my own check. No database change is waiting, nothing has to be installed.
- The labels of the site stand in English here: «All results» («Всі результати»), «Nothing found…» («Нічого не знайшли…»).

## What was built
- A filter's text — of the services list or of a service's price list — is recorded once, when the visitor leaves the field or the page, and never while they type.
- With it the table keeps how many services or price rows the filter left.
- A text typed into the header search that showed suggestions and was left without a choice is recorded once as a header search, with the number of suggestions shown.
- A chosen suggestion, «All results» and a sent search are recorded as before, each once.
- The daily report's blocks stay as they are, and only the header search can say «нічого не знайдено».

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- A header text that showed «Nothing found…» and was left is not recorded (your answer A).
- In a price list with two city tabs the rows of the open tab are counted (your answer A). This computer has one tab only.
- A field left twice with the same text gives one row; the next text gives another. A new page view starts anew.
- Three letters or digits are counted, so «к т» is not recorded.
- A filter's row may come without a count: pages a visitor keeps open across the deploy still run the former script.
- Switching to another browser tab counts as leaving.
- A text that the reset cross removes while the field still has the focus is recorded only if the field lost the focus first, as it does in Chrome.

## What I saw myself
- In Chrome, signed in on the local site: items 2.1–2.4, 3, 4 and 5, read from the table (in 2.4 and 4.3 I left by the address, not by the menu). Items 2.5, 2.6, 6 and 7 I did not try.
- I did not try Safari, Firefox or a phone, nor a price list with two city tabs, and I did not see the production sites.

## Items

### 1. The branch
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `search-stats/sprint-3-leave`.
2. Run the command of the table. **Must show:** five rows; note the largest `id`.

### 2. A price list
1. In the private window open `https://dovira.ddev.site/services/endoscopy/`, type `стер` into «Search services», wait three seconds, type `илізація` after it, wait three seconds, and read the table. **Must show:** no new row.
2. Click an empty place of the page and read the table. **Must show:** one new row: `service`, `стерилізація`, context 60, results 6; none for «стер» or «стерилі».
3. Click into the field and out of it again, and read the table. **Must show:** no new row.
4. Replace the text by `гастро`, press the link «Блог» of the menu, and read the table. **Must show:** one new row: `service`, `гастро`, results 1.
5. Open the service again, type `ст` and click outside. **Must show:** no new row.
6. Type `паспорт` and click outside. **Must show:** one new row with results 0.

### 3. The services list
1. Open `https://dovira.ddev.site/services/`, type `стери` and click outside. **Must show:** one new row: `services`, `стери`, context 12, results 2.

### 4. The header search left without a choice
1. Open `https://dovira.ddev.site/`, type `стери` into the header search, wait for the list, count its items without «All results», and click an empty place of the page. **Must show:** one new row: `site`, `стери`, context 0, results 6, the number you counted.
2. Click into the field and out of it. **Must show:** no new row.
3. Reload the page, type `рентген`, wait for the list, press Escape and then the link «Блог». **Must show:** one new row: `site`, `рентген`, results 5.
4. Type `паспорт`, wait for «Nothing found…» and click outside. **Must show:** no new row.

### 5. The header search with a choice
1. Type `узд`, wait for the list and press its first item. **Must show:** the page of the item, and one new row: `site`, `узд`, results 6.
2. Open `https://dovira.ddev.site/`, type `вакци`, wait for the list and press Enter. **Must show:** the results page, and one new row: `site`, `вакци`, with the number of results of that page.
3. Open `https://dovira.ddev.site/`, type `стери`, wait for the list and press «All results». **Must show:** the results page, and one new row: `site`, `стери`, results 22.

### 6. Another browser tab
1. Open `https://dovira.ddev.site/services/endoscopy/`, type `колоно`, and with the cursor still in the field switch to another browser tab. **Must show:** one new row: `service`, `колоно`.
2. Switch back, and close the page. **Must show:** no further row for `колоно`.

### 7. The report
1. In wp-admin open the settings of the Telegram report and press *Preview*. **Must show:** the search blocks as before; no row of «Пошук у переліку послуг» or «Пошук у послугах» says «нічого не знайдено», although the filters now have rows with 0 (they are of today, and the report shows them from tomorrow).

## Covered by tests
The check command passed: 317 plugin tests, 613 theme tests, 104 JS tests.
- Items 2.2, 2.6: a left field gives its text and count (`records its text as typed and what the filter left`), and the route keeps it (`test_a_service_search_is_recorded_with_its_service_and_what_the_filter_left`).
- Item 2.3: the same text once (`records the same text once, and another one again`).
- Item 2.5: under three letters nothing (`records nothing under three letters or digits`).
- Item 4: a header text left without a choice (`is recorded with the number of suggestions shown, also after the list was closed`, `is not recorded when no suggestion was shown`).
- Items 4.2, 5: once for a text, and not after a choice or a sent search (`is recorded once for a text, and not after a choice or a sent form`).
- Item 7: only a header query is marked (`test_only_a_header_query_is_ever_marked_as_nothing_found`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, expected and got, or `/fix-step <what failed>`; the fix lands on this branch.
