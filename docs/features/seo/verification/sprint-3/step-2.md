# Verification — seo, Sprint 3, Step 2: The block «Відгуки» and the reviews page

Written by `/do-step` on 2026-12-18; followed on the task branch `seo/sprint-3-reviews-page`, before `/close-step`.

## What you need
- About forty minutes.
- Chrome, signed in to `https://dovira.ddev.site/wp-admin/` with your own administrator account.
- The SEO brief, for the Russian and Kyiv wordings of the reviews page's titles.
- A terminal in `/Users/tymofii/Projects/php/dovira` for item 1.
- The local site running in DDEV (`https://dovira.ddev.site`). It was running when this guide was written, and no database change is waiting.
- **Reviews entered first.** On this computer no address has a rating or a review yet, so do items 2–3 of `docs/features/seo/verification/sprint-3/step-1.md` first: the ratings, both Google addresses and at least three reviews in all, at least one with a reply.
- There is no page «Відгуки» yet; item 3 creates it.
- The six new words have no Ukrainian or Russian value yet, so the page shows them in English until item 2 is done.

## What was built
- **A block «Reviews»** (named in English in the editor, like the others). It shows:
  - each Kharkiv address's rating with stars and «Відгуків: N»;
  - the buttons «Усі відгуки в Google» and «Залишити відгук» for an address that has those Google addresses;
  - the reviews, newest first, each with the author, stars, date, the text as written, the clinic's reply, and the address it belongs to (on Kyiv, with one address, no address is named);
  - numbered links to the other pages of the list.
- **Each page of the list has its own address** (`/reviews/page/2/`), which search engines are told is its own; a number past the last page is «not found».
- **The block's heading** is the page's main heading, and the number of reviews per page is a field of the block (10 unless changed).

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **The Russian page's address** is `/ru/otzyvy/`, not `/ru/reviews/`. The free Polylang gives each page an address of its own, like `/ru/kontakty/` for «Контакти».
- **The block is offered** in the editor among all the others. The list that should limit the editor to the clinic's blocks is switched off in the theme; it limits only what Claude writes, and the block is on it.
- **The number of reviews** reads «Відгуків: 512», which avoids the three Ukrainian plural forms.
- **A rating** is written the Ukrainian way, «4,8».

## What I saw myself
- I printed the block in memory on this computer: the heading and both Kharkiv addresses, with no rating or button, since nothing is entered yet.
- In memory, for a page carrying the block with two reviews per page, page 2 and 3 of an empty list were «not found» and page 1 was not, and the canonical of a page 2 was its own `…/page/2/` address. Pages without the block answer as before (`/contacts/page/2/`, `/news/page/2/`).
- I did not create the page, enter reviews, or look at a phone width.

## Items

### 1. The branch
1. In the terminal, run `git checkout seo/sprint-3-reviews-page`. **Must show:** `Switched to branch 'seo/sprint-3-reviews-page'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. The six words in Ukrainian and Russian
1. Open `https://dovira.ddev.site/wp-admin/admin.php?page=mlang_strings` («Мови» → «Переклади»), group `dovira`, and enter for each: `All reviews in Google` «Усі відгуки в Google» / «Все отзывы в Google»; `Leave a review` «Залишити відгук» / «Оставить отзыв»; `Reviews: %s` «Відгуків: %s» / «Отзывов: %s»; `Rating: %s of 5` «Оцінка: %s з 5» / «Оценка: %s из 5»; `Reply of the clinic` «Відповідь клініки» / «Ответ клиники»; `Pages of reviews` «Сторінки відгуків» / «Страницы отзывов». Keep `%s` as it is, and press «Зберегти Зміни». **Must show:** every value after the page reloads.

