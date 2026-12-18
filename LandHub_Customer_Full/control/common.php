<?php
require_once __DIR__ . '/../model/account_model.php';
session_start();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function post($key) { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
function go($url) { header('Location: '.$url); exit; }
if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(24));
function tokenField() { echo '<input type="hidden" name="token" value="'.e($_SESSION['token']).'">'; }
function verifyPost() {
    if (!hash_equals($_SESSION['token'], post('token'))) { http_response_code(403); exit('Invalid form token. Refresh the page.'); }
}
function requireRole($db,$role) {
    $user = getAccount($db, (int)($_SESSION['user_id'] ?? 0));
    if (!$user || $user['role'] !== $role || $user['status'] !== 'active') {
        unset($_SESSION['user_id'],$_SESSION['role']);
        go('login.php?role='.$role);
    }
    return $user;
}
function flash($message) { $_SESSION['message']=$message; }
function takeMessage() { $message=$_SESSION['message'] ?? ''; unset($_SESSION['message']); return $message; }
function validName($name) { return preg_match('/^[A-Za-z ]{3,60}$/D',$name); }
function validPhone($phone) { return preg_match('/^01[0-9]{9}$/D',$phone); }
