# Verification — site-search, Sprint 2, Step 2: The button and the dialog

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-2-booking`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- Your own administrator account of the local site. You type its password yourself.
- Two browser windows: an ordinary one signed in to wp-admin, and a private one as a visitor.
- A terminal.
- The mockups, opened by double click, in `docs/features/site-search/design/site-search-v1/`: `BookingDialog--form--desktop.html`, `BookingDialog--form--mobile.html`, `BookingDialog--error.html`, `BookingDialog--sent.html`.
- About twenty minutes.
- This computer holds the forms «Контактна форма» and «Контактна форма RU». The settings hold the two choices you saved in Step 1 in a shape the site cannot use, so no button is shown until you choose again (item 1). Nothing has to be installed and the front-end files are built.
- This computer lacks the Telegram bot's key, so no Telegram message is sent from here, and the Ukrainian and Russian texts of the new labels, so they are in English until item 6.

## What was built
- Each price row of the search results has the button «Записатись» (in English here: «Book an appointment»).
- The button opens a window over the page with the heading «Запис на прийом» («Booking an appointment»), the row's title and price, and the contact form of the page's language.
- A row without a price shows the city's phone in the window.
- The window closes by ×, by a click outside it and by Escape. A click inside it does not close it.
- After the form is sent the window says «Дякуємо!» («Thank you!») with the row and the button «Закрити».
- The request in wp-admin names the row in «Price row».
- A language whose settings name no form, or name one that was deleted, shows no button and no window.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- Your answer A is taken: the setting of Step 1 saved the form's title instead of its id, and that is repaired here.
- **Correction to the Step 1 guide:** the setting there did not work, although the screen looked right, and its statement about the hidden inputs held only for a value I put in directly.
- The form is your contact form as it is, with its own labels, one column and the black button; the mockup draws another one.
- The messages of a missing answer are the contact form's own.
- Under the form stands the reCAPTCHA notice that the site's contact form block already prints, because the site hides reCAPTCHA's own badge. The mockup does not draw it.
- A row without a price shows «Дізнатись ціну: {phone}» in the window, where the mockup draws only an amount.
- The price column of a row is 160 wide instead of 150, so that a phone fits on one line.
- English labels are longer than «Записатись», so the button has two lines here until item 6.

## What I saw myself
- In a browser, with the forms switched on for the check by a temporary file that I removed afterwards, I searched «вакцинація» at desktop width and at 500 points: the buttons, the window for both rows, the refused empty form with its messages, closing by Escape, by a click outside and by ×, staying open on a click inside, and reopening for the other row.
- I saw the «Thank you!» state by imitating the form's answer, not by sending a form.
- I sent no filled form, so no request was saved, and the settings were not changed.
- With the settings as they are, the results page shows no button.
- I could not make the window as narrow as a phone (390 points).

## Items

### 1. Choose the forms again
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-2-booking`.
2. In the private window open `https://dovira.ddev.site/?s=стерилізація`. **Must show:** 18 price rows without any button.
3. In the ordinary window sign in, open `https://dovira.ddev.site/wp-admin/themes.php?page=acf-options-settings&lang=uk`, tab «Booking», choose «Контактна форма» and press Update. **Must show:** the page saved, with «Контактна форма» chosen.
4. Open `https://dovira.ddev.site/wp-admin/themes.php?page=acf-options-settings&lang=ru`, tab «Booking», choose «Контактна форма RU» and press Update. **Must show:** the page saved, with «Контактна форма RU» chosen.
5. In the private window reload `https://dovira.ddev.site/?s=стерилізація`. **Must show:** a pink button «Book an appointment» in each of the 18 rows.

