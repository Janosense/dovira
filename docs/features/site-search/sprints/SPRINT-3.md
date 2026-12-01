# SPRINT 3 — Price pages (after Sprint 2)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `site-search/sprint-3-price-pages` task branches → `master`
**Goal:** An administrator creates a page for a priced item from the
template «Сторінка ціни», names it in a price row, and a visitor sees on it
at once the price from the price list, a short description, this city's
address and schedule and «Записатись». The row links to its page in the
service's price list and in the search results, in both languages. The
owner and the content manager do the same from Claude through the
connector.

## Fixed decisions
- DECISIONS "A price page is a child `service` on a new template, and a price row names its price page" (2026-12-01): the row's field is `price_page`; `linked_page` stays for ordinary links.
- DECISIONS "A row's price page is stored in the row of each language copy, and the connector sets the Russian row from the Ukrainian one" (2026-12-01).
- DECISIONS "Price pages are created and linked through the connector as well as in wp-admin" (2026-12-01).
- DECISIONS "The tool catalogue speaks ACF field names and block names, prices have their own tools, and a price change mirrors into the Russian copy by row index" and "Only a row's price follows into the Russian copy, and a price is changed only in the Ukrainian copy" (2026-11-05).
- DECISIONS "A write happens only with a confirmation token issued by a preview of the same payload in the same session" (2026-11-05).
- DECISIONS "The connector is verified on `dev.dovira.vet`; the adapter plugin is committed with the other plugins" (2026-11-05).
- CLAUDE.md → Domain invariants 3–6, 9, 10: the city comes from the site, a price comes from the price list, a city without a price shows its phone, a page is built from the clinic's own blocks, the connector writes what was previewed.
- TECH-STACK → ANTI-PATTERNS: field groups are `FieldsBuilder` code; the city is decided from the site URL only; `dovira/*` write abilities extend `WriteAbility`.

## Steps
<!-- Ordered by dependency. One step = one /plan-step → /do-step → /close-step
     cycle and must fit one working session. Every step has all four
     subsections, even if a subsection is "—". The checkbox in the heading is
     ticked by /close-step. Which documents a step updates is not written
     here — /plan-step derives it from the tasks by the Write index of
     docs/CONTRACTS.md. -->

### [x] Step 1 — The template and the row's field
- **Tasks:**
  - The page template «Сторінка ціни» for `service`, with its own field group (lead text, picture) and without the `prices` group — touches shared code (`inc/acf/fields/post-type-service.php` location rule).
  - The subfield `price_page` of a `prices` row: a choice among the `service` posts on that template in the copy's language — touches shared code.
  - The page shows the price of the rows that name it, each in this install's city: one row — its price and its description; several rows — «від» the lowest price and the table of those rows; no price in this city — the city's phone.
  - The page shows this city's address, clinic schedule and first phone from «Settings» → contacts, «Записатись» opening the booking dialog with the page's first row, the breadcrumbs through its parent service, and below — the page's own blocks.
- **Tests:** a page named by one row shows that row's price; a page named by several rows shows the lowest with «від» and lists them all; a row without a price in this city gives the phone; a row of another city does not count; a page no row names shows no price and no «Записатись».
- **Verification (manual):** in wp-admin create a child of a service on the template «Сторінка ціни», name it in one row of the parent's price list and open it: `PricePage--price--desktop` (on a phone `PricePage--price--mobile`); name it in three more rows — `PricePage--several-prices`; name it only in a row without a price here — `PricePage--no-price`; change the row's price — the page shows the new one; «Записатись» opens `BookingDialog--form--desktop` with the row.
- **Depends on:** — (Sprint 2 closed)

### [ ] Step 2 — A row links to its price page
- **Tasks:**
  - A row that names a price page prints the link to it, in the service's price list (`single-service.php`) and in the results (`search.php`) — touches shared code.
  - The results find a price page by its own title and through the rows that name it; a found page is shown through its rows, never as a row of its own.
  - On a Russian page the link leads to the page the Russian row names.
- **Tests:** a row's link is the page its own copy names; a row without a price page prints no link; a query that matches only the page's title finds the rows that name it.
- **Verification (manual):** the row named in Step 1 shows the link to its page on the service's price list and in the results of «стерилізація», as `SearchResults--found--desktop` and `Service--row-highlighted` draw the link; on `/ru/` the link opens the Russian page after it is named in the Russian copy's row; a search for a word that is only in the page's title shows its rows.
- **Depends on:** Step 1

### [ ] Step 3 — Price pages through the connector
- **Tasks:**
  - `create-post` and `update-post` accept the template «Сторінка ціни» for a `service` with a parent, and `get-post` and `describe-site` show it — touches `content-mcp`.
  - `update-price-row` sets or clears `price_page` on the Ukrainian copy and mirrors the page's Russian copy into the Russian row of the same position, with a warning when the copies differ in rows or the page has no Russian copy — touches `content-mcp`.
  - `find-price-rows` and `get-post` return a row's price page; the server's instructions say how a price page is made and named.
- **Tests:** a price page is created only as a child of a service; naming a page that is not a price page is refused; the Russian row follows with the page's Russian copy; a missing Russian copy gives a warning and no Russian link; a `price_page` on a Russian copy is refused like a price; nothing is written without the preview's confirmation.
- **Verification (manual):** on `dev.dovira.vet`, from Claude: "створи сторінку ціни «Стерилізація собаки» під «Репродуктологія…» і прив'яжи до рядка «Стерилізація суки: 1 категорія…»" — a preview of the new page and of the row's change, and after the yes the page exists, the row links to it in both languages, and the page shows the row's price.
- **Depends on:** Step 2
