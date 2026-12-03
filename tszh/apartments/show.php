
<?php
require_once '../config/database.php';
require_once '../models/Apartment.php';

$apartmentModel = new Apartment($pdo);

$id = (int)($_GET['id'] ?? 0);
$apartment = $apartmentModel->getById($id);

if (!$apartment) {
    header('Location: index.php?message=' . urlencode('Квартира не найдена'));
    exit;
}

require_once '../views/apartments/show.php';
