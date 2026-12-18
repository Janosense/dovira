# Verification — seo, Sprint 2, Step 1: An article shows its author and dates

Written by `/do-step` on 2026-12-18; followed on the task branch `seo/sprint-2-article-and-price`, before `/close-step`.

## What you need
- About twenty-five minutes.
- Chrome, signed in to `https://dovira.ddev.site/wp-admin/` with your own administrator account.
- A terminal in `/Users/tymofii/Projects/php/dovira` for item 1.
- The local site running in DDEV (`https://dovira.ddev.site`). It was running when this guide was written, and no database change is waiting.
- The article used below is «Чому собака кашляє: причини, діагностика та коли варто терміново їхати до клініки» (`https://dovira.ddev.site/news/kashel-u-sobaky/`), published on 08.11.2026 by «Форкун Валерія» and last changed the same day, with its Russian copy «Почему собака кашляет…» (`https://dovira.ddev.site/ru/news/kashel-u-sobaki/`). No article has an author chosen yet.
- The staff member used below is «Должніков Юрій Юрійович», whose card is published in both languages («Должников Юрий Юрьевич» in Russian).
- The four new words have no Ukrainian or Russian value yet on this computer, so pages show them in English («Published», «Updated», «Author», «About the doctor») until item 2 is done.

## What was built
- **Dates:** above the heading an article shows «Опубліковано» with its date and, when it was changed on a later day, «Оновлено» with that date.
- **Author block:** at the end of the article: the photo, «Автор», the name and the position. For a staff member whose card is published, the name leads to their page and «Про лікаря» is added.
- **Choosing the author:** the editor's side panel has a box «Author of the article», where you choose the user who published it (the default), a staff member, or a name typed by hand with a position and a photo.
- **Russian copies:** the translate command and Claude's Russian copy name the staff member's Russian card.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **The editor box and its options are in English**, like the other recent fields; Ukrainian names for them are kept outside the code, in the translation plugin.
- **A choice that names nobody falls back to the publishing user**: a staff member not picked, a deleted card, or «typed by hand» with no name.
- **A staff member without a Russian card**: their article's Russian copy names the user who published it, with a warning when the copy is made.
- **The user who published an article** is named by the name in their WordPress profile, with no position or photo. Today these are «Selin Vladimir» (18 articles), «tymofii.s» (6) and «Форкун Валерія» (4), counted in both languages; set a public name in each profile, or choose an author, before the deploy.
- **«Оновлено»** counts any later save, so many older articles show it.
- **Claude's tools needed no change** to read and write the new fields; only its Russian copy did.

## What I saw myself
- In a terminal I requested four articles in both languages. Each shows «Published» with its date, «Updated» only where the last change fell on a later day (the article «Панлейкопенія котів…» shows «Published 08.11.2026 · Updated 13.11.2026», «Чому собака кашляє…» only «Published 08.11.2026»), and at its end the block «Author» with the publishing user's name and no link. No page shows an error.
- I did not open the editor, choose an author, look at a phone width, or run a translation.

## Items

### 1. The branch
1. In the terminal, run `git checkout seo/sprint-2-article-and-price`. **Must show:** `Switched to branch 'seo/sprint-2-article-and-price'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. The four words in Ukrainian and Russian
1. Open `https://dovira.ddev.site/wp-admin/admin.php?page=mlang_strings` («Мови» → «Переклади»), choose the group `dovira` and search for `Published`. **Must show:** the row «Published».
2. Enter «Опубліковано» for Ukrainian and «Опубликовано» for Russian, and press «Зберегти Зміни». **Must show:** both values after the page reloads.
3. Do the same for `Updated` («Оновлено», «Обновлено»), `Author` («Автор», «Автор») and `About the doctor` («Про лікаря», «О враче»). **Must show:** all values after the page reloads.

