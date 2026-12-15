# SPRINT 3 — The connector changes a price list (after Sprint 2)

<!-- playbook: v3.0.4. Written by discovery (Phase C) together with every
     other sprint of the plan — never by Claude Code. Rewritten by a
     re-planning chat only while no step is closed; afterwards steps may
     only be appended. This file
     describes the sprint and nothing else: goal, fixed decisions, steps.
     The only thing written here during the sprint is the tick in a step's
     heading, by /close-step. -->
**Branch:** `price-list/sprint-3-connector-price-rows` task branches → `master`
**Goal:** From Claude the owner and the content manager change, add, delete
and move price rows of one service or several in one request: they see one
preview of all of it, agree once, and the Ukrainian and the Russian copies
have the same rows in the same order afterwards. The request «change one
price in one service and delete six rows in another» is done whole.

## Fixed decisions
- One write ability takes a list of actions on rows of one or several services and replaces `dovira/update-price-row`; positions mean the lists as they are before the call; a row is added with its Ukrainian and Russian texts; where the copies differ in rows the Ukrainian copy alone is written and the result warns — `docs/DECISIONS.md` → «2026-12-15 — [price-list] The connector changes a price list through one tool that takes a list of actions».
- A write happens only with the confirmation token of a preview of the same payload in the same session, and the session's first write is preceded by a dump — «2026-11-05 — [content-mcp] A write happens only with a confirmation token issued by a preview of the same payload in the same session», «2026-11-05 — [content-mcp] A database dump is taken inside the first confirmed write of a session, into a web-closed folder, a new timestamped file every time».
- A price and a price page are changed in the Ukrainian copy and follow into the Russian one; a row's text is changed in the copy the action names — «2026-11-05 — [content-mcp] Only a row's price follows into the Russian copy, and a price is changed only in the Ukrainian copy», «2026-12-01 — [site-search] A row's price page is stored in the row of each language copy, and the connector sets the Russian row from the Ukrainian one».
- Every `dovira/*` ability is served only by the `dovira` MCP server, and the connector is verified on `dev.dovira.vet` — `docs/TECH-STACK.md` → ANTI-PATTERNS; «2026-11-05 — [content-mcp] The connector is verified on `dev.dovira.vet`; the adapter plugin is committed with the other plugins».
- `update-post` does not replace a service's `prices` list — the alternative rejected in the first entry above.

## Steps

### [ ] Step 1 — One tool that changes, deletes and moves rows
- **Tasks:**
  - `content-mcp` (touches another feature's code): a write ability that takes a list of actions, each naming a service and a row by its position before the call — change its title, description, price or price page, delete it, or move it to another position — and replaces `dovira/update-price-row` in `Catalogue::TOOLS`.
  - Its preview is one diff of every service and copy the actions touch and one confirmation token; its write stores each touched copy's whole `prices` repeater through `update_field()`.
  - A deleted or moved row is deleted or moved at the same position in the Russian copy when both copies have as many rows; otherwise the Ukrainian copy alone is written and the result warns.
  - An action on a row that does not exist, two actions that cannot both hold for one row, and a price or a price page on a Russian copy are refused with nothing written; `update-post`'s refusal of `prices` names the new tool.
- **Tests:**
  - actions on several services are written after one preview and one confirmation
  - positions mean the lists as they were before the call, whatever the order of the actions
  - a deleted row is gone from both copies and the rows after it keep their order
  - a moved row stands at its new position in both copies
  - where the copies differ in rows only the Ukrainian copy changes and the result warns
  - a missing row or two actions in conflict refuse the whole call
  - a price follows into the Russian row and a text changes only the copy named
- **Verification (manual):** on `dev.dovira.vet`, from Claude, one request: «Стерилізація лапароскопічно кішки — в Ендоскопії 4000; з Репродуктології видали п'ять рядків "Стерилізація лапароскопічно: 1–5 категорія, собака" і "Стерилізація лапароскопічно кішки"» — one preview names the price and the six rows in both languages, and after the yes «Ендоскопія» shows 4000 and «Репродуктологія та допомога новонародженим» has six rows fewer on its Ukrainian and Russian pages, in the search and in the suggestions; «постав рядок … першим» moves it in both languages.
- **Depends on:** —

### [ ] Step 2 — Adding rows, and the connector's instructions
- **Tasks:**
  - The action «add»: a position, a title, a description, a price or none, a price page or none, and the Russian title and description; the row is written at that position in both copies, the Russian row with the same price and the Russian copy of the price page.
  - An added row without its Russian texts is refused for a service whose copies have as many rows; for a service whose copies differ, or that has no Russian copy, the Ukrainian row alone is written and the result warns.
  - `Server::INSTRUCTIONS` and the tools' descriptions tell the agent to find rows first, to send every change of one request in one call and to give the Russian texts of a new row.
- **Tests:**
  - an added row stands at its position in both copies, each with its own language's text and the same price
  - an added row without Russian texts is refused where the copies are paired
  - a service without a Russian copy gets the Ukrainian row and a warning
  - rows added and deleted in one call land where the positions before the call put them
  - an added row that names a price page names its Russian copy in the Russian row, or none
- **Verification (manual):** on `dev.dovira.vet`, from Claude: «додай в Ендоскопію рядок "Тестовий рядок" за 500 після першого» — the preview shows the Ukrainian and the Russian row, and after the yes both pages show it at the second place with 500 and the search finds it; «видали "Тестовий рядок"» removes it from both pages.
- **Depends on:** Step 1
