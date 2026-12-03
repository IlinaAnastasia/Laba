<?php
require_once '../config/database.php';
require_once '../models/Service.php';

$serviceModel = new Service($pdo);

$id = (int)($_GET['id'] ?? 0);
$service = $serviceModel->getById($id);

if (!$service) {
    header('Location: index.php?message=' . urlencode('Услуга не найдена'));
    exit;
}

require_once '../views/services/show.php';