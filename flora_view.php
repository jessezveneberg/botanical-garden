<?php
require_once 'Flora.php';

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Деталі рослини | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="flora_view.css">
</head>
<body>
    <?php include 'top.php'; ?>
    <?php
    $flora = new Flora();
    $id = $_GET['id'] ?? 0;
    $plant_data = $flora->getPlantById($id);

    if (!$plant_data) {
        echo "<main class='flora-view-container'><h1>Рослину не знайдено</h1></main>";
        require_once 'bottom.php';
        exit;
    }
    ?>
    <main class="flora-view-container">
        <article class="detail-card">
            <h1><?php echo htmlspecialchars($plant_data['name']); ?></h1>
            <p><strong>Категорія:</strong> <?php echo htmlspecialchars($plant_data['category_name'] ?? 'Без категорії'); ?></p>
            <p><strong>Опис:</strong> <?php echo htmlspecialchars($plant_data['description'] ?? ''); ?></p>
            <p><strong>Інструкції з догляду:</strong> <?php echo htmlspecialchars($plant_data['care_instructions'] ?? ''); ?></p>
            <a href="flora_list.php" class="btn">Повернутися до списку рослин</a>
        </article>
    </main>
    <?php include 'bottom.php'; ?>
</body>
</html>