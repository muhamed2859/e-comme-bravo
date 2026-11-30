<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$role = $_SESSION['login']['role'] ?? '';
if (!in_array($role, ['admin', 'owner'], true)) {
    $_SESSION['admin_error'] = "Admin or owner access is required.";
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $adminPosition = strpos($scriptName, '/admin/');
    $basePath = $adminPosition === false ? '' : substr($scriptName, 0, $adminPosition);
    header("Location: " . $basePath . "/admin/login.php");
    exit();
}
