<?php
// IF THE USER IS NOT LOGGED IN AND IS NOT ON THE LOGIN/REGISTER PAGE, REDIRECT THEM TO THE LOGIN PAGE
if (!isset($_SESSION['user_id'])) {
    $current_page = basename($_SERVER['PHP_SELF']);
    if ($current_page != 'login.php' && $current_page != 'register.php') {
        header('Location: /COMP1841/Coursework/login.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="/COMP1841/Coursework/style.css">
</head>
<body>
    <header><h1>University Post Database</h1></header>
    <nav>
    <ul>
        <li><a href="/COMP1841/Coursework/index.php">Home</a></li>
        <li><a href="/COMP1841/Coursework/admin/post.php">Post</a></li>
        <li><a href="/COMP1841/Coursework/admin/module.php">Module</a></li>
        <li><a href="/COMP1841/Coursework/admin/user.php">User</a></li>
        
        <!-- Contact dropdown menu -->
        <li class="dropdown-container">
            <a href="#">Contact ▾</a>
            <ul class="dropdown-menu">
                <li><a href="/COMP1841/Coursework/admin/inbox.php">Inbox (Received)</a></li>
                <li><a href="/COMP1841/Coursework/admin/compose.php">Compose Message (Send)</a></li>
            </ul>
        </li>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <li style="float: right;"><a href="/COMP1841/Coursework/logout.php" style="background-color: #d9534f; color: white; border-radius: 4px;">Logout (<?= htmlspecialchars($_SESSION['username'] ?? '') ?>)</a></li>
        <?php endif; ?>
    </ul>
</nav>
    <main>
        <?=$output?>
    </main>
    <footer>&copy; IJDB 2023</footer>
</body>
</html>