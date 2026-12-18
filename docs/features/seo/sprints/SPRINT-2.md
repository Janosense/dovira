# SPRINT 2 — An article's author and dates, the price in a title (after Sprint 1)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `seo/sprint-2-article-and-price` task branches → `master`
**Goal:** An administrator chooses an article's author — a WordPress user,
a staff member or a name typed for the article; the reader sees when the
article was published and updated and, at its end, who wrote it, with a
link to the staff member's page; the article's markup names the same
dates, the same author and the clinic as publisher. The SEO title of a
price page carries the price the page shows and changes with the price
list.

## Fixed decisions
- Structured data is added as pieces of Yoast's graph — `docs/DECISIONS.md` → «2026-12-17 — [seo] Structured data is printed inside Yoast's graph».
- The price variable gives the whole price phrase as the price page shows it, or nothing, and only on the template «Сторінка ціни» — «2026-12-17 — [seo] The price variable of a Yoast title gives the whole price phrase or nothing».
- The author block stands at the end of the article and follows the site's present style, with no mockup — «2026-12-17 — [seo] No UI design phase».
- The price a price page shows is decided by `site-search`'s `PricePage` and `price-list`'s `RowPrice`, never a second time — `docs/ARCHITECTURE.md` → Modules → Price list.
- Theme UI strings are Polylang strings keyed in English — «2026-11-12 — [core] Theme UI strings are Polylang strings keyed in English».
- An author is one of three kinds; with none chosen it is the user who published the article; only a staff member links to a card.

## Steps

### [x] Step 1 — An article shows its author and dates
- **Tasks:**
  - A field group of `post`, written with ACF Builder in the feature: the author's kind (the publishing user, a staff member, typed by hand), the staff member (an `employee` of the copy's language) and the typed name, position and photo.
  - A class of the feature gives an article's author — name, position, photo, and for a staff member the address of their page — from the chosen kind, and the publishing user when none is chosen.
  - `single.php` shows «Опубліковано» with the publication date and, when the update falls on another day, «Оновлено» with its date above the heading, and the author block at the end of the article: photo, name, position, and for a staff member the name as a link and «Про лікаря» (touches shared code); the words are Polylang strings, ru «Опубликовано», «Обновлено», «Автор», «О враче».
  - The translate commands give the Russian copy the same kind of author, the Russian card of a staff member and the translated typed name and position (touches shared code: `PostCopier`, `MetaExtractor`); the connector reads and writes the new fields of `post` (touches another feature's code: `content-mcp` `Schema`).
- **Tests:**
  - an article with no author chosen names the user who published it
  - an author who is a staff member has the staff member's name, position, photo and page
  - an author typed by hand has no page
  - a staff member whose card is not published gives an author without a page
  - the update date is shown only when it falls on another day than the publication
  - a translated article names the Russian card of the same staff member
- **Verification (manual):** in an article's editor choose a staff member as the author and update: the article shows «Опубліковано 08.11.2026 · Оновлено …» above the heading and, at its end, the photo, the name linked to the staff member's page, the position and «Про лікаря»; with «typed by hand» it shows the typed name, position and photo without a link; with nothing chosen, the publishing user's name. The Russian article shows «Опубликовано», «Обновлено», «Автор», «О враче». On a phone the block fits the article's width.
- **Depends on:** Sprint 1 Step 4

### [ ] Step 2 — An article's markup names its author and publisher
- **Tasks:**
  - In Yoast's graph an article's author is the article's chosen author: a staff member is referenced by the person identifier of their page, with name, page address and job title; a typed author is a person with the name and job title; the publishing user stays as Yoast gives it.
  - The `Article` piece names the organisation of Yoast's «Site representation» as its publisher.
  - `datePublished` and `dateModified` are the dates the article shows.
- **Tests:**
  - an article by a staff member references the identifier of that staff member's page
  - an article by a typed author has a person with no page address
  - an article with no author chosen keeps Yoast's own author
  - the dates in the markup are the dates the page shows
- **Verification (manual):** the source of an article whose author is a staff member, pasted into validator.schema.org, shows an `Article` with the author's name, the address of the staff member's page, the job title, a publisher «Ветеринарна клініка Довіра» with a logo, and the two dates of the page, with no error; the same for its Russian copy.
- **Depends on:** Step 1

### [ ] Step 3 — The price of a price page in a Yoast title
- **Tasks:**
  - A replacement variable is registered with Yoast and offered in its title and description editors.
  - On a page of the template «Сторінка ціни» it gives the price phrase the page shows — the amount with its currency word, with «від» when several rows name the page — in the page's language; on a page without a price and on any other page it gives an empty string, and the title is left without a trailing space.
  - A change of a price row that names the page changes the title of the page's kept copy (the row's save already drops the copies).
- **Tests:**
  - a price page named by one priced row gives the amount with the currency word
  - a price page named by several rows gives the lowest amount with «від»
  - a price page without a priced row gives nothing
  - a page of another template gives nothing
  - the Russian price page gives the Russian words
- **Verification (manual):** in the Yoast box of a price page write the title «Стерилізація кішки в Харкові %%…%%» with the new variable chosen from Yoast's list: the browser tab and the page source show «Стерилізація кішки в Харкові від 4000 грн»; after the price of its row is changed in the service, the title shows the new price; a price page whose rows have no price shows «Стерилізація кішки в Харкові»; the Russian page shows «от … грн».
- **Depends on:** —
