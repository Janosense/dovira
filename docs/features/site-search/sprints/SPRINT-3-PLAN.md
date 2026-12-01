# Step plans — site-search, Sprint 3

<!-- Written by /plan-step, one section per step. Approval of a section
     authorizes that step only. -->

## Plan — Sprint 3, Step 1: The template and the row's field   (status: closed)
### Branch
`site-search/sprint-3-price-pages` ← `master`
### Tasks (ordered)
- [x] **1. The template, its fields and the row's field.** `templates/price-page.php` («Сторінка ціни», post type `service`: breadcrumbs through the parent in the page's language, title, the page's own blocks); `PricePageFields` with the group (`lead` textarea, `picture` image, both optional) located on that template alone; in `inc/acf/fields/post-type-service.php` the group «Service information» is not shown on the template, and `prices` gets `price_page` (`post_object`, one post, id, may be empty), whose choice `PricePageFields` narrows to the `service` posts on the template in the language of the edited copy. **Touches shared code — may affect other features:** `inc/acf/fields/post-type-service.php`, consumed by `core` (price list, `wp dovira translate`) and `content-mcp` → `feat(site-search): add the price page template and the row's price page`
- [x] **2. The prices of a page.** `PriceRow` carries the `price_page` of the copy shown; `SiteCity` takes over from `PriceSearch` this install's term, its translated name and its entry of the contacts; `PricePage` answers for a page and a language its rows in this city, the price to show and the row it comes from, over `PriceRows::all()` and `CityPrice::resolve()` → `feat(site-search): read a price page's price from the rows that name it`
- [x] **3. The screen.** The template prints the lead, the price box (amount with the row's description; «від» and the lowest amount; «Дізнатись ціну:» and the phone), the facts (address, clinic schedule), `BookingButton` with the page's first row (its row class becomes an argument) and the phone as a `tel:` link, the picture, and the table «Ціни» of several rows; `source/styles/features/site-search/price-page.css`, its line in `source/styles/app.css`, rebuilt `assets/`. **Touches shared code — may affect other features:** `source/styles/app.css` and the built `assets/`, consumed by `core`, `search-stats`, `city-popup`, `content-mcp` → `feat(site-search): show the price page`
### Files to create/change
- `wp-content/themes/dovira/templates/price-page.php` (new)
- `wp-content/themes/dovira/inc/features/site-search/{PricePageFields,SiteCity,PricePage}.php` (new); `PriceRow.php`, `PriceRows.php`, `PriceSearch.php`, `BookingButton.php`, `bootstrap.php`; `search.php` only if the button's class argument has to be passed there
- `wp-content/themes/dovira/inc/acf/fields/post-type-service.php`
- `wp-content/themes/dovira/source/styles/features/site-search/price-page.css` (new), `source/styles/app.css`, `assets/`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/{PricePageFieldsTest,PricePageTest}.php` (new); `PriceSearchTest.php` and `BookingButtonTest.php` adjusted to the moved code
- `docs/DATA-MODEL.md`, `docs/features/site-search/FEATURE.md`
### Tests to write
- `PricePageFieldsTest` (theme unit) — the choice of a row's price page offers only `service` posts on the template in the language of the edited copy
- `PricePageTest` (theme unit) — a page named by one row shows that row's price and description; several rows give the lowest price with «від» and all the rows; a row without a price in this city gives the phone, and does not hide the price of another; a row of another city does not count; a page no row names has no price and no row for «Записатись»; a Russian page reads the Russian rows that name it, with the Ukrainian rows' prices; the booking row is the first in the price list's order; the contact is this city's, in the page's language
### Docs to update
- `docs/DATA-MODEL.md` → `### service`: `prices_*_price_page`, `lead`, `picture`, the purpose line; Relations without a foreign key: `price_page` names one `service` (task 1)
- `docs/features/site-search/FEATURE.md` → Data: the fields `lead` and `picture` (task 1); Structure: the rows Search sources (`SiteCity`) and Price page (`PricePage`, `PricePageFields`) (tasks 1, 2); UI: PricePage in code (task 1)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated (the group is `FieldsBuilder` code in the feature's directory, as the area `CLAUDE.md` places a feature's fields)
- Docs vs reality: mismatch: the connector lists in `describe-site` every group with `post_type == service` whatever its template → the new group is located by `post_template` alone, so the connector shows it only from Step 3; `price_page` does appear there among the row's fields
- Docs vs reality: mismatch: the artboard's «Графік» is the shipped string `Schedule` («Графік роботи») → the shipped string; every other string of the screen is registered already, no new one
- Docs vs reality: mismatch: the existing templates link the breadcrumb «Послуги» to `/services/` also on Russian pages → the new template links the services page of its own language; the old ones stay
- Design: matches the artboards `PricePage--price--desktop`, `--mobile`, `PricePage--several-prices`, `PricePage--no-price`
- Design: deviation: the box of several prices draws a description, the table's rows none → the box shows the description of the lowest-priced row, the table only titles and prices
- Design: deviation: the title is `h3` on desktop and `h2` on a phone → `.heading--h3`, the theme's own responsive scale
- Design: deviation: the state "no row names the page" is not drawn → no price box and no «Записатись»; the facts and the phone stay
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/acf/fields/post-type-service.php` — consuming features: `core`, `content-mcp`; `source/styles/app.css` and `assets/` — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- A printed row has one shape, given by `SiteCity::shown()` → the results page and the price page share it.
- The button's class is an argument with the results row's class as its default → `search.php` is unchanged.
- A tall picture would stretch the first screen → at desktop width it is at most 560 px high and cropped.
- An install without a services page in the language → the breadcrumb «Послуги» is left out instead of leading to the other language.

## Plan — Sprint 3, Step 2: A row links to its price page   (status: closed)
### Branch
`site-search/sprint-3-price-pages` ← `master`
### Tasks (ordered)
- [x] **1. The page a row links to.** `PricePageLink` answers for a page id and a language the published price page in that language — its address, its title, its titles in both languages, its link as HTML — or nothing; `PriceRow` carries it for the copy shown and `SiteCity::shown()` gives its address and title → `feat(site-search): resolve the price page a row links to`
- [x] **2. The results find a page through its rows.** `PriceSearch` takes a row whose own title or whose price page's title the query finds; `search.php` prints the link under the row and leaves price pages out of the service tiles and of the count given to `search-stats`. **Touches shared code — may affect other features:** `search.php`, consumed by `core`, `search-stats` → `feat(site-search): find and link price pages on the results page`
- [x] **3. The service's price list.** `single-service.php` prints the same link under a row that names a page; its style in `price-page.css`, rebuilt `assets/`. **Touches shared code — may affect other features:** `single-service.php`, consumed by `core`, `search-stats`; the built `assets/`, consumed by `core`, `search-stats`, `city-popup`, `content-mcp` → `feat(site-search): link a price row to its page in the price list`
### Files to create/change
- `wp-content/themes/dovira/inc/features/site-search/PricePageLink.php` (new); `PriceRow.php`, `PriceRows.php`, `SiteCity.php`, `PriceSearch.php`, `bootstrap.php`
- `wp-content/themes/dovira/search.php`, `wp-content/themes/dovira/single-service.php`
- `wp-content/themes/dovira/source/styles/features/site-search/price-page.css`, `assets/`
- `wp-content/themes/dovira/tests/Unit/SiteSearch/PricePageLinkTest.php` (new); `PriceRowsTest.php`, `PriceSearchTest.php`, `PricePageTest.php`
- `docs/DOMAIN.md`, `docs/features/site-search/FEATURE.md`
### Tests to write
- `PricePageLinkTest` (theme unit) — a row's link is the page its own copy names; none named, a page not published, of the other language or no longer on the template give no link; the link's title is escaped
- `PriceSearchTest` (theme unit) — a query that finds only the page's title, in either language, finds the rows that name it in this city; the words of a query are not shared between the row's title and the page's; a found row carries its link
- `PriceRowsTest` (theme unit) — on a Russian page a row has the page the Russian row names, none when that row names none
### Docs to update
- `docs/DOMAIN.md` → Rules → Prices: a price row links to its price page while that page is published in the row's language (task 1)
- `docs/features/site-search/FEATURE.md` → Structure: the row Price page (`PricePageLink`) (task 1)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: a page on the template without a parent would be printed as a service tile with an empty picture → left out of the tiles, as the step wants a found page shown only through its rows
- Docs vs reality: mismatch: a service copied into Russian carries the Ukrainian page's id → such a row links nowhere until the Russian page is named
- Design: matches the link of `SearchResults--found--desktop`, `--mobile` and `Service--row-highlighted` («{title} →»); the highlighted row is Sprint 4's
- Design: deviation: the artboard shortens the link's text → the page's own title
- Design: deviation: a row with both a «Linked page» and a price page is not drawn → both links, the price page's second
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `search.php`, `single-service.php` — consuming features: `core`, `search-stats`; the built `assets/` — consuming features: `core`, `search-stats`, `city-popup`, `content-mcp` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none

## Plan — Sprint 3, Step 3: Price pages through the connector   (status: implemented, awaiting verification)
### Branch
`site-search/sprint-3-price-pages` ← `master`
### Tasks (ordered)
- [x] **1. A price page is created, changed and shown.** `create-post` and `update-post` take `template` with the one value `templates/price-page.php`, for a `service` whose parent is a service and not a price page, and a price page never loses its parent; on such a post the writer knows the fields `lead` and `picture` instead of the service's own (`PostWriter`, `UpdatePost`, `CreatePost`); `get-post` gives `template` (`PostReader`, `GetPost`), `describe-site` the service's `templates` with their fields (`Schema`); `create-translation` translates a price page's fields and refuses one whose parent has no Russian copy (`Translator`). **Touches shared code — may affect other features:** `content-mcp` → `feat(content-mcp): create and edit price pages`
- [x] **2. A row names its price page.** `update-price-row` takes `price_page` (a page's id, 0 clears) on the Ukrainian copy and mirrors the page's Russian copy into the Russian row of the same position, with warnings when the copies differ in rows, the page has no Russian copy (the Russian row is cleared) or the page is not published; `find-price-rows` returns `price_page` `{id, title}` (`PriceRows`, `UpdatePriceRow`, `FindPriceRows`). **Touches shared code — may affect other features:** `content-mcp` → `feat(content-mcp): name a row's price page`
- [x] **3. A copied row names the Russian page.** `Translator` puts the page's Russian copy, or nothing with a warning, into the copied rows. **Touches shared code — may affect other features:** `content-mcp` → `feat(content-mcp): copy a row with the Russian copy of its price page`
- [x] **4. The translation command does the same.** `PostCopier` maps `prices_*_price_page` to the page's translation, or empties it, also when it overwrites a copy. **Touches shared code — may affect other features:** `inc/cli/PostCopier.php`, consumed by `core` (`wp dovira translate`, `import`) → `fix(core): keep a copied price row's page in the copy's language`
- [x] **5. The instructions.** `Server::INSTRUCTIONS` and the tool descriptions say how a price page is made (Ukrainian page, its Russian copy, then the row), named and cleared. **Touches shared code — may affect other features:** `content-mcp` → `feat(content-mcp): tell the agent how a price page is made`
### Files to create/change
- `wp-content/themes/dovira/inc/features/content-mcp/{PostWriter,PostReader,Schema,GetPost,CreatePost,UpdatePost,CreateTranslation,Translator,PriceRows,UpdatePriceRow,FindPriceRows,Server,bootstrap}.php`
- `wp-content/themes/dovira/inc/cli/PostCopier.php`
- `wp-content/themes/dovira/tests/Unit/ContentMcp/{PostWriterTest,PostReaderTest,SchemaTest,TranslatorTest,PriceRowsTest,CreatePostTest,PostAbilitiesTest,ServerTest}.php`; `tests/Unit/Cli/PostCopierTest.php` (new)
- `docs/features/site-search/FEATURE.md`, `docs/features/content-mcp/FEATURE.md`, `docs/DOMAIN.md`, `docs/ARCHITECTURE.md`
### Tests to write
- `PostWriterTest` (theme unit) — a price page is created only as a child of a service: refused for another type, without a parent, under a price page; a price page's parent cannot be removed; its own fields are taken and the service's refused and not required; the template is written and previewed
- `PostReaderTest`, `SchemaTest` (theme unit) — a post carries its template; a service's price-page template is described with its fields
- `PriceRowsTest` (theme unit) — naming and clearing a page; a post that is not a price page, or a Russian page, is refused; `price_page` on a Russian copy is refused like a price; the Russian row follows with the page's Russian copy; a missing Russian copy gives a warning and no Russian link; differing rows give a warning and leave the Russian copy; a price and a page in one call are one write per copy; a found row gives its page
- `TranslatorTest` (theme unit) — a copied row names the page's Russian copy, none with a warning without one; a price page without a Russian parent is refused, its lead is translated
- `PostCopierTest` (theme unit) — a copied row's page is the translation's id, empty without one
- `WriteAbilityTest` already holds that nothing is written without the preview's confirmation, for every write ability — no second test
### Docs to update
- `docs/features/content-mcp/FEATURE.md` → Fit → Depends on: `site-search`'s `PricePageFields::TEMPLATE` (task 1)
- `docs/features/site-search/FEATURE.md` → Fit → Exposes: the same (task 1)
- `docs/DOMAIN.md` → Rules → Content connector: a price row copied into Russian names the Russian copy of its price page or none (task 3)
- `docs/ARCHITECTURE.md` → Flows → AI translation (CLI): a copied row's price page (task 4)
- `docs/TESTING.md` → Rules: `WP_Post` among the classes of the test bootstrap (task 4)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the writer reads a post type's fields without its template, so a price page would require the service's picture and refuse `lead` → the template is taken into account for a price page only; Sub-Service posts stay as they are
- Docs vs reality: mismatch: `get-post` already gives a row's `price_page` as `{id, title}` (`FieldValues`) → nothing built for it, a guide item
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/features/content-mcp/` — consuming features: `content-mcp`; `inc/cli/PostCopier.php` — consuming features: `core` — approved
- Not locally verifiable: the tools called from claude.ai (the local dump folder is dev's path, and claude.ai reaches no local site) — verified on `dev.dovira.vet` after the user's own push to `dev`
### Questions / ambiguities
- **1. A service copied into Russian carries the Ukrainian page in its rows** (the open item of 3.1). **A** — the connector's `create-translation` and `wp dovira translate` / `import` both put the page's Russian copy into the row, or nothing (tasks 3 and 4). **B** — neither is changed: tasks 3 and 4 and `PostCopierTest` go; such a row links nowhere until staff choose the Russian page, and a repeated `wp dovira translate --overwrite` removes Russian links already chosen. **Recommended: A.**
  Resolved: A

### Mid-step decisions
- A price page under another price page → refused, as a page of a service.
- The connector puts a page on the template but does not take it off → wp-admin does.
- A price page whose service has no Russian copy → its own Russian copy is refused instead of standing alone.
- Naming a page without a Russian copy → the Russian row is cleared, also of a page it named before.
