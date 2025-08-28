<?php
require_once 'Auth.php';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід в адмін-панель | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_login.css">
</head>
<body>
    <?php
    $auth = new Auth();
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if ($auth->login($username, $password)) {
            header('Location: admin_panel.php');
            exit;
        } else {
            $error = 'Невірний логін або пароль';
        }
    }
    ?>
    <main class="login-container">
        <form class="admin-form" method="POST">
            <h1>Вхід в адмін-панель</h1>
            <?php if ($error): ?>
                <p class="error"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <label>
                Логін:
                <input type="text" name="username" required>
            </label>
            <label>
                Пароль:
                <input type="password" name="password" required>
            </label>
            <button type="submit" class="btn">Увійти</button>
        </form>
    </main>
</body>
</html>