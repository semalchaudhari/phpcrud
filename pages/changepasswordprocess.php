<?php
session_start();
require_once '../dbconn.php';

// 1. Ensure the user is actually logged in
if (!isset($_SESSION['id'])) {
    // Redirect to login if they shouldn't be here
    header("Location: ../loginform.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uid = $_SESSION['id'];
    $current_password = $_POST['current_password'] ?? "";
    $new_password = $_POST['new_password'] ?? "";
    $confirm_password = $_POST['confirm_password'] ?? "";

    // 2. Basic Validation
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        header("Location: ../dashboard.php?page=changepassword&error=All fields are required.");
        exit();
    }

    // 3. Fetch the user's current hashed password from the database
    $stmt = $conn->prepare("SELECT password FROM user WHERE uid = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // 4. Verify that the entered current password matches the database hash
    if ($row && !password_verify($current_password, $row['password'])) {
        header("Location: ../dashboard.php?page=changepassword&error=The current password you entered is incorrect.");
        exit();
    } 

    // 5. Validate new password strength
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[^a-zA-Z0-9]).{6,}$/', $new_password)) {
        // We use urlencode() here because this string has spaces and special characters.
        // It makes it safe to pass through a URL!
        $msg = urlencode("New password must be at least 6 characters and contain uppercase, lowercase, and a special character.");
        header("Location: ../dashboard.php?page=changepassword&error=" . $msg);
        exit();
    }

    // 6. Check if passwords match
    if ($new_password !== $confirm_password) {
        header("Location: ../dashboard.php?page=changepassword&error=New passwords do not match.");
        exit();
    }

    // 7. Hash the new password for security
    $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    // 8. Update the database
    $updateStmt = $conn->prepare("UPDATE user SET password = ? WHERE uid = ?");
    $updateStmt->bind_param("si", $new_hashed_password, $uid);

    if ($updateStmt->execute()) {
        // Success!
        header("Location: ../dashboard.php?page=changepassword&success=Password updated successfully.");
        exit();
    } else {
        // Database fail
        header("Location: ../dashboard.php?page=changepassword&error=Database error while updating password.");
        exit();
    }
} else {
    // Kick them out if they tried to visit via URL (GET request)
    header("Location: ../dashboard.php");
    exit();
}
?>