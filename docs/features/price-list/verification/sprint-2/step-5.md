# Verification — price-list, Sprint 2, Step 5: The clean-up of the old stored values

Written by `/do-step` on 2026-12-15; followed on the task branch `price-list/sprint-2-one-price-code`, before `/close-step`.

## What you need
- About fifteen minutes.
- A terminal in `/Users/tymofii/Projects/php/dovira`, the local site running in DDEV, a private browser window, and your wp-admin sign-in.
- The local rows are migrated: `ddev wp dovira prices-migrate --dry-run` says «Nothing left to change».
- The local database still holds the old values: 15 600 stored values of the old fields in 68 service copies. **Item 3 deletes them**, after a dump. Item 6 says how to get them back.

## What was built
`wp dovira prices-migrate --clean-up` is the migration's last run on an install:
- **When it refuses:** while any row is still to be migrated, it changes nothing and says so.
- **What it deletes:** otherwise it takes a database dump and deletes every stored value of «Prices by city:», «Cities», «Is price general?» and «Linked page». That covers every service, in both languages and every status, the trash included. Each row keeps its title, description, price and price page.
- **What it reports:** the dump file and how many values it deleted.
- **A second run** finds nothing, takes no dump and says nothing is left.

The live-site checklist now also covers the second deploy:
- the list and the write once more;
- then the clean-up, with what to look at after each;
- a table to fill per site.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **It cleans every service,** not only those with price rows, so values left behind by rows already removed in wp-admin go too.
- **I did not run the clean-up on your local database.** It deletes data, so item 3 is yours.

## What I saw myself
- `ddev wp dovira prices-migrate --dry-run` ended with «Success: Nothing left to change: every row already has one price. Nothing was changed.».
- A count in the database found 15 600 stored values of the old fields in 68 service copies.
- I did not run the clean-up.

## Items

### 1. The branch
1. In the terminal, run `git checkout price-list/sprint-2-one-price-code`. **Must show:** `Switched to branch 'price-list/sprint-2-one-price-code'` (or `Already on …`).
2. Run `ddev wp help dovira prices-migrate`. **Must show:** the option `[--clean-up]` with «Once every row is migrated: after a database dump, delete the stored values of the fields a price row no longer has.».

### 2. Note the site before the clean-up
1. In a private window, open `https://dovira.ddev.site/services/reproductive-medicine-and-newborn-care/`. **Must show:** 48 rows, row 1 at 500, row 7 with «Дізнатись ціну:» and the phone, row 13 «Кастрація кішки / тхора» at 3000.
2. Open `https://dovira.ddev.site/ru/services/reproduktologiya-i-pomoshh-novorozhdennym/`. **Must show:** 48 rows, row 1 at 500.
3. Search for `стерилізація`. **Must show:** 12 rows under «Ціни:», the first «Стерилізація лапароскопічно кішки» at 4000.
4. Open `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/`. **Must show:** «4000 грн».

### 3. The clean-up
1. Run `ddev wp dovira prices-migrate --clean-up | tail -2`. **Must show:** «Database dump: dovira-dovira.ddev.site-2026-…-….sql.gz» and «Success: Deleted 15600 stored values of the old fields from 68 service copies.».
2. Run `ls -la wp-content/backup-db/`. **Must show:** the dump file step 1 named, with a size above zero.

### 4. Every page and wp-admin as before
1. Repeat items 2.1–2.4 in a new private window. **Must show:** exactly the same rows, prices, phone and price page.
2. In wp-admin, open Services → «Репродуктологія та допомога новонародженим». **Must show:** 48 rows with «Title», «Description», «Price» and «Price page», row 1's «Price» 500.
3. Run `ddev wp dovira prices-migrate --dry-run | tail -1`. **Must show:** «Success: Nothing left to change: every row already has one price. Nothing was changed.».

### 5. A second clean-up changes nothing
1. Run `ddev wp dovira prices-migrate --clean-up | tail -1`. **Must show:** «Success: Nothing left to clean up: no old value is stored. Nothing was changed.».
2. Run `ls wp-content/backup-db/ | grep -c sql.gz`. **Must show:** one dump more than before item 3, not two.

### 6. If you want the old values back
Optional. Run `ddev exec "gunzip -c wp-content/backup-db/{the file of item 3.1} | wp db import -"`. **Must show:** «Success: Imported from 'STDIN'.».

### 7. A refused clean-up and the live sites
Not checkable on this computer: every local row is already migrated, so the refusal cannot happen here. A test proves it (see below). The runs on `dev.dovira.vet`, `dovira.vet` and `kyiv.dovira.vet` are the owner's, after the next deploy from `main`, by sections F–H of `docs/ops/price-list-production-checklist.md`.

## Covered by tests
The check command ran all green: 317 plugin tests, 778 theme tests and 108 browser-script tests.
- The clean-up is refused while a row is unmigrated (CleanUpTest).
- No dump, no clean-up (CleanUpTest).
- After the clean-up a row has its title, description, price and price page and nothing else (CleanUpTest).
- A second clean-up changes nothing (CleanUpTest).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
