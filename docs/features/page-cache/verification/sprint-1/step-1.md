# Verification — page-cache, Sprint 1, Step 1: Delta-audit of the pages and of the ways content changes

Written by `/do-step` on 2026-12-11; followed on the task branch `page-cache/sprint-1-page-copies`, before `/close-step`.

## What you need
- This guide and about fifteen minutes to read it. Nothing is opened in a browser and no command has to be run, except the one in item 1.
- A terminal in `/Users/tymofii/Projects/php/dovira` for item 1.
- This computer already holds everything needed. No database change is waiting and nothing has to be installed.

## What was built
Nothing you can see on the site. The pages of the site and every way their content can change were read, and the report is below. The feature's list of what it relies on now also names the plugins and site parts the report found.

### What on a public page differs by visitor, cookie, browser or moment
I requested the home page from a terminal several times: with no cookie, with the language cookie set to Russian, with the language cookie set to Ukrainian, with the city cookie set to Kyiv, and with the browser asking for Russian. I compared the pages character by character. Apart from the footer's year, these are the only differences, plus what only a signed-in person sees:
- **The blood-donor form (pages «Банк крові» and «Банк крови») carries a security token that expires.** WordPress gives a visitor who is not signed in a token that is valid for 12 to 24 hours, and checks it when the form is sent. A kept copy older than about 12 hours can therefore carry an expired token. The form then answers «Cookie check failed», and no questionnaire is saved. With the planned lifetime of one day this would happen. The sprint did not foresee it, and it must be settled before Step 2 is planned; see «What differs» below.
- **The anti-spam field of the contact forms changes on every visit.** Akismet puts a random number into a hidden field of each Contact Form 7 form, and a script in the page replaces it with the current time as soon as the page loads. A copy carrying an old number is harmless.
- **The footer's year** («© …, 2026») is the year at the moment the page was built. A copy made on 31 December shows the old year until it expires or is dropped. The sprint already accepts this.
- **The language cookie.** Every page answer sets the cookie `pll_language` to the page's language. The page itself does not depend on it: with the cookie set to Russian, the Ukrainian home page is the same page. Whether a kept copy repeats the cookie is for Step 3 to decide.
- **The browser's language.** The local site's setting «Detect the browser language» is off. The home page opens in Ukrainian when the browser asks for Russian, for Ukrainian or for nothing. The production sites' setting was not read; Sprint 2's set-up checklist should confirm it on each install.
- **The city the visitor chose** is never read when a page is built. The city cookie changes nothing on the page.
- **Only for a signed-in person:** the admin bar for an administrator, the record pages of applications and questionnaires, and the pages of the old learning area («sign-in», «sign-up», «testing», «profile»), which show the person's own progress and carry tokens too. No page of the local site uses the old learning templates. Signed-in people get no copy, so none of this reaches a copy.
- **Addresses that answer with a redirect,** such as an address with capital letters or a missing service page asked with `?city-popup=1`, get no copy. A redirect has none, and neither has an address with a query.
- **The SEO plugin «Dovira SEO» is switched off on the local site.** Where it is on, it rewrites each page after it is built: it removes a duplicate clinic description and corrects headings. A copy must be taken after those rewrites. It also answers `/llms.txt` itself, as plain text, before any page is built.
- **A blog article's head names its author** by the staff user's display name and picture.
- **The headers of a page answer:** the type (`text/html; charset=UTF-8`), three `Link` lines (the site's API, the page's API address, the short link), the language cookie, and on a blog article an `X-Pingback` line.

