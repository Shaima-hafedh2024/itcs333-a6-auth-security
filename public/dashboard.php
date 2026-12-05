<?php
declare(strict_types=1);

ini_set('session.use_strict_mode', '1');
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php', true, 302);
    exit;
}

header('Cache-Control: no-store');

$username = (string) ($_SESSION['username'] ?? '');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<h1>Dashboard</h1>

<p>Welcome, <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>!</p>

<p>You are logged in.</p>

<a href="logout.php">Logout</a>

</body>
</html>