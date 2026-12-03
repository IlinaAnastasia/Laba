
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Информация о квартире</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<div class="container py-5">
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h2 class="mb-4">Информация о квартире</h2>

            <p><strong>Номер квартиры:</strong>
                <?= htmlspecialchars($apartment['apartment_number']) ?>
            </p>

            <p><strong>Адрес дома:</strong> 
                <?= htmlspecialchars($apartment['address']) ?>
            </p>

            <p><strong>Площадь:</strong>
                <?= htmlspecialchars((string)$apartment['area']) ?> м²
            </p>

            <p><strong>Количество комнат:</strong>
                <?= (int)$apartment['rooms_count'] ?>
            </p>

            <a href="index.php" class="btn btn-secondary">
                Назад к списку
            </a>

        </div>
    </div>
</div>

</body>
</html>
