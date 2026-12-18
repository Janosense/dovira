# Worklog — Dovira

<!-- playbook: v3.0.4. The agent's memory: `## Open` is state — replaced at
     every close; the entries are a journal — newest first, never edited.
     Written only by /close-step, /fix-step after a close and /adhoc. A
     session reads `## Open` and the newest entry at start (CLAUDE.md core
     rule 6). The report to the user is the chat reply, not this file.
     Shape, triggers and what does not belong here: docs/CONTRACTS.md →
     `### docs/WORKLOG.md`. Entries up to 2026-11-12 have the shape of
     playbook v1.x; their open items were gathered into `## Open` on
     2026-11-24. -->

## Open
- 2026-12-18 · `seo` Sprint 3 Step 2 was closed while this computer had no page «Відгуки» and no entered review: items 2–6 of `docs/features/seo/verification/sprint-3/step-2.md` (the six strings, the Ukrainian page `/reviews/` and its Russian copy, the ratings, reviews, buttons and paging, the canonical of `/reviews/page/2/`, the 404 past the last page, hreflang, the sitemap, the phone width) are still to be seen once, before the deploy.
- 2026-12-18 · After the next deploy, the pages «Відгуки» are created on `dovira.vet` and `kyiv.dovira.vet` in both languages with the brief's titles, linked from the footer and «Контакти», the reviews entered in each Ukrainian «Settings», and the six strings of the block entered in Polylang → Strings on dev, Kharkiv and Kyiv (item 7 of the same guide for Kyiv).
- 2026-12-18 · `seo` Sprint 3 Step 1 was closed while the local Contacts held no rating, Google address or review: items 2–3 of `docs/features/seo/verification/sprint-3/step-1.md` (the ratings, addresses and reviews of both Kharkiv addresses entered, a rating of 6 refused, the Russian «Settings» without the fields and its save keeping them) are still to be seen once, before the deploy.
- 2026-12-18 · `seo` Sprint 2 Step 3 was closed while the local price pages 1823 and 1824 kept Yoast titles without the variable: items 2–5 of `docs/features/seo/verification/sprint-2/step-3.md` (the variable chosen in Yoast's editor, the title following a changed and a cleared price, the Russian title, another page unchanged) are still to be seen once, before the deploy.
- 2026-12-18 · After the next deploy to `dovira.vet` and to `kyiv.dovira.vet`, the SEO specialist puts `%%dovira_price%%` into the Yoast titles of the price pages, and each title shows that site's own price (item 6 of the same guide).
- 2026-12-18 · `seo` Sprint 2 Step 2 was closed while the local articles 1827 and 1828 still had no author chosen and Yoast the sample name «Бренд»: items 2–5 of `docs/features/seo/verification/sprint-2/step-2.md` (an article by a staff member, its Russian copy, a typed author and none chosen, in the source and in validator.schema.org and Google's Rich Results Test) are still to be seen once, before the deploy.
- 2026-12-18 · After the next deploy to `dovira.vet` and one save in wp-admin, an article whose author is a staff member is a valid «Articles» result in Google's Rich Results Test, with that staff member as author and the clinic as publisher (item 6 of the same guide).
- 2026-12-18 · `seo` Sprint 2 Step 1 was closed while the local articles 1827 and 1828 had no author chosen and Polylang held no value of the four new strings: items 2–7 of `docs/features/seo/verification/sprint-2/step-1.md` (the strings entered, a staff member, a typed author and none chosen on an article, the Russian article, the block on a phone) are still to be seen once, before the deploy.
- 2026-12-18 · Before the next deploy, the uk and ru values of the Polylang strings `Published`, `Updated`, `Author` and `About the doctor` («Опубліковано», «Оновлено», «Автор», «Про лікаря»; ru «Опубликовано», «Обновлено», «Автор», «О враче») are entered in Polylang → Strings on dev and Kharkiv, and the articles' authors chosen or the publishing users' public names set — today the articles name «Selin Vladimir», «tymofii.s» and «Форкун Валерія».
- 2026-12-18 · The next Russian copy of an article with a staff member author, by `wp dovira translate` or through Claude, names that staff member's Russian card (item 8 of the same guide).
- 2026-12-17 · `seo` Sprint 1 Step 4 was closed while the local cards 302 and 1932 still held a space as their position: item 4 of `docs/features/seo/verification/sprint-1/step-4.md` (a position entered in both cards, shown above the name and given as the job title) is still to be seen once, before the deploy.
- 2026-12-17 · After the next deploy to `dovira.vet` and to `kyiv.dovira.vet` and one save in wp-admin on each, a staff member's page is a valid «Profile page» in Google's Rich Results Test (item 6 of the same guide); staff fill «Посада» on each published card, which holds a space locally, or search engines get no job title.
- 2026-12-17 · `seo` Sprint 1 Step 3 was closed while the local «Settings» held none of the new address fields and Yoast only the agent's sample name and logo: items 2–8 of `docs/features/seo/verification/sprint-1/step-3.md` (Contacts filled in both languages, the name and logo in Yoast, both home pages in validator.schema.org and Google's Rich Results Test, the contacts page as before) are still to be seen once, before the deploy.
- 2026-12-17 · The local Yoast settings hold the sample organisation name «Бренд» and the attachment 1833 as its logo, left by a trial run; `company_name`, `company_logo`, `company_logo_id` and `company_logo_meta` are emptied after the user's yes, or replaced by the real ones in item 4 of the same guide.
- 2026-12-17 · After the next deploy to `dovira.vet` and to `kyiv.dovira.vet`, each install's Contacts get the postal code, the photo and the hours of every address in both languages, Yoast the organisation's name and logo, and Polylang the Russian name, and both home pages of each are valid «Local businesses» in Google's Rich Results Test (item 9 of the same guide).
- 2026-12-17 · After the same deploy and one save in wp-admin on each install, the source of a service on `dovira.vet` and on `kyiv.dovira.vet` has `BreadcrumbList` once, with the names of the breadcrumbs on the page (item 8 of `docs/features/seo/verification/sprint-1/step-2.md`).
- 2026-12-17 · An article split by the «Page break» block would lose its own name from the breadcrumb list, because Yoast drops the last item there; no published page uses the block — an `/adhoc` if staff start to.
- 2026-12-17 · After the next deploy of `master` (dev, `dovira.vet`) and of `kyiv` (`kyiv.dovira.vet`), a page is saved once in wp-admin on each install — the kept copies are marked by the front-end build, which the home links did not change, so they would show the old links for up to a day — and the source of each home page has the logo and the city switcher with a closing slash (item 9 of `docs/features/seo/verification/sprint-1/step-1.md`; the Kyiv header cannot be seen locally).
- 2026-12-17 · A deploy that changes only PHP leaves the kept page copies of the older code in place for up to a day, against the rule that a copy made by an older version of the code is never shown — an `/adhoc` on `page-cache` if wanted.
- 2026-12-17 · The daily job of `seo` Sprint 4 writes a table no hook of `page-cache` watches, so it fires `dovira_content_changed` itself: its plan covers it.
- 2026-12-15 · The «Price page» column of a service's price list was seen only by the title ACF gives the local price pages 1823 and 1824 (without «- »), not in the editor: a service's row with a chosen price page shows the page's whole title in its closed field, on the Ukrainian and the Russian copy, its list offers only the copy's language, and after the next deploy the same on dev, `dovira.vet` and `kyiv.dovira.vet`.
- 2026-12-15 · `price-list` Sprint 3 was closed while `origin/dev` still stood at 72ba53e0: items 7–8 of `verification/sprint-3/step-1.md` (the owner's request through Claude on `dev.dovira.vet` — the Endoscopy price and the six Reproductology rows deleted after one preview, then a row moved to the top) and item 6 of `verification/sprint-3/step-2.md` («Тестовий рядок» added after the first row of «Ендоскопія» in both languages, found by the search, then deleted) are still to be seen once after a push to `dev`, its dump folder and its run of `docs/ops/price-list-production-checklist.md` A–H.
- 2026-12-15 · `price-list` Sprint 2 Step 3 was closed while `origin/dev` still stood at 72ba53e0: items 4–6 of `verification/sprint-2/step-3.md` (a price asked, changed and a service created through Claude on `dev.dovira.vet`) are still to be seen once after a push to `dev`, its dump folder and its run of `docs/ops/price-list-production-checklist.md`.
- 2026-12-15 · After the next deploy from `main` (a push to `dev`, the hand deploy of `master` to `dovira.vet`, and `kyiv` with `master` merged into it to `kyiv.dovira.vet`), each install is taken through `docs/ops/price-list-production-checklist.md` A–E and then F–H — the list, the write with its dump, the pages as before, the write once more, the clean-up with its dump and a second clean-up with nothing left — and its rows of tables E and H are filled; `master` now holds the code of both deploys the checklist names, so one deploy brings both.
- 2026-12-14 · The sending look was seen locally only with the sending state set by hand (the «Записатись» dialog, the vacancy page, the blood-donor form): a really sent form on each of the four Contact Form 7 places (text-form block, service page, vacancy page, «Записатись») and on the blood-donor form shows the ring on a faded button that cannot be pressed again until the answer, and on a phone a tapped `.button` does not stay coloured.
- 2026-12-11 · After the next deploy of `master` (dev, `dovira.vet`) and of `kyiv` (`kyiv.dovira.vet`), each install is taken through `docs/ops/page-cache-production-checklist.md` A–C — no other page cache, Polylang's browser detection off, «Dovira SEO» noted, `WP_CACHE` and the drop-in set — and a page opened twice ends with «копія від …» and a changed price is on it at the next visit; its row of table E is filled.
- 2026-12-10 · The staff search in the page's language was not seen with a Russian staff card — the local database has none: on an install with Russian copies, `?s=должн` and the header suggestions list «Должніков Юрій Юрійович» once on a Ukrainian page and «Должников Юрий Юрьевич» once on a Russian page.
- 2026-12-08 · After the next deploy of `master` and of `kyiv`, on `dovira.vet` and `kyiv.dovira.vet` the breadcrumbs of a Russian service, sub-service, vacancy and article lead to `/ru/uslugi/`, `/ru/vakansii/` and `/ru/blog/`, and a team member's page shows no «Команда» link.
- 2026-12-07 · After the next deploy of `master` and of `kyiv`, `dovira/v1/telegram/send-test-message` and `reset-telegram-log` answer 401 `rest_forbidden` to a signed-out request on `dovira.vet` and `kyiv.dovira.vet`.
- 2026-12-07 · After the next deploy of `master` and of `kyiv`, on `dovira.vet` and `kyiv.dovira.vet`: a signed-out request for an application's or a questionnaire's address answers an empty 302 to the home page, `/wp-json/wp/v2/questionary` answers 404, `/wp-sitemap.xml` names no `application` or `questionary` sitemap and `wp-sitemap-posts-application-1.xml` answers 404 (no permalink flush is needed; Settings → Permalinks → Save once if it still answers), and the blood-donor and vacancy forms still save a record and send the Telegram message.
- 2026-12-07 · The staff print views were not opened in a browser after the record guard: «View» on an application and on a questionnaire as an administrator and as a support user, and the same address sending an editor home, are still to be seen once, before the deploy.
- 2026-12-07 · An applicant's CV file stays reachable at its upload address by anyone who knows it; closing it needs a server rule — a separate task if wanted.
- 2026-12-07 · `dovira_redirect_to_lowercase_url()` sends the whole page in the body of its 301, as the record pages did — an `/adhoc` if wanted.
- 2026-12-07 · The vacancy application's Telegram message links to the list on `dev.dovira.vet` and the questionnaire's to the list on `dovira.vet`, on both installs — an `/adhoc` if wanted.
- 2026-12-04 · After the next deploy of `kyiv`, every wp-admin screen and the login screen of `kyiv.dovira.vet` show the blue «Київ» strip at the bottom (locally only the Kharkiv strip can be seen; the Kyiv one is proven by `AdminStripTest`).
- 2026-12-02 · Before the deploy, each install's contact forms 6 and 1692 carry the `pet-type` radio («Кіт|cat» «Собака|dog» «Хтось інший|other», ru «Кошка|cat» «Собака|dog» «Кто-то другой|other»); the local form 6 still asks for an e-mail.
- 2026-12-02 · Search-stats 3.3 was closed while this computer showed no trace of a *Preview* after the guide was written: items 1–3 of `verification/sprint-3/step-3.md` (the weekly block in *Preview* with today as the weekly day, and its absence on another day) are still to be seen once, before the deploy.
- 2026-12-02 · After the deploy, the first Monday report of each install ends with «🕳 Шукали й не знайшли за тиждень» in Telegram, or has no such block when every header search of the week found something.
- 2026-12-02 · Search-stats 3.2 was closed while the local `wp_dovira_search_clicks` held no row after the build's own seven: items 2–5 of `verification/sprint-3/step-2.md` (the clicks of the results page, the suggestions, the filters and the quick-link card) are still to be seen once, before the deploy.
- 2026-12-01 · Search-stats 3.1 was closed while the local table held no row after the build's own: items 2.5, 2.6, 6 and 7 of `verification/sprint-3/step-1.md` (another browser tab, the report's *Preview*) are still to be seen once, before the deploy.
- 2026-12-01 · After the next deploy to an install whose price lists have two city tabs, a filter query of a price list is recorded with the number of rows of the open tab; and a suggestion chosen in Safari gives one row.
- 2026-12-01 · Before the next deploy, the uk and ru values of the Polylang strings `Nothing found`, `Try another word or call us: …` and `Popular services` («Нічого не знайшли», «Спробуйте інше слово або зателефонуйте — адміністратор підкаже ціну й запише на прийом.», «Найпопулярніші послуги») are entered in Polylang → Strings on dev, Kharkiv and Kyiv.
- 2026-12-01 · Site-search 6.3 was closed while the local database held no chosen popular service and no new request: items 2, 3.2–3.3, 4.2–4.3 and 5 of `verification/sprint-6/step-3.md` (the list saved with «Оновити», a really sent form) are still to be seen once, before the deploy.
- 2026-12-01 · After the deploy of site-search, staff fill each install's synonym dictionary, quick links and popular services in the Ukrainian «Settings» → «Search».
- 2026-12-01 · Site-search 6.2 was closed while the local statistics held no search after the build's own: item 3.2 of `verification/sprint-6/step-2.md` (a service tile pressed) is still to be seen once, before the deploy.
- 2026-12-01 · Before the next deploy, the uk and ru values of `Services found in`, `Pages found` and `News found` take the mockups' wording («Послуги», «Сторінки», «Статті блогу») in Polylang → Strings on dev, Kharkiv and Kyiv, if the owner wants it.
- 2026-12-01 · Before the next deploy, the uk and ru values of the Polylang strings `Quick link` and `Go to page` («Швидкий перехід», «Перейти») are entered in Polylang → Strings on dev, Kharkiv and Kyiv.
- 2026-12-01 · Site-search 6.1 was closed while the local options held no `search_quick_links`: items 2–6 and 8 of `verification/sprint-6/step-1.md` (an entry saved with «Оновити» in wp-admin and its card) are still to be seen once, before the deploy.
- 2026-12-01 · Before the next deploy, the uk and ru values of the Polylang string `This service has nothing for “%s”. Found in other services:` are entered in Polylang → Strings on dev, Kharkiv and Kyiv, with `%s` kept.
- 2026-12-01 · Item 8 of `verification/sprint-4/step-3.md`: after the next deploy to an install whose price lists have two city tabs, a suggested row of the service already open opens the tab of this site's city.
- 2026-12-01 · Item 9.3 of `verification/sprint-4/step-3.md`: after the next deploy of both cities, a row suggested on a `dovira.vet` blog page with the answer «Київ» opens `kyiv.dovira.vet` with no row marked.
- 2026-12-01 · Site-search 3.3 was closed while `origin/dev` still stood at 72ba53e0 (2026-11-05): items 1–6 of `verification/sprint-3/step-3.md` (the connector's price-page tools called from claude.ai on `dev.dovira.vet`) are still to be seen once after a push to `dev`, before the production deploy; `dev`'s `wp-config.php` needs the dump folder and the Telegram constants first.
- 2026-12-01 · Item 7 of `verification/sprint-3/step-3.md`: the next `wp dovira translate` of a service with named rows gives Russian rows that name the Russian pages.
- 2026-12-01 · Site-search 3.1 and 3.2 were closed while the local database held no Russian price page (post 1791 has no `ru` copy, the Russian service 1646 is unchanged since June): item 5 of `verification/sprint-3/step-1.md` and item 3 of `step-2.md` are still to be seen once, before the deploy.
- 2026-12-01 · Items 2.2–2.3 and 4 of `verification/sprint-3/step-2.md` (a second row found by the page's title, no link to a draft) left no trace in the local database — posts 60 and 1791 were not saved after 3.1 — and are still to be seen once, before the deploy.
- 2026-12-01 · Items 4, 5 and 6 of `verification/sprint-2/step-2.md` (a really sent form with its row, no button without a form, the dialog's texts) left no trace in the local database and are still to be seen once, before the deploy; item 1 is done — `booking_form` holds 6 and 1692.
- 2026-12-01 · The same holds for item 2 of `verification/sprint-2/step-1.md`: the local database has no conversation sent from the ordinary contact form since 2026-08-18.
- 2026-12-01 · Before the next deploy, the uk and ru values of the Polylang strings `Booking an appointment`, `Thank you!`, `Your request has been received. …` and `Book an appointment` are entered in Polylang → Strings on dev, Kharkiv and Kyiv.
- 2026-12-01 · After the deploy, a request sent through «Записатись» on an install with the bot's key gives a Telegram message with the line «Запис на: …».
- 2026-12-01 · Before «Записатись» is deployed to an install, its «Settings» → «Booking» names the form in both languages (dev, Kharkiv, Kyiv); until then that install shows no button.
- 2026-12-01 · After the next deploy, a contact form sent on an install with the bot's key gives the Telegram message as before, without a line «Запис на:» (no key on the development machine).
- 2026-12-01 · Before the next deploy, the uk and ru values of the Polylang string `Prices` («Ціни», «Цены») are entered in Polylang → Strings on dev, Kharkiv and Kyiv.
- 2026-12-01 · The 12 price settings that differ between the Ukrainian and the Russian copies in the local data: the search shows the Ukrainian row's price on Russian pages, `single-service.php` the Russian row's own — the data is aligned in wp-admin, or the template changed by an `/adhoc`.
- 2026-12-01 · Before the next deploy, the uk and ru values of the Polylang strings `Suggestions`, `Service pages`, `All results`, `by phone` and `Nothing found. Call us and we will help` are entered in Polylang → Strings on dev, Kharkiv and Kyiv.
- 2026-11-12 · Before the next deploy, the uk and ru values of the ~60 Polylang strings keyed in English are filled in Polylang → Strings on dev, Kharkiv and Kyiv — until then both languages show the English keys.
- 2026-11-12 · Hardcoded strings remain on the staff print pages (`single-questionary.php`, `single-application.php`, the simple header), in the Telegram texts and in the legacy LMS templates — an `/adhoc` if wanted.
- 2026-11-12 · `QuestionaryController` still holds `dovira.vet` URL literals, and `TelegramController::send_test_message()` sends a forgotten personal message — an `/adhoc` if wanted.
- 2026-11-05 · The content-mcp hand-over values were never reported (the `curl` codes, the dump footers for `docs/ops/content-mcp-production-checklist.md` → B, Kyiv's term id and webroot path).
- 2026-11-05 · One more hand deploy of `master` and `kyiv` brings content-mcp's final instructions and tool order to production.
- 2026-11-05 · Local `master` is not pushed to `origin/main`.
- 2026-11-05 · A pasted image cannot be uploaded from claude.ai because the model cannot pass its bytes; images go by URL.
- 2026-11-05 · `_to_delete/content-mcp-dump-spike.php` can be removed (`/adhoc`).
- 2026-11-04 · Every install needs Polylang ≥ 3.9 before the language-switcher change is deployed to it.
- 2026-10-20 · The vacancy notification links to `dev.dovira.vet` and the blood-donor one to `dovira.vet`, unlike the conversation one, which links to its own install.
- 2026-10-20 · Before each hand deploy, the install's `wp-config.php` defines `DOVIRA_TELEGRAM_BOT_TOKEN`, `DOVIRA_TELEGRAM_JOIN_PASSWORD`, `DOVIRA_TELEGRAM_CHAT_ID` and `DOVIRA_TELEGRAM_THREAD_ID`; then the token is rotated in BotFather and a new join password chosen, because the old ones are in the git history.
- 2026-10-20 · After the hand deploy of plugin 0.4.1 to `dovira.vet`, the settings screen is saved once with thread id `172` and *Check Telegram* confirms the message lands in the thread.
- 2026-09-24 · After the next hand deploy and the merge into `kyiv`, the Kyiv side of city-popup is checked (from a `dovira.vet` article «Київ» → `kyiv.dovira.vet/services/`; the Kyiv switcher saves `kharkiv`; `kyiv.dovira.vet/services/no-such-service/?city-popup=1` → the Kyiv list) and the ru strings of the dialog are typed on each production.

## Entries

## 2026-12-18 — [seo] Sprint 3 Step 2 — The block «Відгуки» and the reviews page
- **Changed:** The block `acf/reviews` in `inc/features/seo/blocks/reviews/`, registered by the feature's `bootstrap.php` and on `dovira_allowed_block_types()`, prints through `ReviewsBlock` each address's rating, number and Google buttons, one page of the reviews newest first with the address where the city has several, and plain links to the other pages; `ReviewsPage` gives a page of the list and none past the last, which `pre_handle_404` turns into a 404 on a page carrying the block, and `wpseo_canonical` gives a paged address its own canonical. Six Polylang strings and `source/styles/features/seo/reviews.css` in the rebuilt bundle.
- **Decisions:** —
- **Shared code:** `dovira_allowed_block_types()` in `inc/template-functions.php`, `inc/utils/polylang-string-translations.php`, `source/styles/app.css` and the built `assets/` — consumers `core`, `content-mcp`, every theme feature through the bundle.
- **Opened / closed:** opened the guide's local items not seen here and the reviews pages on both live installs. Sprint 3 complete — seo/sprint-3-reviews-page merged into main.

## 2026-12-18 — [seo] Sprint 3 Step 1 — Staff enter an address's rating and reviews
- **Changed:** A `contacts_cities` row has `google_rating`, `google_reviews_count`, `google_reviews_url`, `google_review_form_url` and the list `reviews` (`author`, `rating`, `date`, `text`, `reply`), kept in the Ukrainian options and hidden on the Russian «Settings» by `site-search`'s `Settings::only_in_source()`. `seo`'s `Reviews` gives this install's city's addresses with their figures and its reviews newest first from the Ukrainian rows, each address named from the rows of the page's language. `PlainText` turns every `<br>` into a space.
- **Decisions:** —
- **Shared code:** `inc/acf/fields/option-page-settings.php` — consumers `core`, `site-search`, `seo`.
- **Opened / closed:** opened the guide's local items not seen here.

## 2026-12-18 — [seo] Sprint 2 Step 3 — The price of a price page in a Yoast title
- **Changed:** `seo`'s `PricePhrase` gives a price page's price phrase as the page shows it — the amount of `site-search`'s `PricePage::priced()` with the Polylang words `UAH` and, for several rows, `from`, in the page's language — and nothing for a page without a price or of another template; `bootstrap.php` registers it with Yoast as the variable `%%dovira_price%%` on `wpseo_register_extra_replacements`, offered in Yoast's title and description editors.
- **Decisions:** —
- **Shared code:** none
- **Opened / closed:** opened the guide's local items not seen here and the variable in the live price pages' titles. Sprint 2 complete — seo/sprint-2-article-and-price merged into main.

## 2026-12-18 — [seo] Sprint 2 Step 2 — An article's markup names its author and publisher
- **Changed:** `seo`'s `ArticleMarkup` turns Yoast's `Article` piece of an article into the article's own — a staff member author as the person of their page by `StaffMember::identifier()`, a typed author a person with name and job title, the publishing user as Yoast gives it, the organisation of «Site representation» always the publisher — and drops `dateModified` from it and from the `WebPage` piece when the article shows no update; Yoast's person of the publishing user is left out when the article names another author. `ArticleAuthor` carries which kind of author it turned out to be.
- **Decisions:** —
- **Shared code:** none
- **Opened / closed:** opened the guide's local items not seen here and the live article in Google's test.

## 2026-12-18 — [seo] Sprint 2 Step 1 — An article shows its author and dates
- **Changed:** `post` has the author's fields of `seo`'s `ArticleAuthorFields` (kind, staff member, typed name, position, photo); `ArticleAuthor` gives an article's author, the publishing user when the choice names nobody, with a page only for a published staff card, and `ArticleDates` the update shown only on another day. `single.php` prints the dates above the heading and `template-parts/article-author.php` the author block at the end, with four new Polylang strings and `source/styles/features/seo/article-author.css` in the rebuilt bundle. `PostCopier`, `MetaExtractor`, `TranslateCommand`, `ExportTranslationsCommand` and `content-mcp`'s `Translator` give an article's copy the Russian card of its staff member, or none with a warning, and the translated typed name and position.
- **Decisions:** —
- **Shared code:** `single.php`, `inc/utils/polylang-string-translations.php`, `source/styles/app.css` and the built `assets/`, the translate commands and `content-mcp`'s `Translator` — consumers `core`, `content-mcp`, `price-list`, every theme feature through the bundle.
- **Opened / closed:** opened the guide's local items, the strings and authors before the deploy, and the next Russian copy of an article. Closed the connector's copy carrying the Ukrainian card of an article's staff member.

## 2026-12-17 — [seo] Sprint 1 Step 4 — A staff member's page describes the person
- **Changed:** `seo`'s `StaffMember` gives a staff member's page address, person identifier (`{page address}#person`) and description from the card alone — name, photo, position, the card's title as description, social links, and the clinic under the identifier of Yoast's organisation — with what is empty, a position of spaces included, left out. `StaffMemberPiece` puts the person into Yoast's graph on their page, and `ProfilePage` turns Yoast's `WebPage` piece there into a `ProfilePage` about that person.
- **Decisions:** —
- **Shared code:** none
- **Opened / closed:** opened the job title seen once locally, and the staff pages in Google's test with the positions filled on the live sites. Sprint 1 complete — seo/sprint-1-links-and-markup merged into main.

## 2026-12-17 — [seo] Sprint 1 Step 3 — The clinic and its addresses in the home page's markup
- **Changed:** A `contacts_cities` row has a postal code, a photo, a round-the-clock tick, opening days and an opening and a closing time, read only by the structured data. `seo`'s `Clinic` describes the clinic as `VeterinaryCare` and `LocalBusiness` at once from this city's rows (`SiteCity`), Yoast's organisation name and logo: one address stands for the clinic itself, several are departments with the clinic at the first; `OpeningHours` gives the hours, and `ClinicPiece` puts the description into Yoast's graph on the home page of each language. `dovira_add_micro_markup()` and the Polylang string `Branch` are gone, so the theme prints no markup script of its own; `PlainText` cleans every name and text of the markup.
- **Decisions:** —
- **Shared code:** `inc/acf/fields/option-page-settings.php`, `inc/template-functions.php` and `inc/utils/polylang-string-translations.php` — consumers `core`, `site-search`.
- **Opened / closed:** opened the guide's local items not seen here, the sample name and logo in the local Yoast settings, and the filling of both live installs with Google's test.

## 2026-12-17 — [seo] Sprint 1 Step 2 — One breadcrumb trail for the page and the markup
- **Changed:** `seo`'s `Trail::of_page()` gives the breadcrumb trail of the open page — services with their parents, price pages, staff, articles, vacancies, every ordinary page, the search results and the home page — as plain names with addresses; the new template part `template-parts/breadcrumbs.php` prints the row from it in all eight templates, and `Breadcrumbs` gives Yoast's breadcrumb piece the same trail through `wpseo_breadcrumb_links`, whole on a paged address too. The `BreadcrumbList` branch of `dovira_add_micro_markup()` is gone, and the lists of articles by category and by year print no breadcrumbs.
- **Decisions:** —
- **Shared code:** `index.php`, `search.php`, `single.php`, `single-employee.php`, `single-service.php`, `single-vacancy.php`, `templates/sub-service.php`, `templates/price-page.php` and `inc/template-functions.php` — consumers `core`, `site-search`, `search-stats`.
- **Opened / closed:** closed the ordinary pages' breadcrumbs; opened the breadcrumb list seen on the live sites after the next deploy, and the breadcrumb list of an article split by «Page break».

## 2026-12-17 — [seo] Sprint 1 Step 1 — Delta-audit, the feature's skeleton and home links with a slash
- **Changed:** The theme feature `seo` exists (`inc/features/seo/`, namespace `dovira\Seo`, tests in `tests/Unit/Seo/`), and its `HomeLink::url()` gives the home address of the current language with a closing slash; the logo links of both headers and the footer, the «Home» item of the breadcrumbs in all eight templates that have them and the button of `404.php` print it, and the city switcher's links to the other city's home page got the slash. The delta-audit found no conflict with the other features; `TECH-STACK.md` names Yoast SEO 29, and the feature's Fit drops the hero block and names `content-mcp`'s `Translator`.
- **Decisions:** —
- **Shared code:** `functions.php`, `template-parts/header/site-header.php`, `site-header-simple.php`, `template-parts/footer/site-footer.php`, `404.php` and the eight templates with breadcrumbs — consumers `core`, `site-search`, `search-stats`, `city-popup`.
- **Opened / closed:** opened the home links seen on the live sites after the next deploy, the kept copies after a PHP-only deploy, and what the plans of `seo` Sprint 1 Step 2, Sprint 2 Step 1 and Sprint 4 have to cover beyond their text.

## 2026-12-15 — [adhoc] [site-search] A price row's «Price page» shows the chosen page's title
- **Changed:** `PricePageFields::choice_title()` on `acf/fields/post_object/result/name=price_page` drops the «- » ACF puts before a child service's title, in the chosen value and the list alike; the `prices` row's columns get widths 30 / 35 / 10 / 25 (title, description, price, price page) instead of 11 for the price page and the rest shared evenly. Stored values and every reader are unchanged.
- **Decisions:** —
- **Shared code:** `inc/acf/fields/post-type-service.php` (`core`) — only the sub-fields' `wrapper.width`; consumers `site-search`, `price-list`, `content-mcp`, `page-cache`.
- **Opened / closed:** opened the «Price page» column seen in the editor and after the next deploy.

## 2026-12-15 — [price-list] Sprint 3 Step 2 — Adding rows, and the connector's instructions
- **Changed:** `change-price-rows` takes the action `add` (`position` in the list before the call, `title`, `description`, `price` or none, `price_page` or none, `title_ru`, `description_ru`): `PriceRowActions` writes the row at that position in the Ukrainian copy and in its Russian copy with the Russian texts, the same price and the price page's Russian copy, refuses an add without the Russian title (or description, when the Ukrainian one has one) where the copies are paired, and writes the Ukrainian row alone with a warning for a service without a Russian copy or whose copies differ; an add on a Russian copy is refused. `Server::INSTRUCTIONS` and the descriptions of `change-price-rows`, `find-price-rows` and `get-post` tell the agent to find the rows first, to send every row change of one request in one call with positions as the lists stand before it, and to give a new row's Russian texts.
- **Decisions:** —
- **Shared code:** `content-mcp`'s `PriceRowActions`, `ChangePriceRows`, `Server::INSTRUCTIONS` and the descriptions of `find-price-rows` and `get-post` — consumers `content-mcp`, `site-search`, `price-list`.
- **Opened / closed:** closed adding price rows through the connector. Sprint 3 complete — price-list/sprint-3-connector-price-rows merged into main.

## 2026-12-15 — [price-list] Sprint 3 Step 1 — One tool that changes, deletes and moves rows
- **Changed:** `dovira/change-price-rows` (`content-mcp`'s `ChangePriceRows`) replaces `dovira/update-price-row` in `Catalogue::TOOLS` and `Abilities`: a list of actions `{service_id, row_index, action: change|delete|move, title?, description?, price?, price_page?, to?}` over one service or several, planned by `PriceRowActions` with every position meaning the lists before the call, shown as one diff and written after one confirmation as each touched copy's whole repeater. A delete or a move follows into the Russian copy of as many rows, a price and a price page follow as before, a text changes the copy named; a missing row, two actions in conflict, and a price, page, delete or move on a Russian copy refuse the whole call. `PriceRows` lost `update()` and `mirror()`; every text that named the old tool (`Server::INSTRUCTIONS`, `update-post`'s refusal of `prices`, the descriptions of `find-price-rows`, `update-post` and the price page, `Translator`'s refusal) names the new one.
- **Decisions:** 2026-12-15 — [price-list] Through the connector a price row is deleted or moved only in the Ukrainian copy
- **Shared code:** `content-mcp`'s `PriceRows`, `Catalogue`, `Abilities`, `Server::INSTRUCTIONS` and the write tools' texts — consumers `content-mcp`, `site-search`, `price-list`.
- **Opened / closed:** closed deleting and moving price rows through the connector.

## 2026-12-15 — [price-list] Sprint 2 Step 5 — The clean-up of the old stored values
- **Changed:** `wp dovira prices-migrate --clean-up` (`price-list`'s `CleanUp`): refused while a service still has a row to migrate; with no old value stored it takes no dump and changes nothing; otherwise it takes a dump through `content-mcp`'s `Dump` (none — nothing deleted) and deletes every stored `prices_{i}_city_prices…`, `prices_{i}_cities`, `prices_{i}_is_price_general` and `prices_{i}_linked_page` value with its `_` key row from every service copy in every status and language, leaving the row's title, description, price and price page. `docs/ops/price-list-production-checklist.md` gains F–H: the write once more after the second deploy, the clean-up and its table.
- **Decisions:** —
- **Shared code:** none — `content-mcp`'s `Dump` is used, not changed.
- **Opened / closed:** closed the old stored values of the removed price-row fields on this computer (15 600 values from 68 service copies). Sprint 2 complete — price-list/sprint-2-one-price-code merged into main.

## 2026-12-15 — [price-list] Sprint 2 Step 4 — The translate commands, and the old fields leave the admin
- **Changed:** `inc/acf/fields/post-type-service.php` lost `city_prices`, `linked_page`, `cities` and `is_price_general` with the city-term query and `price`'s condition, and `image` previews at thumbnail size. `price-list`'s `LegacyFields` gives those sub-fields back under their old keys for `prices-migrate`'s own run (`Migration::plan()` / `write()` register and unregister it), a missing city tick reading as this install's city. `PostCopier` (all `wp dovira translate*` commands) skips the old rows' meta and `pm:` paths. `DATA-MODEL.md` → `service` names the row's four fields and the old stored values.
- **Decisions:** 2026-12-15 — [price-list] A price row stored without the old city values is taken by the migration as already migrated
- **Shared code:** `inc/acf/fields/post-type-service.php` and `inc/cli/PostCopier.php` (`core`) — consumers `site-search`, `content-mcp`, `page-cache`.
- **Opened / closed:** closed the migration's handling of rows without the old stored values.

## 2026-12-15 — [price-list] Sprint 2 Step 3 — The connector reads and writes the plain row
- **Changed:** `content-mcp` reads a `prices` row as `{title, description, price, price_page}` with `price` by `price-list`'s `RowPrice` (`PostReader`, `PriceRows::find()` without `per_city`, `Schema` hiding every other sub-field); `update-price-row` writes `price`, the Ukrainian price still following into the Russian row of the same position; `create-post` stores rows `{title, description, price, price_page?}` as given, refusing any other field and checking the price page through `PriceRows::price_page()`, now public; `create-translation` copies the source's rows with its prices. `CityPrice` and its test are gone, the tools' descriptions (`find-price-rows`, `update-price-row`, `create-post`, `get-post`) no longer speak of a city's price or a linked page, and `MigratedRowsTest` compares with `RowPrice`.
- **Decisions:** —
- **Shared code:** `content-mcp`'s readers, writers, tool descriptions and bootstrap — consumers `site-search` (its price-page tools), `page-cache` (drops the copies after each write).
- **Opened / closed:** opened the migration's handling of rows without the old stored values, before Step 4, and the Claude checks on `dev.dovira.vet` after a push.

## 2026-12-15 — [price-list] Sprint 2 Step 2 — The search and the price page
- **Changed:** `site-search`'s `PriceRow` carries the row's one price (`price-list`'s `RowPrice` of the Ukrainian row of the same position, or the copy's own when unpaired) and no linked page or stored row; `offered_in()` is gone, so `PriceSearch::among()` (no city parameter) and `PricePage::among()` keep every row of a published service; `SiteCity::shown()` takes the row's price; `site-search`'s bootstrap loads `RowPrice` instead of `content-mcp`'s `CityPrice`; `search.php` lost the linked page's «More». The kept lists are named `dovira_price_rows_v2_{lang}_{generation}`, so a list of the older row shape is never read. `price-row.js` / `price-row-logic.js` open a found row in the one list, clearing the filter, with no tab.
- **Decisions:** —
- **Shared code:** `site-search` (`PriceRow`, `PriceRows` with `page-cache`'s kept list, `SiteCity`, `PriceSearch`, `PricePage`, `Suggestions`, `bootstrap.php`, `price-row.js`, `price-row-logic.js`) and `core`'s `search.php` — consumers `site-search`, `page-cache`, `search-stats`.
- **Opened / closed:** closed the dead city-tab click of `price-row.js`.

## 2026-12-15 — [price-list] Sprint 2 Step 1 — The row's one price and the service page
- **Changed:** `price-list`'s `RowPrice` (loaded by its `bootstrap.php`) is the price a row shows: its `price` when a number above zero, otherwise none. `single-service.php` prints one `.service__price-list` (kept `--active`) of every row in the repeater's order, priced by `RowPrice` or showing `SiteCity::phone()`, with its price-page link, «Записатись», filter text and address, and no city tab, no linked-page «More» and no loader; `PriceRowAddress::id()` takes only the row's place; `init-service-price-lists.js` starts the filter without tabs and counts the rows it left in the one list; `service.css` lost the tab rules; `assets/` rebuilt. The field group is untouched. The re-planned `SPRINT-2.md` came in with this branch.
- **Decisions:** 2026-12-15 — [price-list] A price row's old fields leave the field group only after their last reader, and the migration command carries their definitions
- **Shared code:** `single-service.php`, `init-service-price-lists.js`, `service.css` (`core`) — consumers `site-search` (row addresses, filter text, «Записатись», price-page link, the found-row arrival) and `search-stats` (the filter count, the opened-row attributes); `site-search`'s `PriceRowAddress::id()` — no other caller.
- **Opened / closed:** opened the dead city-tab click of `price-row.js`; closed the re-planning of Sprint 2's step order.

## 2026-12-15 — [price-list] Sprint 1 Step 3 — The write
- **Changed:** `wp dovira prices-migrate` without `--dry-run` now prints the list, takes a dump through `content-mcp`'s `Dump::ensure( '' )` (nothing written when it throws), stores each changed copy's whole `prices` repeater by its field key with `update_field()` — kept rows `is_price_general` on, their one price, ticked for this install's city alone, `title`, `description`, `price_page`, `linked_page` and the city columns as stored, the rows not shown deleted (`MigratedRows`) — and fires `dovira_content_changed` once; a run with nothing left to change takes no dump and says so. `docs/ops/price-list-production-checklist.md` takes dev, Kharkiv and Kyiv through the runs after the deploy that brings the command; the runs after the second deploy belong to Sprint 2 Step 4.
- **Decisions:** —
- **Shared code:** none — `content-mcp`'s `Dump` (now named in its Fit → Exposes) and `page-cache`'s `dovira_content_changed` are used unchanged.
- **Opened / closed:** opened the per-install run of `docs/ops/price-list-production-checklist.md` after the next deploy; closed the check of the services list's «Послуг: N» at this step (53 → 48 on «Репродуктологія та допомога новонародженим», the rows its page shows).

Sprint 1 complete — price-list/sprint-1-one-price-rows merged into main.

## 2026-12-15 — [price-list] Sprint 1 Step 2 — The list of what the migration changes
- **Changed:** `price-list` gained `StoredRow` (whether a stored row is shown on this install and the price it shows today), `ServicePlan` (each copy's kept rows with their one price, deleted rows and lost «Linked page» links; a Russian copy with as many rows follows the Ukrainian rows, otherwise each copy by its own values and the service reported) and `Migration` (every `service` with rows in every status, the trash included, with its Russian copy; refused without this install's `service-city` term). The command `wp dovira prices-migrate --dry-run` (`MigrateCommand`) prints the list and its totals and writes nothing, and without the flag it stops; locally it lists 34 services, 1380 rows kept, 52 deleted, 2 links lost and no unpaired service.
- **Decisions:** —
- **Shared code:** `inc/cli.php` — one `require_once` and one `add_command`; consumer `core` (the `wp dovira translate*` commands).
- **Opened / closed:** —

## 2026-12-15 — [price-list] Sprint 1 Step 1 — Delta-audit and the feature's skeleton
- **Changed:** `inc/features/price-list/bootstrap.php` (no hook yet) is required from `functions.php`, and `tests/Unit/PriceList/` exists. The audit listed every reader of a price row's `is_price_general`, `city_prices`, `cities` and `linked_page` per Sprint 2 step in the step's verification guide, found no conflict with `page-cache`, `search-stats`, `city-popup` or `content-mcp` (its `Dump` is loaded only with the Abilities API and the MCP adapter, so the migration requires it itself), and `FEATURE.md` → Fit → Depends on gained `service.css`, `price-row.js`, `price-row-logic.js`, `site-search`'s `bootstrap.php` and `CreatePost`.
- **Decisions:** —
- **Shared code:** `functions.php` — one `require_once` line; consumers `search-stats`, `city-popup`, `content-mcp`, `site-search`, `page-cache`.
- **Opened / closed:** opened the re-planning of Sprint 2's step order and the check of the services list's counter at Sprint 1 Step 3; closed «The local `wp-config.php` sets `DOVIRA_MCP_DUMP_DIR` to dev's path, so connector writes fail in DDEV» — the local `wp-config.php` no longer defines it.

## 2026-12-14 — [adhoc] [core] Sending state for every form, no hover on touch screens
- **Changed:** `source/styles/components/button.css` gives a submit `.button` in a form Contact Form 7 marks `submitting`, and the disabled blood-donor submit button, one sending look: a spinning ring after the label in the text colour (the `rotation` keyframes of `loader.css`), the `:disabled` opacity, `pointer-events: none`. Every `.button` variant's hover now applies only inside `@media (hover: hover)`, and the red variants got the `:not(:disabled)` guard. `contact-form7.css` hides `.wpcf7-spinner`. The blood-donor script and every form pipeline are unchanged; `assets/` rebuilt. No test: a look only (TESTING → Layers, Core rule 7).
- **Decisions:** —
- **Shared code:** `source/styles/components/button.css` — the `.button` of `site-search` (booking dialog, suggestions, quick link, service tile, empty results) and `city-popup` (its dialog) now hovers only on devices that can hover; `contact-form7.css` — the booking dialog's form loses Contact Form 7's spinner.
- **Opened / closed:** opened the check of a really sent form on each place and of no stuck hover on a phone.

## 2026-12-11 — [page-cache] Sprint 2 Step 2 — The installs' set-up checklist
- **Changed:** No code. `docs/ops/page-cache-production-checklist.md` takes an install through the checks before switching on (no other page cache, Polylang's browser detection, «Dovira SEO», a writable `wp-content`), the drop-in and `WP_CACHE`, the checks of a copy, a signed-in person, the search and a change, and switching off; `ARCHITECTURE.md` → Environments & deploy points to it.
- **Decisions:** —
- **Shared code:** none
- **Opened / closed:** opened the per-install run of the checklist after the next deploys; closed the per-install check of Polylang's browser detection and «Dovira SEO» (now items A2–A3 of the checklist).

Sprint 2 complete — page-cache/sprint-2-search-list-set-up merged into main.

## 2026-12-11 — [page-cache] Sprint 2 Step 1 — The kept list of price rows
- **Changed:** `site-search`'s `PriceRows::all()` answers from a transient per language (a day at most, named with the generation in the option `dovira_price_rows_generation`), read and kept when absent; `PriceRows::forget()` drops both lists and starts a new generation, and `page-cache`'s bootstrap calls it on `dovira_content_changed`. The suggestions and the results page answer byte for byte as before.
- **Decisions:** —
- **Shared code:** `inc/features/site-search/PriceRows.php` and the site-search tests that read the rows — `site-search` (suggestions, results page, price pages), `page-cache`.
- **Opened / closed:** —

## 2026-12-11 — [page-cache] Sprint 1 Step 4 — Any change drops the copies
- **Changed:** New `inc/features/page-cache/Changes.php` marks a change on WordPress's own hooks (published posts and their meta, terms, attachments but a form record's file, Polylang strings, «Settings» and the site/theme/Polylang/Yoast options a page prints, menus, Simple Custom Post Order incl. its reset, Enable Media Replace, Contact Form 7, users, themes and plugins) and fires `dovira_content_changed` once on `shutdown` (`PHP_INT_MAX`), which drops every copy via `Store::drop_all()` with a new generation, so a page built across the drop is not kept; the connector and the `wp dovira` commands are covered by those hooks with no change to their code. `TECH-STACK.md` holds the rule for new ways to change content.
- **Decisions:** —
- **Shared code:** none
- **Opened / closed:** closed Step 4's additional ways of change.

Sprint 1 complete — page-cache/sprint-1-page-copies merged into main.

## 2026-12-11 — [page-cache] Sprint 1 Step 3 — A copy answers before WordPress loads
- **Changed:** `inc/features/page-cache/serve.php` with `Answer` answers a good copy (this build's mark, not past its moment, keyed by the shared `Rule::request_key()` with the ignored query names the capture keeps in `ignored.json` beside the copies) before WordPress loads, else WordPress builds and the capture keeps it anew; the local install has `WP_CACHE` and `wp-content/advanced-cache.php` (both outside git, the drop-in's text in `serve.php`'s docblock; `ARCHITECTURE.md` → Environments & deploy → Local).
- **Decisions:** —
- **Shared code:** none
- **Opened / closed:** —

## 2026-12-11 — [page-cache] Sprint 1 Step 2 — Which page has a copy, and keeping it
- **Changed:** New theme feature `inc/features/page-cache/` (Rule, Store, Capture, bootstrap): every built public page a signed-out `GET` receives — status 200, HTML, not a search, no own cookie, query only of ignored names, the site's own host — is kept as one whole file under `wp-content/cache/dovira-pages/` with its headers (no `Set-Cookie`), the build mark and its end moment, ending with the `копія від` comment; nothing answers a copy yet. The blood-donor block prints no REST nonce any more.
- **Decisions:** The blood-donor form sends no REST nonce, so its page has a day-long copy like every other
- **Shared code:** `functions.php` (one registration block) — `core`, `search-stats`, `city-popup`, `content-mcp`, `site-search`; the blood-donor block `inc/acf/blocks/questionary/template.php` — `core`.
- **Opened / closed:** closed the blood-donor nonce choice before Step 2.

## 2026-12-11 — [page-cache] Sprint 1 Step 1 — Delta-audit of the pages and of the ways content changes
- **Changed:** No code. The audit of the public pages (what differs by visitor, cookie or moment) and of every way content changes with its hook is in page-cache's step-1 verification guide; `FEATURE.md` → Fit → Depends on now names `dovira-seo`'s buffers and `/llms.txt`, Simple Custom Post Order, Enable Media Replace, Contact Form 7's markup, Polylang's string storage and `pll_language` cookie, and the blood-donor block's nonce.
- **Decisions:** —
- **Shared code:** none
- **Opened / closed:** opened the blood-donor nonce choice before Step 2; opened Step 4's additional ways of change; opened the per-install check of Polylang's browser detection and «Dovira SEO».

## 2026-12-10 — [adhoc] [site-search] Staff members are found only by their card in the page's language
- **Changed:** `StaffSearch::find()` asks Polylang for the `employee` cards of the page's language (`pll_current_language()` on the results page, the request's `lang` in `Suggestions`) instead of every language, so a staff member with a Russian copy is no longer listed twice.
- **Decisions:** [site-search] A staff member is found by their card in the language of the page
- **Shared code:** none
- **Opened / closed:** opened the item about a Russian staff card not seen locally.

## 2026-12-09 — [site-search] Sprint 7 Step 2 — Staff members in the suggestions
- **Changed:** `Suggestions::find()` answers a third group `employees` after `prices` — `StaffSearch::find()` cut to the default size 5 of `dovira_site_search_suggestions_size`, each item the name, the position, the page and the post, never in the answer for `outside`; `suggestions-logic.js` shows it under «Команда» (`Team`) without a price and records a chosen one as the kind `employee`.
- **Decisions:** —
- **Shared code:** the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** —

Sprint 7 complete — site-search/sprint-7-staff-search merged into main.

## 2026-12-09 — [site-search] Sprint 7 Step 1 — Staff members on the results page
- **Changed:** `StaffSearch` gives the published `employee` posts of this city's `service-city` term, in any language and in the team page's order, whose name and `position` together hold every counted word of the query by `Matcher` without misspelling and dictionary, name matches first; `search.php` lists only them in the team section, so `ResultsCount::shown()` and the empty page follow them.
- **Decisions:** —
- **Shared code:** `search.php` (`core`, `search-stats`).
- **Opened / closed:** —

## 2026-12-08 — [adhoc] [core] Breadcrumbs lead to the section page in the page's language
- **Changed:** the new `dovira_page_url( $slug )` (`inc/utils/pages.php`) gives the permalink of the page at a Ukrainian slug in the current Polylang language, or '' when the page, its copy or its publication is missing; the breadcrumbs of `single-service.php`, `templates/sub-service.php`, `single-vacancy.php`, `single.php` and `single-employee.php` print their section link through it and only when it is not empty (so the dead `/team/` link is gone — no `team` page exists), and the service BreadcrumbList of `dovira_add_micro_markup()` uses `pll_home_url()` and the services page instead of `https://dovira.vet/` literals. `PageUrlTest` proves the rule.
- **Decisions:** —
- **Shared code:** `inc/utils.php` (loads `pages.php`), `inc/utils/pages.php`, `inc/template-functions.php` — no feature calls them; `site-search`'s price page keeps its own lookup.
- **Opened / closed:** narrowed the 2026-11-12 bullet on URL literals to `QuestionaryController` and the Telegram test message; opened the 2026-12-08 deploy check of the breadcrumbs.

## 2026-12-07 — [adhoc] [core] The manual Telegram routes answer only an administrator
- **Changed:** `TelegramController`'s `send-test-message` and `reset-telegram-log` routes take `can_manage()` (`manage_options`) as their permission callback, so WordPress answers 401 signed out and 403 without the capability; the webhook `handle-updates` keeps `__return_true`. `ManualRoutesTest` proves it.
- **Decisions:** —
- **Shared code:** `inc/rest-api/TelegramController.php` (`core` only; no feature calls these routes).
- **Opened / closed:** closed the 2026-10-20 bullet on the unauthenticated routes; opened the 2026-12-07 deploy check of the two routes.

## 2026-12-07 — [adhoc] [core] Applications and questionnaires are shown only to staff
- **Changed:** `application` and `questionary` are registered not public and out of REST (still publicly queryable for the staff print views), so they leave the core sitemap and `/wp/v2/questionary`; the new `inc/utils/records.php` redirects home and exits on `template_redirect` (priority 1) any front-end request for a record — its page, embed or feed, a `post_type` list, an attachment of a record — unless the viewer has `edit_others_conversations`, and refuses a record's oEmbed data, replacing the templates' redirect without `exit`. `RecordAccessTest` proves the rule.
- **Decisions:** —
- **Shared code:** `inc/utils.php` (loads `records.php`), `inc/post-types/application.php`, `inc/post-types/questionary.php` — content-mcp reads records with `get_post()` and links them while `is_post_type_viewable()` holds, which is unchanged.
- **Opened / closed:** opened the five 2026-12-07 bullets (the deploy check, the print views in a browser, the CV files, the lowercase redirect, the Telegram links' hosts).

## 2026-12-07 — [adhoc] [search-stats] The report's bootstrap test passes on Mondays too
- **Changed:** `BootstrapFilterTest` names the weekly list's day through `Stats::WEEKDAY_FILTER` as tomorrow's weekday in Kyiv, so `Renderer::add_to()` reads only the six daily lists on any day the suite runs; on Mondays it read the seventh, the week's «шукали й не знайшли», and the gate failed.
- **Decisions:** —
- **Shared code:** none — a test of `search-stats` only.
- **Opened / closed:** —

## 2026-12-04 — [adhoc] [city-popup] The city strip on the login screen too
- **Changed:** `AdminStrip::print()` also runs on `login_footer`, and `AdminStrip::enqueue_on_login()` on `login_enqueue_scripts` adds the strip's styles — the build entry `city-popup-login` (`source/scripts/features/city-popup/login.js`, which imports `admin-strip.css`) in production, the file from the Vite server in development. `admin-strip.css` draws the strip and holds the colours for `body.wp-admin` and `body.login` alike, and gives the login screen a `body.login::after` block of the strip's height.
- **Decisions:** —
- **Shared code:** `vite.config.js` (a third entry; `main` and `admin` unchanged) and the built `assets/` (`admin`, the new `city-popup-login`).
- **Opened / closed:** the Kyiv strip bullet of 2026-12-04 now names the login screen too.

## 2026-12-04 — [adhoc] [city-popup] A strip naming the site's city at the bottom of every admin screen
- **Changed:** `AdminStrip` prints in `admin_footer` a fixed 17 px strip with the city of `Sites::city()` named from `Dialog::CITIES` (now public) a hundred times, hidden from screen readers; `admin-strip.css`, imported by `admin.css`, colours it (`--city-strip-kharkiv` #1B6B3A, `--city-strip-kyiv` #1E5AA8), lets the mouse through and lifts `#wpfooter` and the block editor's `.interface-interface-skeleton` above it, every rule anchored at `body.wp-admin` so the build does not prefix it. `PricePageTest` now expects each address's `map_link` and `SiteCity::map_link()`, which 61694fa1 added without a test and which had turned the gate red.
- **Decisions:** —
- **Shared code:** `source/styles/admin.css` (core's block previews and record status badges; the new rules reach only admin pages) and the built `assets/` admin bundle; site-search's `PricePageTest`.
- **Opened / closed:** opened the Kyiv strip seen after the next deploy of `kyiv`.

## 2026-12-03 — [adhoc] [site-search] The price page lists every clinic address of the city
- **Changed:** `SiteCity` keeps every «Settings» → contacts row of its city in their order (`contacts`, formerly `contact`) and gives them as `addresses()` — address, schedule and the address's first phone; `phone()` is the first address's first phone, as before. `templates/price-page.php` prints the one address as before, and several as `.price-page__address` blocks with a tel: link each (`price-page.css`, two columns from 768 px). `DOMAIN.md`: the glossary rows of the city, the contacts and the price page, and two Prices rules.
- **Decisions:** —
- **Shared code:** the built `assets/` (`core`, `site-search`, `search-stats`, `city-popup`, `content-mcp`); `SiteCity::phone()`'s other callers (`EmptyResults`, `SuggestionsBox`, `ElsewhereBox`, the price rows) get the same phone.
- **Opened / closed:** —

## 2026-12-03 — [adhoc] [site-search] The price page link reads «More» through the theme's string helper
- **Changed:** `PricePageLink::html()` prints `dovira_translate_string( 'More' )` instead of a bare `pll__()`, and `PricePageLinkTest` expects the translated «Детальніше» in place of the page's title, which 71b9943d left behind — the theme suite was red on `master` since then.
- **Decisions:** —
- **Shared code:** none
- **Opened / closed:** —

## 2026-12-02 — [adhoc] [core] Pet type saved again, its radio styled like the blood-donor form
- **Changed:** after `master` was reset to a2c047ed, dropping the icon-tiles ad-hoc, 747a1bdc is re-applied unchanged: `dovira_pet_type_form_tag()` makes only `pet-type` post the part after its pipes, `dovira_wpcf7_submit_action()` saves `pet_type` (`cat`, `dog`, `other` or empty) for the contact forms 6 and 1692, and the conversation card shows it beside the pet name. The pet-type group takes the rules of the blood-donor form's radios in `questionary-form.css`, whose input is now hidden visually with a `:focus-visible` outline on its box instead of `display: none`; `contact-form7.css` only undoes that form's spacing; the six `form-icon-*.svg` files are removed.
- **Decisions:** —
- **Shared code:** `inc/utils/conversation.php`, `inc/acf/fields/post-type-conversation.php`, `source/styles/components/questionary-form.css` (the blood-donor block, `core`), `contact-form7.css` (`core`); site-search's booking dialog opens the same form and `BookingRequestTest` counts the new field; the built `assets/` (`core`, `site-search`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened the `pet-type` radio of each install's contact forms before the deploy.

## 2026-12-02 — [adhoc] [site-search] Only the amount is violet in the booking dialog
- **Changed:** `BookingButton` carries the amount alone; `BookingDialog` prints the row's price as the amount (`.booking__amount`, `--color-violet-light`) and the Polylang `UAH` (`.booking__currency`, `--color-black`), and `booking.js` hides both when `shown().hasPrice` is false.
- **Decisions:** —
- **Shared code:** none
- **Opened / closed:** —

## 2026-12-02 — [adhoc] [site-search] The booking dialog repeats a price only when the row has one
- **Changed:** `BookingButton` carries an empty price for a row without one here instead of «Get a price: {phone}», and no longer takes the phone; `.booking__price` is `--color-violet-light`. The dialog without a row, the rows on the pages and `BookingRow` are unchanged.
- **Decisions:** —
- **Shared code:** `single-service.php` — the unused `phone` key dropped from the button's row; search-stats and city-popup read nothing that changed.
- **Opened / closed:** —

## 2026-12-02 — [adhoc] [site-search] «Записатись» buttons get back the classes 2c42ef2f left out
- **Changed:** since `BookingButton` prints only the classes its caller gives, `EmptyResults` and `SuggestionsBox` pass `button button--violet` with their own class, and `search.php` and `single-service.php` pass `sub-service__booking` beside their colour, so the buttons without a row are styled and the rows' buttons keep their layout (`search-results.css`, `price-row.css`).
- **Decisions:** —
- **Shared code:** `search.php` and `single-service.php` — one class argument each; their consumers search-stats and city-popup read nothing that changed.
- **Opened / closed:** —

## 2026-12-02 — [adhoc] [site-search] «Записатись» beside every row of a service's price list
- **Changed:** `single-service.php` prints `BookingButton::html()` after the price of every row in every city tab, with the tab's price or the city's phone, and marks the row `service__price-item--bookable`; `price-row.css` lays it out as `.sub-service--bookable` (three columns from 1024 px, the button under the price below). The dialog, `BookingRow` and the conversation pipeline are unchanged.
- **Decisions:** —
- **Shared code:** `single-service.php` — markup only (the row's price and phone worked out before its `<li>`); its consumers search-stats (`data-search-stats-context`, the rows' `ResultLink` attributes) and city-popup (links) read nothing that changed.
- **Opened / closed:** —

## 2026-12-02 — [adhoc] [site-search] Suggestions list every price row, no services, «Всі результати» first
- **Changed:** `Suggestions::find()` answers only `price_pages` and `prices`; the size filter defaults to 3 for `price_pages` and -1 (no limit) for `prices`, a negative value meaning no limit; `suggestions-logic.js` makes «Всі результати» place 0 above the groups and `suggestions.js` prints it first; the mobile list scrolls within `100dvh − 200px`. The `outside` answer of the price-list filter is unchanged.
- **Decisions:** —
- **Shared code:** `inc/utils/polylang-string-translations.php` — the three `%d price(s) for your query` strings removed, which only site-search used.
- **Opened / closed:** narrowed the 2026-12-01 Polylang-strings item of the suggestions: the three `%d price(s) for your query` strings are no longer owed.

## 2026-12-02 — [search-stats] Sprint 3 Step 3 — The weekly «шукали й не знайшли» block
- **Changed:** `Periods` gives the seven local days before the report's day and whether a moment is a given weekday in the site's zone; `Repository::not_found()` reads the header queries of a period whose every search found nothing, up to twenty; `Stats::build()` reads them only on the day of `dovira_search_stats_not_found_weekday` (Monday by default) as a seventh list of `SearchStats`, and `Renderer::blocks()` appends the block «🕳 Шукали й не знайшли за тиждень» after the three search blocks, none for an empty week.
- **Decisions:** —
- **Shared code:** —
- **Opened / closed:** opened the items of this step's guide that left no trace and the first Monday report after the deploy.

Sprint 3 complete — search-stats/sprint-3-weekly merged into main.

## 2026-12-02 — [search-stats] Sprint 3 Step 2 — A click on a result is recorded
- **Changed:** `Schema` (version 2) creates `{prefix}dovira_search_clicks` — level, query, kind, post, row position, time, nothing about the visitor — and `Purge` deletes old rows of both tables. `POST dovira/v1/search-stats/click` (`ClickController`, `ClickRepository`) stores one opened result; `ResultLink` marks the items of the results page, the services list, the price lists, `ServiceTile`, `QuickLink` and `PricePageLink`, and `record.js` sends a followed link with the page's query or a filter's text. The suggestions route names each item's post and row, and a chosen suggestion and a row of the other services' list are recorded.
- **Decisions:** —
- **Shared code:** `inc/rest-api.php`, `search.php`, `single-service.php`, `inc/acf/blocks/services/template.php`, `services-search.js`, `init-service-price-lists.js` (`core`, `site-search`); `ServiceTile.php`, `QuickLink.php`, `PricePageLink.php`, `PriceSearch.php`, `Suggestions.php`, `suggestions.js`, `suggestions-logic.js`, `elsewhere.js`, `elsewhere-logic.js` (`site-search`); the built `assets/` (`core`, `site-search`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened the items of this step's guide that left no trace; closed the item about the two filter modules shared with site-search 5.2.

## 2026-12-01 — [search-stats] Sprint 3 Step 1 — A filter query is recorded when the person leaves the field
- **Changed:** `debouncedRecorder()` sends a filter's text on blur or when the page is hidden, once per text, with the number of items the filter left (`record-logic.js` decides); the route stores `results` for all three levels, optionally for the filters. A header text whose suggestions were shown and left without a choice is recorded once with their number (`leftRecordOf()`), and `Repository::top()` marks "nothing found" for the header search only.
- **Decisions:** [search-stats] A header query left after «Нічого не знайшли» of the suggestions is not recorded
- **Shared code:** `services-search.js`, `init-service-price-lists.js` (`core`, `site-search`); `suggestions.js`, `suggestions-logic.js` (`site-search`); the built `assets/` (`core`, `site-search`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened the items of this step's guide that left no trace and the check on an install with two city tabs; narrowed the item about the two filter modules to 3.2.

## 2026-12-01 — [site-search] Sprint 6 Step 3 — The empty results page
- **Changed:** A results page whose count is 0 prints `EmptyResults`: the message, «Записатись» without a row, this city's first phone and the tiles of the services staff chose in `search_popular_services` (tab «Search», `PopularServices`, one list for both languages). The tile of `search.php` is `ServiceTile`.
- **Decisions:** —
- **Shared code:** `inc/acf/fields/option-page-settings.php` (`core`); `search.php` (`core`, `search-stats`); `inc/utils/polylang-string-translations.php`, the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened the uk and ru values of three Polylang strings, the items of this step's guide that left no trace and the lists staff fill after the deploy; closed the item about the list read from the Ukrainian options.

Sprint 6 complete — site-search/sprint-6-quick-links-order-empty merged into main.

## 2026-12-01 — [site-search] Sprint 6 Step 2 — The order of results
- **Changed:** `TitleOrder` puts the titles that are exactly the query first, then those that begin with it, then the rest; `PriceSearch::find()` and the service tiles of `search.php` are in it. The sections come in the order card, prices, services, pages, team, blog articles, and the services' heading is printed only with a tile under it.
- **Decisions:** —
- **Shared code:** `search.php` (`core`, `search-stats`).
- **Opened / closed:** opened the wording of three section headings in Polylang and the item of this step's guide that left no trace.

## 2026-12-01 — [site-search] Sprint 6 Step 1 — Quick links
- **Changed:** The setting `search_quick_links` (tab «Search») ties words and phrases to a published Ukrainian page, service or article, one list for both languages. `QuickLink` gives the page of a query that is exactly one of them, in the language of the page, and `search.php` shows its card above the results; `ResultsCount::shown()` counts it as one.
- **Decisions:** [site-search] A quick link counts as one found result
- **Shared code:** `inc/acf/fields/option-page-settings.php` (`core`); `search.php` (`core`, `search-stats`); `inc/features/search-stats/ResultsCount.php` (`search-stats`); `inc/utils/polylang-string-translations.php`, the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened the uk and ru values of two Polylang strings and the items of this step's guide that left no trace; closed the 6.1 part of the item about the lists read from the Ukrainian options.

## 2026-12-01 — [site-search] Sprint 5 Step 3 — The price-list filter shows what other services have
- **Changed:** When the filter of a price list keeps no row, `elsewhere.js` over `elsewhere-logic.js` lists, in the place `ElsewhereBox` prints, every found price row of this city's other services. `GET dovira/v1/site-search/suggestions` takes `outside` and then answers only those rows.
- **Decisions:** —
- **Shared code:** `single-service.php` (`core`, `search-stats`, `city-popup`); `inc/utils/polylang-string-translations.php`, `source/scripts/app.js`, `source/styles/app.css`, the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened the uk and ru values of the new Polylang string; narrowed the item about the two filter modules to search-stats Sprint 3.

Sprint 5 complete — site-search/sprint-5-dictionary-filters merged into main.

## 2026-12-01 — [site-search] Sprint 5 Step 2 — Both filters know the dictionary and the other language
- **Changed:** `SearchText` prepares the `data-search` of a price row and of a service tile — normalized, with the other language's titles and the words of the dictionary groups — and both filter modules ask `filter-logic.js`, which normalizes what is typed as `Normalizer` does (one fixture proves both). `PriceRows::of()` gives the rows of one service.
- **Decisions:** [site-search] The filter of the services list does not look in a service's introductory text
- **Shared code:** `single-service.php`, `inc/acf/blocks/services/template.php`, `source/scripts/modules/services-search.js`, `init-service-price-lists.js` (`core`, `search-stats`); the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** narrowed the item about the two filter modules to 5.3 and search-stats Sprint 3.

## 2026-12-01 — [site-search] Sprint 5 Step 1 — The synonym dictionary
- **Changed:** The setting `search_synonyms` on the «Settings» page (tab «Search») holds groups of words and phrases, kept in the Ukrainian options for both languages (`Synonyms`, `Settings`). `Matcher` finds a query word, or a whole phrase of a group, also by another entry of its group; the results page's price rows and the suggestions ask it through `Matcher::current()`.
- **Decisions:** —
- **Shared code:** `inc/acf/fields/option-page-settings.php` (`core`).
- **Opened / closed:** closed the 5.1 part of the item about the lists read from the Ukrainian options.

## 2026-12-01 — [site-search] Sprint 4 Step 3 — A suggestion opens the price list at its row
- **Changed:** Every row of a price list carries an address that names this install's city (`PriceRowAddress`), in one tab only; `price-row.js` over `price-row-logic.js` opens the tab, clears the filter and closes the mobile menu for an addressed row, and `price-row.css` marks it by `:target`. A service tile of the results leads to the first found row of its service (`PriceSearch::first_addresses()`).
- **Decisions:** —
- **Shared code:** `single-service.php` (`core`, `search-stats`, `city-popup`); `search.php` (`core`, `search-stats`); `source/scripts/app.js`, `source/styles/app.css`, the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened items 8 and 9.3 of this step's guide; closed the item about a suggestion that leads to the page already open and the one about a row ticked for two cities.

Sprint 4 complete — site-search/sprint-4-suggestions merged into main.

## 2026-12-01 — [site-search] Sprint 4 Step 2 — The list under the header search
- **Changed:** The header search suggests while typing, in the desktop and in the mobile form: `SuggestionsBox` prints the closed list, `suggestions.js` over `suggestions-logic.js` asks the route, fills it with real links and records a chosen item. `BookingButton` and the booking dialog work without a price row, and the dialog is printed on every page with the ordinary header while a booking form is named.
- **Decisions:** [site-search] A suggestion without a price says «за телефоном» and prints no phone
- **Shared code:** `template-parts/header/site-header.php`, `inc/utils/polylang-string-translations.php`, `source/scripts/app.js`, `source/styles/app.css`, the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened the uk and ru values of the 8 Polylang strings and the suggestion that leads to the page already open (4.3); closed the 4.2 half of the item about real links.

## 2026-12-01 — [site-search] Sprint 4 Step 1 — The suggestions route
- **Changed:** `GET dovira/v1/site-search/suggestions` answers the price pages, the price rows and the services of this city that a query suggests, with the address of the results page. A price row has an address, its place in the price list of the copy shown (`PriceRowAddress`), which no page prints yet.
- **Decisions:** —
- **Shared code:** `inc/rest-api.php` (`core`, `search-stats`).
- **Opened / closed:** —

## 2026-12-01 — [site-search] Sprint 3 Step 3 — Price pages through the connector
- **Changed:** The connector creates, edits and translates a price page (`template` of `create-post` / `update-post`, its own `lead` and `picture`, only under a service), and `update-price-row` names or clears a row's `price_page` with the Russian row following. `create-translation` and `PostCopier` (`wp dovira translate`, `import`) put the page's Russian copy, or nothing, into a copied row.
- **Decisions:** —
- **Shared code:** `inc/features/content-mcp/` (`content-mcp`); `inc/cli/PostCopier.php`, `tests/bootstrap.php` (`core`).
- **Opened / closed:** opened items 1–6 and item 7 of this step's guide; closed the item about a copied row's `price_page`.

Sprint 3 complete — site-search/sprint-3-price-pages merged into main.

## 2026-12-01 — [site-search] Sprint 3 Step 2 — A row links to its price page
- **Changed:** `PricePageLink` resolves the published price page of a row's own copy; its link stands under the row in `single-service.php` and `search.php`, and `PriceSearch` also finds a row by the title of that page in either language. A price page is left out of the service tiles of the results.
- **Decisions:** —
- **Shared code:** `search.php`, `single-service.php` (`core`, `search-stats`); the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened items 2.2–2.3 and 4 of this step's guide; widened the item about the Russian price page.

## 2026-12-01 — [site-search] Sprint 3 Step 1 — The template and the row's field
- **Changed:** A `service` can be a price page on the template `templates/price-page.php` with the fields `lead` and `picture` (`PricePageFields`), and a price row names it in `price_page`; `PricePage` gives the page its rows in this city, in the language of the copy that names it and with the Ukrainian rows' prices. `SiteCity` (this install's term, contacts and the one shape of a printed row) is taken out of `PriceSearch`.
- **Decisions:** —
- **Shared code:** `inc/acf/fields/post-type-service.php` (`core`, `content-mcp`); `source/styles/app.css`, the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened the Russian price page not seen; narrowed the item about the guide of 2.2 (the form is chosen) and the one about a copied `price_page` (3.3 only).

## 2026-12-01 — [site-search] Sprint 2 Step 2 — The button and the dialog
- **Changed:** `search.php` prints «Записатись» (`BookingButton`) in every found price row while the settings name a form of the page's language; `BookingDialog` prints the native `<dialog>` with that form in `wp_footer` of such a page, and `booking.js` over `booking-logic.js` opens it, fills the row and the hidden inputs and shows the thanks. `booking_form` now stores the form's id — in Step 1 it stored the title, so no form was ever the booking form.
- **Decisions:** —
- **Shared code:** `search.php` (`core`, `search-stats`); `inc/utils/polylang-string-translations.php`, `source/scripts/app.js`, `source/styles/app.css`, the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened the four items of this date about the guides, the dialog's strings and its Telegram line.

Sprint 2 complete — site-search/sprint-2-booking merged into main.

## 2026-12-01 — [site-search] Sprint 2 Step 1 — A request carries its price row
- **Changed:** The setting `booking_form` (per language) names the form of the booking dialog; `BookingForm` / `BookingRow` add its hidden inputs and read the row; the contact-form pipeline takes that form as a contact form, saves `price_row` before the notification and adds the Telegram line. In DDEV a submission refused for its answers no longer makes a record.
- **Decisions:** —
- **Shared code:** `inc/utils/conversation.php`, `inc/utils/telegram.php`, `inc/acf/fields/post-type-conversation.php`, `inc/acf/fields/option-page-settings.php` — `core`, `content-mcp`, the plugin `dovira-bridge-conversations`.
- **Opened / closed:** opened the form to be named per install and the Telegram message after the deploy; closed the forms 1692 and 1695 missing from the documents.

## 2026-12-01 — [site-search] Sprint 1 Step 3 — Price rows on the results page
- **Changed:** `search.php` lists the price rows `dovira\SiteSearch\PriceSearch` finds — by the matching rule over the paired uk / ru rows (`PriceRows`), only those of this install's city, in the language of the page, with the Ukrainian row's price or the city's phone — and escapes the query in the heading. Service tiles and the other sections are found as before.
- **Decisions:** —
- **Shared code:** `search.php` (`core`, `search-stats`); `inc/utils/polylang-string-translations.php` (`Prices` in, `Services found` out), `source/styles/app.css` and the built `assets/` (`core`, `search-stats`, `city-popup`, `content-mcp`).
- **Opened / closed:** opened the `Prices` string and the differing prices; closed the 1.3 phone lookup.

Sprint 1 complete — site-search/sprint-1-prices-in-search merged into main.

## 2026-12-01 — [site-search] Sprint 1 Step 2 — The matching rule
- **Changed:** `dovira\SiteSearch` decides whether a query finds a title (`Matcher` over a `Title` of two forms, words by `Normalizer`, `Limits` from two filters); nothing calls it yet. On the local database every Ukrainian service with price rows has a Russian copy with as many rows (722 rows), so the verification guide's remark about one service with differing rows is mistaken: that service has no rows and no Russian copy.
- **Decisions:** —
- **Shared code:** none
- **Opened / closed:** —

## 2026-12-01 — [site-search] Sprint 1 Step 1 — Delta-audit of the search
- **Changed:** The theme feature site-search exists with an empty `bootstrap.php`, its line in `functions.php` and its two test directories. The audit found no conflict between the six sprints and `core`, `search-stats`, `content-mcp` or `city-popup`; the touchpoints with their consumers are in `SPRINT-1-PLAN.md` → Step 1 → Checks → Shared code.
- **Decisions:** —
- **Shared code:** `functions.php` (one registration line) — `core`, `search-stats`, `city-popup`, `content-mcp`.
- **Opened / closed:** opened the six items of this date in `## Open`.

## 2026-11-24 — [adhoc] [core] — Playbook v1.25 → v3.0.4
- **Changed:** The playbook's commands (now with `/question`), the action-log hook with `.claude/settings.json`, and `docs/templates/` (moved from `templates/`) are v3.0.4; root `CLAUDE.md` takes the template's profile, Documentation, Core rules and Step protocol, and Domain invariants are a verbatim selection of `DOMAIN.md` → Rules; every state document and `FEATURE.md` is rewritten to its contract in the new `docs/CONTRACTS.md`, with `API.md`, `THIRD-PARTY-SERVICES.md` and `INCIDENTS.md` new; LEARNINGS is archived in `docs/archive/`; the verification guides moved to `verification/sprint-N/step-M.md`; the two production checklists moved to `docs/ops/`.
- **Decisions:** —
- **Shared code:** none — no application code changed.
- **Opened / closed:** the items of `## Open` above were gathered from the entries below.

## 2026-11-12 — [adhoc] [core] — Hardcoded Ukrainian UI strings moved into Polylang
- Changed: page templates (404, service, search, post, employee, vacancy, sub-service), header city switcher, schema.org names, ACF blocks (questionary, contacts, text-form, news, files, services, employees, vacancies) and the donor form's JS (`data-message-*`) print Polylang strings via `dovira_translate_string()`; ~60 new strings; `dovira_recaptcha_disclaimer()`; `assets/` rebuilt.
- Decisions: DECISIONS "Theme UI strings are Polylang strings keyed in English" — reverses the theme `CLAUDE.md` rule (Ukrainian keys); city-popup strings keep theirs. LEARNINGS: area `CLAUDE.md` not read before the mini-plan.
- Open:
  - Before deploying: fill uk and ru for the new strings in Polylang → Strings on dev, Kharkiv and Kyiv — until then both languages show English.
  - Not in scope: admin print pages (`single-questionary.php`, `single-application.php`, simple header), Telegram texts, LMS templates, dead `authentication.js`; hardcoded `dovira.vet` URLs in `QuestionaryController` and the schema.org breadcrumbs; the forgotten personal message in `TelegramController.php:128-132`.

## 2026-11-05 — [content-mcp] Sprint 2 Step 3 — Production checklist and handover
- Changed:
  - `Catalogue::TOOLS` is in the order a chat uses the tools (reads; a term or image before the post; the Russian copy after; trash last).
  - `Server::INSTRUCTIONS` names all 14 tools; tests hold that and every list's `per_page` ≤ 50. Theme PHPUnit 458.
  - `PRODUCTION-CHECKLIST.md` is the install procedure: `Claude-User` allowed, plugin, dump folder, city-term slug, a password per person, claude.ai's real form, smoke test, retention. Section D: restore (`gunzip -c … | wp db import -`, probed on DDEV), removing a person. Both productions are ticked in C.
- Shared code: none changed.
- Decisions: Question 1 A (`get-post` gets no length field). Question 2 B (productions taken through from `master` before the close). LEARNINGS: production verification vs task-branch verification.
- Open:
  - The guide's values were not reported: the `curl` codes, the dump footers (checklist B's web-request row stays empty), Kyiv's term id and webroot path.
  - One more hand deploy of `master` and `kyiv` brings this step's instructions and order to production.
  - `master` is not pushed to `origin/main`.
  - The leaked password's revocation is guide item 1, verified.
- Sprint 2 complete — all steps closed, content-mcp/sprint-2-handover merged into main

## 2026-11-05 — [content-mcp] Sprint 2 Step 2 — The Russian copy, and images
- Changed:
  - `dovira/create-translation` (`Translator`) makes the `ru` copy of a Ukrainian post without one, linked through `pll_save_post_translations()`. Carried from the source: untranslated ACF values (raw by key), content, terms in `ru`, the parent's translation, template, featured image (`page` / `post`) and date. Prices are always the source's; only row texts are translated.
  - `dovira/upload-media` (`MediaWriter`) uploads an image from a URL or base64. Preview = HEAD only (type, size, public host); the capped download and `media_handle_sideload()` come after consent. Cap: `dovira_mcp_upload_max_bytes`, 10 MB.
  - `WriteAbility::run()` passes extra write keys (`media`) through. Fourteen tools; theme PHPUnit 456.
- Shared code: none changed. `PostCopier`'s Russian-slug lines are repeated in `Translator`, not shared.
- Decisions: `wp_safe_remote_get()` with `limit_response_size` instead of `download_url()` (no cap). TECH-STACK CONVENTIONS: the `WriteAbility` line covers extra result keys. DOMAIN: the Russian copy rule.
- Open:
  - A pasted image can't be uploaded from claude.ai: the model can't pass its bytes; URLs work.
  - Sprint 1's open items still stand: the Step 3 dump numbers, the local `DOVIRA_MCP_DUMP_DIR`, `master` not on `origin/main`, and the production prerequisites for Step 3.

## 2026-11-05 — [content-mcp] Sprint 2 Step 1 — Creating posts of every writable type, and blog terms
- Changed:
  - `dovira/create-post` (`PostWriter::create()`) inserts a Ukrainian service, employee, vacancy, page or blog post (blog only where the `news` page exists) in the status the person names, with no default. Missing required fields are named (`image`, `photo`, `description`).
  - A new service's price rows are general rows of this city.
  - `dovira/create-term` and `dovira/update-term` (`TermWriter`) handle `category` / `post_tag` only; new terms are `uk`.
  - Twelve tools; theme PHPUnit 417.
- Shared code: none changed.
- Fixed on the way: a new `acf/*` block now stores its fields' defaults. Without them it rendered hidden (`is_visible`), in `update-post` since Sprint 1 Step 4 too.
- Decisions:
  - DECISIONS "A new service's price rows are written by `create-post` as general rows of this city".
  - TECH-STACK ANTI-PATTERNS: block defaults.
  - LEARNINGS: no named route for a closed step's defect found mid-step.
- Open:
  - Sprint 1's open items still stand: the Step 3 dump numbers, the local `DOVIRA_MCP_DUMP_DIR`, `master` not on `origin/main`, and the production prerequisites for Step 3.

## 2026-11-05 — [content-mcp] Sprint 1 Step 4 — Editing an existing post, and trashing one as an administrator
- Changed:
  - `dovira/update-post` (`PostWriter`, `FieldInput`) changes only the named fields of a content post: title, status, slug, parent, menu order, existing terms, its ACF fields, and blocks within the editor's allowed set. An `acf/*` block takes named fields; ACF flattens them, and unnamed fields stay as stored.
  - A post's Russian copy is written only when named as `translation`.
  - `dovira/trash-post` (administrators) moves a post to the trash with `wp_trash_post`.
  - Records, `service.prices`, and new terms are refused.
  - Nine tools; theme PHPUnit 373.
- Shared code: none changed. `dovira_allowed_block_types()` is called, read only.
- Decisions:
  - Per DECISIONS, blocks are written for every type and there is no `content_html`.
  - The Step 3 DECISIONS consequence is corrected: a post's Russian copy is never written on its own.
  - TECH-STACK ANTI-PATTERNS: a block is written through the `acf_setup_meta()` capture, with unchanged fields unformatted.
- Open:
  - The Step 3 numbers (dump footer and fallback status on dev) are still unreported.
  - The local `wp-config.php` sets `DOVIRA_MCP_DUMP_DIR` to dev's path, so DDEV writes fail there.
  - `master` is not on `origin/main`.
  - Production prerequisites (Sprint 2 Step 3): `Claude-User` allowed, a dump folder per install, Kyiv's `kyiv` city slug.
- Sprint 1 complete — all steps closed, content-mcp/sprint-1-read-and-price merged into main

## 2026-11-05 — [content-mcp] Sprint 1 Step 3 — The write protocol: confirmation tokens, the session dump, and the price change
- Changed:
  - The write protocol (`WriteAbility`): preview `{diff, warnings, confirmation}`, then the same payload with the token → `Dump::ensure()` → write `{written, dump, warnings}`. A token is bound to user, session and payload and works once (`Confirmation`, 15 min, stored hashed).
  - `Session` reads `Mcp-Session-Id` from the `/mcp/dovira` request, because the adapter doesn't pass it to abilities.
  - `Dump`: a PHP-only gz dump into `DOVIRA_MCP_DUMP_DIR` (fallback `wp-content/backup-db/` + `.htaccess`), `0600`, a suffix instead of overwriting, a duration/memory footer; daily 90-day retention.
  - New tools `find-price-rows` and `update-price-row` (`PriceRows`). The price goes into the row's own city column and follows into the Russian row of the same index. Theme PHPUnit 311.
- Shared code: none.
- Decisions:
  - DECISIONS "Only a row's price follows into the Russian copy, and a price is changed only in the Ukrainian copy".
  - TECH-STACK CONVENTIONS: every write ability extends `WriteAbility`; the session comes only from `Session::id()`.
  - LEARNINGS: values a guide asks the user to report have no way into `/close-step`.
- Open:
  - Not reported at the close: the dump footer from dev (web-request seconds and memory), and the HTTP status of the fallback folder behind dev's nginx. `PRODUCTION-CHECKLIST.md` → B keeps its "filled from the Step 3 verification" row until they are reported.
  - `_to_delete/content-mcp-dump-spike.php` can now go (`/adhoc`).
  - Earlier open items still stand: let `Claude-User` through on production; Kyiv's term slug `kyiv` (per-city writes there are refused without it).
  - An ACF repeater write stores empty sub-fields of every row, as a save in wp-admin does.

## 2026-11-05 — [content-mcp] Sprint 1 Step 2 — Reading: describe the site, list and open any post, terms and media
- Changed:
  - `describe-site` now describes the whole content model (`Scope`, `Schema`): types with their ACF fields, the 21 blocks, and terms capped at 50.
  - New tools `list-posts`, `get-post`, `list-terms`, `list-media`, each paginated with `per_page` ≤ 50.
  - `PostReader` + `FieldValues` read ACF by name, and read every type's content as `blocks` (`acf/*` through ACF block meta, others `{block, html}`).
  - `CityPrice` gives a service row's price in this city by the site's own rule; it is `null` when there is none, and 80% of rows are per-city.
  - Records need `edit_others_conversations`, so editors are refused.
  - Theme PHPUnit 245.
- Shared code: none. `inc/acf/**`, `inc/post-types/**` and the templates are only read.
- Decisions:
  - DECISIONS "Every post's content is read as blocks; there is no `content_html`" (plan Question 1, A). It amends the catalogue entry; Step 4 re-reads it.
  - TECH-STACK ANTI-PATTERNS: no `read_post` gate on the records, and ACF block data is read only through ACF's block meta.
  - LEARNINGS: `/fix-step` ownership can deadlock across steps.
- Verification: Step 1's guide item 4 (claude.ai connect) first failed because the hosting's nginx answers user agent `Claude-User` (also `ClaudeBot`, `GPTBot`) with 405/403 before PHP. Allowing it in the hosting panel fixed dev: `Claude-User` now gets 401 from WordPress. A wrong login (`lditor.user`) was also corrected on the way.
- Open:
  - **Before Sprint 2's rollout:** let `Claude-User` through on `dovira.vet` and `kyiv.dovira.vet`; `dovira.vet` blocks it today (403).
  - Record that requirement and the exact claude.ai form (Без входу, header `authorization`, value `Basic <base64>`) in `PRODUCTION-CHECKLIST.md` / ARCHITECTURE via `/adhoc`.
  - Kyiv's own `service-city` slug must be `kyiv`, or its per-city prices read `null`.
  - `describe-site` is ~59 KB.
  - ACF Pro is 6.8.10, while TECH-STACK says 6.8.8.
  - The editor's first application password was posted in the chat; it must be revoked.

## 2026-11-05 — [content-mcp] Sprint 1 Step 1 — Delta-audit, the adapter in the repo, and the spike
- Changed:
  - Plugin `mcp-adapter` 0.7.1 is committed unchanged; TECH-STACK marks it verified.
  - New feature `inc/features/content-mcp/` (`Catalogue`, `Abilities`, `DescribeSite`, `Server`). It registers the category `dovira` and the ability `dovira/describe-site` `{city, languages, user:{login, roles, can_delete}}`, and serves the server `/wp-json/mcp/dovira` with exactly `Catalogue::TOOLS`. The agent instructions are the server description.
  - `bootstrap.php` does nothing without the Abilities API or the adapter.
  - Theme PHPUnit 182.
  - Spike: dev's PHP dump took 0.75 s at a 96.5 MB peak (7.18 MB → 0.70 MB gz), see `PRODUCTION-CHECKLIST.md` (new).
- Shared code: one `require_once` in `functions.php`, after city-popup. Every install also gets a new plugin.
- Decisions:
  - TECH-STACK ANTI-PATTERNS: a `dovira/*` ability carries `meta.mcp.public: false`, because `meta.public` would put it on the adapter's default server.
  - The adapter's gate is `current_user_can( 'read' )`, not `is_user_logged_in()` as DECISIONS says. The effect is the same here (FEATURE.md).
  - LEARNINGS: no rule for a mid-step task that needs the user's run on a remote host.
- Open:
  - The web PHP `max_execution_time` / `memory_limit` on the host were not read; the account `php.ini` says 512M. Step 3's real dump on dev settles it.
  - Dump folders go directly under `/home/dovirave/`: dev's webroot is nested in `dovira.vet/`.
  - The verification guide's 4.4 notes (what claude.ai offered for auth, where the header went) were not reported. `PRODUCTION-CHECKLIST.md` → A4 stays as written.
  - On every hand deploy, activate the plugin by hand.

## 2026-11-04 — [adhoc] [core] — Language switcher on the Polylang 3.9 API
- Changed: both `pll_the_languages()` calls in `template-parts/header/site-header.php` pass `show_flags` + `show_wrapper => false` (the removed `show_names` / `display_names_as` are gone, and labels default to names). The «Укр / Рус» shortening (`inc/template-functions.php`) hooks `pll_language_switcher_output` instead of the deprecated `pll_the_languages` filter. Deprecation notices are gone on `/` and `/ru/`, and the markup is still bare `<li>` with `current-lang`. DESIGN and TECH-STACK (Polylang 3.9.1) updated.
- Decisions: —
- Open: every install needs Polylang ≥ 3.9 when this is hand-deployed (the new filter doesn't exist in 3.8).

## 2026-10-20 — [adhoc] [core] — Contact/franchise notification names the city and links to its own site
- Changed: `dovira_conversation_telegram_message()` (in `inc/utils/telegram.php`, which tests can load; `conversation.php` registers hooks) builds the text `dovira_wpcf7_submit_action()` sends. The sentence ends with «із сайту в Харкові» / «із сайту в Києві» (site URL contains `kyiv`), and «Всі звернення тут» links to the install's own `admin_url( 'edit.php?post_type=conversation' )`, no longer always `dovira.vet`. Test `ConversationMessageTest`; theme PHPUnit 166.
- Decisions: —
- Open: the vacancy notification still links to `dev.dovira.vet` and the blood-donor one to `dovira.vet`; the same fix applies if wanted.

## 2026-10-20 — [adhoc] [core] — Form notifications also go to a fixed chat thread from wp-config
- Changed: `dovira_telegram_notify()` (`inc/utils/telegram.php`) sends to every chat in `telegram_bot_chats` as before, then once to `DOVIRA_TELEGRAM_CHAT_ID` with `message_thread_id` = `DOVIRA_TELEGRAM_THREAD_ID` (optional). A subscriber that is that chat gets it only in the thread. Reverted the previous ad-hoc's topic subscription (`29cb127f`, option `telegram_bot_chat_threads`): the bot has no webhook, so it could never run. Theme PHPUnit 160.
- Decisions: DECISIONS "Form notifications also go to one fixed thread named in `wp-config.php`". The join flow is documented as dormant (no webhook).
- Open:
  - **Before each hand deploy:** `wp-config.php` needs `DOVIRA_TELEGRAM_BOT_TOKEN`, `DOVIRA_TELEGRAM_JOIN_PASSWORD`, and for the thread `DOVIRA_TELEGRAM_CHAT_ID` + `DOVIRA_TELEGRAM_THREAD_ID`. The bot must be a member of that group.
  - Token rotation and a new password, from the previous entry, still apply.

## 2026-10-20 — [adhoc] [core] — Form notifications into a Telegram thread; bot secrets out of the code
- Changed: shared code `inc/utils/telegram.php` (new) holds the one send loop of all three form pipelines and the bot's subscriptions. The token and join password are now the `wp-config.php` constants `DOVIRA_TELEGRAM_BOT_TOKEN` / `DOVIRA_TELEGRAM_JOIN_PASSWORD`; without the token nothing is sent (records still saved) and `error_log` names the constant. If the password is typed inside a forum topic, the topic is stored in the new option `telegram_bot_chat_threads` and that chat's notifications go only there. `telegram_bot_chats` is unchanged, so every existing subscriber is untouched. Tests in `tests/Unit/Telegram/` (theme PHPUnit 170).
- Decisions: DECISIONS "Theme Telegram secrets are `wp-config.php` constants" (settles adoption open question 1); TESTING "Secret constants run in separate processes (theme)".
- Open:
  - **Before each hand deploy** (`dovira.vet`, then `kyiv` after merging `master`, `dev.dovira.vet` before any push to `dev`, local DDEV): define both constants in that install's `wp-config.php`. Then rotate the token in BotFather, put the new value in the constants, and check the webhook with `getWebhookInfo`.
  - The old password is in the git history: pick a new value.
  - Vacancy message link to `dev.dovira.vet` and the public `send-test-message` / `reset-telegram-log` routes are unchanged.

## 2026-10-20 — [adhoc] [ga-telegram-bridge] — Hotfix: fatal error on saving the settings
- Changed: plugin 0.4.1. `Plugin::boot()` registers `Scheduler::reschedule` on `update_option_gatb_settings` / `add_option_gatb_settings` with 0 accepted args. Core had been passing the old value / option name into its `?int $now` (added in 0.2.0, `f95143ab`), so every save that changed a value was fatal **after** the option was written. Seen on dovira.vet when the thread id was saved. `PluginTest` now pins `10, 0`; plugin `CLAUDE.md` → Cron records the rule.
- Decisions: —
- Open: **After the hand deploy:** open the settings screen on dovira.vet (thread id `172` is already stored), press Save once, then *Check Telegram*.

## 2026-10-20 — [adhoc] [ga-telegram-bridge] — Report into a Telegram thread
- Changed: plugin 0.4.0. New optional setting `telegram_thread_id` (Settings → GA → Telegram, «Thread id»; empty or a positive whole number). `TelegramClient` reads it the way it reads the token and sends it as `message_thread_id`, so the report, the failure notice and the test message all go to that thread. Empty = the chat itself, as before. Tests in `SettingsTest` and `TelegramClientTest`; uk strings; DATA-MODEL, FEATURE, ARCHITECTURE, readme.
- Decisions: —
- Open: **After the next hand deploy:** type `172` into «Thread id» on the install whose chat has the thread, then press *Check Telegram* to confirm the message lands there.

## 2026-09-24 — [city-popup] Sprint 1 Step 4 — The switcher saves the choice; a missing service falls back to the list
- Changed:
  - `logic.js` `namedCityCookie()`: the `data-city` rule (only `kharkiv` / `kyiv` write a cookie) moved out of the glue into Vitest's reach; behaviour unchanged. `assets/` rebuilt.
  - `Fallback` on `template_redirect`: a 404 under the service base of the request's language with `city-popup=1` → 302 to `/services/` or `/ru/uslugi/`, without the marker. Any other 404 stays a 404. Theme PHPUnit 145, Vitest 59.
- Shared code: `template-parts/header/site-header.php`. The switcher's link to the other city (desktop and mobile) carries `data-city`; hrefs, classes and texts are unchanged. `core` and `search-stats`' header search form are otherwise untouched; `core` FEATURE.md → Interfaces records it.
- Decisions: DECISIONS "The fallback answers only what stays a 404 after WordPress's own redirects" (plan Question 1, A). `wp_old_slug_redirect` and `redirect_canonical`'s longer-slug guess run first.
- Open:
  - **After the next hand deploy from `master` and the merge into `kyiv`:** check the Kyiv side (from a `dovira.vet` article «Київ» → `kyiv.dovira.vet/services/`; the Kyiv switcher's «Харків» saves `kharkiv`; `kyiv.dovira.vet/services/no-such-service/?city-popup=1` → the Kyiv list) and type the Step 2 ru strings on each production.
  - Carried from Step 3: the Claude-in-Chrome tool's plain-link clicks do not navigate.

Sprint 1 complete — all steps closed, city-popup/sprint-1-city-question merged into main (`master`, simple git model)

## 2026-09-24 — [city-popup] Sprint 1 Step 3 — The city question in the browser
- Changed: the question works on blog pages. This is screen «City question» from FEATURE.md → UI.
  - `logic.js` (pure, 51 Vitest cases): target match, plain click, the move with `city-popup=1`, the cookie decision and strings, backdrop vs padding.
  - `city-popup.js`: one delegated listener on every page that has the config element. It asks, goes to the saved city, or follows the link; ×, Esc and the backdrop dismiss. `data-city` saves on every page.
  - `city-popup.css`: mobile first, from the tokens and `.button`.
  - `Dialog` prints a hidden `data-city-popup-config` (cookie domain, days) on every page.
  - `assets/` is rebuilt and committed. Theme PHPUnit 127, Vitest 52.
- Shared code:
  - `source/scripts/app.js` imports the module last, in its own `try`/`catch`.
  - `source/styles/app.css` imports the stylesheet under `/* Features */`.
  - `core` and `search-stats` imports are unchanged.
- Decisions:
  - DECISIONS "The cookie settings are printed on every page; off the blog the only listener saves `data-city`" (plan Question 1, A).
  - TECH-STACK ANTI-PATTERNS: a `<dialog>` backdrop click is tested by point, and `::backdrop` takes values, not `:root` variables.
  - Theme `CLAUDE.md`: a feature's module goes last in `app.js`, in its own `try`/`catch`.
  - LEARNINGS: plan-step's UI-state test rule vs a project without a DOM test runner.
- Open:
  - The Claude-in-Chrome tool's clicks on plain links do not navigate, even on `master`'s bundle. Plain-link paths were checked by trace plus the manual guide.
  - The Kyiv hop (`kyiv.dovira.vet/…?city-popup=1`) waits for the next hand deploy. The fallback and the switcher's `data-city` are Step 4.

## 2026-09-24 — [city-popup] Sprint 1 Step 2 — Feature bootstrap and the dialog on blog pages
- Changed: the feature is loaded, and a closed `<dialog>` is printed on blog pages. Nothing opens it yet (Step 3).
  - `inc/features/city-popup/`:
    - `Sites` (pure): the city, both origins (scheme + host + port) and the cookie domain, from `home_url()`;
    - `Pages`: `is_blog()` and `targets()` `{services, contacts, service}` in the current language, via slug + `pll_get_post()`; the service base is the rewrite slug under `pll_home_url()`;
    - `Dialog`: the markup of FEATURE.md → UI plus the escaped `data-*` the JS will read; `DEFAULT_DAYS` 90 behind `dovira_city_popup_days`;
    - `bootstrap.php` hooks it on `wp_footer`.
  - Local check: one dialog on `/news/`, an article, `/ru/blog/` and a ru article, none elsewhere. Theme tests 92 → 123, 141 files linted.
- Shared code:
  - `functions.php`: one `require_once` after search-stats.
  - `inc/utils/polylang-string-translations.php`: four strings appended, keyed in Ukrainian; `core`'s registrations are unchanged.
- Decisions:
  - Settled in the plan (Question 1, B): the buttons use `Харків` / `Київ`, not the unused and untranslated `kharkiv` / `kyiv`. Polylang keeps one translation per text, so their ru values already exist.
  - `Pages` takes `?bool $polylang` for testing. It is now a TECH-STACK ANTI-PATTERNS line about Brain\Monkey and `function_exists()`.
  - The theme `CLAUDE.md` now says new strings are keyed in Ukrainian.
  - The markup's attribute names are the Step 3 contract: `data-city-popup-choice`, `data-city-popup-close`, `data-targets` JSON.
- Open:
  - **After the next hand deploy, on each production:** type the ru values `Какой город вас интересует?` / `Закрыть` in Languages → Translations. They are local DB only.
  - Locally `Київ` is not a `service-city` term; its ru value `Киев` is stored anyway.

## 2026-09-23 — [city-popup] Sprint 1 Step 1 — Delta-audit and Vitest in the gate
- Changed:
  - The theme has a Vitest suite. vitest `^3.2` (3.2.7, on the theme's Vite 5.4.19) is in `package.json` `devDependencies` with `npm test`.
  - `vitest.config.js`: `node` environment, `tests/js/**/*.test.js`, the `@scripts` alias, and `expect.requireAssertions`, so a test that asserts nothing fails.
  - `tests/js/smoke.test.js` imports `core`'s `toggle-cities.js` through the alias.
  - `bin/check.sh` has six stages: Vitest runs after the theme's PHPUnit. Before any stage it stops without `node`/`npm`, runs `npm install` when `node_modules/` is missing, and checks that Vite loads on this OS.
  - `npm run build` rebuilds `assets/` byte-identical. No site code changed.
- Shared code:
  - The theme's `package.json`: the Vite build of `core` and `search-stats` still builds.
  - `bin/check.sh`: it gates every feature's commits and must now run on the host. `ddev exec bash bin/check.sh` stops before stage 1 while `node_modules/` is the host's darwin install.
- Decisions:
  - New DECISIONS entry "The gate runs on the host; before stage 1 it checks that Vite loads on this OS". It is plan Question 1, resolved A. It supersedes the Vitest entry's "(the DDEV web container has them)".
  - Settled in the plan: `requireAssertions` for TESTING's asserts-nothing rule, and the smoke test at the `tests/js/` root.
- Open:
  - **For Step 2's plan:** the Polylang strings `kharkiv` / `kyiv` are untranslated (uk and ru return the key). The city names live in the `Dovira: Cities` strings (`Харків` → `Харьков`, `Київ` → `Киев`), while Step 2 says its buttons reuse `kharkiv` / `kyiv`.
  - **For Step 3:** `app.js` awaits its 14 imports in one IIFE with no `try`/`catch`, so one throw stops every module after it. The existing `data-city` sits on `city-toggle` buttons and `li`s (employees, vacancies blocks), so the switcher's selector must be `a[data-city]`.
  - TECH-STACK → Check command still says "111 files today" for `php -l`; the gate counts 134.

## 2026-09-23 — [adhoc] — Playbook v1.17 → v1.25
- Changed: `.claude/commands/` (`plan-step`, `do-step`, `close-step`, `fix-step`, `adhoc`) and `templates/*.md` copied from the playbook at v1.25. A step is now verified on its task branch before `/close-step`, and its state reads `awaiting verification`. In root `CLAUDE.md`, Core rules and Step protocol are word for word from the template and the header says v1.25. The Documentation table names CONVENTIONS and drops the `SPRINT-N-CLOSE.md` and `LEARNINGS.md` rows, and the Git model ends with the template's deploy sentence. `docs/TECH-STACK.md` gets the new ANTI-PATTERNS comment and a CONVENTIONS section (`none yet`). The header comments and entry formats of WORKLOG, LEARNINGS and DECISIONS, and `docs/features/README.md`, now come from the playbook. No application code changed.
- Unchanged on purpose: `DATA-MODEL.md`, whose playbook comment already matched; its extra Adoption note is project text. No `SPRINT-*-PLAN.md` said "implemented, awaiting close", and `close-sprint.md` was already gone.
- Decisions: —
- Open: the existing LEARNINGS entries keep the old format (Incident / Root cause / Transferred to playbook) under the new playbook-only header, and the retro decides their fate. Root `CLAUDE.md` says `main` in the template sentence and `master` in the Deploy and Git-model slots, since local `master` tracks `origin/main`. search-stats `FEATURE.md` and `SPRINT-1/2.md` still carry `playbook: v1.21` markers.

## 2026-09-23 — [search-stats] Sprint 2 Step 3 — The three blocks in the message
- Changed: the morning report now carries the search blocks.
  - `Renderer::blocks()` writes FEATURE.md → UI: up to three blocks, `—` for an empty list, no block for an empty level. Queries are cut at 40 characters plus `…`. Titles come from the Ukrainian post through `pll_get_post()`, or `(видалено)`. Counts are plain digits.
  - `bootstrap.php` hooks `Renderer::add_to()` to the plugin's `gatb_extra_blocks`, only when `GaTelegramBridge\Plugin` is loaded.
  - Theme tests 83 → 92. 134 files linted.
- Shared code: none changed. The theme now consumes the plugin's public filter, and the plugin itself is untouched.
- Decisions:
  - DECISIONS "Values in a Telegram message are escaped with double encoding, never with `esc_html()`", plus a TECH-STACK ANTI-PATTERNS line and a LEARNINGS entry. The step text said `esc_html`, but WordPress keeps `&nbsp;`/`&copy;`, and Telegram refuses them. One public search could have made the report unsendable, and Brain\Monkey's stub would have hidden it.
  - Settled in the plan: the 40-character cut; stored titles are decoded before escaping; `BootstrapFilterTest` tests the callback, since `bootstrap.php` is never loaded in tests.
- Verified locally with seeded rows, then deleted:
  - the real message, rendered from the shell, has the three blocks between the devices block and the link;
  - the Russian page 1630 prints `Послуги`, and a missing post prints `(видалено)`;
  - `&nbsp; <b> &copy;` prints as text, and the 40-character cut is exact;
  - *Preview* was read element-only, with no screenshot;
  - an empty table leaves the plugin's message alone;
  - with the plugin skipped, the theme hooks and loads nothing.

  *Send now* was not pressed.
- Open (the sprint boundary is the developer's):
  - Hand deploy `master` → Kharkiv, merge `master` → `kyiv` → Kyiv. That carries theme and plugin 0.3.0 and the Sprint 1 checks (the table is created, one real search per level). Then the first morning report on each install.
  - Rotate the local service-account key.
  - Decide whether to name the site zone "Київ".
  - `/adhoc` candidates: the plugin still escapes GA labels and page titles with `esc_html()`; `search.php:78` reflected XSS; `wp is not defined`.
  - 20 LEARNINGS entries are `pending` for the retro, four of them from this sprint.

Sprint 2 complete — all steps closed, search-stats/sprint-2-report merged into main (`master`, simple git model)

## 2026-09-23 — [search-stats] Sprint 2 Step 2 — Aggregation: top-5 per level for yesterday and for 28 days
- Changed: the reading side of the daily report, in `inc/features/search-stats/`. Nothing calls it yet; Step 3 hooks it into `gatb_extra_blocks`.
  - `Periods` turns a clock into yesterday and the 28 calendar days ending with it. The bounds are half-open UTC edges of whole days in `wp_timezone()`, so a clock-change night is 23 or 25 h.
  - `Repository::top()` runs one query per level and period: `GROUP BY query_text, context_id`, ordered by count, then latest search, `LIMIT 5`. It returns `TopQuery` objects; `nothing_found` = `MAX(results) = 0`.
  - `Stats::build()` fills six lists in `SearchStats`, with no cache.
  - Theme tests 63 → 83. 131 files linted.
- Shared code: `tests/WpdbDouble.php` gains `get_results()`, answering from a `$results` queue and recording `$selected`. Only `search-stats` tests use it, and nothing existing changed. No template, JS or `core` file changed.
- Decisions: none new in DECISIONS.md. Settled in the plan:
  - the level names come from `RecordController`'s constants;
  - "28 days" is the 28 calendar days ending yesterday, as the plugin counts them;
  - readonly promoted properties, but not readonly classes, since production runs PHP ≥ 8.1 because of the plugin.
- Verified locally with 13 seeded rows placed around the period edges (seeded, then deleted):
  - a row at yesterday's local midnight is in, and one at today's local midnight is out;
  - rows from 30 days back and from today are in no list;
  - on a tie, the newer search comes first;
  - results 3 then 0 is not flagged, and 0 then 0 is.
- Open:
  - The site's zone has no name: `gmt_offset` 3, no `timezone_string`, locally and in the committed `mysql.sql`. `wp_timezone()` is therefore `+03:00` with no DST, so in winter "yesterday" would run 23:00–23:00 Kyiv time. Naming the city in Settings → General on both installs is the developer's call; it also moves the plugin's send time.
  - The collation `utf8mb4_unicode_520_ci` groups `ґ`/`г` and `ё`/`е` as one query; this is documented, not changed.
  - The plan's claim about `level_created_at` was not checked with `EXPLAIN`. On the empty local table MariaDB chose `created_at` (LEARNINGS 2026-09-23). Read it with Step 3 on real data.

## 2026-09-23 — [search-stats] Sprint 2 Step 1 — Plugin 0.3.0: the `gatb_extra_blocks` filter and the length guard
- Changed:
  - The plugin `ga-telegram-bridge` is **0.3.0**.
  - `MessageRenderer` applies `gatb_extra_blocks` (`array()`, `Report`). Added HTML blocks are printed after the plugin's own and before the GA link, untouched. A non-array return is ignored, and non-string or blank entries are dropped.
  - `compose()` drops the last added block while the text as Telegram counts it is over `TelegramClient::MAX_TEXT_LENGTH` (4096), and returns how many it dropped; `render()` is its HTML. The count is UTF-16 units, with tags stripped and entities decoded, measured before `gatb_message_html`.
  - `Runner` adds one plural sentence to the log line of a sent or refused run that lost blocks. `.pot` 131 → 132 entries, uk `.po`/`.mo` rebuilt.
  - Readme: 0.3.0 changelog and FAQ, ASCII only. Tests 297 → 309.
- Shared code:
  - Only the plugin, whose public surface gains its third filter. Consumers: `ga-telegram-bridge` itself, and `search-stats` from Step 3.
  - With nothing hooked, the message is byte-for-byte 0.2.0's. No theme file changed.
- Decisions: none new in DECISIONS.md. Settled in the plan:
  - UTF-16 units, which never undercount what Telegram shows;
  - measure before `gatb_message_html`;
  - the count travels out through `compose()`, not through state;
  - the note goes on refused runs too;
  - the unreleased GA link from the 2026-09-16 adhoc goes into the 0.3.0 changelog.

  Settled in the tasks, from the gate: a filter's return goes through a helper typed `mixed` (`as_blocks()`, like `as_report()`), because phpstan-wordpress takes the hook docblock as the return type.
- Verified locally:
  - live render and *Preview*: the probe blocks sit between the devices block and the link, and a 5 000-character block is dropped (`dropped=1`);
  - the three uk plural forms;
  - the settings screen shows 0.3.0.

  *Send now* was not pressed: it posts to the configured chat, so it is §7 of the guide.
- Open:
  - **Rotate the local install's service-account key.** A whole-page screenshot of Settings captured part of it (LEARNINGS 2026-09-23, a repeat of 2026-09-10).
  - Preview shows `&amp;` as `&`, because `esc_html()` does not double-encode. This predates the step; candidate for `/adhoc`.
  - The `.pot` header still says 0.2.0.
  - Both productions get 0.3.0 at the sprint-boundary deploy.

## 2026-09-23 — [search-stats] Sprint 1 Step 4 — Recording from the browser on all three levels
- Changed:
  - All three searches are now recorded from the browser by `source/scripts/features/search-stats/record.js`, through Step 3's route.
  - Header search: `search.php` prints the query and `ResultsCount::shown()`, which counts what the page lists: price rows, top-level services, posts, pages, employees. `recordSiteSearch()`, called by `app.js`, sends it once per results page, and nothing for an empty query.
  - The two filters: `debouncedRecorder()` sends after 1500 ms of rest or on blur, at least 3 characters, never the value that input sent last. The context comes from `data-search-stats-context` on the input.
  - Chrome sends through `sendBeacon`; `fetch(keepalive)` is the fallback.
  - `assets/` was rebuilt twice, and a fresh build reproduces it byte for byte.
  - Theme tests: 58 → 63. 124 files linted.
- Shared code, all `core`, each change additive, with the existing lines unchanged:
  - `search.php` gains two attributes on its results section;
  - `app.js` gains one import and one call;
  - the `services` block template and `single-service.php` gain one attribute each;
  - `services-search.js` and `init-service-price-lists.js` gain one import and one call each.
- Decisions:
  - DECISIONS "Each filter's input carries the id of the post it searches in" amends the old "templates need nothing" clause. That was plan Question 1, approved as recommended.
  - Resolved in the plan by precedence: repeats are compared with the **last** value sent (DECISIONS), not with every value; FEATURE.md was reworded to match.
  - TECH-STACK ANTI-PATTERNS: no PHP-side recording.
- Verified locally in Chrome:
  - one row per search on each level, with contexts 12 (page) and 18 (service), and the Russian page printing 1630;
  - blur sends at once and cancels the running pause;
  - a retyped value, the reset button and an empty `?s=` send nothing;
  - `curl` of results pages leaves no row;
  - the filters still filter.
- Open:
  - The production check is repeated on each install after the sprint-boundary hand deploy, with the test rows deleted afterwards.
  - Seen, not caused here: every page logs `wp is not defined`. `starter_theme_defer_scripts()` defers `wp-i18n`, whose inline `-after` script then runs first. Candidate for `/adhoc`, as is `search.php:78`.

## 2026-09-23 — [search-stats] Sprint 1 Step 3 — The REST route that records a search
- Changed:
  - `POST dovira/v1/search-stats/record` is live: public, reads the JSON body only, and is the only writer of `{prefix}dovira_search_queries`.
  - `RecordController` checks everything before its one write: `level`; the query after normalization (1–100 characters for `site`, 3–100 for the filters); for the two filters, a `context_id` that is a published post (a `service` post for `service`); `results` required for `site` and refused on the other levels.
  - Answers: `204` with no body, `400` `WP_Error` with no row, `500` when the insert fails.
  - `Normalizer` is the one place text is normalized. `Repository::insert()` stores `created_at` in UTC.
  - Theme tests: 15 → 58. 122 files linted.
- Shared code:
  - `inc/rest-api.php` gains the controller at the end of the `rest_api_init` closure. `core`'s Telegram and Questionary routes are unchanged and still answer.
  - The theme test harness: `tests/bootstrap.php` now loads five WordPress REST classes from the committed core, and `WpdbDouble` records `insert()`.
- Decisions: none new in DECISIONS.md. Settled in the plan:
  - a failed insert answers 500, as the Questionary route does;
  - `context_id` and `results` must be JSON integers;
  - a `results` key sent with a filter level is refused, even when it is `null`;
  - `context_id` must be above 0 before `get_post_status()` is called, because `get_post( 0 )` falls back to the global post.
  - FEATURE.md → Interfaces now names the error body and the 500.
- Verified on the local install:
  - one row per level, stored in UTC;
  - nine refusals (bad level, short query, page as a service, draft, stray or missing results, form body, malformed JSON, GET), none of which wrote a row;
  - a 500 with the table renamed away, which did not recreate it.
- Open:
  - Step 4 must send `context_id` and `results` as numbers, not strings.
  - Whether production answers through whatever sits in front of `/wp-json/` is checked with Step 4's production search at the sprint-boundary deploy.
  - `search.php:78` (the reflected XSS) is still waiting for an `/adhoc`.

## 2026-09-23 — [search-stats] Sprint 1 Step 2 — Feature bootstrap, the table and the purge
- Changed:
  - The feature is registered: one line in `functions.php`, plus `inc/features/search-stats/bootstrap.php`.
  - `Schema` creates `{prefix}dovira_search_queries` (six columns, keys `level_created_at` and `created_at`) with `dbDelta()`. It runs on `after_switch_theme`, and on `init` only while the autoloaded option `dovira_search_stats_db_version` is behind `VERSION = 1`. The version is written only when dbDelta leaves no error.
  - `Purge` registers the daily `dovira_search_stats_purge` event on `init` when it is absent, and deletes rows whose `created_at` (UTC) is older than `apply_filters( 'dovira_search_stats_retention_days', 90 )` days, never fewer than 29.
  - Theme tests: 1 → 15. 117 files linted.
- Shared code:
  - `functions.php` (one feature line, loaded by `core` and `search-stats` on every request).
  - `tests/bootstrap.php` (defines `DAY_IN_SECONDS`).
  - A new shared test double, `tests/WpdbDouble.php`.
  - No `core` template, route or data changed.
- Decisions: none new in DECISIONS.md. Settled in the plan:
  - The purge hook takes 0 arguments, because `do_action()` without arguments passes `''` to `?int $now`.
  - Tests load the code under test by path, never through a new PSR-4 entry, because the gate would not refresh an existing `tests/vendor/` autoloader (TESTING.md → Rules).
  - `level` and `query_text` are `NOT NULL`.
- Verified on the local install from a dropped table:
  - one page load created the table, the version (autoload `on`) and the event;
  - a second dbDelta is a no-op;
  - the purge removed a 100-day row and kept an 89-day one;
  - the retention reads `90 29 120` for no filter, a filter of 5 and a filter of 120.
- Open: whether both productions create the table on the first request after the hand deploy (the database user needs CREATE), checked at the sprint-boundary deploy. Nothing writes rows until Step 3's route.

## 2026-09-23 — [search-stats] Sprint 1 Step 1 — Delta-audit and the theme's test suite in the gate
- Changed:
  - The theme has a unit suite in `wp-content/themes/dovira/tests/`, its own dev-only Composer project: PHPUnit 12.5.35, Brain\Monkey 2.7.0, platform PHP 8.3, `failOnRisky`, and one smoke test. Its `vendor/` is gitignored and its lock uncommitted.
  - `bin/check.sh` gains stage 5, `PHPUnit (theme dovira)`, and installs that tooling when `tests/vendor/` is missing.
  - Green on the host and in DDEV: 297 plugin tests, 111 theme files linted, 1 theme test. It fails when the smoke test's assertion is removed.
  - The audit's list of touchpoints for Steps 2–4 is in `SPRINT-1-PLAN.md`.
- Shared code: `bin/check.sh` (gates every commit of `core`, `ga-telegram-bridge`, `search-stats`), the theme `.gitignore`, and a new theme-wide `tests/` directory, where later theme features' tests go too. The theme's `composer.json` and its committed `vendor/` are untouched. Nothing the site loads changed.
- Decisions:
  - DECISIONS "The theme's test tooling is its own Composer project in `tests/`" amends one clause of the 2026-09-22 entry. The step text assumed the theme's `vendor/` was gitignored, but it is committed and loaded on every request, so dev packages in the theme's `composer.json` would ship or break every page.
  - Chosen at `/plan-step` as recommended.
  - TECH-STACK ANTI-PATTERNS gained the matching line, and LEARNINGS an entry.
- Open:
  - `search.php:78` echoes the search query unescaped (reflected XSS, confirmed locally). It goes to `/adhoc`, not this sprint.
  - Step 4 must count only the results `search.php` actually shows.
  - Whether the hand deploy leaves `tests/vendor/` behind is checked at the sprint-boundary deploy.

## 2026-09-16 — [adhoc] [ga-telegram-bridge] — The report ends with a link into the GA4 property
- Changed: `MessageRenderer` closes every report, after its last block and one blank line, with `🔗 <a href="https://analytics.google.com/analytics/web/#/p{property_id}/reports/intelligenthome">Детальніше в Google Analytics</a>`; the failure notice has none. The property id is URL-encoded as `GaClient` encodes it, which is what makes the escaping real — the `esc_url` test stub escapes neither quotes nor brackets. One new string (`.pot` 130 → 131), a readme FAQ entry on who can open the link, and 294 → 297 tests.
- Shared code: none of the theme, no gate config. `MessageRenderer` now reads one setting, the property id — its docblock said "no settings" and no longer does. The `gatb_report_data` payload is untouched: the id comes from `Settings`, not from the `Report`.
- Decisions: DECISIONS "The message ends with a link into the GA4 property" (2026-09-16), written by the developer and committed with the code. Settled inside the task: no guard for an empty property id, because no report can be built without one.
- Verified on the local install, sending nothing: the rendered report ends with one blank line and the link in Ukrainian with `p533779496`; `render_failure()` has no link.
- Open: production is still 0.2.0 without the link until the next hand deploy — no version bump or changelog entry was asked for, so `master` and the deployed 0.2.0 now differ; `kyiv` gets `master` merged in with that deploy. LEARNINGS gained an entry: the plan's list of tests the change breaks came from one grep and missed two.

## 2026-09-16 — [ga-telegram-bridge] Sprint 3 closed
- Merged: simple git model, so the three step branches went straight into `master` (`7d338fe1`, `b4ce8e03`, `932f2715`), and `master` is merged into `kyiv` (`bc1be64b`). `bin/check.sh` exit 0 on both: `OK (294 tests, 1060 assertions)`, PHPStan level 8 no errors, 108 theme files linted — and "green" now excludes a test that asserts nothing, since `failOnRisky` went in with Step 1.
- Deployed: both productions by hand, and the morning report on each install arrived carrying the 28-day sparkline — confirmed by the developer on 2026-09-16. The owner now sees the trend without opening anything, which was the sprint's goal, and the plugin is 0.2.0 on both.
- Carried: the October clock change (2026-10-25/26) — the date is five weeks out, so the run-log rows confirm it at the next boundary, as that item's own wording provides. The mechanism is proven by a fixed-clock test over the real nights and by an event put an hour early and corrected by one run on the local install.
- Open beyond the Definition of Done: fifteen LEARNINGS entries still `pending` for the retro, and three contradictions `SPRINT-3-CLOSE.md` lists — the screen registry, `Requires at least: 7.1` versus "any WordPress site", and `origin/main`, which is now 24 commits behind `master` while two documents call it unused. `FEATURE.md` → Roadmap ends here: everything beyond Sprint 3 is "Later (not planned)".

## 2026-09-16 — [ga-telegram-bridge] Sprint 3 Step 3 — Re-anchor the daily event after every scheduled run
- Changed: `Scheduler::run_daily()` registers the next `gatb_daily_report` from the configured local time when it ends, in a `finally`, instead of leaving it to WordPress's fixed 86 400 s interval — so the report keeps its time of day across a clock change with nobody re-saving the settings. Only `DAILY_HOOK` is cleared, so a retry the same run booked survives; *Send now* and a retry never re-anchor. `reschedule()` takes the optional clock the rest of the plugin's entry points take. The plugin is **0.2.0** (header and the readme's `Stable tag`). 288 → 294 tests.
- Shared code: none of the theme, no gate config. Inside the plugin only `Scheduler` changed; `Runner` was not touched, and `reschedule()`'s new parameter is optional, so every existing caller behaves as before.
- Decisions: none new — DECISIONS "The daily event is re-anchored after every scheduled run" (2026-09-16) is what this implements, and its consequences are now true. Settled inside the task: the re-anchor sits in a `finally` so a run that fails in a way `Runner` does not catch still leaves a schedule behind; the clock parameter follows the file's own convention rather than stubbing `time()`, which Brain\Monkey cannot do.
- Verified on the local install without sending anything: the daily event was put an hour early — what a clock change leaves behind — and one run moved it back to 09:00, with the date guard stopping the report (log rows 7 → 7) and exactly one event registered afterwards. The command is §2 of the guide and prints what the guide says it prints.
- Open: the real night of **2026-10-25** is the only proof that matters and it belongs to the sprint's Definition of Done, after the deploy. LEARNINGS gained an entry: a number this plan asserted (an interval of 23 h) was true of the production scenario but not of the test the plan asked for, and the gate caught it on the first run.

## 2026-09-16 — [ga-telegram-bridge] Sprint 3 Step 2 — The sparkline in the message
- Changed: new pure `src/Sparkline.php` — one block character per value, scaled between the series' own ends rather than from zero, a flat period (all zeros included) drawn at mid height, `null` or empty drawn as nothing. `MessageRenderer::visitors()` gains a fourth line under *За 28 днів*: `<code>{28 chars}</code> {min}–{max}`, no heading and no blank line of its own. `readme.txt` describes the line and opens a `0.2.0` changelog. 277 → 288 tests.
- Shared code: none of the theme, no gate config. Inside the plugin only `MessageRenderer::visitors()` changed; the `gatb_report_data` and `gatb_message_html` filters are untouched, and a report built by Sprint 2 code still renders — the line is added only when `visitors_by_day` is there.
- Decisions: none new in DECISIONS.md; the sparkline was decided on 2026-09-16 and this step implements it. Settled inside the tasks: the `<code>` wrapper stays outside the translated string (markup is not a translator's business), leaving one new string — the range format; and the empty-series guard tests the array rather than the rendered string, which is what PHPStan can prove and what keeps `min()` off an empty array.
- Verified on the local install by rendering the real message: the line sits directly under *За 28 днів* as `<code>▅▄▁▃▂▆▇▆▂▅▇▅██▆▄▅▂▁█▆▇▆▄▄▇▄█</code> 43–77`, in Ukrainian, with the blank line after it being the block break. The preview, a real *Надіслати зараз* and a phone screenshot are §2–§3 of the guide.
- Open: how the row draws in the owner's own Telegram client — different clients pick different monospace fonts, and the first morning after the deploy is the only real answer. The changelog says 0.2.0 while the header still says 0.1.0; Step 3 bumps it.

## 2026-09-16 — [ga-telegram-bridge] Sprint 3 Step 1 — Trend data: block `trend`, the daily-visitors request and `Report::visitors_by_day`
- Changed: `Settings` gains a sixth block `trend` and a second block merge — a stored row that does not name a block now takes its default, so an install configured in Sprint 2 finds `trend` on, while the form keeps "an unticked box is off" in its own `submitted_blocks()`. `ReportBuilder` asks a seventh report (`activeUsers` by `date`, 28 days, ordered by the dimension, limit 28; 5 + 2 requests, still two calls) and parses it by day into `Report::$visitors_by_day` (`array<string,int>`, `Y-m-d`, oldest first, a missing day is 0). Screen `Settings` shows the sixth checkbox with a description; two new strings translated. `failOnRisky="true"` closes the gate hole Sprint 2 deferred. 269 → 277 tests.
- Shared code: none of the theme. Inside the plugin the `gatb_report_data` filter payload gains `visitors_by_day` — the plugin's public surface, recorded in `FEATURE.md` → Interfaces; nothing moved, one readonly property was appended.
- Decisions: DECISIONS "The tests' pinned clock belongs to the GA recordings" — the trend report is the first fixture whose rows are calendar dates, so `NOON` moved to the recording day (2026-09-16 12:00 UTC, report date 2026-09-15) rather than re-recording call-1 or synthesising dates. Chosen by the developer mid-step, after the step was stopped.
- Verified on the local install, whose settings were last saved in Sprint 2: the stored row still lists five blocks and `Settings::blocks()` returns six with `trend => true`; a live `ReportBuilder::build()` printed 28 ascending days, 2026-08-19 → 2026-09-15, min 43 max 77, sum 1761 against a 28-day figure of 1520 (a daily sum is not a period total, by design).
- Open: the message is untouched — the sparkline is Step 2, and the guide checks that nothing leaked into the visitors block. The Ukrainian description says «Спарклайн»; if that reads badly it is one word in the `.po` plus a `make-mo`. LEARNINGS gained an entry: the plan read the code and the tests but not what the fixtures silently assume, and a cost quoted to the developer mid-step was reasoned rather than checked.

## 2026-09-16 — [ga-telegram-bridge] Sprint 2 closed
- Merged: simple git model, so the four step task branches went straight into `master` (`818a8da`, `2e071b6`, `320f147`, `79967be`), pushed to `origin/main` at `730ef5a`, and `master` is merged into `kyiv` (`06fc831` remote, `7b057c9` local). `bin/check.sh` green on `master` at `0cfb3d3`: exit 0, `OK (269 tests, 854 assertions)`, PHPStan level 8 no errors, 108 theme files linted.
- Deployed: both productions by hand, the two constants in each `wp-config.php`, and the owner received the Kharkiv and Kyiv reports on two consecutive mornings — confirmed by the developer on 2026-09-16, which ticks the last two Definition of Done items (5/5). The plugin has now run by schedule on both installs.
- Carried: nothing as a Definition of Done item. Left standing and named in `SPRINT-3.md` → Risks: the screen registry (`docs/DESIGN.md` → Screens lists neither plugin screen while DECISIONS "No UI design phase…" forbids DESIGN.md changes), GA's own English labels (deferred again in Sprint 3's Out of scope), the local install's secret rotation, and Contradiction 5 — `master`'s upstream is `origin/main` while DECISIONS calls `origin/main` unused, to settle before the Sprint 3 boundary.
- Open: the retro over `SPRINT-2-CLOSE.md` has not run — its eight LEARNINGS entries, and five left from Sprint 1, are still `Transferred to playbook: pending`. `master` is three commits ahead of `origin/main` (docs and commands only).

## 2026-09-15 — [adhoc] — Playbook v1.14 → v1.17
- Changed: `.claude/commands/` copied from the playbook (new `/close-sprint`; `close-step`, `do-step`, `fix-step`, `plan-step` updated) and `templates/` added at the root. In root `CLAUDE.md`, Core rules (9 → 6) and Step protocol are now word for word from the template without "(PLAYBOOK CORE)", the header says v1.17, the `Origin:` and developer-reviewed `Verification:` lines are gone, and the Git model says deploys happen at the sprint boundary via `/close-sprint`. Features keeps only the router sentence and the table. The rule numbers in the TECH-STACK, DATA-MODEL and WORKLOG header comments now read 1/5/6. `bin/check.sh` passes.
- Decisions: —
- Open: the Definition of Done boxes in ga-telegram-bridge `SPRINT-1.md` and `SPRINT-2.md` are all unticked, and under v1.17 `/plan-step` for Sprint 3 needs `/close-sprint` first. "core rule N" citations in DECISIONS, LEARNINGS and the sprint files still use the v1.14 numbers, and so does `PRODUCTION-CHECKLIST.md` ("core rule 6" is now 3). This file's header still doesn't name `/close-sprint` as a writer. `kyiv` gets `master` merged in by hand.

## 2026-09-10 — [adhoc] [ga-telegram-bridge] — Report format: spaced sections, icons, top pages linked and named by their post
- Changed: `ReportBuilder` groups both top-pages requests by `pagePath` alone and names each row by the post `url_to_postid()` finds at that address, trusted only when its permalink is that address (otherwise the path); new `ReportBuilder::page_url()`. `MessageRenderer` links each page, sets the printed blocks apart with one blank line, puts an emoji before every heading (👥 📄 📅 🧭 📍 📱, outside the translated strings — no `.pot`/`.mo` change) and lists cities and devices one row per line; sources keep their line. Call-1's two pages reports re-recorded against the live property; new `tests/SitePosts.php`; 265 → 269 tests.
- Decisions: DECISIONS "Top pages are counted by path and named by their post" — supersedes "labelled by `pageTitle`" and settles the duplicate-path item both sprint closes deferred (the home page had taken places 1 and 2 of the 28-day five).
- Verified on the local site against the live property: the rendered message and the admin *Попередній перегляд* both show the new format, and all six links open their pages. Nothing was sent to Telegram.
- Open: how the links and spacing look in a real Telegram client — *Надіслати зараз*, or the first scheduled morning after the deploy; merging `master` into `kyiv` and both production deploys are manual. A translated page whose slug WordPress maps to the other language is labelled by its path. A browser screenshot of screen `Settings` captured the dev install's key and token (LEARNINGS) — rotating them is now more pressing.

## 2026-09-10 — [ga-telegram-bridge] Sprint 2 Step 4 — Production readiness on both Dovira installs
- Changed: screen `Settings` now names the build it is running — `Версія плагіна 0.1.0`, read from the plugin header (`Plugin::version()`), printed once above the run log and never per row — and links into `readme.txt` from the four sections that raise a question (Google → Installation 1, Telegram → 2, Розклад → 5, Журнал запусків → the FAQ). New `docs/features/ga-telegram-bridge/PRODUCTION-CHECKLIST.md`: sections A–F worked through once per install, with `ARCHITECTURE.md` → Environments recording the same shape. 5 new tests, 265 in all; five new strings translated.
- Shared code: none of the theme, no gate config. Inside the plugin only `Admin` and `Plugin` gained methods; four existing tests learned to stub `get_file_data`/`plugins_url` because the run log now calls them.
- Decisions: none new in DECISIONS.md. Settled in the tasks: the version is read, not stored (a constant beside the header would be the second copy the next-run decision already refused), and the run log gains a line rather than a seventh column, since the step asks for no DATA-MODEL change and the six columns are deliberate.
- Verified on the dev site, with the screen open in a browser: both secrets were moved into DDEV's `wp-config.php` — copied inside the container, never printed, the stored values left as a fallback — and *Перевірити GA* (property 533779496, Europe/Kiev) and *Перевірити Telegram* both still passed from the constants. That is the checklist's riskiest line rehearsed before either production reads it, and it is the first time the constants path has run outside unit tests.
- Found by clicking the links, not by testing them: this server serves `readme.txt` as `text/plain` with no charset, so the browser guessed a Cyrillic codepage and 28 typographic characters became mojibake. The readme is ASCII now (`a4c1d28`), the plugin's `CLAUDE.md` says why, and LEARNINGS has the rule: a target the UI points at is opened and read, not asserted.
- Open: **both production installs** — sections B–E of the checklist and the two consecutive mornings are the sprint boundary's, and they are the sprint's Definition of Done. The dev install now keeps its secrets in both places; clearing the stored copies waits for a rotation (`spike/` and the key file went at the Sprint 1 boundary, so that row is the only copy on this machine). This tick closes Sprint 2: `SPRINT-2-CLOSE.md` is the handoff.

## 2026-09-10 — [ga-telegram-bridge] Sprint 2 Step 3 — Lifecycle, readme, translations
- Changed: new `uninstall.php` (the three options, the cached Google token and both cron events, removed when the plugin is deleted; deactivation still takes only the schedule) with `UninstallTest` — 5 tests, 260 in all — and `readme.txt` rewritten into the WordPress readme format with the Google Cloud and Telegram walkthroughs, the two `wp-config.php` constants, a crontab line for `DISABLE_WP_CRON` installs, an FAQ and a real changelog.
- Shared code: none of the theme. One project-level change inside the plugin: `phpstan.neon.dist` lists its paths file by file, so `uninstall.php` was added there — without it the new file would have been the only source file outside static analysis.
- Decisions: none new in DECISIONS.md. Settled inside the tasks: `uninstall.php` runs with the plugin unloaded, so it spells its option names out and the test holds each literal against the class constant; cleanup is single-site, like the rest of the plugin; the version stays 0.1.0 and the changelog entry now describes what 0.1.0 contains, because packaging is out of scope.
- Verified on the dev site: a plain HTTP request to `uninstall.php` returned an empty 200 and deleted nothing; deactivation kept all three rows and took both events; `wp plugin uninstall --skip-delete` left no `gatb_` option, no transient and no cron event — only the temporary backup row this session made, which the plugin does not own — and everything was restored afterwards, including the five log rows.
- **The report went out by itself for the first time**: the newest log row reads `cron · 2026-09-09 · Надіслано · #1`, delivered by the schedule with nobody pressing anything. Two consecutive mornings on the production installs are still Step 4 and the sprint boundary.
- Open: the readme is only proven by a setup someone runs from it without knowing the answers — §5 of the verification guide, and the one thing this step cannot self-check. LEARNINGS gained two entries for the retro: a test that asserted nothing still passed the gate (`failOnRisky` is not set), and a plan file list that again missed a config the gate reads.

## 2026-09-09 — [ga-telegram-bridge] Sprint 2 Step 2 — Retries and the failure notice
- Changed: `Runner` (a failed scheduled run books another attempt an hour later while the day has attempts left; the last one sends `MessageRenderer::render_failure()` to the chat as a best effort, resets the counter and leaves the day unsent; a retry whose day the property has already left behind reports that day instead of another one), `Scheduler` (`schedule_retry()`, `run_retry()`, and both hooks cleared with `wp_unschedule_hook()`), `RunLog::reset_attempt()`, `TelegramClient` (a 429 naming a wait of at most 30 s is waited out once inside the same run) and the `Максимум спроб` description, which now says attempts rather than repeats. 17 new unit tests, 255 in all; three new strings translated.
- Shared code: none of the theme, no project tooling. Inside the plugin `Runner::run()` gained a fourth parameter and `TelegramClient::send_message()` an optional injected wait; both are called with the same arguments as before by everything that existed.
- Decisions: DECISIONS "Only the schedule retries, and a retry cannot outlive the day it was booked for" — *Send now* counts its attempt and stops there (approved as recommended when the plan was approved), and a retry that finds the property's day has turned gives that day up rather than sending another day's numbers under its date, because making the GA ranges absolute would reopen a fixed decision.
- Found in core while planning, not after: `wp_clear_scheduled_hook()` matches the arguments an event was registered with, so it would have walked past a retry carrying its date — deactivation now uses `wp_unschedule_hook()`, which `uninstall.php` in Step 3 needs too.
- Verified on the dev site, which is configured now: a broken property id with two attempts gave one `Розклад` failure, a `gatb_retry_report` booked an hour out carrying `2026-09-08`, then a `Повтор` row at attempt 2 whose notice really arrived in the Telegram chat, with the counter back at 0; a failed *Надіслати зараз* booked nothing, and a pending retry did not survive deactivation. The install was put back and the daily event re-anchored at 09:00.
- Open: the delivery of a **scheduled** report is still unproven end to end — the two consecutive real mornings on both production installs stay Step 4 and the sprint boundary. The daily event drifts by an hour across a DST change until the settings are saved again (retro or `/adhoc`). The service-account key and the bot token are in `gatb_settings` in the database on dev, not in the `wp-config.php` constants, so they would travel in a `mysql.sql` dump; reading that row printed both into a session transcript (LEARNINGS), so rotating them is worth considering.

## 2026-09-09 — [ga-telegram-bridge] Sprint 2 Step 1 — Scheduler
- Changed: `Scheduler` (the next occurrence of the configured time in the site's zone, one recurring `gatb_daily_report` re-registered on every settings save and on activation, both hooks cleared on deactivation, the callback that runs `Runner` as `cron` with the date guard on, and the cron-hit note), `RunLog` (`gatb_state` gains `last_cron_hit`; state writes merge instead of replacing) and, on screen `Settings`, the Schedule section that says when the next run is due and warns when `DISABLE_WP_CRON` is set with nothing calling `wp-cron.php`. 24 new unit tests, 238 in all; four new strings translated.
- Shared code: none of the theme, no project tooling. Inside the plugin only `Plugin::boot()` and `Plugin::activate()` gained lines; `Runner` was not touched.
- Decisions: DECISIONS "The schedule is registered from the settings alone, and the next run is never stored" — `wp_next_scheduled()` is the one copy, `gatb_state.next_run` is not created, and the event is registered whatever the install holds. The date guard stays on the property's day (DECISIONS from Step 8), so `SPRINT-2.md` Step 1's "yesterday in the site time zone" is settled against the sprint text, as is the next-run column `FEATURE.md` gave screen `Run log`.
- Found on the screen, not in the tests: the first save on a fresh install scheduled nothing, because core routes a write through `add_option()` while the stored row still equals the registered default. Both actions now reschedule (commit `f3f9887`); LEARNINGS has the entry and the two rules it leaves.
- Open: the scheduled run's **delivery** is still unproven — the dev install is back at defaults and the service-account key went with `spike/` at the sprint boundary, so a forced run proves the firing, the trigger and the log row, and that row reads `Помилка`. A `daily` event drifts by an hour across a DST change until the settings are saved again: for Step 2 or the retro.

## 2026-09-09 — [ga-telegram-bridge] Sprint 1 Step 8 — "Send now" and RunLog
- Changed: `RunLog` (the options `gatb_log`, 30 runs newest first, and `gatb_state`, the day last delivered plus the attempt counter — both non-autoloaded, neither able to hold a secret), `Runner` (the one path a report takes: build → date guard → render → send → log → remember) and, on screen `Settings`, a fourth button *Надіслати зараз* with screen `Run log` under it. 28 new unit tests, 215 in all; the Ukrainian translation regenerated for the fourteen new strings.
- Shared code: none of the theme, no project tooling. Inside the plugin `ReportBuilder::build()` changed shape slightly — its short-answer check moved into a private helper so that its `@throws` tag stopped hiding `GoogleAuthException` from PHPStan — and it now passes the injected clock through to `Runner`.
- Decisions: DECISIONS "The date guard runs after the report is built, not before" — the day a report is about is the property's, and only Google's answer knows it, so guarding first would compare two calendars. SPRINT-2 Step 1 says the opposite and is listed in SPRINT-1-CLOSE.md → Contradictions.
- Verified on the screen, not only in tests (the rule Step 7's LEARNINGS entry left): with a property configured and no bot token, *Надіслати зараз* built the report against the live property, refused at Telegram, showed exactly one notice and wrote one `Помилка` row dated with the property's day.
- Open: **the delivery itself is still unproven** — no bot token or chat id exists on the dev site, so the sprint's Definition of Done ("Send now delivers the report there") is open and so is the deploy to dev. The spike directory and the service-account key are still on disk; no key has ever been committed (`git log -S "BEGIN PRIVATE KEY"` finds only test placeholders). This tick closes Sprint 1: `SPRINT-1-CLOSE.md` is the handoff.

## 2026-09-09 — [ga-telegram-bridge] Sprint 1 Step 7 — MessageRenderer and Preview
- Changed: `MessageRenderer` (a `Report` becomes the HTML message fixed by FEATURE.md → UI, plus the failure notice; the two public filters `gatb_report_data` and `gatb_message_html` are applied here for the first time and their signatures written into FEATURE.md), a third button *Попередній перегляд* in the Connection section of screen `Settings` that builds the real report and shows the message without sending it, and the plugin's Ukrainian translation — 94 of 101 strings in `languages/ga-telegram-bridge-uk.mo`. 27 new unit tests, 187 in all.
- Shared code: none of the theme, no project tooling. Inside the plugin the screen changed for every feature that might ever live here: `Admin::render_page()` no longer calls `settings_errors()`, which is now recorded in the plugin's `CLAUDE.md` → Admin.
- Decisions: none new in DECISIONS.md; "No UI design phase; message format and configurable blocks" is implemented as written, with its template corrected in the same commit where the rendering differed — the Ukrainian date reads `8 Вересня (Вівторок)` because WordPress declines and capitalises it, and a block with no rows is left out like a switched-off one. One constraint made explicit in code: Telegram accepts only four named HTML entities, and Ukrainian `number_format_i18n()` returns the string `1&nbsp;560`, so every number is entity-decoded on the way out.
- Fixed in passing, with the user's agreement: **every settings notice had been printed twice since Step 4** — wp-admin prints the notices of screens under Settings itself (`admin-header.php` → `options-head.php`), and the screen printed them again. Found by opening the page in a browser, which no unit test can do; the preview was being printed twice too, once as a mangled bold paragraph. LEARNINGS: "A screen was called finished without anyone opening it".
- Open: the message is still unproven against a real Telegram bot — no token is configured anywhere, so that waits for Step 8's *Send now*. `docs/DESIGN.md` → Screens still lists no screen of this plugin (DECISIONS forbids it for this feature) — for the retro. The spike directory and the Google key are still on disk (sprint Definition of Done). The staged `templates/*` deletions from outside the session are in none of this step's commits.

## 2026-09-09 — [ga-telegram-bridge] Sprint 1 Step 6 — ReportBuilder
- Changed: three classes, no hook and no screen — `Dynamics` (the seven-day baseline divides by seven, a change against a zero baseline is null, shares are rounded row by row), `Report` (a readonly value object whose optional blocks separate "switched off" from "on but empty") and `ReportBuilder` (six GA4 reports composed into at most two `batchRunReports` calls, parsed back into one object with shares and changes already computed). 34 new unit tests, one of them walking all sixteen block combinations.
- Shared code: none — no theme code, no hook, no option, no project-level tooling touched this time.
- Decisions: none new; DECISIONS "Report content and comparison baselines" is implemented as written. Two constraints made explicit in code and docs: the Data API takes five requests per batch call, so a full report of six cannot be one call — that is where FEATURE.md's "never more than 2" comes from; and which day the report covers is read from the property's own reporting time zone, not the server clock.
- Open: the 28-day pages block lists the same path twice when its title changed during the period (recorded in the fixture: `/` appears as two titles, eating two of the five slots) — the step fixes the dimensions as pagePath + pageTitle, so this is for Step 7 or the retro to settle. The empty-property shape is still a written fixture. The Google key and `spike/` are still on disk and were used to record this step's fixtures; they go at the sprint boundary.

## 2026-09-09 — [ga-telegram-bridge] Sprint 1 Step 5 — TelegramClient and "Check Telegram"
- Changed: `TelegramClient::send_message()` (one HTML message to one chat via `api.telegram.org`, link previews off, 15 s) with `TelegramException` and one mapped sentence per failure — a revoked token, a mistyped one, a chat that cannot be found, unreadable markup, a bot that may not post there, flood control naming `retry_after`, 5xx, and an unreachable host; a second button in the Connection section of screen `Settings` that really posts a test message. 28 new unit tests on 7 fixtures (2 recorded live — a wrong token needs no credential — and 5 written from Telegram's documentation).
- Shared code: none of the theme. Two project-level changes, both gating every feature: `bin/check.sh` and the plugin's `composer analyse` now pass `--memory-limit=1G` to PHPStan (commit `5937251`), and `phpunit.xml.dist` fixes the suite order so the class defining the `GATB_*` constants runs last.
- Decisions: none new; no fixed decision reopened. Two settled inside the tasks: the token is scrubbed out of every message because it travels in the request URL (a transport error would otherwise quote it back), and the sprint's `disable_web_page_preview` is sent as `link_preview_options` instead — the old field is no longer in the Bot API documentation.
- Open: the 200, 400, 403 and 429 responses are all written fixtures and are proven only by the manual verification with a real bot, which does not exist yet — no token is configured on the dev site. `docs/DESIGN.md` → Screens still lists no screen of this plugin (DECISIONS forbids it for the feature) — for the retro. The spike directory and the Google key are still on disk (sprint Definition of Done). The staged `templates/*` deletions from outside the session are in none of this step's commits.

## 2026-09-09 — [ga-telegram-bridge] Sprint 1 Step 4 — GoogleAuth, GaClient and "Check GA"
- Changed: `GoogleAuth` (RS256 JWT signed with the service-account key, token exchange, cache in the transient `gatb_google_access_token` for `expires_in - 60`) and `GaClient` (`batch_run_reports()`, `check_connection()`, one mapped message per failure), each with its own exception type; a *Check GA* button in a new Connection section of screen `Settings`, behind an admin-post nonce. 39 new unit tests on the six responses the Step 2 spike recorded plus two written from Google's documentation; the JWT signature is signed and verified for real against a throwaway key pair the bootstrap generates.
- Shared code: none of the theme. One project-level change: `phpstan.neon.dist` now caps PHPStan at two parallel workers (commit `e5c5cbb`) — the gate crashed on code with no errors because the worker pool scales with the CPU count. That gate covers every feature.
- Decisions: DECISIONS ""Check GA" proves the connection through the Data API, not the Admin API" — a read-only probe with the real key showed the Admin API is a separate service and is disabled in the Cloud project, so the check names the property id with the reporting time zone from the report's own metadata instead of the property's display name. One API to enable per install, not two.
- Open: the 429 quota mapping stays documented-but-not-observed, tested on a written fixture. The spike directory and the service-account key are still on disk (sprint Definition of Done). `docs/DESIGN.md` → Screens still lists no screen of this plugin, because DECISIONS forbids DESIGN.md changes for the feature — for the retro. The staged `templates/*` deletions from outside the session are in none of this step's commits.

## 2026-09-09 — [ga-telegram-bridge] Sprint 1 Step 3 — Settings and the admin page
- Changed: two classes in the plugin — `Settings` (the option `gatb_settings`, created non-autoloaded by the activation hook: defaults, per-field validation, typed getters, the two secrets overridden by `GATB_GA_SERVICE_ACCOUNT_JSON` / `GATB_TELEGRAM_BOT_TOKEN`) and `Admin` (screen `Settings` under Settings → "GA → Telegram", Settings API, `manage_options`, four sections, no CSS or JS); 59 new unit tests, `docs/DATA-MODEL.md` gained the plugin's options section and `readme.txt` its configuration section.
- Shared code: none touched. The plugin still references no theme code, option or hook; the only project-level files changed are docs.
- Decisions: none new — no fixed decision was reopened. Two rules settled inside the tasks: an empty send time or attempt count keeps the stored value (unlike the four credentials, those two have no unset state), and each block checkbox is preceded by a hidden field so that unticking every block arrives as zeros rather than as nothing. Both are written into DATA-MODEL.md.
- Open: `docs/DESIGN.md` → Screens is a registry that lists admin screens of `core`, but DECISIONS "No UI design phase" forbids DESIGN.md changes for this feature, so the plugin's `Settings` screen is not in it — for the sprint retro to settle. The staged `templates/*` deletions from outside the session are still in the working tree and in none of this step's commits.

## 2026-09-09 — [ga-telegram-bridge] Sprint 1 Step 2 — Spike: service account → GA4 Data API
- Changed: no production code. `spike/` (gitignored, PHPCS-excluded) holds a throwaway probe that ran the real path — RS256 JWT → token exchange → `runReport` / `batchRunReports` — against the Kharkiv property 533779496; six recorded responses kept for Step 4's fixtures, findings written to `docs/LEARNINGS.md`.
- Shared code: none touched. The only tracked changes are two ignore/exclude lines in the plugin and the LEARNINGS entry.
- Decisions: none — no finding contradicts a fixed decision, so DECISIONS.md is untouched. Key findings for later steps: `batchRunReports` returns rows ordered by metric value, so Step 6 must key them by the `dateRange` dimension; the token endpoint and the Data API use two different error shapes, so Step 4 needs a parser for each; the `private_key` needs no newline repair.
- Open: the quota 429 stays documented-but-not-observed (unreachable from one process; ~6 of 200 000 daily tokens used). The spike directory and the service-account key are still on disk — removed at the sprint boundary per the Definition of Done, not at this close, because the manual verification runs the probe.

## 2026-09-08 — [ga-telegram-bridge] Sprint 1 Step 1 — Delta-audit, plugin skeleton, check command
- Changed: new code area `wp-content/plugins/ga-telegram-bridge/` — plugin header (WP 7.1 / PHP 8.1), own PSR-4 autoloader, `Plugin::boot()` loading the textdomain, activation guard on the OpenSSL extension, dev-only PHPUnit/PHPCS/PHPStan tooling and 3 unit tests; plus the project's first check command `bin/check.sh` (PHPCS → PHPStan → PHPUnit in the plugin, then `php -l` over the theme's 108 files).
- Shared code: none touched — the plugin references no theme code, function, option or hook. `bin/check.sh` is new project-level tooling that gates every feature from now on.
- Decisions: DECISIONS "The check command runs on PHP 8.3+, tooling pinned to what 8.3 accepts" (PHPUnit ^12 / PHPCS ^3 pins, committed lock, PHPStan level 8 at phpVersion 8.1). The delta-audit confirmed no theme coupling: the theme's Telegram bot is a separate ARCHITECTURE → Integrations row, not a shared surface.
- Open: activation on a host without OpenSSL cannot be reproduced locally (the extension is compiled into both PHP binaries) — covered by the unit test and a `wp eval` of the guard. `templates/*` deletions staged in the working tree from outside this session were left untouched and are in none of this step's commits.
