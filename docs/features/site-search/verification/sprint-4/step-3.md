# Verification — site-search, Sprint 4, Step 3: A suggestion opens the price list at its row

Written by `/do-step` on 2026-12-01; followed on the task branch `site-search/sprint-4-row-address`, before `/close-step`.

## What you need
- The project folder `/Users/tymofii/Projects/php/dovira` with the local site running at `https://dovira.ddev.site`. It was running when this guide was written.
- A private browser window, at least 1300 pixels wide. No account and no password are needed for it.
- A phone-sized window: in Chrome press `Cmd+Option+I`, then `Cmd+Shift+M`, and choose a width of 390.
- A terminal.
- The mockup `docs/features/site-search/design/site-search-v1/Service--row-highlighted.html`, opened by double click.
- About fifteen minutes.
- This computer has only the city Харків, so no price list here has two tabs; the tab that is not the first cannot be seen here (item 8). The Kyiv site does not run here either. The front-end files are built, and nothing has to be installed.
- The labels stand in English here, as in Step 2: «Services and prices», «Search services:», «UAH».

## What was built
- A price row or a service chosen among the suggestions opens the service's page scrolled to the row, and the row is marked with a violet line and a pale background.
- If the row is in another city's tab, that tab is opened; if the filter of the price list hides the row, the filter is cleared; if the mobile menu is open over the page, it closes.
- A service tile on the results page leads to the first found price of that service. A tile without a found price leads to the service as before.
- A service opened from a menu or the list of services marks nothing.

## What differs from the design and the sprint's text
Say so if you want any of these changed.
- The address of a row names the city, for example `#price-kharkiv-22`. A blog reader may choose a Kharkiv price and answer «Київ»; the same place in Kyiv's price list is another price, so the Kyiv page opens at its top and marks nothing.
- The drawing shows the city above each amount; the price list is kept as it is, because its tab names the city.
- A row that stands in two tabs is opened in the tab of this site's city.
- The mark stays as long as the address of the row is open; it goes away with another address, not after some seconds.
- The row stops below the header, with the end of the row before it visible.
- The rows' places are counted anew on every page view: after staff add or move a row, an address kept in a bookmark shows the row that stands at that place now.

## What I saw myself
- In Chrome on the local site, at 1508 pixels: a row opened at its address, a service chosen among the suggestions of «Стери», a tile of the Russian results, the service opened without a row, and the filter cleared by a link to a hidden row.
- In a copy of the page with a second tab added by hand: the second tab opens at the row.
- At 390 pixels, inside a frame: the menu closes after a suggestion on the page already open, for another row and for the same row; no sideways scroll.
- If you type into the search in the first moment after a page begins to load, the list comes only with the next letter. This was so in Step 2 as well.
- I did not see a real second city, the Kyiv site, a real phone, or widths between 1024 and 1280 pixels.

## Items

### 1. The branch
1. In a terminal run `cd /Users/tymofii/Projects/php/dovira`, then `git branch --show-current`. **Must show:** `site-search/sprint-4-row-address`.
2. Open `https://dovira.ddev.site/` in the private window and reload it with `Cmd+Shift+R`. **Must show:** the home page as before.

### 2. A price row
1. Type `Стери` in the header search and click the row «Стерилізація лапароскопічно кішки», 3500. **Must show:** the page of «Ендоскопія» scrolled to this row, its address ending in `#price-kharkiv-22`.
2. Compare the row with `Service--row-highlighted.html`. **Must show:** a violet line on the left and a pale background on this row only.
3. Look at the row's last line. **Must show:** the link «Перевірка ціни →».
4. Go to the home page, type `Стери`, press the down arrow twice, then Enter. **Must show:** the same page at the same marked row.

### 3. A service
1. On the home page type `Стери` and click «Репродуктологія та допомога новонародженим» under «Services». **Must show:** its page scrolled to the marked row «Стерилізація лапароскопічно кішки», 4000.
2. On the home page type `ендоскопія` and click the service «Ендоскопія». **Must show:** its page at the top, with no marked row.

