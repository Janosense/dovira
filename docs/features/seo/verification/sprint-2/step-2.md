# Verification — seo, Sprint 2, Step 2: An article's markup names its author and publisher

Written by `/do-step` on 2026-12-18; followed on the task branch `seo/sprint-2-article-and-price`, before `/close-step`.

## What you need
- About twenty minutes.
- Chrome, signed in to `https://dovira.ddev.site/wp-admin/` with your own administrator account.
- Two more tabs: `https://validator.schema.org` and `https://search.google.com/test/rich-results`. Neither can open the local site by its address, so you paste the page's source into them.
- A terminal in `/Users/tymofii/Projects/php/dovira` for item 1.
- The local site running in DDEV (`https://dovira.ddev.site`). It was running when this guide was written, and no database change is waiting.
- The article used below is «Чому собака кашляє…» (`https://dovira.ddev.site/news/kashel-u-sobaky/`, post 1827) with its Russian copy (`https://dovira.ddev.site/ru/news/kashel-u-sobaki/`, post 1828). Neither has an author chosen on this computer.
- Yoast on this computer still holds the sample organisation name «Бренд» and a wrong logo from my trial run in the first sprint. Until you replace them (Yoast → «Представлення сайту»: «Назва організації» `Ветеринарна клініка Довіра` and the clinic's logo, then «Зберегти зміни»), the publisher is called «Бренд» here. Item 2 starts with that.
- The page's source opens in Chrome with ⌥⌘U; ⌘F searches it. Addresses in the markup are written with a backslash before every slash (`https:\/\/…`), and times in UTC, so 16:50 in Kyiv is `13:50:45+00:00`.

## What was built
An article's markup for search engines now says the same as the article:
- **Author:** the staff member it names (by their page), or the name typed for it, or the user who published it.
- **Publisher:** the clinic, always.
- **Dates:** the publication date, and the update date only when the article shows one.

Nothing visitors see has changed.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **The publisher is always named**, by the clinic's name from Yoast. Yoast names it, with the logo, only when «Представлення сайту» has a name and a logo. Without them, search engines get the name alone.
- **A staff member whose card is not published** is named by name and position only, like a typed author, because they have no page.
- **The person of the publishing user**, which Yoast always adds, is left out of an article that names someone else.

## What I saw myself
- In a terminal I requested «Чому собака кашляє…» and the Russian «Панлейкопения кошек…». Each has one markup script. The publisher is the organisation and the author is the publishing user. The first has no update date, since it was changed the day it was published; the second has its update. No page shows an error.
- I did not choose an author, and I did not use the validators. After my trial run in the first sprint wrote to the database, I tried no sample author here; the unit tests cover the staff member and the typed author.

## Items

### 1. The branch
1. In the terminal, run `git checkout seo/sprint-2-article-and-price`. **Must show:** `Switched to branch 'seo/sprint-2-article-and-price'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. An article by a staff member
1. Make sure Yoast's organisation is the clinic (see What you need). **Must show:** «Ветеринарна клініка Довіра» and its logo in «Представлення сайту».
2. Open `https://dovira.ddev.site/wp-admin/post.php?post=1827&action=edit`, choose «A staff member» in «Author of the article», then «Должніков Юрій Юрійович», and press «Оновити». **Must show:** the message that the article is updated.
3. Open `https://dovira.ddev.site/news/kashel-u-sobaky/`, open its source and search for `"Article"`. **Must show:** exactly one match.
4. Look at the `"author"` that follows it. **Must show:** `"@type":"Person"`, the `"@id"` ending with `employees\/dolzhnikov-yurii-yuriiovych\/#person`, `"name":"Должніков Юрій Юрійович"`, and the `"url"` of his page; no `"jobTitle"` unless his card has a position.
5. Look at the `"publisher"` beside it. **Must show:** `"@type":"Organization"`, the `"@id"` ending with `#organization`, and `"name":"Ветеринарна клініка Довіра"`.
6. Look at `"datePublished"` and `"dateModified"`. **Must show:** `2026-11-08T13:50:45+00:00` and today's date, the same days the page shows above the heading.
7. Search the source for `schema\/person\/`. **Must show:** no match: the publishing user's person is gone.
8. Paste the whole source into validator.schema.org under «Code snippet». **Must show:** the `Article` with the author Должніков Юрій Юрійович and his page, the publisher «Ветеринарна клініка Довіра» with its logo, the two dates, and 0 errors.
9. Paste it into Google's Rich Results Test under «Code». **Must show:** «Articles» found and valid, with no error.

### 3. The Russian article
1. Open `https://dovira.ddev.site/wp-admin/post.php?post=1828&action=edit`, choose «A staff member», then «Должников Юрий Юрьевич», and press «Оновити». **Must show:** the message that the article is updated.
2. Open the source of `https://dovira.ddev.site/ru/news/kashel-u-sobaki/` and look at the `"author"` after `"Article"`. **Must show:** the `"@id"` ending with `ru\/employees\/dolzhnikov-yurij-yurevich\/#person` and `"name":"Должников Юрий Юрьевич"`.
3. Paste the whole source into validator.schema.org. **Must show:** the same as item 2.8, in Russian, with 0 errors.

### 4. A typed author
1. In the editor of post 1827 choose «Typed by hand», enter `Олена Коваль` as «Name» and `Кінолог` as «Position», and press «Оновити». **Must show:** the message that the article is updated.
2. Open the source of `https://dovira.ddev.site/news/kashel-u-sobaky/` and look at the `"author"` after `"Article"`. **Must show:** `"@type":"Person"`, `"name":"Олена Коваль"`, `"jobTitle":"Кінолог"`, and no `"@id"` or `"url"`.

### 5. No author chosen
1. In the same editor choose «The user who published it» and press «Оновити». **Must show:** the message that the article is updated.
2. Open the source of `https://dovira.ddev.site/news/kashel-u-sobaky/` and look at the `"author"` after `"Article"`. **Must show:** `"name":"Форкун Валерія"` with an `"@id"` containing `schema\/person\/`, as Yoast gives it.

### 6. The live site — not verifiable on this computer
1. After the next deploy to `dovira.vet` and one save in wp-admin, test the address of an article whose author is a staff member in Google's Rich Results Test. **Must show:** «Articles» valid, with that staff member as the author and the clinic as the publisher.

## Covered by tests
The check command ran all green in 20 seconds (1261 tests).
- Items 2.4 and 3.2: an article by a staff member references the identifier of their page (`ArticleMarkupTest::test_an_article_by_a_staff_member_references_their_page`).
- Item 4.2: a typed author is a person with no page (`ArticleMarkupTest::test_an_article_by_a_typed_author_has_a_person_with_no_page`).
- Item 5.2: with no author chosen, Yoast's author stays (`ArticleMarkupTest::test_an_article_with_no_author_chosen_keeps_yoasts_author`).
- Item 2.5: the publisher is the organisation (`ArticleMarkupTest::test_the_publisher_is_the_organisation`).
- Item 2.6: the dates in the markup are the dates the article shows (`ArticleMarkupTest::test_the_dates_are_the_dates_the_article_shows`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
