(() => {
  'use strict';

  const toggle = document.getElementById('searchToggle');
  const drop = document.getElementById('searchBarDrop');
  const searchBox = document.getElementById('searchBox');
  const closeBtn = document.getElementById('searchClose');
  const results = document.getElementById('results');
  const articleSearch = document.getElementById('articleSearch');
  const searchableItems = Array.from(document.querySelectorAll('.filter-item'));

  if (!toggle || !drop || !searchBox || !closeBtn || !results) return;

  function getQuery() {
    return (searchBox.textContent || '').trim().toLowerCase();
  }

  function openSearch() {
    drop.setAttribute('aria-hidden', 'false');
    drop.classList.add('is-open');
    toggle.setAttribute('aria-expanded', 'true');
    requestAnimationFrame(() => searchBox.focus());
  }

  function closeSearch() {
    drop.setAttribute('aria-hidden', 'true');
    drop.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    searchBox.textContent = '';
    results.innerHTML = '';
  }

  function renderResults(query) {
    if (!query) {
      results.innerHTML = '';
      return;
    }

    const matches = searchableItems
      .map((item) => {
        const titleEl = item.querySelector('h1, h2, h3, h4');
        const title = titleEl ? titleEl.textContent.trim() : 'Story';
        const text = (item.dataset.search || item.textContent || '').trim();
        return { item, title, text };
      })
      .filter((entry) => entry.text.toLowerCase().includes(query))
      .slice(0, 6);

    if (!matches.length) {
      results.innerHTML = '<div class="sbr-item"><strong>No matching story</strong><span>Try another keyword.</span></div>';
      return;
    }

    results.innerHTML = matches.map((entry, index) => `
      <button class="sbr-item" type="button" data-result-index="${index}">
        <strong>${escapeHtml(entry.title)}</strong>
        <span>${escapeHtml(entry.text.slice(0, 110))}${entry.text.length > 110 ? '...' : ''}</span>
      </button>
    `).join('');

    results.querySelectorAll('[data-result-index]').forEach((button, index) => {
      button.addEventListener('click', () => {
        const match = matches[index];
        match.item.scrollIntoView({ behavior: 'smooth', block: 'center' });
        match.item.classList.add('pulse-highlighted-story');
        window.setTimeout(() => match.item.classList.remove('pulse-highlighted-story'), 1600);
        closeSearch();
      });
    });
  }

  function syncMainSearch() {
    if (articleSearch) articleSearch.value = getQuery();
    if (articleSearch) articleSearch.dispatchEvent(new Event('input', { bubbles: true }));
  }

  function escapeHtml(value) {
    return String(value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  toggle.addEventListener('click', () => {
    const expanded = toggle.getAttribute('aria-expanded') === 'true';
    if (expanded) closeSearch();
    else openSearch();
  });

  closeBtn.addEventListener('click', closeSearch);

  searchBox.addEventListener('input', () => {
    const query = getQuery();
    syncMainSearch();
    renderResults(query);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && drop.getAttribute('aria-hidden') === 'false') {
      closeSearch();
    }
  });

  document.addEventListener('click', (event) => {
    if (drop.getAttribute('aria-hidden') === 'true') return;
    if (event.target.closest('#searchBarDrop') || event.target.closest('#searchToggle')) return;
    closeSearch();
  });
})();