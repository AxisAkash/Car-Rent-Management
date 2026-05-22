document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-price-input]').forEach(input => {
    input.addEventListener('input', () => {
      const error = input.parentElement.querySelector('.js-error');
      if (Number(input.value) <= 0) error.textContent = 'Price must be greater than 0.';
      else error.textContent = '';
    });
  });
});
