(() => {
  const root = document.documentElement;
  const storageKey = 'blh-accessibility';
  const controls = {
    font: document.querySelector('[data-font-toggle]'),
    contrast: document.querySelector('[data-contrast-toggle]'),
    motion: document.querySelector('[data-motion-toggle]')
  };
  const status = document.querySelector('[data-accessibility-status]');
  const defaults = { font: false, contrast: false, motion: false };
  let preferences = { ...defaults };
  try {
    const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
    preferences = { ...defaults, ...saved };
  } catch (_) { preferences = { ...defaults }; }

  const renderPreferences = () => {
    root.classList.toggle('text-large', preferences.font);
    root.classList.toggle('high-contrast', preferences.contrast);
    root.classList.toggle('reduce-motion', preferences.motion);
    Object.entries(controls).forEach(([key, button]) => {
      if (button) button.setAttribute('aria-pressed', String(preferences[key]));
    });
  };
  const savePreferences = () => {
    try { localStorage.setItem(storageKey, JSON.stringify(preferences)); } catch (_) {}
    renderPreferences();
  };
  Object.entries(controls).forEach(([key, button]) => {
    if (!button) return;
    button.addEventListener('click', () => {
      preferences[key] = !preferences[key];
      savePreferences();
      if (status) status.textContent = 'Préférence mise à jour.';
    });
  });
  const reset = document.querySelector('[data-accessibility-reset]');
  if (reset) reset.addEventListener('click', () => {
    preferences = { ...defaults };
    savePreferences();
    if (status) status.textContent = 'Préférences réinitialisées.';
  });
  renderPreferences();

  const search = document.querySelector('#resource-search');
  const cards = Array.from(document.querySelectorAll('#resource-grid .resource-card'));
  if (!search || !cards.length) return;
  const filters = Array.from(document.querySelectorAll('[data-filter]'));
  const resultCount = document.querySelector('#resource-result-count');
  const emptyState = document.querySelector('#resource-empty');
  let activeFilter = 'all';
  const updateResults = () => {
    const query = search.value.trim().toLocaleLowerCase('fr');
    let visible = 0;
    cards.forEach((card) => {
      const searchable = (card.dataset.search || '') + ' ' + (card.textContent || '');
      const matchesText = !query || searchable.toLocaleLowerCase('fr').includes(query);
      const matchesFilter = activeFilter === 'all' || card.dataset.category === activeFilter;
      const show = matchesText && matchesFilter;
      card.hidden = !show;
      if (show) visible += 1;
    });
    if (resultCount) resultCount.textContent = visible + ' ressource' + (visible > 1 ? 's' : '') + ' affichée' + (visible > 1 ? 's' : '');
    if (emptyState) emptyState.hidden = visible !== 0;
  };
  search.addEventListener('input', updateResults);
  filters.forEach((button) => button.addEventListener('click', () => {
    activeFilter = button.dataset.filter || 'all';
    filters.forEach((item) => {
      const selected = item === button;
      item.classList.toggle('is-active', selected);
      item.setAttribute('aria-pressed', String(selected));
    });
    updateResults();
  }));
  updateResults();
})();
