<?php
require_once __DIR__ . '/validation.php';
requirePost('login.html');

$email = postString('email');
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$role = postString('role');
$errors = array();
$roles = array('customer', 'seller', 'manager', 'admin');

if (empty($email)) {
    $errors[] = 'Email address cannot be empty.';
} elseif (!isValidEmailAddress($email)) {
    $errors[] = 'Enter a valid email address.';
}

if (empty($password)) {
    $errors[] = 'Password cannot be empty.';
} elseif (strlen($password) < 6) {
    $errors[] = 'Password must contain at least 6 characters.';
} elseif (preg_match('/[0-9]/', $password) !== 1) {
    $errors[] = 'Password must contain at least one number.';
}

if (empty($role) || !in_array($role, $roles, true)) {
    $errors[] = 'Please select a valid user category.';
}

if ($errors) {
    renderValidationErrors('Sign in validation failed', $errors, 'login.html');
}

header('Location: ../' . $role . '/profile.html');
exit;
