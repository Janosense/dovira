// Feature site-search: every decision of the booking dialog, with no DOM
// access, so Vitest covers it (docs/features/site-search/FEATURE.md). The DOM
// glue in booking.js only reads the page and shows what these return.

// The row a «Записатись» button carries (BookingButton prints the attributes); a
// button that is for no row gives an empty one.
const rowOf = (dataset) => ({
  title: dataset.bookingTitle || '',
  service: dataset.bookingService || '',
  price: dataset.bookingPrice || '',
});

// The dialog is opened for a row: always the form, whatever was there before.
const opened = (row) => ({view: 'form', row});

// The form was sent: the thanks, with the row it was sent for.
const sent = (state) => ({...state, view: 'sent'});

// What the dialog shows, and the values of the form's hidden inputs by name (BookingRow reads them).
const shown = ({view, row}) => ({
  view,
  title: row.title,
  price: row.price,
  hasRow: row.title !== '',
  hasPrice: row.price !== '',
  inputs: {
    'price-row': row.title,
    'price-row-service': row.service,
  },
});

export {rowOf, opened, sent, shown};
