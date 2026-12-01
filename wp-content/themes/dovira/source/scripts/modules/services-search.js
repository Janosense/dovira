import {debouncedRecorder} from '@scripts/features/search-stats/record';
import {filterOf, isKept} from '@scripts/features/site-search/filter-logic';

const servicesSearch = () => {
  const input = document.querySelector('#services-search-input');
  if (input) {
    const resetButton = document.querySelector('#services-search-reset');
    const services = document.querySelectorAll('.services__item');
    if (services.length) {
      // Feature search-stats: records what is searched here (the page hosting the block).
      debouncedRecorder(input, 'services', Number(input.dataset.searchStatsContext));

      input.addEventListener('input', (evt) => {
        if (input.value.length > 0) {
          resetButton.classList.add('active');
        } else {
          resetButton.classList.remove('active');
        }

        const filter = filterOf(input.value);

        services.forEach((service) => {
          service.style.display = isKept(service.dataset.search, filter) ? 'block' : 'none';
        });
      });

      resetButton.addEventListener('click', (evt) => {

        if (input.value === '') {
          input.focus();
        } else {
          input.value = '';
          services.forEach((service) => {
            service.style.display = 'block';
          });
          resetButton.classList.remove('active');
        }
      });
    }
  }
}

export {servicesSearch}
