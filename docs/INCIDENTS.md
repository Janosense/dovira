# Incidents — Dovira

<!-- playbook: v3.0.4. Playbook system file, read by no step: the events of
     this project that the playbook should have prevented, for the
     playbook's author to analyse elsewhere. Four classes only — loss ·
     intervention · blocked · repeat; facts, no interpretation, no proposal.
     Newest first; the agent writes [new], only the user sets [closed].
     Log is the event's local time — the key into the action log
     `.claude/log/{date}.jsonl`, which hooks write and no agent reads.
     Shape and triggers: docs/CONTRACTS.md → `### docs/INCIDENTS.md`. -->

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
