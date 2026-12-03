# Verification — site-search, Sprint 3, Step 1: The template and the row's field

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-3-price-pages`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- Your own administrator account of the local site. You type its password yourself.
- Two browser windows: an ordinary one signed in to wp-admin, and a private one as a visitor.
- A terminal.
- The mockups, opened by double click, in `docs/features/site-search/design/site-search-v1/`: `PricePage--price--desktop.html`, `PricePage--price--mobile.html`, `PricePage--several-prices.html`, `PricePage--no-price.html`, `BookingDialog--form--desktop.html`.
- Any picture in the media library.
- About thirty minutes.
- The guide uses the service «Ендоскопія» (`https://dovira.ddev.site/wp-admin/post.php?post=60&action=edit`), rows 22–25. This computer knows one city, Харків, and all rows of this service are ticked for it, so saving it here loses nothing. Saving a service with rows ticked for Київ would lose those ticks in this computer's copy.
- This computer holds no price page yet. The «Booking» setting still holds the two old choices, so «Записатись» is not shown until item 1.
- This computer lacks the Ukrainian texts of «Home», «Services», «Prices», «Get a price», «from», «UAH» and «Book an appointment», so these stand in English here. The address and schedule labels are in Ukrainian.
- The front-end files are built. Nothing has to be installed.

## What was built
- A page of the «Послуги» section can be made on the template «Сторінка ціни». On that template the edit screen shows two fields, «Lead text» and «Picture», both optional, instead of the service's own fields.
- Every price row has the new choice «Price page». It offers only pages on that template, in the language of the copy being edited.
- The page shows the path through its service, the title, the lead text, the price of the row that names it with the row's description, this city's address and clinic schedule, «Записатись», the city's phone and the picture. Below come the page's own blocks.
- Named by several rows, the page shows «від» and the lowest price, and the table of those rows.
- Named only by rows without a price here, it shows the city's phone instead of an amount.
- Named by no row, it shows no price and no «Записатись».
- The price comes from the price list, so a changed price changes the page.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- With several prices the box shows the description of the cheapest row, and the table shows only names and prices, as the mockup draws it.
- «Записатись» on a page with several prices is for the first of its rows in the price list, as the sprint says. This is not always the cheapest one.
- With no row naming the page (not drawn), the address, the schedule and the phone stay.
- The schedule is labelled «Графік роботи», as elsewhere on the site, not «Графік».
- On a phone the title is a little smaller than on the mockup: it follows the site's own heading sizes.
- Without a picture the text takes the whole width. A very tall picture is cropped at desktop width.
- The page's content is meant for the clinic's own blocks. Plain paragraphs, such as those of «Стерилізація кішки в Києві», run from edge to edge on this template, as they do on «Sub-Service».
- In the price table of the edit screen the column names do not stand over their own columns, because the hidden price column takes a heading but no place. It was so before. The new choice is the drop-down «Вибрати» between the link button and the city tick.
- The row does not link to its page yet. That is Step 2.

## What I saw myself
- In a browser I looked at the page with one price, with several prices, without a price and without a row, at desktop width and at 390 points wide, with and without a picture. For this I made «Стерилізація кішки в Києві» look like a price page through a temporary file, which I removed. I saved nothing.
- I opened the booking window from such a page: it held the row and the phone.
- I opened the edit screen of «Ендоскопія» and saw the new drop-down in each row. I did not create or save a page in wp-admin.
- I ran the choice's own query against the Sub-Service pages: for a Ukrainian service it gave the two Ukrainian ones, for a Russian service the two Russian ones.
- The results of «стерилізація» still list 18 rows and the price list of «Ендоскопія» 27.
- I did not see a Russian price page in a browser.

## Items

### 1. Create a price page
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-3-price-pages`.
2. Open `https://dovira.ddev.site/wp-admin/themes.php?page=acf-options-settings&lang=uk`, tab «Booking», choose «Контактна форма» and press Update; do the same with «Контактна форма RU» on `https://dovira.ddev.site/wp-admin/themes.php?page=acf-options-settings&lang=ru`. **Must show:** both saved.
3. Open `https://dovira.ddev.site/wp-admin/post-new.php?post_type=service&lang=uk`. Title `Перевірка ціни`; in the right panel «Предок» choose «Ендоскопія» and «Шаблон» choose «Сторінка ціни». **Must show:** below, under «Мета-бокси», the group «Price page» with «Lead text» and «Picture», and no «Prices».
4. Enter the lead text `Планова операція, додому того ж дня.`, choose a picture, add one block «Rich text» with any text, and publish. **Must show:** the page published.
5. Open the page in the private window: `https://dovira.ddev.site/services/endoscopy/` followed by the address part the editor shows. **Must show:** the path «Home › Services › Ендоскопія › Перевірка ціни», the title, the lead text, the address, the schedule, the phone button, the picture and your block; no price and no «Book an appointment».
6. Click «Services» and «Ендоскопія» in the path. **Must show:** the services page and the service.

