<?php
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


?>


<div class="delete-card">
    <h2>Delete Account</h2>
    <p class="warning">⚠️ This action cannot be undone.</p>
    <p>Are you sure you want to permanently delete this account?</p>

    <div class="buttons">
        <button type="button" class="cancel-btn" onclick="window.history.back()">Cancel / Go Back</button>

        <form action="pages/deleteprocess.php?id=<?php echo htmlspecialchars($uid); ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this account 1?');">


            <button type="submit" name="delbtn" class="delete-btn">Delete Account</button>
        </form>
    </div>
</div>

<style>
    .delete-card {
        max-width: 500px;
        margin: 40px auto;
        background: #fff;
        padding: 35px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .05);
        text-align: center;
    }

    .delete-card h2 {
        color: #d32f2f;
        margin-bottom: 20px;
    }

    .warning {
        color: #d32f2f;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .buttons {
        margin-top: 30px;
        display: flex;
        justify-content: center;
        gap: 15px;
    }

    .cancel-btn {
        padding: 12px 22px;
        background: #6c757d;
        color: white;
        text-decoration: none;
        border-radius: 6px;
    }

    .cancel-btn:hover {
        background: #555;
    }

    .delete-btn {
        padding: 12px 22px;
        background: #d32f2f;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .delete-btn:hover {
        background: #b71c1c;
    }
</style>