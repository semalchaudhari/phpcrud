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
$selectedHobbies = [];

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
            $errors['file'] = "Invalid file type. Only JPG and PNG allowed.";
        }

        $fileName = $_FILES['file']['name'];
        $tmpName = $_FILES['file']['tmp_name'];
        $newfileloc = time() . "_" . $fileName;

        if (count($errors) == 0) {
            if (move_uploaded_file($tmpName, "upload/" . $newfileloc)) {
                $hobbies_str = implode(", ", $selectedHobbies);

                $genderValue = ($gender == "male") ? 0 : 1;

                try {

                    $stmt = $conn->prepare("
        INSERT INTO user(name,email,password,mobile,gender,hobbies,city,address,image)
        VALUES (?,?,?,?,?,?,?,?,?)
    ");

                    $stmt->bind_param(
                        "sssssssss",
                        $name,
                        $email,
                        $hashpassword,
                        $mobile,
                        $gender,
                        $hobbies_str,
                        $city,
                        $address,
                        $newfileloc
                    );

                    $stmt->execute();

                    header("Location: loginform.php");
                    exit();
                } catch (mysqli_sql_exception $e) {

                    if ($e->getCode() == 1062) {
                        $errors['email'] = "Email already exists.";
                    } else {
                        $errors['db'] = $e->getMessage();
                    }
                }
            } else {
                $errors['upload'] = "Failed to upload file.";
            }
        }
    } else {
        $errors['file'] = "Please upload an image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .form-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-top: 0;
            margin-bottom: 20px;
        }


        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            width: 100%;
            padding: 10px;
            padding-right: 45px;
            /* Space for eye icon */
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 14px;
        }

        .password-wrapper input:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 4px rgba(0, 123, 255, 0.2);
        }

        #togglePassword {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            font-size: 16px;
            transition: color 0.2s;
        }

        #togglePassword:hover {
            color: #007bff;
        }


        /* Error Box Styling */
        .error-box {
            background-color: #fee2e2;
            border: 1px solid #ef4444;
            color: #b91c1c;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .error-box ul {
            margin: 0;
            padding-left: 20px;
            font-size: 14px;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #444;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 14px;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        select:focus,
        textarea:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 4px rgba(0, 123, 255, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .inline-group {
            display: flex;
            gap: 15px;
            align-items: center;
            font-size: 14px;
            color: #444;
        }

        .inline-group label {
            font-weight: normal;
            display: inline-flex;
            align-items: center;
            margin-bottom: 0;
        }

        input[type="file"] {
            font-size: 14px;
            color: #444;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Register</h2>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" value="<?php echo htmlspecialchars($name); ?>">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($email); ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" placeholder="Enter your password" value="<?php echo htmlspecialchars($password); ?>">
                    <i class="fa-solid fa-eye-slash" id="togglePassword"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="mobile">Mobile Number</label>
                <input type="text" id="mobile" name="mobile" placeholder="Enter your mobile number" value="<?php echo htmlspecialchars($mobile); ?>">
            </div>

            <div class="form-group">
                <label>Gender</label>
                <div class="inline-group">
                    <label><input type="radio" name="gender" value="male" <?php if ($gender == "male") echo "checked"; ?>> Male</label>
                    <label><input type="radio" name="gender" value="female" <?php if ($gender == "female") echo "checked"; ?>> Female</label>
                </div>
            </div>

            <div class="form-group">
                <label>Hobbies</label>
                <div class="inline-group">
                    <label><input type="checkbox" name="hobbies[]" value="reading" <?php if (in_array("reading", $selectedHobbies)) echo "checked"; ?>> Reading</label>
                    <label><input type="checkbox" name="hobbies[]" value="writing" <?php if (in_array("writing", $selectedHobbies)) echo "checked"; ?>> Writing</label>
                    <label><input type="checkbox" name="hobbies[]" value="swimming" <?php if (in_array("swimming", $selectedHobbies)) echo "checked"; ?>> Swimming</label>
                </div>
            </div>

            <div class="form-group">
                <label for="city">City</label>
                <select id="city" name="city">
                    <option value="">Select City</option>
                    <option value="surat" <?php if ($city == "surat") echo "selected"; ?>>Surat</option>
                    <option value="ahmedabad" <?php if ($city == "ahmedabad") echo "selected"; ?>>Ahmedabad</option>
                    <option value="rajkot" <?php if ($city == "rajkot") echo "selected"; ?>>Rajkot</option>
                    <option value="patan" <?php if ($city == "patan") echo "selected"; ?>>Patan</option>
                    <option value="vapi" <?php if ($city == "vapi") echo "selected"; ?>>Vapi</option>
                    <option value="jamnagar" <?php if ($city == "jamnagar") echo "selected"; ?>>Jamnagar</option>
                </select>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" placeholder="Enter your address"><?php echo htmlspecialchars($address); ?></textarea>
            </div>

            <div class="form-group">
                <label for="file">Profile Image</label>
                <input type="file" id="file" name="file">
            </div>

            <input type="submit" value="Submit">
            <a href="./loginform.php">already have an account?login </a>
        </form>
    </div>
     <script>
        const passwordInput = document.getElementById("password");
        const togglePassword = document.getElementById("togglePassword");

        togglePassword.addEventListener("click", function() {

            if (passwordInput.type === "password") {
                passwordInput.type = "text";

                togglePassword.classList.remove("fa-eye-slash");
                togglePassword.classList.add("fa-eye");
            } else {
                passwordInput.type = "password";

                togglePassword.classList.remove("fa-eye");
                togglePassword.classList.add("fa-eye-slash");
            }

        });
    </script>
</body>

</html>