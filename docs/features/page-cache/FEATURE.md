# Feature — page-cache

<!-- playbook: v3.0.4. One per feature, at docs/features/page-cache/FEATURE.md
     beside its sprints/. Read whole at the start of every step. Shape,
     triggers and what does not belong here: docs/CONTRACTS.md →
     `### docs/features/{feature}/FEATURE.md`. -->

## Scope
Keeps a copy of every public page of each city site and answers a visitor
who is not signed in from it before WordPress loads, so a visit costs the
host almost no processor time; any change of content, settings, menus or
translations drops the copies, so the next visitor sees it. It also keeps
the list of price rows the search reads, so a suggestion or a results page
does not read every service again, while the search finds, orders and
records exactly as before.

## Fit
- **Code path:** `wp-content/themes/dovira/inc/features/page-cache/` (theme feature; tests in `tests/Unit/PageCache/`)
- **Entry point:** one `require_once` of `inc/features/page-cache/bootstrap.php` in `functions.php`; and, outside git on each install, `WP_CACHE` in `wp-config.php` with a `wp-content/advanced-cache.php` that only loads `inc/features/page-cache/serve.php`.
- **Depends on:** `site-search` — `PriceRows::all()`, which answers from a kept list, and `PriceRows::forget()`, which this feature calls on `dovira_content_changed` to drop it; `content-mcp` — its writers (`PostWriter`, `TermWriter`, `MediaWriter`, the price-row write), after which the copies are dropped; `core` — the public post types, the options page «Settings», the menus, the Polylang strings and the `wp dovira translate*` commands, each a way content changes; the build's `assets/.vite/manifest.json`, which marks the version of the code a copy was made by; the plugin `dovira-seo`, whose two `template_redirect` output buffers (priorities 2 and 3) rewrite the page before it is kept, and which answers `/llms.txt` itself on `parse_request`; Simple Custom Post Order (`scp_update_menu_order`, `scp_update_menu_order_tags` after a drag; its «Reset order» fires no action); Enable Media Replace (`emr/cache/flush` after a replaced file); Contact Form 7, whose form markup is part of a page; Polylang's string translations, kept in the term meta `_pll_strings_translations` of each language, and its cookie `pll_language`, which every page answer sets and no page depends on.
- **Exposes:** the action `dovira_content_changed`, which any code fires after it changes what a public page shows and which drops every copy and the kept list of this install; the filters `dovira_page_cache_lifetime` (int seconds, default one day, at least 60) and `dovira_page_cache_ignored_query` (list of query names that do not make another page, default the advertising marks `utm_*`, `gclid`, `fbclid`).

## Structure
| Module | Where | Responsibility |
|---|---|---|
| Rule | `inc/features/page-cache/Rule.php` | whether a request and its answer have a copy, and under which key |
| Store | `inc/features/page-cache/Store.php` | writes, reads and drops the copy files of this install under `wp-content/cache/dovira-pages/` |
| Capture | `inc/features/page-cache/Capture.php` | keeps a built page that has a copy, with the mark of its time |
| Serve | `inc/features/page-cache/serve.php`, `inc/features/page-cache/Answer.php` | answers a good copy — this build's, not past its moment — before WordPress loads, with no WordPress function; `serve.php` is what the drop-in loads, `Answer` decides |
| Changes | `inc/features/page-cache/Changes.php` | fires `dovira_content_changed` on every way content changes, and drops on it |
| Kept list | `inc/features/site-search/PriceRows.php` (shared code of `site-search`) | the list of price rows per language, kept as a transient and dropped on `dovira_content_changed` |

## Data
—

## Roadmap
- Sprint 1 — a visitor who is not signed in gets a public page from its copy, and any change is on the site for the next visitor (`sprints/SPRINT-1.md`)
- Sprint 2 — the search answers as before without reading every service again, and each install has its set-up checklist (`sprints/SPRINT-2.md`)
