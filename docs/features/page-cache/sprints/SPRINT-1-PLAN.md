# SPRINT 1 — Page copies — plans

## Plan — Sprint 1, Step 1: Delta-audit of the pages and of the ways content changes   (status: closed)
### Branch
`page-cache/sprint-1-page-copies` ← `master`   (the **Branch** of `SPRINT-1.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. Delta-audit.** Read `FEATURE.md` → Fit of `core`, `site-search`, `search-stats`, `city-popup`, `content-mcp` and the shared code a public page passes through: `functions.php`, `header.php`, `footer.php`, `search.php`, `404.php`, `templates/`, `template-parts/`, the two `template_redirect` output buffers of `wp-content/plugins/dovira-seo/dovira-seo.php`, Contact Form 7's form markup (nonce, `_wpcf7_*` hidden fields), Polylang's language choice and Yoast's head. Confirm nothing on a public page differs by visitor, cookie, signed-out request header or moment except the footer's year, and read Polylang's `browser` setting from the local database (`ddev wp option pluck polylang browser`). Docker not reachable → stop and tell the user (global `CLAUDE.md`). List every way content changes with the hook that follows it (posts, attachments, terms, «Settings» per language, menus, Polylang strings, Simple Custom Post Order, Enable Media Replace, the `content-mcp` writers, the `wp dovira translate`, `translate-options`, `translations-export` and `translations-import` commands, a theme or plugin switch). List what must drop nothing (`conversation`, `application`, `questionary`, a search-statistics row or click, the daily report, a connector dump). Note the later steps' shared-code touchpoints (`functions.php`, `site-search`'s `PriceRows`) and their consumers. No code changes. The findings go into the verification guide. The one docs change is the Fit line below → `docs(page-cache): name the plugins a page copy depends on in the feature's fit`
### Files to create/change
- `docs/features/page-cache/FEATURE.md`
- `docs/features/page-cache/verification/sprint-1/step-1.md` (new, at the hand-over)
### Tests to write
none — the step adds no rule
### Docs to update
- `docs/features/page-cache/FEATURE.md` → Fit → Depends on: the plugin `dovira-seo` (its `template_redirect` output buffers, after which a copy is taken), `simple-custom-post-order` and `enable-media-replace` (ways content changes), plus any other way of change or shared file the audit finds unnamed — Contact Form 7's form markup, Polylang's string storage and cookie, the blood-donor block's nonce (task 1)
- `docs/features/page-cache/verification/sprint-1/step-1.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: `FEATURE.md` → Fit → Depends on does not name the plugins `dovira-seo`, `simple-custom-post-order` or `enable-media-replace`, which Steps 2 and 4 rely on → named in task 1
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: none. The step changes no code. The later steps' touchpoints (`functions.php` in Step 2, `PriceRows` in Sprint 2) are listed in the guide
- Not locally verifiable: n/a
### Questions / ambiguities
none

## Plan — Sprint 1, Step 2: Which page has a copy, and keeping it   (status: closed)
### Branch
`page-cache/sprint-1-page-copies` ← `master`   (the **Branch** of `SPRINT-1.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The rule.** `inc/features/page-cache/Rule.php` (`dovira\PageCache\Rule`, plain PHP, no WordPress function, so `serve.php` can use it in Step 3) decides from the request (method, host, path, query, cookie names) and from the answer (status, content type, whether WordPress built a search page) whether the page has a copy, and its key: host + path + the query left after the ignored names. The ignored names are an input, matched by exact name or by a `*` prefix. A signed-in cookie (`wordpress_logged_in_*`), `wp-postpass_*` or `comment_author_*` means no copy, and so do `/wp-admin/`, `/wp-login.php`, `/wp-json/`, `rest_route`, `/feed/`, sitemaps, `robots.txt`, `/llms.txt`, `/search/` and the query `s`. With `tests/Unit/PageCache/RuleTest.php` → `feat(page-cache): decide which page has a copy and under which key`
- [x] **2. The store.** `inc/features/page-cache/Store.php` writes a copy for a key under `wp-content/cache/dovira-pages/`: one file per key, named by its hash. The file holds the page, its headers, the build mark and the moment the copy stops being good. It is written to a temporary file in the same folder and renamed into place, so a copy is whole or absent. A folder or file that cannot be written gives `false`, with no exception and no partial file. The store also reads a copy back, which Step 3's serve uses. With `tests/Unit/PageCache/StoreTest.php` → `feat(page-cache): keep a copy as one whole file`
- [x] **3. Capture and registration.** `inc/features/page-cache/Capture.php` opens an output buffer on `template_redirect` at priority 0, before the two buffers of `dovira-seo` (2 and 3), so it receives the page as the visitor gets it. When the buffer ends, it asks the rule with the status, the `Content-Type` and `is_search()`; it skips a signed-in visitor (`is_user_logged_in()`) and keeps the page through the store. What it keeps: every answer header except `Set-Cookie`; the build mark, which is the hash of `assets/.vite/manifest.json`; the lifetime from `dovira_page_cache_lifetime` (default 86 400 s, at least 60); and the ignored names from `dovira_page_cache_ignored_query` (default `utm_*`, `gclid`, `fbclid`). The kept copy alone ends with `<!-- копія від {Y-m-d H:i:s} -->` in the site's time zone (`wp_date`). The visitor's page and a page whose copy fails to write are returned unchanged. `inc/features/page-cache/bootstrap.php` requires the three classes and adds the hook. `functions.php` gets one `require_once TEMPLATE_DIR . '/inc/features/page-cache/bootstrap.php';` block after site-search's. **Touches shared code — may affect other features:** `functions.php`, consumed by `core`, `search-stats`, `city-popup`, `content-mcp`, `site-search`. With `tests/Unit/PageCache/CaptureTest.php` → `feat(page-cache): keep every built page that has a copy`
- [x] **4. The blood-donor form sends no expiring token** (Question 1, answer a). Remove `wp_nonce_field( 'wp_rest' )` from `inc/acf/blocks/questionary/template.php`. With no token, the `dovira/v1/questionary/save` route accepts a visitor who is not signed in exactly as now, and a copy of «Банк крові» / «Банк крови» never carries one that has expired. **Touches shared code — may affect other features:** the `acf/questionary` block of `core` (the blood-donor pipeline, a Test-critical zone); no other feature reads it → `fix(core): the blood-donor form sends no expiring token`
### Files to create/change
- `wp-content/themes/dovira/inc/features/page-cache/Rule.php`, `Store.php`, `Capture.php`, `bootstrap.php` (new)
- `wp-content/themes/dovira/functions.php`
- `wp-content/themes/dovira/inc/acf/blocks/questionary/template.php` (task 4)
- `wp-content/themes/dovira/tests/Unit/PageCache/RuleTest.php`, `StoreTest.php`, `CaptureTest.php` (new)
- `docs/features/page-cache/FEATURE.md` (task 4)
- `docs/features/page-cache/verification/sprint-1/step-2.md` (new, at the hand-over)
### Tests to write
- `tests/Unit/PageCache/RuleTest.php` (Theme unit) — the rules decided by the rule:
  - Only a `GET` with no signed-in cookie has a copy.
  - A page not found, a redirect and an answer that is not HTML have none.
  - A results page of the search (query `s`, `/search/…`, the search flag), a REST address, a feed, a sitemap, `robots.txt` and `/llms.txt` have none.
  - An address that differs only by advertising marks has the same key; an address with any other query has none.
  - Each language path and each host has its own key.
- `tests/Unit/PageCache/StoreTest.php` (Theme unit, a temporary folder of the test's own) — a copy is written whole or not at all: an unwritable folder gives `false` and leaves no file. A written copy reads back with its page, headers, build mark and end moment.
- `tests/Unit/PageCache/CaptureTest.php` (Theme unit, Brain\Monkey) — the rules decided by the capture:
  - The kept copy is the page as built, ending with the time comment, and the visitor's page has no comment.
  - A signed-in visitor's page is not kept.
  - A copy that cannot be written leaves the page as it was built.
  - `Set-Cookie` is not kept.
  - The lifetime is the filter's value, one day by default and never below 60 seconds.
### Docs to update
- `docs/features/page-cache/FEATURE.md` → Fit → Depends on: the clause on the blood-donor block's nonce is removed (task 4)
- `docs/features/page-cache/verification/sprint-1/step-2.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: `WORKLOG.md` → Open holds the blood-donor token choice "before Step 2 is planned", and the sprint names no task for it → Question 1; task 4 is written for its recommended answer
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `functions.php` (one registration block) — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp`, `site-search`; touches the blood-donor block `inc/acf/blocks/questionary/template.php` (task 4) — consuming feature: `core` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
1. **The blood-donor form's expiring token.** A copy older than about 12 hours carries an expired token, and the form then saves nothing.
   - (a) The form stops sending the token. This is task 4 of this step; the one-day lifetime and every page's copy stay.
   - (b) A page carrying a token has no copy. Task 4 is dropped, and the rule and capture skip a page holding `name="_wpnonce"`, with one more rule in `CaptureTest`.
   - (c) The lifetime's default goes under 12 hours. Task 4 is dropped, and the default in task 3 and `FEATURE.md` → Exposes change.
   - Recommendation: (a).
   Resolved: as recommended — (a), the form stops sending the token (task 4).
### Mid-step decisions
- A request whose `Host` is not the site's own (`home_url()`) gets no copy, so a forged host never writes one.
- `HEAD` gets no copy, like every method but `GET`; any `/wp-*` path and any `*.php` asked directly have none, beside the plan's list.
- A page is kept only when it reaches the end of the buffer in one piece — never after a flush or a clean of the buffer.
- An unreadable `assets/.vite/manifest.json` means no build mark, and no copy is kept.
- The copy file is named by the MD5 of its key with `.html`, a line of JSON (mark, end moment, headers) before the page.

## Plan — Sprint 1, Step 3: A copy answers before WordPress loads   (status: closed)
### Branch
`page-cache/sprint-1-page-copies` ← `master`   (the **Branch** of `SPRINT-1.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. One key for keeping and answering.** `Rule.php` reads the request itself (method, host without its port, path and query of `REQUEST_URI`, cookie names) so the capture and the answer build the same key, and `Store.php` keeps the ignored query names the capture used (`dovira_page_cache_ignored_query`, a WordPress filter) in one file of the copies folder, written whole and only when it differs, and reads them back (none when there are none; the answer then uses the default). `Capture.php` uses both and keeps a copy only after its ignored names are kept. With `RuleTest`, `StoreTest`, `CaptureTest` → `feat(page-cache): keeping and answering build one key`
- [x] **2. The answer.** `inc/features/page-cache/Answer.php` (plain PHP) gives the page and headers of a good copy for a request — a key the rule grants with the kept ignored names, a copy that reads back, made by this build (`md5_file` of `assets/.vite/manifest.json`) and not past its moment — or nothing. `inc/features/page-cache/serve.php` requires Rule, Store and Answer and, given a copy, answers it with status 200 and its headers and stops; otherwise it returns and WordPress builds the page, which the capture keeps over the old copy. Its docblock gives the drop-in's one line. With `tests/Unit/PageCache/AnswerTest.php` → `feat(page-cache): a good copy answers before WordPress loads`
- [x] **3. The local install.** `define( 'WP_CACHE', true );` in the custom section of the local `wp-config.php`, and `wp-content/advanced-cache.php` loading `wp-content/themes/dovira/inc/features/page-cache/serve.php` when it is readable (both gitignored); `docs/ARCHITECTURE.md` → Environments & deploy → Local names both → `docs(page-cache): the local install answers from copies`
### Files to create/change
- `wp-content/themes/dovira/inc/features/page-cache/Rule.php`, `Store.php`, `Capture.php`
- `wp-content/themes/dovira/inc/features/page-cache/Answer.php`, `serve.php` (new)
- `wp-content/themes/dovira/tests/Unit/PageCache/RuleTest.php`, `StoreTest.php`, `CaptureTest.php`, `AnswerTest.php` (new)
- `wp-config.php`, `wp-content/advanced-cache.php` (local, outside git)
- `docs/features/page-cache/FEATURE.md`, `docs/ARCHITECTURE.md`
- `docs/features/page-cache/verification/sprint-1/step-3.md` (new, at the hand-over)
### Tests to write
- `tests/Unit/PageCache/RuleTest.php` (Theme unit) — the key is read from the request: the host without its port, the path and the query of the address.
- `tests/Unit/PageCache/StoreTest.php` (Theme unit) — the ignored names read back as they were kept; none kept, or a file that cannot be read, reads as none.
- `tests/Unit/PageCache/CaptureTest.php` (Theme unit, Brain\Monkey) — the capture keeps the ignored names it keyed the page with.
- `tests/Unit/PageCache/AnswerTest.php` (Theme unit, a temporary folder of the test's own) — a good copy is answered to a visitor who is not signed in and to nobody else; a copy of another build is never answered; a copy past its moment is not answered; an unreadable copy or build mark gives no answer and no error; an address that differs only by a kept ignored name gets the copy.
### Docs to update
- `docs/features/page-cache/FEATURE.md` → Structure: the Serve row names `serve.php` and `Answer.php` (task 2)
- `docs/ARCHITECTURE.md` → Environments & deploy: the Local row (task 3)
- `docs/features/page-cache/verification/sprint-1/step-3.md` → the whole file, once (hand-over)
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
- The copies folder's name is one constant of the store, shared by the capture and `serve.php`.
- `serve.php` sends a copy's headers keeping every line of a repeated name (the page's three `Link` lines), the first of each name replacing PHP's own.
- The local `WP_CACHE` sits in the custom section of DDEV's `wp-config.php`, whose `#ddev-generated` line is kept: DDEV writes that file only when it is missing.
- After a new build, the first visit is built anew with no «копія від» line, and the second shows the new time; the guide says so in place of the sprint's "the first visit has a new time".

## Plan — Sprint 1, Step 4: Any change drops the copies   (status: implemented, awaiting verification)
### Branch
`page-cache/sprint-1-page-copies` ← `master`   (the **Branch** of `SPRINT-1.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. Dropping.** `Store.php` drops every copy of its folder and bumps a generation token kept in the folder; `Capture.php` notes the token when the page starts and keeps no copy when it changed before the page ended, so a page built across a change is never kept. With `StoreTest`, `CaptureTest` → `feat(page-cache): a drop removes every copy of the install`
- [x] **2. Changes.** `inc/features/page-cache/Changes.php`, registered in the feature's `bootstrap.php`, marks a change on the WordPress hooks of every way Step 1 listed — a published post, page, service, team member, vacancy, menu item, contact form or the custom CSS saved, published, unpublished, trashed or deleted (`save_post`, `transition_post_status`, `deleted_post`), its fields (`added/updated/deleted_post_meta` but `_edit_lock`/`_edit_last`, which also covers the connector's price-row write and the commands' late field writes), its terms (`set_object_terms`), an attachment not of a form record, a term (`created_term`, `edited_term`, `delete_term`), Polylang's strings (`_pll_strings_translations` term meta, `pll_save_strings_translations`), the options of «Settings» (`options_*`, `_options_*`) and of the site, theme, Polylang and Yoast that a page prints, menus (`wp_update_nav_menu`, `wp_delete_nav_menu`, `wp_update_nav_menu_item`, `customize_save_after`), Simple Custom Post Order (`scp_update_menu_order`, `scp_update_menu_order_tags`, and `wp_ajax_scpo_reset_order` before its handler), Enable Media Replace (`emr/cache/flush`), Contact Form 7 (`wpcf7_after_save`), `profile_update`, `switch_theme`, `activated_plugin`, `deactivated_plugin`, `upgrader_process_complete` — and fires `dovira_content_changed` once, on `shutdown`, so a connector write or a `wp dovira` command drops once after its last write. A form record, its CV, a revision, a draft, a search-statistics row, the report's and WordPress's own options mark nothing. It drops the copies on `dovira_content_changed`. With `tests/Unit/PageCache/ChangesTest.php` → `feat(page-cache): any change of what a page shows drops the copies`
- [x] **3. The rule for new code.** `docs/TECH-STACK.md` → CONVENTIONS: a write that WordPress's hooks do not mark fires `dovira_content_changed`, and a new address that depends on the request is refused by the rule → `docs(page-cache): the rule for new ways to change content`
### Files to create/change
- `wp-content/themes/dovira/inc/features/page-cache/Store.php`, `Capture.php`, `bootstrap.php`
- `wp-content/themes/dovira/inc/features/page-cache/Changes.php` (new)
- `wp-content/themes/dovira/tests/Unit/PageCache/StoreTest.php`, `CaptureTest.php`, `ChangesTest.php` (new)
- `docs/ARCHITECTURE.md`, `docs/TECH-STACK.md`
- `docs/features/page-cache/verification/sprint-1/step-4.md` (new, at the hand-over)
### Tests to write
- `tests/Unit/PageCache/StoreTest.php` (Theme unit) — a drop removes every copy of its folder and leaves another install's folder; it changes the generation.
- `tests/Unit/PageCache/CaptureTest.php` (Theme unit, Brain\Monkey) — a page whose build spans a drop is not kept.
- `tests/Unit/PageCache/ChangesTest.php` (Theme unit, Brain\Monkey) — a saved change of content, settings, menus or translations fires `dovira_content_changed` once at the end of the request, however many hooks it passed; the connector's price-row write (fields only) and a command's options and late field writes mark a change like a save in wp-admin; a form record and its CV, a revision, a draft, `_edit_lock`, a search-statistics or report option and WordPress's own options mark none; the action drops the copies.
### Docs to update
- `docs/ARCHITECTURE.md` → Flows → Change → copies dropped: fired once at the end of the request; a page built across the drop is not kept (task 1, 2)
- `docs/TECH-STACK.md` → CONVENTIONS: one sentence (task 3)
- `docs/features/page-cache/verification/sprint-1/step-4.md` → the whole file, once (hand-over)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step and Step 1's audit place the action inside the connector's writers and the `wp dovira` commands (shared code); the WordPress hooks those writes already fire, with one firing at `shutdown`, cover both, the price-row write included (`update_field` fires the post-meta hooks) → no task touches content-mcp or `inc/cli`
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: none
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- Yoast rewrites its option `wpseo` (`last_known_no_unindexed` timestamps) while staff only browse wp-admin, which dropped every copy → `wpseo` marks a change only when a `*verify` or `remove_*` key differs; `wpseo_titles` and `wpseo_social` mark as listed.
- `dovira_content_changed` is fired on `shutdown` at `PHP_INT_MAX`, after the writes other code makes on `shutdown` itself.
- A post counts only while published (or on a transition into or out of `publish`); an attachment counts unless its parent is of a type no page shows (a form record's CV); a post restored from the trash comes back as a draft and drops nothing until published.
- The services list shows no price, so the guide checks that its copy was made anew rather than a new price on it.
