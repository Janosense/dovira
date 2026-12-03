# Verification — site-search, Sprint 5, Step 1: The synonym dictionary

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-5-dictionary`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- An ordinary browser window signed in to `https://dovira.ddev.site/wp-admin/` as an administrator, with your own password.
- A private window for the site itself.
- A terminal.
- About fifteen minutes.
- This computer holds no dictionary: the groups I tried are removed. It holds the rows «Вакцинація» and «Вакцинація в розпліднику», and «ЕХОкГ передопераційне» and «ЕХОкГ експертне». Nothing has to be installed.
- The labels of the site stand in English here, as in Sprint 4: «Prices», «Services», «All results».

## What was built
- «Settings» in wp-admin has a new tab, «Search», with the synonym dictionary: one group per row, its words and phrases separated by commas.
- A visitor who types one word of a group also finds the prices named by the other words of the group, on the results page and in the suggestions, in Ukrainian and in Russian. A saved change works at once.
- Without a dictionary the search works as before.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The dictionary is kept in the Ukrainian «Settings» and works on the pages of both languages. The Russian «Settings» show the explanation only, without the list.
- The words of a group are separated by commas; a semicolon and «=» work too.
- A dictionary word counts also when the visitor has only begun it («приви») or typed one letter wrong («прививка»).
- Words of one or two letters are passed over, as in every search: in the group «КТ, томографія» the word «КТ» stands for nothing.
- A phrase counts only as a whole: with «УЗД серця, ЕХОкГ», the query «УЗД» alone finds no «ЕХОкГ».
- A group of only one word does nothing.
- The service tiles, articles and pages on the results page are found by WordPress's own search, as before; the dictionary acts on the prices there, and in the suggestions on the price pages and services too.
- The labels of the new tab are in English, as on the other tabs.

## What I saw myself
- In Chrome, signed in on the local site: the tab with a group in Ukrainian and for all languages, and the tab without the list in Russian. I did not press «Оновити»; the groups were put in and removed from the terminal.
- From the terminal: the results page and the suggestions with and without the groups of items 2 and 4, in both languages.
- The language filter at the top of wp-admin now stands at «Показати всі мови», because I switched it.
- I did not see the production sites.

## Items

### 1. The branch
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-5-dictionary`.
2. In the private window open `https://dovira.ddev.site/?s=прививки`. **Must show:** no section «Prices».

### 2. A group of words
1. In wp-admin choose «Українська» in the language filter at the top, then open «Вигляд» → «Settings» → the tab «Search». **Must show:** «Synonym dictionary» with an explanation, and «Groups» without a row.
2. Press «Add a group», type `прививки, щеплення, вакцинація` and press «Оновити». **Must show:** the page saved, the group still there.
3. In the private window open `https://dovira.ddev.site/?s=прививки`. **Must show:** «Prices» with «Вакцинація» and «Вакцинація в розпліднику».
4. Open `https://dovira.ddev.site/?s=щеплення`. **Must show:** the same two rows.
5. Open `https://dovira.ddev.site/?s=прививка`. **Must show:** the same two rows.
6. Open `https://dovira.ddev.site/?s=чіпування`. **Must show:** «Чіпування (введення чіпа)», and no vaccination row.
7. Open `https://dovira.ddev.site/?s=прививки кішки`. **Must show:** no section «Prices», because no vaccination row names a cat.

### 3. The suggestions
1. On the home page type `прививки` in the header search. **Must show:** «Prices» with the two vaccination rows, and «Services» with «Приймальне відділення» and «Послуги, які надаються на дому».
2. Change the text to `приви`. **Must show:** the same list.
3. Click «Вакцинація». **Must show:** the page of «Приймальне відділення» at the marked row «Вакцинація».
4. Open `https://dovira.ddev.site/ru/` and type `щеплення`. **Must show:** «Вакцинация» and «Вакцинация в питомнике».

### 4. A phrase
1. In the tab «Search» add the group `УЗД серця, ЕХОкГ` and press «Оновити». **Must show:** two groups.
2. In the private window open `https://dovira.ddev.site/?s=узд серця`. **Must show:** «ЕХОкГ передопераційне» and «ЕХОкГ експертне».
3. Open `https://dovira.ddev.site/?s=узд`. **Must show:** the rows with «УЗД», and no row with «ЕХОкГ».

### 5. One list for both languages
1. In wp-admin choose «Русский» in the language filter and open «Settings» → «Search». **Must show:** the explanation, and no list of groups.
2. Open the tab «Contacts». **Must show:** the Russian contacts as before.
3. Choose «Українська» and open «Settings» → «Search». **Must show:** the two groups.

### 6. Without the group
1. Remove both groups with the minus at the end of their rows and press «Оновити». **Must show:** «Groups» without a row.
2. In the private window open `https://dovira.ddev.site/?s=прививки`. **Must show:** no section «Prices».
3. On the home page type `прививки`. **Must show:** «Nothing found. Call us and we will help».
4. Open `https://dovira.ddev.site/?s=вакцинація`. **Must show:** the two vaccination rows.

## Covered by tests
The check command is green on this branch (317 plugin tests, 574 theme tests, 78 JavaScript tests).
- Item 2: a word of a group, begun or mistyped (`test_a_word_finds_what_the_other_words_of_its_group_name`), a word outside it (`test_a_word_in_no_group_finds_only_itself`), the other words of the query (`test_the_other_words_of_the_query_are_still_looked_for`).
- Item 4: `test_a_phrase_of_a_group_counts_only_whole`.
- Item 5: `test_the_list_is_the_ukrainian_one_in_either_language`, `test_the_russian_settings_do_not_offer_the_list`.
- Item 6: `test_an_install_without_a_dictionary_has_no_group`.
- Short words: `test_a_dictionary_word_that_is_passed_over_stands_for_nothing`.

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
