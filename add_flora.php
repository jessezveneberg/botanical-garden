<?php
require_once 'Auth.php';
require_once 'Flora.php';
require_once 'PlantType.php';

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Додати рослину | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="add_flora.css">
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
    $plantType = new PlantType();
    $categories = $plantType->getAllCategories();
    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'] ?? '';
        $category_id = $_POST['category_id'] ?? null;
        $description = $_POST['description'] ?? '';
        $care_instructions = $_POST['care_instructions'] ?? '';
        
        if ($flora->addPlant($name, $category_id, $description, $care_instructions)) {
            $message = 'Рослину успішно додано!';
        } else {
            $message = 'Помилка при додаванні рослини.';
        }
    }
    ?>
    <main class="add-flora-container">
        <form class="admin-form" method="POST">
            <h1>Додати рослину</h1>
            <?php if ($message): ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>
            <label>
                Назва:
                <input type="text" name="name" required>
            </label>
            <label>
                Категорія:
                <select name="category_id">
                    <option value="">Без категорії</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Опис:
                <textarea name="description"></textarea>
            </label>
            <label>
                Інструкції з догляду:
                <textarea name="care_instructions"></textarea>
            </label>
            <button type="submit" class="btn">Додати</button>
        </form>
    </main>
    <?php include 'admin_bottom.php'; ?>
</body>
</html>