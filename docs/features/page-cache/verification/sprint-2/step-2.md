# Verification — page-cache, Sprint 2, Step 2: The installs' set-up checklist

Written by `/do-step` on 2026-12-11; followed on the task branch `page-cache/sprint-2-search-list-set-up`, before `/close-step`.

## What you need
- The checklist `docs/ops/page-cache-production-checklist.md`, opened in your editor.
- For items 2–4: the deploy of `master` to dev and Kharkiv, and of `kyiv` (with `master` merged in) to Kyiv. Each is your own action, and nothing here can be seen before it.
- SSH access to the hosting account, a terminal there in each install's folder (the one holding its `wp-config.php`), a private browser window, and wp-admin of each install.
- About fifteen minutes per install.
- On this computer the local site is already switched on, so the checklist's commands can be tried locally too, with `ddev wp` in place of `wp`.

## What was built
- A checklist for a person, in `docs/ops/`, to go through once per install: dev, Kharkiv and Kyiv. It covers:
  - what to check before switching on: no other page cache, the site always opening in Ukrainian, whether «Dovira SEO» is active, and that the site can make its copies' folder;
  - the two set-up items, word for word: the file `wp-content/advanced-cache.php` and the `WP_CACHE` line of `wp-config.php`;
  - how to see that a copy answers, that a signed-in person and the search get none, and that a changed price is on the page at the next visit;
  - how to switch the copies off;
  - a table to note the date and the «Dovira SEO» answer for each install.
- The project's description of the environments now points to this checklist, next to the other per-install items.
- No code changed in this step.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The sprint asked to name the two set-up items where the environments are described. They were already named there since the feature was planned, so only a pointer to the checklist was added.
- The checklist also starts with the two per-install checks Sprint 1 left open: Polylang's «Detect browser language» must be off, and whether «Dovira SEO» is active is noted. If «Dovira SEO» is active, the checklist adds a comparison of a page's head from its copy against the same page built anew.
- Even without the set-up, the deployed code already keeps copies on each install and drops them on every change, but answers none of them. The checklist says so, so the files in `wp-content/cache/dovira-pages/` after the deploy are not a surprise.

## What I saw myself
- I ran the checklist's commands on the local site:
  - Polylang's browser detection printed `false`;
  - «Dovira SEO» printed `inactive`;
  - `wp-content` printed `writable`;
  - `WP_CACHE` printed `true`.
  - The list of active plugins holds no cache plugin.
  - The services list came back in 0.43 s, then in 0.02 s from its copy.
  - The copies' folder listed copy files, `generation` and `ignored.json`.
- I did not reach dev, Kharkiv or Kyiv: nothing is deployed from this step.
- The check command was not run: this step changes no code, so the last green run of Step 1 stands for this tree.

## Items

### 1. The checklist reads clearly
1. Open `docs/ops/page-cache-production-checklist.md`. **Must show:** sections A (before switching on), B (switching on), C (checking), D (switching off) and E (a table of the three installs).
2. Read B1. **Must show:** the five lines of `wp-content/advanced-cache.php`, the same as `ddev exec cat wp-content/advanced-cache.php` prints for the local site.
3. Read every command of A–D. **Must show:** none asks for something you do not have over SSH or in wp-admin.

### 2. Dev — not verifiable locally: verified by the next deploy of `master` to dev
1. After the deploy, go through A–C on `dev.dovira.vet`. **Must show:** every box ticked. In C1, a page opened twice in a private window ends with «копія від …».
2. In C4, change a price in wp-admin. **Must show:** the new price on the page at the next visit in the private window.
3. Fill the dev row of table E. **Must show:** the date and the answer of A3.

### 3. Kharkiv — not verifiable locally: verified by the next deploy of `master` to `dovira.vet`
1. After the deploy, go through A–C on `dovira.vet`. **Must show:** every box ticked, «копія від …» at the end of a page opened twice.
2. In C4, change a price. **Must show:** the new price at the next visit.
3. Fill the Kharkiv row of table E.

### 4. Kyiv — not verifiable locally: verified by the next deploy of `kyiv` to `kyiv.dovira.vet`
1. After merging `master` into `kyiv` and deploying, go through A–C on `kyiv.dovira.vet`. **Must show:** every box ticked, «копія від …» at the end of a page opened twice.
2. In C4, change a price. **Must show:** the new price at the next visit.
3. Fill the Kyiv row of table E.

## Covered by tests
No test: this step adds no code. The check command was last green on this tree's code at Step 1: 317 plugin tests, 760 theme tests and 109 JavaScript tests.

## Done
Item 1 holds → run `/close-step`. Items 2–4 can only be seen after the deploys: closing records them as still owed, until you have gone through the checklist on each install. An item fails → write what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
