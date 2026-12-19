<script>
  // Clickable rows: <tr class="click" data-href="...">
  document.addEventListener('click', e => {
    const row = e.target.closest('tr[data-href]');
    if (row && !e.target.closest('a,button,input,select,form')) location.href = row.dataset.href;
  });
  // Copy buttons: <button data-copy="...">
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-copy]'); if (!b) return;
    const done = () => { const t = b.textContent; b.textContent = 'Copied'; setTimeout(() => b.textContent = t, 1500); };
    if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.copy).then(done, () => prompt('Copy:', b.dataset.copy));
    else prompt('Copy:', b.dataset.copy);
  });
  setTimeout(() => document.querySelector('.toast')?.remove(), 3000);
</script>
<script src="{{ asset('js/password-toggle.js') }}"></script>
