// Feature search-stats: what a left filter field and an opened result record,
// with no DOM access, so Vitest covers it (docs/features/search-stats/FEATURE.md).

// The two filters start filtering at three letters or digits, and so does recording.
const MIN_LETTERS = 3;

const letters = (text) => [...text.replace(/[^\p{L}\p{N}]/gu, '')].length;

// The text goes as typed; only what is compared is trimmed. The text a field
// recorded last in this page view is not recorded again.
const left = (lastSent, value, results) => {
  const text = value.trim();

  if (letters(text) < MIN_LETTERS || text === lastSent) {
    return {lastSent, record: null};
  }

  return {lastSent: text, record: {query: value, results}};
};

// The text a filter filters by, null while it is too short to filter.
const filteringText = (value) => (letters(value) < MIN_LETTERS ? null : value);

// A found item from its data attributes (ResultLink.php); only a price has a row.
const resultOf = ({resultKind, resultPost, resultRow}) => ({
  kind: resultKind,
  post: Number(resultPost),
  row: resultRow === undefined ? undefined : Number(resultRow),
});

export {left, filteringText, resultOf};