### Every way what a public page shows can change, and what follows it in WordPress
| What changes | Where it is done | What WordPress fires after it |
|---|---|---|
| A page, article, service, team member or vacancy: saved, published, unpublished, scheduled and then published, moved to the trash, restored, deleted | wp-admin; the connector; the translation commands; WordPress's own timer for a scheduled post | `save_post`, `transition_post_status`, `trashed_post`, `untrashed_post`, `deleted_post` |
| The fields of such a post (prices, blocks, texts) | wp-admin, saved with the post | `acf/save_post` with the post's number, after `save_post` |
| A price row changed through the connector | the connector | only the field change itself: no post save is fired, so the connector must announce the change itself |
| A post's categories, tags or cities | wp-admin with the post; the connector | `set_object_terms` |
| A picture or file: uploaded, its text or alt text changed, deleted | wp-admin; the connector | `add_attachment`, `edit_attachment`, `delete_attachment` |
| A picture replaced by a new file (Enable Media Replace) | wp-admin | `emr/cache/flush` |
| A category, tag, city or language: created, renamed, deleted | wp-admin; the connector | `created_term`, `edited_term`, `delete_term` |
| The «Settings» page, Ukrainian or Russian | wp-admin | `acf/save_post` and `acf/options_page/save` with `options` (Ukrainian) or `options_ru` (Russian) |
| The «Settings» translated by command | `wp dovira translate-options` | only the options it writes, one by one; nothing marks the end |
| A menu or a menu item | wp-admin → Menus; the Customizer | `wp_update_nav_menu`, `wp_delete_nav_menu`, `wp_update_nav_menu_item`, `customize_save_after` |
| Which menu sits where, per language | wp-admin → Menus → Manage locations | the theme's options and Polylang's settings are saved (`update_option_theme_mods_dovira`, `update_option_polylang`) |
| A string translation | Polylang → Strings; `wp dovira translate-options` | `pll_save_strings_translations` (the screen only); in every case the language's stored strings are rewritten (`updated_term_meta`, key `_pll_strings_translations`) |
| The order of services or of the team, by dragging | Simple Custom Post Order | `scp_update_menu_order`; for categories `scp_update_menu_order_tags` |
| The order reset to the default | Simple Custom Post Order → «Reset order» | nothing at all: the order is rewritten directly in the database |
| A contact form's fields or texts | wp-admin → Contact | `wpcf7_after_save`, and `save_post` of the form |
| The site's name, tagline, front page, blog page, date format, address scheme, icon | wp-admin → Settings | the save of each of those settings (`update_option_{name}`); the address scheme also `permalink_structure_changed` |
| Yoast's titles and descriptions of the site | wp-admin → Yoast SEO | the save of its settings (`update_option_wpseo_titles`, `update_option_wpseo_social`, `update_option_wpseo`) |
| A staff user's display name or picture (shown in an article's head) | wp-admin → Users | `profile_update` |
| A Russian copy made or updated by the translation command | `wp dovira translate`, `wp dovira translations-import` | `save_post` when the post is saved, and its fields are written **after** that; only the end of the command marks the whole change |
| A bundle written for another site | `wp dovira translations-export` | nothing changes on this site |
| The connector's writes: a post, a term, a picture, a price row, a Russian copy, the trash | the connector (claude.ai) | the WordPress events above for each piece, plus the price-row gap; the connector's one place after every write is where the whole change ends |
| A theme or a plugin switched on, off or updated | wp-admin → Plugins, Themes, Updates | `switch_theme`, `activated_plugin`, `deactivated_plugin`, `upgrader_process_complete` |
| New code deployed by file sync | by hand | nothing: the build's mark (Step 3) makes the old copies unusable |
| A file changed by FTP, or a change written straight into the database | by hand | nothing: only the lifetime of a copy limits it |

### What changes no public page and must drop nothing
| What happens | What WordPress fires |
|---|---|
| A contact form or booking sent (a conversation is saved), a vacancy application, a blood-donor questionnaire | `save_post` and field saves of a conversation, application or questionnaire |
| Staff process a conversation or an application in wp-admin, or Dovira Bridge marks one processed | the same, for those three kinds only |
| A search or a click recorded by the search statistics | nothing: it is written straight into its own table |
| A run of the daily report, its retry, *Preview* and *Send now* | its own settings and run log are saved |
| A dump taken by the connector, its confirmation codes | a file, and short-lived stored values |
| A draft autosaved while staff type | `save_post` of a revision |
| WordPress's own housekeeping while visitors browse: its timer, cached update checks, Yoast's index, embed previews (none exist locally) | option saves of their own; an embed preview is saved as a post of its own kind |

