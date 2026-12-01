# Step plans — site-search, Sprint 2

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 2, Step 1: A request carries its price row   (status: closed)
### Branch
`site-search/sprint-2-booking` ← `master`
### Tasks (ordered)
- [x] **1. The setting.** `booking_form` in a tab of its own on the «Settings» options page: a select of the Contact Form 7 forms, empty by default, stored per language; `BookingForm` in `inc/features/site-search/` gives the form of one language and tells whether a form is the one of any language. **Touches shared code — may affect other features:** `inc/acf/fields/option-page-settings.php` (`core`) → `feat(site-search): name the booking form in the settings`
- [x] **2. The row travels with the form.** `BookingForm` adds the hidden fields `price-row` and `price-row-service` through `wpcf7_form_hidden_fields`, only to the form the setting names; `BookingRow` turns what is posted in them into one plain text, «{title} — {service}», empty without a title → `feat(site-search): carry a price row in the booking form`
- [x] **3. The pipeline.** `dovira_wpcf7_submit_action()` takes a submission of the form named in the setting as a contact-form submission and saves its row in the new `conversation` field `price_row` before the notification; `dovira_conversation_telegram_message()` gets a line «Запис на: {row}» when there is one; a form without one of the known inputs gives an empty field. In DDEV a refused submission leaves no record: only `mail_sent` and `mail_failed` make one (Question 1). **Touches shared code — may affect other features:** `inc/utils/conversation.php`, `inc/utils/telegram.php`, `inc/acf/fields/post-type-conversation.php` (`core`, `content-mcp`, which reads conversations, and the plugin `dovira-bridge-conversations`) → `feat(site-search): save the price row of a request and name it in Telegram`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/BookingForm.php`, `BookingRow.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/inc/acf/fields/option-page-settings.php`, `post-type-conversation.php`
- `wp-content/themes/dovira/inc/utils/conversation.php`, `telegram.php`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/BookingFormTest.php`, `BookingRowTest.php`, `BookingRequestTest.php` (new), `tests/Unit/Telegram/ConversationMessageTest.php`
- `docs/ARCHITECTURE.md`, `docs/DATA-MODEL.md`, `docs/features/site-search/FEATURE.md`
### Tests to write
- `BookingFormTest` (Theme unit) — the form of a page's language is the one named in that language; a form named in either language is the booking form, and without a setting none is; only the named form carries the hidden fields
- `BookingRowTest` (Theme unit) — a price row is plain text, with an apostrophe as it was typed; no title gives an empty row
- `BookingRequestTest` (Theme unit, separate processes) — a submission of the form named in the setting becomes a conversation, its price row saved before Telegram is called; a Telegram failure does not lose the record; a submission of the ordinary contact form has an empty price row; a refused submission leaves no record, in DDEV too
- `ConversationMessageTest` (Theme unit) — the price row is a line of its own, escaped for a Telegram message; without a row the message is as before
### Docs to update
- `docs/DATA-MODEL.md` → `options page acf-options-settings` block: `booking_form` (task 1)
- `docs/DATA-MODEL.md` → `conversation` block: `price_row` (task 3)
- `docs/ARCHITECTURE.md` → Flows → Form submission → record → Telegram: the form named in the setting, every form id the hook knows (1692 and 1695 included), the price row, the statuses in DDEV (task 3)
- `docs/features/site-search/FEATURE.md` → Structure: the Booking and the Settings rows (tasks 1, 2)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: `ARCHITECTURE.md` → Flows and `DATA-MODEL.md` name forms 6 and 1430, the code also knows 1692 and 1695 → the replaced blocks name all four
- Docs vs reality: mismatch: the submission is a REST request, where Polylang's current language is not the page's → the setting is read in both languages with `acf/settings/current_language` set for that read
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/acf/fields/option-page-settings.php`, `inc/acf/fields/post-type-conversation.php`, `inc/utils/conversation.php`, `inc/utils/telegram.php` — consuming features: `core`, `content-mcp` (and the plugin `dovira-bridge-conversations`) — approved
- Not locally verifiable: n/a
### Questions / ambiguities
1. On the local site every submission becomes a conversation, also one refused for a missing answer (`|| getenv( 'IS_DDEV_PROJECT' )`), against Domain invariant 2; the step does not name it, and Step 2's check «send it empty — no conversation appears» cannot hold locally while it stands. **A (recommended):** fixed here — in DDEV `mail_sent` and `mail_failed` make a record (task 3 and one rule of `BookingRequestTest`). **B:** left for an `/adhoc`; task 3 and the test lose that part, and Step 2's check is done on another install.
   Resolved: as recommended — A
### Mid-step decisions
- The live site's reCAPTCHA key is active in the local database and may refuse every local form as spam → in DDEV every status but `validation_failed` and `acceptance_missing` makes a record, instead of only `mail_sent` and `mail_failed`.
- A row's title and service are posted slashed and ACF stores what it is given → `BookingRow` unslashes them before they are sanitized.
- `BookingForm` reads the setting with `acf/settings/current_language` set for that read → each language's value is read wherever the request runs.

## Plan — Sprint 2, Step 2: The button and the dialog   (status: implemented, awaiting verification)
### Branch
`site-search/sprint-2-booking` ← `master`
### Tasks (ordered)
- [x] **1. The setting stores the form's id.** `BookingForm::choices()` gives ACF Builder each choice as `[ id => title ]`, the only shape in which it keeps a numeric key, so `booking_form` holds an id (Question 1) → `fix(site-search): store the id of the booking form, not its title`
- [x] **2. The button.** `BookingButton` in `inc/features/site-search/` prints «Записатись» (`Book an appointment`) for a row — its title, service and price or phone in escaped data attributes — when the setting of the page's language names an existing form, and nothing otherwise; `search.php` prints it in each price row. **Touches shared code — may affect other features:** `search.php` (`core`, `search-stats`) → `feat(site-search): offer «Записатись» in a found price row`
- [x] **3. The dialog.** `BookingDialog` prints in `wp_footer`, once, on a page that printed a button, one closed `<dialog>`: the close button, the form view (heading, row, form of the page's language) and the thanks view. New strings `Booking an appointment`, `Thank you!`, `Your request has been received. The administrator will call you to agree on the time.`; «Закрити» is the key already shipped. **Touches shared code — may affect other features:** `inc/utils/polylang-string-translations.php` (every feature) → `feat(site-search): print the booking dialog`
- [x] **4. The browser module and the look.** `booking-logic.js` (pure: what the dialog shows and the form sends, for which row, in which view) and the thin glue `booking.js`, imported last in `app.js` in its own `try`/`catch`; `isOutside()` of `city-popup` for the backdrop; `booking.css` and the row's layout with the button; `npm run build`. **Touches shared code — may affect other features:** `source/scripts/app.js`, `source/styles/app.css`, `assets/` (every feature) → `feat(site-search): open the booking dialog from a price row`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/BookingButton.php`, `BookingDialog.php` (new), `BookingForm.php`, `bootstrap.php`
- `wp-content/themes/dovira/search.php`, `inc/utils/polylang-string-translations.php`
- `wp-content/themes/dovira/source/scripts/features/site-search/booking-logic.js`, `booking.js` (new), `source/scripts/app.js`
- `wp-content/themes/dovira/source/styles/features/site-search/booking.css` (new), `search-results.css`, `source/styles/app.css`, `assets/**`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/BookingButtonTest.php`, `BookingDialogTest.php` (new), `BookingFormTest.php`; `tests/js/site-search/booking-logic.test.js` (new), `tests/js/site-search/.gitkeep` removed
- `docs/features/site-search/FEATURE.md`, `docs/features/city-popup/FEATURE.md`, `docs/DESIGN.md`
### Tests to write
- `BookingFormTest` (Theme unit) — a choice of the setting is keyed by the form's id as the field builder reads it
- `BookingButtonTest` (Theme unit) — a button carries its row, escaped; without a form named in the page's language, or with one that is gone, no button is printed
- `BookingDialogTest` (Theme unit) — the dialog is printed once and only on a page that printed a button
- `booking-logic.test.js` (Theme JS unit) — the row a button carries is the row the dialog shows and the form sends; opening for another row replaces the first; a sent form shows the thanks view with its row, and opening again shows the form. A click inside and a click outside are `isOutside()`'s rule, already held by `tests/js/city-popup/logic.test.js`
### Docs to update
- `docs/features/site-search/FEATURE.md` → Structure: the Booking and the Browser modules rows (tasks 2–4)
- `docs/features/site-search/FEATURE.md` → UI: the BookingDialog row (task 3)
- `docs/features/site-search/FEATURE.md` → Fit → Depends on: `isOutside()` of `city-popup` (task 4)
- `docs/features/city-popup/FEATURE.md` → Fit → Exposes: `isOutside()` (task 4)
- `docs/DESIGN.md` → Components: the booking dialog row (task 4)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: `DATA-MODEL.md` says `booking_form` is a form's id, the code stores its title → task 1
- Design: deviation: `BookingDialog--form` draws a form of its own (labels, two columns, a violet button) → the Contact Form 7 form as it is (brief → Strings)
- Design: deviation: the artboards draw a row with an amount only → a row without a price shows the city's phone in its place (Domain invariant 6)
- Design: deviation: the artboard labels the close button «×» → its accessible name is «Закрити»
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `search.php` — consuming features: `core`, `search-stats`; `inc/utils/polylang-string-translations.php`, `source/scripts/app.js`, `source/styles/app.css` and the built `assets/` — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
1. The setting built in Step 1 stores the chosen form's title instead of its id, so no form counts as named and no button could ever appear; the step does not name the repair. **A (recommended):** task 1 of this step, after which the form is chosen again in «Settings» in both languages. **B:** `/fix-step` first, on a branch of its own; task 1 and its test rule leave this plan.
   Resolved: as recommended — A
### Mid-step decisions
- The site hides reCAPTCHA's badge and the contact form block prints its notice instead → the dialog prints the notice under its form too.
- ACF Builder takes a numeric key of a plain choices array for a position → every choice with a numeric value is given as an array of its own.
- The dialog has no `position` of its own, unlike the city question's: an author's `position: relative` would make a modal dialog scroll with the page → the browser's `fixed` stays.
- A row's price column is 160 px, not the artboard's 150 px, so that a phone stays on one line.
