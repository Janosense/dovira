# Verification — site-search, Sprint 2, Step 1: A request carries its price row

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-2-booking`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- Your own administrator account of the local site. You type its password yourself.
- Two browser windows: an ordinary one signed in to wp-admin, and a private one as a visitor.
- A terminal.
- About fifteen minutes.
- This computer holds the six forms of the site, among them «Контактна форма» (Ukrainian) and «Контактна форма RU» (Russian). No form is named in the settings yet. Nothing has to be installed and no database change is waiting.
- This computer lacks the Telegram bot's key, so no Telegram message is sent from here. The message is seen on an install that has it, after the next deploy.

## What was built
- «Settings» in wp-admin (Appearance → Settings) has a tab «Booking» with a choice of the form the booking dialog will show, separately for Ukrainian and Russian. It is empty at first.
- A request sent with that form is saved like any contact-form request, whichever form it is.
- A request can carry the price row it was made from. The row is saved with the request, stands in its own field «Price row» on the request's screen, and is a line «Запис на: …» in the Telegram message.
- Nothing fills the row yet: the «Записатись» button and the dialog come in Step 2. Until then every request has an empty price row.
- On this computer, a form refused for a missing answer no longer becomes a request.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- Your question of the plan is taken as recommended: a refused form leaves no request on this computer either.
- On this computer a form still becomes a request when its email cannot be sent or when the spam check refuses it, because the live site's spam check (reCAPTCHA) may not work on the local address. The plan and my message named only the email. On the live sites nothing changes: only a form that was sent becomes a request.
- The price row is saved as «{title} — {service}», for example «Стерилізація лапароскопічно кішки — Ендоскопія».
- The wording «Запис на:» in the Telegram message is mine.
- The labels «Booking», «Booking form» and «Price row» in wp-admin are in English, like the other labels of these screens.
- The documents now also name the two Russian forms the site already knew.

## What I saw myself
- On the local site I made one refused and one accepted submission of the contact form with a price row, from the terminal, and undid both. The refused one left no request. The accepted one was saved with the row, apostrophe and quotation marks as typed and without the bold tags I had put in.
- The Telegram message for it ended with the line «Запис на: …»; nothing was sent, because this computer has no bot key.
- With the contact form named in the setting, the form carried the two hidden inputs of a price row and the franchise form did not.
- The home page in both languages and the contacts page answered normally.
- I did not sign in to wp-admin and did not send a form from a browser.

## Items

### 1. The setting
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-2-booking`.
2. In the ordinary window sign in at `https://dovira.ddev.site/wp-admin/` and open `https://dovira.ddev.site/wp-admin/themes.php?page=acf-options-settings&lang=uk`. **Must show:** the page «Company Settings» with the tabs «Contacts», «Social links» and «Booking».
3. Open the tab «Booking». **Must show:** one field «Booking form», with nothing chosen, offering six forms.
4. Choose «Контактна форма» and press Update. **Must show:** the page saved, with «Контактна форма» chosen.
5. Open `https://dovira.ddev.site/wp-admin/themes.php?page=acf-options-settings&lang=ru`, tab «Booking». **Must show:** nothing chosen, because Russian has its own choice.
6. Choose «Контактна форма RU» and press Update. **Must show:** the page saved, with «Контактна форма RU» chosen.
7. Open the Ukrainian address of bullet 2 again, tab «Booking». **Must show:** «Контактна форма» still chosen.

### 2. The ordinary contact form works as before
1. In the private window open `https://dovira.ddev.site/contacts/` and find the form with «Ваше імʼя *». **Must show:** the form as you know it, with no new visible field.
2. Fill in the name `Перевірка`, the phone and the pet's name, and press «Надіслати». **Must show:** an answer under the form. On this computer it may be an error or a spam notice, because email and reCAPTCHA may not work here; that does not fail this item.
3. In the ordinary window open `https://dovira.ddev.site/wp-admin/edit.php?post_type=conversation`. **Must show:** one new request at the top, «Перевірка | {the phone}».
4. Open it. **Must show:** the name, the pet's name, the phone, and an empty field «Price row».

### 3. A refused form leaves no request
1. In the private window reload `https://dovira.ddev.site/contacts/` and press «Надіслати» with every field empty. **Must show:** the fields marked as required, and nothing sent.
2. In the ordinary window reload the list of requests. **Must show:** no new request; «Перевірка» is still the newest.

### 4. The Telegram message (not verifiable on this computer)
1. After the next deploy, send the contact form on an install that has the bot's key. **Must show:** the message in the group's topic as before, without a line «Запис на:». The line itself is seen after Step 2 is deployed.

## Covered by tests
The check command is green on this branch (317 plugin tests, 506 theme tests, 59 JavaScript tests).
- Item 1: each language has its own form, and a form named in either is the booking form (`BookingFormTest`).
- Item 2: a request of the ordinary contact form has an empty price row (`test_a_submission_of_the_ordinary_contact_form_has_no_price_row`).
- Item 3: a refused form leaves no request, on this computer too (`test_a_refused_submission_leaves_no_record`).
- Item 4: the line is escaped, and without a row the message is as before (`test_the_price_row_is_a_line_of_its_own_escaped_for_telegram_html`, `test_the_message_names_the_city_and_links_to_its_own_admin`).
- Not an item of yours: a request is saved with its row before Telegram is called and survives Telegram's failure (`test_a_request_is_saved_with_its_price_row_before_telegram_is_called_and_survives_its_failure`), and the row is plain text (`BookingRowTest`).

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
