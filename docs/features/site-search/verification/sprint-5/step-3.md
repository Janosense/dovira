# Verification — site-search, Sprint 5, Step 3: The price-list filter shows what other services have

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-5-elsewhere`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- A private browser window, at least 1300 pixels wide. No account and no password are needed for it.
- A phone-sized window: in Chrome press `Cmd+Option+I`, then `Cmd+Shift+M`, and choose a width of 390.
- A terminal.
- The mockup `docs/features/site-search/design/site-search-v1/Service--filter-found-elsewhere.html`, opened by double click.
- About fifteen minutes.
- This computer holds the dictionary you left in «Settings» → «Search»; item 4 relies on «прививки, щеплення, вакцинація». The front-end files are built, and nothing has to be installed.
- This computer lacks the Ukrainian and Russian texts of the labels, so they stand in English here: the filter's field is «Search services:», «UAH» is «грн», «Get a price» is «Дізнатись ціну», and «This service has nothing for “…”. Found in other services:» is «У цій послузі за запитом «…» нічого немає. Знайдено в інших послугах:».

## What was built
- When the filter of a service's price list leaves no row, the found prices of the other services of this city appear in its place, each with its service, its price and a link.
- A link opens the other service scrolled to that row, marked.
- The list disappears as soon as the filter finds a row here or is cleared.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- Every found price is listed, not three as in the header suggestions.
- The other services are searched by the rule of the header search, so a misspelt word finds prices there, although the filter itself corrects nothing.
- A price without an amount shows the words and the city's phone, as the price list does; no mockup draws it.
- When the other services have nothing either, the price list stays empty, as before; no mockup draws this.
- With two city tabs, the list does not appear while a row of either tab is kept.
- The list appears a quarter of a second after the last letter, with the answer of the site.
- The service under a title is underlined with it, because both are one link.

## What I saw myself
- In Chrome on the local site, at 1508 pixels, on «Ендоскопія»: the queries of items 2 and 3.
- At 390 pixels, inside a frame, on the Russian «Эндоскопия»: the list for «прививки» without sideways scroll, and the link to the marked row.
- The phone of a price without an amount first broke into two lines there, then stuck out of the list; I corrected both and measured it on one line inside the list at 390, 360 and 320 pixels.
- I did not see a price list with two city tabs or a real phone.

## Items

### 1. The branch
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-5-elsewhere`.
2. Open `https://dovira.ddev.site/services/endoscopy/` in the private window and reload it with `Cmd+Shift+R`. **Must show:** the page as before, with 27 rows in its price list.

### 2. Found in other services
1. Type `чіпування` into «Search services:». **Must show:** as on `Service--filter-found-elsewhere.html`: the sentence with “чіпування”, and one row, «Чіпування (введення чіпа)», «Приймальне відділення», 200.
2. Change the text to `рентген`. **Must show:** seven rows, four of «Стоматологічні послуги» and three of «Радіологія».
3. Change the text to `вакцинац`. **Must show:** «Вакцинація» with 400, and «Вакцинація в розпліднику» with «Get a price: +38 (068) 079-39-82».
4. Change the text to `вакценація`. **Must show:** the same two rows.
5. Click «Вакцинація». **Must show:** the page of «Приймальне відділення» scrolled to the marked row «Вакцинація».

### 3. The list disappears
1. On `https://dovira.ddev.site/services/endoscopy/` type `чіпування`. **Must show:** the list with one row.
2. Change the text to `колоно`. **Must show:** the row «Колоноскопія» of this price list, and no list of other services.
3. Change the text to `чіпування`, then press the × of the field. **Must show:** all 27 rows, and no list of other services.
4. Type `паспорт`. **Must show:** an empty price list, and no list of other services.
5. Change the text to `чі`. **Must show:** all 27 rows.

### 4. Russian, and the dictionary
1. Open `https://dovira.ddev.site/ru/services/endoskopiya/` and type `прививки`. **Must show:** «Вакцинация», «Приёмное отделение», 400, and «Вакцинация в питомнике» with the phone.
2. Click «Вакцинация». **Must show:** a page whose address begins with `https://dovira.ddev.site/ru/services/`, at the marked row «Вакцинация».

### 5. Never this service's own rows
1. Open `https://dovira.ddev.site/services/reception-department/` and type `вакценація`. **Must show:** one row, «Вакцинація в розпліднику» of «Послуги, які надаються на дому», and not «Вакцинація» of this service.

### 6. A phone
1. At 390 pixels open `https://dovira.ddev.site/services/endoscopy/` and type `вакцинац` into «Search services:». **Must show:** the sentence and two rows, the phone on one line, and nothing to scroll sideways.

### 7. The header and the filter together
1. At the wide window, on `https://dovira.ddev.site/services/endoscopy/` type `чіпування` into «Search services:». **Must show:** the list with one row.
2. Type `Стери` in the header search and click «Стерилізація лапароскопічно кішки». **Must show:** the whole price list, the page at this row, marked, and no list of other services.

### 8. The statistics
1. On `https://dovira.ddev.site/services/endoscopy/` type `чіпування` into «Search services:» and click on an empty place of the page. **Must show:** the list stays.
2. Run `ddev wp db query "select level, query_text from wp_dovira_search_queries order by id desc limit 1"`. **Must show:** `service` and `чіпування`.

### 9. Not verifiable on this computer — the text
1. Before the next deploy, in wp-admin of dev, Kharkiv and Kyiv open Polylang → Strings and enter the Ukrainian and Russian values of «This service has nothing for “%s”. Found in other services:», keeping `%s` where the typed text stands. **Must show:** after the deploy, the sentence in the language of the page.

## Covered by tests
The check command is green on this branch (317 plugin tests, 585 theme tests, 98 JavaScript tests).
- Item 2: `is listed for exactly what the filter looks for`, `carries the city's phone instead of a missing price`.
- Item 3: `is not asked for while the filter keeps a row here or looks for nothing`, `is no longer listed once the filter finds a row here or is cleared`, `shows nothing when the other services have nothing either`.
- Item 5: `test_outside_a_service_every_found_row_of_the_others_is_answered_and_nothing_else`.
- A request with a wrong service is refused (`test_a_malformed_request_is_refused_and_nothing_is_read`).

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
