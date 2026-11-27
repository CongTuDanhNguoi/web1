<h2>Message Details</h2>

<div class="post">
    <h3><?= htmlspecialchars($message['title']) ?></h3>
    
    <p class="info" style="border-bottom: 1px solid #ddd; padding-bottom: 10px;">
        From: <strong><?= htmlspecialchars($message['sender_name']) ?></strong> 
        | Sent at: <strong><?= $message['sent_at'] ?></strong>
    </p>
    
    <p style="margin-top: 15px; line-height: 1.6;">
        <?= nl2br(htmlspecialchars($message['content'])) ?>
    </p>

    <div class="actions" style="margin-top: 25px;">
        <a href="inbox.php" style="background: #6c757d; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px;">⬅ Back to Inbox</a>
    </div>
</div>