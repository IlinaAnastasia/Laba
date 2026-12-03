
<?php
require_once 'config/database.php';

$workersCount = $pdo->query("SELECT COUNT(*) FROM workers")->fetchColumn();
$housesCount = $pdo->query("SELECT COUNT(*) FROM houses")->fetchColumn();
$apartmentsCount = $pdo->query("SELECT COUNT(*) FROM apartments")->fetchColumn();
$servicesCount = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$requestsCount = $pdo->query("SELECT COUNT(*) FROM service_requests")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ТСЖ — Управление домом</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            ТСЖ — Управление домом
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Главная</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="workers/index.php">Рабочие</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="houses/index.php">Дома</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="apartments/index.php">Квартиры</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="services/index.php">Услуги</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="requests/index.php">Заявки</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h1 class="fw-bold">Панель управления ТСЖ</h1>
        <p class="text-secondary">
            Система учёта домов, квартир, рабочих и услуг
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Рабочие</h5>
                    <h2 class="fw-bold"><?= $workersCount ?></h2>
                    <p class="text-secondary">Сотрудники ТСЖ</p>
                    <a href="workers/index.php" class="btn btn-dark">
                        Открыть раздел
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Дома</h5>
                    <h2 class="fw-bold"><?= $housesCount ?></h2>
                    <p class="text-secondary">Зарегистрированные дома</p>
                    <a href="houses/index.php" class="btn btn-dark">
                        Открыть раздел
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Квартиры</h5>
                    <h2 class="fw-bold"><?= $apartmentsCount ?></h2>
                    <p class="text-secondary">Количество квартир</p>
                    <a href="apartments/index.php" class="btn btn-dark">
                        Открыть раздел
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Услуги</h5>
                    <h2 class="fw-bold"><?= $servicesCount ?></h2>
                    <p class="text-secondary">Услуги ТСЖ</p>
                    <a href="services/index.php" class="btn btn-dark">
                        Открыть раздел
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Заявки</h5>
                    <h2 class="fw-bold"><?= $requestsCount ?></h2>
                    <p class="text-secondary">Записи на обслуживание</p>
                    <a href="requests/index.php" class="btn btn-dark">
                        Открыть раздел
                    </a>
                </div>
            </div>
        </div>

    </div>

    <footer class="text-center text-secondary mt-5">
        <p>© 2026 Система управления ТСЖ</p>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
