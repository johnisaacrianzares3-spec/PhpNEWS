
(() => {
  'use strict';

  const pageKey = (window.location.pathname.split('/').pop() || 'page').replace(/\W+/g, '-').toLowerCase();
  const STORAGE_KEY = `up_comments_${pageKey}`;
  const MAX_CHARS = 500;

  const form = document.getElementById('commentForm');
  const listEl = document.getElementById('commentsContainer');
  const countEl = document.getElementById('commentCount');
  const nameInput = document.getElementById('username');
  const textInput = document.getElementById('comment');
  const counter = document.getElementById('commentCounter');

  if (!form || !listEl || !nameInput || !textInput) return;

  function load() {
    try { return JSON.parse(localStorage.getItem(STORAGE_KEY)) || []; }
    catch { return []; }
  }

  function save(items) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
  }

  function timeAgo(ts) {
    const diff = Date.now() - ts;
    const mins = Math.floor(diff / 60000);
    const hrs = Math.floor(diff / 3600000);
    const days = Math.floor(diff / 86400000);
    if (mins < 1) return 'Just now';
    if (mins < 60) return `${mins}m ago`;
    if (hrs < 24) return `${hrs}h ago`;
    if (days < 7) return `${days}d ago`;
    return new Date(ts).toLocaleDateString('en-PH', { month: 'short', day: 'numeric' });
  }

  function escapeHtml(value) {
    return value.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  function initials(name) {
    return name.trim().split(/\s+/).map(word => word[0]).join('').slice(0, 2).toUpperCase();
  }

  function render() {
    const comments = load().slice().reverse();
    listEl.innerHTML = '';

    if (!comments.length) {
      listEl.innerHTML = '<li class="uc-empty">No comments yet - be the first to share your take.</li>';
    } else {
      comments.forEach((comment) => {
        const item = document.createElement('li');
        item.className = 'up-comment';
        item.innerHTML = `
          <div class="uc-avatar">${initials(comment.name)}</div>
          <div class="uc-body">
            <div class="uc-header">
              <strong class="uc-name">${escapeHtml(comment.name)}</strong>
              <span class="uc-time">${timeAgo(comment.ts)}</span>
              <button class="uc-delete" type="button" aria-label="Delete comment">Delete</button>
            </div>
            <p class="uc-text">${escapeHtml(comment.text).replace(/\n/g, '<br>')}</p>
          </div>
        `;
        item.querySelector('.uc-delete').addEventListener('click', () => {
          const next = load().filter((entry) => entry.id !== comment.id);
          save(next);
          render();
        });
        listEl.appendChild(item);
      });
    }

    const count = load().length;
    if (countEl) countEl.textContent = `${count}`;
  }

  function syncCounter() {
    if (!counter) return;
    const remaining = MAX_CHARS - textInput.value.length;
    counter.textContent = `${remaining} characters remaining`;
  }

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    const name = nameInput.value.trim();
    const text = textInput.value.trim();
    if (!name || !text) return;

    const comments = load();
    comments.push({ id: `${Date.now()}_${Math.random().toString(16).slice(2)}`, name, text, ts: Date.now() });
    save(comments);
    form.reset();
    syncCounter();
    render();
  });

  textInput.addEventListener('input', syncCounter);
  syncCounter();
  render();

  const style = document.createElement('style');
  style.textContent = `
    #commentForm { display: grid; gap: 0.85rem; }
    #commentForm .form-row { display: grid; gap: 0.85rem; grid-template-columns: 220px 1fr; }
    #commentForm .field { display: flex; flex-direction: column; gap: 0.4rem; }
    #commentForm label { font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--color-text-light); }
    #commentForm input, #commentForm textarea { border: 1px solid var(--color-border); border-radius: 12px; padding: 0.85rem 1rem; font: inherit; }
    #commentForm textarea { min-height: 120px; resize: vertical; }
    #commentForm input:focus, #commentForm textarea:focus { outline: 2px solid rgba(200,16,46,0.18); border-color: var(--color-secondary); }
    .comment-actions { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
    .comment-submit { background: var(--color-secondary); color: white; border-radius: 999px; padding: 0.85rem 1.3rem; font-weight: 800; }
    #commentCounter { color: var(--color-text-light); font-size: 0.84rem; }
    #commentsContainer { display: grid; gap: 1rem; margin: 1rem 0 0; padding: 0; }
    .up-comment { display: grid; grid-template-columns: 50px 1fr; gap: 0.9rem; padding: 1rem 0; border-top: 1px solid var(--color-border); }
    .uc-avatar { width: 50px; height: 50px; border-radius: 50%; background: #1a1a1a; color: white; display: grid; place-items: center; font-weight: 800; }
    .uc-header { display: flex; flex-wrap: wrap; align-items: center; gap: 0.6rem; margin-bottom: 0.35rem; }
    .uc-time { color: var(--color-text-light); font-size: 0.82rem; }
    .uc-delete { margin-left: auto; color: var(--color-secondary); font-size: 0.8rem; font-weight: 700; }
    .uc-text { margin: 0; line-height: 1.7; color: var(--color-text); }
    .uc-empty { color: var(--color-text-light); padding-top: 0.5rem; }
    @media (max-width: 640px) { #commentForm .form-row { grid-template-columns: 1fr; } .comment-actions { flex-direction: column; align-items: flex-start; } }
  `;
  document.head.appendChild(style);
})();
