# Feature — price-list

<!-- playbook: v3.0.4. One per feature, at docs/features/price-list/FEATURE.md
     beside its sprints/. Read whole at the start of every step. Shape,
     triggers and what does not belong here: docs/CONTRACTS.md →
     `### docs/features/{feature}/FEATURE.md`. -->

## Scope
Makes a service's price row what one city site needs: a title, a
description, one price and a price page, with every row of a service shown
on its site and a row without a price showing the city's phone. It brings
the rows stored on each install to that shape, removes the per-city fields
and the «Linked page» link from the admin and from every reader, and lets
the owner and the content manager change, add, delete and move price rows
through the connector.

## Fit
- **Code path:** `wp-content/themes/dovira/inc/features/price-list/` (theme feature; tests in `tests/Unit/PriceList/`; the command `wp dovira prices-migrate`; changes the price row's fields in `inc/acf/fields/post-type-service.php` and its readers in `site-search` and `content-mcp`)
- **Entry point:** `inc/features/price-list/bootstrap.php`, required by one line in `functions.php`; the command is registered in `inc/cli.php`
- **Depends on:** `core` — `inc/acf/fields/post-type-service.php` (the `prices` repeater and the `image` field), `single-service.php` with the city tabs' styles in `source/styles/components/service.css`, `inc/acf/blocks/services/template.php`, the modules `init-service-price-lists.js` and `services-search.js`, the taxonomy `service-city`, `inc/cli.php` and the translate commands' `PostCopier` and `MetaExtractor`; `site-search` — `PriceRow`, `PriceRows`, `SiteCity`, `PriceSearch`, `Suggestions`, `PricePage`, `PriceRowAddress`, `search.php`, `templates/price-page.php`, `suggestions-logic.js`, `price-row.js` and `price-row-logic.js` (which open the city tab of a found row), and its `bootstrap.php`, which loads `CityPrice`; `content-mcp` — `PriceRows`, `PriceRowActions`, `ChangePriceRows`, `CreatePost` (whose tool description names a row's linked page), `PostReader`, `PostWriter`, `Schema`, `Translator`, `Catalogue`, `Server::INSTRUCTIONS` and `Dump`, which its `bootstrap.php` loads only where the Abilities API and the MCP adapter exist; `search-stats` — the count of rows a price-list filter leaves; `page-cache` — the action `dovira_content_changed` and the kept list of price rows; `city-popup` — `Sites::city()`, the city of this install; Polylang (`pll_get_post`)
- **Exposes:** the price a price row shows, for whatever prints or returns one; the command `wp dovira prices-migrate`

## Structure
| Module | Where | Responsibility |
|---|---|---|
| the row's price | `inc/features/price-list/` | the amount a price row shows, or none |
| the migration | `inc/features/price-list/` | the list of what changes on this install, the write after a dump, the clean-up of the removed fields' stored values |

## Data
—

## Roadmap
- Sprint 1 — on each install every stored price row has one price and the site looks as it did (`sprints/SPRINT-1.md`)
- Sprint 2 — the admin, the service page, the search, the price page, the connector and the translate commands know only the one price, and the removed fields' stored values are gone (`sprints/SPRINT-2.md`)
- Sprint 3 — through the connector a price row is changed, added, deleted and moved, in several services after one preview (`sprints/SPRINT-3.md`)
