# SPRINT 2 — The search's list of price rows, and the installs' set-up (after Sprint 1)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `page-cache/sprint-2-search-list-set-up` task branches → `master`
**Goal:** The suggestions of the header search and the results page give the
same items in the same order as before and record the same statistics, but
read the price rows from a kept list instead of from every service; after a
changed price, row, service or price page the next search already shows it.
A checklist tells a person how to switch the copies on, check them and
switch them off on dev, Kharkiv and Kyiv.

## Fixed decisions
- The kept list is a transient per language, with no object-cache service (DECISIONS 2026-12-11 — [page-cache] The list of price rows the search reads is built once and kept until content changes).
- The list is dropped by the same action as the page copies, never by a rule of its own (DECISIONS 2026-12-11 — [page-cache] The list of price rows the search reads is built once and kept until content changes).
- The matching rule, the order and the size of the suggestions and the synonym dictionary are decided per request, as before; only the read of the rows is kept (DECISIONS 2026-12-11 — [page-cache] The list of price rows the search reads is built once and kept until content changes).
- The feature changes shared code of `site-search` (`PriceRows`) and nothing else of it (DECISIONS 2026-12-11 — [page-cache] The list of price rows the search reads is built once and kept until content changes).
- The set-up of an install is two items outside git, the same on every install (DECISIONS 2026-12-11 — [page-cache] A copy is answered by WordPress's `advanced-cache.php` drop-in, which only loads the theme's code).

## Steps

### [x] Step 1 — The kept list of price rows
- **Tasks:**
  - `PriceRows::all()` takes the list of a language from a transient and builds and keeps it when there is none (touches shared code of `site-search`).
  - Drop the kept lists on `dovira_content_changed`.
- **Tests:** the kept list is the list read anew; after any change the next search reads a new list; the suggestions and the results page answer the same with a kept list as without one.
- **Verification (manual):** In the header search type «вакц» and then a word of the synonym dictionary: the suggestions are the ones the site gave before the step, in the same order, and the results page lists the same. In wp-admin change the price and the title of one suggested row and press «Оновити»: the next «вакц» already shows the new title and price, in Ukrainian and in Russian. The filter of the services list and of a price list find as before, and the report's *Preview* names the searches just made.
- **Depends on:** —

### [ ] Step 2 — The installs' set-up checklist
- **Tasks:**
  - Write `docs/ops/page-cache-production-checklist.md` for dev, Kharkiv and Kyiv: the `WP_CACHE` line of `wp-config.php`, the content of `wp-content/advanced-cache.php`, the folder the copies need, how to see that a copy answers and that a change is on the site at once, and how to switch the copies off.
  - Name the two set-up items beside the other per-install items where the environments are described.
- **Tests:** —
- **Verification (manual):** Verified by the next deploy from `main`: on each install, following the checklist, a page opened twice in a private window ends with «копія від …», and a changed price is on the page at the next visit.
- **Depends on:** Step 1
