# Verification — seo, Sprint 1, Step 4: A staff member's page describes the person

Written by `/do-step` on 2026-12-17; followed on the task branch `seo/sprint-1-links-and-markup`, before `/close-step`.

## What you need
- About twenty minutes.
- Chrome, signed in to `https://dovira.ddev.site/wp-admin/` with your own administrator account (for item 4).
- Two more tabs: `https://validator.schema.org` and `https://search.google.com/test/rich-results`. Neither can open the local site by its address, so you paste the page's source into them.
- The real position of Юрій Должніков, in Ukrainian and Russian.
- A terminal in `/Users/tymofii/Projects/php/dovira` for item 1.
- The local site running in DDEV (`https://dovira.ddev.site`). It was running when this guide was written, and no database change is waiting. Eight staff members are published on it, each in Ukrainian and Russian. Each of their cards has a photo and a «Заголовок»; none has a position.
- Yoast on this computer still holds the sample organisation name «Бренд» that my trial run left in the previous step. Until it is replaced (item 4 of `step-3.md`) or emptied, the clinic is called «Бренд» in the markup here. The live sites are not affected.
- The page's source opens in Chrome with ⌥⌘U (or View → Developer → View Source); ⌘F searches it. Addresses inside the markup are written with a backslash before every slash (`https:\/\/dovira.ddev.site\/…`); that is correct, and they are the same addresses.

## What was built
A staff member's page now tells search engines that it is the profile of a person, and who that person is: the name, the page's address, the photo, the position, the line under «Заголовок» on the card as the description, the links to social networks, and the clinic they work for. What the card leaves empty is not mentioned. Nothing visitors see has changed.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **A position of spaces counts as empty.** Nearly every card holds a space in «Посада», so search engines get no position until a real one is entered.
- **The clinic the person works for** is named by its name and the site's address only. The full description of the clinic with its addresses stands on the home page alone.

## What I saw myself
- In a terminal I requested the pages of all eight published staff members in both languages. Each is a profile page of its own person, with the name, the photo, the description, the social links and the clinic, with no position, and with no error. The home page, the team page and a service are not profile pages.
- I did not open the pages in a browser, I did not enter a position, and I did not use validator.schema.org or Google's test.

## Items

### 1. The branch
1. In the terminal, run `git checkout seo/sprint-1-links-and-markup`. **Must show:** `Switched to branch 'seo/sprint-1-links-and-markup'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. The Ukrainian page
1. Open `https://dovira.ddev.site/employees/dolzhnikov-yurii-yuriiovych/`. **Must show:** the page of «Должніков Юрій Юрійович» as before, with the breadcrumbs «Головна → Люди, що створюють довіру → Должніков Юрій Юрійович».
2. Open the page's source (⌥⌘U) and search it for `ProfilePage`. **Must show:** exactly one match.
3. Search the source for `"Person"`. **Must show:** exactly one match, followed by the name «Должніков Юрій Юрійович», the address of the page, the photo's address, the description «Практикуючий спеціаліст з 2016 року», and the Facebook and Instagram links of the page.
4. Search the source for `jobTitle`. **Must show:** no match.
5. Copy the whole source (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** a `ProfilePage` whose main entity is the `Person` with the same name, photo, description and links, the breadcrumb list «Головна», «Люди, що створюють довіру», «Должніков Юрій Юрійович», and 0 errors.
6. Paste the same source into Google's Rich Results Test under «Code» and press «Test code». **Must show:** «Profile page» found and valid, with no error. Yellow notes about optional fields are fine.

### 3. The Russian page
1. Open `https://dovira.ddev.site/ru/employees/dolzhnikov-yurij-yurevich/`. **Must show:** the page of «Должников Юрий Юрьевич» as before, with the breadcrumbs «Главная → Люди, создающие доверие → Должников Юрий Юрьевич».
2. Open its source and search it for `#person`. **Must show:** two matches, both ending with `\/ru\/employees\/dolzhnikov-yurij-yurevich\/#person`.
3. Search the source for `"Person"`. **Must show:** exactly one match, followed by the name «Должников Юрий Юрьевич» and the description «Практикующий специалист с 2016 года».
4. Paste the whole source into validator.schema.org. **Must show:** the same as in item 2.5, in Russian, with 0 errors.

### 4. A position filled in
1. Open `https://dovira.ddev.site/wp-admin/post.php?post=302&action=edit`. **Must show:** the card of «Должніков Юрій Юрійович» with the field «Посада», which looks empty.
2. Enter the person's position in «Посада» and save with the blue button at the top right. **Must show:** the message that the card is saved.
3. Open `https://dovira.ddev.site/employees/dolzhnikov-yurii-yuriiovych/`. **Must show:** the position above the name.
4. Open its source and search it for `jobTitle`. **Must show:** exactly one match, with the position you entered.
5. Do the same with the Russian card `https://dovira.ddev.site/wp-admin/post.php?post=1932&action=edit` and the position in Russian, then open the source of `https://dovira.ddev.site/ru/employees/dolzhnikov-yurij-yurevich/` and search it for `jobTitle`. **Must show:** exactly one match, with the Russian position.

### 5. Other pages
1. Open the source of `https://dovira.ddev.site/employees/` and search it for `ProfilePage`. **Must show:** no match.

### 6. The live sites — not verifiable on this computer
1. After the next deploy to `dovira.vet`, save any page in wp-admin, then test the address of one staff member's page in Google's Rich Results Test. **Must show:** «Profile page» valid, with no error.
2. Do the same on `kyiv.dovira.vet` after its deploy. **Must show:** «Profile page» valid, with no error.

## Covered by tests
The check command ran all green in 31 seconds (1244 tests).
- Items 2.3 and 4.4: a filled card gives the name, page, photo, position, description, links and clinic (`StaffMemberTest::test_a_filled_card_describes_the_person`).
- Item 2.4: what the card leaves empty, a position of spaces and missing social links included, is not mentioned (`StaffMemberTest::test_what_the_card_leaves_empty_is_absent`).
- Item 3.2: the person's identifier belongs to the page in its own language (`StaffMemberTest::test_the_identifier_is_the_address_of_the_page_in_its_language`).
- Item 2.2: a staff member's page is the profile of that person (`ProfilePageTest::test_a_staff_members_page_is_the_profile_of_the_person`).
- Item 5: any other page stays as it was (`ProfilePageTest::test_any_other_page_keeps_yoasts_piece`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
