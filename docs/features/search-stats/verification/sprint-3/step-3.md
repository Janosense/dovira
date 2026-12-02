# Verification — search-stats, Sprint 3, Step 3: The weekly «шукали й не знайшли» block

Written by `/do-step` on 2026-12-02; followed on the task branch `search-stats/sprint-3-weekly`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- A browser signed in to wp-admin of the local site.
- A terminal and a text editor.
- About ten minutes.
- The local table already holds header searches of the last seven days that found nothing (from the checks of the last steps), so the block has something to list. Nothing has to be installed.
- The week is the seven days **before** today: a search you make today appears in the block only from tomorrow.

## What was built
- Once a week the daily Telegram report carries one more block, after the three search blocks: «🕳 Шукали й не знайшли за тиждень», with the header-search queries of the seven days before the report's day that found nothing every time, most searched first, then the latest; at most twenty rows, each `{n}. {query} — {count}`.
- A query that found something even once in the week is not listed.
- The block comes on Monday. A developer can name another day with a setting in code; staff see no new screen.
- A week with nothing to list adds no block, and on the other days the report is as before.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The rows say nothing more than the query and the count — every query in the block found nothing, so «нічого не знайдено» is not repeated on each row.
- The day is named in code, not on a settings screen, as the sprint asks. For this check you make today the day with a small local file that is never committed (item 1).
- A Monday report that is sent again by hand on Tuesday has no weekly block: the block belongs to the day the report is made.

## What I saw myself
- From the terminal, with today made the weekly day: the report's search blocks were four, the last one the weekly block with seven queries, in the order of item 2.2; with the default day back, the three blocks of before and no weekly block.
- From the database: «прививки» was searched three times this week, once with nothing found, and is not in the block.
- I did not press *Preview* in wp-admin: the admin pages asked for a sign-in, and I do not type passwords. The terminal check ran the same step of the report that *Preview* runs, without the Google Analytics part. I did not see the message in Telegram or on the production sites.

## Items

### 1. Today as the weekly day
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `search-stats/sprint-3-weekly`.
2. Create the folder `wp-content/mu-plugins` and in it the file `weekly-today.php` with these two lines:
   ```
   <?php
   add_filter( 'dovira_search_stats_not_found_weekday', static fn() => (int) wp_date( 'N' ) );
   ```
   Git ignores this folder, so the file never reaches a commit or a deploy.

### 2. The block in the report
1. Open `https://dovira.ddev.site/wp-admin/options-general.php?page=gatb-settings` («Налаштування» → «GA → Telegram») and press *Preview*. **Must show:** after «💊 Пошук у послугах» and before the link to Google Analytics, the block «🕳 Шукали й не знайшли за тиждень».
2. Read its rows. **Must show:** at the time of writing, `1. паспорт для собаки — 2`, then `каталог знижок`, `прививки кішки`, `стрилизац`, `стрилизаця`, `стрил` and `<b>x</b>`, each `— 1` (a search you made yesterday or later may add rows or change the counts).
3. **Must not show:** «прививки» — it was searched three times this week and found something twice.
4. **Must not show:** «нічого не знайдено» on any row of this block.

### 3. Not the weekly day
1. Delete `wp-content/mu-plugins/weekly-today.php` and the empty folder `wp-content/mu-plugins`.
2. Press *Preview* again. **Must show:** the three search blocks as before and no «🕳 Шукали й не знайшли за тиждень» (today is not Monday).

## Covered by tests
The check command passed: 317 plugin tests, 657 theme tests, 108 JS tests.
- Item 1: the day is the site's, not UTC's (`test_the_weekday_is_the_site_zones`); the filter names the day, Monday by default, a wrong value means Monday (`test_the_filter_names_the_day`, `test_a_day_out_of_range_means_monday`).
- Item 2: the week is the seven days before the report's day, also across the autumn clock change (`test_the_week_is_the_seven_days_before_the_reports_day`); the query keeps only queries that found nothing every time, by count then the latest, at most twenty (`test_the_query_of_the_week`); the block comes last in its shape, with long queries cut and values escaped (`test_the_weeks_block_comes_after_the_search_blocks`).
- Item 3: on another day the week is not read (`test_on_another_day_the_week_is_not_read`); an empty week adds no block (`test_an_empty_week_adds_no_block`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, expected and got, or `/fix-step <what failed>`; the fix lands on this branch.
