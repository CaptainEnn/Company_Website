'use strict';
document.querySelectorAll('form[data-shop-validate]').forEach(form => {
  function validate() {
    form.querySelectorAll('input[required]:not([type=checkbox]):not([type=file]), textarea[required]').forEach(field => {
      field.setCustomValidity(field.value && !field.value.trim() ? 'Please enter a value, not only spaces.' : '');
    });
    form.querySelectorAll('input[type=file][data-image-limit]').forEach(field => {
      const file = field.files[0];
      field.setCustomValidity(file && (file.size > Number(field.dataset.imageLimit) || (file.type && !['image/jpeg','image/png','image/webp'].includes(file.type))) ? 'Choose a JPEG, PNG or WebP image within the size limit.' : '');
    });
  }
  form.addEventListener('input', validate);
  form.addEventListener('change', validate);
  form.addEventListener('submit', event => { validate(); if (!form.reportValidity()) event.preventDefault(); });
});
