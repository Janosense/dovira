# Verification — seo, Sprint 1, Step 1: Delta-audit, the feature's skeleton and home links with a slash

Written by `/do-step` on 2026-12-17; followed on the task branch `seo/sprint-1-links-and-markup`, before `/close-step`.

## What you need
- About twenty minutes: five to read the report below, fifteen for the pages.
- Chrome, in an ordinary window. Nobody has to be signed in.
- A terminal in `/Users/tymofii/Projects/php/dovira` for item 1.
- The local site running in DDEV (`https://dovira.ddev.site`). It was running when this guide was written. No database change is waiting and nothing has to be installed.
- This computer answers every page afresh (saved copies of pages are switched off here), so you always see the new code.
- **How to look at a link's address.** Pointing at a link is not enough: for the Ukrainian home page the browser treats `https://dovira.ddev.site` and `https://dovira.ddev.site/` as one address, so the old and the new link look the same. The page's source shows what is really written: in Chrome press ⌥⌘U (or View → Developer → View Source), then ⌘F to search it.

## What was built
Every link to the home page now ends with a slash: `/` on Ukrainian pages and `/ru/` on Russian ones. That covers the logo in the header and in the footer, «Головна» in the breadcrumbs of every kind of page, the button of the «page not found» page, and the header's links to the other city. Nothing looks different.

The site now also has a place for the new search-engine part, which the next steps fill. The rest of the code was read against the plan of the coming sprints; the report follows.

### What the reading found
Nothing stops the next step. These points matter for later steps:
- **Breadcrumbs of ordinary pages (Sprint 1, Step 2).** The step lists services, price pages, staff, articles, the blog list, vacancies and the search results. Ordinary pages («Контакти», «Про нас», «Послуги») print breadcrumbs from the same place as the blog list, so they have to be covered too.
- **Clinic name and logo (Sprint 1, Step 3).** On this computer the organisation's name and logo are empty in Yoast → Settings → Site representation. The step's check asks you to fill them.
- **An article's Russian copy made through Claude (Sprint 2, Step 1).** The step names the translate commands and the connector's field list, but not the connector's tool that makes a Russian copy. Today that tool would carry over the Ukrainian card of the chosen staff member instead of the Russian one.
- **An article's Russian copy made by the translate command (Sprint 2, Step 1).** For articles the command copies only the picture and the page template, so it has to learn every new author field. The step already plans this.
- **Reviews page (Sprint 3).** The saved copies of pages already accept addresses such as `/reviews/page/2/`, so nothing has to change there.
- **Daily reviews (Sprint 4).** The daily job has to announce its change itself, or visitors would see saved copies with the old reviews.
- **Yoast SEO** is at version 29, while the project's notes said 28. The notes are corrected; what the sprint needs from Yoast is in version 29.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **The city switcher.** Its links to the other city's home page got the slash too, as recommended in the plan's question. The step's text did not name them; the sprint's goal does, with «every link to the home page».
- **How the links are checked.** The sprint's text says to look at the address before the click. This guide uses the page's source instead, for the reason given above.
- **Where the report is.** The sprint asks to note the places the coming sprints touch; they are above and in the feature's description.
- **One commit is named wrongly.** The commit `381f6145` is called «home links end with a slash in both languages», but it holds only document changes. The pages themselves changed in the commit `00a5e377`, whose text says so. Correcting the first name would mean rewriting the branch's history, so I left it.
- **After the deploy, visitors may see the old links for up to a day.** The live sites keep saved copies of pages and renew them when content is saved or after a day. This step changes nothing that renews them at once. Saving any page or setting in wp-admin on each site right after the deploy brings the new links immediately.

## What I saw myself
- In a terminal I requested 18 pages before and after the change: the home page, the services list, a service, a price page, a staff member's page, an article, a vacancy, the search results and a missing address, each in Ukrainian and Russian. Before, the links had no slash, except «Головна» on the price page. After, every one of them ends with a slash and leads to its own language, the breadcrumbs read the same, and no page shows an error.
- I printed the simple header of the staff print pages by itself: its logo leads to `https://dovira.ddev.site/`. I did not open a print page, because it needs a signed-in account.
- I did not open the pages in a browser or click the links.
- The header of the Kyiv site, with its link to `https://dovira.vet/`, cannot be seen on this computer, which shows the Kharkiv site.

## Items

### 1. The branch
1. In the terminal, run `git checkout seo/sprint-1-links-and-markup`. **Must show:** `Switched to branch 'seo/sprint-1-links-and-markup'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. The home page, in Ukrainian and Russian
1. Open `https://dovira.ddev.site/` (Ukrainian). **Must show:** the home page as usual, with no breadcrumbs.
2. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
3. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
4. Go back to the page and click the logo in the header. **Must show:** the same Ukrainian home page.
5. Open `https://dovira.ddev.site/ru/` (Russian). **Must show:** the home page as usual, with no breadcrumbs.
6. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
7. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
8. Go back to the page and click the logo in the header. **Must show:** the same Russian home page.

### 3. A service, in Ukrainian and Russian
1. Open `https://dovira.ddev.site/services/endoscopy/` (Ukrainian). **Must show:** the breadcrumbs «Головна → Послуги → Ендоскопія», looking as before.
2. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
3. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
4. In the same source, search for `breadcrumbs__link` and look at the first match, «Головна». **Must show:** `href="https://dovira.ddev.site/"` just before it.
5. Go back to the page and click «Головна» in the breadcrumbs. **Must show:** the Ukrainian home page.
6. Open `https://dovira.ddev.site/ru/services/endoskopiya/` (Russian). **Must show:** the breadcrumbs «Главная → Услуги → Эндоскопия», looking as before.
7. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
8. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
9. In the same source, search for `breadcrumbs__link` and look at the first match, «Главная». **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
10. Go back to the page and click «Главная» in the breadcrumbs. **Must show:** the Russian home page.

