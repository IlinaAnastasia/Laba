
<?php
require_once '../config/database.php';
require_once '../models/Worker.php';

$workerModel = new Worker($pdo);

$id = (int)($_GET['id'] ?? 0);
$worker = $workerModel->getById($id);

if (!$worker) {
    header('Location: index.php?message=' . urlencode('Работник не найден'));
    exit;
}

require_once '../views/workers/show.php';
