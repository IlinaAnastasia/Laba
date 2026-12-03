
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Информация о работнике</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="mb-4">Информация о работнике</h2>

            <p><strong>ФИО:</strong>
                <?= htmlspecialchars($worker['full_name']) ?>
            </p>

            <p><strong>Телефон:</strong>
                <?= htmlspecialchars($worker['phone']) ?>
            </p>

            <p><strong>Должность:</strong>
                <?= htmlspecialchars($worker['position']) ?>
            </p>

            <p><strong>Email:</strong>
                <?= htmlspecialchars($worker['email']) ?>
            </p>

            <a href="index.php" class="btn btn-secondary">
                Назад к списку
            </a>
        </div>
    </div>
</div>

</body>
</html>
