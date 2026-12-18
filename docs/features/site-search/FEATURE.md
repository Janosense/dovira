# Feature — site-search

<!-- playbook: v3.0.4. One per feature, at docs/features/site-search/FEATURE.md
     beside its sprints/. Read whole at the start of every step. Shape,
     triggers and what does not belong here: docs/CONTRACTS.md →
     `### docs/features/{feature}/FEATURE.md`. -->

## Scope
Makes the search of each city site find what a pet owner actually looks for —
a price — and lets them act on it: a price row is found whatever the letter
case, in Ukrainian or Russian and with a misspelling; a found row and every
row of a service's price list have «Записатись», which opens the contact form in a dialog; an administrator adds
price pages for the rows they choose; the header search suggests price pages
and prices while the visitor types. Staff keep a synonym dictionary,
quick links and the popular services of the empty results page in the admin.
A visitor also finds a published staff member of the city by name or by
position, in the results and in the suggestions.

## Fit
- **Code path:** `wp-content/themes/dovira/inc/features/site-search/` (JS in `source/scripts/features/site-search/`, styles in `source/styles/features/site-search/`, tests in `tests/Unit/SiteSearch/` and `tests/js/site-search/`)
- **Entry point:** `inc/features/site-search/bootstrap.php`, required by one line in `functions.php`
- **Depends on:** `search.php` (the results page and what `search-stats` counts on it); `template-parts/header/site-header.php` (the header and mobile search forms); `single-service.php`, `inc/acf/blocks/services/template.php` and the modules `services-search.js`, `init-service-price-lists.js` (the price list, the two filters and their `data-search` text); `inc/acf/fields/post-type-service.php` (the `prices` repeater), the post type `employee` with its field `position` (`inc/acf/fields/post-type-employee.php`), its `service-city` terms and the team page's order kept by Simple Custom Post Order, `inc/acf/fields/post-type-conversation.php` and `inc/acf/fields/option-page-settings.php`; `inc/utils/conversation.php` and `inc/utils/telegram.php` (the contact-form pipeline); `inc/template-functions.php` (the meta `key_words_services`, by which `search.php` finds service tiles); `inc/rest-api.php`; `source/scripts/modules/toggle-mobile-nav.js` (the opened mobile menu); `source/scripts/app.js` and `source/styles/app.css`; `inc/utils/polylang-string-translations.php`; Polylang (`pll_get_post()`, `pll_current_language()`); Contact Form 7; `search-stats` (`ResultsCount::shown()`, `ResultLink::attributes()`, `recordSearch()`, `recordClick()`, `onHidden()`); `content-mcp` (`PostWriter`, `PriceRows`, `UpdatePriceRow`, `CreatePost`, `Catalogue`); `price-list` (`RowPrice::of()`, the price a row shows); `seo` (`template-parts/breadcrumbs.php`, the breadcrumb row of the price page and of the results page); `city-popup` (`Sites::city()`, `isOutside()` and `isPlainClick()` of `logic.js`)
- **Exposes:** the filters `dovira_site_search_typo_length` (int letters, default 5, at least 1), `dovira_site_search_ignored_length` (int letters, default 2, at least 0), `dovira_site_search_suggestions_length` (int letters, default 3, at least 1) and `dovira_site_search_suggestions_size` (int items, default 3 for `price_pages`, -1 for `prices` and 5 for `employees`, a negative value meaning no limit; the group `price_pages`, `prices` or `employees` as the second argument); `PricePageFields::TEMPLATE`, the template of a price page; `SiteCity::current()`, this install's city with its name and its rows of Contacts in the language of the page; `Settings::in()`, a «Settings» value in a given language, and `Settings::only_in_source()`, which hides a field shared by both languages on the Russian «Settings»; `PriceRows::all()`, the price rows of a language, answered from a list kept as a transient (a day at most, its name carrying the generation in the option `dovira_price_rows_generation`), and `PriceRows::forget()`, which drops both languages' lists and starts a new generation — `page-cache` calls it on `dovira_content_changed`

