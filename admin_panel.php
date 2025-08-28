<?php
require_once 'Auth.php';
 
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Адмін-панель | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_panel.css">
</head>
<body>
    <?php include 'admin_top.php'; ?>
    <?php
    $auth = new Auth();
    if (!$auth->isLoggedIn()) {
        header('Location: admin_login.php');
        exit;
    }
    ?>
    <main class="admin-panel-container">
        <h1>Адмін-панель</h1>
        <ul class="admin-menu">
            <li><a href="add_flora.php" class="btn">Додати рослину</a></li>
            <li><a href="edit_flora.php" class="btn">Редагувати рослину</a></li>
            <li><a href="delete_flora.php" class="btn">Видалити рослину</a></li>
            <li><a href="add_activity.php" class="btn">Додати подію</a></li>
            <li><a href="edit_activity.php" class="btn">Редагувати подію</a></li>
            <li><a href="delete_activity.php" class="btn">Видалити подію</a></li>
            <li><a href="admin_logout.php" class="btn">Вийти</a></li>
        </ul>
    </main>
    <?php include 'admin_bottom.php'; ?>
</body>
</html>