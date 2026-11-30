<?php
require_once __DIR__ . '/../commonui/validation.php';
requirePost('register.html');

$name = postString('adminName');
$email = postString('adminEmail');
$password = isset($_POST['adminPassword']) && is_string($_POST['adminPassword']) ? $_POST['adminPassword'] : '';
$confirm = isset($_POST['adminConfirmPassword']) && is_string($_POST['adminConfirmPassword']) ? $_POST['adminConfirmPassword'] : '';
$phone = postString('adminPhone');
$adminId = postString('adminId');
$approval = postString('approvalReason');
$startDate = postString('adminStartDate');
$recoveryEmail = postString('recoveryEmail');
$errors = array();
$validClearances = array('Level 1', 'Level 2', 'Level 3');
$validResponsibilities = array('User Governance', 'Compliance', 'Full Administration');
$validTwoFactorMethods = array('Authenticator app', 'SMS', 'Email code');

if (!isValidName($name)) {
    $errors[] = 'Administrator name should contain only letters.';
}
if (empty($email) || preg_match('/^admin\.[^\s@]+@landhub\.[a-z]{2,}$/', $email) !== 1 || !isValidEmailAddress($email)) {
    $errors[] = 'Admin email must use admin.name@landhub.domain format.';
}
if (strlen($password) < 10 || preg_match('/[A-Z]/', $password) !== 1 || preg_match('/[a-z]/', $password) !== 1 || preg_match('/[0-9]/', $password) !== 1) {
    $errors[] = 'Admin password needs 10 characters with upper, lower, and number.';
}
if (strcmp($password, $confirm) !== 0) {
    $errors[] = 'Passwords do not match.';
}
if (preg_match('/^01[3-9][0-9]{8}$/', $phone) !== 1) {
    $errors[] = 'Enter a valid 11-digit admin phone number.';
}
if (preg_match('/^ADM-[0-9]{5}$/', $adminId) !== 1) {
    $errors[] = 'Administrator ID must use the format ADM-12345.';
}
if (strlen($approval) < 20) {
    $errors[] = 'Approval reason must contain at least 20 characters.';
}
if (!preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/', $startDate, $dateParts)
    || !checkdate((int) $dateParts[2], (int) $dateParts[3], (int) $dateParts[1])) {
    $errors[] = 'Select a valid access start date.';
}
if ($recoveryEmail !== '' && !isValidEmailAddress($recoveryEmail)) {
    $errors[] = 'Enter a valid recovery email address.';
}
if (!isAllowedSelection('securityClearance', $validClearances)) {
    $errors[] = 'Choose a valid security clearance.';
}
if (!isAllowedSelection('systemResponsibility', $validResponsibilities)) {
    $errors[] = 'Choose a valid system responsibility.';
}
if (!isAllowedSelection('twoFactorMethod', $validTwoFactorMethods)) {
    $errors[] = 'Choose a valid two-factor method.';
}

if ($errors) {
    renderValidationErrors('Administrator registration validation failed', $errors, 'register.html');
}

header('Location: profile.html');
exit;
