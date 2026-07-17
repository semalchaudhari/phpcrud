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

<style>
    .page-title {
        margin: 0 0 25px;
        color: #333;
        text-align: center;
        font-size: 28px;
        font-weight: 700;
    }

    .user-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 25px;
    }

    .user-card {
        background: #fff;
        border-radius: 10px;
        padding: 25px;
        text-align: center;
        border: 1px solid #ececec;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .05);
        transition: .3s;
    }

    .user-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
    }

    .user-card img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #007bff;
        margin-bottom: 15px;
    }

    .user-card h3 {
        margin: 10px 0 8px;
        color: #333;
        font-size: 20px;
    }

    .user-card p {
        margin: 0;
        color: #666;
        font-size: 15px;
        word-break: break-word;
    }
</style>

<?php if ($result->num_rows > 0) { ?>

    <div class="user-grid">

        <?php while ($row = $result->fetch_assoc()) { ?>

            <div class="user-card">
                <img src="upload/<?php echo htmlspecialchars($row['image']); ?>" alt="Profile">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p><?php echo htmlspecialchars($row['email']); ?></p>
                <a href="dashboard.php?page=update&id=<?php echo $row['uid']; ?>">
                    <button type="button">Edit</button>
                </a>

                <form action="pages/deleteprocess.php?id=<?php echo htmlspecialchars($row['uid']); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">

                    <button type="submit" name="delbtn">Delete</button>

                </form>

            </div>

        <?php } ?>

    </div>

<?php } else { ?>

    <p style="text-align:center;">No other users found.</p>

<?php } ?>