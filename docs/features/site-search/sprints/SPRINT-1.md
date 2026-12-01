# SPRINT 1 — Prices in the search (first sprint)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `site-search/sprint-1-prices-in-search` task branches → `master`
**Goal:** On the results page of the header search, «стерилізація»,
«Стерилізація», the Russian «Стерилизация» and the misspelt «стерелізація»
all show the same price rows, in the language of the page and with this
city's price or this city's phone — where today only the spelling of the
row's title finds them. The query in the page's heading is printed safely.
Everything else on the results page works as before, and the sprint is
deployable on its own once it is on `main`.

## Fixed decisions
- DECISIONS "One theme feature carries the search fixes, the booking window and the price pages, and the statistics changes are a new sprint of search-stats" (2026-12-01): the feature is `site-search` in `inc/features/site-search/`; `search.php` is `core` code changed as a task marked "touches shared code".
- DECISIONS "A match is decided on the server by one rule; suggestions ask the server and the two filters stay in the browser over text the server prepared" (2026-12-01): the rule is a domain class tested without WordPress.
- DECISIONS "The matching rule is the theme's own code, with no search plugin and no outside search service" (2026-12-01): no new dependency.
- DECISIONS "The feature adds nothing for staff members and leaves the team section of the results page as it is" (2026-12-01).
- DECISIONS "Every search is recorded from the browser through one public REST route" (2026-09-22): the results page keeps printing the query and the count `ResultsCount::shown()` gives.
- DECISIONS "The tool catalogue speaks ACF field names and block names, prices have their own tools, and a price change mirrors into the Russian copy by row index" (2026-11-05): a Ukrainian row and a Russian row are the same row when they stand at the same position.
- DECISIONS "[core] Theme UI strings are Polylang strings keyed in English" (2026-11-12).
- DOMAIN → Prices: a row is shown only in the cities ticked for it, and a city without a price shows that city's phone.

## Steps
<!-- Ordered by dependency. One step = one /plan-step → /do-step → /close-step
     cycle and must fit one working session. Every step has all four
     subsections, even if a subsection is "—". The checkbox in the heading is
     ticked by /close-step. Which documents a step updates is not written
     here — /plan-step derives it from the tasks by the Write index of
     docs/CONTRACTS.md. -->

### [ ] Step 1 — Delta-audit of the search
- **Tasks:**
  - Read `FEATURE.md` → Fit of `core`, `search-stats`, `content-mcp` and `city-popup`, and the shared code this feature will change: `search.php`, `template-parts/header/site-header.php`, `single-service.php`, `inc/acf/blocks/services/template.php`, `services-search.js`, `init-service-price-lists.js`, `inc/utils/conversation.php`, `inc/template-functions.php` (`key_words_services`).
  - Confirm that the plan of the six sprints conflicts with none of them and list every shared-code touchpoint with the features that consume it.
  - Create `inc/features/site-search/bootstrap.php` with its one line in `functions.php`, and the empty test directories `tests/Unit/SiteSearch/` and `tests/js/site-search/`.
- **Tests:** —
- **Verification (manual):** the local site opens as before; the results page of «Стерилізація» shows what it showed before the step.
- **Depends on:** —

### [ ] Step 2 — The matching rule
- **Tasks:**
  - A normalizer of a query and of a title in `dovira\SiteSearch`: letter case of Cyrillic and Latin, the apostrophe variants, «ґ»/«г» and «ё»/«е», punctuation and repeated spaces.
  - The rule: a title is found when every word of the query, words of one or two letters aside, is the beginning of a word of the title or — for a word of five letters or more — differs from a word of the title by one letter wrong, missing, extra or swapped with its neighbour.
  - A title has a Ukrainian and a Russian form, and the rule finds it by either.
  - The limits (the shortest word that tolerates a misspelling, the words ignored) are filter values, not constants.
- **Tests:** letter case does not decide a match; a query word that begins a title word matches; one mistyped letter in a long word matches and two do not; a short word tolerates no misspelling; every query word must match; a Russian query finds a row by its Russian title; «ґ» and «г», «ё» and «е» are one letter.
- **Verification (manual):** covered by the tests of this step; the screen changes in Step 3.
- **Depends on:** Step 1

### [ ] Step 3 — Price rows on the results page
- **Tasks:**
  - A source of this install's price rows for the rule: each row of every published Ukrainian `service` with its title in both languages (the Russian copy's row of the same position, when the copies have the same number of rows), its description, its service, its cities and its price fields.
  - `search.php` takes its price rows from the rule instead of the byte comparison and `similar_text()` — touches shared code, consumed by `search-stats` (`ResultsCount::shown()` keeps counting what is listed).
  - A found row is printed in the language of the page, only when it is offered in this install's city, under the heading «Ціни» with its service above the title, as on `SearchResults--found` without the button and the price-page link.
  - The query in the heading and in the search field is escaped on output.
- **Tests:** a row found by its Russian title is shown with its Ukrainian title on a Ukrainian page; a row not offered in this city is not listed; a row without a price in this city shows the city's phone; the count handed to the statistics is the number of items listed.
- **Verification (manual):** on the local site search «стерилізація», «Стерилізація», «Стерилизация», «стерелізація» and «стери»: each shows the same price rows under «Ціни» as `SearchResults--found--desktop` and `SearchResults--found--mobile` draw them, without «Записатись»; on `/ru/` the rows are in Russian; a search for `<b>x</b>` shows the text, not bold; the service tiles, pages and articles appear as before.
- **Depends on:** Step 2
