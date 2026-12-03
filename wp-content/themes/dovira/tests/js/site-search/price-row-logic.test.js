import { describe, expect, it } from 'vitest'
import { arrival, fragmentOf } from '@scripts/features/site-search/price-row-logic.js'

const PAGE = 'https://dovira.vet/services/x/'

const row = (id, change = {}) => ({ id, tab: 0, isFilteredOut: false, ...change })

describe('a price list opened at an address', () => {
  it('opens and marks nothing without a row\'s address', () => {
    const rows = [row('price-kharkiv-1')]

    expect(arrival('', rows, 0)).toBeNull()
    expect(arrival('contacts', rows, 0)).toBeNull()
    expect(arrival('price-kyiv-1', rows, 0)).toBeNull()
  })

  it('opens the tab of a row that is not in the active one', () => {
    const rows = [row('price-kharkiv-1'), row('price-kharkiv-2', { tab: 1 })]

    expect(arrival('price-kharkiv-2', rows, 0)).toEqual({ id: 'price-kharkiv-2', opensTab: 1, clearsFilter: false })
    expect(arrival('price-kharkiv-2', rows, 1).opensTab).toBeNull()
  })

  it('clears the filter that hides the row', () => {
    const rows = [row('price-kharkiv-1', { isFilteredOut: true })]

    expect(arrival('price-kharkiv-1', rows, 0)).toEqual({ id: 'price-kharkiv-1', opensTab: null, clearsFilter: true })
  })

  it('is followed by a link only within the page open now', () => {
    expect(fragmentOf(`${PAGE}#price-kharkiv-1`, `${PAGE}#price-kharkiv-2`)).toBe('price-kharkiv-1')
    expect(fragmentOf('https://dovira.vet/services/y/#price-kharkiv-1', PAGE)).toBe('')
    expect(fragmentOf(PAGE, PAGE)).toBe('')
  })
})
