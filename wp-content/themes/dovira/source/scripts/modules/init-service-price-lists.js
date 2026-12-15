import {debouncedRecorder, recordFilterClicks} from '@scripts/features/search-stats/record';
import {filterOf, isKept} from '@scripts/features/site-search/filter-logic';

// The filter of a service's one price list.
const serviceSearch = () => {
  const input = document.querySelector('#service-search-input');
  if (input) {
    const resetButton = document.querySelector('#service-search-reset');
    const services = document.querySelectorAll('.service__price-item');

    // Feature search-stats: records what is searched here (the service) and how many rows of the list it left.
    debouncedRecorder(input, 'service', Number(input.dataset.searchStatsContext), () => {
      const filter = filterOf(input.value);

      return [...document.querySelectorAll('.service__price-list .service__price-item')]
        .filter((service) => isKept(service.dataset.search, filter)).length;
    });

    // And which of the rows left, or of those the other services have, is opened.
    document.querySelectorAll('.service__prices-holder').forEach((holder) => recordFilterClicks(holder, 'service', input));

    input.addEventListener('input', () => {

      if (input.value.length > 0) {
        resetButton.classList.add('active');
      } else {
        resetButton.classList.remove('active');
      }

      const filter = filterOf(input.value);
      const shown = document.documentElement.clientWidth >= 768 ? 'grid' : 'block';

      services.forEach((service) => {
        service.style.display = isKept(service.dataset.search, filter) ? shown : 'none';
      });
    });

    resetButton.addEventListener('click', () => {
      if (input.value === '') {
        input.focus();
      } else {
        input.value = '';
        services.forEach((service) => {
          service.style.display = document.documentElement.clientWidth >= 768 ? 'grid' : 'block';
        });
        resetButton.classList.remove('active');
      }
    });
  }
};

const initServicePriceLists = () => {
  if (document.querySelector('.service__price-list')) {
    serviceSearch();
  }
};

export {initServicePriceLists};
