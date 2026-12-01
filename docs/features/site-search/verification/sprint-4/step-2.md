# Verification — site-search, Sprint 4, Step 2: The list under the header search

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-4-list`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- A private browser window, at least 1300 pixels wide. No account and no password are needed for it.
- A phone-sized window: in Chrome press `Cmd+Option+I`, then `Cmd+Shift+M`, and choose a width of 390.
- A terminal.
- The mockups, opened by double click, in `docs/features/site-search/design/site-search-v1/`: `Suggestions--found--desktop.html`, `Suggestions--found--mobile.html`, `Suggestions--nothing-found.html`.
- About twenty minutes.
- This computer holds one price page, «Перевірка ціни», with no Russian copy, so no price page is suggested in Russian. The booking form is chosen in both languages. The front-end files are built, and nothing has to be installed.
- This computer lacks the Ukrainian and Russian texts of the labels, so they stand in English here: «Service pages» is «Сторінки послуг», «Prices» is «Ціни», «Services» is «Послуги», «All results» is «Всі результати», «by phone» is «за телефоном», «from» is «від», «UAH» is «грн», «12 prices for your query» is «12 цін за запитом», «Nothing found. Call us and we will help» is «Нічого не знайшли. Зателефонуйте — підкажемо», «Book an appointment» is «Записатись», «Booking an appointment» is «Запис на прийом».

## What was built
- Three letters typed into the header search open a list under the field: price pages, price rows, services, and the link to all results. It works the same in the mobile menu.
- The typed letters are marked in each title. A row or a price page without an amount shows «за телефоном».
- When nothing is found, the list shows the message, the city's phone, which can be tapped to call, and «Записатись», which opens the booking window without a price row.
- Arrow keys, Enter and Escape work in the list, and a click outside closes it.
- A chosen suggestion is counted in the search statistics as a header search with the number of suggestions shown.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- A row without a price shows only the words «за телефоном», without the phone, as you chose (A). A price page without an amount shows them too.
- Nothing is marked when the list opens; the drawing shows the first item marked. Otherwise Enter would never open the results page.
- The list disappears with every typed letter and comes back with the new answer a moment later, because an answer for an older text must never be shown. The route is asked a quarter of a second after the last letter.
- Short words are marked too: typing «на» after another word marks «на» at the beginning of words.
- A title found through a misspelt word, or through its other language, has no marked letters.
- A service found only by its title has no number of prices under it.
- After a suggestion is chosen the list closes, because it may lead to the page already open.
- After Escape or a click outside, the list comes back only with the next typed letter.
- The booking window without a row has no grey line with a price; no mockup draws this state.
- The closed booking window is now in every page with the ordinary header while a booking form is chosen in «Settings».
- The browser's own completion of the two search fields is switched off, so that it does not cover the list.
- The number of prices has three texts, because «1 ціна», «2 ціни» and «5 цін» differ.
- The word «Підказки», read aloud by screen readers as the name of the list, is mine.

## What I saw myself
- In Chrome on the local site, at 1512 pixels: the list for «Стери» on the home page; the second item marked by the arrow key; Escape; «паспорт» on the Russian home page and the booking window opened from it; Enter on a marked item and Enter with nothing marked; the two rows these made in the statistics; the city question on a blog page after Enter on a suggestion.
- At 390 pixels, inside a frame: the list in the opened menu, no sideways scroll, and closing by a click elsewhere in the menu.
- I did not send the booking form, use a real phone, or look at widths between 1024 and 1280 pixels.

## Items

### 1. The branch
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-4-list`.
2. Open `https://dovira.ddev.site/` in the private window and reload it with `Cmd+Shift+R`. **Must show:** the home page as before, with no list under the search field.

### 2. The list on a computer
1. Type `ст` in the header search. **Must show:** no list.
2. Type on until the field says `Стери`. **Must show:** a list like `Suggestions--found--desktop.html`: «Service pages» with «Перевірка ціни», 3500; «Prices» with three rows of «Ендоскопія», 3500, 4000 and 5000; «Services» with «Репродуктологія та допомога новонародженим», 12, and «Ендоскопія», 6; «All results →».
3. Look at the titles. **Must show:** «Стери» marked in the three rows, and nothing marked in the other titles.
4. Point at an item with the mouse. **Must show:** a pale violet background.
5. Change the text to `в розпліднику`. **Must show:** the row «Вакцинація в розпліднику» with «by phone» instead of an amount.
6. Type and erase letters quickly, ending with `перевірка`. **Must show:** only the items for «перевірка»: the page «Перевірка ціни», the row «Стерилізація лапароскопічно кішки» and the service «Ендоскопія» with «1 price for your query».
7. Change the text to `на до`. **Must show:** no list.

