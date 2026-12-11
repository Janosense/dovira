# Verification — page-cache, Sprint 1, Step 2: Which page has a copy, and keeping it

Written by `/do-step` on 2026-12-11; followed on the task branch `page-cache/sprint-1-page-copies`, before `/close-step`.

## What you need
- The local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- One private browser window, and one ordinary window in which you can sign in to wp-admin. Your administrator account on the local site is `tymofii.s`, with your own password.
- A terminal in `/Users/tymofii/Projects/php/dovira`, to look into the copies folder.
- About fifteen minutes.
- The copies folder `wp-content/cache/dovira-pages/` does not exist yet: I emptied it after my own visits, so item 1 starts from nothing.
- The local database holds no blood-donor questionnaire. Item 5 adds one if you send the form; no Telegram message goes out, because this computer has no bot key.
- Look into the folder through the terminal command of item 1, not in Finder. The site runs in a container, and the folder on this computer catches up with the container's only after a few seconds.

## What was built
- The site now keeps a copy of every public page that a visitor who is not signed in opens, in the folder `wp-content/cache/dovira-pages/` of the install. There is one file per page and per language.
- A copy ends with a hidden line `<!-- копія від {date and time} -->`, the moment the copy was made. The visitor's own page does not have this line. From Step 3 on, a later visitor gets the copy, and the line shows in the page's source.
- No copy is kept for:
  - a signed-in person;
  - a results page of the search;
  - an address that does not exist;
  - a redirect;
  - an address with any addition after `?`, except the advertising marks `utm_…`, `gclid` and `fbclid`. With those marks it is the same page and the same copy.
- Nothing is answered from a copy yet: every visitor still gets a page built anew. That is Step 3.
- The blood-donor form no longer sends a security token that expires. It is sent exactly as before, and a kept copy of its page can never carry an expired one.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- Your choice from the audit was taken as recommended: the blood-donor form stops sending its token (answer a), and every page keeps its copy for one day.
- A request that names another site than the install's own address never makes a copy.
- Only an ordinary page visit makes a copy. A `HEAD` request, which only asks for the headers, does not, and neither does an address of WordPress's own (anything starting with `/wp-`) or a PHP file asked directly.
- A page whose build could not be recognised gets no copy, because a copy must name the build that made it.
- A page that is not received whole gets no copy either.

## What I saw myself
- From a terminal I opened the home page, the Russian home page, the service «Реабілітація», a price page and «Банк крові». Each got exactly one file in the copies folder, ending with «копія від …». None keeps the language cookie.
- I opened the home page with `?utm_source=test`. It rewrote the home page's file and added none.
- I opened the search for «вакцинація» in Ukrainian and in Russian, an address that does not exist, and the contacts page with a signed-in cookie. No file was added.
- I sent an incomplete questionnaire with no token to the form's address. It was refused for the missing phone (`400`), so a form with no token gets past the token check. The same request carrying an old token was refused with `403` «Перевірка Cookie не вдалася», which is the failure this step removes.
- While doing so I saw that the form's address prints PHP warnings ("Undefined array key "phone"") into its answer when a field is missing. This was already so before this step, and it is not changed here; an `/adhoc` if you want it gone.
- I did not open the site in a browser window.
- The check command is green on this branch.

## Items

### 1. The copies folder starts empty
1. In the terminal run `git branch --show-current`. **Must show:** `page-cache/sprint-1-page-copies`.
2. Run `ddev exec ls -l /var/www/html/wp-content/cache/dovira-pages`. **Must show:** `No such file or directory`.

### 2. A page a visitor opens gets one copy
1. In the private window open `https://dovira.ddev.site/`. **Must show:** the home page as you know it.
2. In the terminal run `ddev exec ls -l /var/www/html/wp-content/cache/dovira-pages`. **Must show:** one file, `86995061dba8994be69798e03cca18e1.html`.
3. In the private window open `https://dovira.ddev.site/services/rehabilitation/`. **Must show:** the service «Реабілітація».
4. Run the same `ls` command. **Must show:** a second file, `8056a57b51588a8f17b0b26f25a94c1e.html`.
5. In the private window open `https://dovira.ddev.site/ru/`. **Must show:** the Russian home page.
6. Run the same `ls` command. **Must show:** three files, the new one `011d6aedce8c5bdb4932a51bb4eeacd2.html`.
7. Run `ddev exec tail -c 60 /var/www/html/wp-content/cache/dovira-pages/86995061dba8994be69798e03cca18e1.html`. **Must show:** the page's end `</html>`, then a line `<!-- копія від 2026-12-11 …:…:… -->` with the time of step 1.
8. In the private window, view the source of the home page (⌥⌘U in Chrome or Safari) and scroll to its end. **Must show:** `</html>` as the last line, with no «копія від» line. The visitor who builds a page never gets the line.

