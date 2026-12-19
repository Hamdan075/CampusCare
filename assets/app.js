const filter = document.querySelector('#filter');
filter?.addEventListener('change', () => {
  let visible = 0;
  document.querySelectorAll('details[data-status]').forEach(row => {
    row.hidden = Boolean(filter.value && row.dataset.status !== filter.value);
    if (!row.hidden) visible++;
  });
  document.querySelector('#empty').hidden = visible > 0;
});
document.querySelector('#print')?.addEventListener('click', () => window.print());
