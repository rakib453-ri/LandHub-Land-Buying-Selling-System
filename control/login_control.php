<?php
require_once __DIR__ . '/common.php';
$role = ($_GET['role'] ?? '') === 'admin' ? 'admin' : 'customer';
$error = ''; $message = takeMessage();
$email = $_COOKIE['landhub_email_'.$role] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyPost(); $email=post('email'); $password=$_POST['password'] ?? '';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || !is_string($password) || $password==='') $error='Enter valid email and password.';
    else {
        $db=openDatabase(); $user=findAccount($db,$email,$role); $db->close();
        if ($user && $user['status']==='active' && password_verify($password,$user['password']) && !is_file(__DIR__.'/../view/'.$role.'.php')) {
            $error='Credentials are valid. This dashboard is not installed yet.';
        } elseif ($user && $user['status']==='active' && password_verify($password,$user['password'])) {
            session_regenerate_id(true); $_SESSION['user_id']=$user['id']; $_SESSION['role']=$role;
            // Remember email only, never password or authorization.
            setcookie('landhub_email_'.$role, isset($_POST['remember'])?$email:'', ['expires'=>isset($_POST['remember'])?time()+86400*7:time()-3600,'httponly'=>true,'samesite'=>'Lax']);
            go($role.'.php');
        } else $error='Invalid credentials or inactive account.';
    }
}
