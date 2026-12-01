# Verification — site-search, Sprint 4, Step 1: The suggestions route

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-4-suggestions`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira`, a terminal, and the local site `https://dovira.ddev.site` running.
- A browser. No account and no password.
- About fifteen minutes.
- This computer holds one price page, «Перевірка ціни» under «Ендоскопія», named by the row «Стерилізація лапароскопічно кішки». It has no Russian copy, so no price page is suggested in Russian.
- This computer holds only the city Харків. No price page here is named by several rows, so «від» cannot be seen; a test proves it.

## What was built
- The site has an address that answers what to suggest for a typed text: first the price pages, then the price rows, then the services, and the address of the results page.
- A price page comes with its service and its price, a price row with its service, its price in Харків and the address of its place in the price list, a service with the number of its found prices.
- Visitors see nothing new yet: the list under the search field is the next step, and the pages do not scroll to a row until the step after it.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- At most three items come in each group. The sprint leaves the number open, and the drawing shows two, three and two.
- The services come with the most found prices first, as they are drawn. The price rows keep the order of the price lists, so for «стери» all three are from «Ендоскопія». Putting exact matches first is Sprint 6.
- A service found only by its title comes too, with the number 0 and the address of its page.
- A page below a service is suggested only when it is a price page. The other ones («Вакцінація», «Докладніше про чіпування», «Стерилізація кішки в Києві») are not, as they have no tile in the results.
- A text longer than 100 characters is refused, as the recording of searches does.

## What I saw myself
- I called the address on the local site in both languages and read every answer named below. An answer took 0.13 to 0.32 seconds.
- I opened nothing in a browser.

## Items

### 1. The branch and the command
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-4-suggestions`.
2. Paste this whole line and press Enter; it makes a short command for this terminal window that prints an answer readably: `ask(){ curl -skG https://dovira.ddev.site/wp-json/dovira/v1/site-search/suggestions --data-urlencode "q=$1" -d "lang=$2" | python3 -c 'import json,sys; print(json.dumps(json.load(sys.stdin), ensure_ascii=False, indent=1))'; }`. **Must show:** no message.

### 2. What is suggested
1. Run `ask стери uk`. **Must show:** three groups in this order: `price_pages`, `prices`, `services`.
2. Look at `price_pages`. **Must show:** «Перевірка ціни», service «Ендоскопія», price 3500.
3. Look at `prices`. **Must show:** three rows of «Ендоскопія», with prices 3500, 4000 and 5000, each address ending in `#price-22`, `#price-23`, `#price-24`.
4. Look at `services`. **Must show:** «Репродуктологія та допомога новонародженим» with count 12, then «Ендоскопія» with count 6.
5. Look at `results` and open that address in the browser. **Must show:** the results page for «стери», with 18 prices.
6. Run `ask стери ru`. **Must show:** the groups `prices` and `services` with Russian titles, the same prices, and addresses with `/ru/`.
7. Run `ask стирилізація uk`. **Must show:** the same items as for «стери», although the word has a mistake.
8. Run `ask перевірка uk`. **Must show:** the page «Перевірка ціни», the row «Стерилізація лапароскопічно кішки» and the service «Ендоскопія» with count 1.
9. Run `ask ендоскопія uk`. **Must show:** only `services`, with «Ендоскопія» and count 0.

### 3. Prices of this city only
1. Run `ask 'в розпліднику' uk`. **Must show:** the row «Вакцинація в розпліднику» with `"price": null`.
2. Run `ask 'фіксація тварини' uk`. **Must show:** one row, «Фіксація тварини на прийомі» with price 200, and not the rows «Фіксація тварини на прийомі: 1 категорії» and «2 категорії», which are offered only in Kyiv.

### 4. Nothing to suggest
1. Run `ask ст uk`. **Must show:** `"groups": []` and `"results": null`.
2. Run `ask 'на до' uk`. **Must show:** the same.
3. Run `ask паспорт uk`. **Must show:** `"groups": []`, and an address of the results page in `results`.

### 5. A wrong request
1. Run `ask стери en`. **Must show:** `site_search_invalid_language` and status 400.
2. Open `https://dovira.ddev.site/wp-json/dovira/v1/site-search/suggestions?lang=uk` in the browser. **Must show:** `site_search_invalid_query` and status 400.

### 6. In the browser
1. Open `https://dovira.ddev.site/wp-json/dovira/v1/site-search/suggestions?q=стери&lang=uk`. **Must show:** the same data as in item 2; some browsers show Ukrainian letters as codes like `\u0421`, which is correct.
2. Open the same address with `q=ст`. **Must show:** `{"groups":[],"results":null}`.

### 7. What stays as it was
1. Open `https://dovira.ddev.site/?s=стерилізація`. **Must show:** the price rows with prices, as before.
2. Open `https://dovira.ddev.site/services/endoscopy/perevirka-cziny/`. **Must show:** the price 3500, as before.
3. Type «стери» in the header search. **Must show:** no list under the field yet; Enter opens the results page.

## Covered by tests
The check command is green on this branch (317 plugin tests, 559 theme tests, 62 JavaScript tests).
- Item 2: the order of the groups (`test_the_groups_come_in_their_order_and_only_those_with_anything`), price pages with a price, with «від» and without one (`test_a_price_page_is_suggested_by_its_title_or_a_found_row_with_its_price`), services (`test_a_service_is_suggested_by_its_title_or_its_rows_and_leads_to_the_first_of_them`), the address of a row (`test_the_address_of_a_row_is_its_place_in_the_copy_shown`), the sizes (`test_the_filters_give_the_sizes_and_the_shortest_query`).
- Item 3: `test_a_row_without_a_price_here_carries_no_amount`, `test_a_row_not_offered_here_is_suggested_nowhere`.
- Item 4: `test_a_query_that_is_too_short_or_holds_only_ignored_words_is_not_searched`, `test_a_short_query_is_answered_with_nothing`.
- Item 5: `test_a_malformed_request_is_refused_and_nothing_is_read`.

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
