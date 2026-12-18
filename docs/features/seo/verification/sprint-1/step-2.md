# Verification — seo, Sprint 1, Step 2: One breadcrumb trail for the page and the markup

Written by `/do-step` on 2026-12-17; followed on the task branch `seo/sprint-1-links-and-markup`, before `/close-step`.

## What you need
- About twenty-five minutes.
- Chrome, in an ordinary window. Nobody has to be signed in.
- A second tab with `https://validator.schema.org`. It cannot open the local site by its address, so you paste the page's source into it.
- A terminal in `/Users/tymofii/Projects/php/dovira` for item 1.
- The local site running in DDEV (`https://dovira.ddev.site`). It was running when this guide was written. Every page named below exists on it, and no database change is waiting.
- This computer answers every page afresh (saved copies of pages are switched off here), so you always see the new code.
- The page's source opens in Chrome with ⌥⌘U (or View → Developer → View Source); ⌘F searches it.

## What was built
The breadcrumbs on a page and the breadcrumb list search engines read now come from one place, so they always say the same. The breadcrumbs look as before.

For search engines, this changes three things. A service page had two different lists and now has one. The list of a staff member's page, an article and a vacancy now includes the section («Люди, що створюють довіру», «Новини», «Вакансії»). On Russian pages the list begins with «Главная» instead of the Ukrainian «Головна».

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **Lists of articles by category and by year** (for example `/news/2025/`) show no breadcrumbs any more, as recommended in the plan's question. Before, such a page repeated a breadcrumb row above every article. These lists are closed to search engines, and Yoast's own breadcrumb list stays in their source.
- **Ordinary pages** («Контакти», «Послуги», «Блог») are covered too, although the sprint's text names only the blog list.
- **The home page** shows no breadcrumbs, as before. Its list for search engines holds the home page alone, now named «Главная» on the Russian one.
- **Second and further pages** of a list, such as `/news/page/2/`, now have the whole list too; Yoast left it out there.
- **A service deeper than one level** would show all its parents. No service is that deep today.
- **A known limit:** if staff split an article into several pages with the «Page break» block, Yoast leaves the article's own name out of the list. No published page uses that block.

## What I saw myself
- In a terminal I compared the breadcrumbs on the page with the list for search engines on all 142 published services, staff pages, articles, vacancies and ordinary pages of the local site, in both languages. Each has exactly one list, and it is the same as the breadcrumbs. The two home pages have a list of one name and no breadcrumbs.
- One of the 142, the article «Запрошуємо студентів ветеринарних факультетів на виробничу практику!», does not open on this computer, because DDEV redirects its Cyrillic address to itself. Its row and its list are the same too, and the article opens normally on `dovira.vet`. This step did not change that.
- On 25 addresses I compared the breadcrumbs with those before the change: the names, the links and the width are the same.
- I did not open the pages in a browser, and I did not use validator.schema.org or Google's test.

## Items

