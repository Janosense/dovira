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

## Plan — Sprint 3, Step 2: A row links to its price page   (status: implemented, awaiting verification)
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
