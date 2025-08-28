<div class="card-grid">
    <?php foreach ($events as $e): ?>
        <article class="card">
            <h3><a href="activity_view.php?id=<?php echo $e['id']; ?>" class="card-title"><?php echo htmlspecialchars($e['title']); ?></a></h3>
            <p><strong>Дата:</strong> <?php echo htmlspecialchars($e['event_date']); ?></p>
            <p><strong>Рослина:</strong> <?php echo htmlspecialchars($e['plant_name'] ?? 'Без рослини'); ?></p>
            <p><?php echo htmlspecialchars($e['description'] ?? ''); ?></p>
        </article>
    <?php endforeach; ?>
</div>