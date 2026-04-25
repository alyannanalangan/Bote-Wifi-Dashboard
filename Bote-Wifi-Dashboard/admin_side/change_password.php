<?php
session_start();
include "db.php";

/* ===========================
   PROTECT PAGE (FIXED)
   =========================== */
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = ""; // success or error

// ✅ Safely get admin ID
$admin_id = $_SESSION["admin_id"] ?? null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $current_password = $_POST["current_password"] ?? "";
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($new_password !== $confirm_password) {
        $message = "New passwords do not match.";
        $message_type = "error";
    } elseif (!$admin_id) {
        $message = "Session error. Please log in again.";
        $message_type = "error";
    } else {

        // ✅ Get current password hash USING ID
        $stmt = $conn->prepare("SELECT password FROM admins WHERE id = ?");
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();

            // ✅ Verify current password
            if (password_verify($current_password, $admin["password"])) {

                // ✅ Hash & update new password
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

                $stmt2 = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
                $stmt2->bind_param("si", $new_hash, $admin_id);
                $stmt2->execute();

                // ✅ Logout ONLY after successful change
                session_unset();
                session_destroy();

                header("Location: login.php?password_changed=1");
                exit();
            } else {
                $message = "Current password is incorrect.";
                $message_type = "error";
            }
        } else {
            $message = "Admin record not found.";
            $message_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewpoint" content="width=device-width, initial-scale=1.0">
    <title>Bote-Wifi | Change Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container change-password-page">
    <!-- Sidebar -->
    <div class="navigation">
        <ul>
            <li>
                <a href="index.php">
                    <span class="icon"><ion-icon name="wifi-outline"></ion-icon></span>
                    <span class="title"><h2>Bote-Wifi</h2></span>
                </a>
            </li>

            <li>
                <a href="index.php">
                    <span class="icon"><ion-icon name="home-outline"></ion-icon></span>
                    <span class="title">Dashboard</span>
                </a>
            </li>

            <li>
                <a href="admin.php">
                    <span class="icon"><ion-icon name="person-outline"></ion-icon></span>
                    <span class="title">Admin</span>
                </a>
            </li>

            <li class="hovered">
                <a href="change_password.php">
                    <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
                    <span class="title">Change Password</span>
                </a>
            </li>
            <li>
                <a href="search_user.php">
                    <span class="icon"><ion-icon name="search-outline"></ion-icon></span>
                   <span class="title">Search Users</span>
               </a>
            </li>
            <li>
                <a href="logout.php">
                    <span class="icon"><ion-icon name="log-out-outline"></ion-icon></span>
                    <span class="title">Sign Out</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main -->
    <div class="main">
        <div class="topbar">
            <div class="toggle">
                <ion-icon name="menu-outline"></ion-icon>
            </div>
            <div class="logo">
                <img src="logo.png">
            </div>
        </div>

        <div class="details">
            <div class="recentUsers">
                <div class="cardHeader">
                    <h2>Change Password</h2>
                </div>

                <?php if ($message): ?>
                    <p style="padding:10px; color:<?= $message_type === 'success' ? 'green' : 'red'; ?>">
                        <?= $message; ?>
                    </p>
                <?php endif; ?>

                <form method="POST" style="padding: 20px; max-width: 400px;">
                    <label>Current Password</label><br>
                    <input type="password" name="current_password" required><br><br>

                    <label>New Password</label><br>
                    <input type="password" name="new_password" required><br><br>

                    <label>Confirm New Password</label><br>
                    <input type="password" name="confirm_password" required><br><br>

                    <button type="submit" class="btn">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<script>
let toggle = document.querySelector('.toggle');
let navigation = document.querySelector('.navigation');
let main = document.querySelector('.main');

toggle.onclick = function () {
    navigation.classList.toggle('active');
    main.classList.toggle('active');
};
</script>

</body>
</html>
