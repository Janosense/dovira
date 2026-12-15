import { describe, expect, it } from 'vitest'
import { arrival, fragmentOf } from '@scripts/features/site-search/price-row-logic.js'

const PAGE = 'https://dovira.vet/services/x/'

const row = (id, change = {}) => ({ id, isFilteredOut: false, ...change })

describe('a price list opened at an address', () => {
  it('opens and marks nothing without a row\'s address', () => {
    const rows = [row('price-kharkiv-1')]

    expect(arrival('', rows)).toBeNull()
    expect(arrival('contacts', rows)).toBeNull()
    expect(arrival('price-kyiv-1', rows)).toBeNull()
  })

  it('shows the row, clearing the filter only when it hides the row', () => {
    const rows = [row('price-kharkiv-1'), row('price-kharkiv-2', { isFilteredOut: true })]

    expect(arrival('price-kharkiv-1', rows)).toEqual({ id: 'price-kharkiv-1', clearsFilter: false })
    expect(arrival('price-kharkiv-2', rows)).toEqual({ id: 'price-kharkiv-2', clearsFilter: true })
  })

  it('is followed by a link only within the page open now', () => {
    expect(fragmentOf(`${PAGE}#price-kharkiv-1`, `${PAGE}#price-kharkiv-2`)).toBe('price-kharkiv-1')
    expect(fragmentOf('https://dovira.vet/services/y/#price-kharkiv-1', PAGE)).toBe('')
    expect(fragmentOf(PAGE, PAGE)).toBe('')
  })
})
