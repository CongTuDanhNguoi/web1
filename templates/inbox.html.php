<h2>Inbox</h2>


<div class="actions">
    <a href="compose.php" class="add-btn" style="padding: 10px 15px; margin-bottom: 20px; display: inline-block;">✏️ Compose New Message</a>
</div>


<?php if (count($messages) > 0): ?>
    <table>
        <tr>
            <th>Sender</th>
            <th>Subject</th>
            <th>Content</th>
            <th>Received Time</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($messages as $msg): ?>
        <tr>
            <td><strong><?= htmlspecialchars($msg['sender_name']) ?></strong></td>
            <td>
                <a href="/COMP1841/Coursework/admin/read_message.php?id=<?= $msg['id'] ?>" style="color: #1F4E79; text-decoration: none; font-weight: bold;">
                    <?= htmlspecialchars($msg['title']) ?>
                </a>
            </td>
            <td><?= htmlspecialchars($msg['content']) ?></td>
            <td><?= $msg['sent_at'] ?></td>
            <td>
                <!-- Delete message button with confirmation warning -->
                <a href="delete_message.php?id=<?= $msg['id'] ?>" 
                   onclick="return confirm('Are you sure you want to delete this message?');" 
                   style="background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px;">
                   Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <div class="post">
        <p>Your inbox is currently empty.</p>
    </div>
<?php endif; ?>