<?php

$errors = [];
// session_start();
// require_once '../dbconn.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../loginform.php");
    exit();
}

$uid = $_SESSION['id'];

if (isset($_GET['id'])) {
    // 2. If we are just loading the page, grab the ID from the URL
    $uid = $_GET['id'];
}

$_SESSION['update_uid'] = $uid; // Store the uid in the session for later use




$stmt = $conn->prepare("SELECT * FROM user WHERE uid = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$gender = ($row['gender'] == 0) ? "male" : "female";
$selectedHobbies = $_POST['hobbies'] ?? explode(", ", $row['hobbies']); // Convert string to array if not set
$city = $row['city'];
$image = $row['image'];


// Check if there is an error in the URL and display it in red
if (isset($_GET['error'])) {
    echo '<div style="background-color: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 4px; margin-bottom: 15px;">' 
         . htmlspecialchars($_GET['error']) . 
         '</div>';
}

// Check if there is a success message in the URL and display it in green
if (isset($_GET['success'])) {
    echo '<div style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 4px; margin-bottom: 15px;">' 
         . htmlspecialchars($_GET['success']) . 
         '</div>';
}



?>

<style>
    .update-title {
        margin-top: 0;
        margin-bottom: 25px;
        color: #333;
        text-align: center;
    }

    .form-container {
        max-width: 700px;
        margin: auto;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #444;
    }

    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group input[type="password"],
    .form-group input[type="file"],
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dcdcdc;
        border-radius: 6px;
        font-size: 15px;
        box-sizing: border-box;
        transition: .3s;
        background: #fff;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, .15);
    }

    .inline-group {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
    }

    .inline-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        margin-bottom: 0;
    }

    .error-box {
        background: #ffebee;
        color: #c62828;
        border-left: 4px solid #c62828;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .error-box ul {
        margin: 0;
        padding-left: 18px;
    }

    input[type="submit"] {
        background: #007bff;
        color: #fff;
        border: none;
        padding: 12px 25px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: .3s;
    }

    input[type="submit"]:hover {
        background: #0056b3;
    }

    @media(max-width:768px) {
        .inline-group {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>


<div class="form-container">
    <h2 class="update-title">Update Profile</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="pages/updateprocess.php?id=<?php echo $uid; ?>" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" value="<?php echo htmlspecialchars($row['name']); ?>">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" readonly value="<?php echo htmlspecialchars($row['email']); ?>">
        </div>


        <div class="form-group">
            <label for="mobile">Mobile Number</label>
            <input type="text" id="mobile" name="mobile" placeholder="Enter your mobile number" value="<?php echo htmlspecialchars($row['mobile']); ?>">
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
            <textarea id="address" name="address" placeholder="Enter your address"><?php echo htmlspecialchars($row['address']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="file">Profile Image</label>
            <input type="file" id="file" name="file">
        </div>

        <button type="submit">Save Changes</button>
    </form>
    <?php if (isset($_GET['id'])): ?>

        <a href="dashboard.php?page=users">
            <button type="button">Cancel / Go Back</button>
        </a>
    <?php endif; ?>

</div>