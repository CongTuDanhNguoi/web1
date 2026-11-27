
<h2>Edit Post</h2>

<form action="" method="post" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?= $post['id']; ?>">
    <input type="hidden" name="current_image" value="<?= htmlspecialchars($post['image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <label>Title</label>
    <input type="text" name="title" value="<?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>" required>

    <label>Content</label>
    <textarea name="content" rows="8" required><?= htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8'); ?></textarea>

    <label>Post Image</label>

    <?php if (!empty($post['image'])): ?>
        <div style="margin-bottom: 10px;">
            <p><small>Current Image:</small></p>
            <img src="../<?= htmlspecialchars($post['image']); ?>"
                 alt="Current Post Image"
                 style="max-width: 150px; border-radius: 4px;">
        </div>
    <?php endif; ?>

    <p><small>Leave blank if you do not want to change the image.</small></p>
    <input type="file" name="image" accept="image/*">

    <label>User</label>
    <select name="user" required>
        <?php foreach ($users as $user): ?>
            <option value="<?= $user['id']; ?>"
                <?php if ($user['id'] == $post['user_id']) echo 'selected'; ?>>
                <?= htmlspecialchars($user['username']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Module</label>
    <select name="module" required>
        <?php foreach ($modules as $module): ?>
            <option value="<?= $module['id']; ?>"
                <?php if ($module['id'] == $post['module_id']) echo 'selected'; ?>>
                <?= htmlspecialchars($module['module_name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="submit" name="submit" value="Save">

</form>
