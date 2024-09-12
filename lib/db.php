<?php

function getDB(){
    $path = __DIR__ . '/../data/braintech.sqlite';
    if(!is_dir(dirname($path))){
        mkdir(dirname($path), 0755, true);
    }
    $db = new SQLite3($path);
    $db->enableExceptions(true);

    $sql = file_get_contents(__DIR__ . '/../migrations/init.sql');
    $db->exec($sql);

    return $db;
}

function getPosts($limit = 10, $offset = 0){
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM posts ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, SQLITE3_INTEGER);
    $stmt->bindValue(':offset', $offset, SQLITE3_INTEGER);
    $res = $stmt->execute();

    $posts = [];
    while($row = $res->fetchArray(SQLITE3_ASSOC)){
        $posts[] = $row;
    }
    return $posts;
}

function countPosts(){
    $db = getDB();
    return $db->querySingle("SELECT COUNT(*) FROM posts");
}

function getCategories(){
    $db = getDB();
    $res = $db->query("SELECT DISTINCT category FROM posts");
    $categories = [];
    while($row = $res->fetchArray(SQLITE3_ASSOC)){
        $categories[] = $row['category'];
    }
    return $categories;
}

function getPostsByCategory($category, $limit = 10, $offset = 0){
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM posts WHERE category = :category ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':category', $category, SQLITE3_TEXT);
    $stmt->bindValue(':limit', $limit, SQLITE3_INTEGER);
    $stmt->bindValue(':offset', $offset, SQLITE3_INTEGER);
    $res = $stmt->execute();

    $posts = [];
    while($row = $res->fetchArray(SQLITE3_ASSOC)){
        $posts[] = $row;
    }
    return $posts;
}

function getPostBySlug($slug){
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM posts WHERE slug = :slug");
    $stmt->bindValue(':slug', $slug, SQLITE3_TEXT);
    $res = $stmt->execute();
    return $res->fetchArray(SQLITE3_ASSOC);
}

function savePost($title, $slug, $content, $author, $category){
    $db = getDB();

    $title = trim(strip_tags($title));
    $slug = trim(strip_tags($slug));
    $category = trim(strip_tags($category));

    $stmt = $db->prepare("INSERT INTO posts (title, slug, content, author, category) VALUES (:title, :slug, :content, :author, :category)");
    $stmt->bindValue(':title', $title, SQLITE3_TEXT);
    $stmt->bindValue(':slug', $slug, SQLITE3_TEXT);
    $stmt->bindValue(':content', $content, SQLITE3_TEXT);
    $stmt->bindValue(':author', $author, SQLITE3_TEXT);
    $stmt->bindValue(':category', $category, SQLITE3_TEXT);
    return $stmt->execute();
}
