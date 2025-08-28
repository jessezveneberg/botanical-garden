<?php
require_once 'Auth.php';
require_once 'Activity.php';
require_once 'Flora.php';

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редагувати подію | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="edit_activity.css">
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
    $events = $activity->getAllEvents();
    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = $_POST['id'];
        $title = $_POST['title'] ?? '';
        $plant_id = $_POST['plant_id'] ?? null;
        $event_date = $_POST['event_date'] ?? '';
        $description = $_POST['description'] ?? '';
        
        if ($activity->updateEvent($id, $title, $plant_id, $event_date, $description)) {
            $message = 'Подію успішно оновлено!';
        } else {
            $message = 'Помилка при оновленні події.';
        }
    }
    ?>
    <main class="edit-activity-container">
        <h1>Редагувати подію</h1>
        <?php if ($message): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form class="admin-form" method="POST">
            <label>
                Виберіть подію:
                <select name="id" onchange="this.form.submit()">
                    <option value="">-- Виберіть --</option>
                    <?php foreach ($events as $e): ?>
                        <option value="<?php echo $e['id']; ?>" <?php echo (isset($_POST['id']) && $_POST['id'] == $e['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($e['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </form>
        
        <?php if (isset($_POST['id'])): ?>
            <?php $selected_event = $activity->getEventById($_POST['id']); ?>
            <form class="admin-form" method="POST">
                <input type="hidden" name="id" value="<?php echo $selected_event['id']; ?>">
                <label>
                    Назва:
                    <input type="text" name="title" value="<?php echo htmlspecialchars($selected_event['title']); ?>" required>
                </label>
                <label>
                    Рослина:
                    <select name="plant_id">
                        <option value="">Без рослини</option>
                        <?php foreach ($plants as $p): ?>
                            <option value="<?php echo $p['id']; ?>" <?php echo ($p['id'] == $selected_event['plant_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Дата:
                    <input type="date" name="event_date" value="<?php echo htmlspecialchars($selected_event['event_date']); ?>" required>
                </label>
                <label>
                    Опис:
                    <textarea name="description"><?php echo htmlspecialchars($selected_event['description'] ?? ''); ?></textarea>
                </label>
                <button type="submit" class="btn">Оновити</button>
            </form>
        <?php endif; ?>
    </main>
    <?php include 'admin_bottom.php'; ?>
</body>
</html>