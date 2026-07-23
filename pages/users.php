<?php

// session_start();
// require_once '../dbconn.php';

$id = $_SESSION['id'];

$stmt = $conn->prepare("
    SELECT uid, name, email, image
    FROM user
    WHERE uid != ?
    ORDER BY name ASC
");

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();


?>

<head>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<style>
    .page-title {
        margin: 0 0 30px;
        text-align: center;
        font-size: 30px;
        font-weight: 700;
        color: #222;
    }

    .user-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 24px;
    }

    .user-card {
        background: #fff;
        border-radius: 16px;
        padding: 28px 20px 20px;
        text-align: center;
        border: 1px solid #e8e8e8;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .06);
        transition: all .3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .user-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 16px 32px rgba(0, 0, 0, .12);
    }

    .user-card img {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #0d6efd;
        padding: 3px;
        background: #fff;
        margin-bottom: 18px;
    }

    .user-card h3 {
        margin: 0;
        font-size: 21px;
        font-weight: 600;
        color: #222;
    }

    .user-card p {
        margin: 8px 0 22px;
        color: #666;
        font-size: 15px;
        word-break: break-word;
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 20px;
        margin-top: auto;
    }

    .action-buttons a,
    .action-buttons button {
        background: transparent;
        border: none;
        padding: 0;
        cursor: pointer;
        transition: transform .2s ease;
    }

    .action-buttons a:hover,
    .action-buttons button:hover {
        transform: scale(1.15);
    }

    /* Edit icon */
    .edit-btn {
        color: #2563eb;
        font-size: 24px;
    }

    .edit-btn:hover {
        color: #1d4ed8;
    }

    /* Delete icon */
    .delete-btn {
        color: #dc3545;
        font-size: 22px;
        /* Slightly smaller than edit */
    }

    .delete-btn:hover {
        color: #b91c1c;
    }

    .action-buttons form {
        margin: 0;
    }

    @media (max-width: 576px) {
        .user-grid {
            grid-template-columns: 1fr;
        }

        .user-card {
            padding: 24px 16px 18px;
        }

        .user-card img {
            width: 95px;
            height: 95px;
        }
    }
</style>

<?php if ($result->num_rows > 0) { ?>

    <div class="user-grid">

        <?php while ($row = $result->fetch_assoc()) { ?>

            <div class="user-card">
                <img src="upload/<?php echo htmlspecialchars($row['image']); ?>" alt="Profile">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p><?php echo htmlspecialchars($row['email']); ?></p>
                <div class="action-buttons">
                    <a href="dashboard.php?page=update&id=<?php echo $row['uid']; ?>" class="edit-btn">
                        <i class="fa-solid fa-user-pen"></i>
                    </a>



                    <form action="pages/deleteprocess.php?id=<?php echo htmlspecialchars($row['uid']); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">

                        <button type="submit" class="delete-btn" name="delbtn">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>

                    </form>

                </div>

            </div>

        <?php } ?>

    </div>

<?php } else { ?>

    <p style="text-align:center;">No other users found.</p>

<?php } ?>