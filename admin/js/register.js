document.getElementById('adminRegisterForm').addEventListener('submit', function (event) {
  const name = document.getElementById('adminName').value.trim();
  const email = document.getElementById('adminEmail').value.trim();
  const password = document.getElementById('adminPassword').value;
  const confirm = document.getElementById('adminConfirmPassword').value;
  const phone = document.getElementById('adminPhone').value.trim();
  const adminId = document.getElementById('adminId').value.trim();
  const approval = document.getElementById('approvalReason').value.trim();
  const startDate = document.getElementById('adminStartDate').value;
  let error = '';

  if (!/^[A-Za-z][A-Za-z ]{2,49}$/.test(name)) error = 'Administrator name should contain only letters.';
  else if (!/^admin\.[^\s@]+@landhub\.[a-z]{2,}$/.test(email)) error = 'Admin email must use admin.name@landhub.domain format.';
  else if (password.length < 10 || !/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/[0-9]/.test(password)) error = 'Admin password needs 10 characters with upper, lower, and number.';
  else if (password !== confirm) error = 'Passwords do not match.';
  else if (!/^01[3-9][0-9]{8}$/.test(phone)) error = 'Enter a valid 11-digit admin phone number.';
  else if (!/^ADM-[0-9]{5}$/.test(adminId)) error = 'Administrator ID must use the format ADM-12345.';
  else if (approval.length < 20) error = 'Approval reason must contain at least 20 characters.';
  else if (startDate === '') error = 'Select an access start date.';

  if (error) {
    event.preventDefault();
    document.getElementById('adminMessage').textContent = error;
  }
});