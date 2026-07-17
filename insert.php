<?php
$name = "";
$email = "";
$password = "";
$mobile = "";
$gender = "";
$hobbies = "";
$city = "";
$address = "";
$errors = [];

require_once 'dbconn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? "";
    $email = $_POST['email'] ?? "";
    $password = $_POST['password'] ?? "";
    $mobile = $_POST['mobile'] ?? "";
    $gender = $_POST['gender'] ?? "";
    $selectedHobbies = $_POST['hobbies'] ?? [];
    $city = $_POST['city'] ?? "";
    $address = $_POST['address'] ?? "";
    $hashpassword = password_hash($password, PASSWORD_DEFAULT);

    if (!preg_match("/^[A-Za-z]+(?: [A-Za-z]+)*$/", $name)) {
        $errors['name'] = "Invalid name";
    }


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email";
    }


    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[^a-zA-Z0-9]).{6,}$/', $password)) {
        $errors['password'] = "Password must be at least 6 characters and contain uppercase, lowercase and special character";
    }


    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $errors['mobile'] = "Invalid mobile number";
    }


    if (!isset($_POST['gender'])) {
        $errors['gender'] = "Please select gender";
    }


    if (!isset($_POST['hobbies']) || count($_POST['hobbies']) == 0) {
        $errors['hobbies'] = "Please select at least one hobby";
    }



    if (isset($_FILES['file'])) {

        $maxSize = 2 * 1024 * 1024;

        if ($_FILES['file']['size'] > $maxSize) {
            echo "File too large ";
            $errors['file'] = "File too large";
        }

        $allowedTypes = [
            "image/jpeg",
            "image/png",
            "image/jpg"
        ];


        if (!in_array($_FILES['file']['type'], $allowedTypes)) {
            echo "Invalid file type";
            $errors['file'] = "Invalid file type";
        }

        $fileName = $_FILES['file']['name'];
        $tmpName = $_FILES['file']['tmp_name'];
        $newfileloc = time() . "_" . $fileName;

        if (count($errors) == 0) {
            if (move_uploaded_file($tmpName, "upload/" . $newfileloc)) {

                echo "Uploaded";

                $hobbies = implode(", ", $selectedHobbies);

                $stmt = $conn->prepare("INSERT INTO user(name, email, password, mobile, gender, hobbies, city, address, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssssss", $name, $email, $hashpassword, $mobile, $gender, $hobbies, $city, $address, $newfileloc);
                $stmt->execute();

                if ($stmt->affected_rows > 0) {
                    header("Location: dashboard.php");
                } else {
                    echo "Error: " . $stmt->error;
                }
            }
        } else {

            if (!empty($errors)) {
                echo "<div style='color:red'>";
                echo "<ul>";

                foreach ($errors as $error) {
                    echo "<li>$error</li>";
                }

                echo "</ul>";
                echo "</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post" enctype="multipart/form-data">
        name:<input type="text" name="name" placeholder="Enter your name" value="<?php echo $name; ?>"><br><br>
        email:<input type="email" name="email" placeholder="Enter your email" value="<?php echo $email; ?>"><br><br>
        password:<input type="password" name="password" placeholder="Enter your password" value="<?php echo $password; ?>"><br><br>
        mobile:<input type="text" name="mobile" placeholder="Enter your mobile number" value="<?php echo $mobile; ?>"><br><br>
        gender:
        <input type="radio" name="gender" value="male" <?php if ($gender == "male") echo "checked";   ?>> Male
        <input type="radio" name="gender" value="female" <?php if ($gender == "female") echo "checked";   ?>> Female
        <br><br>
        <input type="checkbox" name="hobbies[]" value="reading"
            <?php if (in_array("reading", $selectedHobbies)) echo "checked"; ?>>
        Reading

        <input type="checkbox" name="hobbies[]" value="writing"
            <?php if (in_array("writing", $selectedHobbies)) echo "checked"; ?>>
        Writing

        <input type="checkbox" name="hobbies[]" value="swimming"
            <?php if (in_array("swimming", $selectedHobbies)) echo "checked"; ?>>
        Swimming
        <br><br>
        city:
        <select name="city">
            <option value="">Select City</option>
            <option value="surat" <?php if ($city == "surat") echo "selected"; ?>>Surat</option>
            <option value="ahmedabad" <?php if ($city == "ahmedabad") echo "selected"; ?>>Ahmedabad</option>
            <option value="rajkot" <?php if ($city == "rajkot") echo "selected"; ?>>Rajkot</option>
            <option value="patan" <?php if ($city == "patan") echo "selected"; ?>>Patan</option>
            <option value="vapi" <?php if ($city == "vapi") echo "selected"; ?>>Vapi</option>
            <option value="jamnagar" <?php if ($city == "jamnagar") echo "selected"; ?>>Jamnagar</option>
        </select>
        <br><br>
        address:<textarea name="address" placeholder="Enter your address"><?php echo $address; ?></textarea><br><br>
        <input type="file" name="file">

        <input type="submit" value="Submit">

    </form>
</body>

</html>