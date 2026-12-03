<?php
require_once '../config/database.php';
require_once '../models/ServiceRequest.php';

$requestModel = new ServiceRequest($pdo);

$id = (int)($_GET['id'] ?? 0);
$request = $requestModel->getById($id);

if (!$request) {
    header('Location: index.php?message=' . urlencode('Заявка не найдена'));
    exit;
}

require_once '../views/requests/show.php';