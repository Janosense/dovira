# SPRINT 1 — Page copies — plans

## Plan — Sprint 1, Step 1: Delta-audit of the pages and of the ways content changes   (status: implemented, awaiting verification)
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
