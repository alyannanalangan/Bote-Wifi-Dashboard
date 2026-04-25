<?php
session_start();

// Protect dashboard: only logged-in admins allowed
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewpoint" content="width=device-width, initial-scale=1.0">
    <title>Bote-Wifi Admin Dashboard</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src="dashboard.js" defer></script>
</head>
<body>
<div class="container dashboard-page">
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

    <!-- main -->
    <div class="main">
        <div class="topbar">
            <div class="toggle">
                <ion-icon name="menu-outline"></ion-icon>
            </div>

            <!-- logo -->
            <div class="logo">
                <img src="logo.png">
            </div>
        </div>

        <!-- Cards -->
        <div class="cardBox">
            <div class="card">
                <div>
                    <div class="numbers" id="bottlesCollected">0</div>
                    <div class="cardName">Bottles Collected</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="water-outline"></ion-icon>
                </div>
            </div>

            <div class="card">
                <div>
                    <div class="numbers" id="acceptedBottles">0</div>
                    <div class="cardName">Accepted Bottles</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="checkmark-circle-outline"></ion-icon>
                </div>
            </div>

            <div class="card">
                <div>
                    <div class="numbers" id="rejectedBottles">0</div>
                    <div class="cardName">Rejected Bottles</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="close-circle-outline"></ion-icon>
                </div>
            </div>

            <div class="card">
                <div>
                    <div class="numbers" id="binStatus">---</div>
                    <div class="cardName">Bin Status</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="trash-outline"></ion-icon>
                </div>
            </div>
        </div>

        <!-- Recent users -->
        <div class="details">
            <div class="recentUsers">
                <div class="cardHeader">
                    <h2>Recent Users</h2>
                </div>

                <table>
                    <thead>
                        <tr>
                            <td>User ID</td>
                            <td>Timestamp</td>
                            <td>Bottle Result</td>
                            <td>Session Status</td>
                        </tr>
                    </thead>
                    <tbody id="recentUsersBody">
                        <!-- Filled by dashboard.js -->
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

let list = document.querySelectorAll('.navigation li');
function activeLink() {
    list.forEach((item) => item.classList.remove('hovered'));
    this.classList.add('hovered');
}
list.forEach((item) =>
    item.addEventListener('mouseover', activeLink)
);
</script>

</body>
</html>