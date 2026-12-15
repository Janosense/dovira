# Checklist — one price per price row (price-list) on the Dovira installs

A price row used to have a price per city, a list of the cities it is shown
in and a «Linked page». Each city now has its own site, so a row needs one
price. The command `wp dovira prices-migrate` gives each row that this
install shows the price the site shows for it today, ticked for this
install's city alone. It deletes the rows this install does not show. In a
service whose Russian copy has as many rows as the Ukrainian one, the
Russian row follows the Ukrainian row at the same position: same price, and
deleted with it. Before it writes, it takes a dump of the whole database.
If the dump fails, it changes nothing. After the write every page shows the
same rows and prices as before.

The rework reaches each install in two deploys. The first brings the
command: work through A–E. The second removes the old fields from wp-admin:
work through F–H. Do both **once per install**, in order:
- dev — `dev.dovira.vet`, webroot `/home/dovirave/dovira.vet/dev`, after a push to `dev`;
- Kharkiv — `dovira.vet`, deployed by hand from `master`;
- Kyiv — `kyiv.dovira.vet`, from `kyiv` after `master` is merged into it.

Deploying is the user's own action, never a step's. This checklist starts
once the files are on the server. Every `wp …` command runs over SSH, from
the install's folder: the one that holds its `wp-config.php`.

From the write until the deploy that removes the old fields, staff add only
rows that have one price and are ticked for this install's city, in
wp-admin: «Is price general?» switched on, «Price» typed, and only this
city ticked under «Cities». A row added any other way is migrated by
running the command again (D3). After the second deploy a row has only
«Title», «Description», «Price» and «Price page», and any row staff add is
already in the one-price shape.

---

## A. Before the list

- [ ] **A1. The command is there.**
      `wp help dovira prices-migrate` shows «Brings every price row of this
      install to one price, after a database dump.». If it answers «'prices-migrate' is
      not a registered subcommand», the new code is not on this install yet.
- [ ] **A2. The dump folder.**
      - Run `wp eval 'echo defined( "DOVIRA_MCP_DUMP_DIR" ) ? DOVIRA_MCP_DUMP_DIR : WP_CONTENT_DIR . "/backup-db", "\n";'`.
        It prints the folder the dump goes to. On an install taken through
        `docs/ops/content-mcp-production-checklist.md`, that is
        `/home/dovirave/dovira-mcp-dumps/{install}`.
      - Run `df -h /home/dovirave` and `wp db size --human-readable`. The
        free space must be several times the database's size. The dump is
        compressed, but leave room.
- [ ] **A3. The install's city.**
      `wp term list service-city --fields=term_id,slug,name` lists the
      install's own city: `kharkiv` on dev and Kharkiv, `kyiv` on Kyiv. The
      command refuses to run without it and changes nothing.

## B. The list, and what to note before the write

- [ ] **B1. The list.** Run
      `wp dovira prices-migrate --dry-run > ~/prices-dry-run-$(date +%F).txt; tail -9 ~/prices-dry-run-$(date +%F).txt`.
      It ends with «Success: Dry run: nothing was changed.». Copy the totals
      into E: services with rows, rows kept, prices moved from the city
      column, prices other than a copy shows today, rows deleted, links
      lost, services whose copies differ in rows, services to change.
- [ ] **B2. Read the rows to delete.** Run `grep -B2 "delete row" ~/prices-dry-run-$(date +%F).txt | less`.
      Each one is a row this site does not show today, because it is not
      ticked for this city. If a row that must stay is among them, stop. In
      wp-admin, tick this city on that row in **both** languages and save.
      Then run B1 again.
- [ ] **B3. The services whose copies differ in rows.** The last lines of B1
      name them, or say «none». Each of these is migrated copy by copy, so
      its Russian page can keep other rows than the Ukrainian one. Write them
      into E. Staff align their rows by hand in wp-admin, before or after the
      write.
- [ ] **B4. «Linked page» links.** Run `grep "link lost" ~/prices-dry-run-$(date +%F).txt`.
      The write keeps them, and the deploy that removes the old fields takes
      them away. Write down each row and its address, so the owner can make
      a price page for it if wanted.
- [ ] **B5. Note what the site shows now.** In an ordinary browser window:
      - open one service with many rows, for example «Репродуктологія та
        допомога новонародженим», in Ukrainian and in Russian, and note the
        number of rows and three prices of each, including a row that shows
        the phone;
      - from a row's «Детальніше», open its price page (a page under
        «Послуги» with the price at the top and «Записатись») and note its
        price;
      - search for «стерилізація» in the header and note the number of rows
        under «Ціни:» and their prices;
      - on the services list, note the «Послуг: N» of that service.

## C. The write

