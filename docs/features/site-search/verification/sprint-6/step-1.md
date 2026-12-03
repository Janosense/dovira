# Verification — site-search, Sprint 6, Step 1: Quick links

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-6-quick-links`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- An ordinary browser window signed in to `https://dovira.ddev.site/wp-admin/` as an administrator, with your own password.
- A private window for the site itself.
- A terminal.
- About fifteen minutes.
- This computer holds no quick link: the ones I tried are removed. Your two dictionary groups are in place. The contacts page has its Russian copy; the price page «Стерилізація кішки в Києві» has none. Nothing has to be installed.
- The labels of the site stand in English here, as in the earlier sprints: the card says «Quick link» («Швидкий перехід») and its button «Go to page» («Перейти»). The headings of the results are «Pages found», «Services found in».

## What was built
- The tab «Search» of «Settings» in wp-admin has a second list, «Quick links»: each entry has its words, separated by commas, and the page it leads to.
- A visitor who searches for exactly one of those words sees a card above the results, with the page's title and a button that opens the page.
- A Russian page shows the title of the Russian copy and opens it.
- Without entries the results page is as before.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The card counts as one found result in the statistics (your answer A): a query that gets only the card is not reported as not found.
- The list is kept in the Ukrainian «Settings» and works on the pages of both languages. The Russian «Settings» show the explanation only, without the list.
- An entry may lead to a page, a service (a price page too) or a blog article; only published Ukrainian ones are offered.
- If the page has no published Russian copy, the Russian site shows no card.
- If two entries hold the same word, the first one whose page is published is shown.
- Letter case and punctuation make no difference; a misspelling, the beginning of a word and the dictionary do: they give no card.
- Words are separated by commas; a semicolon works too. An entry may hold a phrase.
- The card does not appear in the suggestions under the header search, only on the results page.
- The labels of the list in wp-admin are in English, as on the other tabs.

## What I saw myself
- In Chrome, signed in on the local site: the card for «контакти» at full width, its button opening the Russian contacts page, the list in the Ukrainian «Settings» with its choice of pages, and the Russian «Settings» without the list. I did not press «Оновити»; the entries were put in and removed from the terminal.
- At the widths 390, 320 and 767 px I measured the card and its button: both stay inside the page.
- From the terminal: the results for «контакти», «контакты» (Russian site) and «контакти клініки».
- The results for «контакти» show the heading «Services found in» with nothing under it. It was so before this step (a service inside another service is found but not listed), and I left it.
- The language filter at the top of wp-admin now stands at «Русский», because I switched it. My visits added a few searches for «контакти» to the statistics of this computer.
- I did not see the production sites.

## Items

### 1. The branch
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-6-quick-links`.
2. In the private window open `https://dovira.ddev.site/?s=контакти`. **Must show:** the results without a card; the first heading under the title is «Services found in».

### 2. A quick link
1. In wp-admin choose «Українська» in the language filter at the top, then open «Вигляд» → «Settings» → the tab «Search». **Must show:** under the dictionary, «Quick links» with an explanation, and «Entries» without a row.
2. Press «Add a quick link», type `контакти, контакты, як доїхати` under «Words», choose «Контакти» under «Page» and press «Оновити». **Must show:** the page saved, the entry still there, your two dictionary groups still there.
3. In the private window open `https://dovira.ddev.site/?s=контакти`. **Must show:** above the results, a white card with a violet left edge: «Quick link», «Контакти», and the black button «Go to page» on the right; under it the results as in item 1.
4. Press «Go to page». **Must show:** the contacts page, `https://dovira.ddev.site/contacts/`.
5. Open `https://dovira.ddev.site/?s=КОНТАКТИ!`. **Must show:** the card.
6. Open `https://dovira.ddev.site/?s=як доїхати`. **Must show:** the card and no results under it.

### 3. What gives no card
1. Open `https://dovira.ddev.site/?s=контакти клініки`. **Must show:** no card.
2. Open `https://dovira.ddev.site/?s=контакт`. **Must show:** results, no card.
3. Open `https://dovira.ddev.site/?s=контати`. **Must show:** no card.

### 4. The Russian site
1. Open `https://dovira.ddev.site/ru/?s=контакты`. **Must show:** the card with «Контакты».
2. Press «Go to page». **Must show:** the Russian contacts page, `https://dovira.ddev.site/ru/kontakty/`.
3. In the tab «Search» add an entry with the words `стерка` and the page «Стерилізація кішки в Києві», and press «Оновити». **Must show:** two entries.
4. Open `https://dovira.ddev.site/?s=стерка`. **Must show:** the card with «Стерилізація кішки в Києві».
5. Open `https://dovira.ddev.site/ru/?s=стерка`. **Must show:** no card.
6. In wp-admin choose «Русский» in the language filter and open «Вигляд» → «Settings» → «Search». **Must show:** the explanations of the dictionary and of the quick links, and neither list.

### 5. A page that is gone
1. In wp-admin choose «Українська», open «Services», and in the quick edit of «Стерилізація кішки в Києві» set the status to the draft. **Must show:** the page marked as a draft.
2. Open `https://dovira.ddev.site/?s=стерка`. **Must show:** no card.
3. Set the status back to published. **Must show:** the page without the draft mark.
4. Open `https://dovira.ddev.site/?s=стерка`. **Must show:** the card again.

### 6. A phone
1. Open `https://dovira.ddev.site/?s=контакти` in a window narrowed to the width of a phone. **Must show:** the card with the button under the title, as wide as the card, and nothing wider than the screen.

### 7. The statistics
1. In a terminal run `curl -skG https://dovira.ddev.site/ --data-urlencode "s=як доїхати" | grep -o 'data-search-stats-results="[0-9]*"'`. **Must show:** `data-search-stats-results="1"`.
2. Run `curl -skG https://dovira.ddev.site/ --data-urlencode "s=каталог знижок" | grep -o 'data-search-stats-results="[0-9]*"'`. **Must show:** `data-search-stats-results="0"`.

### 8. An empty list
1. In the tab «Search» (Українська) remove the entry `стерка` with the minus at its right end and press «Оновити». **Must show:** one entry left.
2. Open `https://dovira.ddev.site/?s=стерка`. **Must show:** no card.

## Covered by tests
The check command passed: 317 plugin tests, 594 theme tests, 98 JS tests.
- Items 2.3, 2.5, 2.6: a listed word or phrase, whatever its case and punctuation, gives its page (`test_a_query_equal_to_a_listed_word_leads_to_its_page`).
- Item 3: any other query gives none (`test_any_other_query_leads_nowhere`).
- Item 4.1: a Russian page gives the Russian copy (`test_a_russian_page_leads_to_the_russian_copy`), from the Ukrainian list (`test_the_list_is_the_ukrainian_one_in_either_language`).
- Items 4.5, 5.2: a page that is gone, a draft or without a Russian copy gives no card (`test_an_entry_whose_page_is_not_there_is_passed_over`).
- Item 2.2: only published Ukrainian pages are offered (`test_only_published_ukrainian_pages_are_offered`).
- Item 2.3: what the card holds (`test_the_card_holds_the_title_and_the_way_to_the_page`).
- Item 7: the card counts as one result (`test_a_quick_link_counts_as_one_result`).
- Item 1.2: without entries there is no card (`test_an_install_without_entries_has_no_card`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, expected and got, or `/fix-step <what failed>`; the fix lands on this branch.