### 3. A search, a missing page and a signed-in person get no copy
1. In the private window open `https://dovira.ddev.site/?s=вакцинація`. **Must show:** the results page of the search.
2. Run `ddev exec ls /var/www/html/wp-content/cache/dovira-pages`. **Must show:** still the three files of item 2.
3. In the private window open `https://dovira.ddev.site/no-such-page/`. **Must show:** the page «not found».
4. Run the same `ls` command. **Must show:** still the three files.
5. In the ordinary window sign in at `https://dovira.ddev.site/wp-admin/` as `tymofii.s`, then open `https://dovira.ddev.site/contacts/`. **Must show:** the contacts page with the black admin bar at the top.
6. Run the same `ls` command. **Must show:** still the three files; the contacts page has no copy.

### 4. The advertising marks make no second copy
1. In the private window open `https://dovira.ddev.site/?utm_source=test`. **Must show:** the home page.
2. Run `ddev exec ls -l /var/www/html/wp-content/cache/dovira-pages`. **Must show:** still three files, with `86995061dba8994be69798e03cca18e1.html` now showing the time of this visit.
3. Negative check: in the private window open `https://dovira.ddev.site/?page=2`. **Must show:** the home page.
4. Run the same `ls` command. **Must show:** still three files; an address with any other addition after `?` has no copy.

### 5. The blood-donor form is sent without a token
1. In the private window open `https://dovira.ddev.site/bank-of-blood/` and view its source (⌥⌘U). Search the source for `_wpnonce`. **Must show:** no match.
2. On the page, fill in the blood-donor form with test data: name «Тест», any phone, and an answer in every required field. Send it. **Must show:** the message «The questionnaire has been sent!», or its Ukrainian translation «Анкету успішно надіслано!» if entered in Polylang.
3. In the ordinary window, signed in, open wp-admin → «Questionaries». **Must show:** the questionnaire «Тест» at the top of the list.

## Covered by tests
The check command is green on this branch: 317 plugin tests, 730 theme tests and 109 JavaScript tests. These items are also proven by tests:
- Item 2: only a visit of a person who is not signed in has a copy; the copy is the page as built, ending with the time line, and the visitor's page has no line (`RuleTest::test_only_a_get_of_a_visitor_who_is_not_signed_in_has_a_copy`, `CaptureTest::test_the_kept_copy_is_the_built_page_ending_with_its_time_and_the_visitor_gets_the_page_unchanged`); each language and each site has its own copy (`RuleTest::test_each_language_and_each_install_has_its_own_copy`); the copy keeps no cookie (`CaptureTest::test_the_cookies_of_the_answer_are_not_kept`).
- Item 3: a results page of the search, a REST address, a feed, a sitemap and `robots.txt` have no copy (`RuleTest::test_a_search_rest_feed_sitemap_or_text_address_has_no_copy`); a missing page, a redirect and an answer that is not HTML have none (`RuleTest::test_only_a_page_found_and_shown_as_html_and_not_a_search_is_kept`, `CaptureTest::test_an_answer_the_rule_refuses_or_a_page_not_whole_is_not_kept`); a signed-in person's page is not kept (`CaptureTest::test_a_signed_in_visitors_page_is_not_kept`).
- Item 4: advertising marks give the same copy and any other addition gives none (`RuleTest::test_an_address_differing_only_by_advertising_marks_has_the_same_copy`, `RuleTest::test_an_address_with_any_other_query_has_no_copy`).
- Not an item, but proven: a copy that cannot be written leaves the page as it was built, and a copy is written whole or not at all (`CaptureTest::test_a_copy_that_cannot_be_written_leaves_the_page_as_it_was_built`, `StoreTest::test_a_copy_that_cannot_be_written_gives_false_and_leaves_no_file`); the lifetime is one day by default and never under a minute (`CaptureTest::test_the_lifetime_is_the_filters_value_and_never_below_a_minute`).

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