### 3. Opening an item
1. Type `Стери` and click «Перевірка ціни». **Must show:** the page `/services/endoscopy/perevirka-cziny/`.
2. Type `Стери` again and click «All results →». **Must show:** the results page of «Стери».
3. Type `Стери` again and click the row «Стерилізація лапароскопічно кішки». **Must show:** the page of «Ендоскопія», its address ending in `#price-22`. It does not scroll to the row yet; that is Step 3.
4. On this page type `Стери` and click the same row. **Must show:** the list closes and the page stays.

### 4. The keys
1. On the home page type `Стери` and press the down arrow once. **Must show:** «Перевірка ціни» with a pale background.
2. Press the up arrow once. **Must show:** nothing marked.
3. Press the up arrow once more. **Must show:** «All results →» marked.
4. Press Escape. **Must show:** the list is closed, and the field still says «Стери».
5. Press Enter. **Must show:** the results page of «Стери».
6. On the home page type `Стери`, press the down arrow twice, then Enter. **Must show:** the page of «Ендоскопія», its address ending in `#price-22`.
7. On the home page type `Стери` and click on an empty place of the page. **Must show:** the list is closed.

### 5. Nothing found
1. Type `паспорт`. **Must show:** as on `Suggestions--nothing-found.html`: the message, `+38 (068) 079-39-82` and the violet button.
2. Press the button. **Must show:** the booking window with the form, without a grey line of a price row.
3. Close the window with ×. **Must show:** the page.
4. Open `https://dovira.ddev.site/?s=стерилізація` and press «Book an appointment» of any row. **Must show:** the window with the grey line: the row's title and price.
5. Close it, type `паспорт` in the header and press the violet button there. **Must show:** the window without the grey line.

### 6. The mobile menu
1. At 390 pixels open the home page and the menu, and type `Стери` in its field. **Must show:** the list like `Suggestions--found--mobile.html`, between the field and the menu items, not wider than the field.
2. Scroll the menu down. **Must show:** the whole list, then the menu items.
3. Type `паспорт`. **Must show:** the message, the phone and the button.
4. Press the button. **Must show:** the booking window over the menu.

### 7. Russian
1. Open `https://dovira.ddev.site/ru/` at the wide window and type `стери`. **Must show:** «Prices» with three rows of «Эндоскопия» and «Services» with two services, all titles in Russian.
2. Click the first row. **Must show:** a page whose address begins with `https://dovira.ddev.site/ru/services/`.

### 8. The city question on a blog page
1. In a new private window open `https://dovira.ddev.site/news/koly-tvaryni-potriben-dermatolog/`, type `Стери`, press the down arrow, then Enter. **Must show:** the question «Яке місто вас цікавить?».
2. Press «Харків». **Must show:** the page «Перевірка ціни».

### 9. The statistics
1. Run `ddev wp db query "select query_text, results from wp_dovira_search_queries order by id desc limit 1"` and note the answer. **Must show:** the last search you made.
2. On the home page type `лапароскопічно`, count the items above «All results», and click the first one. **Must show:** the opened page.
3. Run the command again. **Must show:** `лапароскопічно` with the number you counted.
4. On the home page type `собака` and press Escape without choosing anything, then run the command again. **Must show:** still `лапароскопічно`.

### 10. Not verifiable on this computer — the texts
1. Before the next deploy, in wp-admin of dev, Kharkiv and Kyiv open Polylang → Strings and enter the Ukrainian and Russian values of the eight new strings: «Suggestions», «Service pages», «All results», «by phone», «%d price for your query», «%d prices for your query (2–4)», «%d prices for your query», «Nothing found. Call us and we will help». **Must show:** after the deploy, the list's labels in the language of the page, for example «12 цін за запитом».

## Covered by tests
The check command is green on this branch (317 plugin tests, 560 theme tests, 74 JavaScript tests).
- Item 2: a short text is not asked for (`asks only for a text of enough letters and digits`), an older answer is never shown (`never shows an answer for an older text`), the order (`keeps the order of the answer`), marked letters (`marks a typed word where a word of the title begins with it, whatever the letter case`), prices (`shows «від» for a lowest price and «за телефоном» without one`), the number of prices (`gives the number of prices the form of its language`).
- Item 4: `move through the items and «Всі результати», with nothing marked between the ends`, `Enter opens the marked item, and with nothing marked is left to the form`, `closes on Escape and opens again with the next answer`.
- Item 5: `opens nothing for a query that was not searched, and «nothing found» for one without groups`, `opened without a row, hides the row and sends an empty one`, `test_a_button_without_a_row_carries_none`.
- Item 9: `a chosen item is recorded with the number of items shown, «Всі результати» is not`.

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