### 3. A staff member as the author
1. Open `https://dovira.ddev.site/wp-admin/post.php?post=1827&action=edit`. **Must show:** the editor of the article with the box «Author of the article» in the side panel, «The user who published it» chosen.
2. Choose «A staff member». **Must show:** the field «Staff member» appears; with «The user who published it» or «Typed by hand» it is not there.
3. Choose «Должніков Юрій Юрійович» in «Staff member» and press «Оновити». **Must show:** the message that the article is updated.
4. Open `https://dovira.ddev.site/news/kashel-u-sobaky/`. **Must show:** above the heading «Опубліковано 08.11.2026 · Оновлено 18.12.2026» (today's date, since the article was just saved).
5. Scroll to the end of the article. **Must show:** the block with the photo of Юрій Должніков, «Автор», his name as a link, and «Про лікаря». There is no position line, because his card has no position.
6. Click his name. **Must show:** his page `https://dovira.ddev.site/employees/dolzhnikov-yurii-yuriiovych/`.
7. Go back and click «Про лікаря». **Must show:** the same page.

### 4. An author typed by hand
1. In the same editor choose «Typed by hand», enter `Олена Коваль` as «Name», `Кінолог` as «Position», choose any photo, and press «Оновити». **Must show:** the message that the article is updated.
2. Open `https://dovira.ddev.site/news/kashel-u-sobaky/` and scroll to the end. **Must show:** the photo you chose, «Автор», «Олена Коваль» and «Кінолог», with no link and no «Про лікаря».

### 5. No author chosen
1. In the same editor choose «The user who published it» and press «Оновити». **Must show:** the message that the article is updated.
2. Open `https://dovira.ddev.site/news/kashel-u-sobaky/` and scroll to the end. **Must show:** «Автор» and «Форкун Валерія», with no photo, position or link.

### 6. The Russian article
1. Open `https://dovira.ddev.site/wp-admin/post.php?post=1828&action=edit`, choose «A staff member», then «Должников Юрий Юрьевич» (the list offers the Russian cards), and press «Оновити». **Must show:** the message that the article is updated.
2. Open `https://dovira.ddev.site/ru/news/kashel-u-sobaki/`. **Must show:** above the heading «Опубликовано 08.11.2026 · Обновлено 18.12.2026».
3. Scroll to the end. **Must show:** «Автор», «Должников Юрий Юрьевич» as a link to `https://dovira.ddev.site/ru/employees/dolzhnikov-yurij-yurevich/`, and «О враче».

### 7. On a phone
1. On `https://dovira.ddev.site/news/kashel-u-sobaky/`, open Chrome's device toolbar (⌥⌘I, then ⇧⌘M) and choose «iPhone 12 Pro». **Must show:** the dates on one or two lines above the heading, and the author block within the article's width, its photo round beside the text, with nothing cut off or overflowing.

### 8. A Russian copy made by a translate command or through Claude — not verifiable on this computer
1. The next time a Ukrainian article with a staff member as its author gets its Russian copy, by `wp dovira translate` or through Claude, open the Russian article. **Must show:** the Russian card of the same staff member as its author, or, for a staff member without a Russian card, the publishing user, with a warning at the time the copy was made.

## Covered by tests
The check command ran all green in 19 seconds (1256 tests).
- Items 3.5–3.7: a staff member gives their name, position, photo and page, and only such an author is a link in the block (`ArticleAuthorTest::test_a_staff_member_has_their_name_position_photo_and_page`, `ArticleAuthorTest::test_the_block_links_only_an_author_with_a_page`).
- Item 4.2: an author typed by hand has no page (`ArticleAuthorTest::test_an_author_typed_by_hand_has_no_page`).
- Item 5.2: with no author chosen, or a choice that names nobody, the article names the user who published it (`ArticleAuthorTest::test_with_no_author_named_it_is_the_user_who_published_it`).
- Items 3.4 and 6.2: the update date is shown only when it falls on another day (`ArticleDatesTest::test_the_update_is_shown_only_when_it_falls_on_another_day`).
- Item 8: the translate commands and Claude's copy name the Russian card of the staff member, or none (`PostCopierTest::test_a_translated_article_names_the_russian_card_of_its_staff_member_or_none`, `TranslatorTest::test_an_articles_staff_member_author_is_named_by_their_russian_card_or_none`).
- A rule no item shows: a staff member whose card is not published gives an author without a page (`ArticleAuthorTest::test_a_staff_member_whose_card_is_not_published_has_no_page`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
