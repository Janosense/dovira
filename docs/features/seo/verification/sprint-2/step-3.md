# Verification — seo, Sprint 2, Step 3: The price of a price page in a Yoast title

Written by `/do-step` on 2026-12-18; followed on the task branch `seo/sprint-2-article-and-price`, before `/close-step`.

## What you need
- About fifteen minutes.
- Chrome, signed in to `https://dovira.ddev.site/wp-admin/` with your own administrator account.
- A terminal in `/Users/tymofii/Projects/php/dovira` for item 1.
- The local site running in DDEV (`https://dovira.ddev.site`). It was running when this guide was written, and no database change is waiting.
- The price page used below is «Стерилізація кішки в Харкові» (`https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/`, post 1823) with its Russian copy «Стерилизация кошки в Харькове» (`https://dovira.ddev.site/ru/services/endoskopiya/sterilizacziya-koshki-v-harkove/`, post 1824). On this computer one row names each: the 22nd row of the service «Ендоскопія» (post 60), «Стерилізація лапароскопічно кішки», at 4000, and the 22nd row of «Эндоскопия» (post 1646) at 4000. Its Yoast title is now «Стерилізація кішки в Харкові – ціна, підготовка та догляд», and the Russian one has none of its own.
- The page's title is what the browser tab shows; in the page's source (⌥⌘U) it is the line `<title>…</title>` near the top.

## What was built
Yoast's title and description editors offer a new variable, `dovira_price`. On a price page it gives the price the page shows, with its words: «4000 грн», or «від 4000 грн» when several rows name the page («от … грн» in Russian). On a price page without a price, and on any other page, it gives nothing, and the title ends without a space. The title follows the price list: change the price of a row, and the title shows the new price for the next visitor.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- **«от»** appears on the Russian page only when several rows name it. The sample page has one row, so its Russian title says «4000 грн».
- **The variable's name**, `dovira_price`, is what Yoast lists and shows in the editor's field; the help text with it is in Ukrainian.
- **Yoast's preview in the editor** may show the variable's name instead of the price. The real title on the page has the price.

## What I saw myself
- In a terminal I ran the title «Стерилізація кішки в Харкові %%dovira_price%%» through Yoast for post 1823, post 1824 and a service that is no price page. The results were «Стерилізація кішки в Харкові 4000 грн» twice, and «Стерилізація кішки в Харкові» with no trailing space. Yoast lists the variable `dovira_price`.
- I did not open the editor or change a title or a price.

## Items

### 1. The branch
1. In the terminal, run `git checkout seo/sprint-2-article-and-price`. **Must show:** `Switched to branch 'seo/sprint-2-article-and-price'` (or `Already on …`).
2. Run `ddev describe`. **Must show:** the project `dovira` with the web service `OK`. If it is stopped, start it with `ddev start`.

### 2. The title with the price
1. Open `https://dovira.ddev.site/wp-admin/post.php?post=1823&action=edit` and find Yoast's box (below the content, or Yoast's icon in the top bar). **Must show:** «SEO-заголовок» with «Стерилізація кішки в Харкові – ціна, підготовка та догляд».
2. Replace the title with `Стерилізація кішки в Харкові `, then press «Вставити змінну» and choose `dovira_price` from the list. **Must show:** the field reads «Стерилізація кішки в Харкові» followed by the variable.
3. Press «Оновити». **Must show:** the message that the page is updated.
4. Open `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/`. **Must show:** the browser tab and the page source's `<title>` read «Стерилізація кішки в Харкові від 4000 грн» if several rows name the page, or «Стерилізація кішки в Харкові 4000 грн» with the one row it has here.

### 3. The title follows the price
1. Open `https://dovira.ddev.site/wp-admin/post.php?post=60&action=edit` («Ендоскопія»), set the price of the 22nd row «Стерилізація лапароскопічно кішки» to `4200`, and press «Оновити». **Must show:** the message that the service is updated.
2. Open `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/` again. **Must show:** the title «Стерилізація кішки в Харкові 4200 грн».
3. In the same service clear the price of that row, leaving it empty, and press «Оновити». **Must show:** the message that the service is updated.
4. Open `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/` again. **Must show:** the title «Стерилізація кішки в Харкові» with nothing after it.
5. Set the row's price back to `4000` and press «Оновити». **Must show:** the title «Стерилізація кішки в Харкові 4000 грн» on `https://dovira.ddev.site/services/endoscopy/sterilization-of-a-cat-in-kharkiv/`.

### 4. The Russian page
1. Open `https://dovira.ddev.site/wp-admin/post.php?post=1824&action=edit`, set its «SEO-заголовок» to `Стерилизация кошки в Харькове ` followed by the variable `dovira_price`, and press «Оновити». **Must show:** the message that the page is updated.
2. Open `https://dovira.ddev.site/ru/services/endoskopiya/sterilizacziya-koshki-v-harkove/`. **Must show:** the title «Стерилизация кошки в Харькове 4000 грн»; with several rows naming the page it would be «Стерилизация кошки в Харькове от 4000 грн».

### 5. Another page
1. Open the source of `https://dovira.ddev.site/services/endoscopy/` and look at its `<title>`. **Must show:** the title as before, with no price and no stray `%%`.

### 6. The live sites — not verifiable on this computer
1. After the next deploy, put the variable into the Yoast title of a price page on `dovira.vet` and on `kyiv.dovira.vet`. **Must show:** that site's own price of the page in the title.

## Covered by tests
The check command ran all green in 20 seconds (1266 tests).
- Items 2.4 and 3.2: a page named by one priced row gives the amount with «грн» (`PricePhraseTest::test_a_page_named_by_one_priced_row_gives_the_amount_with_the_currency`); several rows give the lowest with «від» (`PricePhraseTest::test_a_page_named_by_several_rows_gives_the_lowest_amount_with_from`).
- Item 3.4: a page without a priced row gives nothing (`PricePhraseTest::test_a_page_without_a_priced_row_gives_nothing`).
- Item 4.2: the Russian page gives the Russian words (`PricePhraseTest::test_the_russian_page_gives_the_russian_words`).
- Item 5: a page of another kind gives nothing (`PricePhraseTest::test_a_page_of_another_template_gives_nothing`).

## Done
Every item holds → `/close-step`. One fails → describe what you did, what you expected and what you got (or `/fix-step <what failed>`); the fix lands on this branch.
