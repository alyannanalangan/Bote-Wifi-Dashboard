<?php
session_start();
include "db.php";

/* ===========================
   PROTECT PAGE
   =========================== */
if (!isset($_SESSION["admin_logged_in"], $_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$current_admin_id = (int) $_SESSION["admin_id"];

/* ===========================
   GET CURRENT ROLE (DB)
   =========================== */
$stmt = $conn->prepare("SELECT role FROM admins WHERE id = ?");
$stmt->bind_param("i", $current_admin_id);
$stmt->execute();
$stmt->bind_result($current_role);
$stmt->fetch();
$stmt->close();

/* ===========================
   FORCE ROOT ROLE
   =========================== */
if ($current_admin_id === 1) {
    $current_role = "Main Administrator";
}

/* ===========================
   PROMOTE TO MAIN ADMIN
   =========================== */
if (isset($_POST["promote_admin"])) {
    $admin_id = (int) $_POST["admin_id"];

    if ($current_role === "Main Administrator" && $admin_id !== 1) {
        $stmt = $conn->prepare("UPDATE admins SET role='Main Administrator' WHERE id=?");
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
    }
    header("Location: admin.php");
    exit();
}

/* ===========================
   DEMOTE MAIN ADMIN (ROOT ONLY)
   =========================== */
if (isset($_POST["demote_admin"])) {
    $admin_id = (int) $_POST["admin_id"];

    if ($current_admin_id === 1 && $admin_id !== 1) {
        $stmt = $conn->prepare("UPDATE admins SET role='Administrator' WHERE id=?");
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
    }
    header("Location: admin.php");
    exit();
}

/* ===========================
   TOGGLE STATUS
   =========================== */
if (isset($_POST["toggle_status"])) {
    $admin_id = (int) $_POST["admin_id"];

    if ($current_role === "Main Administrator" && $admin_id !== 1 && $admin_id !== $current_admin_id) {
        $stmt = $conn->prepare("
            UPDATE admins
            SET status = IF(status='Active','Inactive','Active')
            WHERE id = ?
        ");
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
    }
    header("Location: admin.php");
    exit();
}

/* ===========================
   DELETE ADMIN
   =========================== */
if (isset($_POST["delete_admin"])) {
    $admin_id = (int) $_POST["admin_id"];

    if ($current_role === "Main Administrator" && $admin_id !== 1 && $admin_id !== $current_admin_id) {
        $stmt = $conn->prepare("DELETE FROM admins WHERE id = ?");
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
    }
    header("Location: admin.php");
    exit();
}

/* ===========================
   CREATE ADMIN
   =========================== */
if (isset($_POST["create_admin"]) && $current_role === "Main Administrator") {
    $username = trim($_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO admins (username, password, role, status)
        VALUES (?, ?, 'Administrator', 'Active')
    ");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    header("Location: admin.php");
    exit();
}

/* ===========================
   FETCH ADMINS
   =========================== */
$result = $conn->query("
    SELECT id, username, role, status, created_at
    FROM admins
    ORDER BY id ASC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewpoint" content="width=device-width, initial-scale=1.0">
<title>Bote-Wifi | Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <!-- Sidebar -->
    <div class="navigation">
        <ul>
            <li>
                <a href="#">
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
            <li>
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

            <!-- ✅ SIGN OUT ONLY -->
            <li>
                <a href="logout.php">
                    <span class="icon"><ion-icon name="log-out-outline"></ion-icon></span>
                    <span class="title">Sign Out</span>
                </a>
            </li>
        </ul>
    </div>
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

        <!-- Admin List -->
        <div class="details">
            <div class="recentUsers">
                <div class="cardHeader">
<h2>Administrator Information</h2>
</div>

<table>
<thead>
<tr>
<td>ID</td>
<td>Username</td>
<td>Role</td>
<td>Status</td>
<td>Created At</td>
<td>Action</td>
</tr>
</thead>
<tbody>

<?php while ($row = $result->fetch_assoc()):
$row_id = (int)$row["id"];
$is_you = ($row_id === $current_admin_id);
?>
<tr>
<td><?= $row_id ?></td>
<td><?= htmlspecialchars($row["username"]) ?></td>
<td><?= $row["role"] ?></td>
<td><span class="status <?= strtolower($row["status"]) ?>"><?= $row["status"] ?></span></td>
<td><?= $row["created_at"] ?></td>
<td>

<?php if ($row_id === 1): ?>
    <strong>ROOT MAIN ADMIN <?= $is_you ? "(You)" : "" ?></strong>

<?php elseif ($row["role"] === "Main Administrator"): ?>
    <?php if ($is_you): ?>
        <strong>Main Administrator (You)</strong>
    <?php elseif ($current_admin_id === 1): ?>
        <form method="POST" style="display:inline;">
            <input type="hidden" name="admin_id" value="<?= $row_id ?>">
            <button name="demote_admin">Demote</button>
        </form>
    <?php else: ?>
        <em>Main Administrator</em>
    <?php endif; ?>

<?php elseif ($current_role === "Main Administrator"): ?>
    <?php if ($is_you): ?>
        <strong>Administrator (You)</strong>
    <?php else: ?>
        <form method="POST" style="display:inline;">
            <input type="hidden" name="admin_id" value="<?= $row_id ?>">
            <button name="promote_admin">Promote</button>
        </form>

        <form method="POST" style="display:inline;">
            <input type="hidden" name="admin_id" value="<?= $row_id ?>">
            <button name="toggle_status">
                <?= $row["status"] === "Active" ? "Deactivate" : "Activate" ?>
            </button>
        </form>

        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this admin?');">
            <input type="hidden" name="admin_id" value="<?= $row_id ?>">
            <button name="delete_admin" style="background:#b00000;color:#fff;">Delete</button>
        </form>
    <?php endif; ?>

<?php else: ?>
    <?= $is_you ? "<em>You</em>" : "<em>No access</em>" ?>
<?php endif; ?>

</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<?php if ($current_role === "Main Administrator"): ?>
<br>
<div class="recentUsers">
    <div class="cardHeader">
        <h2>Create New Admin</h2>
    </div>

    <form method="POST" style="
    padding:20px;
    display:flex;
    flex-direction:column;
    gap:14px;
    max-width:820px;
    width:100%;
    margin:0 auto;
">

        <label>Username</label>
        <input type="text" name="username" required
               style="padding:10px;border-radius:6px;border:1px solid #ccc;">

        <label>Password</label>
        <input type="password" name="password" required
               style="padding:10px;border-radius:6px;border:1px solid #ccc;">

        <!-- ✅ USE EXISTING THEME BUTTON -->
        <button type="submit" name="create_admin" class="btn"
                style="padding:12px;font-size:15px;">
            Create Admin
        </button>
    </form>
</div>
<?php endif; ?>



<!-- System Info -->
            <div class="recentUsers">
                <div class="cardHeader">
                    <h2>System Information</h2>
                </div>

                <table>
                    <tbody>
                        <tr>
                            <td>System Name</td>
                            <td>Bote-WiFi</td>
                        </tr>
                        <tr>
                            <td>Hardware</td>
                            <td>Raspberry Pi 4 Model B</td>
                        </tr>
                        <tr>
                            <td>Detection Model</td>
                            <td>YOLO (Bottle Detection)</td>
                        </tr>
                        <tr>
                            <td>Status</td>
                            <td><span class="status active">Running</span></td>
                        </tr>
                    </tbody>
                </table>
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