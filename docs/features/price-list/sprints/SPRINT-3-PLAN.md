# SPRINT 3 — PLAN (price-list)

## Plan — Sprint 3, Step 1: One tool that changes, deletes and moves rows   (status: closed)
### Branch
`price-list/sprint-3-connector-price-rows` ← `master`   (the **Branch** of `SPRINT-3.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The plan of a list of row actions.** `inc/features/content-mcp/PriceRowActions.php` (`dovira\ContentMcp\PriceRowActions`) takes a list of actions, each `{service_id, row_index, action: change|delete|move, title?, description?, price?, price_page?, to?}` with `row_index` and `to` counted from 0 in the lists as they are before the call. It returns one `Diff` and one write per touched copy, or a `WP_Error` with nothing planned when an action names a missing service or row, or when two actions cannot both hold for one row (a delete with anything else, two moves, two moves to one position, one field given twice). A moved row takes the place the row at `to` had before the call. A price and a price page change in the Ukrainian copy and follow into the Russian row (the existing rules move here from `PriceRows::update()` / `mirror()`, which are removed). A delete or a move is done at the same position in the Russian copy when both copies have as many rows. Otherwise the Ukrainian copy alone is written and the diff warns. A title or a description changes only the copy the action names. Touches shared code — may affect other features: `content-mcp`'s `PriceRows` (consumed by `site-search`'s price-page tools and by `price-list`) → `feat(content-mcp): one plan for a list of price-row actions`
- [x] **2. The tool `dovira/change-price-rows` replaces `dovira/update-price-row`.** `inc/features/content-mcp/ChangePriceRows.php` extends `WriteAbility`: input `{actions: [...]}`, `can()` needs `edit_post` on every existing service named, preview = the plan's diff, write = `PriceRows::apply()` of every touched copy's whole `prices` repeater through `update_field()`. `UpdatePriceRow.php` is deleted and its place in `Catalogue::TOOLS`, `Abilities` and `bootstrap.php` goes to the new tool. Every text that names the old tool now names the new one: `PostWriter`'s refusal of `prices` in `update-post`, `UpdatePost`'s and `FindPriceRows`' descriptions, `Schema`'s price-page description, `Translator`'s refusal and `Server::INSTRUCTIONS`. This is the name only: the instructions' new guidance is Step 2's. Touches shared code — may affect other features: `content-mcp`'s catalogue and server instructions (consumed by every claude.ai chat on both installs) → `feat(content-mcp): change-price-rows changes, deletes and moves rows of several services after one preview`
### Files to create/change
- `wp-content/themes/dovira/inc/features/content-mcp/PriceRowActions.php` (new), `PriceRows.php`
- `wp-content/themes/dovira/inc/features/content-mcp/ChangePriceRows.php` (new), `UpdatePriceRow.php` (deleted), `Catalogue.php`, `Abilities.php`, `bootstrap.php`, `PostWriter.php`, `UpdatePost.php`, `FindPriceRows.php`, `Schema.php`, `Translator.php`, `Server.php`
- `wp-content/themes/dovira/tests/Unit/ContentMcp/PriceRowActionsTest.php` (new), `PriceRowsTest.php`, `WriteAbilityTest.php`, `ServerTest.php`, `ReadAbilitiesTest.php`
- `docs/features/content-mcp/FEATURE.md`, `docs/features/price-list/FEATURE.md`
### Tests to write
- `PriceRowActionsTest` (theme unit). It holds these rules:
  - positions mean the lists as they were before the call, whatever the order of the actions;
  - a deleted row is gone from both copies, and the rows after it keep their order;
  - a moved row stands at its new position in both copies;
  - where the copies differ in rows, only the Ukrainian copy changes and the diff warns;
  - a missing row, or two actions in conflict, refuse the whole call;
  - a price follows into the Russian row, and a text changes only the copy named;
  - a price or a price page on a Russian copy is refused.
  
  The update rules of `PriceRowsTest` move here: the page and its Russian copy, an unpublished page's warning, a Russian copy the user cannot edit, one write per copy, and no Polylang. `PriceRowsTest` keeps only `find`.
- `WriteAbilityTest` (theme unit): actions on two services are written after one preview, one confirmation and one dump. Its `UpdatePriceRow` tests become `ChangePriceRows` tests: `can()` per service named, a missing post refused before any token, the confirmation input.
- `ServerTest` (theme unit): the catalogue lists `dovira/change-price-rows` in the old tool's place, and the instructions name it.
### Docs to update
- `docs/features/content-mcp/FEATURE.md` → Structure row of the write abilities (`ChangePriceRows`, `PriceRowActions` in place of `UpdatePriceRow`)
- `docs/features/price-list/FEATURE.md` → Fit → Depends on (`content-mcp`'s `ChangePriceRows` and `PriceRowActions` in place of `UpdatePriceRow`)
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: mismatch: the step does not name the texts besides `update-post`'s refusal that call the old tool by name: `Server::INSTRUCTIONS`, and the descriptions of `find-price-rows`, `update-post` and the price page, and `Translator`'s refusal. Once the old tool is removed they would send the agent to a tool that is gone, so task 2 renames them, and Step 2 writes the new guidance.
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `content-mcp`'s `PriceRows`, `Catalogue`, `Abilities`, `Server::INSTRUCTIONS` and the write tools' texts. Consuming features: `content-mcp` (every chat on both installs), `site-search` (its price-page tools name a row's page through these rows), `price-list` — approved
- Not locally verifiable: the request from Claude to `dev.dovira.vet` (one preview, then the price and the six deleted rows on both language pages, in the search and in the suggestions, then a moved row). It is verified by the owner after a push to `dev`. `origin/dev` still stands at 72ba53e0.
### Questions / ambiguities
- A delete or a move named on a Russian copy: (a) refuse it, as a price on a Russian copy is refused, naming the Ukrainian copy, so the two copies keep the same rows in the same order; (b) allow it on the Russian copy alone, which leaves the copies with different rows. Under (a), task 1 adds the refusal and a test line; under (b), nothing is added. Recommended: (a). Bringing copies that already differ back into line stays in wp-admin.
  Resolved: as recommended — (a) a delete or a move on a Russian copy is refused.
### Mid-step decisions
- A row may be changed and moved in one call; only a delete together with any other action on the row, two moves of a row, two moves to one position and one field given twice are conflicts.
- A moved row is placed before the row that stood at `to` when moving up and after it when moving down; two moves landing between the same two rows keep the order of their targets, then of their old positions.
- A Russian text change on a row the Ukrainian delete removes from the Russian copy refuses the whole call as a conflict.
- Task 1 kept the old one-row tool working by passing its one change through the new plan, so the branch stayed green until task 2 removed it.
- The local write in the guide (item 4) is the user's run, because it changes the local database outside a test database (Core rule 8).

## Plan — Sprint 3, Step 2: Adding rows, and the connector's instructions   (status: implemented, awaiting verification)
### Branch
`price-list/sprint-3-connector-price-rows` ← `master`   (the **Branch** of `SPRINT-3.md`; recreated from `master` for each step, deleted at the close)
### Tasks (ordered)
- [x] **1. The action «add».** `PriceRowActions` takes `{service_id, action: "add", position, title, description, price?, price_page?, title_ru, description_ru}`. `position` counts from 0 in the list as it is before the call, and the row stands before the row that held that position, or last when `position` is the list's length. The row is written at that position in the Ukrainian copy and in its Russian copy: the Russian row gets the Russian texts, the same price, and the Russian copy of the price page (none, with a warning, when the page has none). An add without `title_ru` is refused (`dovira_price_row_russian_missing`) where the copies have as many rows. A service whose copies differ in rows, or with no Russian copy, gets the Ukrainian row alone and a warning. An add on a Russian copy is refused like a delete or a move. `ChangePriceRows`' input schema gains the action and its fields: `row_index` is required except for an add, and `position` is required for one. Touches shared code — may affect other features: `content-mcp`'s `PriceRowActions` and `ChangePriceRows` (consumed by every chat on both installs) → `feat(content-mcp): change-price-rows adds a row in both copies`
- [x] **2. The connector's instructions.** `Server::INSTRUCTIONS` and the descriptions of `change-price-rows`, `find-price-rows` and `get-post` tell the agent three things:
  - find the rows first (`find-price-rows`, or `get-post` for a service's whole list);
  - send every change of one request in one `change-price-rows` call, with positions as the lists stand before it;
  - give a new row's Russian title and description.

  Touches shared code — may affect other features: `content-mcp`'s `Server::INSTRUCTIONS` and tool descriptions (read by every claude.ai chat on both installs) → `feat(content-mcp): the instructions send one request's row changes in one call`
### Files to create/change
- `wp-content/themes/dovira/inc/features/content-mcp/PriceRowActions.php`, `ChangePriceRows.php`
- `wp-content/themes/dovira/inc/features/content-mcp/Server.php`, `FindPriceRows.php`, `GetPost.php`
- `wp-content/themes/dovira/tests/Unit/ContentMcp/PriceRowActionsTest.php`, `WriteAbilityTest.php`, `ServerTest.php`
### Tests to write
- `PriceRowActionsTest` (theme unit). It gains these rules:
  - an added row stands at its position in both copies, each with its own language's text and the same price;
  - an added row without Russian texts is refused where the copies are paired;
  - a service without a Russian copy, or whose copies differ, gets the Ukrainian row and a warning;
  - rows added and deleted in one call land where the positions before the call put them;
  - an added row that names a price page names its Russian copy in the Russian row, or none with a warning;
  - an add on a Russian copy is refused (a data set of the refusals).
- `WriteAbilityTest` (theme unit): the input schema requires `service_id` and `action` of every action, plus `row_index` or `position` by kind.
- `ServerTest` (theme unit): the instructions tell the agent to find the rows first, to send one request's row changes in one call and to give a new row's Russian texts.
### Docs to update
none
### Checks
- ANTI-PATTERNS / CONVENTIONS: none violated
- Docs vs reality: match
- Design: n/a
- Check command: `bin/check.sh` (docs/TECH-STACK.md → Check command)
- New dependencies: none
- Shared code: touches `content-mcp`'s `PriceRowActions`, `ChangePriceRows`, `Server::INSTRUCTIONS` and the descriptions of `find-price-rows` and `get-post`. Consuming features: `content-mcp` (every chat on both installs), `site-search` (its price-page tools name a row's page through these rows), `price-list` — approved
- Not locally verifiable: the request from Claude on `dev.dovira.vet` («додай в Ендоскопію рядок "Тестовий рядок" за 500 після першого», then «видали "Тестовий рядок"»). It is verified by the owner after a push to `dev`; `origin/dev` still stands at 72ba53e0.
### Questions / ambiguities
none
### Mid-step decisions
- The input schema requires only `service_id` and `action` of every action; `row_index` for a change, delete or move and `position` for an add are enforced by the plan's own refusals.
- An added row's Russian description is required only when its Ukrainian description is not empty.
- An added row stands after any row moved to the same place, and added rows of one place keep the order of the call.
- An added row appears in the diff as `prices.added` with its final position, title, price, description and price page, once per copy.
- The local add and delete in the guide (items 3–4) are the user's runs, because they change the local database outside a test database (Core rule 8).
