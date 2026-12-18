<?php
require_once __DIR__ . '/db.php';
function findAccount($db, $email, $role) {
    return readRows($db, 'SELECT * FROM users WHERE email=? AND role=?', 'ss', $email, $role)[0] ?? null;
}
function getAccount($db, $id) {
    return readRows($db, 'SELECT * FROM users WHERE id=?', 'i', $id)[0] ?? null;
}
function createAccount($db, $name, $email, $password, $phone, $dob, $gender, $address, $role) {
    return changeRows($db, 'INSERT INTO users (fullname,email,password,phone,dob,gender,address,role) VALUES (?,?,?,?,?,?,?,?)',
        'ssssssss', $name, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $dob, $gender, $address, $role);
}
function editProfile($db, $id, $name, $phone, $address) {
    return changeRows($db, 'UPDATE users SET fullname=?,phone=?,address=? WHERE id=?', 'sssi', $name, $phone, $address, $id);
}
