# SPRINT 4 — Suggestions while typing (after Sprint 3)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `site-search/sprint-4-suggestions` task branches → `master`
**Goal:** A visitor who types three letters or more into the header search
sees a list under the field: first the price pages, then the price rows
with their prices, then the services, and at the end «Всі результати». A
price row or a service in the list opens the service's price list scrolled
to that row; a query that finds nothing shows the city's phone and
«Записатись». The same list works in the mobile menu.

## Fixed decisions
- DECISIONS "A match is decided on the server by one rule; suggestions ask the server and the two filters stay in the browser over text the server prepared" (2026-12-01): the suggestions are a public read route under `dovira/v1`; the browser decides no match.
- DECISIONS "The feature adds nothing for staff members and leaves the team section of the results page as it is" (2026-12-01): no employee is ever suggested.
- DECISIONS "Every search is recorded from the browser through one public REST route" (2026-09-22): the suggestions route records nothing; recording stays with `search-stats`.
- DECISIONS "[city-popup] The theme gets Vitest for the unit tests of its JavaScript, run by the check command" (2026-09-23): browser logic is pure modules, the DOM glue is thin.
- DECISIONS "[core] Theme UI strings are Polylang strings keyed in English" (2026-11-12): a module reads its strings from `data-*` attributes.
- Theme `CLAUDE.md`: every REST route sets an explicit `permission_callback`; REST routes under `dovira/v1` are a test-critical zone.

## Steps
<!-- Ordered by dependency. One step = one /plan-step → /do-step → /close-step
     cycle and must fit one working session. Every step has all four
     subsections, even if a subsection is "—". The checkbox in the heading is
     ticked by /close-step. Which documents a step updates is not written
     here — /plan-step derives it from the tasks by the Write index of
     docs/CONTRACTS.md. -->

### [x] Step 1 — The suggestions route
- **Tasks:**
  - `GET dovira/v1/site-search/suggestions` with the query and the language, registered in `inc/rest-api.php` — touches shared code.
  - The answer holds three groups in this order: price pages (title, parent service, price or «від» price or none), price rows (title, service, this city's price or none, the address of the service's price list at that row), services (title, the number of matching prices, the address at the first matching row), and the address of the results page.
  - A query shorter than three letters, or made only of ignored words, is answered with nothing; the size of each group and the shortest query are filter values.
- **Tests:** the groups come in the order price pages, price rows, services; a query under three letters returns no group; a row not offered in this city is never suggested; a row without a price here carries no amount; a service is suggested when its title or one of its rows is found; a malformed request is refused and nothing is read.
- **Verification (manual):** open `/wp-json/dovira/v1/site-search/suggestions?q=стери&lang=uk` on the local site: the price pages of Sprint 3, then rows with prices, then services; `q=ст` gives an empty answer.
- **Depends on:** — (Sprint 3 closed)

### [x] Step 2 — The list under the header search
- **Tasks:**
  - A browser module that asks the route after a short pause in typing, drops an answer that is older than the field's text, and renders the list under the desktop field and inside the mobile menu — touches shared code (`template-parts/header/site-header.php`, `source/scripts/app.js`).
  - The list marks the typed letters in each title, shows «за телефоном» for a row without a price, ends with «Всі результати», and for an empty answer shows the city's phone and «Записатись» (the booking dialog without a row).
  - Arrow keys move through the list, Enter opens the marked item or the results page, Escape and a click outside close it.
  - A chosen suggestion is recorded through `recordSearch()` of `search-stats` as a header search with the number of suggestions shown.
- **Tests:** an answer for an older text is never shown; the order of the rendered groups is the order of the answer; Enter with nothing marked goes to the results page; the list closes on Escape.
- **Verification (manual):** type «Стери» in the header search: `Suggestions--found--desktop`; in the mobile menu: `Suggestions--found--mobile`; type «паспорт»: `Suggestions--nothing-found`; «Всі результати» opens the results page of the typed query; a price page in the list opens that page.
- **Depends on:** Step 1

### [x] Step 3 — A suggestion opens the price list at its row
- **Tasks:**
  - Each row of a service's price list has an address of its own within the page — touches shared code (`single-service.php`).
  - A page opened at a row's address scrolls to the row and marks it, also when the row is in a price list tab that is not the first.
  - The service tiles of the results page lead to the first found row of their service.
- **Tests:** the address of a row is the same in the route's answer and on the price list; a page opened without a row's address marks nothing.
- **Verification (manual):** choose a price row among the suggestions of «Стери»: the service's page opens scrolled to that row, marked as on `Service--row-highlighted`; choose a service: its page opens at its first matching row; open the service from the menu: no row is marked.
- **Depends on:** Step 2
