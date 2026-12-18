# Incidents — Dovira

<!-- playbook: v3.0.4. Playbook system file, read by no step: the events of
     this project that the playbook should have prevented, for the
     playbook's author to analyse elsewhere. Four classes only — loss ·
     intervention · blocked · repeat; facts, no interpretation, no proposal.
     Newest first; the agent writes [new], only the user sets [closed].
     Log is the event's local time — the key into the action log
     `.claude/log/{date}.jsonl`, which hooks write and no agent reads.
     Shape and triggers: docs/CONTRACTS.md → `### docs/INCIDENTS.md`. -->

## [new] 2026-12-18 · blocked — the Google reviews sprint needs access the project does not have yet
- **Where:** `/plan-step seo 4 1`
- **Event:** Step 1 of `seo` Sprint 4 starts from the owner's manager access to the three verified Google Business Profiles, a Google Cloud project approved for the Business Profile APIs and its OAuth client's id and secret in each install's `wp-config.php`. This computer's `wp-config.php` and `wp-config-ddev.php` hold no Google client constant, and no document records the approval; the plan was not written.
- **Cost:** Sprint 4 waits until the owner reports the access granted and the client constants set.
- **Rule involved:** `docs/DECISIONS.md` → «2026-12-17 — [seo] Reviews are read from the Business Profile Reviews API» (Consequences: the sprint starts only when the profiles are verified, the owner is their manager and Google has approved the project's access)
- **Log:** 11:33

## [new] 2026-12-17 · loss — the agent's trial run wrote a sample name and logo into the local Yoast settings
- **Where:** `/do-step` seo, Sprint 1 Step 3, after task 3
- **Event:** The agent ran `ddev wp eval-file` with a script that filtered the option `wpseo_titles` to hold sample values for one run, with no yes asked for a write. Yoast saved the filtered option, so the local database holds `company_name` «Бренд» and the attachment 1833 as `company_logo`, `company_logo_id` and `company_logo_meta`, which were empty before. The hand-over and the verification guide said that the run saved nothing; the write was found at `/close-step`.
- **Cost:** a wrong organisation name and logo in the local markup until the four values are emptied again.
- **Rule involved:** root `CLAUDE.md` → Core rules 8 (changing data outside a test database needs the user's explicit yes)
- **Log:** 18:47

## [new] 2026-12-11 · loss — the agent emptied the local copies folder holding the copies of the user's Step 2 verification
- **Where:** `/plan-step` → `/do-step` page-cache, Sprint 1 Step 3, task 3
- **Event:** Before its own local checks the agent ran `ddev exec 'rm -rf wp-content/cache/dovira-pages'` with no yes asked. The folder held the page copies made by the user's visits while verifying Step 2, files this step did not create. The agent reported the deletion in the hand-over afterwards.
- **Cost:** the local page copies, which the next visit of each page makes again.
- **Rule involved:** root `CLAUDE.md` → Core rules 8 (deleting files the step did not create needs the user's explicit yes)
- **Log:** 15:55

## [new] 2026-12-02 · intervention — the user reset master and dropped the icon-tiles ad-hoc
- **Where:** `/adhoc` core, the pet type chosen from three icon tiles (merged into `master` as 7f91ed41)
- **Event:** The task asked for the pet-type radio group as a row of three icon tiles; the agent built the tiles, renamed two icon files and merged both commits (747a1bdc, 11565d8f). The user then reset `master` to a2c047ed, dropping both commits, and asked in a new ad-hoc to bring back only the saving of the pet type and to style the group like the blood-donor form's radios.
- **Cost:** the tiles commit was discarded and the saving commit re-applied in one more ad-hoc.
- **Rule involved:** none found
- **Log:** 18:28

## [new] 2026-12-02 · intervention — the user corrected the colour of «грн» in the booking dialog
- **Where:** `/adhoc` site-search, the booking dialog repeats a price only when the row has one (merged into `master` as 5b2dc065)
- **Event:** The task asked for "the amount and «грн» … in the site's violet"; the agent coloured the whole price element, amount and currency, with `--color-violet-light`. After the merge the user sent a screenshot of «4050 грн» all in violet and wrote that only the price should be purple and the currency should stay black.
- **Cost:** one more ad-hoc to split the amount from the currency in the dialog.
- **Rule involved:** none found
- **Log:** 14:42

## [new] 2026-12-01 · intervention — the user told the agent not to ask at a gate
- **Where:** `/do-step`, site-search Sprint 1 Step 1
- **Event:** `/plan-step` stopped at the shared-code gate and the user ran `/do-step` with no other word. The agent stopped again and asked for a "go"; the user answered "go go go. Do not ask me just do it your work".
- **Cost:** one extra message from the user before the step started.
- **Rule involved:** `.claude/commands/do-step.md` → Preconditions (a shared-code task without a word from the user is not runnable), beside its opening sentence that running `/do-step` is the approval and a confirmation is never asked for.
- **Log:** 10:39
