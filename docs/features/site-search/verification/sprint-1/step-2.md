# Verification — site-search, Sprint 1, Step 2: The matching rule

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-1-prices-in-search`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- One ordinary browser window and a terminal. No account and no password.
- About three minutes.
- This computer already holds everything needed. No database change is waiting and nothing has to be installed.

## What was built
Nothing you can see yet. The site now has the rule that decides whether what a visitor typed finds a title. The results page starts to use it in Step 3. By the rule:
- Capital or small letters, the kind of apostrophe, «ґ» or «г», «ё» or «е», punctuation and extra spaces make no difference.
- A title is found when it holds every word typed, or a word that begins with what was typed.
- A word of five letters or more may have one mistake: a letter wrong, missing, extra or swapped with its neighbour.
- A title is found by its Ukrainian text or by its Russian text.
- Words of one or two letters («до», «кг», «у») are passed over.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- An apostrophe is left out completely, so «обєм» typed without it finds «об’єм».
- A query made only of words of one or two letters («до 5 кг») finds nothing.
- A number of one or two digits is passed over in the same way, so «стерилізація 5 кг» finds what «стерилізація» finds.
- All the words of one query must be in the same language's title. A query that mixes the languages («стерилизация кішки») finds a row only when one of its two titles holds both words, allowing the one mistake per word.
- A mistake is allowed only in a whole word, not in a word that is only begun: «стери» finds, «стере» does not.

## What I saw myself
- I ran the rule from a terminal over the 722 Ukrainian price rows of this computer's copy of the site. «стерилізація», «Стерилізація», «Стерилизация», «стерелізація» and «стери» all found the same 22 rows. «стерилизация кошки» found 2 rows and «вакцинация» found «Вакцинація» and «Вакцинація в розпліднику».
- One search over all the rows took about 4 thousandths of a second.
- One service on this computer has a different number of price rows in Ukrainian and in Russian. Its rows can be found only by their Ukrainian titles.
- I requested the results page of «Стерилізація» from a terminal. It was identical to the page before this step.
- I did not open the site in a browser window.

## Items

### 1. The rule holds
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-1-prices-in-search`.
2. In the same terminal run `bin/check.sh` (about half a minute). **Must show:** `==> check: all green` as the last line.

### 2. The screen has not changed yet
1. Open `https://dovira.ddev.site/?s=Стерилізація`. **Must show:** 23 price rows under «Services found» and two tiles under «Services found in», as in Step 1.
2. Negative check: open `https://dovira.ddev.site/?s=стерилізація`. **Must show:** no price rows, only the same two tiles; the new rule reaches this page in Step 3.

## Covered by tests
The check command is green on this branch (317 plugin tests, 489 theme tests, 59 JavaScript tests).
- Item 1: letter case, apostrophes, «ґ»/«г», «ё»/«е», punctuation and spaces make no difference (`NormalizerTest`, and for the match itself `test_letter_case_does_not_decide_a_match`, `test_interchangeable_letters_do_not_decide_a_match`).
- Item 1: a word that is only begun finds (`test_a_query_word_that_begins_a_title_word_matches`).
- Item 1: one mistake in a long word finds and two do not (`test_one_mistyped_letter_in_a_long_word_matches`, `test_two_mistyped_letters_do_not_match`).
- Item 1: a short word allows no mistake (`test_a_short_word_tolerates_no_misspelling`).
- Item 1: every word must be in the title (`test_every_query_word_must_match`).
- Item 1: words of one or two letters are passed over (`test_words_of_one_or_two_letters_are_passed_over`).
- Item 1: a Russian query finds a row by its Russian title (`test_a_title_is_found_by_either_of_its_forms`).
- Item 1: the limits can be changed without changing the rule (`test_the_given_limits_decide`, `LimitsTest`).

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
