<?php
require_once 'Activity.php';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список подій | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="activities.css">
</head>
<body>
    <?php include 'top.php'; ?>
    <?php
    $activity = new Activity();
    $date_from = $_GET['date_from'] ?? '';
    $date_to = $_GET['date_to'] ?? '';

    if ($date_from && $date_to) {
        $query = "
            SELECT e.id, e.title, e.event_date, e.description, p.name AS plant_name
            FROM events e
            LEFT JOIN plants p ON e.plant_id = p.id
            WHERE e.event_date BETWEEN ? AND ?
        ";
        $stmt = $activity->prepare($query);
        $stmt->bind_param("ss", $date_from, $date_to);
        $stmt->execute();
        $events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $events = $activity->getAllEvents();
    }
    ?>
    <main class="activities-container">
        <h1>Список подій</h1>
        <form class="filter-form">
            <label>Дата від: <input type="date" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>"></label>
            <label>Дата до: <input type="date" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>"></label>
            <button type="submit" class="btn">Фільтрувати</button>
        </form>
        <?php include 'activity_template.php'; ?>
    </main>
    <?php include 'bottom.php'; ?>
</body>
</html>