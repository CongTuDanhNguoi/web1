<h2>Edit Post</h2>

<form action="" method="post">

    <input type="hidden"
           name="id"
           value="<?= $post['id']; ?>">

    <label>Title</label>

    <input type="text"
           name="title"
           value="<?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>">

    <label>Content</label>

    <textarea name="content" rows="8"><?= htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8'); ?></textarea>

    <label>User</label>

    <select name="user">

        <?php foreach ($users as $user): ?>

        <option
            value="<?= $user['id']; ?>"
            <?php if ($user['id'] == $post['user_id']) echo 'selected'; ?>>

            <?= htmlspecialchars($user['username']); ?>

        </option>

        <?php endforeach; ?>

    </select>

    <label>Module</label>

    <select name="module">

        <?php foreach ($modules as $module): ?>

        <option
            value="<?= $module['id']; ?>"
            <?php if ($module['id'] == $post['module_id']) echo 'selected'; ?>>

            <?= htmlspecialchars($module['module_name']); ?>

        </option>

        <?php endforeach; ?>

    </select>

    <input type="submit"
           name="submit"
           value="Save">

</form>