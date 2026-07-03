<?php

/**
 * Execute a SQL query
 */
function query($pdo, $sql, $parameters = [])
{
    $query = $pdo->prepare($sql);
    $query->execute($parameters);

    return $query;
}


/**
 * Get all posts
 */
function allPosts($pdo)
{
    $sql = "SELECT
                posts.id,
                posts.title,
                posts.content,
                users.username,
                modules.module_name,
                posts.user_id,
                posts.module_id
            FROM posts
            JOIN users
                ON posts.user_id = users.id
            JOIN modules
                ON posts.module_id = modules.id
            ORDER BY posts.id DESC";

    return query($pdo, $sql);
}


/**
 * Get one post by ID
 */
function getPost($pdo, $id)
{
    $sql = "SELECT *
            FROM posts
            WHERE id = :id";

    $post = query($pdo, $sql,
    [
        'id' => $id
    ]);

    return $post->fetch();
}


/**
 * Insert new post
 */
function insertPost($pdo, $title, $content, $user, $module)
{
    $sql = "INSERT INTO posts
            SET
                title = :title,
                content = :content,
                user_id = :user,
                module_id = :module";

    query($pdo, $sql,
    [
        'title' => $title,
        'content' => $content,
        'user' => $user,
        'module' => $module
    ]);
}


/**
 * Update existing post
 */
function updatePost($pdo, $id, $title, $content, $user, $module)
{
    $sql = "UPDATE posts
            SET
                title = :title,
                content = :content,
                user_id = :user,
                module_id = :module
            WHERE id = :id";

    query($pdo, $sql,
    [
        'id' => $id,
        'title' => $title,
        'content' => $content,
        'user' => $user,
        'module' => $module
    ]);
}


/**
 * Delete post
 */
function deletePost($pdo, $id)
{
    $sql = "DELETE FROM posts
            WHERE id = :id";

    query($pdo, $sql,
    [
        'id' => $id
    ]);
}


/**
 * Get all users
 */
function allUsers($pdo)
{
    $sql = "SELECT *
            FROM users
            ORDER BY username";

    return query($pdo, $sql);
}


/**
 * Get all modules
 */
function allModules($pdo)
{
    $sql = "SELECT *
            FROM modules
            ORDER BY module_name";

    return query($pdo, $sql);
}


/**
 * Get one user
 */
function getUser($pdo, $id)
{
    $sql = "SELECT *
            FROM users
            WHERE id = :id";

    $user = query($pdo, $sql,
    [
        'id' => $id
    ]);

    return $user->fetch();
}


/**
 * Get one module
 */
function getModule($pdo, $id)
{
    $sql = "SELECT *
            FROM modules
            WHERE id = :id";

    $module = query($pdo, $sql,
    [
        'id' => $id
    ]);

    return $module->fetch();
}


/**
 * Count total posts
 */
function totalPosts($pdo)
{
    $sql = "SELECT COUNT(*) AS total
            FROM posts";

    $result = query($pdo, $sql);

    return $result->fetch()['total'];
}