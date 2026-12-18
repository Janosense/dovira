# SPRINT 3 — The reviews page with entered reviews (after Sprint 2)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `seo/sprint-3-reviews-page` task branches → `master`
**Goal:** Each city site has a page «Відгуки» in Ukrainian and Russian
showing, for each clinic address of its city, the rating and the number
of reviews and the reviews staff copied from Google Maps — the author's
name, the rating, the date, the text as written and the clinic's reply.
The text is in the page itself, the page is open to search engines and
paged by plain links, and it leads to all reviews and to the review form
in Google. Nothing on it depends on a connection to Google.

## Fixed decisions
- The page is built first and shows reviews staff entered; Google is connected in the next sprint — `docs/DECISIONS.md` → «2026-12-17 — [seo] The reviews page is built on entered reviews before Google is connected».
- The page is an ordinary page with the block «Відгуки», paged by plain links — «2026-12-17 — [seo] Reviews are kept on the site and the page is drawn from the kept ones».
- A list both languages share is kept in the Ukrainian options and hidden on the Russian page — `docs/TECH-STACK.md` → CONVENTIONS.
- The page follows the site's present style, with no mockup — «2026-12-17 — [seo] No UI design phase».
- Kharkiv shows a rating for each of its two addresses, Kyiv one.
- The block reads reviews through one class of the feature, so the next sprint changes where an address's reviews come from without changing the block.

## Steps

### [x] Step 1 — Staff enter an address's rating and reviews
- **Tasks:**
  - Each `contacts_cities` row gets its rating, its number of reviews, the address of all its reviews in Google, the address of its review form and a list of reviews — author's name, rating from 1 to 5, date, text, the clinic's reply (touches shared code: `inc/acf/fields/option-page-settings.php`); the list, the rating and the number are kept in the Ukrainian options and hidden on the Russian page.
  - A class of the feature gives the reviews of this install's city — each with its address — newest first, and each address's rating and number of reviews, in either language.
  - A saved change of the list is on the page for the next visitor (the options save already drops the page copies).
- **Tests:**
  - the reviews of a city are those of its addresses, newest first
  - a review without a reply and a review without text are given as such
  - an address with no entered rating has no rating
  - the Russian page is given the same reviews as the Ukrainian one
  - a review with a rating outside 1 to 5 is refused at entry
- **Verification (manual):** in the Ukrainian «Settings» → Contacts enter, for each address, the rating and the number of reviews as Google Maps shows them, the two Google addresses and several reviews copied from Google Maps with their dates and the clinic's replies, and save; the Russian «Settings» shows no such fields.
- **Depends on:** —

### [x] Step 2 — The block «Відгуки» and the reviews page
- **Tasks:**
  - A block `acf/reviews` in the feature's `blocks/reviews/`, added to `dovira_allowed_block_types()` (touches shared code), with a heading and the number of reviews per page as fields.
  - It prints each address's rating and number of reviews, then the reviews newest first — author, stars, date, the text as written, the clinic's reply, and the address where the city has several — the buttons «Усі відгуки в Google» and «Залишити відгук» of each address, and paging by plain links `{page}/page/2/`; the words are Polylang strings.
  - A paged address of the page answers 200 with its own canonical, an address beyond the last page answers 404, and `page-cache` keeps a copy of each (touches another feature's code if `Rule` refuses them).
  - The styles follow the site's cards and buttons, in `source/styles/features/seo/`.
- **Tests:**
  - the reviews of a page are the newest not shown on the pages before it
  - a page number beyond the last gives no reviews page
  - a city with one address shows no address label
  - a review without text shows its author, rating and date
  - an address without a Google address shows no button
- **Verification (manual):** create the page «Відгуки» with the slug `reviews` and its Russian copy, put the block on both, set Yoast's titles («Відгуки про ветклініку Довіра в Харкові — реальні відгуки клієнтів», H1 «Відгуки про ветеринарну клініку Довіра», and the Russian and Kyiv wordings of the brief) and add the page to the footer menu and to «Контакти». `/reviews/` and `/ru/reviews/` show the two Kharkiv ratings (one on Kyiv), the entered reviews with replies in their original language and both buttons leading to Google; `/reviews/page/2/` opens by a plain link and its source has a canonical to itself; the page source contains the reviews' text; both languages are in Yoast's sitemap and linked by hreflang; on a phone the cards fit the screen.
- **Depends on:** Step 1
