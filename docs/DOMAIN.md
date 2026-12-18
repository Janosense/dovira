# Domain — Dovira

<!-- playbook: v3.0.4. State document: the clinic's world in its own words,
     present tense; a rule that changes is rewritten. Read Glossary and
     Lifecycles whole, Rules by area. CLAUDE.md → Domain invariants copies a
     selection of Rules verbatim: change a rule here first, then there, in
     the same commit. Shape, triggers and what does not belong here:
     docs/CONTRACTS.md → `### docs/DOMAIN.md`. -->

## Glossary
| Term | Meaning | In code |
|---|---|---|
| Клініка «Довіра» (Dovira) | The veterinary clinic: one brand, two independent locations. | — |
| Філія / місто (city) | A clinic location with its own site, prices, team, vacancies and contacts, and one or more clinic addresses: Харків (`dovira.vet`) and Київ (`kyiv.dovira.vet`). | `service-city` |
| Послуга (service) | A category of veterinary work shown as one page with a price list. | `service` |
| Підпослуга (sub-service) | A service page without a price list, usually a child of a service. | template `templates/sub-service.php` |
| Прайс / вартість (price list) | The priced items of a service on its city's site, each with one price or none. | `service` → `prices` |
| Команда / співробітник (employee) | A vet or staff member of a city shown on the team page. | `employee` |
| Вакансія (vacancy) | A job offer of a city, open or closed, with a fixed salary, a "from" salary or a range. | `vacancy` |
| Заявка (application) | A candidate's response to a vacancy, with contacts and a CV. | `application` |
| Звернення (conversation) | A message from the contact form or the franchise form, handled by support. | `conversation` |
| Франшиза (franchise) | A prospective partner's request to open a Dovira location, recorded as a conversation titled «Франшиза: …». | `conversation` (form 1430) |
| Анкета донора / Банк крові (blood-donor questionnaire) | A pet owner's offer of their dog or cat as a blood donor, with the owner, the pet, the blood group and health answers. | `questionary` |
| Опрацьовано (processed) | A conversation or application that support has handled, with the time it was processed. | `is_processed`, `processing_date` |
| Відповідальні (responsible persons) | Every staff member who opened a record, collected automatically. | `responsible_persons` |
| Спеціаліст підтримки (customer support specialist) | The staff role that works only with conversations, applications and questionnaires. | `customer_support_specialist` |
| Налаштування → Контакти (contacts) | Each city's clinic addresses, each with its phones, clinic and pet-shop schedules, map, e-mail and Instagram, and the global social links. | options page `acf-options-settings` |
| Мова (language) | Ukrainian is the original; Russian pages are its translations. | Polylang |
| Блог (blog) | The clinic's articles, published only on the Kharkiv site at `/news/` (ru `/ru/blog/`), read from all of Ukraine. | `post`, page `news` |
| Щоденний звіт (daily report) | One Telegram message per day per city site that tells the owner how many people visited, what they read, where they came from, from which cities, on which devices and what they searched for. | plugin `ga-telegram-bridge` |
| Відвідувачі (visitors) | Distinct people who engaged with the site in a period — GA4 "active users", the "Users" figure of the GA4 app. | `activeUsers` |
| Динаміка (dynamics) | The change in % of yesterday against the average of the previous 7 days, and of the last 28 days against the previous 28. | `Dynamics` |
| Блок звіту (report block) | One section of the daily report: visitors, top pages yesterday, top pages over 28 days, traffic sources, cities, devices, and the blocks other parts of the site add. | `gatb_settings.blocks` |
| Тренд (trend) | The shape of daily visitors over the last 28 days, drawn as 28 block characters scaled between the quietest and the busiest day, with those two numbers beside it. | `Sparkline` |
| Одержувач звіту (report recipient) | The one Telegram chat — a channel, a group topic or a person — a site's report goes to. | `telegram_chat_id` |
| Пошук по сайту (site search) | The three ways a visitor searches a city site: the header search, the filter of the services list, and the filter of a service's price list. | `search-stats` |
| Рівень пошуку (search level) | Which of the three searches a query came from: `site`, `services` or `service`. | `level` |
| Пошуковий запит (search query) | What a visitor looked for once they finished — opened the results, chose a suggestion or left the field — normalized so that case and spacing do not make two queries. | `query_text` |
| Нічого не знайдено (nothing found) | A header-search query whose results page showed no results every time it was searched in the period. | `TopQuery::$nothing_found` |
| Рядок прайсу / ціна (price row) | One priced item of a service's price list — what a visitor actually searches for. | `service` → `prices` row |
| Сторінка ціни (price page) | A page of the «Послуги» section about one priced item, with its price, a description, the city's addresses and «Записатись», added by an administrator for the rows they choose. | page template «Сторінка ціни» of `service` |
| Перенесення цін (price migration) | Bringing an install's stored price rows to one price each — the price the site shows for a row today, the rows the install does not show deleted, the Russian copy following the Ukrainian one — listed first and written only after a database dump. | `dovira\PriceList\Migration` |
| Запис (booking request) | A conversation a visitor sends through «Записатись», carrying the price row it was sent from. | `conversation` → `price_row` |
| Підказки (suggestions) | The list shown under the header search while a visitor types. | `site-search` |
| Словник синонімів (synonym dictionary) | Staff's list of groups of words the search treats as one word. | setting `search_synonyms` |
| Прямий перехід (quick link) | A word staff tie to a page, offered above the results as «Швидкий перехід». | setting `search_quick_links` |
| Найпопулярніші послуги (popular services) | The services staff choose to offer on a results page that found nothing. | setting `search_popular_services` |
| Клік по результату (result click) | A found item a visitor opened, kept with the query that led to it. | `search-stats` |
| «Шукали й не знайшли» (weekly not-found list) | The header-search queries of the last seven days that found nothing, sent with Monday's daily report. | `search-stats` |
| Питання міста (city question) | The window «Яке місто вас цікавить?» with «Харків» and «Київ» that a blog reader sees when they tap a link to the services list, a service or the contacts page. | `city-popup` |
| Обране місто (chosen city) | The city a visitor picked in the city question or in the header city switcher, remembered on their device for both city sites. | cookie `dovira_city` |
| Конектор (content connector) | The way the owner, the content manager and the developer manage a city site's content from Claude in their own words, each as their own site user. | `content-mcp` |
| Перегляд змін (preview) | What the connector shows before it writes: which post, in which language, which field, from what to what. | `Diff` |
| Сеанс конектора (connector session) | One connection of one person's Claude to one city site. | `Mcp-Session-Id` |
| Дамп (session dump) | A full copy of the site's database the connector saves before a session's first change, so the developer can undo the session by hand. | `Dump` |
| Копія сторінки (page copy) | A public page as it was built once, kept to answer later visitors without building it again. | `dovira\PageCache` |
| Рекламні мітки (advertising marks) | Additions to an address that advertising and analytics systems make and that do not change the page. | filter `dovira_page_cache_ignored_query` |
| Хлібні крихти (breadcrumbs) | The chain of links from the home page to the open page, shown above the page's content. | — |
| Розмітка (structured data) | What a page tells search engines about itself in schema.org terms: the clinic, a person, an article, the breadcrumbs. | — |
| Автор статті (article author) | The person a blog article names as its writer: the user who published it, a staff member of the team, or a name, position and photo typed for this article. | — |
| Змінна ціни (price variable) | A placeholder an SEO title or description of a price page carries, replaced by the price the page shows. | — |
| Відгук (review) | A client's rating and text about one clinic address left in Google Maps, with the clinic's reply when there is one. | — |
| Сторінка відгуків (reviews page) | The page «Відгуки» of a city site, listing the reviews and the rating of each clinic address of its city. | — |

