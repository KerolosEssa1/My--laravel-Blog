<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once "../core/function.php";

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$user = currentUser();

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$csrf_token = $_POST['csrf_token'] ?? '';

if ($id <= 0 || !csrfCheck($csrf_token)) {
    flashSet("danger", "Invalid delete request.");
    header("Location: index.php");
    exit;
}

// check ownership on the server for every deletion request; admins may delete any post
if (!isAdmin() && !userOwnsPost($id, $user['id'])) {
    flashSet("danger", "You do not have permission to delete this post.");
    header("Location: index.php");
    exit;
}

$existing = getBlogById($id);

$deleted = isAdmin()
    ? deletePostAsAdmin($id)
    : deletePost($id, $user['id']);

if ($deleted) {

    // remove the stored image only after the row is gone
    if ($existing && !empty($existing['image'])) {
        deletePostImageFile($existing['image']);
    }

    flashSet("success", "Post deleted successfully.");
} else {
    flashSet("danger", "Could not delete the post. Please try again.");
}

header("Location: index.php");
exit;