### 4. The page opened without a row
1. Press «Послуги» in the main menu, then the tile «Ендоскопія». **Must show:** the page at the top, with no marked row in its price list.
2. Open `https://dovira.ddev.site/services/endoscopy/#price-kharkiv-999`. **Must show:** the page at the top, with no marked row.

### 5. A row of the page already open
1. Open `https://dovira.ddev.site/services/endoscopy/`, type `Стери` in the header search and click «Стерилізація лапароскопічно: 1 категорія – собака до 5 кг». **Must show:** the page scrolls to this row, marked.
2. Scroll to the top and type `колоно` in «Search services:» of the price list. **Must show:** one row, «Колоноскопія».
3. Type `Стери` in the header search and click «Стерилізація лапароскопічно кішки». **Must show:** the whole price list, scrolled to this row, marked, and the row marked before without a mark.
4. Scroll to the top. **Must show:** «Search services:» is empty.
5. Press Back in the browser once. **Must show:** the row marked in 1 is marked again.

### 6. The mobile menu
1. At 390 pixels open `https://dovira.ddev.site/services/endoscopy/` and the menu, type `Стери` and choose «Стерилізація лапароскопічно кішки». **Must show:** the menu closes and the page stands at the marked row, below the header.
2. Open the menu, type `Стери` and choose the same row again. **Must show:** the menu closes and the page stands at the marked row.

### 7. The service tiles of the results
1. At the wide window open `https://dovira.ddev.site/?s=стерилізація`, scroll to «Services found in» and press the tile «Ендоскопія». **Must show:** the page of «Ендоскопія» at the marked row «Стерилізація лапароскопічно кішки».
2. Open `https://dovira.ddev.site/?s=ендоскопія` and press the tile «Ендоскопія». **Must show:** the page at the top, with no marked row.
3. Open `https://dovira.ddev.site/ru/?s=стерилизация` and press the tile «Эндоскопия». **Must show:** a page whose address begins with `https://dovira.ddev.site/ru/services/`, at the marked row «Стерилизация лапароскопически кошки».

### 8. Not verifiable on this computer — the second tab
1. After the next deploy to an install whose price lists have two city tabs, open a service there, choose the tab of the other city, then choose a suggested row of this service. **Must show:** the tab of this site's city opens and the page stands at the marked row.

### 9. The city question on a blog page
1. In a new private window open `https://dovira.ddev.site/news/koly-tvaryni-potriben-dermatolog/`, type `Стери` and click the row «Стерилізація лапароскопічно кішки». **Must show:** the question «Яке місто вас цікавить?».
2. Press «Харків». **Must show:** the page of «Ендоскопія» at the marked row.
3. Not verifiable on this computer: after the next deploy of both cities, do the same on `https://dovira.vet/news/` and press «Київ». **Must show:** the service's page, or the list of services, of `kyiv.dovira.vet` at the top, with no marked row.

## Covered by tests
The check command is green on this branch (317 plugin tests, 564 theme tests, 78 JavaScript tests).
- Item 2: the suggestion and the price list use one address (`test_a_row_has_the_address_the_price_list_prints`).
- Item 4: `opens and marks nothing without a row's address`.
- Item 5: `clears the filter that hides the row`, `is followed by a link only within the page open now`.
- Item 7: `test_a_service_leads_to_its_first_found_row`.
- Item 8: `opens the tab of a row that is not in the active one`, `test_a_row_of_several_tabs_has_its_address_in_one_of_them`.
- Item 9: `test_the_row_at_the_same_place_on_the_other_install_has_another_address`.

## Done
Every item holds → `/close-step`. One fails → say what you did, what you expected and what you got, or run `/fix-step <what failed>`; the fix lands on this branch.
