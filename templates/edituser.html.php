<h2>Edit User</h2>

<form action="" method="post">
    <input type="hidden" name="id" value="<?= $user['id']; ?>">

    <label>Username</label>
    <input type="text" name="username" value="<?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?>" required>

    <input type="submit" name="submit" value="Save Changes">
</form>