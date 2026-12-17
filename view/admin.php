<?php
require '../control/common.php';
$db = openDatabase();
$user = requireRole($db, 'admin');
$db->close();
require 'header.php';
?>
<main><h2>Admin Dashboard</h2><p class="intro">Welcome, <?php echo e($user['fullname']); ?>. Management features will be added next.</p></main></body></html>
