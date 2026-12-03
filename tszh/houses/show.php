
<?php
require_once '../config/database.php';
require_once '../models/House.php';

$houseModel = new House($pdo);

$id = (int)($_GET['id'] ?? 0);
$house = $houseModel->getById($id);

if (!$house) {
    header('Location: index.php?message=' . urlencode('Дом не найден'));
    exit;
}

require_once '../views/houses/show.php';
