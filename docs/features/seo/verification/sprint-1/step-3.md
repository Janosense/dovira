# Verification — seo, Sprint 1, Step 3: The clinic and its addresses in the home page's markup

Written by `/do-step` on 2026-12-17; followed on the task branch `seo/sprint-1-links-and-markup`, before `/close-step`.

## What you need
- About forty minutes, most of it filling in settings.
- Chrome, signed in to `https://dovira.ddev.site/wp-admin/` with your own administrator account.
- Two more tabs: `https://validator.schema.org` and `https://search.google.com/test/rich-results`. Neither can open the local site by its address, so you paste the page's source into them.
- The postal code of each of the two Kharkiv addresses, a photo of each (at least about 250 × 250 pixels), and the clinic's logo as a square PNG or JPG. This computer has none of them filled in: the postal codes, the photos and the hours are empty. Yoast holds the sample name «Бренд» and a sample photo as the logo, left by the agent's trial run, which item 4 replaces.
- A terminal in `/Users/tymofii/Projects/php/dovira` for item 1.
- The local site running in DDEV (`https://dovira.ddev.site`). It was running when this guide was written, and no database change is waiting.
- What you fill in here stays on this computer. The live sites are filled in separately (item 9).
- The page's source opens in Chrome with ⌥⌘U (or View → Developer → View Source); ⌘F searches it.

## What was built
The home page now describes the clinic to search engines inside the same block as the rest of the page's markup: the brand name, the logo, and each address with its street, city, postal code, country, phones, photo and opening hours. The old separate description, with «Філія Харків» twice and the note about the reserve phone inside it, is gone. Nothing visitors see has changed.

In wp-admin, each address in «Вигляд» → «Settings» → «Контакти» has new fields at its end: «Postal code», «Photo of the clinic», «Open round the clock», «Opening days», «Opens at», «Closes at». What is left empty is simply not mentioned to search engines.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **The clinic has an address of its own.** Google requires an address for the business itself. With two addresses, the clinic carries the first one in Contacts, with its phones and photo, and both addresses are listed as branches. The opening hours stand only with the branches, because they differ.
- **The clinic is marked as two types at once**, `VeterinaryCare` and `LocalBusiness`. The first alone may not have opening hours, and Google reads only the second.
- **One pair of times per address.** An address whose Saturday hours differ from its weekdays cannot be described exactly; the sprint asks for one opening and one closing time.
- **A phone written from its zero** (`066 692 79 23`) gets `+38` in front.
- **The new field names are in English**, like the other recent fields in «Settings»; Ukrainian names for them are kept outside the code, in the translation plugin.
- **The text «Філія»** left the list of translations, because only the old description used it.

## What I saw myself
- In a terminal I requested both home pages. Each has one markup script instead of two, one clinic with the two addresses and the phones as `+380…`, in its own language, and no error. With nothing filled in yet, there is no postal code, photo, hours or logo, as it should be. Other pages do not describe the clinic.
- I also built the Ukrainian page's markup with the new fields, a name and a logo filled in for that run. It was meant to save nothing, but Yoast saved the sample name «Бренд» and a sample photo as the logo in its settings on this computer; item 4 replaces both. The postal code, the photo, the logo, 00:00–23:59 for the round-the-clock address and 09:00–20:00 for the other all came out as they should.
- I did not open wp-admin, and I did not use validator.schema.org or Google's test.

## Items

### 1. The branch
1. In the terminal, run `git checkout seo/sprint-1-links-and-markup`. **Must show:** `Switched to branch 'seo/sprint-1-links-and-markup'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. The addresses in the Ukrainian «Settings»
1. Open `https://dovira.ddev.site/wp-admin/themes.php?page=acf-options-settings&lang=uk`. **Must show:** the page «Company Settings» with the tab «Контакти» open and two rows under «Міста», the first with «вул. Клочківська, 191 Д», the second with «просп. Перемоги 53-А».
2. Scroll to the end of the first row. **Must show:** the fields «Postal code», «Photo of the clinic», «Open round the clock» («No»), «Opening days», «Opens at» and «Closes at», all empty.
3. In the first row, switch «Open round the clock» to «Yes». **Must show:** «Opening days», «Opens at» and «Closes at» disappear.
4. In the first row, enter the postal code and choose the photo. **Must show:** the code in its field and a small preview of the photo.
5. In the first row, add a phone under «Телефони» with the number `+38 (093) 769-33-20`. **Must show:** four phones in the row.
6. In the first row, delete the line `+38 (093) 769-33-20` from «Примітка», and the words after it if you no longer need them. **Must show:** no phone number in «Примітка».
7. In the second row, enter its postal code and choose its photo, and leave «Open round the clock» at «No». **Must show:** the code and a small preview, with «Opening days», «Opens at» and «Closes at» still visible.
8. In the second row, tick the days the address is open, and set «Opens at» to `09:00` and «Closes at» to `20:00`. **Must show:** the ticked days and the two times.
9. Press «Оновити». **Must show:** the message that the settings are saved, and everything you entered still in its place.

