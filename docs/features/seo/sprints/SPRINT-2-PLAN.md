# SPRINT 2 — plans

## Plan — Sprint 2, Step 1: An article shows its author and dates   (status: closed)
### Branch
`seo/sprint-2-article-and-price` ← `master`   (the **Branch** of `SPRINT-2.md`)
### Tasks (ordered)
- [x] **1. The author's fields of an article.** A field group of `post` in `inc/features/seo/`, written with ACF Builder: the author's kind (the publishing user, chosen by default; a staff member; typed by hand), the staff member (an `employee`), the typed name, position and photo, each shown only for its kind and none required → `feat(seo): an article's author is chosen in its editor`
- [x] **2. Who wrote an article, and when.** One class of the feature gives an article's author — name, position, photo, and the page of a staff member whose card is published — from the chosen kind, and the publishing user's name when the choice is empty or names nobody; another gives the publication date and the update date, the latter only when it falls on another day → `feat(seo): an article's author and dates`
- [x] **3. The article shows them.** `single.php` prints «Опубліковано» with its date and, when there is one, «Оновлено» with its own above the heading, and at the end of the article the author block from a template part: photo, «Автор», name, position, and for an author with a page the name as a link and «Про лікаря»; the four words are Polylang strings keyed in English, the styles are in `source/styles/features/seo/`, and the bundle is rebuilt. Touches shared code — may affect other features: `single.php`, `inc/utils/polylang-string-translations.php`, `source/styles/app.css` and the built `assets/` of `core` (the bundle is read by every theme feature) → `feat(seo): an article shows its author and its dates`
- [x] **4. The Russian copy names the same author.** `wp dovira translate`, `translations-export` and `translations-import` give a translated article the same kind of author, the Russian card of its staff member (none, with a warning, when there is no such card), the same photo, and the translated typed name and position. Touches shared code — may affect other features: `PostCopier`, `MetaExtractor`, `TranslateCommand` and `ExportTranslationsCommand` of `core` (`price-list` relies on how a service is copied, which does not change) → `feat(seo): a translated article names its author in Russian`
- [x] **5. The connector's copy does the same.** `content-mcp`'s `Translator` names the Russian card of the article's staff member, or none with a warning. Touches shared code — may affect other features: `content-mcp` (every chat that makes a Russian copy) → `feat(seo): the connector's Russian copy names the staff member's Russian card`
### Files to create/change
- `wp-content/themes/dovira/inc/features/seo/ArticleAuthorFields.php`, `ArticleAuthor.php`, `ArticleDates.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/template-parts/article-author.php` (new), `single.php`
- `wp-content/themes/dovira/inc/utils/polylang-string-translations.php`
- `wp-content/themes/dovira/source/styles/features/seo/article-author.css` (new), `source/styles/app.css`, `assets/` (built)
- `wp-content/themes/dovira/inc/cli/PostCopier.php`, `MetaExtractor.php`, `TranslateCommand.php`, `ExportTranslationsCommand.php`
- `wp-content/themes/dovira/inc/features/content-mcp/Translator.php`
- `wp-content/themes/dovira/tests/Unit/Seo/ArticleAuthorTest.php`, `ArticleDatesTest.php` (new), `tests/Unit/Cli/PostCopierTest.php`, `tests/Unit/ContentMcp/TranslatorTest.php`
- the documents below
### Tests to write
- `ArticleAuthorTest` (theme unit) — an article with no author chosen, or with a choice that names nobody, names the user who published it; a staff member has their name, position, photo and page, and the block links to it; a staff member whose card is not published has no page; an author typed by hand has no page, and the block prints no link
- `ArticleDatesTest` (theme unit) — the update date is shown only when it falls on another day than the publication
- `PostCopierTest` (theme unit) — a translated article names the Russian card of the same staff member, or none; its typed name and position are the translated ones
- `TranslatorTest` (theme unit) — the connector's copy of an article names the Russian card of its staff member, or none with a warning
### Docs to update
- `docs/DATA-MODEL.md` → a block `post` (the author's fields)
- `docs/DOMAIN.md` → Rules → Search engines: the sentence on an article's author (a choice that names nobody) and the one on the link to a card (a published card)
- `docs/features/seo/FEATURE.md` → Fit: Depends on (the commands `TranslateCommand` and `ExportTranslationsCommand`), Exposes (the names of the author's fields for the copies)
- `docs/ARCHITECTURE.md` → Flows → AI translation (CLI): steps 1 and 3 name an article's author
- `docs/features/content-mcp/FEATURE.md` → Fit: Depends on (`seo`'s author fields of an article)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step has the connector learn the new fields through `Schema`, which describes, reads and writes every registered field by itself → `Schema` is not changed; `Translator` is, because it carries a chosen post into the Russian copy unchanged
- Docs vs reality: mismatch: the step names `PostCopier` and `MetaExtractor`, while the fields of an article are read by `TranslateCommand` and `ExportTranslationsCommand` only for services and vacancies → both commands take the author's fields of an article too
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `single.php`, the theme's strings, `app.css` with the built `assets/`, the translate commands and `content-mcp`'s `Translator` — consuming features: `core`, `content-mcp`, `price-list`, and through the bundle every theme feature — approved
- Not locally verifiable: the Russian copy of an article made through Claude — verified by the next one made on `dovira.vet` after the deploy
### Questions / ambiguities
none
### Mid-step decisions
- A choice that names nobody — no staff member picked, a deleted card, «typed by hand» without a name — falls back to the publishing user, like no choice at all.
- A staff member without a card in the copy's language leaves the copy's staff field empty, with a warning, so the copy names its publishing user.
- The copies write every author field with its ACF key row, so that ACF reads them on the copy.
- Choosing authors and entering the four strings in the guide (items 2–6) is the user's run, because it changes the local database outside a test database (Core rule 8).

## Plan — Sprint 2, Step 2: An article's markup names its author and publisher   (status: closed)
### Branch
`seo/sprint-2-article-and-price` ← `master`   (the **Branch** of `SPRINT-2.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The article's piece as the article shows it.** A class of `inc/features/seo/` turns Yoast's `Article` piece into the article's own: a staff member author referenced by the identifier of their page with name, page address and job title, a typed author a person with name and job title, the publishing user left as Yoast gives it; the publisher the organisation of Yoast's «Site representation» by its identifier and name; `dateModified` only when the article shows its update, here and on the `WebPage` piece → `feat(seo): an article's markup names the author and dates it shows`
- [x] **2. Yoast prints it.** `bootstrap.php` hooks it to `wpseo_schema_article` and `wpseo_schema_webpage` on an article, and leaves Yoast's person of the publishing user out of the graph when the article names someone else → `feat(seo): an article's markup carries its own author`
### Files to create/change
- `wp-content/themes/dovira/inc/features/seo/ArticleMarkup.php` (new), `ArticleAuthor.php`, `bootstrap.php`
- `wp-content/themes/dovira/tests/Unit/Seo/ArticleMarkupTest.php` (new)
### Tests to write
- `ArticleMarkupTest` (theme unit) — an article by a staff member references the identifier of that staff member's page; an article by a typed author has a person with no page address; an article with no author chosen keeps Yoast's own author; the dates in the markup are the dates the page shows; the publisher is the organisation
### Docs to update
none
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: Yoast names a publisher only while «Site representation» has a name and a logo, and always adds its person of the publishing user → the article names the organisation as publisher in any case, and Yoast's person is left out when the article names another author
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: none
- Not locally verifiable: the articles of `dovira.vet` — verified in validator.schema.org and Google's Rich Results Test after the next deploy from `main`
### Questions / ambiguities
none
### Mid-step decisions
- Yoast names an author on the `WebPage` piece too while no organisation is represented → there it is replaced by the article's own author as well.
- A staff member whose card is not published is described like a typed author, without identifier or address.
- Choosing authors in the guide (items 2–5) is the user's run, because it changes the local database outside a test database (Core rule 8); no sample author was tried locally.

## Plan — Sprint 2, Step 3: The price of a price page in a Yoast title   (status: implemented, awaiting verification)
### Branch
`seo/sprint-2-article-and-price` ← `master`   (the **Branch** of `SPRINT-2.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The price phrase.** A class of `inc/features/seo/` gives the price phrase of a price page as the page shows it — the amount from `site-search`'s `PricePage` with the Polylang words `UAH` and, when several rows name the page, `from`, in the page's language — and an empty string for a page without a price or of another template → `feat(seo): the price phrase of a price page`
- [x] **2. Yoast's variable.** `bootstrap.php` registers the variable `%%dovira_price%%` on `wpseo_register_extra_replacements`, with a help text, so Yoast offers it in its title and description editors and replaces it with the phrase; Yoast trims the title, so an empty phrase at its end leaves no space → `feat(seo): a Yoast title variable with the price of a price page`
### Files to create/change
- `wp-content/themes/dovira/inc/features/seo/PricePhrase.php` (new), `bootstrap.php`
- `wp-content/themes/dovira/tests/Unit/Seo/PricePhraseTest.php` (new)
- the document below
### Tests to write
- `PricePhraseTest` (theme unit) — a price page named by one priced row gives the amount with the currency word; by several rows the lowest amount with «від»; a price page without a priced row gives nothing; a page of another template gives nothing; the Russian price page gives the Russian words
### Docs to update
- `docs/features/seo/FEATURE.md` → Fit: Exposes (the Yoast variable `%%dovira_price%%`)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: match
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: none
- Not locally verifiable: the titles of the price pages on `dovira.vet` and `kyiv.dovira.vet` — verified after the next deploy from `main`, once their Yoast titles carry the variable
### Questions / ambiguities
none
### Mid-step decisions
- The words are read with `pll_translate_string()` in the page's language, because Yoast also fills the variable outside a page request, in the editor.
- Changing titles and prices in the guide (items 2–4) is the user's run, because it changes the local database outside a test database (Core rule 8).
