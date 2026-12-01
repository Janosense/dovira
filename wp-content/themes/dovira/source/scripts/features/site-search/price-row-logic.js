// Feature site-search: what a page does when it is opened at the address of a
// price row. Pure; price-row.js is the DOM glue around it.

const withoutFragment = (url) => `${url.origin}${url.pathname}${url.search}`;

// The part after `#` of a link that leads within the page open now, '' of any other.
const fragmentOf = (href, current) => {
  try {
    const url = new URL(href, current);

    return withoutFragment(url) === withoutFragment(new URL(current)) ? url.hash.slice(1) : '';
  } catch (error) {
    return '';
  }
};

// `rows` are the addressed rows of the price list: {id, tab, isFilteredOut}.
// Null: the address is no row's, and the page stays as it is.
const arrival = (fragment, rows, activeTab) => {
  const row = fragment ? rows.find(({id}) => id === fragment) : undefined;

  if (!row) {
    return null;
  }

  return {
    id: row.id,
    opensTab: row.tab === activeTab ? null : row.tab,
    clearsFilter: row.isFilteredOut,
  };
};

export {fragmentOf, arrival};
