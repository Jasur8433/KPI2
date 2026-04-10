const values = document.querySelectorAll('.metric-value');

values.forEach((el) => {
  const target = Number(el.dataset.value || 0);
  let current = 0;
  const step = Math.max(1, Math.round(target / 30));

  const timer = setInterval(() => {
    current += step;
    if (current >= target) {
      current = target;
      clearInterval(timer);
    }

    el.textContent = el.textContent.includes('%') ? `${current}%` : `${current}`;
  }, 20);
});
