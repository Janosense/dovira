# Verification — site-search, Sprint 1, Step 1: Delta-audit of the search

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-1-prices-in-search`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- One ordinary browser window. No account and no password.
- A terminal for the two commands of item 1.
- About five minutes.
- This computer already holds everything needed. No database change is waiting and nothing has to be installed.

## What was built
Nothing you can see. The site now has an empty place for the new search feature, loaded together with the other features; the next steps fill it. The plan of the six sprints was compared with the rest of the site, and no sprint conflicts with an existing feature. These points are for later steps to handle:
- Today the results page prints the price of every city in each price row. From Step 3 of this sprint it shows only this site's city.
- The results page looks a city's phone up by the city's Ukrainian name, also on Russian pages. Step 3 of this sprint must look it up in the language of the page.
- A price row offered in both cities appears twice on a service's page, once per city tab. Sprint 4 must give such a row one address that works.
- When the connector or the translation command creates a Russian copy of a service, it carries over whatever is not translated. Sprint 3 must decide what happens to the link to a price page, so that a Russian row does not lead to a Ukrainian page.
- The site's settings are kept separately for Ukrainian and Russian. The lists of Sprints 5 and 6 that are one for both languages must be read from the Ukrainian settings.
- On blog pages the city question appears when a visitor clicks a link to services. The suggestions of Sprint 4 must be ordinary links, also when opened with Enter, so that the question still appears.
- Sprint 3 of the search statistics and Sprint 5 of this feature both change the two filters, so the one done second must keep the work of the first.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The two empty test folders each hold one empty hidden placeholder file, because the project's history cannot keep an empty folder. The placeholder goes when the first test is added.
- The list of what this feature relies on gained one item: the keywords of a service, by which the results page finds service tiles.
- The duration of the project's checks was empty in the testing document and is now filled in (22 seconds).
- Your "go go go. Do not ask me just do it your work" is recorded in the project's incident list, because the playbook asks for every correction to be recorded.

## What I saw myself
- I requested the results page of «Стерилізація» from a terminal before and after the change. The two pages were identical to the last character.
- I requested the home page in Ukrainian and in Russian and the services page. All three answered normally.
- I did not open the site in a browser window.

## Items

### 1. The local site opens as before
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-1-prices-in-search`.
2. In the same terminal run `ddev describe`. **Must show:** the project `dovira` as running (`OK`) with the address `https://dovira.ddev.site`.
3. Open `https://dovira.ddev.site/`. **Must show:** the home page as you know it, with the header, menu, blocks and footer and no error text.
4. Open `https://dovira.ddev.site/ru/`. **Must show:** the Russian home page as you know it, with no error text.
5. Open `https://dovira.ddev.site/services/`. **Must show:** the list of services as you know it, with no error text.

### 2. The results page of «Стерилізація» shows what it showed before
1. Open `https://dovira.ddev.site/?s=Стерилізація`. **Must show:** the results page with «Стерилізація» in its heading. Section headings may be in English («Services found», «Services found in»), as before this step, where no translation has been entered.
2. Look at the first section, «Services found». **Must show:** 23 price rows, from «Стерилізація лапароскопічно кішки» to «Реанімація».
3. Look at the section below it, «Services found in». **Must show:** two tiles, «Репродуктологія та допомога новонародженим» and «Ендоскопія», and no further section after them.
4. Negative check: open `https://dovira.ddev.site/?s=стерилізація` (small first letter). **Must show:** no price rows, because the search is not changed yet; only the two tiles are listed.

## Covered by tests
The check command is green on this branch (317 plugin tests, 458 theme tests, 59 JavaScript tests). No item above is proven by a test, because this step adds no rule.

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
