# Set-up checklist — page copies (page-cache) on the Dovira installs

A public page is answered from a kept copy before WordPress loads, so a visit
costs the host almost no processor time. Any saved change of content,
«Settings», a menu or a translation drops every copy of that install, so the
next visitor sees it. The code arrives with the deploy. It answers nothing
until the install has its two set-up items: `WP_CACHE` in `wp-config.php`,
and the file `wp-content/advanced-cache.php`. Both stay outside git, one pair
per install.

Work through A–D **once per install**, in order:
- dev — `dev.dovira.vet`, webroot `/home/dovirave/dovira.vet/dev`;
- Kharkiv — `dovira.vet`, deployed by hand from `master`;
- Kyiv — `kyiv.dovira.vet`, from `kyiv` after `master` is merged into it.

Deploying is the user's own action, never a step's. This checklist starts once
the files are on the server. Every `wp …` command runs over SSH, from the
install's folder: the one that holds its `wp-config.php`.

Even before the set-up, the deployed code already keeps copies in
`wp-content/cache/dovira-pages/`, and drops them on every change. It answers
none of them. That costs a little disk and nothing else.

---

## A. Before switching on

- [ ] **A1. No other page cache.** Only this feature may answer pages
      (DECISIONS 2026-12-11 — copies are kept, served and dropped by the
      theme's own code, with no cache plugin).
      - `ls -la wp-content/advanced-cache.php` must say *No such file or directory*.
      - `grep -n "WP_CACHE" wp-config.php` must print nothing.
      - `wp plugin list --status=active --field=name` must list no cache plugin
        (`litespeed-cache`, `wp-super-cache`, `w3-total-cache`, `wp-rocket`,
        `wp-fastest-cache`).
      - If any of these is there, stop and ask the developer: another drop-in
        would be overwritten, or would answer pages by rules of its own.
- [ ] **A2. The site always opens in Ukrainian.** A copy of the home page is
      the same for every visitor, so Polylang must not choose the language
      from the browser.
      - Run `wp eval 'var_export( get_option( "polylang" )["browser"] ?? null );'`.
        It must print `false` or `0`.
      - Otherwise, in wp-admin → Languages → Settings, open «Detect browser
        language», switch it off and save. Then run the command again.
- [ ] **A3. Whether «Dovira SEO» is active.**
      - Run `wp plugin is-active dovira-seo && echo active || echo inactive`.
        Write down the answer here.
      - If it is active, its two rewrites of the page are kept in the copy as
        the visitor received them. Item C1 then also compares the two answers.
- [ ] **A4. The copies' folder can be made.**
      - Run `wp eval 'echo wp_is_writable( WP_CONTENT_DIR ) ? "writable" : "NOT writable", "\n";'`.
        It must print `writable`.
      - The folder `wp-content/cache/dovira-pages/` is made by the site itself
        at the first visit. Nobody creates it by hand.

## B. Switching on

- [ ] **B1. The drop-in.** Create `wp-content/advanced-cache.php` with
      exactly this content (it only loads the theme's file, and does nothing
      if the theme's file is missing):
      ```php
      <?php
      $dovira_serve = WP_CONTENT_DIR . '/themes/dovira/inc/features/page-cache/serve.php';
      if ( is_readable( $dovira_serve ) ) {
      	require $dovira_serve;
      }
      ```
- [ ] **B2. The constant.** In `wp-config.php`, above
      `/* That's all, stop editing! */`, add:
      ```php
      define( 'WP_CACHE', true );
      ```
- [ ] **B3. Check both.**
      - `wp eval 'var_export( WP_CACHE );'` must print `true`.
      - `cat wp-content/advanced-cache.php` must show the five lines of B1.

## C. Checking

- [ ] **C1. A copy answers.**
      - In a private browser window, open any service page, for example
        `https://{host}/services/anesthesia-support/`, and reload it once.
        Right-click → «View Page Source», then scroll to the very bottom:
        the last line must be `<!-- копія від {date} {time} -->`, with the
        time of the first visit.
      - From a terminal,
        `curl -s -o /dev/null -w '%{time_total}\n' https://{host}/services/`
        run twice must print a much smaller time the second time.
      - If «Dovira SEO» is active (A3), compare the two answers:
        `curl -s https://{host}/services/ | head -40` from the copy against
        the same page built for a signed-in person. The `<head>` must carry
        the same title and description tags.
- [ ] **C2. A signed-in person gets no copy.** Signed in to wp-admin, open
      the same page in an ordinary window. The bottom of its source must
      have no «копія від» line.
- [ ] **C3. The search is not copied.** In the private window, type `вакц`
      in the header search. The suggestions must appear as usual. Pressing
      Enter must open the results page with no «копія від» line at the
      bottom of its source.
- [ ] **C4. A change is on the site at the next visit.**
      - In wp-admin change one price of the service from C1 and press
        «Оновити».
      - In the private window, reload the page: it must show the new price,
        and the bottom of its source must have no «копія від» line.
      - Reload once more: the line is back, with the current time.
      - Put the price back and press «Оновити».
- [ ] **C5. The copies exist.**
      `ls wp-content/cache/dovira-pages | head` must list files named like
      `86995061dba8994be69798e03cca18e1.html`, plus `generation` and
      `ignored.json`.

## D. Switching off

To stop answering from copies, for example while looking for a fault:
- [ ] **D1.** Delete the line `define( 'WP_CACHE', true );` from
      `wp-config.php`.
- [ ] **D2.** Delete `wp-content/advanced-cache.php`.
- [ ] **D3.** Check: in a private window, a page opened twice has no
      «копія від» line at the bottom of its source.
- [ ] **D4.** If wanted, empty the folder:
      `rm -rf wp-content/cache/dovira-pages`. The site makes it again at the
      next visit, and keeps copies in it without answering from them.

To switch back on, do B again.

## E. Installs taken through A–C

| Install | Date | «Dovira SEO» (A3) | Notes |
|---|---|---|---|
| dev `dev.dovira.vet` | | | |
| Kharkiv `dovira.vet` | | | |
| Kyiv `kyiv.dovira.vet` | | | |
