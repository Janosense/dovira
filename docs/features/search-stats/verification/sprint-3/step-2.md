# Verification — search-stats, Sprint 3, Step 2: A click on a result is recorded

Written by `/do-step` on 2026-12-01; followed on the task branch `search-stats/sprint-3-clicks`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- A private browser window for the site, and an ordinary one signed in to wp-admin for item 5.
- A terminal. After every action the rows are read with this command, called **the clicks** below:
  `ddev wp db query "SELECT id, level, query_text, kind, post_id, row_position FROM wp_dovira_search_clicks ORDER BY id DESC LIMIT 5"`
- About twenty minutes.
- This computer's table of clicks exists already (it made itself at the first visit) and holds seven rows from my own check. Nothing has to be installed.
- The labels of the site stand in English here: «Prices», «Services found in», «Pages found», «News found», «All results», «Book an appointment».

## What was built
- A found item a visitor opens is recorded: on the results page, among the suggestions, in the filtered services list, in a filtered price list and in the list of what other services have.
- A row keeps the search (`site`, `services` or `service`), the query, what was opened (its kind, its page and, for a price, its place in the price list) and the time, and nothing of the visitor.
- Rows older than the retention of the searches (90 days) are deleted with them.
- Nothing looks different, and the daily report is as before.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- Kinds: `price_page`, `price`, `service`, `page`, `post` (a blog article), `employee`, `quick_link` (the card).
- The link inside a found price — its own link or its price page — is what counts as opening it: a price's own link gives `price`, its price page `price_page`.
- «Book an appointment», «All results» and the popular services of an empty page are no found items and record nothing.
- In a list without a text of three letters in its filter a click records nothing, for nothing was searched.
- Only an ordinary click counts, also with Ctrl or Cmd; opening with the middle button does not.
- A suggested service gives the kind `service`, though its link leads to the first of its prices.
- On a Russian page the Russian copy's number is kept.

## What I saw myself
- In Chrome, signed in on the local site, read from the clicks: items 1.3, 2.1, 2.3–2.4 (by script for the links), 3.1–3.2, 4.1–4.2, and that «Book an appointment» gave none. The second list of item 4 I opened by script.
- From the terminal: the attributes of a team member and of a price page, and that an empty page has none.
- I did not try the quick-link card, the Russian site, a price's own link, the deletion of old rows, other browsers or a phone, and I did not see the production sites.

## Items

### 1. The branch and the table
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `search-stats/sprint-3-clicks`.
2. Run `ddev wp db query "DESCRIBE wp_dovira_search_clicks"`. **Must show:** seven columns: id, level, query_text, kind, post_id, row_position, created_at; none for an address, a device, a cookie or a user.
3. Run the command of the clicks. **Must show:** the last rows; note the largest `id`.

### 2. The results page
1. In the private window open `https://dovira.ddev.site/?s=стерилізація`, press the first tile under «Services found in», and read the clicks. **Must show:** one new row: `site`, `стерилізація`, `service`, 75, row empty.
2. Go back, press «Book an appointment» of the first price and close the dialog. **Must show:** no new row.
3. Open `https://dovira.ddev.site/?s=вакцинація` and press the first link under «Pages found». **Must show:** one new row: `site`, `вакцинація`, `page`, 1700.
4. Go back and press the article under «News found». **Must show:** one new row with the kind `post`.
5. Open `https://dovira.ddev.site/?s=перевірка` and press the violet link with the arrow under the price. **Must show:** one new row: `site`, `перевірка`, `price_page`, 1791.
6. Open `https://dovira.ddev.site/?s=узд` and press the team member. **Must show:** one new row: `employee`, 271.
7. Open `https://dovira.ddev.site/ru/?s=вакцинация`, press the first link under «Prices» that leads anywhere, or a tile if there is one. **Must show:** a new row with the query `вакцинация`; if nothing there can be opened, no row.

### 3. The suggestions
1. Open `https://dovira.ddev.site/`, type `стери` into the header search, wait for the list and press the first item under «Prices». **Must show:** one new row: `site`, `стери`, `price`, 60, row 22, and the page stands at `#price-kharkiv-22`.
2. Open `https://dovira.ddev.site/`, type `стери`, wait, press the down arrow once and Enter. **Must show:** one new row: `price_page`, 1791.
3. Open `https://dovira.ddev.site/`, type `стери`, wait and press «Ендоскопія» under «Services». **Must show:** one new row: `service`, 60.
4. Open `https://dovira.ddev.site/`, type `стери`, wait and press «All results». **Must show:** no new row.

### 4. The filters
1. Open `https://dovira.ddev.site/services/` and press the first service. **Must show:** no new row.
2. Open it again, type `стери` into the filter and press the second service left. **Must show:** one new row: `services`, `стери`, `service`, 75.
3. Open `https://dovira.ddev.site/services/endoscopy/`, type `чіпування` into the filter, wait for the list of other services and press «Чіпування (введення чіпа)». **Must show:** one new row: `service`, `чіпування`, `price`, 18, row 12.
4. Open `https://dovira.ddev.site/services/endoscopy/`, type `стерилізація лапароскопічно кішки` into the filter and press the link with the arrow under the row. **Must show:** one new row: `service`, `price_page`, 1791.

### 5. The quick-link card
1. In wp-admin (Українська) add in «Settings» → «Search» the quick link `контакти` → «Контакти», press «Оновити», open `https://dovira.ddev.site/?s=контакти` in the private window and press «Go to page». **Must show:** one new row: `site`, `контакти`, `quick_link`, 219. Remove the entry afterwards if you do not want to keep it.

### 6. A malformed click
1. In the terminal run `curl -sk -o /dev/null -w '%{http_code}\n' -H 'Content-Type: application/json' -d '{"level":"site","query":"x","kind":"page","post_id":60}' https://dovira.ddev.site/wp-json/dovira/v1/search-stats/click`. **Must show:** `400` (60 is a service, not a page).
2. Read the clicks. **Must show:** no new row.

### 7. Old rows
1. Run `ddev wp db query "INSERT INTO wp_dovira_search_clicks (level, query_text, kind, post_id, created_at) VALUES ('site', 'старий', 'page', 219, '2026-01-01 00:00:00')"`, then `ddev wp cron event run dovira_search_stats_purge`. **Must show:** the event executed.
2. Run `ddev wp db query "SELECT COUNT(*) FROM wp_dovira_search_clicks WHERE query_text = 'старий'"`. **Must show:** 0; and the clicks show your other rows still there.

## Covered by tests
The check command passed: 317 plugin tests, 646 theme tests, 108 JS tests.
- Item 1.2: both tables with every column (`test_dbdelta_receives_both_tables_with_every_column_and_key`).
- Items 2–4: a click of every kind is stored with its query and nothing else (`test_a_click_is_stored_with_its_query_and_what_was_opened`); what an item is (`test_an_item_names_its_kind_and_post_and_a_price_its_row`, `is known by its attributes, a price with its row`).
- Item 3: a chosen suggestion of each group, and «All results» as nothing (`is recorded as what it is, a price with its row, and «Всі результати» as nothing`).
- Item 4.1: a filter that does not filter (`belongs to a filter only while it filters`).
- Item 6: every malformed click (`test_a_malformed_click_is_refused_before_any_write`).
- Item 7: both tables are purged (`test_the_default_retention_deletes_rows_older_than_90_days`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, expected and got, or `/fix-step <what failed>`; the fix lands on this branch.
