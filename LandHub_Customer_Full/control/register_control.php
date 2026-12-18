<?php
require_once __DIR__ . '/common.php';
$db = openDatabase();
$role = 'customer';
$nameErr = $emailErr = $phoneErr = $dobErr = $genderErr = $addressErr = $termsErr = $passwordErr = $formErr = '';
$name = $email = $phone = $dob = $gender = $address = $terms = '';
$closed = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$closed) {
    verifyPost();
    $name=post('fullname'); $email=post('email'); $phone=post('phone');
    $dob=post('dob'); $gender=post('gender'); $address=post('address'); $terms=post('terms');
    $password = $_POST['password'] ?? '';
    if (!validName($name)) $nameErr='Enter 3 to 60 letters and spaces.';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>150) $emailErr='Enter a valid email.';
    if (!validPhone($phone)) $phoneErr='Enter an 11-digit phone starting with 01.';
    if (!is_string($password) || strlen($password)<8 || strlen($password)>72) $passwordErr='Password must be 8 to 72 bytes.';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$dob) || !checkdate((int)substr($dob,5,2),(int)substr($dob,8,2),(int)substr($dob,0,4))) $dobErr='Enter a valid date.';
    elseif ($dob > date('Y-m-d',strtotime('-18 years'))) $dobErr='Age must be at least 18.';
    if (!in_array($gender,['Male','Female','Other'],true)) $genderErr='Select your gender.';
    if (strlen($address)<10 || strlen($address)>500) $addressErr='Address must contain 10 to 500 characters.';
    if ($terms!=='yes') $termsErr='Accept terms and conditions.';
    if ($nameErr==='' && $emailErr==='' && $phoneErr==='' && $dobErr==='' && $genderErr==='' && $addressErr==='' && $termsErr==='' && $passwordErr==='') {
        try {
            createAccount($db,$name,$email,$password,$phone,$dob,$gender,$address,$role);
            flash('Registration successful. Please log in.'); go('login.php?role='.$role);
        } catch (Exception $ex) { $formErr='Registration failed. Email may already exist.'; }
    }
}
$db->close();
