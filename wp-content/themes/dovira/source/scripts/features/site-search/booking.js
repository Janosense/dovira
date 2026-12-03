// Feature site-search: the DOM glue around booking-logic.js. The dialog and the
// buttons are printed by BookingDialog and BookingButton; a page without them
// has nothing to do here.
import {rowOf, opened, sent, shown} from '@scripts/features/site-search/booking-logic';
import {isOutside} from '@scripts/features/city-popup/logic';

const initBooking = () => {
  const dialog = document.querySelector('dialog[data-booking-dialog]');

  if (!dialog) {
    return;
  }

  const form = dialog.querySelector('form');
  let state = null;

  const render = () => {
    const {view, title, price, hasRow, hasPrice, inputs} = shown(state);

    dialog.querySelectorAll('[data-booking-view]').forEach((element) => {
      element.hidden = element.dataset.bookingView !== view;
    });
    dialog.querySelectorAll('.booking__row').forEach((element) => {
      element.hidden = !hasRow;
    });
    dialog.querySelectorAll('[data-booking-price]').forEach((element) => {
      element.hidden = !hasPrice;
    });
    dialog.querySelectorAll('[data-booking-row]').forEach((element) => {
      element.textContent = element.dataset.bookingRow === 'price' ? price : title;
    });
    Object.entries(inputs).forEach(([name, value]) => {
      dialog.querySelectorAll(`input[name="${name}"]`).forEach((input) => {
        input.value = value;
      });
    });
  };

  document.addEventListener('click', (event) => {
    const button = event.target instanceof Element ? event.target.closest('[data-booking]') : null;

    if (!button) {
      return;
    }

    // The message of a form already sent is Contact Form 7's own, and so is clearing it.
    if (state && state.view === 'sent' && form && window.wpcf7 && window.wpcf7.reset) {
      window.wpcf7.reset(form);
    }

    state = opened(rowOf(button.dataset));
    render();
    dialog.showModal();
  });

  // Contact Form 7's event for a form that was accepted and sent; it bubbles.
  dialog.addEventListener('wpcf7mailsent', () => {
    state = sent(state);
    render();
  });

  dialog.querySelectorAll('[data-booking-close]').forEach((button) => {
    button.addEventListener('click', () => dialog.close());
  });

  dialog.addEventListener('click', (event) => {
    if (event.target === dialog && isOutside(dialog.getBoundingClientRect(), event.clientX, event.clientY)) {
      dialog.close();
    }
  });
};

export {initBooking};
