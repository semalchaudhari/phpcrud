<?php

session_start();
require_once "dbconn.php";

header("Content-Type: application/json");



$loggedInUserId = 2;

$stmt = $conn->prepare("
    SELECT
        uid,
        name,
        email,
        mobile,
        gender,
        hobbies,
        city,
        address,
        image
    FROM user
    WHERE uid != ?
");

$stmt->bind_param("i", $loggedInUserId);
$stmt->execute();

$result = $stmt->get_result();

$users = [];

while ($row = $result->fetch_assoc()) {

    // Optional: Convert gender to text
    $row['gender'] = ($row['gender'] == 0) ? "Male" : "Female";

    // Optional: Convert hobbies string to array
    $row['hobbies'] = explode(", ", $row['hobbies']);

    $users[] = $row;
}

echo json_encode([
    "success" => true,
    "count" => count($users),
    "users" => $users
], JSON_PRETTY_PRINT);  