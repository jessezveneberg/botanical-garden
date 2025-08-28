<?php
require_once 'Flora.php';
require_once 'PlantType.php';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список рослин | Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="flora_list.css">
</head>
<body>
    <?php include 'top.php'; ?>
    <?php
    $flora = new Flora();
    $plantType = new PlantType();
    $categories = $plantType->getAllCategories();
    $category_id = $_GET['category_id'] ?? '';

    if ($category_id) {
        $query = "
            SELECT p.id, p.name, p.description, c.name AS category_name
            FROM plants p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.category_id = ?
        ";
        $stmt = $flora->prepare($query);
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $plants = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $plants = $flora->getAllPlants();
    }
    ?>
    <main class="flora-list-container">
        <h1>Список рослин</h1>
        <form class="filter-form">
            <label>
                Фільтр за категорією:
                <select name="category_id" onchange="this.form.submit()">
                    <option value="">Усі категорії</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($category_id == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </form>
        <?php include 'flora_template.php'; ?>
    </main>
    <?php include 'bottom.php'; ?>
</body>
</html>