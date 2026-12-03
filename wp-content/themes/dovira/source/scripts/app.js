(async () => {
  const {initAnimations} = await import('@scripts/modules/init-animations');
  const {initFancybox} = await import('@scripts/modules/init-fancybox');
  const {toggleAccordion} = await import('@scripts/modules/toggle-accordion');
  const {toggleMobileNav} = await import('@scripts/modules/toggle-mobile-nav');
  const {toggleSubmenu} = await import('@scripts/modules/toggle-submenu');
  const {toggleSeoText} = await import('@scripts/modules/toggle-seo-text');
  const {servicesSearch} = await import('@scripts/modules/services-search');
  const {initServicePriceLists} = await import('@scripts/modules/init-service-price-lists');
  const {initSwiper} = await import('@scripts/modules/init-swiper');
  const {toggleCities} = await import('@scripts/modules/toggle-cities.js');
  const {toggleFooterCalls} = await import('@scripts/modules/toggle-footer-calls');
  const {questionaryFormHandler} = await import('@scripts/modules/questionary-form-handler.js');
  const {initImask} = await import('@scripts/modules/init-imask.js');
  const {recordSiteSearch} = await import('@scripts/features/search-stats/record');

  initAnimations();
  initFancybox();
  toggleAccordion();
  toggleMobileNav();
  toggleSubmenu();
  toggleSeoText();
  servicesSearch();
  initServicePriceLists();
  initSwiper()
  toggleCities();
  toggleFooterCalls();
  questionaryFormHandler();
  initImask()
  recordSiteSearch();

  // Feature city-popup, last and on its own: a failure here stops nothing else.
  try {
    const {initCityPopup} = await import('@scripts/features/city-popup/city-popup');

    initCityPopup();
  } catch (error) {
    console.error(error);
  }

  // Feature site-search: the booking dialog, on its own for the same reason.
  try {
    const {initBooking} = await import('@scripts/features/site-search/booking');

    initBooking();
  } catch (error) {
    console.error(error);
  }

  // Feature site-search: the suggestions of the header search, on their own for the same reason.
  try {
    const {initSuggestions} = await import('@scripts/features/site-search/suggestions');

    initSuggestions();
  } catch (error) {
    console.error(error);
  }

  // Feature site-search: a price list opened at a row, on its own for the same reason.
  try {
    const {initPriceRow} = await import('@scripts/features/site-search/price-row');

    initPriceRow();
  } catch (error) {
    console.error(error);
  }

  // Feature site-search: what the other services have, on its own for the same reason.
  try {
    const {initElsewhere} = await import('@scripts/features/site-search/elsewhere');

    initElsewhere();
  } catch (error) {
    console.error(error);
  }
})();
