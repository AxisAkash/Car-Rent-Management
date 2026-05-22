document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('#orderForm');
  if (!form) return;
  const start = form.querySelector('[name="start_date"]');
  const end = form.querySelector('[name="end_date"]');
  const output = document.querySelector('#costPreview');
  const carId = form.dataset.carId;

  async function calculate() {
    if (!start.value || !end.value) return;
    const fd = new FormData();
    fd.append('csrf_token', csrfToken);
    fd.append('car_id', carId);
    fd.append('start_date', start.value);
    fd.append('end_date', end.value);
    try {
      const data = await postForm(form.dataset.calculateUrl, fd);
      output.textContent = `${data.days} day(s) - ${data.formatted}`;
    } catch(e) { output.textContent = e.message || 'Invalid date range'; }
  }
  start.addEventListener('change', calculate);
  end.addEventListener('change', calculate);
  form.addEventListener('submit', (e) => {
    const today = new Date().toISOString().slice(0,10);
    if (start.value < today || end.value <= start.value) {
      e.preventDefault();
      notify('Please select valid future dates. End date must be after start date.', 'error');
    }
  });
});
