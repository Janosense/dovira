# Step plans — site-search, Sprint 5

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 5, Step 1: The synonym dictionary   (status: closed)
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

## Plan — Sprint 5, Step 2: Both filters know the dictionary and the other language   (status: closed)
### Branch
`site-search/sprint-5-filters` ← `master`
### Tasks (ordered)
- [x] **1. The search text.** `SearchText` in `inc/features/site-search/` gives the search text of a price row — its normalized title and description, the other language's title and the words of the dictionary groups these belong to — and of a service tile — its key words, its title and its rows' titles in both languages, and the same groups; `PriceRows` gives the rows of one service. → `feat(site-search): prepare the search text of rows and tiles`
- [x] **2. The filters.** `single-service.php` and the block `services` print that text in `data-search`, and the two filter modules ask `filter-logic.js`, pure, which normalizes the typed text as the server does and tells whether a row stays; the inputs stay with the `search-stats` recorder; `npm run build`. **Touches shared code — may affect other features:** `single-service.php`, `inc/acf/blocks/services/template.php`, `source/scripts/modules/services-search.js`, `init-service-price-lists.js` (`core`, `search-stats`), `assets/` (every feature) → `feat(site-search): let both filters know the dictionary and the other language`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/SearchText.php` (new), `PriceRows.php`, `bootstrap.php`
- `wp-content/themes/dovira/single-service.php`, `inc/acf/blocks/services/template.php`
- `wp-content/themes/dovira/source/scripts/features/site-search/filter-logic.js` (new), `source/scripts/modules/services-search.js`, `init-service-price-lists.js`, `assets/**`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/SearchTextTest.php` (new), `PriceRowsTest.php`, `NormalizerTest.php`, `tests/js/site-search/filter-logic.test.js` (new), `tests/fixtures/site-search/normalization.json` (new)
- `docs/features/site-search/FEATURE.md`, `docs/DOMAIN.md`, `docs/TESTING.md`
### Tests to write
- `SearchTextTest` (Theme unit) — a row's search text holds the other language's title and every word of the groups its title or description belongs to, and no other group's; a tile's holds its key words, its title and its rows' titles in both languages with their groups; two texts of one search text never read as one
- `PriceRowsTest` (Theme unit) — the rows of one service, asked by the copy of either language, carry both titles while the copies pair up, and only their own otherwise
- `NormalizerTest` (Theme unit) — the normalization of the shared list of texts
- `filter-logic.test.js` (Theme JS unit) — the normalization of the same list of texts; a typed text of fewer than three letters or digits keeps every row; a typed text keeps the rows whose search text holds it and hides the others
### Docs to update
- `docs/features/site-search/FEATURE.md` → Structure: the Search sources row (task 1), the Browser modules row (task 2)
- `docs/DOMAIN.md` → Rules → Site search: the sentences about what each filter looks in (task 1)
- `docs/TESTING.md` → Fakes & helpers: the bullet of `normalization.json` (task 2)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: match
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `single-service.php`, `inc/acf/blocks/services/template.php`, `source/scripts/modules/services-search.js`, `source/scripts/modules/init-service-price-lists.js` and the built `assets/` — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
1. The step names "the normalized title and description" for a row and a tile alike; the filter of the services list looks today in a tile's key words, title and price titles, not in the service's introductory text. **A (recommended):** the tile keeps what it looks in, without the introduction — 21 of 34 services have one, and it names many things in passing, so «собака» would keep tiles that have no such price. **B:** the introduction is added to the tile's search text.
   Resolved: A
### Mid-step decisions
- The texts of one search text are set apart by «|», which normalization never leaves, so a typed text matches within one of them only.
- A filter looks for what is typed within the dictionary's words too, so a part of a phrase («УЗД» of «УЗД серця») keeps the rows of its group, unlike in the header search → the rule of whole phrases is written for the header search and the suggestions only.
- The three letters a filter needs are counted after normalization, without spaces and punctuation, as the suggestions count them.
- The server's and the browser's normalization answer one list of texts, `tests/fixtures/site-search/normalization.json`.
- `Suggestions::titles()` became `PriceRows::titles()`, and `Matcher` compares two words' lengths before their letters, because the services list now asks it about every row.

## Plan — Sprint 5, Step 3: The price-list filter shows what other services have   (status: implemented, awaiting verification)
### Branch
`site-search/sprint-5-elsewhere` ← `master`
### Tasks (ordered)
- [x] **1. The route answers for outside a service.** `GET dovira/v1/site-search/suggestions` takes the optional `outside` (the id of a service's copy) and then answers only the group `prices`, with every found row of this city that stands in another service; `Suggestions`, `SuggestionsController`. → `feat(site-search): answer the price rows outside a service`
- [x] **2. The list in the price list.** `ElsewhereBox` prints, under the price list of `single-service.php` that has a filter, the closed list with its texts, the route's address, the language, the service and this city's phone; `elsewhere-logic.js`, pure, decides when the route is asked and what is listed, `elsewhere.js` is the thin glue on the filter's field and its reset button, imported in `app.js` in its own `try`/`catch`; `elsewhere.css`; one new Polylang string; `npm run build`. **Touches shared code — may affect other features:** `single-service.php` (`core`, `search-stats`, `city-popup`), `inc/utils/polylang-string-translations.php`, `source/scripts/app.js`, `source/styles/app.css`, `assets/` (every feature) → `feat(site-search): show what other services have when a price-list filter finds nothing`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/Suggestions.php`, `SuggestionsController.php`, `ElsewhereBox.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/single-service.php`, `inc/utils/polylang-string-translations.php`
- `wp-content/themes/dovira/source/scripts/features/site-search/elsewhere-logic.js`, `elsewhere.js` (new), `source/scripts/app.js`
- `wp-content/themes/dovira/source/styles/features/site-search/elsewhere.css` (new), `source/styles/app.css`, `assets/**`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/SuggestionsTest.php`, `SuggestionsControllerTest.php`, `tests/js/site-search/elsewhere-logic.test.js` (new)
- `docs/API.md`, `docs/features/site-search/FEATURE.md`, `docs/DOMAIN.md`
### Tests to write
- `SuggestionsTest` (Theme unit) — asked for outside a service, every found row of the other services is answered, however many, and never a row of that service, a price page or a service
- `SuggestionsControllerTest` (Theme unit) — a malformed `outside` is refused before any read
- `elsewhere-logic.test.js` (Theme JS unit) — a filter that finds a row here asks for nothing and lists nothing; one that finds none lists the answer; an answer for an older text is never listed; a cleared filter closes the list; an answer without rows shows nothing; a row without a price carries the city's phone
### Docs to update
- `docs/API.md` → Exposed: the suggestions row (task 1)
- `docs/features/site-search/FEATURE.md` → Structure: the Suggestions row, the Browser modules row (task 2)
- `docs/DOMAIN.md` → Rules → Site search: the sentence about what is listed from the other services (task 1)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the route answers at most three price rows → asked with `outside`, it answers every found one, as DOMAIN says the filter lists what the other services have
- Design: deviation: `Service--filter-found-elsewhere` draws no row without a price → the words and the city's phone of the price list (Domain invariant 6)
- Design: deviation: no artboard draws a query nothing anywhere answers → no list, the price list stays empty as before
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `single-service.php`, `inc/utils/polylang-string-translations.php`, `source/scripts/app.js`, `source/styles/app.css` and the built `assets/` — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- The list has its own module on the filter's field, so `init-service-price-lists.js` stays as it is; whether a row is kept is asked of `filter-logic.js` again, not read from the page.
- An answer belongs to the normalized text, so a space typed after a word neither asks again nor closes the list.
- A row without a price has the phone of the price list, not the «за телефоном» of the suggestions: the list is printed on a page (DECISIONS 2026-12-01 — A suggestion without a price …).
