<?php
require_once __DIR__ . '/../commonui/validation.php';
requirePost('register.html');

$name = postString('customerName');
$email = postString('customerEmail');
$password = isset($_POST['customerPassword']) && is_string($_POST['customerPassword']) ? $_POST['customerPassword'] : '';
$confirm = isset($_POST['customerConfirmPassword']) && is_string($_POST['customerConfirmPassword']) ? $_POST['customerConfirmPassword'] : '';
$phone = postString('customerPhone');
$location = postString('customerLocation');
$errors = array();
$validBuyerTypes = array('Individual', 'Business', 'Investor');
$validBudgetRanges = array('Under 10 lakh', '10-50 lakh', '50 lakh+');
$validLandUses = array('Residential', 'Agricultural', 'Commercial');

if (!isValidName($name)) {
    $errors[] = 'Name should contain only letters and at least 3 characters.';
}
if (empty($email) || !isValidEmailAddress($email)) {
    $errors[] = 'Enter a valid email address.';
}
if (strlen($password) < 6 || preg_match('/[0-9]/', $password) !== 1) {
    $errors[] = 'Password is too weak: use 6 characters and a number.';
}
if (strcmp($password, $confirm) !== 0) {
    $errors[] = 'Passwords do not match.';
}
if (preg_match('/^01[3-9][0-9]{8}$/', $phone) !== 1) {
    $errors[] = 'Phone number must be an 11-digit Bangladesh mobile number.';
}
if (empty($location)) {
    $errors[] = 'Preferred location cannot be empty.';
}
if (!isAllowedSelection('buyerType', $validBuyerTypes)) {
    $errors[] = 'Choose a valid buyer type.';
}
if (!isAllowedSelection('budgetRange', $validBudgetRanges)) {
    $errors[] = 'Choose a valid budget range.';
}
if (!isAllowedSelection('landUse', $validLandUses)) {
    $errors[] = 'Choose a valid preferred land use.';
}

if ($errors) {
    renderValidationErrors('Customer registration validation failed', $errors, 'register.html');
}

header('Location: profile.html');
exit;
