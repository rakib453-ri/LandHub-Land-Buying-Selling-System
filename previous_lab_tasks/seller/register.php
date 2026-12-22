<?php
require_once __DIR__ . '/../commonui/validation.php';
requirePost('register.html');

$name = postString('sellerName');
$email = postString('sellerEmail');
$password = isset($_POST['sellerPassword']) && is_string($_POST['sellerPassword']) ? $_POST['sellerPassword'] : '';
$confirm = isset($_POST['sellerConfirmPassword']) && is_string($_POST['sellerConfirmPassword']) ? $_POST['sellerConfirmPassword'] : '';
$phone = postString('sellerPhone');
$nationalId = postString('sellerNationalId');
$taxId = postString('sellerTaxId');
$listingCount = postString('sellerListingCount');
$district = postString('sellerDistrict');
$errors = array();
$validOwnershipTypes = array('Individual owner', 'Co-owner', 'Agency');

if (!isValidName($name)) {
    $errors[] = 'Seller name should contain only letters.';
}
if (empty($email) || !isValidEmailAddress($email)) {
    $errors[] = 'Enter a valid seller email.';
}
if (strlen($password) < 7 || preg_match('/[A-Z]/', $password) !== 1 || preg_match('/[0-9]/', $password) !== 1) {
    $errors[] = 'Seller password needs 7 characters, one uppercase letter, and one number.';
}
if (strcmp($password, $confirm) !== 0) {
    $errors[] = 'Passwords do not match.';
}
if (preg_match('/^01[3-9][0-9]{8}$/', $phone) !== 1) {
    $errors[] = 'Enter a valid 11-digit phone number.';
}
if (preg_match('/^[0-9]{10,17}$/', $nationalId) !== 1) {
    $errors[] = 'National ID must contain 10 to 17 digits.';
}
if (preg_match('/^TAX-[0-9]{6}$/', $taxId) !== 1) {
    $errors[] = 'Tax ID must use the format TAX-123456.';
}
if ($listingCount !== '' && (!ctype_digit($listingCount) || (int) $listingCount < 1)) {
    $errors[] = 'Estimated listing count must be at least 1.';
}
if (empty($district)) {
    $errors[] = 'Primary district cannot be empty.';
}
if (!isAllowedSelection('ownershipType', $validOwnershipTypes)) {
    $errors[] = 'Choose a valid ownership type.';
}

if ($errors) {
    renderValidationErrors('Seller registration validation failed', $errors, 'register.html');
}

header('Location: profile.html');
exit;
