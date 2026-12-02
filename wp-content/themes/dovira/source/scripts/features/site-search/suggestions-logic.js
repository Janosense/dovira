// Feature site-search: every decision of the suggestions under the header
// search, with no DOM access, so Vitest covers it
// (docs/features/site-search/FEATURE.md). What matches is decided by the route;
// the DOM glue in suggestions.js only reads the page and shows what these return.

// The letters a typed letter also stands for (Normalizer::SAME_LETTER).
const SAME_LETTER = {ґ: 'г', ё: 'е'};
const WORD = /[\p{L}\p{N}]+/gu;

// The kinds of the recorder (ResultLink.php).
const KINDS = {price_pages: 'price_page', prices: 'price', services: 'service'};
const CAPTIONS = {price_pages: 'pricePages', prices: 'prices', services: 'services'};

// What is typed, the answer of the route to exactly that text, the marked item
// (-1 is none), and the last text that has been recorded or is recorded elsewhere.
const initial = {text: '', answer: null, marked: -1, isOpen: false, done: null};

const fold = (text) => text.toLowerCase().replace(/[ґё]/g, (letter) => SAME_LETTER[letter]);

// Letters and digits are counted, as the route counts them.
const isAskedFor = (text, shortest) => [...text.replace(/[^\p{L}\p{N}]/gu, '')].length >= shortest;

// The answer belonged to the former text.
const typed = (state, text) => (text === state.text ? state : {...initial, done: state.done, text});

// An answer for a text that is no longer in the field is dropped.
const answered = (state, text, answer) => (
  text === state.text ? {...state, answer, marked: -1, isOpen: true} : state
);

const closed = (state) => ({...state, marked: -1, isOpen: false});

// A query that was not searched has no address of results, and shows nothing.
const viewOf = ({answer, isOpen}) => {
  if (!isOpen || !answer || !answer.results) {
    return 'closed';
  }

  return answer.groups.length > 0 ? 'list' : 'nothing';
};

const suggestionsOf = ({answer}) => (answer ? answer.groups.flatMap((group) => group.items) : []);

// What the keys move through: the items, then «Всі результати».
const addressesOf = (state) => [...suggestionsOf(state).map((item) => item.url), state.answer.results];

// Past the last item and before the first one nothing is marked.
const moved = (state, step) => {
  if (viewOf(state) !== 'list') {
    return state;
  }

  const places = addressesOf(state).length + 1;

  return {...state, marked: ((state.marked + 1 + step + places) % places) - 1};
};

// The place Enter opens; null leaves Enter to the form, which goes to the results page.
const openedByEnter = (state) => (viewOf(state) === 'list' && state.marked >= 0 ? state.marked : null);

// The search a chosen item is recorded as; «Всі результати» is recorded by the page it opens.
const recordOf = (state, place) => {
  const count = suggestionsOf(state).length;

  return place < count ? {query: state.text, results: count} : null;
};

// What a chosen item is recorded as; null for «Всі результати».
const resultOf = ({answer}, place) => {
  const results = answer ? answer.groups.flatMap(({name, items}) => (
    items.map(({post, row}) => ({kind: KINDS[name], post, row}))
  )) : [];

  return results[place] || null;
};

// The text needs no other record: an item was chosen, or the form goes to the results page.
const finished = (state) => ({...state, done: state.text.trim()});

// The search a left field is recorded as: its suggestions were shown and none was chosen.
const leftRecordOf = (state) => {
  const count = suggestionsOf(state).length;

  return count > 0 && state.text.trim() !== state.done ? {query: state.text, results: count} : null;
};

// The title in parts: a typed word is marked where a word of the title begins with it.
const partsOf = (title, query) => {
  const words = [...fold(query).matchAll(WORD)].map(([word]) => word).sort((a, b) => b.length - a.length);
  const parts = [];
  let done = 0;

  [...fold(title).matchAll(WORD)].forEach((match) => {
    const word = words.find((typedWord) => match[0].startsWith(typedWord));

    if (!word) {
      return;
    }

    parts.push({text: title.slice(done, match.index), isMarked: false});
    done = match.index + word.length;
    parts.push({text: title.slice(match.index, done), isMarked: true});
  });

  parts.push({text: title.slice(done), isMarked: false});

  return parts.filter((part) => part.text !== '');
};

const priceOf = (item, texts) => {
  if (item.price === null) {
    return {amount: texts.byPhone, currency: ''};
  }

  return {amount: item.is_from ? `${texts.from} ${item.price}` : String(item.price), currency: texts.currency};
};

// The languages of the site count in three forms: one, few, many.
const countOf = (count, lang, texts) => {
  if (count === 0) {
    return '';
  }

  const form = {one: texts.countOne, few: texts.countFew}[new Intl.PluralRules(lang).select(count)];

  return (form || texts.countMany).replace('%d', count);
};

// The groups as they are shown, each item with its place among the addresses.
const groupsOf = (state, lang, texts) => {
  let place = 0;

  return state.answer.groups.map(({name, items}) => ({
    caption: texts[CAPTIONS[name]],
    items: items.map((item) => ({
      place: place++,
      url: item.url,
      parts: partsOf(item.title, state.text),
      note: name === 'services' ? countOf(item.count, lang, texts) : item.service,
      price: name === 'services' ? null : priceOf(item, texts),
    })),
  }));
};

export {
  initial,
  isAskedFor,
  typed,
  answered,
  closed,
  viewOf,
  addressesOf,
  moved,
  openedByEnter,
  recordOf,
  resultOf,
  finished,
  leftRecordOf,
  partsOf,
  groupsOf,
};
