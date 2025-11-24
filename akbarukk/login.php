<?php
require_once 'koneksi.php';
require_once 'helpers.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, password, fullname FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['fullname'] ?? $username;
            header('Location: index.php');
            exit;
        }
    }
    $error = "Username atau password salah.";
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login - Inventaris</title>
    <link rel="stylesheet">
    <style>
/* ======== GLOBAL ======== */
body {
    background: #0b1124;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: #d6e2ff;
}

/* ======== CARD LOGIN ======== */
.container {
    background: rgba(18, 27, 54, 0.85);
    padding: 40px 45px;
    width: 360px;
    border-radius: 18px;
    border: 1px solid #00eaff;
    box-shadow: 0 0 25px rgba(0, 255, 255, 0.5);
    backdrop-filter: blur(6px);
}

/* ======== TITLE ======== */
h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #00eaff;
    font-size: 24px;
    text-shadow: 0 0 8px #00eaff;
    font-family: 'Orbitron', sans-serif;
}

/* ======== LABEL ======== */
label {
    font-size: 14px;
    font-weight: 600;
    color: #9ddcff;
}

/* ======== INPUTS ======== */
input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    margin-bottom: 20px;
    background: #0e1a33;
    border: 1px solid #009fb3;
    border-radius: 8px;
    color: #d6e2ff;
    font-size: 14px;
    outline: none;
    transition: 0.3s;
}

input[type="text"]:focus,
input[type="password"]:focus {
    border-color: #00eaff;
    box-shadow: 0 0 10px #00eaff;
}

/* ======== BUTTON ======== */
button {
    width: 100%;
    padding: 12px;
    background: #00eaff;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
    color: #000;
}

button:hover {
    background: #00c7d7;
    box-shadow: 0 0 12px #00eaff;
}

/* ======== ERROR MESSAGE ======== */
.error {
    background: #ff0033;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
    color: white;
    font-size: 14px;
}
    </style>
</head>

<body>
    <div class="container">
        <h2>Login</h2>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post">
            <label>Username</label><br>
            <input type="text" name="username" required><br>
            <label>Password</label><br>
            <input type="password" name="password" required><br><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>

</html>