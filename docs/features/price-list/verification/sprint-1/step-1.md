# Verification — price-list, Sprint 1, Step 1: Delta-audit and the feature's skeleton

Written by `/do-step` on 2026-12-15; followed on the task branch `price-list/sprint-1-one-price-rows`, before `/close-step`.

## What you need
- About ten minutes: five to read the report below, five for the three pages in item 2.
- A terminal in `/Users/tymofii/Projects/php/dovira` for item 1, and an ordinary browser window.
- The local site running in DDEV (`https://dovira.ddev.site`). It was running when this guide was written. No database change is waiting and nothing has to be installed.

## What was built
Nothing you can see on the site. The site now loads an empty part for the price list, which the next steps fill. A folder for its tests exists too. Every other part of the site was read for where it meets the price list, and the report is below. The feature's description now also names the places the report found that it did not name before.

### Where the old fields of a price row are used today
A price row today has four fields the rework removes: «the price is the same in every city», the prices per city, the cities the row is shown in, and «Linked page». These places read or write them, grouped by the step of Sprint 2 that changes them:
- **Sprint 2, Step 1: the admin and the service page.** The price row's fields in wp-admin (`inc/acf/fields/post-type-service.php`). The service page with its city tabs and the «Детальніше» link of a linked page (`single-service.php`), the tabs' script (`init-service-price-lists.js`) and their styles (`source/styles/components/service.css`).
- **Sprint 2, Step 2: the search and the price page.** The search's list of price rows and the way it decides a row's city and price. The results page (`search.php`, which also prints «Детальніше»), the suggestions, the price page and the box of what other services have. The script that opens the right city tab when a found row is followed. The search's start-up file, which also loads the connector's price rule.
- **Sprint 2, Step 3: the connector.** The connector's price rule and the reading of a row. The tool that changes a price row, the tool that creates a service (whose description to Claude still mentions a linked page), the field descriptions it gives Claude, the Russian copy it makes, and its instructions.
- **Sprint 2, Step 4: the translate commands.** They copy a service's stored values as they are, including the four fields. After the clean-up there is nothing left of the four to copy.
- **Tests that hold rows with the old fields:** 17 test files of the connector and the search. Each changes in the step that changes the code it tests.

### Whether the three sprints conflict with the other features
- **The page cache:** the migration's write (Sprint 1, Step 3) announces the change once. That drops every kept page and the search's kept list of price rows. Sprint 2, Step 2 makes the search rebuild a list kept by older code. No conflict.
- **The search statistics:** the count a price list's filter records becomes the count of the one list in Sprint 2, Step 1. No conflict.
- **The city pop-up:** the rework only reads which city this install is. No conflict.
- **The connector:** the migration reuses the connector's database dump. The connector loads the dump only where WordPress's Abilities API and the MCP adapter plugin are present, so Sprint 1, Step 3 must load it itself. Calling it with no session takes a new dump every time, and a dump that fails stops with an error, which is what «no dump, no write» needs. No conflict.
- **Within this feature's own plan there is one conflict; see «What differs» below.**

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **Sprint 2's order of steps breaks the search and the connector between its steps.** Sprint 2, Step 1 removes the old fields from wp-admin. When a field is removed, WordPress no longer returns its stored value to the code, even though the value stays in the database. The search decides whether to show a row by its ticked cities, and the connector decides a price by «the price is the same in every city». So from Step 1's close until Step 2's close the search finds no price row, and until Step 3's close the connector shows no price. Step 1's own check, «a suggestion of the header search opens the list at its row», would then fail. This changes nothing in this step. My recommendation is a re-planning chat before `/plan-step price-list 2 1`. One option is to move the removal of the four fields from wp-admin to a step after the search and the connector use the one price. Another is to have Step 1 switch the search and the connector to the one price together with the removal.
- **The services list counts rows the install hides.** On the services list, each service's tile shows «Послуг: N» and is found by the titles of all its stored rows, including the rows this install does not show. After the migration deletes those rows (Sprint 1, Step 3), the number goes down, and the deleted titles no longer find the tile. The sprint promises the same rows and prices on the service pages, price pages and search results, and it says nothing about this list. The number becomes the one the service page shows. Look at it during Step 3's check.
- **Where this report is written.** The sprint asked for the list of places «in the plan». The plan holds only its fixed parts, so the list is here, as in the page cache's first step.
- **An old note no longer holds.** The project's open list still says the local site sends the connector's dumps to the development server's folder. The local site no longer has that setting, so dumps go to `wp-content/backup-db` on this computer, which does not exist yet and is created by the first dump. Sprint 1, Step 3's local check relies on this.
- **The feature's description gained:** the service page's tab styles, the search's two scripts that open a city tab, the search's start-up file, and the connector's create-a-service tool, together with the condition under which the connector loads its dump.

## What I saw myself
- In a terminal, on this branch, I requested `https://dovira.ddev.site/`. It answered normally, with the services list.
- I requested `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`. It answered normally: one city tab «Харків» above a price list of 48 rows, each with «Записатись».
- I requested `https://dovira.ddev.site/?s=стерилізація`. It answered with «Результати пошуку для запиту:», a «Ціни:» group of 12 price rows, the first «Стерилізація лапароскопічно кішки», and no error.
- I did not open these pages in a browser.

## Items

### 1. The branch
1. In the terminal, run `git checkout price-list/sprint-1-one-price-rows`. **Must show:** `Switched to branch 'price-list/sprint-1-one-price-rows'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. The home page, a service page and the results of a search open as before
1. In the browser, open `https://dovira.ddev.site/`. **Must show:** the home page as usual, with the services list and its tiles, each tile with «Послуг: N».
2. Open `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`. **Must show:** «Репродуктологія та допомога новонародженим» with the city tab «Харків» above its price list of 48 rows, each with its price or the city's phone and «Записатись», as before this step.
3. Type `стерилізація` into the search field of the header and press Enter. **Must show:** the results page «Результати пошуку для запиту:» with a «Ціни:» group of 12 rows, the first «Стерилізація лапароскопічно кішки», each with its price.
4. On any of the three pages, look for an error message («Fatal error», «There has been a critical error on this website»). **Must show:** none.

## Covered by tests
The check command ran all green in 20 seconds, the 109 browser-script tests among them. This step adds no rule, so no test covers its items.

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
