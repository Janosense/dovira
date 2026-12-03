import {debouncedRecorder, recordFilterClicks} from '@scripts/features/search-stats/record';
import {filterOf, isKept} from '@scripts/features/site-search/filter-logic';

const STATE = {
  activeIndex: 0,
};
const serviceSearch = (priceLists) => {
  const input = document.querySelector('#service-search-input');
  if (input) {
    const resetButton = document.querySelector('#service-search-reset');
    const services = document.querySelectorAll('.service__price-item');

    // Feature search-stats: records what is searched here (the service) and how many rows it left in the open tab.
    debouncedRecorder(input, 'service', Number(input.dataset.searchStatsContext), () => {
      const filter = filterOf(input.value);

      return [...document.querySelectorAll('.service__price-list--active .service__price-item')]
        .filter((service) => isKept(service.dataset.search, filter)).length;
    });

    // And which of the rows left, or of those the other services have, is opened.
    document.querySelectorAll('.service__prices-holder').forEach((holder) => recordFilterClicks(holder, 'service', input));

      input.addEventListener('input', (evt) => {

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

      resetButton.addEventListener('click', (evt) => {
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

}


const initServicePriceLists = () => {
  const priceToggles = document.querySelectorAll('.service__prices-toggle');
  const priceLists = document.querySelectorAll('.service__price-list');

  if (priceToggles.length > 0 && priceLists.length > 0 && priceToggles.length === priceLists.length) {
    const loader = document.querySelector('.loader');

    priceToggles.forEach((toggle, index) => {
      toggle.addEventListener('click', (evt) => {
        if (!toggle.classList.contains('service__prices-toggle--active')) {
          loader.classList.add('loader--active');
          priceToggles[STATE.activeIndex].classList.remove('service__prices-toggle--active');
          priceToggles[index].classList.add('service__prices-toggle--active');
          priceLists[STATE.activeIndex].classList.remove('service__price-list--active');
          priceLists[index].classList.add('service__price-list--active');

          STATE.activeIndex = index;

          setTimeout(() => {
            loader.classList.remove('loader--active');
          }, 500);
        }
      });
    })

    serviceSearch(priceLists);
  }
}

export {initServicePriceLists}
