# SPRINT 5 — The dictionary and the filters (after Sprint 4)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `site-search/sprint-5-dictionary-filters` task branches → `master`
**Goal:** Staff keep one list of words that mean the same («стерилизация =
стерилізація = стерелізація», «прививки = щеплення = вакцинація») and it acts at
once in the header search, in the suggestions, in the filter of the services
list and in the filter of a service's price list. A price-list filter that
finds nothing in its service shows what the other services have, with
prices and links.

## Fixed decisions
- DECISIONS "The popular services of the empty results page, the synonym dictionary and the quick links are lists staff keep in the admin" (2026-12-01): the dictionary is the setting `search_synonyms`; the connector does not write it.
- DECISIONS "A match is decided on the server by one rule; suggestions ask the server and the two filters stay in the browser over text the server prepared" (2026-12-01): a filter tolerates a misspelling only when the dictionary lists it.
- DECISIONS "Each filter's input carries the id of the post it searches in" (2026-09-23): the filters keep handing their input to the `search-stats` recorder.
- DOMAIN → Site search: a filter query needs at least three letters.

## Steps
<!-- Ordered by dependency. One step = one /plan-step → /do-step → /close-step
     cycle and must fit one working session. Every step has all four
     subsections, even if a subsection is "—". The checkbox in the heading is
     ticked by /close-step. Which documents a step updates is not written
     here — /plan-step derives it from the tasks by the Write index of
     docs/CONTRACTS.md. -->

### [x] Step 1 — The synonym dictionary
- **Tasks:**
  - The setting `search_synonyms` on the «Settings» options page: a list of groups, each a list of words or phrases, one list for both languages — touches shared code.
  - The matching rule treats the words of one group as the same word, for the results page and the suggestions route.
- **Tests:** a query word finds a title that holds another word of its group; a word in no group finds only itself; an empty dictionary changes nothing; a group word is normalized like any query.
- **Verification (manual):** in «Settings» add the group «прививки, щеплення, вакцинація» and search «прививки»: the results and the suggestions show the vaccination rows; remove the group — they do not.
- **Depends on:** — (Sprint 4 closed)

### [x] Step 2 — Both filters know the dictionary and the other language
- **Tasks:**
  - The search text of a service tile (`inc/acf/blocks/services/template.php`) and of a price row (`single-service.php`) is prepared by the feature: the normalized title and description, the other language's title, and every word of the dictionary groups its words belong to — touches shared code.
  - The two filter modules normalize the typed text the way the server normalized the search text — touches shared code (`services-search.js`, `init-service-price-lists.js`), consumed by `search-stats`.
- **Tests:** a row's search text holds its group's other words; it holds the other language's title; the browser's normalization of a typed text equals the server's for the same text.
- **Verification (manual):** on a service's price list type «прививки» and «Вакцинация» into the filter: the vaccination rows stay; on the services list type «прививки»: the tile of their service stays; the statistics still receive the filter queries.
- **Depends on:** Step 1

### [ ] Step 3 — The price-list filter shows what other services have
- **Tasks:**
  - When the filter of a service's price list leaves no row, the module asks the suggestions route for price rows outside this service and lists them with their service, price and address.
  - The list disappears as soon as the filter finds a row here or is cleared.
- **Tests:** rows of the service being filtered are never listed as found elsewhere; a filter that finds a row here lists nothing from elsewhere.
- **Verification (manual):** on the price list of a service that has no chipping type «чіпування»: `Service--filter-found-elsewhere`; a listed row opens its service scrolled to it; clear the filter — the full price list returns.
- **Depends on:** Step 2
