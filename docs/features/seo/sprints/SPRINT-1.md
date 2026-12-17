# SPRINT 1 — Home links, breadcrumbs, clinic and staff markup (first sprint)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `seo/sprint-1-links-and-markup` task branches → `master`
**Goal:** On both city sites and in both languages every link to the home
page ends with a slash; a service, a price page, a staff member's page, an
article and a vacancy carry one breadcrumb trail in their markup, the same
the visitor reads on the page; the home page describes the clinic with its
brand, its addresses, phones and opening hours in a form Google reads; a
staff member's page describes the person. The theme prints no markup
script of its own beside Yoast's.

## Fixed decisions
- All of the brief is the theme feature `seo`; clinic data comes from «Settings» → Contacts and nothing is taken from the plugin `dovira-seo`, which the owner deletes — `docs/DECISIONS.md` → «2026-12-17 — [seo] One theme feature carries the SEO brief, and the plugin `dovira-seo` leaves the project».
- Structured data is added as pieces of Yoast's graph through its Schema API, and `dovira_add_micro_markup()` goes — «2026-12-17 — [seo] Structured data is printed inside Yoast's graph».
- A page's trail is computed once and serves the visible row and Yoast's breadcrumb piece — «2026-12-17 — [seo] A page's breadcrumb trail is computed once, for the row on the page and for the markup».
- Opening hours are new fields of an address, read only by the markup; the schedule text stays — «2026-12-17 — [seo] Opening hours are fields of a clinic address beside its schedule text».
- Nothing is designed before coding — «2026-12-17 — [seo] No UI design phase».
- The city is decided from the site URL alone, and no site host is written into code — `docs/TECH-STACK.md` → ANTI-PATTERNS.
- A staff member's markup is built from the card's present fields only; the card gets no new field.

## Steps

### [x] Step 1 — Delta-audit, the feature's skeleton and home links with a slash
- **Tasks:**
  - Delta-audit: read the `FEATURE.md` of `core`, `site-search`, `page-cache`, `content-mcp`, `city-popup` and `search-stats` and the shared code this feature's three sprints touch (the templates' breadcrumbs, the logo links, `dovira_add_micro_markup()`, `contacts_cities`, the employee fields, `single.php`, `templates/price-page.php`, the translate commands), confirm the plan conflicts with none of them and note every shared-code touchpoint; note the installed Yoast SEO major version against `docs/TECH-STACK.md` → Stack.
  - Create `inc/features/seo/bootstrap.php`, required by one line in `functions.php`, with the feature's namespace `dovira\Seo` and its test directory.
  - One function of the feature gives the home address of the current language with a closing slash (touches shared code): the logo link of `site-header.php`, `site-header-simple.php` and `site-footer.php`, the «Home» item of every template's breadcrumbs and the button of `404.php` print it.
- **Tests:**
  - the home address of a language ends with a slash
  - the home address of the Russian pages is the Russian home page
- **Verification (manual):** on the Ukrainian and the Russian home page, a service, a staff member's page, an article, the search results and a missing address: the logo in the header and in the footer, «Головна» in the breadcrumbs and the 404 button lead to `/` and `/ru/` with the slash (seen in the link's address before the click).
- **Depends on:** —

### [ ] Step 2 — One breadcrumb trail for the page and the markup
- **Tasks:**
  - A class of the feature gives the trail of the open page — home, the section page, the parents, the page itself — for a service, a sub-service, a price page, a staff member, an article, the blog list, a vacancy and the search results, as each template shows it today.
  - Every template that prints breadcrumbs prints the row from that trail through one template part (touches shared code).
  - Yoast's breadcrumb piece is given the same trail through `wpseo_breadcrumb_links`; the last item carries no link.
  - The `BreadcrumbList` branch of `dovira_add_micro_markup()` is removed (touches shared code).
- **Tests:**
  - the trail of a service under another service is home, the services page, the parent, the service
  - the trail of a staff member's page passes through the team page
  - a section page that does not exist in the page's language is left out of the trail
  - the trail given to the markup is the trail printed on the page
  - the page itself is the last item and has no address
- **Verification (manual):** on `/services/endoscopy/sterilization-of-a-cat-in-kharkiv/`, a price page, a staff member's page, an article and a vacancy, in Ukrainian and Russian: the breadcrumbs on the page look as before, and the page's source has one `BreadcrumbList` whose names are the names on the page, in the same order (the page source pasted into validator.schema.org shows one breadcrumb list and no error).
- **Depends on:** Step 1

### [ ] Step 3 — The clinic and its addresses in the home page's markup
- **Tasks:**
  - `contacts_cities` rows get a postal code, a photo, the opening days, an opening and a closing time and a round-the-clock tick (touches shared code: `inc/acf/fields/option-page-settings.php`).
  - A piece of Yoast's graph on the home page of each language describes the clinic as `VeterinaryCare` named by Yoast's organisation name, with the organisation's logo and a photo; a city with several addresses lists each as a department named by the brand, the city and the address, a city with one address is described by that address itself.
  - Each address carries its street address, locality, postal code, country `UA`, its phones in the form `+380…` and its opening hours as days with times, a round-the-clock address as 00:00–23:59; an address without hours has none, and the address's note is not printed.
  - The `VeterinaryCare` branch of `dovira_add_micro_markup()` and the function itself are removed (touches shared code).
- **Tests:**
  - a phone written with spaces, brackets and dashes becomes plus and digits
  - a round-the-clock address opens at 00:00 and closes at 23:59 on every day
  - an address without opening hours has no opening hours in the markup
  - a city with two addresses gives two departments, each named by its address
  - a city with one address is described without departments
  - a field left empty in Contacts is absent from the markup
- **Verification (manual):** in «Settings» → Contacts fill the postal code, the hours and the photo of each address and move the reserve phone from the note into the phones, in Ukrainian and Russian; set the organisation's name and logo in Yoast → Settings → Site representation. The source of `/` and `/ru/` pasted into validator.schema.org and Google's Rich Results Test shows one `VeterinaryCare` with the brand name, the addresses with postal code and `UA`, phones as `+380…`, `openingHoursSpecification`, and no error; the page has no second markup script.
- **Depends on:** Step 1

### [ ] Step 4 — A staff member's page describes the person
- **Tasks:**
  - On a staff member's page Yoast's `WebPage` piece becomes a `ProfilePage` whose main entity is a `Person` piece with the identifier `{page address}#person`.
  - The person carries the name, the page address, the photo, the position as job title, the card's title as description, the social links as `sameAs` and the clinic as `worksFor`; an empty field is left out.
  - A class of the feature gives a staff member's person identifier and address for any piece that names the person.
- **Tests:**
  - a person's identifier is the page's address with `#person`
  - a card without a position gives a person without a job title
  - a card without social links gives a person without `sameAs`
  - the Russian card's person has the Russian page's identifier
- **Verification (manual):** the source of `/employees/dolzhnikov-yurii-yuriiovych/` and of its Russian page pasted into validator.schema.org shows a `ProfilePage` with a `Person` (name, photo, description, social links, no job title while the card's position is empty) and the breadcrumb list «Головна → Люди, що створюють довіру → …», with no error; after the position is filled in the card, the page shows it above the name and the person has a job title.
- **Depends on:** Step 2
