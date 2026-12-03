
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Информация о доме</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<div class="container py-5">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h2 class="mb-4">Информация о доме</h2>

            <p><strong>Адрес:</strong>
                <?= htmlspecialchars($house['address']) ?>
            </p>

            <p><strong>Количество этажей:</strong>
                <?= (int)$house['floors'] ?>
            </p>

            <p><strong>Количество квартир:</strong>
                <?= (int)$house['apartments_count'] ?>
            </p>

            <p><strong>Год постройки:</strong>
                <?= (int)$house['year_built'] ?>
            </p>

            <a href="index.php" class="btn btn-secondary">
                Назад к списку
            </a>
        </div>
    </div>
</div>

</body>
</html>
