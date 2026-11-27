<h2>Compose Internal Message</h2>


<?php if (isset($error)): ?>
    <div class="errors"><?= $error ?></div>
<?php endif; ?>


<form action="" method="POST">
    <label for="receiver_id">Send To (Select Recipient):</label>
    <select name="receiver_id" id="receiver_id" required>
        <option value="">-- Select Recipient --</option>
        <?php foreach ($users as $user): ?>
            <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['username']) ?></option>
        <?php endforeach; ?>
    </select>


    <label for="title">Message Subject:</label>
    <input type="text" id="title" name="title" required>


    <label for="content">Message Content:</label>
    <textarea id="content" name="content" rows="6" required></textarea>


    <button type="submit" class="add-btn">Send Message</button>
    
    <div style="margin-top: 15px;">
        <a href="inbox.php" style="color: #1F4E79; text-decoration: none;">⬅ Back to Inbox</a>
    </div>
</form>