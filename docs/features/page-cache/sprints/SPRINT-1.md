# SPRINT 1 — Page copies (from 2026-12-11)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `page-cache/sprint-1-page-copies` task branches → `master`
**Goal:** On an install set up for it, a visitor who is not signed in gets a
public page of the site from a kept copy, answered before WordPress loads,
and the page's source ends with the time the copy was made. A change of
content, of the «Settings», of a menu or of a string translation — saved in
wp-admin, written through the connector or by a `wp dovira` command — is on
the site for the next visitor. A signed-in person, a results page of the
search, a form and every address that depends on the request get no copy,
and an install without the set-up builds every page as before.

## Fixed decisions
- The copies are kept, answered and dropped by the theme's own feature, with no cache plugin, no server cache and no outside network (DECISIONS 2026-12-11 — [page-cache] Copies of public pages are kept, served and dropped by the theme's own code, with no cache plugin).
- A copy is answered by `wp-content/advanced-cache.php`, which only loads the feature's file from the theme; no rule of who gets a copy lives in `.htaccess` (DECISIONS 2026-12-11 — [page-cache] A copy is answered by WordPress's `advanced-cache.php` drop-in, which only loads the theme's code).
- Any change drops every copy of the install; which pages a change touches is never computed (DECISIONS 2026-12-11 — [page-cache] Copies of public pages are kept, served and dropped by the theme's own code, with no cache plugin).
- The site always opens in Ukrainian until the visitor switches the language, so the home page has a copy like any other page (confirmed by the owner, 2026-12-11).
- Nothing is designed: the feature has no screen of its own (DECISIONS 2026-12-11 — [page-cache] No UI design phase).
- The lifetime of a copy and the advertising marks of an address are filters with defaults, not constants (root `CLAUDE.md` → Core rule 3).

## Steps

### [ ] Step 1 — Delta-audit of the pages and of the ways content changes
- **Tasks:**
  - Read `FEATURE.md` → Fit of `core`, `site-search`, `search-stats`, `city-popup` and `content-mcp`, and the shared code a public page passes through: `functions.php`, `header.php`, `footer.php`, `search.php`, `404.php`, `templates/`, `template-parts/`, the output buffer of the plugin `dovira-seo`, Contact Form 7's form markup, Polylang's language choice and Yoast's head.
  - Confirm that no public page differs by visitor, cookie, signed-out request header or moment other than the year in the footer, and that Polylang's detection of the browser's language is off in the local database; report anything that does differ.
  - List every way what a public page shows can change, each with the WordPress hook that follows it: a save, a trash, a restore and a status change of each public post type and of an attachment; a term; the options page «Settings» in each language; a menu; a Polylang string translation; the drag order of Simple Custom Post Order; a replaced file of Enable Media Replace; the writers of `content-mcp`; the `wp dovira translate*` and import commands; a switch of theme or plugin.
  - List what changes no public page and must drop nothing: a `conversation`, an `application`, a `questionary`, a search-statistics row, a run of the daily report, a dump of the connector.
  - Note the shared-code touchpoints of the feature (`functions.php`, `site-search`'s `PriceRows`) and confirm the plan does not conflict with the sibling features; the check command `bin/check.sh` exists and is not changed.
- **Tests:** —
- **Verification (manual):** The step's report names every way content changes and everything on a public page that depends on the visitor or the moment; nothing is opened.
- **Depends on:** —

### [ ] Step 2 — Which page has a copy, and keeping it
- **Tasks:**
  - Build the rule that decides from the request (method, address, query, cookies) and from the answer (status, type) whether a page has a copy and under which key, the names of `dovira_page_cache_ignored_query` being left out of the key.
  - Build the store that writes a copy as a file under `wp-content/cache/dovira-pages/`, whole or not at all, with the mark of the code's build and the moment the copy stops being good (`dovira_page_cache_lifetime`).
  - Keep every built page that has a copy, as the visitor received it — after the output buffer of `dovira-seo` — ending with a comment that names the time the copy was made.
  - Register the feature with one `require_once` in `functions.php`.
- **Tests:** only a `GET` of a visitor who is not signed in has a copy; a page that was not found, a redirect and an answer that is not HTML have none; a results page of the search, a REST address, a feed, a sitemap and `robots.txt` have none; an address that differs only by advertising marks has the same copy, an address with any other query has none; each language and each install has its own copies; a copy that cannot be written leaves the page as it was built.
- **Verification (manual):** On the local site, in a private window, open the home page, a service and the Russian home page: the folder `wp-content/cache/dovira-pages/` gets one file for each. Open `/?s=вакцинація`, an address that does not exist and the home page while signed in to wp-admin: no file is added. Open the home page with `?utm_source=test`: no second file for the home page appears.
- **Depends on:** Step 1

### [ ] Step 3 — A copy answers before WordPress loads
- **Tasks:**
  - Build `serve.php`, which uses the same rule with no WordPress function, answers a good copy with the headers of the page and stops, and lets WordPress build the page otherwise.
  - A copy made by another build of the code, or past its moment, is not answered and is replaced by the page built now.
  - A copy that cannot be read is passed over, and the page is built.
  - Set up the local install: `WP_CACHE` and a `wp-content/advanced-cache.php` that only loads `serve.php` (both outside git), and describe the two items where the local set-up is described.
- **Tests:** a good copy is answered to a visitor who is not signed in and to nobody else; a copy of another build is never answered; a copy past its lifetime is made anew; an unreadable copy never fails the page; without the set-up every page is built as before.
- **Verification (manual):** In a private window open a service page twice and look at the end of the page's source: the second time it ends with «копія від …» and the time of the first visit. Sign in to wp-admin and open the same page: no such ending. Run `npm run build` in the theme after a change of a style and open the page in the private window: the first visit has a new time.
- **Depends on:** Step 2

### [ ] Step 4 — Any change drops the copies
- **Tasks:**
  - Fire the action `dovira_content_changed` on every way content changes that Step 1 listed — wp-admin, the connector's writers, the `wp dovira` commands — and on nothing that Step 1 listed as changing no public page.
  - Drop every copy of the install on that action, so the next visit of any page is built and kept anew.
  - Write the rule for new code — a new way to change content fires the action, a new page that depends on the request is left out by the rule of Step 2 — where the contracts put it.
- **Tests:** a saved change of content, settings, menus or translations is on the site for the next visitor; a change through the connector and by a command drops the copies like a save in wp-admin; a form submission, a search-statistics row and a run of the report drop nothing; a change on one install leaves the other install's copies.
- **Verification (manual):** In a private window open a service page and the services list until both end with «копія від …». In wp-admin change one price of that service and press «Оновити»: the next visit of both pages in the private window shows the new price, in Ukrainian and in Russian. Change a phone in «Settings», the title of a menu item and the order of two services by dragging: each is on the site at the next visit. Send the contact form: the pages opened after it still end with the earlier «копія від …».
- **Depends on:** Step 3
