<?php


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

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<style>
    .password-container {
        max-width: 500px;
        margin: 0 auto;
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .password-title {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
    }

    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper input {
        width: 100%;
        padding-right: 45px;
        box-sizing: border-box;
    }

    .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #777;
    }

    .toggle-password:hover {
        color: #333;
    }

    .submit-btn {
        width: 100%;
        padding: 10px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        margin-top: 10px;
    }

    .submit-btn:hover {
        background-color: #0056b3;
    }
</style>

<div class="password-container">
    <h2 class="password-title">Change Password</h2>

    <form action="pages/changepasswordprocess.php?id=<?php echo htmlspecialchars($_SESSION['id']); ?>" method="POST">
        <div class="form-group">
            <label for="current_password">Current Password</label>

            <div class="password-wrapper">
                <input type="password" id="current_password" name="current_password" placeholder="Enter current password" required>
                <i class="fa-solid fa-eye-slash toggle-password"></i>
            </div>
        </div>

        <div class="form-group">
            <label for="new_password">New Password</label>

            <div class="password-wrapper">
                <input type="password" id="new_password" name="new_password" placeholder="Enter new password" required>
                <i class="fa-solid fa-eye-slash toggle-password"></i>
            </div>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm New Password</label>

            <div class="password-wrapper">
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
                <i class="fa-solid fa-eye-slash toggle-password"></i>
            </div>
        </div>

        <input type="submit" class="submit-btn" name="changepasswordbtn" value="Change Password">
    </form>
    <script>
        const toggles = document.querySelectorAll(".toggle-password");

        toggles.forEach(toggle => {
            toggle.addEventListener("click", function() {

                // Find the input inside the same password wrapper
                const input = this.previousElementSibling;

                if (input.type === "password") {
                    input.type = "text";
                    this.classList.remove("fa-eye-slash");
                    this.classList.add("fa-eye");
                } else {
                    input.type = "password";
                    this.classList.remove("fa-eye");
                    this.classList.add("fa-eye-slash");
                }
            });
        });
    </script>
</div>