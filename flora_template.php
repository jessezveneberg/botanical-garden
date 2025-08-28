<div class="card-grid">
    <?php foreach ($plants as $p): ?>
        <article class="card">
            <h3><a href="flora_view.php?id=<?php echo $p['id']; ?>" class="card-title"><?php echo htmlspecialchars($p['name']); ?></a></h3>
            <p><strong>Категорія:</strong> <?php echo htmlspecialchars($p['category_name'] ?? 'Без категорії'); ?></p>
            <p><?php echo htmlspecialchars($p['description'] ?? ''); ?></p>
        </article>
    <?php endforeach; ?>
</div>