## Lifecycles

### application
| State | How it is entered | What is allowed in it |
|---|---|---|
| `new` | a candidate submits the vacancy form | support reads it and moves it on |
| `in_processing` | support sets it | contacting the candidate |
| `interview_scheduled` | support sets it | the interview |
| `rejected` | support sets it | nothing further |
| `closed` | support sets it | nothing further |

### conversation
| State | How it is entered | What is allowed in it |
|---|---|---|
| new (`is_processed` = 0) | a visitor submits the contact or franchise form | support handles it |
| processed (`is_processed` = 1) | support, or Dovira Bridge, marks it | it may be marked new again |

### report day
| State | How it is entered | What is allowed in it |
|---|---|---|
| unsent | the day ends in the property's calendar | the schedule tries it, then retries hourly while attempts remain |
| sent | Telegram accepts the day's report | only the admin's *Send now* sends it again |
| given up | its last attempt fails and the failure notice goes to the chat | nothing — the next day starts afresh |

## Rules

### Cities and content
- Each city site serves its own city: what an address shows never depends on who opens it or what they chose before.
- A service, an employee and a vacancy belong to one or more cities, and a city site shows only its own.
- Staff build pages only from the clinic's own blocks; a blog article may also use WordPress's standard blocks.
- Ukrainian is the source of every text; a Russian page says what the Ukrainian page says, is open to search engines and is linked with its Ukrainian page as its translation.
- City names are one list shared by both languages; only their spelling is translated.