### 4. A staff member's page, in Ukrainian and Russian
1. Open `https://dovira.ddev.site/employees/zhurbenko-daria-olegivna/` (Ukrainian). **Must show:** the breadcrumbs «Головна → Люди, що створюють довіру → Журбенко Дар’я Олегівна», looking as before.
2. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
3. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
4. In the same source, search for `breadcrumbs__link` and look at the first match, «Головна». **Must show:** `href="https://dovira.ddev.site/"` just before it.
5. Go back to the page and click «Головна» in the breadcrumbs. **Must show:** the Ukrainian home page.
6. Open `https://dovira.ddev.site/ru/employees/zhurbenko-darya-olegovna/` (Russian). **Must show:** the breadcrumbs «Главная → Люди, создающие доверие → Журбенко Дарья Олеговна», looking as before.
7. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
8. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
9. In the same source, search for `breadcrumbs__link` and look at the first match, «Главная». **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
10. Go back to the page and click «Главная» in the breadcrumbs. **Must show:** the Russian home page.

### 5. An article, in Ukrainian and Russian
1. Open `https://dovira.ddev.site/news/panleikopeniia-kotiv/` (Ukrainian). **Must show:** the breadcrumbs «Головна → Новини → Панлейкопенія котів або «котяча чумка» – …», looking as before.
2. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
3. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
4. In the same source, search for `breadcrumbs__link` and look at the first match, «Головна». **Must show:** `href="https://dovira.ddev.site/"` just before it.
5. Go back to the page and click «Головна» in the breadcrumbs. **Must show:** the Ukrainian home page.
6. Open `https://dovira.ddev.site/ru/news/panleikopeniya-koshek/` (Russian). **Must show:** the breadcrumbs «Главная → Новости → Панлейкопения кошек или «кошачья чумка» – …», looking as before.
7. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
8. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
9. In the same source, search for `breadcrumbs__link` and look at the first match, «Главная». **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
10. Go back to the page and click «Главная» in the breadcrumbs. **Must show:** the Russian home page.

### 6. The search results, in Ukrainian and Russian
1. Open `https://dovira.ddev.site/?s=test` (Ukrainian). **Must show:** the breadcrumbs «Головна → Пошук», looking as before.
2. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
3. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
4. In the same source, search for `breadcrumbs__link` and look at the first match, «Головна». **Must show:** `href="https://dovira.ddev.site/"` just before it.
5. Go back to the page and click «Головна» in the breadcrumbs. **Must show:** the Ukrainian home page.
6. Open `https://dovira.ddev.site/ru/?s=test` (Russian). **Must show:** the breadcrumbs «Главная → Поиск», looking as before.
7. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
8. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
9. In the same source, search for `breadcrumbs__link` and look at the first match, «Главная». **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
10. Go back to the page and click «Главная» in the breadcrumbs. **Must show:** the Russian home page.

### 7. A missing address, in Ukrainian and Russian
1. Open `https://dovira.ddev.site/nope-nope/` (Ukrainian). **Must show:** the «page not found» picture with the button «Повернутись на головну».
2. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
3. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/"` just before it.
4. In the same source, search for `Повернутись на головну`, the text of the button. **Must show:** one match, with `href="https://dovira.ddev.site/"` in the same line.
5. Go back to the page and click the button «Повернутись на головну». **Must show:** the Ukrainian home page.
6. Open `https://dovira.ddev.site/ru/nope-nope/` (Russian). **Must show:** the «page not found» picture with the button «Вернуться на главную».
7. Open the page's source (⌥⌘U) and search it for `header__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
8. In the same source, search for `footer__logo`. **Must show:** `href="https://dovira.ddev.site/ru/"` just before it.
9. In the same source, search for `Вернуться на главную`, the text of the button. **Must show:** one match, with `href="https://dovira.ddev.site/ru/"` in the same line.
10. Go back to the page and click the button «Вернуться на главную». **Must show:** the Russian home page.

### 8. The city switcher
1. Open `https://dovira.ddev.site/`, open its source (⌥⌘U) and search it for `data-city="kyiv"`. **Must show:** two matches, each with `href="https://kyiv.dovira.vet/"` just before it.
2. Go back to the page and click «Київ» in the header. **Must show:** the home page of the live site `kyiv.dovira.vet`.

### 9. The live sites — not verifiable on this computer
1. After the next deploy to `dovira.vet`, save any page in wp-admin, then open the source of `https://dovira.vet/` in a private window and search it for `header__logo`. **Must show:** `href="https://dovira.vet/"` just before it.
2. After the next deploy to `kyiv.dovira.vet`, save any page in wp-admin, then open the source of `https://kyiv.dovira.vet/` in a private window and search it for `data-city="kharkiv"`. **Must show:** two matches, each with `href="https://dovira.vet/"` just before it.

## Covered by tests
The check command ran all green in 41 seconds (1223 tests).
- Items 2–7: the address of the home page always ends with exactly one slash (`HomeLinkTest::test_the_home_address_ends_with_one_slash`).
- Items 2–7, the Russian pages: a Russian page's link leads to the Russian home page (`HomeLinkTest::test_a_russian_page_links_to_the_russian_home_page`).

That each place prints this address, and item 8, no test covers.

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
