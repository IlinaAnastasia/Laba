<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Просмотр заявки — ТСЖ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Информация о заявке</h2>

        <a href="index.php" class="btn btn-outline-secondary">
            Назад к списку
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <p>
                <strong>ID заявки:</strong>
                <?= (int)$request['id'] ?>
            </p>

            <p>
                <strong>ID квартиры:</strong>
                <?= (int)$request['apartment_id'] ?>
            </p>

            <p>
                <strong>Номер квартиры:</strong>
                <?= htmlspecialchars($request['apartment_number']) ?>
            </p>

            <p>
                <strong>ID дома:</strong>
                <?= (int)$request['house_id'] ?>
            </p>

            <p>
                <strong>Адрес дома:</strong>
                <?= htmlspecialchars($request['address']) ?>
            </p>

            <p>
                <strong>ID услуги:</strong>
                <?= (int)$request['service_id'] ?>
            </p>

            <p>
                <strong>Название услуги:</strong>
                <?= htmlspecialchars($request['service_name']) ?>
            </p>

            <p>
                <strong>Дата заявки:</strong>
                <?= htmlspecialchars($request['request_date']) ?>
            </p>

            <p>
                <strong>Статус:</strong>
                <?= htmlspecialchars($request['status']) ?>
            </p>

            <p>
                <strong>Комментарий:</strong>
                <?= nl2br(htmlspecialchars($request['comment'] ?? '')) ?>
            </p>

        </div>
    </div>

</div>

</body>
</html>