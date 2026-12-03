// Feature site-search: what the two filters keep. Pure. The search text comes
// normalized from the server (SearchText.php), so what is typed is normalized
// the same way: Normalizer.php and this file answer one list of texts
// (tests/fixtures/site-search/normalization.json).
const APOSTROPHES = /['’‘ʼ`´′]/g;
const SAME_LETTER = {ґ: 'г', ё: 'е'};
const MIN_LETTERS = 3;

const words = (text) => text
  .toLowerCase()
  .replace(/[ґё]/g, (letter) => SAME_LETTER[letter])
  .replace(APOSTROPHES, '')
  .split(/[^\p{L}\p{N}]+/u)
  .filter(Boolean);

// What is looked for, null while too little is typed.
const filterOf = (typed) => {
  const typedWords = words(typed);

  return typedWords.join('').length < MIN_LETTERS ? null : typedWords.join(' ');
};

const isKept = (searchText, filter) => filter === null || searchText.includes(filter);

export {words, filterOf, isKept};
