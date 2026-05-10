<?php
session_start();
include "config/koneksi.php";

$error = "";

/* ======================
   JIKA SUDAH LOGIN
====================== */
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: admin.php");
    exit;
}

/* ======================
   PROSES LOGIN
====================== */
if (isset($_POST['login'])) {

    if (empty($_POST['username']) || empty($_POST['password'])) {

        $error = "Username dan Password wajib diisi.";

    } else {

        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $stmt = mysqli_prepare($conn, "
            SELECT id, username, password, role 
            FROM users 
            WHERE username = ? 
            LIMIT 1
        ");

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($result && mysqli_num_rows($result) === 1) {

                $user = mysqli_fetch_assoc($result);

                // Cocokkan MD5
                if (md5($password) === $user['password']) {

                    session_regenerate_id(true);

                    $_SESSION['login']    = true;
                    $_SESSION['user_id']  = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role']     = $user['role'];

                    header("Location: admin.php");
                    exit;

                } else {
                    $error = "Username atau Password salah.";
                }

            } else {
                $error = "Username atau Password salah.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $error = "Terjadi kesalahan sistem.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-page">

<div class="login-card">

    <h2>Sistem Arsip Surat</h2>
    <p class="subtitle">Silakan login untuk melanjutkan</p>

    <?php if (!empty($error)): ?>
        <div class="login-error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit"
                name="login"
                class="login-btn">
            Login
        </button>

    </form>

</div>

</body>
</html>