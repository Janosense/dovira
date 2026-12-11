# Verification — page-cache, Sprint 1, Step 4: Any change drops the copies

Written by `/do-step` on 2026-12-11; followed on the task branch `page-cache/sprint-1-page-copies`, before `/close-step`.

## What you need
- The local site running at `https://dovira.ddev.site`, set up to answer from copies since Step 3. It was running when this guide was written.
- One private browser window: you look at the site there as a visitor.
- One ordinary window in which you sign in to wp-admin as `tymofii.s`, with your own password: you make the changes there.
- A terminal in `/Users/tymofii/Projects/php/dovira`.
- About twenty-five minutes.
- To see the end of a page's source in the browser: right-click the page → «View Page Source» (or `⌥⌘U`), then scroll to the very bottom.
- Every change below is put back at the end of its item, so the local database ends as it began. The exception is item 6: sending the contact form adds one conversation to wp-admin → «Звернення». No Telegram message goes out, because this computer has no bot key.

## What was built
- Saving any change that a public page shows removes every copy of the site, so the next visitor sees the change. This covers:
  - a page, article, service, team member or vacancy, with its prices, texts and pictures;
  - a category or a city;
  - the «Settings» page in either language;
  - a menu;
  - a string translation;
  - the order of services or of the team by dragging, and its «Reset order»;
  - a replaced picture;
  - a contact form's fields;
  - the site's name and Yoast's titles;
  - a staff member's name;
  - a theme or plugin switched on or off.
- The same happens when the change comes through the connector, from a `wp dovira` command, or from a scheduled article being published by WordPress's timer.
- The copies are removed once, at the end of the save, even when one save writes many pieces. The first visit after that is built anew, with no «копія від» line, and keeps a fresh copy.
- Things that change no public page remove nothing:
  - a sent form, the blood-donor questionnaire, a vacancy application with its CV;
  - a search being recorded, the daily report;
  - a draft autosaved while staff type;
  - only opening a screen in wp-admin.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The sprint planned to announce changes from inside the connector and the `wp dovira` commands. That turned out unnecessary: WordPress already signals each of their writes, the price row included. So the copies are removed at the end of whatever request made the change, and neither the connector nor the commands were touched.
- The services list (`/services/`) shows no prices, so a price change cannot be seen on it. Item 3 checks instead that its copy was removed: the next visit has no «копія від» line.
- Yoast keeps its own counts and timestamps in one of its settings, and rewrites it while staff browse wp-admin. If that counted, every wp-admin visit would remove all copies. So only the parts of that setting a page shows count: the site verification codes, and what Yoast removes from a page's head.
- A draft saved or changed removes nothing, because no visitor sees it; publishing or unpublishing it does. An article restored from the trash comes back as a draft, so it removes the copies only once it is published again.
- A page that was being built at the moment the copies were removed is not kept, because it might show the old content.

## What I saw myself
- From a terminal I opened the service «Реабілітація», the services list and the Russian home page twice each: all three had copies.
- I saved «Реабілітація» again with its title unchanged, from the command line. All copies were removed. The next visit had no «копія від» line, and the one after ended with a new time.
- I then opened, as `tymofii.s`, the dashboard, a service's edit screen, the services list, the menus, the general settings, Yoast's dashboard, the pages list, the media library, the plugins and the updates screens. The first round removed all copies: Yoast had rewritten its own counts. I narrowed what counts in Yoast's setting as described above. Then I opened the same screens again: Yoast rewrote its counts once more, and no copy was removed.
- I did not change a price, the «Settings», a menu or the order, and I did not send a form; those are items 3–6.
- I did not open the site in a browser window.
- The check command is green on this branch.

## Items

### 1. Start
1. In the terminal, run `git status`. **Must show:** `On branch page-cache/sprint-1-page-copies` and `nothing to commit, working tree clean`.
2. Run `ddev exec grep -n WP_CACHE wp-config.php`. **Must show:** `define( 'WP_CACHE', true );`, so the site answers from copies.

### 2. The service page and the services list have copies
1. In the private window, open `https://dovira.ddev.site/services/anesthesia-support/` and reload it once. **Must show:** «Анестезіологічний супровід». Its first row, «Передопераційний огляд анестезіологом», costs `420 грн`.
2. Look at the bottom of its source. **Must show:** `<!-- копія від 2026-12-11 HH:MM:SS -->`.
3. Open `https://dovira.ddev.site/services/` and reload it once, then look at the bottom of its source. **Must show:** a «копія від» line.
4. Open `https://dovira.ddev.site/ru/services/anesteziologicheskoe-soprovozhdenie/` and reload it once. **Must show:** the Russian page, whose first row costs `420 грн`, and a «копія від» line at the bottom of its source.