### Shared code the later steps will touch
- Step 2 adds one line to the theme's start-up file. The site-search, search-statistics, city-popup and connector features load from the same file.
- Step 4 must announce a change from inside the connector, after each write, and from inside the `wp dovira` commands, at their end. Both are other features' code, so Step 4's plan will ask you before changing them.
- Sprint 2 changes the site-search's list of price rows. The connector has a separate list with the same name, which is not touched.
- No sprint of this feature conflicts with another feature. No page depends on the city the visitor chose, which the city-popup feature requires.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **The blood-donor form and the copy's lifetime.** The sprint says nothing on a public page depends on the moment except the year, but the blood-donor form's token expires after 12 to 24 hours. Before Step 2 is planned, one of these is needed. (a) The form stops sending the token. A visitor who is not signed in does not need it, because the form's address accepts anyone; this changes the site's shared form code. (b) The two blood-donor pages get no copy. (c) A copy lives less than 12 hours. My recommendation is (a): every page keeps its copy and the default lifetime of one day stays. It can be done as an `/adhoc` or as a task of Step 2.
- **Ways of change the sprint did not list:** a scheduled post being published, a contact form's edit, WordPress's and Yoast's settings, a staff user's display name, and the «Reset order» of Simple Custom Post Order, which fires nothing. Step 4 has to cover them.
- **A price row changed through the connector fires no post save,** and the translation commands write a post's fields after its save. Step 4 announces the change at the end of each connector write and of each command, not at each WordPress event.
- The feature's list of what it relies on gained: the plugin «Dovira SEO», Simple Custom Post Order, Enable Media Replace, Contact Form 7's form markup, Polylang's stored strings and its language cookie, and the blood-donor block's token.

## What I saw myself
- In a terminal I requested the Ukrainian home page five times: twice with no cookie, once each with the language cookie set to Russian and to Ukrainian, and once with the city cookie set to Kyiv. I compared the five. They differ only in the anti-spam number of the two contact forms.
- I requested the home page with the browser asking for Russian, for Ukrainian and for nothing. All three answered Ukrainian, with no redirect.
- I read the local site's language settings: «Detect the browser language» is off, and the Ukrainian pages have no `/uk/` in their address.
- I read the headers of the Russian home page and of a Russian blog article («Панлейкопения кошек»).
- I found the two published pages carrying the blood-donor form in the local database: «Банк крові» and «Банк крови». No page uses the old learning templates. No post is password-protected or scheduled, and there are no comments.
- The check command is green on this branch.
- I did not open the site in a browser window.

## Items

### 1. The report names every way content changes and everything on a page that depends on the visitor or the moment
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `page-cache/sprint-1-page-copies`.
2. Read the table «Every way what a public page shows can change» above. Check it against the sprint's list: a save, a trash, a restore and a status change of each public kind of post and of a picture; a term; the «Settings» in each language; a menu; a string translation; the drag order; a replaced picture; the connector's writes; the translation and import commands; a theme or plugin switch. **Must show:** a row for each of them, each naming what WordPress fires after it, or that nothing is fired.
3. Read the table «What changes no public page and must drop nothing». **Must show:** a row for a conversation, an application, a questionnaire, a search-statistics row, a run of the daily report and a connector dump.
4. Read the section «What on a public page differs by visitor, cookie, browser or moment». **Must show:** the footer's year, the blood-donor form's token, the anti-spam field, the language cookie and the browser's language, each with what it means for a copy.
5. Negative check: look for anything in the report that was opened or changed on the site. **Must show:** nothing; the report only reads.
6. Read «What differs from the design and the sprint's text», first bullet. **Must show:** the three ways to settle the blood-donor form, with a recommendation. Say which one you want, or leave it for Step 2's plan.

## Covered by tests
The check command is green on this branch (317 plugin tests, 697 theme tests, 109 JavaScript tests). No item above is proven by a test, because this step adds no rule.

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
