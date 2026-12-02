// Feature site-search: what a service's price list shows from the other
// services when its filter finds nothing. Pure; elsewhere.js is the DOM glue.
import {filterOf, isKept} from '@scripts/features/site-search/filter-logic';

// What the filter looks for (null is nothing) and the rows found elsewhere for exactly that.
const initial = {filter: null, rows: []};

const typed = (state, text) => {
  const filter = filterOf(text);

  return filter === state.filter ? state : {filter, rows: []};
};

// The route is asked only while no row of the service itself is kept.
const isAskedFor = ({filter}, searchTexts) => (
  filter !== null && !searchTexts.some((searchText) => isKept(searchText, filter))
);

// An answer for what the filter no longer looks for is dropped.
const answered = (state, filter, answer) => (
  filter === state.filter ? {...state, rows: answer.groups.flatMap((group) => group.items)} : state
);

const isOpen = ({rows}) => rows.length > 0;

// A row as it is shown: without a price it carries the city's phone.
const shownRows = ({rows}, texts) => rows.map(({title, service, url, price, post, row}) => ({
  title,
  service,
  url,
  post,
  row,
  amount: price === null ? '' : String(price),
  currency: price === null ? '' : texts.currency,
  noPrice: price === null ? `${texts.noPrice}: ` : '',
  phone: price === null ? texts.phone : '',
}));

// The typed text stands in the sentence as it was typed.
const sentence = (text, query) => text.split('%s').join(query.trim());

export {initial, typed, isAskedFor, answered, isOpen, shownRows, sentence};
