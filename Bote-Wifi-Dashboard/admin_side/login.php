<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM admins WHERE username = ? AND status = 'Active'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin["password"])) {
    $_SESSION["admin_logged_in"] = true;
    $_SESSION["admin_id"] = $admin["id"];
    $_SESSION["admin_username"] = $admin["username"];

    header("Location: index.php");
    exit();
}

    }
    $error = "Invalid username or password";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bote-Wifi | Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
.login-container {
    width: 375px;
    margin: 250px auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    text-align: center;
}

.login-container h2 {
    margin-bottom: 25px;
    color: #7b0000;
    font-weight: 600;
}

.login-container input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.login-container button {
    width: 100%;
    padding: 12px;
    background: #7b0000;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 15px;
}

.login-container button:hover {
    background: #5e0000;
}
</style>

<body>
<div class="login-container">
    <h2>Admin Login</h2>

    <?php if (isset($_GET["password_changed"])): ?>
        <p style="
            color: green;
            background: #e8f5e9;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        ">
            Password successfully changed. Please log in again.
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="
            color: #b00000;
            background: #fdecea;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        ">
            <?php echo $error; ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
