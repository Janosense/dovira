# Step plans — site-search, Sprint 1

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 1, Step 1: Delta-audit of the search   (status: implemented, awaiting verification)
### Branch
`site-search/sprint-1-prices-in-search` ← `master`
### Tasks (ordered)
- [x] **1. Delta-audit.** Re-read on the task branch the `FEATURE.md` → Fit of `core`, `search-stats`, `content-mcp`, `city-popup` and the files of Checks → Shared code; correct that list where the code differs, and carry its "later steps" notes into the verification guide in plain words. The one dependency the Fit does not name yet (`key_words_services`) is added → `docs(site-search): name the service keywords in the feature's fit`
- [x] **2. Bootstrap and test directories.** Create `inc/features/site-search/bootstrap.php` (file comment only, no hook, nothing required) and its block in `functions.php` after content-mcp's; create `tests/Unit/SiteSearch/` and `tests/js/site-search/`, each with a `.gitkeep`. **Touches shared code — may affect other features:** `functions.php`, consumed by `core`, `search-stats`, `city-popup`, `content-mcp` → `feat(site-search): register the empty feature`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/bootstrap.php` (new)
- `wp-content/themes/dovira/functions.php`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/.gitkeep`, `wp-content/themes/dovira/tests/js/site-search/.gitkeep` (new)
- `docs/features/site-search/FEATURE.md`
### Tests to write
none — the step adds no rule
### Docs to update
- `docs/features/site-search/FEATURE.md` → Fit → Depends on: `inc/template-functions.php` (the meta `key_words_services` that `search.php` finds service tiles by) (task 1)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: git keeps no empty directory → a `.gitkeep` in each, removed by the step that adds the first test there
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `functions.php` (one registration line) — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved. The six sprints conflict with none of the four; the touchpoints of the later steps, unchanged here:
  - `search.php` (1.3, 2.2, 3.2, 4.3, 6.1–6.3) — `core`, `search-stats` (`ResultsCount::shown()`, the two data attributes). Today it prints every city's price, and looks a city's phone up by the untranslated city name
  - `template-parts/header/site-header.php` (4.2) — `core`, `city-popup` (`data-city`). Both search fields already escape the query
  - `single-service.php` (3.2, 4.3, 5.2) — `core`, `search-stats`. A row ticked for two cities is printed once per tab
  - `inc/acf/blocks/services/template.php` (5.2) — `core`, `search-stats`, `content-mcp` (reads the block's fields)
  - `services-search.js`, `init-service-price-lists.js` (5.2, 5.3) — `core`, `search-stats` (`debouncedRecorder()`; its Sprint 3 changes the same two modules)
  - `inc/utils/conversation.php` (2.1) — `core`; its records are read by the plugin `dovira-bridge-conversations` and `content-mcp`. It also knows forms 1692 and 1695, which `ARCHITECTURE.md` → Flows does not name
  - `inc/template-functions.php` (`key_words_services`) — `core`; no sprint changes it
  - `inc/acf/fields/post-type-service.php` (3.1) — `core`, `content-mcp`: `create-translation` and `wp dovira translate` carry a row over from the Ukrainian copy, so 3.1 / 3.3 settle what they do with `price_page`
  - `inc/acf/fields/post-type-conversation.php` (2.1), `option-page-settings.php` (2.1, 5.1, 6.1, 6.3) — `core`, `content-mcp` (reads the fields of `conversation`). Options are stored per language (`inc/polylang.php`), so a list that is one for both languages is read from the Ukrainian options
  - `inc/rest-api.php` (4.1) — `core`, `search-stats`
  - `source/scripts/app.js`, `source/styles/app.css` (2.2, 4.2) — every feature; on a blog page `city-popup` catches the click on a link into the services section, so a suggestion is a real link, also when Enter opens it
  - `inc/features/content-mcp/` (3.3) — `content-mcp`; `inc/utils/polylang-string-translations.php` (1.3 and every step with strings) — every feature
- Not locally verifiable: n/a
### Questions / ambiguities
none
