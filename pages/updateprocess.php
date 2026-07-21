<?php

$errors = [];
session_start();
require_once '../dbconn.php';



$uid = $_SESSION['id'];

if (isset($_GET['id'])) {
    // 2. If we are just loading the page, grab the ID from the URL
    $uid = $_GET['id'];
}




$stmt = $conn->prepare("SELECT * FROM user WHERE uid = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$gender = ($row['gender'] == 0) ? "male" : "female";
$selectedHobbies = $_POST['hobbies'] ?? explode(", ", $row['hobbies']); // Convert string to array if not set
$city = $row['city'];
$image = $row['image'];





if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $target_uid = $uid; // Use the provided uid or fallback to session uid
    $name = $_POST['name'] ?? "";
    $email = $_POST['email'] ?? "";
    $mobile = $_POST['mobile'] ?? "";
    $gender = $_POST['gender'] ?? "";
    $selectedHobbies = $_POST['hobbies'] ?? [];
    $city = $_POST['city'] ?? "";
    $address = $_POST['address'] ?? "";

    if (!preg_match("/^[A-Za-z]+(?: [A-Za-z]+)*$/", $name)) {
        header("Location: ../dashboard.php?page=update&id=" . $target_uid . "&error=Invalid name.");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../dashboard.php?page=update&id=" . $target_uid . "&error=Invalid email.");
        exit();
    }

    // 2. THE FIX: Check if email exists, BUT ignore this specific user's ID
    $checkStmt = $conn->prepare("SELECT uid FROM user WHERE email = ? AND uid != ?");

    // We now bind TWO parameters: the string (email) and the integer (uid)
    $checkStmt->bind_param("si", $email, $target_uid);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        // If we get a result here, it means someone ELSE is using this email!
        header("Location: ../dashboard.php?page=update&id=" . $target_uid . "&error=Email already exists.");
        exit();
    }

    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        header("Location: ../dashboard.php?page=update&id=" . $target_uid . "&error=Invalid mobile number.");
        exit();
    }

    if (!isset($_POST['gender'])) {
        header("Location: ../dashboard.php?page=update&id=" . $target_uid . "&error=Please select gender.");
        exit();
    }

    if (!isset($_POST['hobbies']) || count($_POST['hobbies']) == 0) {
        header("Location: ../dashboard.php?page=update&id=" . $target_uid . "&error=Please select at least one hobby.");
        exit();
    }

    if (!isset($_POST['city']) || empty($_POST['city'])) {
        header("Location: ../dashboard.php?page=update&id=" . $target_uid . "&error=Please select a city.");
        exit();
    }

    if (!isset($_POST['address']) || empty(trim($_POST['address']))) {
        header("Location: ../dashboard.php?page=update&id=" . $target_uid . "&error=Please enter an address.");
        exit();
    }



    if (isset($_FILES['file']) && $_FILES['file']['error'] != UPLOAD_ERR_NO_FILE) {
        $maxSize = 2 * 1024 * 1024;

        if ($_FILES['file']['size'] > $maxSize) {
            $errors['file'] = "File too large";
        }

        $allowedTypes = [
            "image/jpeg",
            "image/png",
            "image/jpg"
        ];

        if (!in_array($_FILES['file']['type'], $allowedTypes)) {
            header("Location: ../dashboard.php?page=update&id=" . $target_uid . "&error=Invalid file type. Only JPG and PNG allowed.");
            exit();
        }

        if (count($errors) == 0) {

            $fileName = $_FILES['file']['name'];
            $tmpName = $_FILES['file']['tmp_name'];
            $newfileloc = time() . "_" . $fileName;

            move_uploaded_file($tmpName, "../upload/" . $newfileloc);
        } else {
            $newfileloc = $image; // Keep the existing image if no new file is uploaded
        }
    } else {
        $newfileloc = $image; // Keep the existing image if no new file is uploaded
    }


    if (count($errors) == 0) {
        $hobbies_str = implode(", ", $selectedHobbies);

        $genderValue = ($gender == "male") ? 0 : 1;

        try {

            $stmt = $conn->prepare("
        UPDATE user SET name = ?, email = ?, mobile = ?, gender = ?, hobbies = ?, city = ?, address = ?, image = ?
        WHERE uid = ?
    ");
            $stmt->bind_param(
                "ssssssssi",
                $name,
                $email,
                $mobile,
                $genderValue,
                $hobbies_str,
                $city,
                $address,
                $newfileloc,
                $target_uid
            );

            $stmt->execute();


            // AJAX SUCCESS HANDLER
            if ($target_uid == $_SESSION['id']) {
                // Update session variables because the logged-in user updated their own profile
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                $_SESSION['image'] = $newfileloc;

                header("Location: ../dashboard.php?page=home&success=Profile updated successfully.");
                exit();
            }

            header("Location: ../dashboard.php?page=users");
            exit();
        } catch (mysqli_sql_exception $e) {

            $errors['db'] = $e->getMessage();
        }
    }
}
