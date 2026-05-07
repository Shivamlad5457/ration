document.addEventListener('submit', function (e) {
      const form = e.target;

  if (!form.matches('form[data-validate]')) {
    return;}

  const errors = [];
  const aad = form.querySelector('[name=aadhaar_no]');
  if (aad && !/^\d{12}$/.test(aad.value.trim())){
    errors.push('Aadhaar must be 12 digits.');
  }
  
  const card = form.querySelector('[name=ration_card_no]');
  if (card && card.value.trim().length < 3){
    errors.push('Ration card number is required.');
  }

  const phone = form.querySelector('[name=phone]');
  if (phone && !/^\d{10,15}$/.test(phone.value.trim())){
    errors.push('Phone must be 10-15 digits.');
  }

  const qty = form.querySelector('[name=quantity]');
  if (qty && (isNaN(qty.value) || Number(qty.value) <= 0)){
    errors.push('Quantity must be greater than 0.');
  }

  if (errors.length) {
    e.preventDefault();
    alert(errors.join('\n'));
  }
});

function confirmDelete() {
  return confirm('Are you sure you want to delete this record?');
}
