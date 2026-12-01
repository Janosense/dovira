// Feature site-search: the DOM glue around price-row-logic.js. A price list
// opened at the address of a row shows that row; the mark itself is `:target`
// in price-row.css, so a page opened without an address marks nothing.
import {fragmentOf, arrival} from '@scripts/features/site-search/price-row-logic';
import {isPlainClick} from '@scripts/features/city-popup/logic';

const initPriceRow = () => {
  const lists = [...document.querySelectorAll('.service__price-list')];
  const items = [...document.querySelectorAll('.service__price-item[id]')];

  if (items.length === 0) {
    return;
  }

  const closeMobileNav = () => {
    if (document.querySelector('.mobile-nav--active')) {
      document.querySelector('.header__hamburger')?.click();
      // The keyboard of a phone stays open with the field of the closed menu.
      document.activeElement?.blur();
    }
  };

  const arrive = (fragment) => {
    const rows = items.map((item) => ({
      id: item.id,
      tab: lists.indexOf(item.parentElement),
      isFilteredOut: item.style.display === 'none',
    }));
    const activeTab = lists.findIndex((list) => list.classList.contains('service__price-list--active'));
    const found = arrival(fragment, rows, activeTab);

    if (!found) {
      return;
    }

    closeMobileNav();

    if (found.clearsFilter) {
      document.querySelector('#service-search-reset')?.click();
    }

    if (found.opensTab !== null) {
      document.querySelectorAll('.service__prices-toggle')[found.opensTab]?.click();
    }

    // The browser has scrolled by itself to a row it could see.
    if (found.clearsFilter || found.opensTab !== null) {
      document.getElementById(found.id).scrollIntoView();
    }
  };

  // Also the address already open, which changes nothing the browser tells about.
  document.addEventListener('click', (event) => {
    const link = event.target instanceof Element ? event.target.closest('a[href]') : null;

    if (link && !event.defaultPrevented && isPlainClick(event, link.target)) {
      arrive(fragmentOf(link.href, window.location.href));
    }
  });

  window.addEventListener('hashchange', () => arrive(window.location.hash.slice(1)));

  arrive(window.location.hash.slice(1));
};

export {initPriceRow};