### 3. A changed price is on the site at the next visit, in both languages
1. In the ordinary window, go to wp-admin → «Послуги», open «Анестезіологічний супровід», and in its prices find the row «Передопераційний огляд анестезіологом». **Must show:** the price for Харків is `420`.
2. Change it to `425` and press «Оновити». **Must show:** «Запис оновлено.»
3. In the private window, reload `https://dovira.ddev.site/services/anesthesia-support/`. **Must show:** the row costs `425 грн`, and the bottom of the source has no «копія від» line.
4. Reload it again and look at the bottom of the source. **Must show:** a «копія від» line with the current time.
5. Reload `https://dovira.ddev.site/services/` and look at the bottom of its source. **Must show:** no «копія від» line; the list was built anew.
6. Reload `https://dovira.ddev.site/ru/services/anesteziologicheskoe-soprovozhdenie/`. **Must show:** the first row costs `425 грн`.
7. Put it back: in wp-admin set the price to `420` and press «Оновити». Then reload the Ukrainian page in the private window. **Must show:** `420 грн`.

### 4. A phone in «Settings», a menu item and the order of services are on the site at the next visit
1. In the private window, open `https://dovira.ddev.site/services/` and reload it once. **Must show:** the phone `+38 (068) 079-39-82` on the page, and a «копія від» line at the bottom of the source.
2. In wp-admin open «Settings» in the left menu (the English one, not WordPress's «Налаштування») → the tab «Контакти» → «Міста», the first city's «Телефони». Change the «Номер телефону» `+38 (068) 079-39-82` to `+38 (068) 079-39-83` and press «Оновити». **Must show:** the notice that the options were updated.
3. Reload the services list in the private window. **Must show:** `+38 (068) 079-39-83` where the old number was.
4. Put the phone back to `+38 (068) 079-39-82` and press «Оновити». Then reload the list. **Must show:** `+38 (068) 079-39-82`.
5. In wp-admin open «Зовнішній вигляд» → «Меню», choose «Головне меню», open the item «Блог», change its «Мітка навігації» to `Блог клініки` and press «Зберегти меню». **Must show:** the notice that the menu was updated.
6. Reload the services list in the private window. **Must show:** `Блог клініки` in the main menu.
7. Change the label back to `Блог` and press «Зберегти меню». Then reload. **Must show:** `Блог` in the main menu.
8. Reload the services list once more. **Must show:** the first two cards are «Приймальне відділення» and then «Базові терапевтичні маніпуляції».
9. In wp-admin open «Послуги» and drag «Базові терапевтичні маніпуляції» above «Приймальне відділення». **Must show:** the list keeps the new order after the drag.
10. Reload the services list in the private window. **Must show:** «Базові терапевтичні маніпуляції» first, «Приймальне відділення» second.
11. Drag them back in wp-admin, then reload the services list. **Must show:** «Приймальне відділення» first again.

### 5. Only opening wp-admin removes nothing
1. In the private window, reload `https://dovira.ddev.site/services/` twice, then look at the bottom of the source. **Must show:** a «копія від» line; note its time.
2. In wp-admin, open the dashboard, the «Послуги» list and the edit screen of «Анестезіологічний супровід», then leave it without saving. **Must show:** the screens, as usual.
3. Reload the services list in the private window and look at the bottom of the source. **Must show:** the same «копія від» time as in step 1.

### 6. A sent contact form removes nothing
1. In the private window, open `https://dovira.ddev.site/contacts/` and reload `https://dovira.ddev.site/services/` once. Then look at the bottom of the services list's source. **Must show:** a «копія від» line; note its time.
2. On `https://dovira.ddev.site/contacts/`, fill in the contact form with any name and the phone `+38 (099) 000-00-00`, and send it. **Must show:** the form's thank-you message.
3. Reload `https://dovira.ddev.site/services/` and look at the bottom of the source. **Must show:** the same «копія від» time as in step 1.
4. In wp-admin open «Звернення». **Must show:** the new conversation at the top. You may move it to the trash.

## Covered by tests
The check command is green: 317 plugin tests, 757 theme tests and 109 JavaScript tests. The theme tests include 60 for the page copies.
- A saved change of content, settings, menus or translations removes the copies once, at the very end of the save (items 3 and 4) (`ChangesTest::test_a_saved_change_of_content_settings_menus_or_translations_fires_the_action_once_at_the_end`, `ChangesTest::test_each_way_of_change_drops_the_copies`, `ChangesTest::test_the_action_drops_the_copies_and_the_very_end_of_the_request_fires_it`).
- A change through the connector or a command removes the copies like a save in wp-admin: a price row's fields alone, and the Russian «Settings» (`ChangesTest::test_each_way_of_change_drops_the_copies`).
- A form record and its file, a draft, a revision, only opening a post, Yoast's own counts, and the options of the report and of WordPress remove nothing (items 5 and 6) (`ChangesTest::test_what_changes_no_public_page_drops_nothing`).
- Removing the copies empties this site's folder and leaves the other city's (`StoreTest::test_a_drop_removes_every_copy_of_its_folder_and_leaves_another_installs`).
- A page being built while the copies are removed is not kept (`CaptureTest::test_a_page_whose_build_spans_a_drop_is_not_kept`).

## Done
Every item holds → run `/close-step`. An item fails → write what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
