# SPRINT 3 — plans

## Plan — Sprint 3, Step 1: Staff enter an address's rating and reviews   (status: approved, in progress)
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