### 2. One price
1. Open `https://dovira.ddev.site/wp-admin/post.php?post=60&action=edit`, row 22 «Стерилізація лапароскопічно кішки», and open the drop-down «Вибрати». **Must show:** only «Перевірка ціни».
2. Choose it and save. In the private window reload the page. **Must show:** as on `PricePage--price--desktop.html`: «3500 UAH», the row's description beginning «Додатково оплачуються», the address «вул. Клочківська, 191 Д», «Ветклініка цілодобово», «Book an appointment» and «+38 (068) 079-39-82».
3. Use the browser's phone view (390 wide). **Must show:** as on `PricePage--price--mobile.html`; nothing needs a sideways scroll.
4. Press «Book an appointment». **Must show:** the window of `BookingDialog--form--desktop.html` with «Стерилізація лапароскопічно кішки» and «3500 UAH».
5. Change the price of row 22 to `3600`, save and reload the page. **Must show:** «3600 UAH». Put `3500` back and save.

### 3. Several prices
1. In rows 23, 24 and 25 (4000, 5000 and 6300) choose «Перевірка ціни» too and save. Reload the page. **Must show:** as on `PricePage--several-prices.html`: «from 3500 UAH», and below «Prices:» with the four rows, each with «Харків» and its price.
2. Press «Book an appointment». **Must show:** the window with «Стерилізація лапароскопічно кішки».
3. Untick «Харків» in row 25, save and reload. **Must show:** three rows in the table. Tick it again and save.

### 4. No price
1. In rows 22, 23 and 24 remove the page (× in the drop-down). In row 25 leave it and clear the price, noting that it was `6300`. Save and reload the page. **Must show:** as on `PricePage--no-price.html`: «Get a price:» and the phone instead of an amount; «Book an appointment» and the phone button stay.
2. Put `6300` back, choose «Перевірка ціни» in row 22 instead of row 25, and save. **Must show:** the page with «3500 UAH».

### 5. The Russian page
1. In the list `https://dovira.ddev.site/wp-admin/edit.php?post_type=service&lang=uk` press + in the Russian column of «Перевірка ціни». Title `Проверка цены`, «Предок» «Эндоскопия», «Шаблон» «Сторінка ціни». Publish. **Must show:** the page published.
2. Open `https://dovira.ddev.site/wp-admin/post.php?post=1646&action=edit`, row 22 «Стерилизация лапароскопически кошки», and open the drop-down. **Must show:** only «Проверка цены».
3. Choose it, save, and open the Russian page in the private window. **Must show:** «3500», the Russian address «ул. Клочковская, 191 Д», «Ветклиника круглосуточно», and the path leading to `/ru/uslugi/` and to «Эндоскопия».
4. Press the booking button. **Must show:** the window with the Russian row and the Russian form.

### 6. What stays as it was
1. Open `https://dovira.ddev.site/services/endoscopy/`. **Must show:** 27 rows, as before.
2. Open `https://dovira.ddev.site/?s=стерилізація`. **Must show:** 18 rows, now with the booking button.
3. Open `https://dovira.ddev.site/wp-admin/post.php?post=482&action=edit` («Вакцінація», a Sub-Service). **Must show:** no service fields, as before, and no «Price page» group. Leave without saving.
4. Keep «Перевірка ціни» and «Проверка цены» with their rows: Step 2 is verified on them. They exist only on this computer.

## Covered by tests
The check command is green on this branch (317 plugin tests, 517 theme tests, 62 JavaScript tests).
- Items 2.1 and 5.2: the choice offers pages on the template in the copy's language (`test_a_row_names_a_page_on_the_template_in_its_copys_language`).
- Item 1.5: no row, no price and nothing to book, the city stays (`test_a_page_no_row_names_has_no_price_and_nothing_to_book`).
- Item 2: one row's price and description (`test_a_page_named_by_one_row_shows_its_price`).
- Item 3: the lowest price, all the rows, the first row for booking (`test_a_page_named_by_several_rows_shows_the_lowest_and_lists_them_all`); another city's row (`test_a_row_of_another_city_does_not_count`).
- Item 4: the phone (`test_a_row_without_a_price_here_gives_the_phone`).
- Item 5: the Russian rows with the Ukrainian prices and the Russian contacts (`test_a_russian_page_is_named_by_the_russian_rows_with_the_ukrainian_prices`).

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
