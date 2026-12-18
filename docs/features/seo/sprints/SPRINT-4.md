# SPRINT 4 — Live reviews from Google (after Sprint 3, once Google access is granted)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `seo/sprint-4-google-reviews` task branches → `master`
**Goal:** The reviews page of each city site shows, for every clinic
address connected to its Google profile, the reviews, the clinic's
replies, the rating and the number of reviews as Google has them, renewed
within a day with nobody's work; an address not yet connected keeps
showing what staff entered.

## Fixed decisions
- Reviews, replies and the review summary are read from Google's Business Profile Reviews API as a manager of the profiles; Places API and a widget are rejected — `docs/DECISIONS.md` → «2026-12-17 — [seo] Reviews are read from the Business Profile Reviews API».
- A daily job keeps Google's reviews in a table of the feature and the page is drawn from the kept ones — «2026-12-17 — [seo] Reviews are kept on the site and the page is drawn from the kept ones».
- An address shows Google's reviews from its first successful renewal on, and the entered ones until then — «2026-12-17 — [seo] The reviews page is built on entered reviews before Google is connected».
- Public pages never call Google on a visitor's behalf — `docs/ARCHITECTURE.md` → Overview; `docs/TECH-STACK.md` → ANTI-PATTERNS.
- A custom table copies `Schema` of `search-stats` (version option, `dbDelta()`) — `docs/ARCHITECTURE.md` → Platform.
- A write that changes what a public page shows fires `dovira_content_changed` — `docs/TECH-STACK.md` → CONVENTIONS.
- Secrets are `wp-config.php` constants — «2026-10-20 — [core] Theme Telegram secrets are `wp-config.php` constants».

## Steps

### [ ] Step 1 — The site is connected to the clinic's Google profiles
- **Tasks:**
  - The owner has, before this step: manager access to the three verified profiles, a Google Cloud project approved for the Business Profile APIs, and its OAuth client's id and secret put into each install's `wp-config.php`.
  - A section of «Settings» for administrators: «Connect Google» signs in with the manager's Google account through OAuth and keeps the grant; «Check connection» says whether Google answers and names the profiles the account manages.
  - Each `contacts_cities` row names its Google profile (touches shared code: `inc/acf/fields/option-page-settings.php`).
  - A client class of the feature reads an address's reviews page by page and its review summary, and maps every refusal to one exception.
- **Tests:**
  - a refused or expired grant is reported as not connected and no request for reviews is made
  - a page of Google's answer becomes reviews with author, rating, date, text and reply
  - a review without text and a review without a reply are read as such
  - every refusal of the service becomes the one mapped error
  - the grant and the client secret appear in no log line and on no page
- **Verification (manual):** in «Settings» press «Connect Google», sign in as the profiles' manager and return to the admin: the section says «connected» and «Check connection» lists the clinic's profiles; choose the profile of each address of this city and save; with a wrong client secret in `wp-config.php` the check says what Google refused; the reviews page still shows the entered reviews.
- **Depends on:** —

### [ ] Step 2 — Reviews are renewed daily and replace the entered ones
- **Tasks:**
  - A table of the feature keeps a review per Google review id with its address, author, rating, dates, text and reply, and each address's rating and number of reviews; created like `search-stats`'s `Schema`.
  - A daily WP-Cron job and a button «Renew now» read every address of this install's city that names a Google profile and bring the kept reviews in line: new ones added, changed ones updated, ones Google no longer returns removed; then `dovira_content_changed` is fired.
  - The class the block reads gives, for an address renewed at least once, the kept reviews, rating and number, and for any other address the entered ones; the entry fields of a renewed address are shown read-only with a note that Google fills them.
  - A run that fails for an address leaves what the page shows for it untouched and records when and why; the section of «Settings» shows the last successful renewal of each address.
- **Tests:**
  - a review Google returns for the first time is kept
  - a review whose text or reply changed is updated, not doubled
  - a review Google no longer returns is removed
  - an address never renewed shows its entered reviews and rating
  - an address renewed once shows only Google's reviews and rating
  - a failed first renewal leaves the entered reviews on the page
  - a failed later renewal changes nothing that is kept
  - an address of another city is never asked for
  - a second run with the same answer changes nothing and drops no page copy
- **Verification (manual):** press «Renew now»: the section shows the number of reviews and the rating of each address, the same as its Google Maps profile, and `/reviews/` shows Google's reviews with replies instead of the entered ones, with more pages than before; the next day the time of the last renewal has moved by itself; a review left in Google Maps today is on the page after tomorrow's renewal.
- **Depends on:** Step 1
