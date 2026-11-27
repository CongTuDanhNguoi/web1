<?php

function query($pdo, $sql, $parameters = [])
{
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}

function allPosts($pdo)
{
    $sql = "SELECT
                posts.id,
                posts.title,
                posts.content,
                posts.image,
                users.username,
                modules.module_name,
                posts.user_id,
                posts.module_id
            FROM posts
            JOIN users ON posts.user_id = users.id
            JOIN modules ON posts.module_id = modules.id
            ORDER BY posts.id DESC";

    return query($pdo, $sql);
}

function getPost($pdo, $id)
{
    $sql = "SELECT * FROM posts WHERE id = :id";
    $post = query($pdo, $sql, ['id' => $id]);
    return $post->fetch();
}

function deleteMessage($pdo, $id, $receiver_id)
{
    $sql = "DELETE FROM messages WHERE id = :id AND receiver_id = :receiver_id";
    query($pdo, $sql, [
        'id' => $id,
        'receiver_id' => $receiver_id
    ]);
}

function insertPost($pdo, $title, $content, $image, $user_id, $module_id)
{
    $sql = "INSERT INTO posts (title, content, image, user_id, module_id)
            VALUES (:title, :content, :image, :user_id, :module_id)";

    query($pdo, $sql, [
        'title' => $title,
        'content' => $content,
        'image' => $image,
        'user_id' => $user_id,
        'module_id' => $module_id
    ]);
}

function updatePost($pdo, $id, $title, $content, $image, $user_id, $module_id)
{
    $sql = "UPDATE posts
            SET
                title = :title,
                content = :content,
                image = :image,
                user_id = :user_id,
                module_id = :module_id
            WHERE id = :id";

    query($pdo, $sql, [
        'id' => $id,
        'title' => $title,
        'content' => $content,
        'image' => $image,
        'user_id' => $user_id,
        'module_id' => $module_id
    ]);
}

function deletePost($pdo, $id)
{
    $sql = "DELETE FROM posts WHERE id = :id";
    query($pdo, $sql, ['id' => $id]);
}

function allUsers($pdo)
{
    $sql = "SELECT * FROM users";
    return query($pdo, $sql)->fetchAll();
}

function getUser($pdo, $id)
{
    $sql = "SELECT * FROM users WHERE id = :id";
    $user = query($pdo, $sql, ['id' => $id]);
    return $user->fetch();
}

function insertUser($pdo, $username, $email)
{
    $sql = "INSERT INTO users SET username = :username, email = :email";

    query($pdo, $sql, [
        'username' => $username,
        'email' => $email
    ]);
}

function updateUser($pdo, $id, $username, $email)
{
    $sql = "UPDATE users SET username = :username, email = :email WHERE id = :id";

    query($pdo, $sql, [
        'id' => $id,
        'username' => $username,
        'email' => $email
    ]);
}

function deleteUser($pdo, $id)
{
    $sql = "DELETE FROM users WHERE id = :id";
    query($pdo, $sql, ['id' => $id]);
}

function allModules($pdo)
{
    $sql = "SELECT * FROM modules";
    return query($pdo, $sql)->fetchAll();
}

function getModule($pdo, $id)
{
    $sql = "SELECT * FROM modules WHERE id = :id";
    $module = query($pdo, $sql, ['id' => $id]);
    return $module->fetch();
}

function insertModule($pdo, $module_name)
{
    $sql = "INSERT INTO modules SET module_name = :module_name";

    query($pdo, $sql, [
        'module_name' => $module_name
    ]);
}

function updateModule($pdo, $id, $module_name)
{
    $sql = "UPDATE modules SET module_name = :module_name WHERE id = :id";

    query($pdo, $sql, [
        'id' => $id,
        'module_name' => $module_name
    ]);
}

function deleteModule($pdo, $id)
{
    $sql = "DELETE FROM modules WHERE id = :id";
    query($pdo, $sql, ['id' => $id]);
}

?>