<?php
session_start();

require_once __DIR__ . '/Auth.php';

$auth = new Auth();
$pesan = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($auth->login($username, $password)) {
        header("Location: index.php");
        exit;
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Camping Rental</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">
    <h1>Camping Rental</h1>
    <p>Silakan login terlebih dahulu</p>

    <?php if ($pesan != "") { ?>
        <p class="pesan"><?php echo $pesan; ?></p>
    <?php } ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <p class="info">
        Admin: admin / admin123<br>
        User: user / user123
    </p>
</div>

</body>
</html>