<?php require '../control/admin_control.php'; require 'header.php'; ?>
<main class="dashboard"><h2>Admin Dashboard</h2><p class="intro">Welcome, <?php echo e($user['fullname']); ?></p>
<div class="tabs"><a href="admin.php?tab=categories">Land Categories</a></div>
<p class="notice"><?php echo e($message); ?></p>
<?php if ($tab==='categories'): ?>
<section class="panel"><h3>Add Land Category</h3><form method="post" class="inline-form"><?php tokenField(); ?><input type="hidden" name="action" value="add_category"><label>Category Name <input name="name" required maxlength="80"></label><button>Add</button></form></section>
<section class="panel"><h3>Manage Categories</h3><div class="table-wrap"><table><thead><tr><th>ID</th><th>Name / Edit</th><th>Delete</th></tr></thead><tbody>
<?php foreach ($categories as $row): ?><tr><td><?php echo e($row['id']); ?></td><td><form method="post" class="inline-form"><?php tokenField(); ?><input type="hidden" name="action" value="rename_category"><input type="hidden" name="id" value="<?php echo e($row['id']); ?>"><input name="name" aria-label="Category name" value="<?php echo e($row['name']); ?>" required maxlength="80"><button>Update</button></form></td><td><form method="post" onsubmit="return confirm('Delete this category?')"><?php tokenField(); ?><input type="hidden" name="action" value="delete_category"><input type="hidden" name="id" value="<?php echo e($row['id']); ?>"><button class="danger">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<?php endif; ?>
</main></body></html>