### Prices
- A price row has one price or none.
- Every price row of a service is shown on its city's site.
- A price row without a price shows the city's phone from the contacts instead of an amount, never a blank or an invented price.
- Where one phone stands for the city, it is the first phone of the city's first address.
- Staff change prices in the admin and a change takes effect on publish.
- A price page shows the price of the price rows that name it, taken from the price list and never typed a second time.
- A price page named by several rows shows the lowest of their prices with «від» and lists every one of them.
- A price page lists every clinic address of this site's city, each with its schedule and its first phone.
- A price row names at most one price page, and a row that names none stays a plain row.
- A price row links to its price page while that page is published in the row's language.

### Forms and records
- A form submission is saved as a record before any Telegram message is sent, and a Telegram failure never loses it.
- A form submission missing a required answer is refused and leaves no record.
- A contact-form submission saves the pet type as cat, dog or other, and as none for no choice or any other value; the question is optional.
- Only an open vacancy accepts applications.
- A blood-donor questionnaire requires the owner's name and phone, the animal, its sex, age and weight, the vaccination date and every yes/no health answer; e-mail and the pet's name are optional.
- Records are created only by visitors' forms, never by staff or the connector.
- A record's content is shown only to staff who may process records, and anyone else gets no page, list, sitemap entry or API answer of it.
- A request sent through «Записатись» is a conversation that names the price row it was sent from.
- «Записатись» is offered only where the site's settings name the form it opens.
- «Записатись» stands beside every found price row of the results page and every row of a service's price list, with the row's price or, without one, the city's phone.
- The booking dialog names the price row it was opened for and repeats its price only when the row has one; it never shows the city's phone.

### Daily report
- A daily report covers one calendar day of the site's own GA4 property and is delivered at most once per day, except when an administrator sends it by hand.
- A day whose report cannot be built or delivered is tried again a configured number of times and then announced as missing to the same chat, never skipped silently and never filled with guesses.
- The report's periods follow Google Analytics' calendar for the property, and the delivery time follows the site's own clock.
- A reported day is never revised, so a morning report is a provisional reading that Google may later show larger.
- The visitors block is always in the report; the others are switched on and off by the site's administrator.
- A report never loses one of its own blocks to Telegram's length limit; blocks added by other parts of the site are dropped from the last one back instead.
- The trend shows the shape of the four weeks, never a total, because daily visitors do not add up to the 28-day figure.
- On Mondays the report also lists the header-search queries of the previous seven days that found nothing every time.

