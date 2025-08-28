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
    <title>Редагувати рослину | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="edit_flora.css">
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
    $plants = $flora->getAllPlants();
    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = $_POST['id'];
        $name = $_POST['name'] ?? '';
        $category_id = $_POST['category_id'] ?? null;
        $description = $_POST['description'] ?? '';
        $care_instructions = $_POST['care_instructions'] ?? '';
        
        if ($flora->updatePlant($id, $name, $category_id, $description, $care_instructions)) {
            $message = 'Рослину успішно оновлено!';
        } else {
            $message = 'Помилка при оновленні рослини.';
        }
    }
    ?>
    <main class="edit-flora-container">
        <h1>Редагувати рослину</h1>
        <?php if ($message): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form class="admin-form" method="POST">
            <label>
                Виберіть рослину:
                <select name="id" onchange="this.form.submit()">
                    <option value="">-- Виберіть --</option>
                    <?php foreach ($plants as $p): ?>
                        <option value="<?php echo $p['id']; ?>" <?php echo (isset($_POST['id']) && $_POST['id'] == $p['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($p['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </form>
        
        <?php if (isset($_POST['id'])): ?>
            <?php $selected_plant = $flora->getPlantById($_POST['id']); ?>
            <form class="admin-form" method="POST">
                <input type="hidden" name="id" value="<?php echo $selected_plant['id']; ?>">
                <label>
                    Назва:
                    <input type="text" name="name" value="<?php echo htmlspecialchars($selected_plant['name']); ?>" required>
                </label>
                <label>
                    Категорія:
                    <select name="category_id">
                        <option value="">Без категорії</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['name'] == $selected_plant['category_name']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Опис:
                    <textarea name="description"><?php echo htmlspecialchars($selected_plant['description'] ?? ''); ?></textarea>
                </label>
                <label>
                    Інструкції з догляду:
                    <textarea name="care_instructions"><?php echo htmlspecialchars($selected_plant['care_instructions'] ?? ''); ?></textarea>
                </label>
                <button type="submit" class="btn">Оновити</button>
            </form>
        <?php endif; ?>
    </main>
    <?php include 'admin_bottom.php'; ?>
</body>
</html>