# Verification — seo, Sprint 3, Step 1: Staff enter an address's rating and reviews

Written by `/do-step` on 2026-12-18; followed on the task branch `seo/sprint-3-reviews-page`, before `/close-step`.

## What you need
- About twenty minutes, most of it copying reviews from Google Maps.
- Chrome, signed in to `https://dovira.ddev.site/wp-admin/` with your own administrator account, and a tab with the Google Maps page of each Kharkiv address: «вул. Клочківська, 191 Д» and «просп. Перемоги 53-А».
- A terminal in `/Users/tymofii/Projects/php/dovira` for item 1.
- The local site running in DDEV (`https://dovira.ddev.site`). It was running when this guide was written, and no database change is waiting. No address has a rating or a review entered yet.

## What was built
In the Ukrainian «Settings» → «Контакти», each address has new fields at its end:
- **«Rating in Google»** (1 to 5, one decimal) and **«Number of reviews in Google»**.
- **«All reviews in Google»** and **«Review form in Google»**: two addresses.
- **«Reviews»**: a list where each review has «Author», «Rating» (a whole number from 1 to 5), «Date», «Text» and «Reply of the clinic».

They are one for both languages, so the Russian «Settings» does not show them. Nothing on the site shows them yet; the reviews page comes in the next step. A saved change is on that page for the next visitor, as with any other setting.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **The two Google addresses** are kept in Ukrainian for both languages too, like the rating and the list; the sprint's text named only those.
- **The field names are in English**, like the other recent fields in «Settings».
- **A rating outside 1 to 5** is refused by the form itself when you save; no test of ours checks it, since that is the settings plugin's own check.
- **A line break inside an address** now always reads as a space in what search engines get; before, an address typed with a break but no new line could join two words.

## What I saw myself
- On this computer, the new fields are offered on the Ukrainian «Settings» and hidden on the Russian one. The reviews of the city, read for a Russian page, list both Kharkiv addresses in Russian, with no rating yet.
- The home page, the Russian home page and the contacts page open normally.
- I did not open wp-admin or enter any review.

## Items

### 1. The branch
1. In the terminal, run `git checkout seo/sprint-3-reviews-page`. **Must show:** `Switched to branch 'seo/sprint-3-reviews-page'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. The Ukrainian «Settings»
1. Open `https://dovira.ddev.site/wp-admin/themes.php?page=acf-options-settings&lang=uk`, tab «Контакти». **Must show:** the two rows of «Міста», «вул. Клочківська, 191 Д» and «просп. Перемоги 53-А».
2. Scroll to the end of the first row. **Must show:** after «Closes at» the fields «Rating in Google», «Number of reviews in Google», «All reviews in Google», «Review form in Google» and the empty list «Reviews» with the button «Add a review».
3. Enter the rating and the number of reviews as Google Maps shows them for «вул. Клочківська, 191 Д», and its two Google addresses: the page of all its reviews and the link that opens the form for a new review. **Must show:** the values in their fields.
4. Press «Add a review» three times and copy three reviews from Google Maps: the author's name, the stars as «Rating», the date, the text as written, and the clinic's reply where there is one. Leave «Text» empty in one review that has only stars. **Must show:** three filled reviews, one without text.
5. Do the same for «просп. Перемоги 53-А», with two reviews. **Must show:** its figures and two reviews.
6. In one review, change «Rating» to `6` and press «Оновити». **Must show:** the form refuses to save and marks the rating as above 5.
7. Set that rating back to a number from 1 to 5 and press «Оновити». **Must show:** the message that the settings are saved, and everything you entered still in its place after the page reloads.

### 3. The Russian «Settings»
1. Open `https://dovira.ddev.site/wp-admin/themes.php?page=acf-options-settings&lang=ru`, tab «Контакти». **Must show:** the two rows «ул. Клочковская, 191 Д» and «просп. Победы 53-А», ending with «Closes at»: no rating, number, Google addresses or reviews.
2. Press «Оновити» without changing anything, then open the Ukrainian «Settings» again. **Must show:** every rating and review you entered still there.

### 4. The site as before
1. Open `https://dovira.ddev.site/contacts/` and `https://dovira.ddev.site/ru/kontakty/`. **Must show:** both pages as before, with no rating or review on them.

## Covered by tests
The check command ran all green in 20 seconds (1270 tests).
- Item 2: a city's reviews are those of its addresses, newest first (`ReviewsTest::test_the_reviews_of_a_city_are_those_of_its_addresses_newest_first`); a review without text or reply stays so (`ReviewsTest::test_a_review_without_a_reply_or_text_is_given_as_such`); an address without a rating has none (`ReviewsTest::test_each_address_has_its_figures_and_one_without_a_rating_has_none`).
- Item 3: the Russian page gets the same reviews, its addresses named in Russian (`ReviewsTest::test_the_russian_page_is_given_the_same_reviews_with_its_addresses_in_russian`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
