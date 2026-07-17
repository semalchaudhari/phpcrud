<?php
session_start();
require_once '../dbconn.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../loginform.php");
    exit();
}


$uid = $_SESSION['id'];

if (isset($_GET['id'])) {
    // 2. If we are just loading the page, grab the ID from the URL
    $uid = $_GET['id'];
}




if ($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_GET['delbtn'])) {
    $stmt = $conn->prepare("DELETE FROM user WHERE uid = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();

    if ($uid == $_SESSION['id']) {
        session_destroy();
        // Tell JS that the logged-in user is gone
        header("Location: ../loginform.php?deleted=true");
        exit();
    } else {
        // Tell JS that someone else was deleted
        header("Location: ../dashboard.php?page=users&deleted=true");
        exit();
    }
}
?>