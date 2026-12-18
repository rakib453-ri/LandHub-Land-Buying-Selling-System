<label>Title<input name="title" maxlength="120" value="<?php echo e($land['title'] ?? ''); ?>" required></label>
<label>Category<select name="category" required><option value="">Select category</option><?php foreach ($categories as $category): ?><option value="<?php echo e($category['id']); ?>" <?php if (($land['category_id'] ?? '')==$category['id']) echo 'selected'; ?>><?php echo e($category['name']); ?></option><?php endforeach; ?></select></label>
<label>Location<input name="location" maxlength="150" value="<?php echo e($land['location'] ?? ''); ?>" required></label>
<label>Area (decimal)<input type="number" name="area" min="0.01" step="0.01" value="<?php echo e($land['area'] ?? ''); ?>" required></label>
<label>Price (BDT)<input type="number" name="price" min="0.01" step="0.01" value="<?php echo e($land['price'] ?? ''); ?>" required></label>
