# Verification — site-search, Sprint 7, Step 1: Staff members on the results page

Written by `/do-step` on 2026-12-09; followed on the task branch `site-search/sprint-7-staff-results`, before `/close-step`.

## What you need
- The local Kharkiv site at https://dovira.ddev.site, running (it was running when this guide was written), and an ordinary browser window.
- Your own administrator account on the local site (`tymofii.s`) with its password, for wp-admin.
- About 15 minutes.
- What this computer holds: 56 staff members («Працівники» in wp-admin), 51 published and 5 drafts, all in Ukrainian; most are ticked for Харків, a few for no city.
- What it lacks: **every staff member's «Посада» (position) is empty in the local database.** Item 3 has you fill in three positions first; item 5 puts back what it changes.
- Nothing to build or import: the step changes no styles or scripts.

## What was built
- The team section of the search results page («Знайдені люди, що створюють довіру») now lists only staff members of this city whose name and position, taken together, contain every word you typed. Letter case doesn't matter, and the beginning of a word is enough.
- Staff members found by their name come first, then those found by their position, each group in the order of the team page.
- A staff member is no longer found by a word that is only in their page (their description, their facts, the line under the name) or in key words. A mistyped word or a word from the synonym dictionary also finds nobody.
- A staff member who is a draft, or who isn't ticked for this site's city, is never listed.
- A search that finds only staff members shows them and no longer counts as "nothing found".

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- "Found by the name" means the name alone holds every word of the search. A staff member found only by mixing words from the name and the position (for example «форкун хірург») counts as found by the position.
- A staff member has one card for both languages, so the Russian results page lists the same staff members as the Ukrainian one, by the Ukrainian name and position. Until now the Russian page could not show any, because every card is Ukrainian.
- "The order of the team page" is the order staff set by dragging in the «Працівники» list (the same order the team block shows).

## What I saw myself
- In a terminal against the local site: «Форк» lists «Форкун Валерія Ігорівна» in the team section, and the page records 1 result, not 0. The Russian page `/ru/?s=Форк` lists her too. «хірург», «лікар» and «вакцинація» list no team section (no position is filled in locally).
- I did not open wp-admin or change any staff member. The positions, the draft and the city in items 3–5 were not tried.

## Items

### 1. SearchResults — a surname in lower case and its first four letters
1. On the branch `site-search/sprint-7-staff-results`, open https://dovira.ddev.site/?s=форкун **Must show:** the heading «Знайдені люди, що створюють довіру:» with one card, «Форкун Валерія Ігорівна».
2. Look at the top of the same page. **Must show:** no «Нічого не знайшли» block.
3. Open https://dovira.ddev.site/?s=ФОРК **Must show:** the same single card «Форкун Валерія Ігорівна» in the team section.
4. Open https://dovira.ddev.site/ru/?s=форк **Must show:** the same card on the Russian page.

### 2. SearchResults — a word only in a staff member's page finds nobody
1. Open https://dovira.ddev.site/employees/forkun-valeriia-igorivna/ **Must show:** the line «Практикуючий спеціаліст з 2010 року» on her page.
2. Open https://dovira.ddev.site/?s=практикуючий **Must show:** no team section on the page.
3. Open https://dovira.ddev.site/?s=чіпування (a word in the descriptions of several staff members) **Must show:** no team section on the page.

### 3. SearchResults — the beginning of a speciality written in a position
1. In wp-admin, open «Працівники» → «Форкун Валерія Ігорівна», type «Лаборант» into «Посада» and press «Оновити». **Must show:** «Запис оновлено.»
2. Open «Працівники» → «Казанцев Роман Геннадійович», type «Лікар-хірург» into «Посада» and press «Оновити». **Must show:** «Запис оновлено.»
3. Open «Працівники» → «Борзаков Михайло Юрійович», type «Хірург, ортопед» into «Посада» and press «Оновити». **Must show:** «Запис оновлено.»
4. Open https://dovira.ddev.site/?s=хірур **Must show:** the team section with exactly two cards, «Казанцев Роман Геннадійович» first, then «Борзаков Михайло Юрійович».
5. Open https://dovira.ddev.site/?s=лаб **Must show:** the team section with exactly two cards, «Лабушняк Андрій Павлович» (found by his name) first, then «Форкун Валерія Ігорівна» (found by her position «Лаборант»), although she comes first on the team page.
6. Open https://dovira.ddev.site/?s=казанцев%20хірург **Must show:** the team section with the single card «Казанцев Роман Геннадійович».
7. Open https://dovira.ddev.site/?s=борзаков%20лаборант **Must show:** no team section (each word belongs to a different staff member).

### 4. SearchResults — a Russian spelling finds nobody
1. Open https://dovira.ddev.site/?s=хирург **Must show:** no team section, although two staff members have «хірург» in their position.

### 5. SearchResults — a draft and a staff member of another city are not listed
1. In wp-admin, open «Працівники» → «Казанцев Роман Геннадійович», set the status to «Чернетка» and press «Зберегти чернетку». **Must show:** «Чернетку оновлено.» (or the same wording your admin gives for a saved draft).
2. Open «Працівники» → «Борзаков Михайло Юрійович», untick «Харків» in the «Місто» box and press «Оновити». **Must show:** «Запис оновлено.» and «Харків» unticked.
3. Open https://dovira.ddev.site/?s=хірур **Must show:** no team section.
4. Put everything back: publish «Казанцев Роман Геннадійович» again (press «Опублікувати»), tick «Харків» again for «Борзаков Михайло Юрійович», and clear «Посада» on the three staff members of item 3. **Must show:** https://dovira.ddev.site/?s=хірур with no team section and https://dovira.ddev.site/?s=лаб with the single card «Лабушняк Андрій Павлович».

## Covered by tests
`bin/check.sh` passed on the final tree of the step: every PHP suite and the 107 JavaScript tests, including the 8 new staff search tests.
- A staff member is found by a word of the name or the position in any letter case, and by a word only begun (`StaffSearchTest::test_a_staff_member_is_found_by_a_word_of_the_name_or_the_position_in_any_case_also_begun`).
- A mistyped word and the Russian «хирург» find nobody (`StaffSearchTest::test_a_mistyped_word_finds_nobody`).
- A synonym from the dictionary finds nobody (`StaffSearchTest::test_a_word_of_a_dictionary_group_finds_nobody_by_its_synonym`).
- Every word must be in the name and the position of one staff member (`StaffSearchTest::test_every_word_must_be_in_the_name_and_the_position_of_one_staff_member`).
- A word only in the page text finds nobody (`StaffSearchTest::test_a_word_only_in_the_page_text_finds_nobody`).
- Only published staff members of this site's city are asked for, in either language, in the team page's order (`StaffSearchTest::test_only_published_staff_members_of_this_city_are_asked_for_in_any_language`).
- Name matches come before position matches, each in the team's order (`StaffSearchTest::test_name_matches_come_before_position_matches_each_in_the_teams_order`).

## Done
Every item holds → run `/close-step`. An item fails → say what you did, what you expected and what you got (or run `/fix-step <what failed>`); the fix lands on this branch.
