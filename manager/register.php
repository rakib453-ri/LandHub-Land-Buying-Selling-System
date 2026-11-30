<?php
require_once __DIR__ . '/../commonui/validation.php';
requirePost('register.html');

$name = postString('managerName');
$email = postString('managerEmail');
$password = isset($_POST['managerPassword']) && is_string($_POST['managerPassword']) ? $_POST['managerPassword'] : '';
$confirm = isset($_POST['managerConfirmPassword']) && is_string($_POST['managerConfirmPassword']) ? $_POST['managerConfirmPassword'] : '';
$employeeId = postString('employeeId');
$experience = postString('managerExperience');
$expertise = postString('managerExpertise');
$errors = array();
$validRegions = array('Dhaka', 'Chattogram', 'Rajshahi', 'Khulna');
$validDepartments = array('Property Verification', 'Transaction Review', 'Dispute Resolution');
$validManagerLevels = array('Regional', 'District', 'Senior');

if (!isValidName($name)) {
    $errors[] = 'Manager name should contain only letters.';
}
if (empty($email) || preg_match('/^[^\s@]+@(landhub|company)\.[a-z]{2,}$/', $email) !== 1 || !isValidEmailAddress($email)) {
    $errors[] = 'Manager email must use a valid LandHub or company domain.';
}
if (strlen($password) < 8 || preg_match('/[A-Z]/', $password) !== 1 || preg_match('/[0-9]/', $password) !== 1) {
    $errors[] = 'Manager password needs 8 characters, an uppercase letter, and a number.';
}
if (strcmp($password, $confirm) !== 0) {
    $errors[] = 'Passwords do not match.';
}
if (preg_match('/^MGR-[0-9]{4}$/', $employeeId) !== 1) {
    $errors[] = 'Employee ID must use the format MGR-1234.';
}
if ($experience === '' || !ctype_digit($experience) || (int) $experience < 1 || (int) $experience > 40) {
    $errors[] = 'Experience must be between 1 and 40 years.';
}
if (strlen($expertise) < 10) {
    $errors[] = 'Operations expertise must contain at least 10 characters.';
}
if (!isAllowedSelection('assignedRegion', $validRegions)) {
    $errors[] = 'Choose a valid assigned region.';
}
if (!isAllowedSelection('department', $validDepartments)) {
    $errors[] = 'Choose a valid department.';
}
if (!isAllowedSelection('managerLevel', $validManagerLevels)) {
    $errors[] = 'Choose a valid manager level.';
}

if ($errors) {
    renderValidationErrors('Manager registration validation failed', $errors, 'register.html');
}

header('Location: profile.html');
exit;
