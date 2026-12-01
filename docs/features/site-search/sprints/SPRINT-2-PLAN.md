# Step plans — site-search, Sprint 2

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 2, Step 1: A request carries its price row   (status: implemented, awaiting verification)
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
