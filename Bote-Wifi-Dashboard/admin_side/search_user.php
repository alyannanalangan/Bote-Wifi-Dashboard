<?php
session_start();
include "db.php";

// Protect page
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit();
}

$search = $_GET["search"] ?? "";

$sql = "SELECT user_id, detected_at, bottle_result, session_status
        FROM detections
        WHERE user_id LIKE ? 
           OR bottle_result LIKE ?
           OR session_status LIKE ?
           OR detected_at LIKE ?
        ORDER BY detected_at DESC";

$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("ssss", $like, $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bote-Wifi | Search Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container dashboard-page">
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

        <div class="details">
            <div class="recentUsers" style="max-width:900px;">
                <div class="cardHeader">
                    <h2>Search Users</h2>
                </div>

                <form method="GET" style="margin-bottom:20px;">
                    <input type="text"
                           name="search"
                           placeholder="Search user, status, result, date..."
                           value="<?php echo htmlspecialchars($search); ?>"
                           style="width:100%; padding:12px;">
                </form>

                <table>
                    <thead>
                        <tr>
                            <td>User ID</td>
                            <td>Timestamp</td>
                            <td>Bottle Result</td>
                            <td>Session Status</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row["user_id"]; ?></td>
                                    <td><?php echo $row["detected_at"]; ?></td>
                                    <td><?php echo $row["bottle_result"]; ?></td>
                                    <td><?php echo $row["session_status"]; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align:center;">
                                    No matching records
                                </td>
                            </tr>
                        <?php endif; ?>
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