### 2. The window
1. Press the button of the first row, «Стерилізація лапароскопічно кішки». **Must show:** the window as on `BookingDialog--form--desktop.html`, with the row's title and «3500 UAH», and your contact form under it.
2. Press Escape. **Must show:** the window closed.
3. Press the button of the last row. **Must show:** the window with «Стерилізація суки: 6 категорія – собаки вагою від 40 до 60 кг» and «8700 UAH».
4. Click inside the window, on the grey line with the row. **Must show:** the window still open.
5. Click on the dark page outside the window. **Must show:** the window closed.
6. Open it again and press ×. **Must show:** the window closed.
7. Search `вакцинація` and press the button of «Вакцинація в розпліднику». **Must show:** the window with that row and «Get a price: +38 (068) 079-39-82».
8. Use the browser's phone view (390 wide), and open the window from a row. **Must show:** the window as on `BookingDialog--form--mobile.html`, nothing needing a sideways scroll; the button in the row is as wide as the row.

### 3. A refused form
1. At desktop width open the window from a row and press «Надіслати» with every field empty. **Must show:** messages at the name and the phone and a pink message under the form, as on `BookingDialog--error.html`; the window stays open with the same row.
2. In the ordinary window open `https://dovira.ddev.site/wp-admin/edit.php?post_type=conversation`. **Must show:** no new request.

### 4. A sent form
1. In the private window search `стерилізація`, press the button of the first row, fill in the name `Перевірка запису` and a phone, and press «Надіслати». **Must show:** the window as on `BookingDialog--sent.html`: «Thank you!», the text, the row with its price and «Закрити». If the form answers with a spam notice instead, this computer's reCAPTCHA refused it: say so; the request is still saved and bullets 3–4 still hold.
2. Press «Закрити», then the button of another row. **Must show:** the form again, empty, with the other row and no message.
3. In the ordinary window reload the list of requests. **Must show:** one new request, «Перевірка запису | {the phone}».
4. Open it. **Must show:** in «Price row»: «Стерилізація лапароскопічно кішки — Ендоскопія».
5. The Telegram message is not verifiable on this computer. After the deploy, the same request on an install with the bot's key **Must show:** the message with a second line «Запис на: {the row}».

### 5. Without a form there is no button
1. In the ordinary window open the Ukrainian settings (address of item 1.3), tab «Booking», clear the choice and press Update. **Must show:** nothing chosen.
2. In the private window reload `https://dovira.ddev.site/?s=стерилізація`. **Must show:** 18 rows without any button.
3. Open `https://dovira.ddev.site/ru/?s=стерилізація`. **Must show:** the rows in Russian, with buttons; the window holds the Russian form.
4. Choose «Контактна форма» in the Ukrainian settings again and press Update. **Must show:** the buttons back on the Ukrainian page.

### 6. The texts
1. In wp-admin open Languages → Translations and enter: «Booking an appointment» → `Запис на прийом` / `Запись на приём`; «Thank you!» → `Дякуємо!` / `Спасибо!`; «Your request has been received. The administrator will call you to agree on the time.» → `Заявку отримано. Адміністратор зателефонує вам, щоб узгодити час.` / `Заявка получена. Администратор позвонит вам, чтобы согласовать время.`; «Book an appointment» → `Записатись` / `Записаться`. **Must show:** the saved values.
2. Reload the results page and open the window. **Must show:** «Записатись» on one line in the button and «Запис на прийом» in the window.

## Covered by tests
The check command is green on this branch (317 plugin tests, 510 theme tests, 62 JavaScript tests).
- Item 1: a choice is saved by the form's id (`test_the_setting_stores_the_id_of_the_chosen_form`).
- Item 2: the row a button carries is the row the window shows and the form sends, and another row replaces the first (`booking-logic.test.js`); a click inside does not close, one outside does (`tests/js/city-popup/logic.test.js`).
- Item 4: the thanks and the form again after it (`booking-logic.test.js`).
- Item 5: no form, no button (`test_without_a_form_no_button_is_printed`); the window is printed once, only where a button is (`test_the_dialog_is_printed_once_and_only_where_a_button_is`).

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