### 1. The branch
1. In the terminal, run `git checkout seo/sprint-1-links-and-markup`. **Must show:** `Switched to branch 'seo/sprint-1-links-and-markup'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. A price page, in Ukrainian and Russian
1. Open `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/` (Ukrainian). **Must show:** the breadcrumbs «Головна → Послуги → Ендоскопія → Стерилізація кішки в Харкові» above the content, looking as before; every name but the last is a link.
2. Open the page's source (⌥⌘U) and search it for `BreadcrumbList`. **Must show:** exactly one match.
3. Read the four `"name":` values that follow the match. **Must show:** «Головна», «Послуги», «Ендоскопія», «Стерилізація кішки в Харкові», in this order, and no address (`"item":`) beside the last one.
4. Copy the whole source (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** one breadcrumb list with the same four names (on its own or inside «WebPage», under «breadcrumb») and no error.
5. Open `https://dovira.ddev.site/ru/services/endoskopiya/sterilizacziya-koshki-v-harkove/` (Russian). **Must show:** the breadcrumbs «Главная → Услуги → Эндоскопия → Стерилизация кошки в Харькове» above the content, looking as before; every name but the last is a link.
6. Open the page's source (⌥⌘U) and search it for `BreadcrumbList`. **Must show:** exactly one match.
7. Read the four `"name":` values that follow the match. **Must show:** «Главная», «Услуги», «Эндоскопия», «Стерилизация кошки в Харькове», in this order, and no address (`"item":`) beside the last one.
8. Copy the whole source (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** one breadcrumb list with the same four names (on its own or inside «WebPage», under «breadcrumb») and no error.

### 3. A service under another service, in Ukrainian and Russian
1. Open `https://dovira.ddev.site/services/reception-department/vaccination/` (Ukrainian). **Must show:** the breadcrumbs «Головна → Послуги → Приймальне відділення → Вакцінація» above the content, looking as before; every name but the last is a link.
2. Open the page's source (⌥⌘U) and search it for `BreadcrumbList`. **Must show:** exactly one match.
3. Read the four `"name":` values that follow the match. **Must show:** «Головна», «Послуги», «Приймальне відділення», «Вакцінація», in this order, and no address (`"item":`) beside the last one.
4. Copy the whole source (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** one breadcrumb list with the same four names (on its own or inside «WebPage», under «breadcrumb») and no error.
5. Open `https://dovira.ddev.site/ru/services/priyomnoe-otdelenie/vakczinacziya/` (Russian). **Must show:** the breadcrumbs «Главная → Услуги → Приёмное отделение → Вакцинация» above the content, looking as before; every name but the last is a link.
6. Open the page's source (⌥⌘U) and search it for `BreadcrumbList`. **Must show:** exactly one match.
7. Read the four `"name":` values that follow the match. **Must show:** «Главная», «Услуги», «Приёмное отделение», «Вакцинация», in this order, and no address (`"item":`) beside the last one.
8. Copy the whole source (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** one breadcrumb list with the same four names (on its own or inside «WebPage», under «breadcrumb») and no error.

### 4. A staff member's page, in Ukrainian and Russian
1. Open `https://dovira.ddev.site/employees/dolzhnikov-yurii-yuriiovych/` (Ukrainian). **Must show:** the breadcrumbs «Головна → Люди, що створюють довіру → Должніков Юрій Юрійович» above the content, looking as before; every name but the last is a link.
2. Open the page's source (⌥⌘U) and search it for `BreadcrumbList`. **Must show:** exactly one match.
3. Read the three `"name":` values that follow the match. **Must show:** «Головна», «Люди, що створюють довіру», «Должніков Юрій Юрійович», in this order, and no address (`"item":`) beside the last one.
4. Copy the whole source (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** one breadcrumb list with the same three names (on its own or inside «WebPage», under «breadcrumb») and no error.
5. Open `https://dovira.ddev.site/ru/employees/dolzhnikov-yurij-yurevich/` (Russian). **Must show:** the breadcrumbs «Главная → Люди, создающие доверие → Должников Юрий Юрьевич» above the content, looking as before; every name but the last is a link.
6. Open the page's source (⌥⌘U) and search it for `BreadcrumbList`. **Must show:** exactly one match.
7. Read the three `"name":` values that follow the match. **Must show:** «Главная», «Люди, создающие доверие», «Должников Юрий Юрьевич», in this order, and no address (`"item":`) beside the last one.
8. Copy the whole source (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** one breadcrumb list with the same three names (on its own or inside «WebPage», under «breadcrumb») and no error.

### 5. An article, in Ukrainian and Russian
1. Open `https://dovira.ddev.site/news/panleikopeniia-kotiv/` (Ukrainian). **Must show:** the breadcrumbs «Головна → Новини → Панлейкопенія котів або «котяча чумка» – все що необхідно знати власнику про смертельну хворобу» above the content, looking as before; every name but the last is a link.
2. Open the page's source (⌥⌘U) and search it for `BreadcrumbList`. **Must show:** exactly one match.
3. Read the three `"name":` values that follow the match. **Must show:** «Головна», «Новини», «Панлейкопенія котів або «котяча чумка» – все що необхідно знати власнику про смертельну хворобу», in this order, and no address (`"item":`) beside the last one.
4. Copy the whole source (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** one breadcrumb list with the same three names (on its own or inside «WebPage», under «breadcrumb») and no error.
5. Open `https://dovira.ddev.site/ru/news/panleikopeniya-koshek/` (Russian). **Must show:** the breadcrumbs «Главная → Новости → Панлейкопения кошек или «кошачья чумка» – все что необходимо знать владельцу о смертельной болезни» above the content, looking as before; every name but the last is a link.
6. Open the page's source (⌥⌘U) and search it for `BreadcrumbList`. **Must show:** exactly one match.
7. Read the three `"name":` values that follow the match. **Must show:** «Главная», «Новости», «Панлейкопения кошек или «кошачья чумка» – все что необходимо знать владельцу о смертельной болезни», in this order, and no address (`"item":`) beside the last one.
8. Copy the whole source (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** one breadcrumb list with the same three names (on its own or inside «WebPage», under «breadcrumb») and no error.

### 6. A vacancy, in Ukrainian and Russian
1. Open `https://dovira.ddev.site/vacancies/prybyralnyczya/` (Ukrainian). **Must show:** the breadcrumbs «Головна → Вакансії → Прибиральниця» above the content, looking as before; every name but the last is a link.
2. Open the page's source (⌥⌘U) and search it for `BreadcrumbList`. **Must show:** exactly one match.
3. Read the three `"name":` values that follow the match. **Must show:** «Головна», «Вакансії», «Прибиральниця», in this order, and no address (`"item":`) beside the last one.
4. Copy the whole source (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** one breadcrumb list with the same three names (on its own or inside «WebPage», under «breadcrumb») and no error.
5. Open `https://dovira.ddev.site/ru/vacancies/uborshhicza/` (Russian). **Must show:** the breadcrumbs «Главная → Вакансии → Уборщица» above the content, looking as before; every name but the last is a link.
6. Open the page's source (⌥⌘U) and search it for `BreadcrumbList`. **Must show:** exactly one match.
7. Read the three `"name":` values that follow the match. **Must show:** «Главная», «Вакансии», «Уборщица», in this order, and no address (`"item":`) beside the last one.
8. Copy the whole source (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** one breadcrumb list with the same three names (on its own or inside «WebPage», under «breadcrumb») and no error.

### 7. Pages with other breadcrumbs
1. Open `https://dovira.ddev.site/contacts/`. **Must show:** the breadcrumbs «Головна → Контакти».
2. Open `https://dovira.ddev.site/?s=test`. **Must show:** the breadcrumbs «Головна → Пошук».
3. Open `https://dovira.ddev.site/`. **Must show:** the home page with no breadcrumbs.
4. Open `https://dovira.ddev.site/news/2025/`. **Must show:** articles one after another, with no breadcrumbs above any of them.

### 8. The live sites — not verifiable on this computer
1. After the next deploy to `dovira.vet`, save any page in wp-admin, then open the source of any service in a private window and search it for `BreadcrumbList`. **Must show:** exactly one match, followed by the names of the page's breadcrumbs.
2. Do the same on `kyiv.dovira.vet` after its deploy. **Must show:** exactly one match, followed by the names of the page's breadcrumbs.

## Covered by tests
The check command ran all green in 30 seconds (1231 tests).
- Items 2 and 3: a service under another one leads through the services page and its parent (`TrailTest::test_a_service_under_another_passes_through_the_services_page_and_the_parent`).
- Item 4: a staff member's page leads through the team page (`TrailTest::test_a_staff_members_page_passes_through_the_team_page`).
- Items 2–7: the open page is last and is no link (`TrailTest::test_the_page_itself_is_last_without_an_address`).
- Items 2–6: search engines get the list printed on the page (`BreadcrumbsTest::test_the_markup_is_given_the_trail_printed_on_the_page`).
- Item 7.3: the home page shows no breadcrumbs (`BreadcrumbsTest::test_the_home_page_prints_no_row_and_is_alone_in_the_markup`).
- Item 7.4: a list without breadcrumbs shows none (`BreadcrumbsTest::test_a_page_without_a_trail_prints_no_row_and_keeps_yoasts_list`).
- Two rules no item shows: a section page that does not exist in the page's language is left out (`TrailTest::test_a_section_page_missing_in_this_language_is_left_out`), and a second page of a list keeps the whole list (`BreadcrumbsTest::test_on_a_paged_address_the_markup_keeps_the_open_page`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