### Site search
- A search counts only when a person made it in a browser; a crawler fetching a results page counts for nothing.
- A search is one row that keeps no personal data — no address, device, cookie or user — and is forgotten after the retention period, never sooner than 29 days.
- A filter query needs at least three letters and is the pair of its text and the page it was typed on.
- Spellings the database treats as one letter («ґ» and «г», «ё» and «е») are one query in the report.
- The report shows, per level, the five most frequent queries of yesterday and of the last 28 days, and a level nobody searched adds no block.
- Only the header search can show "nothing found", and one search in the period that found something clears it.
- A filter query is recorded when the person leaves the field, never while they type, with the number of items the filter left.
- A header query left without a choice is one search with the number of suggestions shown, and none when no suggestion was shown.
- A click on a found item is one row that keeps the query and what was opened, and no personal data.
- A price row is found by a query whose every word is in the row's title in Ukrainian or in Russian, whatever the letter case, also when a word is only begun or has one letter mistyped.
- A query word of one or two letters or digits is passed over, a query of only such words finds nothing, and a word shorter than five letters may not be mistyped.
- The words of one query are all looked for in the title of one language, never some in the Ukrainian and some in the Russian title.
- A found price row is shown in the language of the page with its price or, without one, the city's phone.
- The Ukrainian and the Russian row of one position are one price row while both copies of the service have as many rows; otherwise each is found by its own title and shown only in its own language.
- A price page is found by its own title and through the price rows that name it.
- Words of one group of the synonym dictionary are one word for the header search, the suggestions and both filters, and never when a staff member is looked for.
- A query word stands for its dictionary group also when it is only begun or has one letter mistyped, and a word of one or two letters or digits stands for none.
- In the header search and the suggestions a phrase of a dictionary group counts only whole: all its words in a row in the query, or all of them in the title.
- Suggestions begin with the link to all results, then come price pages, price rows and staff members in that order; a service is never suggested.
- A staff member is found by a query whose every word is in their name or their position, whatever the letter case, also when a word is only begun, and never by a mistyped word or by the text of their page.
- Only a published staff member of this site's city is found, by their card in the language of the page.
- Found staff members come those found by their name first, then those found by their position, each in the order of the team page.
- The results page lists every found staff member, and the suggestions only the first of them up to their limit.
- A query of fewer than three letters or digits is not searched for suggestions.
- A price page is suggested by its own title or through a found price row that names it, and every found price row is suggested.
- The filter of a price list looks in a row's title in both languages, in its description and in the words of the dictionary groups these belong to.
- The filter of the services list looks in a service's key words, in its title and its price rows' titles in both languages, and in the words of the dictionary groups these belong to, never in its introductory text.
- A filter keeps what holds the typed text as it stands, also within a word or a phrase of the dictionary, and corrects no misspelling the dictionary does not list.
- A suggested price row opens the service's price list at that row.
- A service tile of the results opens the service's price list at the first of its rows among the results; without one, the service's page.
- A query that is exactly a word or a phrase of a quick link, whatever its letter case and punctuation, shows that link above the results, in the language of the page; a page that is not published in that language is not offered. The link counts as one found result.
- The results come in the order quick link, prices, services, pages, the team, blog articles.
- Among the found prices and services a title that is exactly the query comes first, then one that begins with it, then the rest, in either language of the title and whatever the letter case and punctuation.
- A results page that found nothing offers «Записатись», the city's phone and the popular services staff chose, in their order and in the language of the page; a service that is not published in that language is left out.
- A price-list filter that finds nothing in its service lists what the other services have: every price row the header search's rule finds, and never a row of the service itself.

### City question
- A blog reader is asked their city only when they tap a link to the services list, a service or the contacts page on a blog page — never when a page opens, never on another page.
- The question is asked at most once every 90 days per device; closing it without choosing means "stay on this site" until the browser is closed.
- The chosen city decides where those taps lead: the same page, in the same language, on the chosen city's site.
- A service the chosen city's site does not have leads to that site's services list.
- The header city switcher changes the chosen city.

### Content connector
- The connector writes only what the person saw in a preview and agreed to, in every language.
- Before a session's first change the connector saves a dump of the database, and if it cannot, it changes nothing.
- A dump is never overwritten and is kept for 90 days.
- Prices are the same in every language: a price is changed in the Ukrainian copy and follows into the Russian copy by itself.
- Russian wording is changed on the Russian copy.
- A service created through the connector gets its price rows as the person gave them, each with one price or none.
- Through the connector a price row is changed, added, deleted and moved, in one service or several at once, after one preview of all of it.
- A price row added, deleted or moved in the Ukrainian copy through the connector is added, deleted or moved at the same position in the Russian copy.
- Through the connector a price row is added with its title and description in Ukrainian and in Russian.
- Where the two copies of a service differ in the number of price rows, the connector changes the rows of the Ukrainian copy alone and says so.
- A Russian copy is made through the connector only from a Ukrainian post that has none, and whatever the agent leaves untranslated stays Ukrainian on the copy until it is translated.
- Through the connector administrators and editors edit the same content, and only administrators delete, only to the trash.
- Through the connector a price page is created as a child of a service and named in a price row of the Ukrainian copy, and the Russian row follows with the page's Russian copy.
- A price row copied into Russian names the Russian copy of its price page, or none.
- Through the connector a price page stands under a service that is not a price page itself, and its Russian copy under that service's Russian copy.
- Through the connector a row named with a page that has no Russian copy leaves its Russian row naming none.
- Through the connector records are read, never changed, and site settings, users and city terms are not touched.

