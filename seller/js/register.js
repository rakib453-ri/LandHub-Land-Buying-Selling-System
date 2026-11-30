document.getElementById('sellerRegisterForm').addEventListener('submit', function (event) {
  const name = document.getElementById('sellerName').value.trim();
  const email = document.getElementById('sellerEmail').value.trim();
  const password = document.getElementById('sellerPassword').value;
  const confirm = document.getElementById('sellerConfirmPassword').value;
  const phone = document.getElementById('sellerPhone').value.trim();
  const nationalId = document.getElementById('sellerNationalId').value.trim();
  const taxId = document.getElementById('sellerTaxId').value.trim();
  const listingCount = document.getElementById('sellerListingCount').value;
  let error = '';

  if (!/^[A-Za-z][A-Za-z ]{2,49}$/.test(name)) error = 'Seller name should contain only letters.';
  else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) error = 'Enter a valid seller email.';
  else if (password.length < 7 || !/[A-Z]/.test(password) || !/[0-9]/.test(password)) error = 'Seller password needs 7 characters, one uppercase letter, and one number.';
  else if (password !== confirm) error = 'Passwords do not match.';
  else if (!/^01[3-9][0-9]{8}$/.test(phone)) error = 'Enter a valid 11-digit phone number.';
  else if (!/^[0-9]{10,17}$/.test(nationalId)) error = 'National ID must contain 10 to 17 digits.';
  else if (!/^TAX-[0-9]{6}$/.test(taxId)) error = 'Tax ID must use the format TAX-123456.';
  else if (listingCount !== '' && Number(listingCount) < 1) error = 'Estimated listing count must be at least 1.';

  if (error) {
    event.preventDefault();
    document.getElementById('sellerMessage').textContent = error;
  }
});