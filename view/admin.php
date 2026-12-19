<?php require '../control/admin_control.php'; require 'header.php'; ?>
<main class="dashboard"><h2>Admin Dashboard</h2><p class="intro">Welcome, <?php echo e($user['fullname']); ?></p>
<div class="tabs"><a href="admin.php?tab=categories">Land Categories</a><a href="admin.php?tab=customers">Customers</a></div>
<p class="notice"><?php echo e($message); ?></p>
<?php if ($tab==='categories'): ?>
<section class="panel"><h3>Add Land Category</h3><form method="post" class="inline-form"><?php tokenField(); ?><input type="hidden" name="action" value="add_category"><label>Category Name <input name="name" required maxlength="80"></label><button>Add</button></form></section>
<section class="panel"><h3>Manage Categories</h3><div class="table-wrap"><table><thead><tr><th>ID</th><th>Name / Edit</th><th>Delete</th></tr></thead><tbody>
<?php foreach ($categories as $row): ?><tr><td><?php echo e($row['id']); ?></td><td><form method="post" class="inline-form"><?php tokenField(); ?><input type="hidden" name="action" value="rename_category"><input type="hidden" name="id" value="<?php echo e($row['id']); ?>"><input name="name" aria-label="Category name" value="<?php echo e($row['name']); ?>" required maxlength="80"><button>Update</button></form></td><td><form method="post" onsubmit="return confirm('Delete this category?')"><?php tokenField(); ?><input type="hidden" name="action" value="delete_category"><input type="hidden" name="id" value="<?php echo e($row['id']); ?>"><button class="danger">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<?php elseif ($tab==='customers'): ?>
<section class="panel"><h3>Registered Customers</h3><label for="search">Live search (name or email)</label><input id="search" type="search" placeholder="Search customers" oninput="searchCustomers()"><p id="searchStatus" role="status"></p><div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Actions</th></tr></thead><tbody id="results">
<?php foreach ($customers as $row): ?><tr><td><?php echo e($row['fullname']); ?></td><td><?php echo e($row['email']); ?></td><td><?php echo e($row['phone']); ?></td><td><?php echo e($row['status']); ?></td><td><form method="post" class="inline-form"><?php tokenField(); ?><input type="hidden" name="id" value="<?php echo e($row['id']); ?>"><input type="hidden" name="status" value="<?php echo $row['status']==='active'?'blocked':'active'; ?>"><button name="action" value="customer_status"><?php echo $row['status']==='active'?'Block':'Activate'; ?></button><button class="danger" name="action" value="delete_customer" onclick="return confirm('Delete customer and associated records?')">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<?php endif; ?>
<input type="hidden" id="ajaxToken" value="<?php echo e($_SESSION['token']); ?>"><script src="../js/admin_search.js"></script></main></body></html>
