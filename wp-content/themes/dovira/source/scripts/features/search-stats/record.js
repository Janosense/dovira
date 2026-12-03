// Feature search-stats: sends each search, and each click on what it found, to
// the route that records it
// (docs/features/search-stats/FEATURE.md). The text goes as typed; the server
// normalizes and validates it.
import {left, resultOf, filteringText} from '@scripts/features/search-stats/record-logic';

const SEARCHES = '/wp-json/dovira/v1/search-stats/record';
const CLICKS = '/wp-json/dovira/v1/search-stats/click';

// JSON.stringify drops undefined keys: the site search sends no `context_id`,
// and only a price a `row`. Nothing reads the answer, and a failure is silent —
// recording never disturbs the page.
const post = (endpoint, data) => {
  const body = JSON.stringify(data);
  let sent = false;

  try {
    sent = navigator.sendBeacon(endpoint, new Blob([body], {type: 'application/json'}));
  } catch (error) {
    sent = false;
  }

  if (!sent) {
    fetch(endpoint, {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body,
      keepalive: true,
    }).catch(() => {});
  }
};

const recordSearch = (level, query, contextId, results) => {
  post(SEARCHES, {level, query, context_id: contextId, results});
};

// What was opened: its kind, its post and, for a price, its row.
const recordClick = (level, query, result) => {
  post(CLICKS, {level, query, kind: result.kind, post_id: result.post, row: result.row});
};

// Records each followed link of a found item inside the element. `queryOf`
// gives the text that led to it, or null when nothing is searched there.
const recordClicks = (element, level, queryOf) => {
  element.addEventListener('click', (event) => {
    const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
    const item = link ? link.closest('[data-result-kind]') : null;
    const query = item && element.contains(item) ? queryOf() : null;

    if (query !== null) {
      recordClick(level, query, resultOf(item.dataset));
    }
  });
};

// The same inside the list a filter narrows.
const recordFilterClicks = (element, level, input) => {
  recordClicks(element, level, () => filteringText(input.value));
};

// The header search: search.php prints the query and how many results it lists
// on the results section; sent once per results page, never for an empty query,
// and then what is opened there.
const recordSiteSearch = () => {
  const section = document.querySelector('[data-search-stats-query]');

  if (section && section.dataset.searchStatsQuery.trim() !== '') {
    const query = section.dataset.searchStatsQuery;

    recordSearch('site', query, undefined, Number(section.dataset.searchStatsResults));
    recordClicks(section, 'site', () => query);
  }
};

// Calls back when the page is hidden: closed, left for another one, or behind
// another tab. Both events are needed; a caller may hear of it twice.
const onHidden = (callback) => {
  document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'hidden') {
      callback();
    }
  });
  window.addEventListener('pagehide', callback);
};

// A filter's search: sent when the field is left, or the page is hidden while
// the visitor is still in it, with how many items the filter left; never while
// they type. Its own listeners leave the filter's handlers untouched.
const debouncedRecorder = (input, level, contextId, countLeft) => {
  let lastSent = null;

  const send = () => {
    const next = left(lastSent, input.value, countLeft());

    lastSent = next.lastSent;

    if (next.record) {
      recordSearch(level, next.record.query, contextId, next.record.results);
    }
  };

  input.addEventListener('blur', send);
  onHidden(() => {
    if (document.activeElement === input) {
      send();
    }
  });
};

export {recordSearch, recordClick, recordSiteSearch, recordFilterClicks, onHidden, debouncedRecorder}
