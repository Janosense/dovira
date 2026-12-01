# Step plans — site-search, Sprint 6

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 6, Step 1: Quick links   (status: closed)
### Branch
`site-search/sprint-6-quick-links` ← `master`
### Tasks (ordered)
- [x] **1. The setting.** The tab «Search» of `option-page-settings.php` gets the repeater `search_quick_links`, one entry per row: its words and phrases in one text (`words`) separated by commas, and the target (`quick_link_page`, one published Ukrainian page, service or blog article); the list is kept, read and offered in Ukrainian only. `QuickLink` gives the target of a query that is, normalized, exactly one of an entry's words or phrases, in the language of the page, or nothing. **Touches shared code — may affect other features:** `inc/acf/fields/option-page-settings.php` (`core`) → `feat(site-search): keep quick links in the settings`
- [x] **2. The card.** `search.php` prints `QuickLink`'s card «Швидкий перехід» — the target's title and the button «Перейти» — above the results; `ResultsCount::shown()` counts it as one; its styles go to `search-results.css`; two new Polylang strings; `npm run build`. **Touches shared code — may affect other features:** `search.php` (`core`, `search-stats`), `inc/features/search-stats/ResultsCount.php` (`search-stats`), `inc/utils/polylang-string-translations.php`, `assets/` (every feature) → `feat(site-search): show a quick link above the results`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/QuickLink.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/inc/acf/fields/option-page-settings.php`
- `wp-content/themes/dovira/search.php`, `inc/features/search-stats/ResultsCount.php`, `inc/utils/polylang-string-translations.php`
- `wp-content/themes/dovira/source/styles/features/site-search/search-results.css`, `assets/**`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/QuickLinkTest.php` (new), `tests/Unit/SearchStats/ResultsCountTest.php`
- `docs/DATA-MODEL.md`, `docs/DOMAIN.md`, `docs/features/site-search/FEATURE.md`
### Tests to write
- `QuickLinkTest` (Theme unit) — a query equal to a listed word or phrase, whatever its case and punctuation, gives its target, and one that only contains it or holds no word gives none; on a Russian page the target is the Russian copy; an entry whose page is gone, not published or without a copy in the page's language gives no card, and a later entry with the same word still does; the list is the Ukrainian one in either language; only published Ukrainian pages are offered; the card escapes the title
- `ResultsCountTest` (Theme unit) — a quick link counts as one result
### Docs to update
- `docs/DATA-MODEL.md` → the block `options page acf-options-settings`; Relations: what `search_quick_links.quick_link_page` names (task 1)
- `docs/features/site-search/FEATURE.md` → Structure: the Settings row (task 1)
- `docs/DOMAIN.md` → Rules → Site search: the quick-link sentence (tasks 1 and 2)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the options are stored per language, the list is one for both → the Ukrainian options hold it, as the dictionary (task 1)
- Docs vs reality: mismatch: the step names no target without a published Russian copy → no card on the Russian page, as a price row's link (task 1)
- Design: matches the artboard `SearchResults--quick-link`
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/acf/fields/option-page-settings.php`, `search.php`, `inc/features/search-stats/ResultsCount.php`, `inc/utils/polylang-string-translations.php` and the built `assets/` — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
- Does the statistics count the card as a found result? **A (recommended)** — yes, one: a query answered only by a card is not reported as «нічого не знайдено» and does not get the empty page of Step 3. **B** — no: task 2 leaves `ResultsCount` and its test as they are, and such a query is reported as not found. Resolved: A
### Mid-step decisions
- An entry may lead to a `page`, a `service` or a `post`; of two entries with one word, the first whose page is published in the language of the page is shown.
- A query is compared whole and normalized, without the dictionary and without a tolerance for misspellings.
- The button's Polylang string is `Go to page`, not «Go», so that the key says where it is used.
- The heading «Services found in» stands empty when only child services are found; it did before this step and is left as it is.

## Plan — Sprint 6, Step 2: The order of results   (status: closed)
### Branch
`site-search/sprint-6-order` ← `master`
### Tasks (ordered)
- [x] **1. The order of prices.** `TitleOrder` puts the titles that are exactly the query first, then those that begin with it, then the rest in the order given, in either language form of a title and normalized as the matching rule does; `PriceSearch::find()` gives its rows in it. → `feat(site-search): list an exact price first`
- [x] **2. The order of services and sections.** `search.php` gives the service tiles in `TitleOrder`, prints the sections in the order card, «Ціни», «Послуги», pages, team, blog articles, and prints the services' heading only with a tile under it. **Touches shared code — may affect other features:** `search.php` (`core`, `search-stats`) → `feat(site-search): put the blog articles last in the results`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/TitleOrder.php` (new), `PriceSearch.php`, `bootstrap.php`
- `wp-content/themes/dovira/search.php`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/TitleOrderTest.php` (new), `PriceSearchTest.php`
- `docs/DOMAIN.md`, `docs/features/site-search/FEATURE.md`
### Tests to write
- `TitleOrderTest` (Theme unit) — an exact title comes before one that only begins with the query, and that before the rest, each group in the order given; either language form of a title counts, normalized; a synonym or a misspelt title is one of the rest; a query without a word changes nothing
- `PriceSearchTest` (Theme unit) — the found rows come in that order, as many as before, and a service's tile leads to the first of its rows in it
### Docs to update
- `docs/features/site-search/FEATURE.md` → Structure: the Matching row (task 1)
- `docs/DOMAIN.md` → Rules → Site search: the sentence about the order of the results (tasks 1 and 2)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the Tests name the last section, a page's look (Core rule 7) → an item of the guide; services have no price-list order → the order the results page finds them in
- Design: deviation: `SearchResults--found` titles the sections «Послуги:» and «Статті блогу:» and `SearchResults--quick-link` «Сторінки:» → the shipped strings stay, the wording is their Polylang value
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `search.php` — consuming features: `core`, `search-stats` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
- The services' heading is printed with nothing under it when only services inside another service are found (they are not listed): hide it here? **A (recommended)** — yes: the artboards draw no heading without items, and Step 3's empty page would have it. **B** — no: task 2 leaves the heading's condition as it is. Resolved: A
### Mid-step decisions
- «Begins with» compares the normalized words joined by a space, so a begun last word counts («узд сер»), as in the matching rule.
- Services inside another service leave `$search_posts['service']` before the count, which never counted them.

## Plan — Sprint 6, Step 3: The empty results page   (status: implemented, awaiting verification)
### Branch
`site-search/sprint-6-empty-page` ← `master`
### Tasks (ordered)
- [x] **1. The setting.** The tab «Search» of `option-page-settings.php` gets `search_popular_services`, published Ukrainian services without a parent (no price pages) in the order staff put them; the list is kept, read and offered in Ukrainian only. `PopularServices` gives them in the language of the page, without those not published there. **Touches shared code — may affect other features:** `inc/acf/fields/option-page-settings.php` (`core`) → `feat(site-search): keep the popular services in the settings`
- [x] **2. The empty page.** When the count handed to the statistics is 0, `search.php` prints `EmptyResults`: «Нічого не знайшли», the text beneath it, «Записатись» without a row, this city's name and first phone, and under it «Найпопулярніші послуги» as service tiles; the tile moves from `search.php` into `ServiceTile`, which both print. Styles in `search-results.css`; three new Polylang strings; `npm run build`. **Touches shared code — may affect other features:** `search.php` (`core`, `search-stats`), `inc/utils/polylang-string-translations.php`, `assets/` (every feature) → `feat(site-search): offer a booking, the phone and the popular services when nothing is found`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/PopularServices.php`, `EmptyResults.php`, `ServiceTile.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/inc/acf/fields/option-page-settings.php`
- `wp-content/themes/dovira/search.php`, `inc/utils/polylang-string-translations.php`
- `wp-content/themes/dovira/source/styles/features/site-search/search-results.css`, `assets/**`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/PopularServicesTest.php`, `EmptyResultsTest.php` (new)
- `docs/DATA-MODEL.md`, `docs/DOMAIN.md`, `docs/features/site-search/FEATURE.md`
### Tests to write
- `PopularServicesTest` (Theme unit) — the chosen services in their order, on a Russian page their Russian copies; one that is gone, not published, without a copy in the page's language or a price page is skipped; the list is the Ukrainian one in either language; only published Ukrainian services without a parent are offered, and no price page
- `EmptyResultsTest` (Theme unit) — the block is printed only when nothing is listed; the phone is this city's; without a phone or a form there is no link or no button; without a chosen service there is no «Найпопулярніші послуги»; the button carries no row
### Docs to update
- `docs/DATA-MODEL.md` → the block `options page acf-options-settings`; Relations: what `search_popular_services` names (task 1)
- `docs/features/site-search/FEATURE.md` → Structure: the Settings row (task 1), a row for the empty page (task 2)
- `docs/DOMAIN.md` → Rules → Site search: the sentence about a results page that found nothing (tasks 1 and 2)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the options are stored per language, the list is one for both → the Ukrainian options hold it, as the dictionary (task 1)
- Design: matches the artboard `SearchResults--nothing-found`
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/acf/fields/option-page-settings.php`, `search.php`, `inc/utils/polylang-string-translations.php` and the built `assets/` — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- The condition of the block is the count handed to the statistics, so a page with a quick link only is not empty.
- A service tile without a picture prints none, where the template read its id from nothing; its unused `data-search` is gone, and its title is escaped.
- `QuickLink` stands in FEATURE.md with the results page, not with the settings.
