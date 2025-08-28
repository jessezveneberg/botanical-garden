

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ботанічний сад</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <?php include 'top.php'; ?>
    <main class="home-container">
        <section class="hero">
            <h1>Ласкаво просимо до Ботанічного саду!</h1>
            <p>Відкрийте для себе світ рослин та захоплюючі події.</p>
            <div class="hero-buttons">
                <a href="flora_list.php" class="btn">Рослини</a>
                <a href="activities.php" class="btn">Події</a>
                <a href="admin_login.php" class="btn">Адмін-панель</a>
            </div>
        </section>
        <section class="intro">
            <h2>Про наш сад</h2>
            <p>Досліджуйте різноманітність рослин та беріть участь у наших подіях!</p>
        </section>
    </main>
    <?php include 'bottom.php'; ?>
</body>
</html>