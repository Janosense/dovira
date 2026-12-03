// Tests for source/scripts/features/search-stats/record-logic.js.
import {describe, expect, it} from 'vitest';
import {filteringText, left, resultOf} from '@scripts/features/search-stats/record-logic';

describe('a left field', () => {
  it('records its text as typed and what the filter left', () => {
    expect(left(null, ' Стерилізація ', 4)).toEqual({
      lastSent: 'Стерилізація',
      record: {query: ' Стерилізація ', results: 4},
    });
    expect(left(null, 'кіт', 0).record).toEqual({query: 'кіт', results: 0});
  });

  it('records the same text once, and another one again', () => {
    expect(left('кіт', 'кіт ', 4)).toEqual({lastSent: 'кіт', record: null});
    expect(left('кіт', 'кішка', 2).record).toEqual({query: 'кішка', results: 2});
    expect(left('кішка', 'кіт', 4).record).toEqual({query: 'кіт', results: 4});
  });

  it('records nothing under three letters or digits', () => {
    ['', '   ', 'кі', 'к – і', "'к'і'"].forEach((value) => {
      expect(left('кіт', value, 9)).toEqual({lastSent: 'кіт', record: null});
    });
    expect(left(null, 'к 12', 9).record).not.toBeNull();
  });
});

describe('an opened result', () => {
  it('is known by its attributes, a price with its row', () => {
    expect(resultOf({resultKind: 'service', resultPost: '60'})).toEqual({kind: 'service', post: 60, row: undefined});
    expect(resultOf({resultKind: 'price', resultPost: '60', resultRow: '4'})).toEqual({kind: 'price', post: 60, row: 4});
  });

  it('belongs to a filter only while it filters', () => {
    expect(filteringText('кіт ')).toBe('кіт ');
    ['', 'кі', ' к-і '].forEach((value) => expect(filteringText(value)).toBe(null));
  });
});
