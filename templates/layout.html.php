<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="/COMP1841/CourseWork/style.css">
</head>
<body>
    <header><h1>University Post Database</h1></header>
    <nav>
        <ul>
            <li><a href = "/COMP1841/CourseWork/index.php">Home</a></li>
            <li><a href = "/COMP1841/CourseWork/admin/post.php">Post</a></li>
            <li><a href = "/COMP1841/CourseWork/admin/addpost.php">Add post</a></li>
        </ul>
    </nav>
    <main>
        <?=$output?>
    </main>
    <footer>&copy; IJDB 2023</footer>
</body>
</html>