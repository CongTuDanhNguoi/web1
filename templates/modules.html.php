<div class="add_post">   
    <a href="addmodule.php" class="add-btn">Add New Module</a>
</div>

<h2>Manage Modules</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Module Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($modules as $module): ?>
        <tr>
            <td><?= $module['id'] ?></td>
            <td><?= htmlspecialchars($module['module_name']) ?></td>
            <td class="action">
                <a href="editmodule.php?id=<?= $module['id'] ?>" style="background: #28a745;">Edit</a>
                <a href="module.php?action=delete&id=<?= $module['id'] ?>" style="background: #dc3545;" onclick="return confirm('Bạn có chắc chắn muốn xóa module này? Mọi bài viết thuộc module này cũng sẽ bị xóa theo.');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>