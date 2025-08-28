<?php
require_once 'Auth.php';
require_once 'Activity.php';

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Видалити подію | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="delete_activity.css">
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
    $events = $activity->getAllEvents();
    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = $_POST['id'];
        if ($activity->deleteEvent($id)) {
            $message = 'Подію успішно видалено!';
            $events = $activity->getAllEvents();
        } else {
            $message = 'Помилка при видаленні події.';
        }
    }
    ?>
    <main class="delete-activity-container">
        <form class="admin-form" method="POST">
            <h1>Видалити подію</h1>
            <?php if ($message): ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>
            <label>
                Виберіть подію:
                <select name="id" required>
                    <option value="">-- Виберіть --</option>
                    <?php foreach ($events as $e): ?>
                        <option value="<?php echo $e['id']; ?>">
                            <?php echo htmlspecialchars($e['title']); ?>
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