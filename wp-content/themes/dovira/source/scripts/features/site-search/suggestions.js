// Feature site-search: the DOM glue around suggestions-logic.js. SuggestionsBox
// prints a closed list with every text under each search form of the header;
// this asks the route while the visitor types and shows what it answers.
import {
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
  groupsOf,
} from '@scripts/features/site-search/suggestions-logic';
import {recordSearch, recordClick, onHidden} from '@scripts/features/search-stats/record';

// The route is asked once the text has rested this long.
const PAUSE_MS = 250;

const element = (tag, className, text) => {
  const node = document.createElement(tag);

  node.className = className;
  node.textContent = text || '';

  return node;
};

const titleOf = (parts) => {
  const title = element('span', 'suggestions__title');

  parts.forEach(({text, isMarked}) => {
    title.append(isMarked ? element('mark', 'suggestions__mark', text) : text);
  });

  return title;
};

const textsOf = (dataset) => ({
  pricePages: dataset.textPricePages,
  prices: dataset.textPrices,
  services: dataset.textServices,
  from: dataset.textFrom,
  currency: dataset.textCurrency,
  byPhone: dataset.textByPhone,
  countOne: dataset.textCountOne,
  countFew: dataset.textCountFew,
  countMany: dataset.textCountMany,
});

const initBox = (box) => {
  const form = box.closest('.search-form');
  const input = form ? form.querySelector('input[name="s"]') : null;

  if (!input) {
    return;
  }

  const {endpoint, lang, shortest, textAll} = box.dataset;
  const texts = textsOf(box.dataset);
  const list = box.querySelector('[data-suggestions-list]');
  const nothing = box.querySelector('[data-suggestions-none]');
  let state = initial;
  let timer = null;
  let isPressedInside = false;

  // A real link, so that it opens like any other and the city question sees it.
  const linkTo = (url, place, className) => {
    const link = element('a', className);

    link.href = url;
    link.id = `${list.id}-${place}`;
    link.tabIndex = -1;
    link.setAttribute('role', 'option');
    link.dataset.place = place;

    return link;
  };

  const fill = () => {
    list.replaceChildren();

    if (viewOf(state) !== 'list') {
      return;
    }

    groupsOf(state, lang, texts).forEach(({caption, items}) => {
      const group = element('div', 'suggestions__group');

      group.setAttribute('role', 'group');
      group.setAttribute('aria-label', caption);
      group.append(element('p', 'suggestions__caption', caption));

      items.forEach(({place, url, parts, note, price}) => {
        const link = linkTo(url, place, 'suggestions__item');
        const text = element('span', 'suggestions__text');

        text.append(titleOf(parts));
        if (note) {
          text.append(element('span', 'suggestions__note', note));
        }
        link.append(text);

        if (price) {
          const amount = element('span', 'suggestions__price', price.amount);

          if (price.currency) {
            amount.append(' ', element('span', 'suggestions__currency', price.currency));
          }
          link.append(' ', amount);
        }

        group.append(link);
      });

      list.append(group);
    });

    const addresses = addressesOf(state);
    const all = linkTo(addresses[addresses.length - 1], addresses.length - 1, 'suggestions__all');
    const arrow = element('span', '', ' →');

    arrow.setAttribute('aria-hidden', 'true');
    all.append(textAll, arrow);
    list.append(all);
  };

  const mark = () => {
    list.querySelectorAll('[data-place]').forEach((link) => {
      const isMarked = Number(link.dataset.place) === state.marked;

      link.classList.toggle('is-marked', isMarked);
      link.setAttribute('aria-selected', String(isMarked));

      if (isMarked) {
        input.setAttribute('aria-activedescendant', link.id);
        link.scrollIntoView({block: 'nearest'});
      }
    });

    if (state.marked < 0) {
      input.removeAttribute('aria-activedescendant');
    }
  };

  const show = (next) => {
    // A list that is only closed keeps its links: one of them may be being followed.
    const isFilled = next.answer !== state.answer || (next.isOpen && !state.isOpen);

    state = next;

    if (isFilled) {
      fill();
    }

    const view = viewOf(state);

    box.hidden = view === 'closed';
    nothing.hidden = view !== 'nothing';
    input.setAttribute('aria-expanded', String(view === 'list'));
    mark();
  };

  const ask = async (text) => {
    const url = new URL(endpoint);

    url.searchParams.set('q', text);
    url.searchParams.set('lang', lang);

    try {
      const response = await fetch(url);

      if (response.ok) {
        show(answered(state, text, await response.json()));
      }
    } catch (error) {
      // Without an answer there is no list; the form still searches.
    }
  };

  input.setAttribute('role', 'combobox');
  input.setAttribute('aria-autocomplete', 'list');
  input.setAttribute('aria-controls', list.id);
  input.setAttribute('aria-expanded', 'false');

  input.addEventListener('input', () => {
    const text = input.value;

    clearTimeout(timer);
    show(typed(state, text));

    if (isAskedFor(text, Number(shortest))) {
      timer = setTimeout(() => ask(text), PAUSE_MS);
    }
  });

  input.addEventListener('keydown', (event) => {
    if (event.isComposing) {
      return;
    }

    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
      const next = moved(state, event.key === 'ArrowDown' ? 1 : -1);

      if (next !== state) {
        event.preventDefault();
        show(next);
      }
    }

    if (event.key === 'Enter') {
      const place = openedByEnter(state);

      if (place !== null) {
        event.preventDefault();
        list.querySelector(`[data-place="${place}"]`).click();
      }
    }
  });

  form.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && viewOf(state) !== 'closed') {
      event.preventDefault();
      clearTimeout(timer);
      show(closed(state));
    }
  });

  list.addEventListener('click', (event) => {
    const link = event.target instanceof Element ? event.target.closest('[data-place]') : null;

    if (!link) {
      return;
    }

    const place = Number(link.dataset.place);
    const record = recordOf(state, place);

    if (record) {
      recordSearch('site', record.query, undefined, record.results);
      recordClick('site', record.query, resultOf(state, place));
    }

    // The link may lead to the page that is open.
    show(closed(finished(state)));
  });

  // Feature search-stats: a text whose suggestions were shown and left without a choice.
  const leave = () => {
    const record = leftRecordOf(state);

    if (record) {
      recordSearch('site', record.query, undefined, record.results);
      state = finished(state);
    }
  };

  // Not every browser gives a pressed link the focus: the press tells that the
  // focus the field loses stays in the form.
  form.addEventListener('pointerdown', () => {
    isPressedInside = true;
  });
  ['pointerup', 'pointercancel'].forEach((name) => {
    document.addEventListener(name, () => {
      isPressedInside = false;
    });
  });

  form.addEventListener('focusout', (event) => {
    const isInside = event.relatedTarget instanceof Node && form.contains(event.relatedTarget);

    if (!isInside && !isPressedInside) {
      leave();
    }
  });

  // The results page records what is sent.
  form.addEventListener('submit', () => {
    state = finished(state);
  });

  onHidden(leave);

  document.addEventListener('click', (event) => {
    if (event.target instanceof Node && !form.contains(event.target)) {
      leave();

      if (state.isOpen) {
        show(closed(state));
      }
    }
  });
};

const initSuggestions = () => {
  document.querySelectorAll('[data-suggestions]').forEach(initBox);
};

export {initSuggestions};
