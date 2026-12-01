import { describe, expect, it } from 'vitest'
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
  partsOf,
  groupsOf,
} from '@scripts/features/site-search/suggestions-logic.js'

const TEXTS = {
  pricePages: 'Сторінки послуг',
  prices: 'Ціни',
  services: 'Послуги',
  from: 'від',
  currency: 'грн',
  byPhone: 'за телефоном',
  countOne: '%d ціна за запитом',
  countFew: '%d ціни за запитом',
  countMany: '%d цін за запитом',
}

const ANSWER = {
  groups: [
    { name: 'price_pages', items: [
      { title: 'Стерилізація кішки', service: 'Репродуктологія', price: 4000, is_from: true, url: '/page/', post: 500 },
      { title: 'Стерилізація собаки', service: 'Репродуктологія', price: null, is_from: false, url: '/other/', post: 501 },
    ] },
    { name: 'prices', items: [
      { title: 'Стерилізація лапароскопічно', service: 'Ендоскопія', price: 3500, url: '/endo/#price-1', post: 60, row: 1 },
      { title: 'Стерилізація суки', service: 'Ендоскопія', price: null, url: '/endo/#price-2', post: 60, row: 2 },
    ] },
    { name: 'services', items: [
      { title: 'Ендоскопія', count: 6, url: '/endo/#price-1', post: 60 },
      { title: 'Стерилізація', count: 0, url: '/ster/', post: 70 },
    ] },
  ],
  results: '/?s=стери',
}
const NOTHING = { groups: [], results: '/?s=паспорт' }
const NOT_SEARCHED = { groups: [], results: null }

const shownFor = (text, answer = ANSWER) => answered(typed(initial, text), text, answer)

describe('what is asked for and shown', () => {
  it('asks only for a text of enough letters and digits', () => {
    expect(isAskedFor('ст', 3)).toBe(false)
    expect(isAskedFor('с. т ', 3)).toBe(false)
    expect(isAskedFor('сте', 3)).toBe(true)
  })

  it('never shows an answer for an older text', () => {
    const state = typed(shownFor('стер'), 'стери')

    expect(viewOf(state)).toBe('closed')
    expect(viewOf(answered(state, 'стер', ANSWER))).toBe('closed')
    expect(viewOf(answered(state, 'стери', ANSWER))).toBe('list')
  })

  it('opens nothing for a query that was not searched, and «nothing found» for one without groups', () => {
    expect(viewOf(shownFor('на до', NOT_SEARCHED))).toBe('closed')
    expect(viewOf(shownFor('паспорт', NOTHING))).toBe('nothing')
  })

  it('closes on Escape and opens again with the next answer', () => {
    const state = closed(moved(shownFor('стери'), 1))

    expect(viewOf(state)).toBe('closed')
    expect(openedByEnter(state)).toBe(null)
    expect(viewOf(answered(typed(state, 'стерил'), 'стерил', ANSWER))).toBe('list')
  })
})

describe('the keys', () => {
  it('move through the items and «Всі результати», with nothing marked between the ends', () => {
    const state = shownFor('стери')
    const places = addressesOf(state)

    expect(places).toEqual(['/page/', '/other/', '/endo/#price-1', '/endo/#price-2', '/endo/#price-1', '/ster/', '/?s=стери'])
    expect(moved(state, 1).marked).toBe(0)
    expect(moved(state, -1).marked).toBe(places.length - 1)
    expect(moved(moved(state, -1), 1).marked).toBe(-1)
    expect(moved(moved(state, 1), -1).marked).toBe(-1)
    expect(moved(shownFor('паспорт', NOTHING), 1).marked).toBe(-1)
  })

  it('Enter opens the marked item, and with nothing marked is left to the form', () => {
    const state = shownFor('стери')

    expect(openedByEnter(state)).toBe(null)
    expect(openedByEnter(moved(moved(state, 1), 1))).toBe(1)
  })

  it('a chosen item is recorded with the number of items shown, «Всі результати» is not', () => {
    const state = shownFor(' Стери')

    expect(recordOf(state, 2)).toEqual({ query: ' Стери', results: 6 })
    expect(recordOf(state, 6)).toBe(null)
  })
})

