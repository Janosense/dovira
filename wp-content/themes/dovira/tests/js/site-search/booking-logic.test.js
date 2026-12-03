import { describe, expect, it } from 'vitest'
import { rowOf, opened, sent, shown } from '@scripts/features/site-search/booking-logic.js'

const CAT = { bookingTitle: 'Стерилізація кішки', bookingService: 'Ендоскопія', bookingPrice: '4000' }
const DOG = { bookingTitle: 'Стерилізація суки', bookingService: 'Репродуктологія', bookingPrice: '' }

const CAT_SHOWN = {
  view: 'form',
  title: 'Стерилізація кішки',
  price: '4000',
  hasRow: true,
  hasPrice: true,
  inputs: { 'price-row': 'Стерилізація кішки', 'price-row-service': 'Ендоскопія' },
}

describe('the booking dialog', () => {
  it('shows and sends the row the button carries', () => {
    expect(shown(opened(rowOf(CAT)))).toEqual(CAT_SHOWN)
  })

  it('opened for another row, replaces the first', () => {
    opened(rowOf(CAT))

    expect(shown(opened(rowOf(DOG)))).toEqual({
      view: 'form',
      title: 'Стерилізація суки',
      price: '',
      hasRow: true,
      hasPrice: false,
      inputs: { 'price-row': 'Стерилізація суки', 'price-row-service': 'Репродуктологія' },
    })
  })

  it('opened without a row, hides the row and sends an empty one', () => {
    opened(rowOf(CAT))

    expect(shown(opened(rowOf({ booking: '' })))).toMatchObject({
      view: 'form',
      hasRow: false,
      inputs: { 'price-row': '', 'price-row-service': '' },
    })
  })

  it('a sent form shows the thanks with its row, and opening again shows the form', () => {
    const thanks = sent(opened(rowOf(CAT)))

    expect(shown(thanks)).toEqual({ ...CAT_SHOWN, view: 'sent' })
    expect(shown(opened(rowOf(CAT))).view).toBe('form')
  })
})