### 3. The page «Відгуки»
1. Open `https://dovira.ddev.site/wp-admin/post-new.php?post_type=page`, title it «Відгуки», set its address (slug) to `reviews`, and add the block «Reviews». **Must show:** the block in the editor with the two Kharkiv addresses.
2. In the block, set «Heading» to «Відгуки про ветеринарну клініку Довіра» and «Reviews per page» to `2`. **Must show:** the editor's preview shows the heading and the first two reviews.
3. In Yoast's box set «SEO-заголовок» to «Відгуки про ветклініку Довіра в Харкові — реальні відгуки клієнтів», and press «Опублікувати». **Must show:** the page is published at `https://dovira.ddev.site/reviews/`.
4. In the page's «Мови» box, add its Russian copy, title it «Отзывы», add the block «Reviews» with the Russian heading from the brief and «Reviews per page» `2`, set the Russian Yoast title from the brief, and publish. **Must show:** the Russian page published at `https://dovira.ddev.site/ru/otzyvy/` (or the address Polylang gives).
5. Add «Відгуки» to the footer menu `https://dovira.ddev.site/wp-admin/nav-menus.php` («Підвал Колонка 1» or «Підвал Колонка 2») and the Russian page to the Russian footer menu, and put a link to `/reviews/` on the page «Контакти». **Must show:** the link in the footer and on «Контакти».

### 4. The reviews page in Ukrainian
1. Open `https://dovira.ddev.site/reviews/`. **Must show:** the heading «Відгуки про ветеринарну клініку Довіра», the two address cards, each with its name, its rating as «4,8»-like number with stars and «Відгуків: N», and the buttons where you entered Google addresses.
2. Look at the reviews. **Must show:** the two newest reviews, newest first, each with the author, stars, date (dd.mm.yyyy), the text as you entered it, the reply under «Відповідь клініки» where there is one, and the address it belongs to.
3. Look at a review you entered without text. **Must show:** its author, stars and date, with no empty text box.
4. Click «Усі відгуки в Google», then «Залишити відгук». **Must show:** each opens the Google address you entered, in a new tab.
5. Click «2» in the page links. **Must show:** `https://dovira.ddev.site/reviews/page/2/` with the next reviews, and «2» marked as the current page.
6. Open the source of `https://dovira.ddev.site/reviews/page/2/` (⌥⌘U) and search it for `rel="canonical"`. **Must show:** `href="https://dovira.ddev.site/reviews/page/2/"`.
7. In the same source, search for the text of one of the reviews on that page. **Must show:** the text in the source itself.
8. Open `https://dovira.ddev.site/reviews/page/99/`. **Must show:** the «page not found» page.

### 5. The reviews page in Russian
1. Open `https://dovira.ddev.site/ru/otzyvy/`. **Must show:** the same ratings and the same reviews in the same order, the text and replies in the language they were written in, the addresses named in Russian, and the words in Russian.
2. Open the source and search for `hreflang`. **Must show:** links to `https://dovira.ddev.site/reviews/` with `hreflang="uk"` and to the Russian page with the Russian code.
3. Open `https://dovira.ddev.site/wp-sitemap-posts-page-1.xml` (Yoast's own sitemap is switched off on this computer, so WordPress's sitemap answers). **Must show:** both the Ukrainian and the Russian reviews page listed.

### 6. On a phone
1. On `https://dovira.ddev.site/reviews/`, open Chrome's device toolbar (⌥⌘I, then ⇧⌘M) and choose «iPhone 12 Pro». **Must show:** the address cards one under the other, the reviews and the buttons within the screen's width, nothing cut off.

### 7. Kyiv — not verifiable on this computer
1. After the next deploy to `kyiv.dovira.vet`, create its pages the same way with the Kyiv wordings of the brief. **Must show:** one rating, the reviews without an address label, and both buttons leading to Google.

## Covered by tests
The check command ran all green in 22 seconds (1275 tests).
- Items 4.2 and 4.5: a page shows the newest reviews the pages before it did not (`ReviewsPageTest::test_a_page_shows_the_newest_reviews_not_shown_before_it`).
- Item 4.8: a page past the last is no page (`ReviewsPageTest::test_a_page_past_the_last_is_no_page`).
- Items 4.2 and 7.1: an address is named only where the city has several (`ReviewsBlockTest::test_a_city_with_one_address_shows_no_address_label`).
- Item 4.3: a review without text shows its author, rating and date (`ReviewsBlockTest::test_a_review_without_text_shows_its_author_rating_and_date`).
- Item 4.4: an address without a Google address shows no button (`ReviewsBlockTest::test_an_address_without_a_google_address_shows_no_button`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
