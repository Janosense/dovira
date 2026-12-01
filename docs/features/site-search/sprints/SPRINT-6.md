# SPRINT 6 — Quick links, order of results, the empty page (after Sprint 5)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `site-search/sprint-6-quick-links-order-empty` task branches → `master`
**Goal:** A word staff put on the quick-links list («запис», «відгуки»,
«знижки», «контакти») shows a card that leads straight to its page above
the results. The results put an exact match first and blog articles last.
A search that finds nothing says so and offers «Записатись», this city's
phone and the popular services staff chose.

## Fixed decisions
- DECISIONS "The popular services of the empty results page, the synonym dictionary and the quick links are lists staff keep in the admin" (2026-12-01): the settings `search_quick_links` and `search_popular_services`; with an empty list the block is not shown.
- DECISIONS "The feature adds nothing for staff members and leaves the team section of the results page as it is" (2026-12-01): the section keeps what it finds and shows.
- DECISIONS "«Записатись» opens the existing contact form in a dialog, the price row's title travels with the submission, and the form shown is a setting" (2026-12-01): «Записатись» of the empty page opens the dialog without a row.
- DECISIONS "Every search is recorded from the browser through one public REST route" (2026-09-22): a results page that lists nothing still hands the count 0 to the recorder.

## Steps
<!-- Ordered by dependency. One step = one /plan-step → /do-step → /close-step
     cycle and must fit one working session. Every step has all four
     subsections, even if a subsection is "—". The checkbox in the heading is
     ticked by /close-step. Which documents a step updates is not written
     here — /plan-step derives it from the tasks by the Write index of
     docs/CONTRACTS.md. -->

### [x] Step 1 — Quick links
- **Tasks:**
  - The setting `search_quick_links` on the «Settings» options page: a list of entries, each with its words and the page it leads to; a Russian page gets the target's Russian copy — touches shared code.
  - A query that is one of an entry's words, by the matching rule's normalization, prints the card «Швидкий перехід» with the target's title above the results — touches shared code (`search.php`).
- **Tests:** a query equal to a listed word gives its target; a query that only contains the word gives none; on a Russian page the target is the Russian copy; an entry whose page is gone gives no card.
- **Verification (manual):** in «Settings» add «контакти» → the contacts page and search «контакти»: `SearchResults--quick-link`, and the card opens the contacts page; search «контакти клініки»: no card.
- **Depends on:** — (Sprint 5 closed)

### [x] Step 2 — The order of results
- **Tasks:**
  - The sections of `search.php` come in the order: the quick-link card, «Ціни», «Послуги», pages, the team section, blog articles — touches shared code.
  - Inside «Ціни» and «Послуги» an item whose title is exactly the query comes first, then the items that begin with it, then the rest in their price-list order.
- **Tests:** an exact title comes before a title that only begins with the query; blog articles are the last section; the count handed to the statistics does not depend on the order.
- **Verification (manual):** search a query that is exactly one row's title and also part of others: that row is first under «Ціни»; a query found in services and in articles shows the articles last.
- **Depends on:** Step 1

### [x] Step 3 — The empty results page
- **Tasks:**
  - The setting `search_popular_services` on the «Settings» options page: the services staff choose, in their order; a Russian page shows their Russian copies — touches shared code.
  - A results page that lists nothing prints «Нічого не знайшли», the text beneath it, «Записатись» opening the booking dialog without a row, this city's first phone, and «Найпопулярніші послуги» as service tiles — touches shared code (`search.php`).
- **Tests:** the block appears only when nothing is listed; the phone is this city's; with no service chosen the «Найпопулярніші послуги» block is absent; a chosen service that is not published is skipped.
- **Verification (manual):** in «Settings» choose three services and search «паспорт для собаки»: `SearchResults--nothing-found`; «Записатись» opens the dialog and the request arrives without a price row; remove the chosen services — the page shows the message, the button and the phone only.
- **Depends on:** Step 2
