<h2>Edit Module</h2>

<form action="" method="post">
    <input type="hidden" name="id" value="<?= $module['id']; ?>">

    <label>Module Name</label>
    <input type="text" name="module_name" value="<?= htmlspecialchars($module['module_name'], ENT_QUOTES, 'UTF-8'); ?>" required>

    <input type="submit" name="submit" value="Save Changes">
</form>