<?php
require_once 'Auth.php';
require_once 'Activity.php';
require_once 'Flora.php';
require_once 'admin_top.php';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Додати подію | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="add_activity.css">
</head>
<body>
    <?php include 'admin_top.php'; ?>
    <?php
    $auth = new Auth();
    if (!$auth->isLoggedIn()) {
        header('Location: admin_login.php');
        exit;
    }

    $activity = new Activity();
    $flora = new Flora();
    $plants = $flora->getAllPlants();
    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'] ?? '';
        $plant_id = $_POST['plant_id'] ?? null;
        $event_date = $_POST['event_date'] ?? '';
        $description = $_POST['description'] ?? '';
        
        if ($activity->addEvent($title, $plant_id, $event_date, $description)) {
            $message = 'Подію успішно додано!';
        } else {
            $message = 'Помилка при додаванні події.';
        }
    }
    ?>
    <main class="add-activity-container">
        <form class="admin-form" method="POST">
            <h1>Додати подію</h1>
            <?php if ($message): ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>
            <label>
                Назва:
                <input type="text" name="title" required>
            </label>
            <label>
                Рослина:
                <select name="plant_id">
                    <option value="">Без рослини</option>
                    <?php foreach ($plants as $p): ?>
                        <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Дата:
                <input type="date" name="event_date" required>
            </label>
            <label>
                Опис:
                <textarea name="description"></textarea>
            </label>
            <button type="submit" class="btn">Додати</button>
        </form>
    </main>
    <?php include 'admin_bottom.php'; ?>
</body>
</html>