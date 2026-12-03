// Feature site-search: the DOM glue around elsewhere-logic.js. ElsewhereBox
// prints a closed list under a price list that has a filter; this asks the
// route when the filter leaves no row and shows what it answers.
import {
  initial,
  typed,
  isAskedFor,
  answered,
  isOpen,
  shownRows,
  sentence,
} from '@scripts/features/site-search/elsewhere-logic';

// The route is asked once the text has rested this long.
const PAUSE_MS = 250;

const element = (tag, className, text) => {
  const node = document.createElement(tag);

  node.className = className;
  node.textContent = text;

  return node;
};

const priceOf = ({amount, currency, noPrice, phone}) => {
  if (noPrice) {
    const text = element('span', 'elsewhere__no-price', noPrice);

    text.append(element('span', 'elsewhere__phone', phone));

    return text;
  }

  const price = element('span', 'elsewhere__price', `${amount} `);

  price.append(element('span', 'elsewhere__currency', currency));

  return price;
};

const initElsewhere = () => {
  const box = document.querySelector('[data-elsewhere]');
  const input = document.querySelector('#service-search-input');

  if (!box || !input) {
    return;
  }

  const {endpoint, lang, service, phone, textFound, textCurrency, textNoPrice} = box.dataset;
  const sentenceNode = box.querySelector('[data-elsewhere-text]');
  const list = box.querySelector('[data-elsewhere-list]');
  const searchTexts = [...document.querySelectorAll('.service__price-item')].map((item) => item.dataset.search);
  let state = initial;
  let timer = null;

  const show = (next) => {
    if (next === state) {
      return;
    }

    state = next;
    sentenceNode.textContent = isOpen(state) ? sentence(textFound, input.value) : '';

    list.replaceChildren(...shownRows(state, {currency: textCurrency, noPrice: textNoPrice, phone}).map((row) => {
      const item = element('li', 'elsewhere__item', '');
      const link = element('a', 'elsewhere__link', row.title);

      link.href = row.url;
      // Feature search-stats: the price list's listener records it (ResultLink.php).
      Object.assign(link.dataset, {resultKind: 'price', resultPost: row.post, resultRow: row.row});
      link.append(element('span', 'elsewhere__service', row.service));
      item.append(link, priceOf(row));

      return item;
    }));

    box.hidden = !isOpen(state);
  };

  const ask = async (filter) => {
    const url = new URL(endpoint);

    url.searchParams.set('q', filter);
    url.searchParams.set('lang', lang);
    url.searchParams.set('outside', service);

    try {
      const response = await fetch(url);

      if (response.ok) {
        show(answered(state, filter, await response.json()));
      }
    } catch (error) {
      // Without an answer the price list stays empty, as the filter left it.
    }
  };

  const update = (text) => {
    const next = typed(state, text);

    if (next === state) {
      return;
    }

    clearTimeout(timer);
    show(next);

    if (isAskedFor(state, searchTexts)) {
      timer = setTimeout(() => ask(next.filter), PAUSE_MS);
    }
  };

  input.addEventListener('input', () => update(input.value));
  // The button empties the field, whatever was in it.
  document.querySelector('#service-search-reset')?.addEventListener('click', () => update(''));
};

export {initElsewhere};