- [ ] **C1. Run** `wp dovira prices-migrate | tee ~/prices-write-$(date +%F).txt | tail -4`.
      It prints the same list as B1, then «Database dump: dovira-{host}-{date}-{time}.sql.gz»
      and «Success: Written: N copies of M services.». Write the dump file and
      N and M into E.
      - If it ends with «Error: No database dump could be taken, so nothing
        was changed: …», nothing was changed. Fix the folder (A2) and run C1
        again.
      - If it ends with «Error: … has no "prices" field …», nothing was
        changed. Stop and ask the developer.
- [ ] **C2. The dump is there.** `ls -la {the folder of A2}` lists the file
      C1 named, with a size above zero.

## D. After the write

- [ ] **D1. Every page as before.** Repeat B5 in a new private window, which
      has no cached page. The same rows in the same order, the same prices,
      the phone where there was the phone, and «Детальніше» where there was
      one. The services list's «Послуг: N» is the number of rows the service
      page shows. Before the write it also counted the rows this site did not
      show, so it can be lower now.
- [ ] **D2. The deleted rows are gone.** In wp-admin → Services, open the
      service of B5. The rows B2 listed for it are no longer there, in either
      language. Each remaining row has «Is price general?» on, its «Price»
      (empty where the page shows the phone), and only this city ticked
      under «Cities».
- [ ] **D3. A second run changes nothing.** Run `wp dovira prices-migrate --dry-run | tail -2`.
      It says «Success: Nothing left to change: every row already has one
      price. Nothing was changed.».
- [ ] **D4. If something is wrong** (a price differs, a row is missing), stop.
      Restore the dump of C1, as `docs/ops/content-mcp-production-checklist.md`
      → D describes:
      `gunzip -c {the folder of A2}/{the file of C1} | wp db import -`.
      It also undoes every change made on the site after the dump, such as
      forms sent, so restore right away, and tell the developer.

## E. Installs taken through A–D

| Install | Date | Services with rows / to change | Rows kept / deleted | Prices moved / other than shown | Links lost | Copies differ | Dump file | Written | D1–D3 |
|---|---|---|---|---|---|---|---|---|---|
| dev `dev.dovira.vet` | | | | | | | | | |
| Kharkiv `dovira.vet` | | | | | | | | | |
| Kyiv `kyiv.dovira.vet` | | | | | | | | | |

---

## F. After the second deploy: the write once more

The second deploy removes «Prices by city:», «Linked page», «Cities» and
«Is price general?» from wp-admin. The command still reads their stored
values for its own run.

- [ ] **F1. The code is there.** In wp-admin, open any service. Its price
      rows have four columns, «Title», «Description», «Price» and «Price
      page», and the cover is a small thumbnail.
- [ ] **F2. The list once more.** Run `wp dovira prices-migrate --dry-run | tail -9`.
      - If it ends with «Success: Nothing left to change: every row already
        has one price. Nothing was changed.», go to G.
      - Otherwise it lists the rows added or changed the old way since C.
        Read them as in B2–B4, then run `wp dovira prices-migrate | tail -4`.
        It names a new dump file and ends with «Success: Written: …». Write
        both into H.
- [ ] **F3. Nothing left.** `wp dovira prices-migrate --dry-run | tail -1`
      says «Success: Nothing left to change: …». The clean-up refuses to run
      until it does.

## G. The clean-up

The old values are no longer read by any page. The clean-up deletes them
from the database, after a dump of its own.

- [ ] **G1. Note what the site shows now**, as in B5: one service in both
      languages, one price page, the search for «стерилізація».
- [ ] **G2. Run** `wp dovira prices-migrate --clean-up | tail -2`. It ends
      with «Database dump: dovira-{host}-{date}-{time}.sql.gz» and «Success:
      Deleted N stored values of the old fields from M service copies.».
      Write the dump file, N and M into H.
      - «Error: … still have rows to migrate …»: go back to F2. Nothing was
        deleted.
      - «Error: No database dump could be taken …»: fix the folder (A2) and
        run G2 again. Nothing was deleted.
- [ ] **G3. Every page as before.** Repeat G1 in a new private window: the
      same rows, prices, phones and price pages.
- [ ] **G4. A second clean-up changes nothing.** `wp dovira prices-migrate --clean-up | tail -1`
      says «Success: Nothing left to clean up: no old value is stored.
      Nothing was changed.».
- [ ] **G5. If something is wrong**, restore the dump of G2 as D4 describes,
      and tell the developer.

## H. Installs taken through F–G

| Install | Date | F2: written again (dump file) | G2: dump file | G2: values deleted / service copies | G3–G4 |
|---|---|---|---|---|---|
| dev `dev.dovira.vet` | | | | | |
| Kharkiv `dovira.vet` | | | | | |
| Kyiv `kyiv.dovira.vet` | | | | | |
