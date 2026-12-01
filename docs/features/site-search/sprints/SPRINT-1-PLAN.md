# Step plans — site-search, Sprint 1

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 1, Step 1: Delta-audit of the search   (status: closed)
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

## Plan — Sprint 1, Step 2: The matching rule   (status: closed)
### Branch
`site-search/sprint-1-prices-in-search` ← `master`
### Tasks (ordered)
- [x] **1. Normalizer.** `Normalizer` in `inc/features/site-search/` turns a query or a title into its words: case, apostrophes (dropped, so a word typed without one is the same word), «ґ»/«г», «ё»/«е», punctuation and spaces; invalid UTF-8 gives no words. Required by `bootstrap.php` → `feat(site-search): normalize a query and a title into words`
- [x] **2. The rule.** `Title` (a Ukrainian and a Russian form, either may be empty), `Limits` (the two filter values) and `Matcher` in the same directory: a title is found when every counted word of the query is in one and the same form; a query with no counted word finds nothing → `feat(site-search): decide by one rule whether a query finds a title`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/Normalizer.php`, `Title.php`, `Limits.php`, `Matcher.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/NormalizerTest.php`, `MatcherTest.php`, `LimitsTest.php` (new); `tests/Unit/SiteSearch/.gitkeep` removed
- `docs/features/site-search/FEATURE.md`, `docs/DOMAIN.md`
### Tests to write
- `NormalizerTest` (Theme unit) — letter case, the apostrophe variants, «ґ»/«г» and «ё»/«е», and punctuation and repeated spaces do not make two texts different
- `MatcherTest` (Theme unit) — a query word that begins a title word matches; one mistyped letter (wrong, missing, extra, swapped) in a long word matches and two do not; a short word tolerates no misspelling; every query word must match; words of one or two letters are passed over, and a query of only such words finds nothing; a title is found by its Russian form as by its Ukrainian one; letter case, «ґ»/«г» and «ё»/«е» do not decide a match; the limits given decide, not the defaults
- `LimitsTest` (Theme unit) — the filters' values are the limits, and a value out of range falls back to the lowest allowed
### Docs to update
- `docs/features/site-search/FEATURE.md` → Structure: the Matching row (task 2)
- `docs/features/site-search/FEATURE.md` → Fit → Exposes: the filters `dovira_site_search_typo_length` and `dovira_site_search_ignored_length` (task 2)
- `docs/DOMAIN.md` → Rules → Site search: a query word of one or two letters is passed over, and a word shorter than five letters may not be mistyped (task 2)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: match
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: none
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- Whether a query's words may be spread over the two language forms of a title is written nowhere exactly → all of them must be in one form.
- Whether an apostrophe is unified or dropped is not fixed → dropped, so a word typed without it is the same word.
- Digits are counted like letters when a word is passed over for its length → «5» and «10» are passed over.

## Plan — Sprint 1, Step 3: Price rows on the results page   (status: implemented, awaiting verification)
### Branch
`site-search/sprint-1-prices-in-search` ← `master`
### Tasks (ordered)
- [x] **1. The source and the search.** In `inc/features/site-search/`: `PriceRow`, `PriceRows` (every row of every published Ukrainian service, paired by position with its published Russian copy when both have as many rows; unpaired copies give rows of their own language only) and `PriceSearch`, which gives for a query and a language the rows to print — texts of that language, price fields of the Ukrainian row when paired, this city's price or phone, only rows ticked for this city. The city is `dovira\CityPopup\Sites::city()` with its `service-city` term, the amount `dovira\ContentMcp\CityPrice::resolve()`, the phone that of the contact named like the term in the page's language → `feat(site-search): find this city's price rows in either language`
- [x] **2. The results page.** `search.php` takes its price rows from `PriceSearch` and prints them under «Ціни:» with the service above the title, this city's name and price only, everything escaped; `linked_page` is printed as today; the query in the heading is escaped. The string `Prices` replaces `Services found`, which nothing else prints, in `inc/utils/polylang-string-translations.php`. **Touches shared code — may affect other features:** `search.php` (`core`, `search-stats`), the string list (every feature) → `feat(site-search): show the found price rows on the results page`
- [x] **3. The look of a row.** `source/styles/features/site-search/search-results.css` for the service line, imported in `app.css`, and `npm run build`. **Touches shared code — may affect other features:** `app.css` and the committed `assets/` (every feature) → `style(site-search): the service line of a found price row`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/PriceRow.php`, `PriceRows.php`, `PriceSearch.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/search.php`, `inc/utils/polylang-string-translations.php`
- `wp-content/themes/dovira/source/styles/features/site-search/search-results.css` (new), `source/styles/app.css`, `assets/**`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/PriceRowsTest.php`, `PriceSearchTest.php` (new)
- `docs/features/{site-search,content-mcp,city-popup}/FEATURE.md`, `docs/DOMAIN.md`
### Tests to write
- `PriceRowsTest` (Theme unit) — the rows of one position are one row when the copies have as many rows; copies with a different number of rows are not paired; a copy that is not published gives nothing
- `PriceSearchTest` (Theme unit) — a row found by its Russian title is shown with its Ukrainian title on a Ukrainian page, and on a Russian page in Russian with the Ukrainian row's price; a row not offered in this city is not listed; a row without a price in this city carries the city's phone, also on a Russian page, and no amount; the count handed to the statistics is the number of rows listed
### Docs to update
- `docs/features/site-search/FEATURE.md` → Structure: the Search sources row (task 1)
- `docs/features/site-search/FEATURE.md` → Fit → Depends on: `CityPrice::resolve()` of `content-mcp`, `Sites::city()` of `city-popup` (task 1)
- `docs/features/content-mcp/FEATURE.md` → Fit → Exposes: `CityPrice::resolve()` (task 1)
- `docs/features/city-popup/FEATURE.md` → Fit → Exposes: `Sites::city()` (task 1)
- `docs/DOMAIN.md` → Rules → Site search: the Ukrainian and the Russian row of one position are one price row while the copies have as many rows; otherwise each is found by its own title and shown in its own language (task 1)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the price fields of a Russian copy differ from the Ukrainian ones in the local data → a paired row shows the Ukrainian row's (DOMAIN → Content connector)
- Docs vs reality: mismatch: `content-mcp` loads its classes only with the MCP adapter active → site-search's `bootstrap.php` requires `CityPrice.php` itself
- Docs vs reality: mismatch: the search fields of the header already escape the query → only the heading changes
- Design: deviation: the artboard titles the other sections «Послуги:» and «Статті блогу:» → left as they are, the sprint's goal keeps everything else as before
- Design: deviation: the artboard draws the price-page link and «Записатись» → left out, the step names them for later sprints; `linked_page`, which it does not draw, stays
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `search.php` — consuming features: `core`, `search-stats`; `inc/utils/polylang-string-translations.php`, `source/styles/app.css` and the built `assets/` — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- The contacts name a city in the page's language → the phone is looked up by the term's translated name, and by its own name where no translation is entered.
- The artboard's title is one size smaller than the page's → the row's title takes the artboard's size, while the price column keeps the page's own width.
