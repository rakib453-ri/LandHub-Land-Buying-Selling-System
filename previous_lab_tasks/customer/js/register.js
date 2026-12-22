document.getElementById('customerRegisterForm').addEventListener('submit', function (event) {
  const name = document.getElementById('customerName').value.trim();
  const email = document.getElementById('customerEmail').value.trim();
  const password = document.getElementById('customerPassword').value;
  const confirm = document.getElementById('customerConfirmPassword').value;
  const phone = document.getElementById('customerPhone').value.trim();
  let error = '';

  if (!/^[A-Za-z][A-Za-z ]{2,49}$/.test(name)) error = 'Name should contain only letters and at least 3 characters.';
  else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) error = 'Enter a valid email address.';
  else if (password.length < 6 || !/[0-9]/.test(password)) error = 'Password is too weak: use 6 characters and a number.';
  else if (password !== confirm) error = 'Passwords do not match.';
  else if (!/^01[3-9][0-9]{8}$/.test(phone)) error = 'Phone number must be an 11-digit Bangladesh mobile number.';

  if (error) {
    event.preventDefault();
    document.getElementById('customerMessage').textContent = error;
  }
});