describe('a chosen item', () => {
  it('is recorded as what it is, a price with its row, and «Всі результати» as nothing', () => {
    const state = shownFor('стери')

    expect(resultOf(state, 0)).toEqual({ kind: 'price_page', post: 500 })
    expect(resultOf(state, 3)).toEqual({ kind: 'price', post: 60, row: 2 })
    expect(resultOf(state, 5)).toEqual({ kind: 'service', post: 70 })
    expect(resultOf(state, 6)).toBe(null)
  })
})

describe('a field left without a choice', () => {
  it('is recorded with the number of suggestions shown, also after the list was closed', () => {
    expect(leftRecordOf(shownFor(' Стери'))).toEqual({ query: ' Стери', results: 6 })
    expect(leftRecordOf(closed(shownFor('стери')))).toEqual({ query: 'стери', results: 6 })
  })

  it('is not recorded when no suggestion was shown', () => {
    expect(leftRecordOf(initial)).toBe(null)
    expect(leftRecordOf(typed(initial, 'стери'))).toBe(null)
    expect(leftRecordOf(typed(shownFor('стер'), 'стери'))).toBe(null)
    expect(leftRecordOf(shownFor('паспорт', NOTHING))).toBe(null)
    expect(leftRecordOf(shownFor('ст', NOT_SEARCHED))).toBe(null)
  })

  it('is recorded once for a text, and not after a choice or a sent form', () => {
    const state = finished(shownFor('стери'))

    expect(leftRecordOf(state)).toBe(null)
    expect(leftRecordOf(answered(typed(state, 'стери '), 'стери ', ANSWER))).toBe(null)
    expect(leftRecordOf(answered(typed(state, 'узд'), 'узд', ANSWER))).toEqual({ query: 'узд', results: 6 })
  })
})

describe('what an item shows', () => {
  it('keeps the order of the answer', () => {
    const groups = groupsOf(shownFor('стери'), 'uk', TEXTS)

    expect(groups.map((group) => group.caption)).toEqual(['Сторінки послуг', 'Ціни', 'Послуги'])
    expect(groups.flatMap((group) => group.items.map((item) => item.place))).toEqual([0, 1, 2, 3, 4, 5])
    expect(groups[2].items[0]).toMatchObject({ url: '/endo/#price-1', note: '6 цін за запитом', price: null })
    expect(groups[2].items[1].note).toBe('')
  })

  it('shows «від» for a lowest price and «за телефоном» without one', () => {
    const [pages, prices] = groupsOf(shownFor('стери'), 'uk', TEXTS)

    expect(pages.items.map((item) => item.price)).toEqual([
      { amount: 'від 4000', currency: 'грн' },
      { amount: 'за телефоном', currency: '' },
    ])
    expect(prices.items.map((item) => item.price)).toEqual([
      { amount: '3500', currency: 'грн' },
      { amount: 'за телефоном', currency: '' },
    ])
  })

  it('gives the number of prices the form of its language', () => {
    const noteOf = (count, lang) => groupsOf(
      shownFor('стери', { groups: [{ name: 'services', items: [{ title: 'А', count, url: '/' }] }], results: '/' }), lang, TEXTS,
    )[0].items[0].note

    expect([1, 3, 11, 21].map((count) => noteOf(count, 'uk'))).toEqual([
      '1 ціна за запитом', '3 ціни за запитом', '11 цін за запитом', '21 ціна за запитом',
    ])
    expect(noteOf(2, 'ru')).toBe('2 ціни за запитом')
  })

  it('marks a typed word where a word of the title begins with it, whatever the letter case', () => {
    expect(partsOf('Стерилізація кішки', 'КІШ стери')).toEqual([
      { text: 'Стери', isMarked: true },
      { text: 'лізація ', isMarked: false },
      { text: 'кіш', isMarked: true },
      { text: 'ки', isMarked: false },
    ])
    expect(partsOf('Ґрунт', 'грунт')).toEqual([{ text: 'Ґрунт', isMarked: true }])
    expect(partsOf('Дестерилізація', 'стери')).toEqual([{ text: 'Дестерилізація', isMarked: false }])
  })
})
