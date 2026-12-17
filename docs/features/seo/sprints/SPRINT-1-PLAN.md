# SPRINT 1 — plans

## Plan — Sprint 1, Step 1: Delta-audit, the feature's skeleton and home links with a slash   (status: closed)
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

## Plan — Sprint 1, Step 2: One breadcrumb trail for the page and the markup   (status: closed)
### Branch
`seo/sprint-1-links-and-markup` ← `master`   (the **Branch** of `SPRINT-1.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The trail of a page.** A class of `inc/features/seo/`, loaded by its `bootstrap.php`, gives the trail of the open page as names with addresses, the page itself last and without an address: a service, a sub-service and a price page (home, the services page, every parent, the page), a staff member, an article and a vacancy (home, the section page, the page), any ordinary page (home, the page), the search results (home, «Search»), the home page (home alone). A missing address and an archive have none → `feat(seo): the breadcrumb trail of a page`
- [x] **2. Every template prints its row from the trail.** A template part `template-parts/breadcrumbs.php` prints the row with the markup and classes of today, taking the wrapper's width class as an argument, and prints nothing for the home page or a page without a trail; `index.php`, `search.php`, `single.php`, `single-employee.php`, `single-service.php`, `single-vacancy.php`, `templates/sub-service.php` and `templates/price-page.php` use it instead of their own lists. Touches shared code — may affect other features: the public templates of `core`, consumed by `site-search` (`search.php`, `single-service.php`, `templates/price-page.php`) and `search-stats` (`search.php`, `single-service.php`) → `feat(seo): every template prints its breadcrumbs from the page's trail`
- [x] **3. The markup carries the same trail.** Through `wpseo_breadcrumb_links` Yoast's breadcrumb piece gets the trail of the open page, whole on a paged address too, where Yoast drops the last item; a page without a trail keeps Yoast's own. The `BreadcrumbList` branch of `dovira_add_micro_markup()` is removed. Touches shared code — may affect other features: `inc/template-functions.php` of `core` (the function prints markup only, and no other feature calls it) → `feat(seo): a page's markup has one breadcrumb list, the one on the page`
### Files to create/change
- `wp-content/themes/dovira/inc/features/seo/Trail.php`, `Breadcrumbs.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/template-parts/breadcrumbs.php` (new)
- `wp-content/themes/dovira/index.php`, `search.php`, `single.php`, `single-employee.php`, `single-service.php`, `single-vacancy.php`, `templates/sub-service.php`, `templates/price-page.php`
- `wp-content/themes/dovira/inc/template-functions.php`
- `wp-content/themes/dovira/tests/Unit/Seo/TrailTest.php`, `BreadcrumbsTest.php` (new)
- the documents below
### Tests to write
- `TrailTest` (theme unit) — the trail of a service under another service is home, the services page, the parent, the service; the trail of a staff member's page passes through the team page; a section page that does not exist in the page's language is left out; the page itself is the last item and has no address
- `BreadcrumbsTest` (theme unit) — the trail given to the markup is the trail printed on the page, on a paged address too; a page without a trail prints no row and keeps Yoast's own list
### Docs to update
- `docs/features/seo/FEATURE.md` → Fit: Exposes (the trail and its template part)
- `docs/features/site-search/FEATURE.md` → Fit: Depends on (`seo`'s breadcrumb row in `templates/price-page.php`, in place of `HomeLink::url()`)
- `docs/ARCHITECTURE.md` → Modules row of `inc/features/seo/`
- `docs/DESIGN.md` → Components row of the breadcrumbs (`template-parts/breadcrumbs.php`)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step's list of pages names the blog list but not the other ordinary pages, whose row `index.php` prints too → task 1 covers every ordinary page
- Docs vs reality: mismatch: the step says «the parents», while the templates print only the direct parent → the trail holds every parent; no stored service is deeper than one parent, so no row changes
- Docs vs reality: mismatch: `templates/price-page.php` links to the services page without checking that it is published, unlike the other templates → it follows the same rule as they do
- Docs vs reality: mismatch: on the Russian pages Yoast names the home page «Головна» → the trail names it in the page's language, on the Russian home page too
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches the eight templates with breadcrumbs, a new template part and `inc/template-functions.php` — consuming features: `core`, `site-search`, `search-stats` — approved
- Not locally verifiable: the breadcrumb list on `dovira.vet` and `kyiv.dovira.vet` — verified by the next deploy from `main`, after one save in wp-admin that drops the kept copies
### Questions / ambiguities
- The lists of articles by category and by year (`/news/category/…`, `/news/2025/`) are drawn by `index.php` and today print a breadcrumb row above every article, each naming that article. The step does not name them; no page of the theme links to them and they are closed to search engines. (a) They print no breadcrumbs — task 1 as written; (b) they print one row, home → the name of the list — task 1 gains a trail for archives and a test of it. Recommended: (a).
  Resolved: as recommended — (a) the lists by category and by year print no breadcrumbs.
### Mid-step decisions
- WordPress gives a title as HTML with entities and repeated spaces → the trail holds plain text, and the row escapes it, so that the row and the markup carry the same name.
- Yoast drops the last item on a paged address → the open page is given to it twice there; an article split by the «Page break» block has the same gap, is used nowhere and is left as it is.
- Yoast's own chain stays in the markup of the lists by category and by year, which have no trail and are closed to search engines.

## Plan — Sprint 1, Step 3: The clinic and its addresses in the home page's markup   (status: closed)
### Branch
`seo/sprint-1-links-and-markup` ← `master`   (the **Branch** of `SPRINT-1.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. An address's new fields in Contacts.** Each `contacts_cities` row of `inc/acf/fields/option-page-settings.php` gets a postal code, a photo, a round-the-clock tick, the opening days, an opening and a closing time; the days and the times are hidden while the tick is on, and the hint under them says that only search engines read them and the schedule text stays what visitors see. Touches shared code — may affect other features: the «Settings» fields of `core`, whose `contacts_cities` is read by `site-search` (`SiteCity`), the header, the footer and the blocks `contacts` and `contacts-simple`, none of which prints the new fields → `feat(seo): a clinic address has a postal code, a photo and opening hours`
- [x] **2. The clinic's description.** A class of `inc/features/seo/` gives the description of the clinic from this city's contacts, Yoast's organisation name and logo: an address's street, city, postal code and country `UA`, its phones as plus and digits, its photo and its opening hours; several addresses each as a department named by the brand, the city and the address, the clinic itself standing at the first of them; one address without departments; what is empty left out and the note never printed → `feat(seo): the clinic and its addresses as structured data`
- [x] **3. The home page carries it, and the theme's own script goes.** The description is added on the home page of each language as a piece of Yoast's graph through `wpseo_schema_graph_pieces`; `dovira_add_micro_markup()` with its `wp_head` hook and the Polylang string `Branch`, which only it used, are removed. Touches shared code — may affect other features: `inc/template-functions.php` and `inc/utils/polylang-string-translations.php` of `core` (no other feature calls the function or uses the string) → `feat(seo): the home page describes the clinic inside Yoast's graph`
### Files to create/change
- `wp-content/themes/dovira/inc/acf/fields/option-page-settings.php`
- `wp-content/themes/dovira/inc/features/seo/Clinic.php`, `OpeningHours.php`, `ClinicPiece.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/inc/template-functions.php`, `inc/utils/polylang-string-translations.php`
- `wp-content/themes/dovira/tests/Unit/Seo/ClinicTest.php`, `OpeningHoursTest.php` (new)
- the documents below
### Tests to write
- `ClinicTest` (theme unit) — a phone written with spaces, brackets and dashes becomes plus and digits; a city with two addresses gives two departments, each named by its address, and the clinic itself has the first address; a city with one address is described without departments; a field left empty in Contacts is absent, and the note is never there
- `OpeningHoursTest` (theme unit) — a round-the-clock address opens at 00:00 and closes at 23:59 on every day; an address without days, or without one of the times, has no opening hours
### Docs to update
- `docs/DATA-MODEL.md` → options page `acf-options-settings`, the `contacts_cities` row
- `docs/DOMAIN.md` → Rules → Search engines: the sentence on a city with several clinic addresses (the clinic itself stands at the first one)
- `docs/TECH-STACK.md` → one CONVENTIONS sentence: a piece of Yoast's graph is a thin class on Yoast's `Abstract_Schema_Piece`, loaded inside the filter, that prints what a class without Yoast decides, so the rules are tested without Yoast
- `docs/TECH-STACK.md` → ANTI-PATTERNS, the sentence on titles in structured data (its pointer is `PlainText::of()`)
- `docs/features/seo/FEATURE.md` → Fit: Depends on (`dovira_add_micro_markup()` leaves, `site-search`'s `SiteCity` joins)
- `docs/features/site-search/FEATURE.md` → Fit: Exposes (`SiteCity::current()`, this install's city with its contacts)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step describes a clinic with several addresses by its departments alone, while Google requires an address of the business itself and the step's check asks for no error → the clinic carries the address and the phones of the city's first address, the one that already stands for the city (`DOMAIN.md` → Rules)
- Docs vs reality: mismatch: in schema.org `VeterinaryCare` is an organisation and not a place, so it may not have opening hours, and Google reads a clinic only as a `LocalBusiness` → the clinic and its departments are both types at once, `VeterinaryCare` and `LocalBusiness`
- Docs vs reality: mismatch: the `contacts_cities` row of `DATA-MODEL.md` lacks the stored `map_link` → it is named when the row is replaced
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/acf/fields/option-page-settings.php`, `inc/template-functions.php` and `inc/utils/polylang-string-translations.php` — consuming features: `core`, `site-search` — approved
- Not locally verifiable: the markup of `dovira.vet` and `kyiv.dovira.vet` — verified in Google's Rich Results Test after the next deploy from `main`, once Contacts and Yoast's «Site representation» are filled on each install
### Questions / ambiguities
none
### Mid-step decisions
- The clinic's texts need the same cleaning as the trail's names → it moved from `Trail` into a class of its own, `PlainText`.
- The clinic of a city with several addresses carries no opening hours of its own, because they differ from address to address.
- A city without a row in Contacts gives no clinic in the markup, because Google refuses a business without an address.
- A phone written from its zero gets `+38`.
- The logo is named by the identifier of Yoast's own logo piece, which is in the graph only when Yoast has the organisation's name and logo.
- Filling Contacts, Yoast and Polylang in the guide (items 2–4) is the user's run, because it changes the local database outside a test database and needs their photos and logo (Core rule 8).

## Plan — Sprint 1, Step 4: A staff member's page describes the person   (status: implemented, awaiting verification)
### Branch
`seo/sprint-1-links-and-markup` ← `master`   (the **Branch** of `SPRINT-1.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The staff member as a person.** A class of `inc/features/seo/`, loaded by its `bootstrap.php`, gives a staff member's page address and person identifier (`{page address}#person`) for any piece that names them, and their description from the card: name, page address, photo, position as job title, the card's title as description, the social links as `sameAs` and the clinic as `worksFor`, what is empty left out → `feat(seo): a staff member as a person in structured data`
- [x] **2. The staff page carries it.** On a staff member's page the person is added to Yoast's graph through `wpseo_schema_graph_pieces`, and Yoast's `WebPage` piece becomes a `ProfilePage` whose main entity is that person → `feat(seo): a staff member's page is the profile of the person`
### Files to create/change
- `wp-content/themes/dovira/inc/features/seo/StaffMember.php`, `StaffMemberPiece.php`, `ProfilePage.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/tests/Unit/Seo/StaffMemberTest.php`, `ProfilePageTest.php` (new)
### Tests to write
- `StaffMemberTest` (theme unit) — a person's identifier is the page's address with `#person`, the Russian card's that of the Russian page; a card without a position gives a person without a job title; a card without social links gives a person without `sameAs`
- `ProfilePageTest` (theme unit) — a staff member's page is a `ProfilePage` whose main entity is the person, and any other page keeps Yoast's piece
### Docs to update
none
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: every stored card holds a space as its position, which is not empty to the code → a position of spaces counts as empty in the markup; the page's own template is not changed
- Docs vs reality: mismatch: the clinic's own piece stands only on the home page, so a staff page has nothing to refer to → `worksFor` names the clinic itself (name, address of the site) under the identifier of Yoast's organisation
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: none
- Not locally verifiable: the staff pages of `dovira.vet` and `kyiv.dovira.vet` — verified in Google's Rich Results Test after the next deploy from `main`
### Questions / ambiguities
none
### Mid-step decisions
- Yoast names the organisation as what a page is about once its own page type is `ProfilePage` → the type is changed on the finished `WebPage` piece, not through `wpseo_schema_webpage_type`.
- Entering a position in the guide (item 4) is the user's run, because it changes the local database outside a test database (Core rule 8).
