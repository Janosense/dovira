# SPRINT 3 — Fewer fragments, clicks and the weekly list (after site-search Sprint 4)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `search-stats/sprint-3-clicks-weekly` task branches → `master`
**Goal:** The report stops filling with fragments of words: a filter query
is recorded once, when the person leaves the field, with how many rows the
filter left. A click on a search result is recorded with the query that led
to it. Every Monday the daily report carries one more block — the header
searches of the last seven days that found nothing — so staff know which
words to add to the synonym dictionary.

## Fixed decisions
- DECISIONS "The weekly «шукали й не знайшли» list is a block of Monday's daily report, not a message of its own" (2026-12-01).
- DECISIONS "A click on a search result is a row of a second table" (2026-12-01).
- DECISIONS "A filter query is recorded when the person leaves the field, with the number of items the filter left" (2026-12-01).
- DECISIONS "Every search is recorded from the browser through one public REST route" (2026-09-22): the browser is the one recorder and never reads the answer.
- DECISIONS "Search events live in a custom table with a retention purge" (2026-09-22): no personal data; the retention filter `dovira_search_stats_retention_days`.
- DECISIONS "The plugin drops extra blocks that would push the message past Telegram's limit" (2026-09-23) and "Values in a Telegram message are escaped with double encoding, never with `esc_html()`" (2026-09-23).
- DECISIONS "Three blocks, each with a yesterday list and a 28-day list" (2026-09-22): the three blocks and their lists stay as they are.
- TECH-STACK → ANTI-PATTERNS: a search is never recorded from PHP; a number in a Telegram message is plain digits.
- Depends on `site-search` Sprint 4 being on `main`: the suggestions and their chosen item are what Steps 1 and 2 record.

## Steps
<!-- Ordered by dependency. One step = one /plan-step → /do-step → /close-step
     cycle and must fit one working session. Every step has all four
     subsections, even if a subsection is "—". The checkbox in the heading is
     ticked by /close-step. Which documents a step updates is not written
     here — /plan-step derives it from the tasks by the Write index of
     docs/CONTRACTS.md. -->

### [ ] Step 1 — A filter query is recorded when the person leaves the field
- **Tasks:**
  - `debouncedRecorder()` of `record.js` sends a filter's text when the field loses focus or the page is hidden, never after a pause in typing, and never the text that field sent last.
  - The two filter modules hand the recorder the number of items the filter left, and the route stores it in `results` for the levels `services` and `service`.
  - A header query that showed suggestions and was left without a choice is recorded once as a header search with the number of suggestions shown.
- **Tests:** a pause in typing records nothing; leaving the field records the text once; the same text is not recorded twice from one field; a filter query under three letters is not recorded; a filter row keeps its results count; only the header search can show "nothing found" in the report.
- **Verification (manual):** type «стерилізація» slowly into a price-list filter and click elsewhere: one row «стерилізація» appears in the table, none for «стер» or «стерилі»; `ddev wp db query` shows its results count.
- **Depends on:** — (`site-search` Sprint 4 closed)

### [ ] Step 2 — A click on a result is recorded
- **Tasks:**
  - A second table for clicks, created the way `Schema` creates the first: the level, the normalized query, what was clicked (its kind and its post, and for a price row its position), the time; purged by the same retention.
  - One more public route under `dovira/v1/search-stats/` and one more function of `record.js`; the results page, the suggestions and the filters call it when a found item is opened.
- **Tests:** a click is stored with its query and what was clicked; a malformed click is refused and stores nothing; a click keeps no address, device, cookie or user; clicks older than the retention are purged.
- **Verification (manual):** search «стерилізація» and open a service tile, then choose a price row among the suggestions of «стери»: two click rows with their queries in the table.
- **Depends on:** Step 1

### [ ] Step 3 — The weekly «шукали й не знайшли» block
- **Tasks:**
  - `Periods` gains the seven days before today in the site's zone; `Repository` and `Stats` gain the header-search queries of that week whose every search found nothing, by count, then by the latest search.
  - On the weekday a filter names (Monday by default) `Renderer` adds, after the three search blocks, the block «🕳 Шукали й не знайшли за тиждень» with up to twenty rows `{n}. {query} — {count}`, the same cut of a long query, and no block when the list is empty.
- **Tests:** the block is added only on the named weekday of the site's zone; a query that found something once in the week is not listed; the week is the seven days before the report's day; an empty week adds no block; the list holds at most twenty rows.
- **Verification (manual):** on the local site, after a few header searches that find nothing, with the weekday filter set to today open *Preview* on the plugin's settings screen: the message ends with the weekly block listing them; with the filter back on another weekday the block is absent.
- **Depends on:** Step 2
