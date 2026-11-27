<div class="add_post">   
    <a href="adduser.php" class="add-btn">Add New User</a>
</div>

<h2>Manage Users</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td class="action">
                <a href="edituser.php?id=<?= $user['id'] ?>" style="background: #28a745;">Edit</a>
                <a href="user.php?action=delete&id=<?= $user['id'] ?>" style="background: #dc3545;" onclick="return confirm('Bạn có chắc chắn muốn xóa user này? Mọi bài viết của user này cũng sẽ bị xóa theo.');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>