<?php
session_start();

// header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
// header("Pragma: no-cache");
// header("Expires: 0");

if (!isset($_SESSION['id'])) {
    header("Location: loginform.php");
    exit();
}
require_once 'dbconn.php';

// 1. Grab the page from the URL. If empty, default to 'home'
$page = $_GET['page'] ?? 'home';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My App - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        /* --- CSS RESET & BASE VARIABLES --- */
        :root {
            --primary: #0f172a;
            /* Dark slate for sidebar */
            --primary-hover: #1e293b;
            /* Slightly lighter for hover */
            --accent: #3b82f6;
            /* Blue for active states/buttons */
            --bg-color: #f1f5f9;
            /* Light gray for main content area */
            --text-main: #334155;
            /* Dark gray text */
            --text-light: #94a3b8;
            --white: #ffffff;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            height: 100vh;
            overflow: hidden;
            visibility: hidden;
            /* Prevents whole page from scrolling */
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px;
            background-color: var(--primary);
            color: var(--white);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 24px;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
            color: var(--accent);
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            padding: 20px 0;
            gap: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;

            color: var(--text-light);
            text-decoration: none;
            padding: 15px 24px;
            font-size: 16px;
            font-weight: 500;

            transition: all .2s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-menu a i {
            width: 22px;
            text-align: center;
            font-size: 18px;
        }

        .sidebar-menu a:hover {
            background-color: var(--primary-hover);
            color: var(--white);
        }

        .sidebar-menu a.active {
            background-color: var(--primary-hover);
            color: var(--white);
            border-left-color: var(--accent);
        }

        .sidebar-menu a i {
            width: 22px;
            min-width: 22px;
            font-size: 18px;
            text-align: center;
            color: inherit;
        }

        /* --- MAIN LAYOUT (RIGHT SIDE) --- */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* --- TOP NAVBAR --- */
        .top-navbar {
            height: 70px;
            background-color: var(--white);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            /* Pushes content to the right */
            padding: 0 30px;
            z-index: 10;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent);
        }

        .user-profile span {
            font-weight: 600;
            font-size: 15px;
        }

        .logout-btn {
            padding: 8px 16px;
            background-color: #ef4444;
            /* Red */
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .logout-btn:hover {
            background-color: #dc2626;
        }

        /* --- DYNAMIC CONTENT AREA --- */
        .content-area {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
            /* Allows scrolling only within the content area */
        }

        /* Optional Alert Message Styling */
        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #34d399;
        }
    </style>
    <script>
        window.addEventListener("pageshow", function(event) {

            const backForward =
                event.persisted ||
                performance.getEntriesByType("navigation")[0]?.type === "back_forward";

            if (backForward) {
                location.reload();
            } else {
                document.body.style.visibility = "visible";
            }

        });
    </script>
</head>


<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            My App
        </div>
        <nav class="sidebar-menu">
            <a href="dashboard.php?page=home" class="<?php echo $page == 'home' ? 'active' : ''; ?>">
                <i class="fa-solid fa-house"></i>
                <span>home</span>
            </a>
            <a href="dashboard.php?page=users" class="<?php echo $page == 'users' ? 'active' : ''; ?>">
                <i class="fa-solid fa-users"></i>
                <span>Other Users</span>
            </a>
            <a href="dashboard.php?page=changepassword" class="<?php echo $page == 'changepassword' ? 'active' : ''; ?>">
                <i class="fa-solid fa-key"></i>
                <span>Change Password</span>
            </a>
            <a href="dashboard.php?page=update" class="<?php echo $page == 'updateprofile' ? 'active' : ''; ?>">
                <i class="fa-solid fa-user-pen"></i>
                <span>Update Profile</span>
            </a>
            <a href="dashboard.php?page=delete" class="<?php echo $page == 'delete' ? 'active' : ''; ?>">
                <i class="fa-solid fa-trash-can"></i>
                <span>Delete Account</span>
            </a>
        </nav>
    </aside>

    <div class="main-wrapper">

        <header class="top-navbar">
            <div class="user-profile">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <img id="profilepic" src="upload/<?php echo htmlspecialchars($_SESSION['image']); ?>" alt="Profile">

                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </header>

        <main class="content-area">

            <?php
            // Display optional success messages sent via query string
            if (isset($_GET['msg'])) {
                echo '<div class="alert-success">' . htmlspecialchars($_GET['msg']) . '</div>';
            }

            // The PHP Traffic Cop
            switch ($page) {
                case 'users':
                    include('pages/users.php');
                    break;
                case 'update':
                    include('pages/updateform.php');
                    break;
                case 'delete':
                    include('pages/delete.php');
                    break;
                case 'changepassword':
                    include('pages/changepassword.php');
                    break;
                case 'home':
                default:
                    include('pages/home.php');
                    break;
            }
            ?>

        </main>
    </div>
<script>
    // Handle profile picture error
    const profilePic = document.getElementById("profilepic");
    profilePic.addEventListener("click", function () {
        window.location.href = "dashboard.php?page=home";
    })

</script>

</body>

</html>