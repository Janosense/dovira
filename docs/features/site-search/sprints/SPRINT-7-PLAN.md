# SPRINT 7 — plan

<!-- Written by /plan-step, one section per step; /do-step adds
     `### Mid-step decisions`, /fix-step `### Verification fix`. -->

## Plan — Sprint 7, Step 1: Staff members on the results page   (status: closed)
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

## Plan — Sprint 7, Step 2: Staff members in the suggestions   (status: implemented, awaiting verification)
### Branch
`site-search/sprint-7-staff-suggestions` ← `master`
### Tasks (ordered)
- [x] **1. The list shows staff members.** `suggestions-logic.js` gives a group `employees` the caption «Команда» (`data-text-employees`, the registered string `Team`, printed by `SuggestionsBox`), its items the name as the title and the position as the note with no price, and records a chosen one as the kind `employee` without a row; keyboard, the count a chosen or left query is recorded with, and the mobile form follow from the shared list. `npm run build`. **Touches shared code — may affect other features:** the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`) → `feat(site-search): show and record a suggested staff member`
- [x] **2. The route answers staff members.** `Suggestions::find()` adds the group `employees` after `prices`: `StaffSearch::find()` in its order, each item with `title` (the name), `service` (the position), `url` (the staff member's page) and `post`, cut to the size of `dovira_site_search_suggestions_size` with the default 5; the answer for `outside` stays `prices` only. → `feat(site-search): suggest the staff members of this city after the prices`
### Files to create/change
- `wp-content/themes/dovira/source/scripts/features/site-search/suggestions-logic.js`, `suggestions.js`
- `wp-content/themes/dovira/inc/features/site-search/SuggestionsBox.php`, `Suggestions.php`
- `wp-content/themes/dovira/assets/**`
- `wp-content/themes/dovira/tests/js/site-search/suggestions-logic.test.js`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/SuggestionsTest.php`
- `docs/API.md`, `docs/features/site-search/FEATURE.md`
### Tests to write
- `suggestions-logic.test.js` (Theme JS unit) — a staff member is shown under «Команда» with the name as the title, the position as the note and no price; a chosen staff member is recorded as one on a staff member, without a row, with the number of every suggestion shown
- `SuggestionsTest` (Theme unit) — staff members are suggested after the price rows, each with its name, position, page and post; no more than the group's size, the first of the order, and the size filter changes it; a query that finds only staff members suggests them; the answer for `outside` holds no staff member
### Docs to update
- `docs/API.md` → Exposed: the row `GET /wp-json/dovira/v1/site-search/suggestions` names the group `employees` and its items (task 2)
- `docs/features/site-search/FEATURE.md` → Fit → Exposes: `dovira_site_search_suggestions_size` takes the group `employees`, default 5 (task 2)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step names `template-parts/header/site-header.php` and `inc/utils/polylang-string-translations.php`, but `SuggestionsBox` prints the texts under both header forms and `Team` («Команда») is already registered → neither file changes (task 1)
- Docs vs reality: mismatch: the step names `search-stats`, but its click route already accepts `employee` and the recorded count already counts every group shown → no `search-stats` file changes; the kind is set in `suggestions-logic.js` (task 1)
- Design: n/a — a suggested staff member follows the price row (DECISIONS 2026-12-09 — No mockup is drawn for staff members)
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches the built `assets/` — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- A position is trimmed before it is shown or matched, because a position left blank in wp-admin is stored as a space and would print an empty note under a suggested name.