### 3. The addresses in the Russian «Settings»
1. Open `https://dovira.ddev.site/wp-admin/themes.php?page=acf-options-settings&lang=ru`. **Must show:** the same page with the rows «ул. Клочковская, 191 Д» and «просп. Победы 53-А», and the new fields empty.
2. Repeat steps 3–8 of item 2 here, with the same codes, photos, days, times and the reserve phone. **Must show:** the same values in the Russian rows.
3. Press «Оновити». **Must show:** the message that the settings are saved, and everything still in its place.

### 4. The clinic's name and logo in Yoast
1. Open `https://dovira.ddev.site/wp-admin/admin.php?page=wpseo_page_settings#/site-representation`. **Must show:** Yoast's page «Представлення сайту».
2. Choose «Організація», enter `Ветеринарна клініка Довіра` as «Назва організації» and choose the logo as «Логотип організації». **Must show:** the name and a preview of the logo.
3. Press «Зберегти зміни». **Must show:** Yoast's message that the settings are saved.
4. Open `https://dovira.ddev.site/wp-admin/admin.php?page=mlang_strings` («Мови» → «Переклади»), search for `Ветеринарна клініка Довіра`, and enter the Russian name of the clinic for the row of the group `wordpress-seo` named `company_name`. Save with «Зберегти Зміни». **Must show:** the Russian name in its field after the page reloads.

### 5. The Ukrainian home page
1. Open `https://dovira.ddev.site/` and its source (⌥⌘U), and search it for `application/ld+json`. **Must show:** exactly one match.
2. Search the source for `VeterinaryCare`. **Must show:** three matches: the clinic and its two branches.
3. Look at the `"name":` beside each of the three. **Must show:** «Ветеринарна клініка Довіра» for the clinic, then «Ветеринарна клініка Довіра, Харків, вул. Клочківська, 191 Д» and «Ветеринарна клініка Довіра, Харків, просп. Перемоги 53-А».
4. Search the source for `postalCode`. **Must show:** three matches with your codes, the first address's code twice, each followed by `"addressCountry":"UA"`.
5. Search the source for `"telephone"`. **Must show:** only phones written as `+380…`, with `+380937693320` among those of the first address.
6. Search the source for `openingHoursSpecification`. **Must show:** two matches: all seven days with `"opens":"00:00"` and `"closes":"23:59"` for the first address, and your days with `"opens":"09:00"` and `"closes":"20:00"` for the second.

### 6. The Russian home page
1. Open `https://dovira.ddev.site/ru/` and its source, and search it for `application/ld+json`. **Must show:** exactly one match.
2. Search the source for `VeterinaryCare` and look at the `"name":` beside each match. **Must show:** three matches with the Russian name of the clinic, the branches ending with «Харьков, ул. Клочковская, 191 Д» and «Харьков, просп. Победы 53-А».
3. Search the source for `openingHoursSpecification`. **Must show:** two matches with the same hours as on the Ukrainian page.

### 7. The two validators
1. Copy the whole source of `https://dovira.ddev.site/` (⌘A, ⌘C), paste it into validator.schema.org under «Code snippet» and press «Run test». **Must show:** the clinic with its name, logo, photo, address, phones and two departments with their hours, and 0 errors.
2. Paste the same source into Google's Rich Results Test under «Code» and press «Test code». **Must show:** «Local businesses» found and valid, with no error. Yellow notes about optional fields that are missing, such as `priceRange` or `geo`, are fine.
3. Do both with the source of `https://dovira.ddev.site/ru/`. **Must show:** the same, in Russian, with no error.

### 8. What visitors see
1. Open `https://dovira.ddev.site/contacts/`. **Must show:** both addresses with their schedules («цілодобово» and «9:00 - 20:00») as before, the reserve phone now among the phones of the first one, and no postal code or photo from the new fields.
2. Look at the footer of the same page. **Must show:** both addresses as before, with the reserve phone in the list of the first one.

### 9. The live sites — not verifiable on this computer
1. After the next deploy to `dovira.vet`, do items 2, 3 and 4 in its wp-admin, then test `https://dovira.vet/` and `https://dovira.vet/ru/` by address in Google's Rich Results Test. **Must show:** «Local businesses» valid, with the two Kharkiv addresses and no error.
2. After the next deploy to `kyiv.dovira.vet`, do the same there with its one address. **Must show:** «Local businesses» valid, with the Kyiv address standing for the clinic itself, no departments and no error.

## Covered by tests
The check command ran all green in 30 seconds (1239 tests).
- Item 5.2 and 5.3: two addresses give two branches, each named by its address, and the clinic itself stands at the first (`ClinicTest::test_a_city_with_two_addresses_has_a_department_for_each_and_stands_at_the_first`). The same test holds that an empty field is not mentioned.
- Items 5.4, 5.5 and 9.2: one address describes the clinic itself, with phones as a plus and digits and without the note (`ClinicTest::test_a_city_with_one_address_is_described_by_it_without_departments`).
- Item 5.6: a round-the-clock address is open from 00:00 to 23:59 every day (`OpeningHoursTest::test_a_round_the_clock_address_is_open_all_day_every_day`), another one on its days at its times (`OpeningHoursTest::test_an_address_has_its_days_with_their_times`).
- Two rules no item shows: an address without days or without one of the times has no hours (`OpeningHoursTest::test_an_address_without_all_of_its_hours_has_none`), and a site without an address or a logo does not mention them (`ClinicTest::test_a_city_without_an_address_and_a_brand_without_a_logo_say_nothing_of_them`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
