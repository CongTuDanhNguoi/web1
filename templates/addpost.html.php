
<form action="" method="POST" enctype="multipart/form-data">

    <label for="title">Title:</label>
    <input type="text" name="title" id="title" required>

    <label for="content">Content:</label>
    <textarea name="content" id="content" rows="5" required></textarea>

    <!-- Upload post image -->
    <label for="image">Post Image:</label>
    <input type="file" name="image" id="image" accept="image/*" required>

    <label for="user">User:</label>
    <select name="user" id="user" required>
        <option value="" disabled selected>-- Select a User --</option>
        <?php foreach ($users as $user): ?>
            <option value="<?= $user['id'] ?>">
                <?= htmlspecialchars($user['username']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="module">Module:</label>
    <select name="module" id="module" required>
        <option value="" disabled selected>-- Select a Module --</option>
        <?php foreach ($modules as $module): ?>
            <option value="<?= $module['id'] ?>">
                <?= htmlspecialchars($module['module_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="submit" value="Add New Post">
</form>

