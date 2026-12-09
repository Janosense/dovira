# SPRINT 7 — plan

<!-- Written by /plan-step, one section per step; /do-step adds
     `### Mid-step decisions`, /fix-step `### Verification fix`. -->

## Plan — Sprint 7, Step 1: Staff members on the results page   (status: implemented, awaiting verification)
### Branch
`site-search/sprint-7-staff-results` ← `master`
### Tasks (ordered)
- [x] **1. The staff search.** A new `StaffSearch` in `inc/features/site-search/` (required by `bootstrap.php`) gives the published `employee` posts of `SiteCity::current()`'s `service-city` term, in any language (one card serves both), fetched with the arguments of the team block so they keep the team page's order, that a `Matcher` with misspelling off and no dictionary finds in one form made of the name and `position`; those whose name alone holds the query come first, the rest after, each in that order. → `feat(site-search): find a staff member of this city by name and position`
- [x] **2. The team section.** `search.php` fills `$search_posts['employee']` with `StaffSearch::find()` in place of what WordPress's own query and the `key_words` query returned for `employee`, so the team section, the count handed to `ResultsCount::shown()` and the empty page follow what is listed. **Touches shared code — may affect other features:** `search.php` (`core`, `search-stats`) → `feat(site-search): list on the results page only the staff members the rule finds`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/StaffSearch.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/search.php`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/StaffSearchTest.php` (new)
- `docs/features/site-search/FEATURE.md`
### Tests to write
- `StaffSearchTest` (Theme unit) — a staff member is found by a word of the name or the position in any letter case and by a word only begun; a mistyped word finds nobody; a word of a dictionary group finds nobody by its synonym; every word of the query must be in the name and the position of one staff member; a word only in the page text finds nobody; only published staff members of this site's city are asked for, in any language and in the team's order; those found by the name come before those found by the position, each in the team's order
### Docs to update
- `docs/features/site-search/FEATURE.md` → Structure: the row «Search sources» takes `StaffSearch` and the staff members of this city a query finds (task 1)
- `docs/features/site-search/FEATURE.md` → Fit → Depends on: the `employee` post type with its ACF field `position` and the `service-city` terms, and the team order kept by Simple Custom Post Order (task 1)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: Polylang lists `employee` as translatable, yet every local card is Ukrainian and a Russian page's query would find none, while DECISIONS 2026-12-09 gives a staff member one card for both languages → the staff query ignores the page's language (task 1)
- Design: n/a — the team section keeps its look (DECISIONS 2026-12-09 — No mockup is drawn for staff members)
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `search.php` — consuming features: `core`, `search-stats` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
