<?php
require_once 'Activity.php';

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Деталі події | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="activity_view.css">
</head>
<body>
    <?php include 'top.php'; ?>
    <?php
    $activity = new Activity();
    $id = $_GET['id'] ?? 0;
    $event_data = $activity->getEventById($id);

    if (!$event_data) {
        echo "<main class='activity-view-container'><h1>Подію не знайдено</h1></main>";
        require_once 'bottom.php';
        exit;
    }
    ?>
    <main class="activity-view-container">
        <article class="detail-card">
            <h1><?php echo htmlspecialchars($event_data['title']); ?></h1>
            <p><strong>Дата:</strong> <?php echo htmlspecialchars($event_data['event_date']); ?></p>
            <p><strong>Рослина:</strong> <?php echo htmlspecialchars($event_data['plant_name'] ?? 'Без рослини'); ?></p>
            <p><strong>Опис:</strong> <?php echo htmlspecialchars($event_data['description'] ?? ''); ?></p>
            <a href="activities.php" class="btn">Повернутися до списку подій</a>
        </article>
    </main>
    <?php include 'bottom.php'; ?>
</body>
</html>