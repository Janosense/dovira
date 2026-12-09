# SPRINT 7 — Staff members in the search (after Sprint 6)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `site-search/sprint-7-staff-search` task branches → `master`
**Goal:** A visitor of a city site finds a staff member of that city by the
name or by the position, typed in any letter case and also when a word is
only begun: in the team section of the results page and, up to five, at the
end of the suggestions under the header search. A staff member who is a
draft, or of another city, is found nowhere; a word that is only in a staff
member's page text finds nobody.

## Fixed decisions
- DECISIONS "A staff member is found by name and position on both installs alike, and a draft is found nowhere" (2026-12-09): no install differs in code; the post status and this site's city decide who is shown.
- DECISIONS "A staff member is looked for in the name and the position only, by the one matching rule without misspellings and without the dictionary" (2026-12-09): every word of the query in the name and the position taken together; WordPress's own search and the key-words search no longer supply the team section.
- DECISIONS "A match is decided on the server by one rule; suggestions ask the server and the two filters stay in the browser over text the server prepared" (2026-12-01): the staff search is that rule, with no second one beside it.
- DECISIONS "Staff members come last among the suggestions, at most five, those found by name before those found by position" (2026-12-09): the same order in the team section, which lists every found one.
- DECISIONS "The number of suggested staff members is a default of the suggestions' size filter, not a field in the admin" (2026-12-09): the group's default 5 of `dovira_site_search_suggestions_size`.
- DECISIONS "No mockup is drawn for staff members: a suggested one follows the price row, and the team section keeps its look" (2026-12-09).
- DECISIONS "Every search is recorded from the browser through one public REST route" (2026-09-22): the count of results and a click on a staff member are recorded as before, from what is now shown.

## Steps
<!-- Ordered by dependency. One step = one /plan-step → /do-step → /close-step
     cycle and must fit one working session. Every step has all four
     subsections, even if a subsection is "—". The checkbox in the heading is
     ticked by /close-step. Which documents a step updates is not written
     here — /plan-step derives it from the tasks by the Write index of
     docs/CONTRACTS.md. -->

### [x] Step 1 — Staff members on the results page
- **Tasks:**
  - What a query finds among the staff: the published `employee` posts of this install's `service-city` term whose name and `position` together hold every counted word of the query, by `Matcher` with its misspelling and its dictionary switched off; those found by the name first, then those found by the position, each in the order of the team page.
  - The team section of `search.php` lists what that gives and nothing WordPress's own query or the `key_words` query returned for `employee`; a query that finds only staff members is not an empty results page; the count handed to `ResultsCount::shown()` is of what is listed — touches shared code (`search.php`: `core`, `search-stats`).
- **Tests:** a staff member is found by a name or a position word in any letter case; a word that is only begun finds; a mistyped word finds nobody; a word of a dictionary group finds nobody by its synonym; every word of a query must be in the name and the position of one staff member; a word that is only in the page text finds nobody; a draft is not found; a staff member of another city is not found; name matches come before position matches, each in the team's order.
- **Verification (manual):** on the local Kharkiv site open SearchResults for a surname in lower case, for its first four letters and for the beginning of a speciality written in a position: the team section shows those staff members, the ones found by name first; search a word that stands only in a staff member's description, and «хирург»: no team section; make one found staff member a draft, and untick this city for another: neither is listed.
- **Depends on:** — (Sprint 6 closed)

### [x] Step 2 — Staff members in the suggestions
- **Tasks:**
  - `Suggestions::find()` answers a third group, `employees`, after `prices`: the staff members Step 1 finds, in its order, each with the name, the position, the address of the staff member's page and the post; its size is the default 5 of `dovira_site_search_suggestions_size`; the list of what the other services have, asked by a price-list filter, never holds it — touches what the feature exposes.
  - The suggestions list prints the group under the caption «Команда» (the site's string `Team`), an item built after the price row — the name where the title is, the position where the service is, no price — reached by the keyboard as the other items are, in the header search and in the mobile one — touches shared code (`template-parts/header/site-header.php`, `inc/utils/polylang-string-translations.php`).
  - A click on a suggested staff member is recorded with the kind `employee`, and the number of suggestions a left query is recorded with counts the staff members shown — touches shared code (`search-stats`).
- **Tests:** staff members are suggested after the price rows; no more than the group's size are suggested, the first of the order; a query that finds only staff members suggests them; the list of what the other services have holds no staff member; a click on a suggested staff member is recorded as one on a staff member.
- **Verification (manual):** on the local Kharkiv site type the beginning of a speciality in the header search: Suggestions shows the prices and, under «Команда», the staff members with name and position, and one of them opens the staff member's page; type «лікар»: at most five staff members, while SearchResults for it lists all; the same in the mobile search; in a service's price-list filter type a surname: no staff member is offered.
- **Depends on:** Step 1
