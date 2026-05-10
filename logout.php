<?php
session_start();

/* ======================
   CLEAR SESSION DATA
====================== */
$_SESSION = [];

/* ======================
   DELETE SESSION COOKIE
====================== */
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 3600,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

/* ======================
   DESTROY SESSION
====================== */
session_destroy();

/* ======================
   REDIRECT
====================== */
header("Location: login.php");
exit;