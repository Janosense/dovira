# SPRINT 2 — «Записатись» on a found price (after Sprint 1)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `site-search/sprint-2-booking` task branches → `master`
**Goal:** A visitor who found a price row presses «Записатись», fills the
contact form in a dialog and sends it; staff see the request among the
conversations and in Telegram with the price row it was made from. An
install whose settings name no form shows no button. The sprint is
deployable on its own once it is on `main`.

## Fixed decisions
- DECISIONS "«Записатись» opens the existing contact form in a dialog, the price row's title travels with the submission, and the form shown is a setting" (2026-12-01).
- DECISIONS "The question is a native `<dialog>` printed only on blog pages; the click handler reads everything from its data attributes" (2026-09-23): the booking dialog is a native `<dialog>` too.
- DECISIONS "[core] Theme Telegram secrets are `wp-config.php` constants" and "[core] Form notifications also go to one fixed thread named in `wp-config.php`" (2026-10-20): the notification goes through `dovira_telegram_notify()`.
- DECISIONS "[core] Theme UI strings are Polylang strings keyed in English" (2026-11-12).
- CLAUDE.md → Domain invariants 1 and 2: the record is saved before Telegram is called, and a submission missing a required answer leaves no record.
- TECH-STACK → ANTI-PATTERNS: a Contact Form 7 form id is never written into a hook or a template; a `<dialog>`'s backdrop click is tested with `isOutside()`; `::backdrop` takes a written colour.

## Steps
<!-- Ordered by dependency. One step = one /plan-step → /do-step → /close-step
     cycle and must fit one working session. Every step has all four
     subsections, even if a subsection is "—". The checkbox in the heading is
     ticked by /close-step. Which documents a step updates is not written
     here — /plan-step derives it from the tasks by the Write index of
     docs/CONTRACTS.md. -->

### [x] Step 1 — A request carries its price row
- **Tasks:**
  - The setting `booking_form` on the «Settings» options page, per language: the Contact Form 7 form the dialog prints — touches shared code (`inc/acf/fields/option-page-settings.php`).
  - A submission of the form named in the setting is a contact-form submission for the pipeline, beside the forms it already knows — touches shared code (`inc/utils/conversation.php`), a test-critical zone.
  - The theme adds the hidden fields of the price row (its title and its service) to the form without an edit in the Contact Form 7 admin; the pipeline saves them in the new `conversation` field `price_row` and adds a line to the Telegram message.
  - The `conversation` edit screen shows `price_row`.
- **Tests:** a submission of the form named in the setting becomes a conversation; its price row is saved before Telegram is called; a Telegram failure does not lose the record; a submission of the ordinary contact form has an empty price row; a price row is stored as plain text; the Telegram line is escaped by the rule for Telegram messages.
- **Verification (manual):** in wp-admin → «Settings» choose the contact form for the dialog in both languages; send the ordinary contact form from a page — the conversation and the Telegram message look as before.
- **Depends on:** — (Sprint 1 closed)

### [ ] Step 2 — The button and the dialog
- **Tasks:**
  - One `<dialog>` per page with the heading «Запис на прийом», the place for the row's title and price, and the form of the current language, printed only on a page that prints a «Записатись» button and only when the setting names a form.
  - «Записатись» in each price row of `search.php` — touches shared code — carrying the row's title, service and price in data attributes.
  - A browser module in `source/scripts/features/site-search/`: the button opens the dialog and fills the row and the hidden fields; the close button, the backdrop and Escape close it; a sent form shows the thanks state.
  - Styles in `source/styles/features/site-search/` from the existing `.button`, `contacts-form7` and dialog rules.
- **Tests:** the row a button carries is the row the dialog shows and the form sends; opening the dialog for another row replaces the first; a click inside the dialog does not close it and a click outside does.
- **Verification (manual):** search «стерилізація» and press «Записатись» in a row: `BookingDialog--form--desktop` (on a phone `BookingDialog--form--mobile`) with that row and its price; send it empty — `BookingDialog--error`, and no conversation appears; fill and send — `BookingDialog--sent`, a conversation with the row appears in wp-admin and the Telegram message names the row; clear the setting — the results page shows no «Записатись».
- **Depends on:** Step 1
