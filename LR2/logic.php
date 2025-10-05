<?php
// Подключение к БД
$host = 'localhost';
$dbname = 'mountain_equipment';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $exception) {
    echo $exception->getMessage();
    die;
}

// Получаем данные из БД с фильтрами
$sql = "SELECT p.id, p.img_path, p.name, p.description, p.cost, t.name as type_name, p.id_type 
        FROM products p 
        JOIN product_types t ON p.id_type = t.id";
$arBinds = [];

// Если не нажата кнопка "Сбросить фильтр"
if (!isset($_GET['clearFilter'])) {
    $whereAdded = false;
    
    // Фильтр по цене (от)
    if (!empty($_GET['price_min'])) {
        $sql .= $whereAdded ? " AND" : " WHERE";
        $sql .= " p.cost >= :price_min";
        $arBinds['price_min'] = $_GET['price_min'];
        $whereAdded = true;
    }
    
    // Фильтр по цене (до)
    if (!empty($_GET['price_max'])) {
        $sql .= $whereAdded ? " AND" : " WHERE";
        $sql .= " p.cost <= :price_max";
        $arBinds['price_max'] = $_GET['price_max'];
        $whereAdded = true;
    }
    
    // Фильтр по виду товара
    if (!empty($_GET['type'])) {
        $sql .= $whereAdded ? " AND" : " WHERE";
        $sql .= " p.id_type = :type";
        $arBinds['type'] = $_GET['type'];
        $whereAdded = true;
    }
    
    // Фильтр по описанию
    if (!empty($_GET['description'])) {
        $sql .= $whereAdded ? " AND" : " WHERE";
        $sql .= " p.description LIKE :description";
        $arBinds['description'] = '%' . $_GET['description'] . '%';
        $whereAdded = true;
    }
    
    // Фильтр по наименованию
    if (!empty($_GET['name'])) {
        $sql .= $whereAdded ? " AND" : " WHERE";
        $sql .= " p.name LIKE :name";
        $arBinds['name'] = '%' . $_GET['name'] . '%';
        $whereAdded = true;
    }
}

$sql .= " ORDER BY p.name";

// Выполняем запрос
$stmt = $pdo->prepare($sql);
$stmt->execute($arBinds);
$fullList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>