## Structure
| Module | Where | Responsibility |
|---|---|---|
| Matching: `Matcher`, `TitleOrder`, `Title`, `Normalizer`, `Limits`, `Synonyms` | `inc/features/site-search/` (namespace `dovira\SiteSearch`) | the one rule that decides whether a query finds a title, and the order of what it finds |
| Search sources: `PriceRows`, `PriceRow`, `SiteCity`, `PriceSearch`, `StaffSearch`, `SearchText` | `inc/features/site-search/` | the price rows, price pages and services of this install as the rule reads them, in both languages; this install's city with its prices and contacts; the price rows and the staff members of this city a query finds; the text the two filters look in |
| Suggestions: `SuggestionsController`, `Suggestions`, `SuggestionsBox`, `ElsewhereBox`, `PriceRowAddress` | `inc/features/site-search/` | the public read route the header search and the price-list filter ask, what it answers, the list's closed place and texts under a search form and under a price list, and the address of a price row on its service's page |
| Results page: `QuickLink`, `EmptyResults`, `ServiceTile` | `inc/features/site-search/` | the card above the results, what a page that lists nothing offers, and a service's tile |
| Booking: `BookingButton`, `BookingDialog`, `BookingForm`, `BookingRow` | `inc/features/site-search/` | the dialog with the contact form and the price row a request carries |
| Price page: `PricePage`, `PricePageFields`, `PricePageLink` | `inc/features/site-search/`, page template «Сторінка ціни» of `service` (`templates/price-page.php`) | the page of a priced item, the rows that name it and their link to it |
| Settings: `Settings`, `PopularServices` | `inc/features/site-search/` | the form of the dialog, the synonym dictionary, the quick links, the popular services |
| Browser modules: `booking.js`, `booking-logic.js`, `suggestions.js`, `suggestions-logic.js`, `price-row.js`, `price-row-logic.js`, `filter-logic.js`, `elsewhere.js`, `elsewhere-logic.js` | `source/scripts/features/site-search/` | the suggestions list, the dialog, the scroll to a row, what the two filters keep, what the other services have |

## Data
- the subfield `price_page` of a `service`'s `prices` rows
- the fields `lead` and `picture` of a `service` on the template «Сторінка ціни»
- the field `price_row` of a `conversation`
- the settings `booking_form`, `search_synonyms`, `search_quick_links`, `search_popular_services`

## UI
| Screen | Route | In code | Artboard |
|---|---|---|---|
| SearchResults | `/?s={query}` | `search.php` | `design/site-search-v1/SearchResults--*` |
| Suggestions | the header search of every page | `template-parts/header/site-header.php` | `design/site-search-v1/Suggestions--*` |
| BookingDialog | every page that prints «Записатись» | `inc/features/site-search/BookingDialog.php` | `design/site-search-v1/BookingDialog--*` |
| PricePage | `/services/{service}/{slug}/` | `templates/price-page.php` | `design/site-search-v1/PricePage--*` |
| Service | `/services/{slug}/` | `single-service.php` | `design/site-search-v1/Service--*` |

## Roadmap
- Sprint 1 — «стерилізація», «Стерилизация» and a misspelt word show the price rows on the results page (`sprints/SPRINT-1.md`)
- Sprint 2 — a visitor leaves a request from a found price row through «Записатись» (`sprints/SPRINT-2.md`)
- Sprint 3 — an administrator adds a price page and names it in a price row, in wp-admin and through the connector (`sprints/SPRINT-3.md`)
- Sprint 4 — the header search suggests price pages, prices and services while the visitor types (`sprints/SPRINT-4.md`)
- Sprint 5 — the synonym dictionary acts in the search, the suggestions and both filters, and the price-list filter shows what other services have (`sprints/SPRINT-5.md`)
- Sprint 6 — quick links, the order of results and the empty results page (`sprints/SPRINT-6.md`)
- Sprint 7 — a visitor finds a staff member of the city by name or position in the results and in the suggestions (`sprints/SPRINT-7.md`)
