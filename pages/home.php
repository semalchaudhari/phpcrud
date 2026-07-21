<?php
// session_start();
// require_once '../dbconn.php';

// Security check: Ensure the user is actually logged in

if (!isset($_SESSION['name'])) {
    echo "<div style='color: red; padding: 20px;'>Error: Unauthorized Access.</div>";
    exit();
}


$id = $_SESSION['id'];
$userName = $_SESSION['name'];

// Query the database to get all information for the logged-in user
$stmt = $conn->prepare("SELECT email, mobile, gender, hobbies, city, address, image FROM user WHERE uid = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    // Format the image path, fallback to default if empty
    $userImage = !empty($user['image']) ? "upload/" . htmlspecialchars($_SESSION['image']) : "default.png";
} else {
    echo "<div style='color: red; padding: 20px;'>Error: User profile not found in database.</div>";
    exit();
}
$stmt->close();
?>

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<style>
    .profile-container {
        background: #ffffff;
        border-radius: 8px;
        padding: 10px;
    }

    /* Top Section with Image and Name */
    .profile-header {
        display: flex;
        align-items: center;
        gap: 25px;
        margin-bottom: 30px;
        padding-bottom: 25px;
        border-bottom: 1px solid #eaeaea;
    }

    .profile-header img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #f0f2f5;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .profile-header h2 {
        margin: 0 0 5px 0;
        color: #333;
        font-size: 26px;
    }

    .profile-header p {
        margin: 0;
        color: #777;
        font-size: 15px;
    }

    /* Grid for User Information */
    .profile-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        margin-left: auto;
        flex-direction: column;
        
    }

    .action-buttons a {
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 5px;
        color: black;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-direction: row;
    }


    /* Individual Info Boxes */
    .info-box {
        background: #f8f9fa;
        padding: 16px 20px;
        border-radius: 8px;
        border: 1px solid #eaeaea;
        transition: background 0.3s ease;
    }

    .info-box:hover {
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }

    .info-box label {
        display: block;
        font-size: 12px;
        text-transform: uppercase;
        color: #888;
        font-weight: 600;
        margin-bottom: 6px;
        letter-spacing: 0.5px;
    }

    .info-box .value {
        font-size: 15px;
        color: #333;
        font-weight: 500;
        line-height: 1.5;
    }

    /* Utility classes to make certain boxes take full width */
    .full-width {
        grid-column: 1 / -1;
    }
</style>

<div class="profile-container">
    
    <div class="profile-header">
        <img src="<?php echo $userImage; ?>" alt="Profile Picture">
        <div>
            <h2><?php echo htmlspecialchars($userName); ?></h2>
            <p>UID: <?php echo $_SESSION['id']; ?></p>
            <p>Personal Account Overview</p>
        </div>
        <div class="action-buttons" style="margin-left: auto; display: flex; gap: 10px;">
            <a href="dashboard.php?page=update" class="btn btn-primary" style="margin-right: 10px;">
                <i class="fa-solid fa-user-pen"  title="Edit your profile"></i> 
            </a>
            <a href="dashboard.php?page=delete" class="btn btn-danger">
                <i class="fa-solid fa-trash-can" title="Delete your account"></i> 
            </a>
        </div>
    </div>

    <div class="profile-details">
        
        <div class="info-box">
            <label>Email Address</label>
            <div class="value"><?php echo htmlspecialchars($user['email']); ?></div>
        </div>

        <div class="info-box">
            <label>Mobile Number</label>
            <div class="value"><?php echo htmlspecialchars($user['mobile']); ?></div>
        </div>

        <div class="info-box">
            <label>Gender</label>
            <div class="value"><?php echo ucfirst(htmlspecialchars($user['gender'] == 0 ? 'male' : 'female')); ?></div>
        </div>

        <div class="info-box">
            <label>City</label>
            <div class="value"><?php echo ucfirst(htmlspecialchars($user['city'])); ?></div>
        </div>

        <div class="info-box full-width">
            <label>Hobbies</label>
            <div class="value"><?php echo htmlspecialchars($user['hobbies']); ?></div>
        </div>

        <div class="info-box full-width">
            <label>Full Address</label>
            <div class="value"><?php echo nl2br(htmlspecialchars($user['address'])); ?></div>
        </div>

    </div>
</div>