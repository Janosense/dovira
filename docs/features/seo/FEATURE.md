# Feature — seo

<!-- playbook: v3.0.4. One per feature, at docs/features/seo/FEATURE.md
     beside its sprints/. Read whole at the start of every step. Shape,
     triggers and what does not belong here: docs/CONTRACTS.md →
     `### docs/features/{feature}/FEATURE.md`. -->

## Scope
Makes each city site say to search engines what a visitor sees: home links
with a closing slash, one breadcrumb trail per page, the clinic and its
addresses, a staff member and an article's author, dates and publisher as
structured data inside Yoast's graph. It shows an article's author and
dates to the reader, gives Yoast titles of price pages a price that
follows the price list, and keeps a reviews page filled by staff and, once
connected, from the clinic's Google profiles.

## Fit
- **Code path:** `wp-content/themes/dovira/inc/features/seo/` (theme feature; styles in `source/styles/features/seo/`, tests in `tests/Unit/Seo/`)
- **Entry point:** `inc/features/seo/bootstrap.php`, required by one line in `functions.php`
- **Depends on:** `core` — the public templates and their breadcrumbs (`index.php`, `single.php`, `single-employee.php`, `single-service.php`, `single-vacancy.php`, `search.php`, `404.php`, `templates/sub-service.php`), `template-parts/header/site-header.php`, `site-header-simple.php` and `template-parts/footer/site-footer.php` (the logo links), `inc/acf/fields/option-page-settings.php` (`contacts_cities`), `inc/acf/fields/post-type-employee.php`, the post type `post`, `dovira_page_url()`, `dovira_allowed_block_types()`, `inc/utils/polylang-string-translations.php`, the translate commands' `PostCopier`, `MetaExtractor`, `TranslateCommand` and `ExportTranslationsCommand`; `site-search` — `templates/price-page.php`, `PricePage` (the price a price page shows), `PricePageFields::TEMPLATE`, `SiteCity` (the clinic addresses of this site's city) and `Settings` (a list of Contacts kept in Ukrainian for both languages); `content-mcp` — `Schema`, `PostReader`, `PostWriter` and `Translator`, which read, write and carry into a Russian copy the fields this feature adds to `post`; `page-cache` — the action `dovira_content_changed` and `Rule`; `city-popup` — `Sites::city()`; Yoast SEO — its Schema API (`wpseo_schema_graph_pieces`, `wpseo_breadcrumb_links`, the per-piece filters), its replacement variables and its «Site representation» setting; Polylang (`pll_home_url()`, `pll_get_post()`, `pll_current_language()`)
- **Exposes:** `HomeLink::url()`, the home address of the current language with a closing slash, for every template that links to the home page; `template-parts/breadcrumbs.php`, the breadcrumb row of the open page from its trail (`Trail::of_page()`), for every template that shows breadcrumbs, with the width class of the wrapper as the argument `wrapper`; `ArticleAuthorFields`, the names of an article's author fields, for every copy of an article; the Yoast variable `%%dovira_price%%`, the price phrase of a price page, for its title and description

## Structure
| Module | Where | Responsibility |
|---|---|---|
| home link and breadcrumb trail | `inc/features/seo/` | the home address of a language and the trail of a page, for the row on the page and for the markup |
| structured data | `inc/features/seo/` | the clinic, staff member, author and publisher pieces of Yoast's graph |
| article author | `inc/features/seo/` | who an article names as its author, its dates, and the author block |
| price variable | `inc/features/seo/` | the price phrase of a price page for Yoast titles and descriptions |
| reviews | `inc/features/seo/`, the block «Відгуки» in `inc/features/seo/blocks/reviews/` | the entered reviews, the connection to Google, the daily renewal, the kept reviews and the block «Відгуки» |

## Data
—

## Roadmap
- Sprint 1 — every home link ends with a slash, a page has one breadcrumb trail in its markup, the one the visitor sees, and the home pages and staff pages describe the clinic and the person validly (`sprints/SPRINT-1.md`)
- Sprint 2 — an article shows its author and dates and says the same in its markup, and a price page's SEO title follows the price list (`sprints/SPRINT-2.md`)
- Sprint 3 — each city site has a reviews page showing the rating and the reviews staff entered for each clinic address (`sprints/SPRINT-3.md`)
- Sprint 4 — the reviews page of a connected address shows Google's reviews and rating, renewed daily (`sprints/SPRINT-4.md`)
