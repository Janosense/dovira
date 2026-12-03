import { describe, expect, it } from 'vitest'
import { answered, initial, isAskedFor, isOpen, shownRows, typed } from '@scripts/features/site-search/elsewhere-logic.js'

const HERE = ['вакцинація|вакцинация', 'стерилізація кішки']
const TEXTS = { currency: 'грн', noPrice: 'Дізнатись ціну', phone: '068' }

const answer = (...items) => ({ groups: items.length > 0 ? [{ name: 'prices', items }] : [], results: '/?s=x' })

const CHIP = { title: 'Чіпування', service: 'Приймальне відділення', price: 600, url: '/services/x/#price-kharkiv-1', post: 18, row: 1 }

describe('what the other services have', () => {
  it('is not asked for while the filter keeps a row here or looks for nothing', () => {
    for (const text of ['', 'чі', 'Вакцинація', 'кішк', 'ВАКЦИНАЦИЯ ']) {
      expect(isAskedFor(typed(initial, text), HERE)).toBe(false)
    }

    expect(isAskedFor(typed(initial, 'чіпування'), HERE)).toBe(true)
  })

  it('is listed for exactly what the filter looks for', () => {
    const state = answered(typed(initial, 'Чіпування'), 'чіпування', answer(CHIP))

    expect(isOpen(state)).toBe(true)
    expect(typed(state, 'чіпування ')).toBe(state)
    expect(isOpen(answered(typed(state, 'щеплення'), 'чіпування', answer(CHIP)))).toBe(false)
  })

  it('is no longer listed once the filter finds a row here or is cleared', () => {
    const state = answered(typed(initial, 'чіпування'), 'чіпування', answer(CHIP))

    for (const text of ['вакцинація', '']) {
      expect(isOpen(typed(state, text))).toBe(false)
      expect(isOpen(answered(typed(state, text), 'чіпування', answer(CHIP)))).toBe(false)
    }
  })

  it('shows nothing when the other services have nothing either', () => {
    expect(isOpen(answered(typed(initial, 'паспорт'), 'паспорт', answer()))).toBe(false)
  })

  it('names the row each item is', () => {
    const [row] = shownRows(answered(typed(initial, 'чіпування'), 'чіпування', answer(CHIP)), TEXTS)

    expect(row).toMatchObject({ url: '/services/x/#price-kharkiv-1', post: 18, row: 1 })
  })

  it('carries the city\'s phone instead of a missing price', () => {
    const state = answered(typed(initial, 'чіпування'), 'чіпування', answer(CHIP, { ...CHIP, price: null }))

    expect(shownRows(state, TEXTS).map(({ amount, currency, noPrice, phone }) => [amount, currency, noPrice, phone])).toEqual([
      ['600', 'грн', '', ''],
      ['', '', 'Дізнатись ціну: ', '068'],
    ])
  })
})
