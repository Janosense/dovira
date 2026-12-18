# SPRINT 3 — plans

## Plan — Sprint 3, Step 1: Staff enter an address's rating and reviews   (status: closed)
### Branch
`seo/sprint-3-reviews-page` ← `master`   (the **Branch** of `SPRINT-3.md`)
### Tasks (ordered)
- [x] **1. An address's reviews in Contacts.** Each `contacts_cities` row of `inc/acf/fields/option-page-settings.php` gets the address's rating (1 to 5, one decimal), its number of reviews, the address of all its reviews in Google, the address of its review form in Google and a list of reviews — author's name, rating (a whole number from 1 to 5), date, text, the clinic's reply; all of them are kept in the Ukrainian options and hidden on the Russian page through `site-search`'s `Settings::only_in_source()`. Touches shared code — may affect other features: the «Settings» fields of `core`, whose `contacts_cities` is read by `site-search` (`SiteCity`), `seo` (the clinic's markup), the header, the footer and the contacts blocks, none of which prints the new fields → `feat(seo): an address's rating and reviews in Contacts`
- [x] **2. The reviews of the city.** A class of `inc/features/seo/` gives the reviews of this install's city from the Ukrainian rows, newest first, each with the address of its row, and each address's rating, number and two Google addresses, the address named in the language asked for from that language's row of the same place → `feat(seo): the reviews of a city site`
### Files to create/change
- `wp-content/themes/dovira/inc/acf/fields/option-page-settings.php`
- `wp-content/themes/dovira/inc/features/seo/Reviews.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/tests/Unit/Seo/ReviewsTest.php` (new)
- the documents below
### Tests to write
- `ReviewsTest` (theme unit) — the reviews of a city are those of its addresses, newest first; a review without a reply and a review without text are given as such; an address with no entered rating has no rating; the Russian page is given the same reviews as the Ukrainian one, its addresses named in Russian
### Docs to update
- `docs/DATA-MODEL.md` → options page `acf-options-settings`, the `contacts_cities` row
- `docs/features/seo/FEATURE.md` → Fit: Depends on (`site-search`'s `Settings`)
- `docs/features/site-search/FEATURE.md` → Fit: Exposes (`Settings::in()` and `Settings::only_in_source()`)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step's test «a review with a rating outside 1 to 5 is refused at entry» is ACF's own check of a number field's minimum and maximum → no test (Core rule 7); the guide shows the refusal
- Docs vs reality: mismatch: the step keeps the list, the rating and the number in the Ukrainian options but does not say where the two Google addresses live, which are the same for both languages and which both pages need → they are kept and hidden the same way
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `inc/acf/fields/option-page-settings.php` — consuming features: `core`, `site-search`, `seo` — approved
- Not locally verifiable: n/a
### Questions / ambiguities
none
### Mid-step decisions
- ACF keys a sub-field by its parents' names, so an address's `reviews_rating` would share its key with the list's `rating` → the address's own figures are named `google_rating`, `google_reviews_count`, `google_reviews_url` and `google_review_form_url`.
- The two tasks are one commit, because the fields take their names from the class that reads them; that commit (`9d9f2930`) went in with three failing tests, fixed by the next one.
- A line break written as a tag without a new line joined two words → `PlainText` turns every `<br>` into a space, for every name and address of the markup.
- Entering ratings and reviews in the guide (items 2–3) is the user's run, because it changes the local database outside a test database (Core rule 8).

## Plan — Sprint 3, Step 2: The block «Відгуки» and the reviews page   (status: implemented, awaiting verification)
### Branch
`seo/sprint-3-reviews-page` ← `master`   (the **Branch** of `SPRINT-3.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The block and its paging.** A block `acf/reviews` in `inc/features/seo/blocks/reviews/` (`block.json`, `fields.php` with the shared `general` fields, a heading and the number of reviews per page, default 10), registered by the feature's `bootstrap.php` on `acf/init`, and added to `dovira_allowed_block_types()`. A class of the feature gives the reviews of one page of the list — the newest not shown on the pages before — and the number of pages, from `Reviews` and the page number of the address. Touches shared code — may affect other features: `dovira_allowed_block_types()` in `inc/template-functions.php` of `core`, read by `content-mcp`'s `PostWriter` → `feat(seo): the block «Відгуки» with its pages`
- [x] **2. What the block prints.** `template.php` prints the heading, each address's rating and number of reviews with the buttons «Усі відгуки в Google» and «Залишити відгук» where the address has them, then the reviews of the page — author, stars, date, the text as written, the clinic's reply, the address where the city has several — and the plain links to the other pages (`{page}/page/2/`); its words are Polylang strings keyed in English, and its styles in `source/styles/features/seo/reviews.css` follow the site's cards and buttons, in the rebuilt bundle. Touches shared code — may affect other features: `inc/utils/polylang-string-translations.php`, `source/styles/app.css` and the built `assets/` of `core` (the bundle is read by every theme feature) → `feat(seo): the reviews page shows the ratings and the reviews`
- [x] **3. Each page of the list is a page of its own.** On a page carrying the block, a page number beyond the last answers 404 and a paged address gets Yoast's canonical of its own (`{page}/page/2/`), through `pre_handle_404` and `wpseo_canonical` in the feature's `bootstrap.php`; `page-cache` keeps a copy of each page that answers 200 already, so its `Rule` is not changed → `feat(seo): each page of the reviews has its own address`
### Files to create/change
- `wp-content/themes/dovira/inc/features/seo/blocks/reviews/block.json`, `fields.php`, `template.php` (new)
- `wp-content/themes/dovira/inc/features/seo/ReviewsPage.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/inc/template-functions.php`, `inc/utils/polylang-string-translations.php`
- `wp-content/themes/dovira/source/styles/features/seo/reviews.css` (new), `source/styles/app.css`, `assets/` (built)
- `wp-content/themes/dovira/tests/Unit/Seo/ReviewsPageTest.php`, `ReviewsBlockTest.php` (new)
- the documents below
### Tests to write
- `ReviewsPageTest` (theme unit) — the reviews of a page are the newest not shown on the pages before it; a page number beyond the last gives no reviews page
- `ReviewsBlockTest` (theme unit) — a city with one address shows no address label; a review without text shows its author, rating and date; an address without a Google address shows no button
### Docs to update
- `docs/features/seo/FEATURE.md` → Structure row of the reviews (the block in `blocks/reviews/`)
- `docs/DESIGN.md` → Components row of the ACF blocks (`reviews` in `inc/features/seo/blocks/reviews/`)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: `TECH-STACK.md` names a feature's `blocks/{name}/` as registered by the scan of `inc/acf.php`, which reads `inc/acf/blocks/` only → the feature registers its block itself, the scan is not changed
- Docs vs reality: mismatch: `dovira_allowed_block_types()` is not hooked to the editor (the line is commented out), so the list limits only what the connector writes → the block is added to the list, and the editor offers it as it offers every block
- Docs vs reality: mismatch: a WordPress page answers 200 at any `/page/N/` of its address → the 404 beyond the last page is the feature's own
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `dovira_allowed_block_types()`, the theme's strings, `app.css` with the built `assets/` — consuming features: `core`, `content-mcp`, and through the bundle every theme feature — approved
- Not locally verifiable: the reviews pages of `dovira.vet` and `kyiv.dovira.vet`, their sitemap and hreflang — verified after the next deploy from `main`, once the pages are created there
### Questions / ambiguities
none
### Mid-step decisions
- The block's markup is printed by a class from a view file, so its states are tested without ACF; the block's template only reads its fields.
- The block's heading is the page's `h1`, since a page built from blocks has no title of its own.
- The number of reviews reads «Відгуків: N», which needs no plural forms.
- The bootstrap lacked the `use` of `ReviewsPage`, which made the not-found rule fail at its first run in memory; added before the commit.
- Creating the pages, entering strings and reviews in the guide (items 2–5) is the user's run, because it changes the local database outside a test database (Core rule 8).
