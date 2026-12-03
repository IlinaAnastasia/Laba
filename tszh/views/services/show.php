<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Просмотр услуги — ТСЖ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Информация об услуге</h2>

        <a href="index.php" class="btn btn-outline-secondary">
            Назад к списку
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (!empty($service['image'])): ?>
                <img src="/tszh/<?= htmlspecialchars($service['image']) ?>"
                     alt="Фото услуги"
                     class="img-fluid rounded mb-4"
                     style="max-width: 350px;">
            <?php endif; ?>

            <p>
                <strong>Название услуги:</strong>
                <?= htmlspecialchars($service['name']) ?>
            </p>

            <p>
                <strong>ID работника:</strong>
                <?= htmlspecialchars($service['worker_id']) ?>
            </p>
            
            <p>
                <strong>ФИО работника:</strong>
                <?= htmlspecialchars($service['full_name']) ?>
            </p>

            <p>
                <strong>Описание:</strong>
                <?= nl2br(htmlspecialchars($service['description'] ?? '')) ?>
            </p>

            <p>
                <strong>Стоимость:</strong>
                <?= htmlspecialchars($service['cost']) ?> руб.
            </p>

        </div>
    </div>

</div>

</body>
</html>