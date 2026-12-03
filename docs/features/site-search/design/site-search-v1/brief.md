# Screens brief — site-search (site-search-v1)

Drafted in the discovery chat (DECISIONS 2026-12-01 — The feature's screens
are drafted in the discovery chat as HTML mockups). One file per screen
state in this folder; each is self-contained HTML in the look of the live
site (tokens of `source/styles/colors.css`, the heading scale, `.button`,
the price row of `sub-service.css`, the dialog of `city-popup.css`, the
form of `contact-form7.css`).

## Naming
An artboard is the file `{Screen}--{state}.html`, with `--{viewport}`
appended when the same state is drawn for more than one viewport
(`SearchResults--found--mobile`). Desktop is 1280 px wide, mobile 390 px.
The screen names below are the names every document uses.

## Roles
- Visitor (pet owner) — every screen below.
- Editor / administrator — builds a price page from the template and names
  it in a price row; the admin fields are standard ACF fields and have no
  artboard.

## Screens and states
| Artboard | Shows |
|---|---|
| `SearchResults--found--desktop`, `--mobile` | a Russian query on the Ukrainian site: section «Ціни» first (each row: its service above the title, the row's description, the link to its price page when one is named, the city's price or the city's phone, «Записатись»), then «Послуги», blog articles last |
| `SearchResults--nothing-found` | no result: the message, «Записатись», the city's phone, «Найпопулярніші послуги» |
| `SearchResults--quick-link` | a word of the quick-links list: the card «Швидкий перехід» above the results |
| `Suggestions--found--desktop`, `--mobile` | the list under the header search while typing, in this order: «Сторінки послуг» (price pages, with price), «Ціни» (rows, with their service and price, or «за телефоном»), «Послуги» (with the number of matching prices), then the link «Всі результати»; on mobile inside the opened menu |
| `Suggestions--nothing-found` | nothing matches while typing: the message with the city's phone and «Записатись» |
| `BookingDialog--form--desktop`, `--mobile` | the dialog opened by «Записатись» of a price row: the heading «Запис на прийом», the row's title and price, the contact form of the current language, «Надіслати» |
| `BookingDialog--error` | a required answer is missing: the field's message and the form's notice; nothing is sent |
| `BookingDialog--sent` | the request is accepted: «Дякуємо!», the row, «Закрити» |
| `PricePage--price--desktop`, `--mobile` | a price page named by one row: breadcrumbs through its service, the title, the lead text, the price with the row's description, the city's address and schedule, «Записатись» and the city's phone, the picture; below — the page's own blocks |
| `PricePage--no-price` | the row has no price in this city: the city's phone instead of an amount |
| `PricePage--several-prices` | several rows name the page: «від» the lowest price, and the table «Ціни» of those rows |
| `Service--row-highlighted` | a service's price list reached from a suggestion: scrolled to the row, the row marked; a row that names a price page links to it |
| `Service--filter-found-elsewhere` | the price-list filter finds nothing in this service and lists what the other services have, with prices and links |

## Strings
This brief fixes the strings it spells out: «Записатись», «Запис на
прийом», «Ціни», «Послуги», «Сторінки послуг», «Всі результати»,
«Нічого не знайшли», «Найпопулярніші послуги», «Швидкий перехід», «від»,
«за телефоном». Every other string is taken from the artboard of the screen
state. The labels and messages inside the booking form are the contact
form's own (Contact Form 7) and are drawn only approximately.

## Constraints
- Every string is a Polylang string; the mockups show the Ukrainian text.
- Prices, addresses, phones and schedules are examples of the Kharkiv
  install: an amount always comes from the price list and a phone, address
  and schedule from «Settings» → contacts of the page's city.
- Pictures are placeholders.
- Staff members are never drawn: the search shows no employee.
- The mockups are references: a screen is built with the theme's existing
  classes, and no mockup markup or CSS is copied into the theme.
- Not drawn: the admin fields (price page of a row, dictionary, quick
  links, the form of the dialog) and the Telegram blocks of `search-stats`.
