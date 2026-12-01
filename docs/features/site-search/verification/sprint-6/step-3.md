# Verification — site-search, Sprint 6, Step 3: The empty results page

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-6-empty-page`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- An ordinary browser window signed in to `https://dovira.ddev.site/wp-admin/` as an administrator, with your own password.
- A private window for the site itself.
- A terminal.
- About fifteen minutes.
- This computer holds no popular service: the ones I tried are removed. Your two dictionary groups are in place, and both languages name a booking form. Nothing has to be installed.
- The labels of the site stand in English here: «Nothing found» («Нічого не знайшли»), «Book an appointment» («Записатись»), «Popular services» («Найпопулярніші послуги»).

## What was built
- The tab «Search» of «Settings» in wp-admin has a third list, «Popular services»: the services staff choose, in the order they put them.
- A search that finds nothing shows a white block: «Nothing found», a sentence beneath it, «Book an appointment», and this city with its first phone.
- Under it stand the chosen services as tiles. Without a chosen service that part is absent.
- The Russian site shows the Russian copies of the services.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The list is kept in the Ukrainian «Settings» and works on the pages of both languages. The Russian «Settings» show the explanation only, without the list.
- Only published Ukrainian services are offered, without price pages and without the services inside another one, as on the results page.
- A chosen service that is not published in the language of the page is skipped.
- A results page with a quick-link card only is not empty, so it shows the card and not this block (your answer in Step 1).
- Where an install names no booking form, the button is absent; where the contacts have no phone, the phone is.
- A tile of the results no longer prints a hidden copy of its title that nothing read; it looks as before.
- The mockup draws the block for a wide screen only. On a phone the phone stands under the button.
- The labels of the list in wp-admin are in English, as on the other tabs.

## What I saw myself
- In Chrome, signed in on the local site: the empty page for «паспорт для собаки» at full width and at 390 px on the Russian site; the dialog it opens, without a price row; the list in the Ukrainian «Settings» with three services and its choice of 34; the Russian «Settings» without the list. I measured the block at 390, 320, 768 and 1024 px: nothing is wider than the page.
- From the terminal: the empty page in both languages, and «вакцинація» without the block. The services were put in and removed from the terminal; I did not press «Оновити».
- I did not send the form: it would leave a real request in the local database.
- The language filter at the top of wp-admin stands at «Українська». My visits added a few searches to the statistics of this computer.
- I did not see the production sites.

## Items

### 1. The branch
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-6-empty-page`.
2. In the private window open `https://dovira.ddev.site/?s=паспорт для собаки`. **Must show:** the white block «Nothing found» with the sentence, the violet button «Book an appointment» and, beside it, «Харків» and «+38 (068) 079-39-82»; no «Popular services».

### 2. The popular services
1. In wp-admin choose «Українська» in the language filter at the top, then open «Вигляд» → «Settings» → the tab «Search». **Must show:** under the quick links, «Popular services» with an explanation, and a list of services on the left with nothing chosen on the right.
2. Type `сте` in its search field. **Must show:** services only, among them no «Стерилізація кішки в Києві» and no «Перевірка ціни».
3. Clear the field, choose «Лабораторія: дослідження крові», «Приймальне відділення» and «Діагностика: УЗД, ЕХОкГ, тонометрія, ЕКГ», and press «Оновити». **Must show:** the page saved, the three on the right in this order.
4. In the private window open `https://dovira.ddev.site/?s=паспорт для собаки`. **Must show:** under the block, «Popular services» with three tiles in this order, each with its picture and number of prices.
5. Press the tile «Приймальне відділення». **Must show:** the page of that service.
6. Open `https://dovira.ddev.site/ru/?s=паспорт для собаки`. **Must show:** «Харьков» with the phone, and the tiles «Лаборатория: исследование крови», «Приёмное отделение» and «Диагностика: УЗИ, ЭХОкГ, тонометрия, ЭКГ».
7. In wp-admin choose «Русский» and open «Settings» → «Search». **Must show:** three explanations and no list.

### 3. The booking
1. In the private window open `https://dovira.ddev.site/?s=паспорт для собаки` and press «Book an appointment». **Must show:** the dialog «Booking an appointment» without a price row, with the contact form.
2. Fill the required fields with test data of your own and press «Надіслати». **Must show:** «Thank you!» without a price row.
3. In wp-admin open «Conversations». **Must show:** the new request with what you typed, and its price row empty.

### 4. A page that found something
1. Open `https://dovira.ddev.site/?s=вакцинація`. **Must show:** the results as in Step 2, and no «Nothing found».
2. In «Settings» → «Search» (Українська) add a quick link with the words `паспорт для собаки` and the page «Контакти», press «Оновити», and open `https://dovira.ddev.site/?s=паспорт для собаки`. **Must show:** the card «Контакти» and no «Nothing found».
3. Remove that quick link and press «Оновити», then open the same address. **Must show:** «Nothing found» again.

### 5. A service that is gone
1. In «Services» (Українська) set «Лабораторія: дослідження крові» to a draft by quick edit, and open `https://dovira.ddev.site/?s=паспорт для собаки`. **Must show:** two tiles, «Приймальне відділення» first.
2. Set it back to published and open the same address. **Must show:** three tiles.

### 6. A phone
1. Open `https://dovira.ddev.site/?s=паспорт для собаки` in a window narrowed to the width of a phone. **Must show:** the phone under the button, the tiles one below another, nothing wider than the screen.

### 7. The statistics
1. In a terminal run `curl -skG https://dovira.ddev.site/ --data-urlencode "s=паспорт для собаки" | grep -o 'data-search-stats-results="[0-9]*"'`. **Must show:** `data-search-stats-results="0"`.

### 8. An empty list
1. In «Settings» → «Search» remove the three services and press «Оновити», then open `https://dovira.ddev.site/?s=паспорт для собаки`. **Must show:** the message, the button and the phone only.

## Covered by tests
The check command passed: 317 plugin tests, 610 theme tests, 98 JS tests.
- Items 1.2, 4.1: the block only when nothing is listed (`test_it_is_offered_only_when_nothing_is_listed`).
- Item 1.2: this city's first phone (`test_the_phone_is_the_first_of_this_city`).
- Item 2.2: what is offered (`test_only_published_ukrainian_tiles_are_offered`).
- Items 2.4, 8: the chosen services as tiles, or none (`test_the_popular_services_are_those_chosen`).
- Items 2.4, 2.6: their order and language (`test_the_chosen_services_come_in_their_order_and_in_the_language_of_the_page`, `test_the_list_is_the_ukrainian_one_in_either_language`).
- Item 3.1: a button without a row (`test_the_button_is_for_no_row_and_absent_without_a_form`).
- Item 5.1: a service not published is skipped (`test_a_service_that_is_not_published_in_the_language_is_left_out`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, expected and got, or `/fix-step <what failed>`; the fix lands on this branch.
