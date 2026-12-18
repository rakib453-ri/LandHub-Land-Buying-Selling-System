<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>LandHub</title><link rel="stylesheet" href="../css/style.css"></head><body>
<header><h1>LandHub</h1><p>Online Land Buying and Selling Management System</p></header>
<nav><a href="home.php">Home</a><a href="login.php?role=customer">Customer</a>
<?php if(isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'customer'): ?><a href="<?php echo e($_SESSION['role']); ?>.php">Dashboard</a><form action="../control/logout_control.php" method="post"><?php tokenField(); ?><button>Logout</button></form><?php endif; ?></nav>
