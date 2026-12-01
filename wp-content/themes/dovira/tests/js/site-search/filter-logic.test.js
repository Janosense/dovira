import { readFileSync } from 'node:fs'
import { describe, expect, it } from 'vitest'
import { filterOf, isKept, words } from '@scripts/features/site-search/filter-logic.js'

// The texts the server's normalization answers too (tests/Unit/SiteSearch/NormalizerTest.php).
const TEXTS = JSON.parse(readFileSync(new URL('../../fixtures/site-search/normalization.json', import.meta.url), 'utf8'))

const ROW = 'вакцинація rabies|вакцинация rabies|примята доза|прививки|щеплення'

describe('a filter', () => {
  it.each(Object.entries(TEXTS))('normalizes a text as the server does: %s', (name, [text, expected]) => {
    expect(words(text)).toEqual(expected)
  })

  it('keeps every row while fewer than three letters or digits are typed', () => {
    for (const typed of ['', 'ва', '«ва»!', 'в - а']) {
      expect(filterOf(typed)).toBeNull()
      expect(isKept(ROW, filterOf(typed))).toBe(true)
    }
  })

  it('keeps the rows whose search text holds what is typed, and hides the others', () => {
    for (const typed of ['Вакцинація «Rabies» ', 'ВАКЦИНАЦИЯ', 'прививк', "прим'ята", 'цинац']) {
      expect(isKept(ROW, filterOf(typed))).toBe(true)
    }

    for (const typed of ['чіпування', 'rabies вакцинація', 'доза прививки', 'вакценація']) {
      expect(isKept(ROW, filterOf(typed))).toBe(false)
    }
  })
})
