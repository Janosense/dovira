# Feature — search-stats

<!-- playbook: v3.0.4. State document, read whole at the start of every step
     of the feature. Shape, triggers and what does not belong here:
     docs/CONTRACTS.md → `### docs/features/{feature}/FEATURE.md`. -->

## Scope
Records what visitors search for on each city site — the header search, the
filter of the services list and the filter of a service's price list — and
adds up to three blocks with the five most frequent queries of yesterday and
of the last 28 days to the daily Telegram report of `ga-telegram-bridge`, and
on Mondays one more with the header-search queries of the week that found
nothing, so the owner sees what people look for and what they do not find.

## Fit
- **Code path:** `wp-content/themes/dovira/inc/features/search-stats/` (JS in `source/scripts/features/search-stats/`, tests in `tests/Unit/SearchStats/`)
- **Entry point:** `inc/features/search-stats/bootstrap.php`, required by one line in `functions.php`
- **Depends on:** `search.php` (prints the query and its results count as data attributes, and what each found item is); `source/scripts/modules/services-search.js` and `init-service-price-lists.js` (hand their inputs and lists to the recorder); `inc/acf/blocks/services/template.php` and `single-service.php` (print `data-search-stats-context` and what each item is); `source/scripts/app.js` (calls `recordSiteSearch()`); `inc/rest-api.php` (registers the controllers); plugin `ga-telegram-bridge` ≥ 0.3.0 for the filter `gatb_extra_blocks` — without it nothing is rendered and recording continues
- **Exposes:** the routes `POST dovira/v1/search-stats/record` and `…/click` (`API.md`); the filter `dovira_search_stats_retention_days` (int, default 90, at least 29); the filter `dovira_search_stats_not_found_weekday` (ISO-8601 weekday 1–7, default 1 — Monday; anything else is Monday); `recordSearch( level, query, contextId, results )`, `recordClick( level, query, result )` and `onHidden( callback )` in `record.js`; `ResultLink::attributes()`, what a found item is, for whatever prints one

## Structure
| Module | Where | Responsibility |
|---|---|---|
| `Schema` | `inc/features/search-stats/Schema.php` | creates and upgrades the two tables with `dbDelta()` |
| `Purge` | `inc/features/search-stats/Purge.php` | the daily deletion of old rows |
| `Normalizer` | `inc/features/search-stats/Normalizer.php` | the one normalization of a query |
| `RecordController`, `Repository` | `inc/features/search-stats/` | validation and the one insert of a search; the report's reads |
| `ClickController`, `ClickRepository`, `ResultLink` | `inc/features/search-stats/` | validation and the one insert of a click; the kinds of found items and their attributes on the page |
| `ResultsCount` | `inc/features/search-stats/ResultsCount.php` | counts what `search.php` lists |
| `Periods`, `Stats`, `SearchStats`, `TopQuery` | `inc/features/search-stats/` | yesterday, 28 days, the week and the weekday in the site's zone; the six top-five lists and the week's queries that found nothing |
| `Renderer` | `inc/features/search-stats/Renderer.php` | the blocks of the message; the `gatb_extra_blocks` callback |
| `record.js`, `record-logic.js` | `source/scripts/features/search-stats/` | the browser recorder; what a left filter field and an opened result record |

## Data
- table `{prefix}dovira_search_queries`
- table `{prefix}dovira_search_clicks`
- option `dovira_search_stats_db_version`
- cron event `dovira_search_stats_purge`

## UI
| Screen | Route | In code | Artboard |
|---|---|---|---|
| Search blocks of the daily report | the Telegram message of `ga-telegram-bridge`, after its own blocks and before the GA link | `Renderer::blocks()` | none — the template below |

The template, one blank line between blocks:
```
🔎 <b>Пошук по сайту</b>
Вчора:
1. {query} — {count}[ · нічого не знайдено]
За 28 днів:
1. {query} — {count}[ · нічого не знайдено]

🗂 <b>Пошук у переліку послуг</b>
Вчора:
1. {query} — {page title} — {count}
За 28 днів:
—

💊 <b>Пошук у послугах</b>
Вчора:
1. {query} — {service title} — {count}
За 28 днів:
1. {query} — {service title} — {count}

🕳 <b>Шукали й не знайшли за тиждень</b>
1. {query} — {count}
```
Up to five rows per list, by count, then by the latest search; an empty list
prints `—`, and a level with two empty lists adds no block; the last block
comes only on the day `dovira_search_stats_not_found_weekday` names (Monday),
lists the header queries of the seven days before whose every search found
nothing — up to twenty, in the same order — and is left out when there are
none; a title is the
Ukrainian source post of `context_id`, or `(видалено)`; a query longer than
40 characters keeps its first 40 and gets `…`; `{count}` is plain digits.

## Roadmap
- Sprint 1 — every search on both sites lands in the table, so rows accumulate on production before the first report (`sprints/SPRINT-1.md`)
- Sprint 2 — the morning report on both installs carries the three search blocks (`sprints/SPRINT-2.md`)
- Sprint 3 — a filter query is recorded once, a click on a result is recorded, and Monday's report lists what was searched and not found (`sprints/SPRINT-3.md`)
