# Sprint 2 — plans

## Plan — Sprint 2, Step 1: The kept list of price rows   (status: closed)
### Branch
`page-cache/sprint-2-search-list-set-up` ← `master`   (the **Branch** of `SPRINT-2.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The kept list.** `inc/features/site-search/PriceRows.php`: `all( $lang )` returns the list of a language from a transient and, when there is none, reads it as now and keeps it for a day (an expiry, so the list is never loaded with every request); the transient's name carries a generation kept in the option `dovira_price_rows_generation`, and `forget()` deletes both languages' lists and gives a new generation, so a list whose reading began before a change is never read after it. The site-search tests that read the rows stub the transient functions as an empty store. **Touches shared code — may affect other features:** `site-search` (the header suggestions, the results page, the price pages' rows) → `feat(page-cache): the search reads a kept list of price rows`
- [x] **2. Dropped with the copies.** `inc/features/page-cache/bootstrap.php` calls `PriceRows::forget()` on `dovira_content_changed`, so the lists go with the copies, at the end of the request that changed content → `feat(page-cache): a change drops the kept lists of price rows`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/PriceRows.php` (task 1)
- `wp-content/themes/dovira/tests/Unit/SiteSearch/PriceRowsTest.php` and the site-search tests that read the rows (task 1)
- `wp-content/themes/dovira/inc/features/page-cache/bootstrap.php` (task 2)
- `docs/features/site-search/FEATURE.md`, `docs/features/page-cache/FEATURE.md`
- `docs/features/page-cache/verification/sprint-2/step-1.md` (new, at the hand-over)
### Tests to write
- `tests/Unit/SiteSearch/PriceRowsTest.php` (Theme unit, Brain\Monkey, a transient store of the test's own that serializes as the database does) — the kept list is the list read anew, and a kept list is answered without reading the services; after `forget()` the next read reads the services again; a list whose reading spans a `forget()` is not the one read after it.
### Docs to update
- `docs/features/site-search/FEATURE.md` → Fit → Exposes: `PriceRows::all()` answers from the kept list, `PriceRows::forget()` drops it (task 1)
- `docs/features/page-cache/FEATURE.md` → Fit → Depends on: `site-search` — `PriceRows::all()` and `PriceRows::forget()` (task 2)
- `docs/features/page-cache/verification/sprint-2/step-1.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: match
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/features/site-search/PriceRows.php` (task 1) — consuming features: `site-search` (suggestions, results page, price pages), `page-cache` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- A kept list is used only when it reads back as a list of `PriceRow`; anything else (an unreadable or foreign value) is read anew and kept over it.
- The site-search tests that read the rows stub `get_option`, `get_transient` and `set_transient` as an empty store in their `setUp()`; `PriceRowsTest` alone keeps lists in a serializing store of its own for the kept-list rules.
- `page-cache`'s bootstrap registers `PriceRows::forget()` only when `PriceRows` is loaded (site-search's bootstrap comes first in `functions.php`).
- The local synonym dictionary is empty and the report shows a day's searches from the next day, so the guide adds and removes a synonym group and reads today's searches from `wp_dovira_search_queries`.

## Plan — Sprint 2, Step 2: The installs' set-up checklist   (status: implemented, awaiting verification)
### Branch
`page-cache/sprint-2-search-list-set-up` ← `master`   (the **Branch** of `SPRINT-2.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The checklist.** `docs/ops/page-cache-production-checklist.md`, once per install (dev, Kharkiv, Kyiv), after the deploy:
  - what to check first: no other page cache or drop-in; Polylang's «Detect the browser language» off; whether «Dovira SEO» is active; `wp-content/` writable;
  - switching on: the content of `wp-content/advanced-cache.php` and the `WP_CACHE` line of `wp-config.php`;
  - the copies folder `wp-content/cache/dovira-pages/`;
  - how to see that a copy answers, that a signed-in person and the search get none, and that a changed price is on the page at the next visit;
  - switching off.
  → `docs(page-cache): the installs' set-up checklist`
- [x] **2. Where the environments are described.** `docs/ARCHITECTURE.md` → Environments & deploy already names `WP_CACHE` and the drop-in among the per-install items; its paragraph names the checklist for them → `docs(page-cache): the environments point to the copies' set-up`
### Files to create/change
- `docs/ops/page-cache-production-checklist.md` (new)
- `docs/ARCHITECTURE.md`
- `docs/features/page-cache/verification/sprint-2/step-2.md` (new, at the hand-over)
### Tests to write
none (the step writes no code)
### Docs to update
- `docs/ARCHITECTURE.md` → Environments & deploy: the per-install paragraph names `docs/ops/page-cache-production-checklist.md` (task 2)
- `docs/features/page-cache/verification/sprint-2/step-2.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step asks to name the two set-up items where the environments are described, and `ARCHITECTURE.md` → Environments & deploy names them already → task 2 adds only the pointer to the checklist
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command) — not run: no code changes
- New dependencies: none
- Shared code: none
- Not locally verifiable: the checklist on dev, Kharkiv and Kyiv — verified by the next deploy from `main` (and of `kyiv`), done by the user, following it
### Questions / ambiguities
none
### Mid-step decisions
- The checklist opens with the per-install checks Sprint 1 left open (Polylang's browser detection off, «Dovira SEO» active or not, with a head comparison when active) and with no other page cache or drop-in present.
- The step gate was not run: the step changes only `docs/**`, so Step 1's green run stands for the tree.
