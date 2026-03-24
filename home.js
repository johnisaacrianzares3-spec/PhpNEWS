(() => {
  'use strict';

  const categoryFilter = document.getElementById('categoryFilter');
  const dateFilter = document.getElementById('dateFilter');
  const searchInput = document.getElementById('articleSearch');
  const filterEmpty = document.getElementById('filterEmpty');
  const items = Array.from(document.querySelectorAll('.filter-item'));
  const sections = Array.from(document.querySelectorAll('[data-filter-section]'));

  function getRangeLabel(value) {
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const startWeek = new Date(today);
    startWeek.setDate(today.getDate() - today.getDay());
    const startMonth = new Date(now.getFullYear(), now.getMonth(), 1);
    return { today, startWeek, startMonth }[value];
  }

  function applyFilters() {
    const category = categoryFilter ? categoryFilter.value : 'all';
    const dateRange = dateFilter ? dateFilter.value : 'all';
    const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
    let visibleCount = 0;

    items.forEach((item) => {
      const itemCategory = item.dataset.category || '';
      const itemDate = item.dataset.date ? new Date(item.dataset.date) : null;
      const haystack = (item.dataset.search || item.textContent || '').toLowerCase();

      let visible = true;
      if (category !== 'all' && itemCategory !== category) visible = false;
      if (visible && dateRange !== 'all' && itemDate) {
        const bound = getRangeLabel(dateRange);
        if (bound && itemDate < bound) visible = false;
      }
      if (visible && query && !haystack.includes(query)) visible = false;

      item.hidden = !visible;
      if (visible) visibleCount += 1;
    });

    sections.forEach((section) => {
      const hasVisible = Array.from(section.querySelectorAll('.filter-item')).some((item) => !item.hidden);
      section.hidden = !hasVisible;
    });

    if (filterEmpty) filterEmpty.classList.toggle('is-visible', visibleCount === 0);
  }

  if (categoryFilter) categoryFilter.addEventListener('change', applyFilters);
  if (dateFilter) dateFilter.addEventListener('change', applyFilters);
  if (searchInput) searchInput.addEventListener('input', applyFilters);

  applyFilters();
})();
