# SPRINT 1 — plans

## Plan — Sprint 1, Step 1: Delta-audit, the feature's skeleton and home links with a slash   (status: implemented, awaiting verification)
### Branch
`seo/sprint-1-links-and-markup` ← `master`   (the **Branch** of `SPRINT-1.md`)
### Tasks (ordered)
- [x] **1. Delta-audit.** Read the `FEATURE.md` of `core`, `site-search`, `page-cache`, `content-mcp`, `city-popup` and `search-stats` and the shared code the feature's sprints touch (breadcrumbs, logo links, `dovira_add_micro_markup()`, `contacts_cities`, the employee fields, `single.php`, `templates/price-page.php`, the translate commands) against the plan of the sprints. The conflicts and shared-code touchpoints are reported in the verification guide; `FEATURE.md` → Fit and the Yoast row of `TECH-STACK.md` → Stack are brought to what the code shows → `docs(seo): delta-audit of the feature's touchpoints`
- [x] **2. The skeleton and the home address.** `inc/features/seo/bootstrap.php`, required by one line in `functions.php`, loads `HomeLink` (namespace `dovira\Seo`), whose `url()` gives the home address of the current language with a closing slash; its test opens `tests/Unit/Seo/`. Touches shared code — may affect other features: `functions.php` (every theme feature) → `feat(seo): the feature's skeleton and the home address with a closing slash`
- [x] **3. Every home link of the theme prints it.** The logo link of `site-header.php`, `site-header-simple.php` and `site-footer.php`, the «Home» item of the breadcrumbs in the eight templates that have them, and the button of `404.php` print `HomeLink::url()`, escaped. Touches shared code — may affect other features: the public templates of `core`, consumed by `site-search` (`search.php`, `single-service.php`, `templates/price-page.php`, the header), `search-stats` (`search.php`, `single-service.php`) and `city-popup` (the header) → `feat(seo): home links end with a slash in both languages`
- [x] **4. The city switcher's links end with a slash** (only under answer (a) of the question below). The four links to the other city's home page in `site-header.php`, desktop and mobile, get the closing slash and nothing else. Touches shared code — may affect other features: the header, consumed by `city-popup` (it reads `data-city`, not the address) → `feat(seo): the city switcher's links end with a slash`
### Files to create/change
- `wp-content/themes/dovira/inc/features/seo/bootstrap.php`, `HomeLink.php` (new); `wp-content/themes/dovira/functions.php`
- `wp-content/themes/dovira/template-parts/header/site-header.php`, `site-header-simple.php`, `template-parts/footer/site-footer.php`
- `wp-content/themes/dovira/index.php`, `search.php`, `single.php`, `single-employee.php`, `single-service.php`, `single-vacancy.php`, `404.php`, `templates/sub-service.php`, `templates/price-page.php`
- `wp-content/themes/dovira/tests/Unit/Seo/HomeLinkTest.php` (new)
- the documents below
### Tests to write
- `HomeLinkTest` (theme unit) — the home address of a language ends with one slash, whether or not the address it is made from has one; the home address of a Russian page is the Russian home page
### Docs to update
- `docs/features/seo/FEATURE.md` → Fit: Depends on (the hero block leaves the list of templates with breadcrumbs; `content-mcp`'s `Translator` joins the code that handles the fields of `post`), Exposes (`HomeLink::url()`)
- `docs/features/site-search/FEATURE.md` → Fit: Depends on (`seo`'s `HomeLink::url()` in `templates/price-page.php`)
- `docs/ARCHITECTURE.md` → Modules row of `inc/features/seo/`
- `docs/TECH-STACK.md` → Stack row of Yoast SEO (major 29)
- `docs/TECH-STACK.md` → one ANTI-PATTERNS sentence: do not link to the home page with `home_url()`, which gives no closing slash — print `HomeLink::url()`
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: Yoast SEO is installed at 29.0 while `TECH-STACK.md` → Stack says 28 → the row is corrected in task 1; the two hooks the sprint builds on, `wpseo_breadcrumb_links` and `wpseo_schema_graph_pieces`, are in 29.0
- Docs vs reality: mismatch: `FEATURE.md` → Fit lists `inc/acf/blocks/hero/template.php` among the templates with breadcrumbs, but the block prints none (only its file comment says «Breadcrumbs») → Fit is corrected in task 1, and the block is not changed
- Docs vs reality: mismatch: `templates/price-page.php` already prints its «Home» link with a slash through `pll_home_url()` → it changes to the one function all the same, so no template decides the address itself
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `functions.php`, the header (full and simple), the footer, `404.php` and the eight templates with breadcrumbs — consuming features: `core`, `site-search`, `search-stats`, `city-popup` — approved
- Not locally verifiable: the links on `dovira.vet` and `kyiv.dovira.vet` — verified by the next deploy from `main`; `page-cache` marks a copy by the front-end build, which this step does not change, so a page kept before the deploy shows the old links until any content is saved or a day passes
### Questions / ambiguities
- The header's city switcher links to the other city's home page without a slash (`https://kyiv.dovira.vet`, `https://dovira.vet`). The step names only the logo, the breadcrumbs and the 404 button, while the sprint's goal says every link to the home page. (a) Add the slash to the four switcher links too — task 4 stays; (b) leave the switcher as it is — task 4 is dropped. Recommended: (a).
  Resolved: as recommended — (a) the four switcher links get the slash.
### Mid-step decisions
- Commit `381f6145` carries the message of task 3 but only its documents → the templates follow in `00a5e377`, which says so, because amending would rewrite history (Core rule 8).
- A browser shows `https://host` and `https://host/` alike before the click → the guide checks the links in the page's source.
- The connector's `Translator` carries a chosen post into a Russian copy unchanged, except a price row's page → left to Sprint 2 Step 1, whose text does not name it; named in the guide and in `FEATURE.md` → Fit.
