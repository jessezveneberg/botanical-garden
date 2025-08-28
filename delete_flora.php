<?php
require_once 'Auth.php';
require_once 'Flora.php';

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Видалити рослину | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="delete_flora.css">
</head>
<body>
    <?php include 'admin_top.php'; ?>
    <?php
    $auth = new Auth();
    if (!$auth->isLoggedIn()) {
        header('Location: admin_login.php');
        exit;
    }

    $flora = new Flora();
    $plants = $flora->getAllPlants();
    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = $_POST['id'];
        if ($flora->deletePlant($id)) {
            $message = 'Рослину успішно видалено!';
            $plants = $flora->getAllPlants();
        } else {
            $message = 'Помилка при видаленні рослини.';
        }
    }
    ?>
    <main class="delete-flora-container">
        <form class="admin-form" method="POST">
            <h1>Видалити рослину</h1>
            <?php if ($message): ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>
            <label>
                Виберіть рослину:
                <select name="id" required>
                    <option value="">-- Виберіть --</option>
                    <?php foreach ($plants as $p): ?>
                        <option value="<?php echo $p['id']; ?>">
                            <?php echo htmlspecialchars($p['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit" class="btn">Видалити</button>
        </form>
    </main>
    <?php include 'admin_bottom.php'; ?>
</body>
</html>