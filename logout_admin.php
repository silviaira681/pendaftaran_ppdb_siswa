<?php
session_start();

unset(
    $_SESSION['admin_id'],
    $_SESSION['admin_username'],
    $_SESSION['csrf_admin']
);

session_regenerate_id(true);

header('Location: login_admin.php');
exit;