### Page copies
- A saved change of content, settings, menus or translations is on the site for the next visitor.
- What depends on the request — search results, suggestions, forms, the admin, the connector — is never answered from a copy.
- Only a visitor who is not signed in gets a copy of a page.
- A copy is kept only of a page that was found and shown, never of a redirect or of a page that was not found.
- An address that differs only by advertising marks is the same page with the same copy, and an address with any other addition has none.
- Each city site and each language has its own copies.
- A form submission changes no public page and drops no copy.
- A change of a draft drops no copy; publishing or unpublishing it does.
- A copy made by an older version of the site's code is never shown.
- A copy older than its lifetime is made anew.
- A copy that cannot be kept or read never fails the page.
- The list of price rows the search reads is made anew after any change, and the search finds and orders with it exactly as without it.

### Search engines
- A link to the home page ends with a slash, in every language.
- The sitemap lists only pages that are open to search engines and answer 200.
- A page has one breadcrumb trail in its structured data, and it is the trail the visitor sees on the page.
- A home page describes the clinic by its brand name, with a logo and a photo, in both languages.
- A city with several clinic addresses describes each as a branch named by its address, with the clinic itself at the first of them, and a city with one address describes the clinic by that address.
- A clinic address in structured data has its street, city, postal code and country, its phones and its opening hours, and what staff left empty is absent.
- A phone in structured data is a plus followed by digits only.
- Opening hours in structured data are days of the week with an opening and a closing time, and a round-the-clock address opens at 00:00 and closes at 23:59.
- A staff member's page describes the person from the fields of their card alone, and an empty field is left out.
- A staff member has one identifier in structured data, the same on their page and in every article that names them as author.
- An article's author is the user who published it, a staff member or a name typed for the article, and with none chosen, or a choice that names nobody, it is the user who published it.
- An article shows its publication date, and its update date only when the update falls on another day.
- An article's author links to a card only when the author is a staff member whose card is published.
- The dates and the author in an article's structured data are the dates and the author the article shows.
- An article's structured data names the clinic as its publisher.
- The price variable gives, on a price page, the price the page shows together with its words, and nothing on a price page without a price or on any other page.

### Reviews
- A city site shows only the reviews of its own city's clinic addresses.
- A review shows its author's name, rating, date, the text in the language it was written in, and the clinic's reply when there is one.
- Each clinic address shows its own rating and number of reviews.
- An address not connected to its Google profile shows the rating, the number and the reviews staff entered for it.
- An address connected to its Google profile shows the rating, the number and the reviews Google gives, and none of the entered ones.
- The reviews of a connected address are renewed without staff's work, and a review left in Google is on the site within a day.
- A renewal that fails leaves the reviews the site shows.
- The reviews page carries the reviews' text in the page itself and is open to search engines in both languages.
- Each page of a long list of reviews has an address of its own.

## Roles
| Role | Can do |
|---|---|
| Visitor (pet owner) | browse services and prices, the team and vacancies of a city; search prices and staff members and leave a request from a found price; read the reviews of a city's clinic addresses; submit the contact, franchise, vacancy and blood-donor forms; switch language and city |
| Editor / administrator (clinic staff) | build pages from blocks; edit services and prices, team, vacancies, contacts and translations; add price pages and name them in price rows; keep the synonym dictionary, the quick links and the popular services; choose an article's author; keep each address's postal code, opening hours, entered reviews and Google profile; connect the site to the clinic's Google profiles |
| Customer support specialist | see and process conversations, applications and questionnaires, and nothing else in the admin |
| Staff in the Telegram group | receive a message for every new record in the group topic the site is configured with |
| Developer (Syndicode) | code, deploys, the translation commands |
| Connector user (owner — administrator, content manager — editor, developer — administrator) | manage content from Claude as their own site user; administrators also move posts to the trash |
| Dovira Bridge (Dovira Pro) | read conversations and mark them processed or new, as a user with the support capabilities |
| Owner in Telegram (report recipient) | receive the daily report of each city site |
