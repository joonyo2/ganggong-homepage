<?php
require_once __DIR__ . '/../includes/auth.php';
admin_log('logout', 'admin_users', ($_SESSION['admin']['username'] ?? '') . ' 로그아웃');
admin_logout();
header('Location: login.php');
