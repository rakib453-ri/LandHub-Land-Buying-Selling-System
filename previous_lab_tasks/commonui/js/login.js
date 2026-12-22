document.getElementById('loginForm').addEventListener('submit', function (event) {
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;
  const role = document.getElementById('role').value;
  const message = document.getElementById('loginMessage');
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  let error = '';

  if (email === '') {
    error = 'Email address cannot be empty.';
  } else if (!emailPattern.test(email)) {
    error = 'Enter a valid email address.';
  } else if (password === '') {
    error = 'Password cannot be empty.';
  } else if (password.length < 6) {
    error = 'Password must contain at least 6 characters.';
  } else if (!/[0-9]/.test(password)) {
    error = 'Password must contain at least one number.';
  } else if (!['customer', 'seller', 'manager', 'admin'].includes(role)) {
    error = 'Please select a user category.';
  }

  if (error) {
    event.preventDefault();
    message.textContent = error;
  }
});