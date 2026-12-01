# Step plans — site-search, Sprint 5

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 5, Step 1: The synonym dictionary   (status: implemented, awaiting verification)
### Branch
`site-search/sprint-5-dictionary` ← `master`
### Tasks (ordered)
- [x] **1. The setting.** `option-page-settings.php` gets the tab «Search» with the repeater `search_synonyms`, one group per row, its words and phrases in one text (`words`) separated by commas; the read of a setting in a given language moves from `BookingForm` to `Settings`, and the list is read, and offered in wp-admin, in Ukrainian only. **Touches shared code — may affect other features:** `inc/acf/fields/option-page-settings.php` (`core`) → `feat(site-search): keep a synonym dictionary in the settings`
- [x] **2. The rule.** `Synonyms` holds the groups as normalized words, and `Matcher` takes a query word, or a whole phrase of a group, as found also where another word or phrase of its group is in the title; `PriceSearch` and `Suggestions` ask with this install's dictionary. → `feat(site-search): find a price row by a synonym`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/Settings.php`, `Synonyms.php` (new), `BookingForm.php`, `Matcher.php`, `PriceSearch.php`, `Suggestions.php`, `bootstrap.php`
- `wp-content/themes/dovira/inc/acf/fields/option-page-settings.php`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/SynonymsTest.php` (new), `MatcherTest.php`, and the `require_once` lines of the tests that load the changed classes
- `docs/DATA-MODEL.md`, `docs/DOMAIN.md`, `docs/features/site-search/FEATURE.md`
### Tests to write
- `MatcherTest` (Theme unit) — a query word finds a title that holds another word of its group, also begun or mistyped; a word in no group finds only itself; a phrase counts only whole, in the query and in the title; the other words of the query are still looked for, in the same form of the title; an empty dictionary changes nothing
- `SynonymsTest` (Theme unit) — a group's words are normalized like a query, and what normalization leaves empty or a group of one is no group; the list is the Ukrainian one on a page of either language, and is not offered on the Russian settings
### Docs to update
- `docs/DATA-MODEL.md` → the block `options page acf-options-settings` (task 1)
- `docs/features/site-search/FEATURE.md` → Structure: the Settings row (task 1), the Matching row (task 2)
- `docs/DOMAIN.md` → Rules → Site search: the sentences about a begun or mistyped dictionary word and about a phrase (task 2)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the options are stored per language, the dictionary is one list for both → the Ukrainian options hold it (task 1)
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/acf/fields/option-page-settings.php` — consuming features: `core` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- A list both languages share is read with `Settings::in( PriceRows::SOURCE, … )` and hidden on the Russian «Settings» by `Settings::only_in_source` on `acf/prepare_field`, so that a Russian save writes nothing.
- A group's entries are told apart by a comma, a semicolon or «=», the last being how the sprint writes them.
- A query too short for the suggestions is refused before the dictionary is read.
