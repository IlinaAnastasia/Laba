
<?php

require_once __DIR__ . '/../models/House.php';

$houseModel = new House($pdo);

$message = $_GET['message'] ?? '';
$errors = [];
$editHouse = null;

$formData = [
    'address' => '',
    'floors' => '',
    'apartments_count' => '',
    'year_built' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    // Удаление дома
    if ($action === 'delete' && $id > 0) {

        $result = $houseModel->delete($id);

        if ($result) {
            header('Location: index.php?message=deleted');
        } else {
            header('Location: index.php?message=linked');
        }

        exit;
    }

    // Получение данных формы
    if ($action === 'add' || $action === 'update') {

        $formData = [
            'address' => trim($_POST['address'] ?? ''),
            'floors' => trim($_POST['floors'] ?? ''),
            'apartments_count' => trim($_POST['apartments_count'] ?? ''),
            'year_built' => trim($_POST['year_built'] ?? '')
        ];

        // Проверка адреса
        if ($formData['address'] === '') {
            $errors[] = 'Введите адрес дома.';
        } elseif (mb_strlen($formData['address']) > 255) {
            $errors[] = 'Адрес не должен превышать 255 символов.';
        }

        // Проверка этажности
        $floors = filter_var($formData['floors'], FILTER_VALIDATE_INT);

        if ($floors === false || $floors < 1 || $floors > 100) {
            $errors[] = 'Количество этажей должно быть от 1 до 100.';
        }

        // Проверка количества квартир
        $apartmentsCount = filter_var(
            $formData['apartments_count'],
            FILTER_VALIDATE_INT
        );

        if (
            $apartmentsCount === false ||
            $apartmentsCount < 1 ||
            $apartmentsCount > 10000
        ) {
            $errors[] = 'Количество квартир должно быть от 1 до 10000.';
        }

        // Проверка года постройки
        $year = filter_var($formData['year_built'], FILTER_VALIDATE_INT);

        if (
            $year === false ||
            $year < 1800 ||
            $year > (int)date('Y')
        ) {
            $errors[] = 'Укажите корректный год постройки.';
        }

        // Сохранение, если ошибок нет
        if (empty($errors)) {

            $data = [
                'address' => $formData['address'],
                'floors' => $floors,
                'apartments_count' => $apartmentsCount,
                'year_built' => $year
            ];

            if ($action === 'add') {
                $houseModel->add($data);

                header('Location: index.php?message=added');
                exit;
            }

            if ($action === 'update' && $id > 0) {

                if ($houseModel->getById($id)) {
                    $houseModel->update($id, $data);

                    header('Location: index.php?message=updated');
                    exit;
                } else {
                    $errors[] = 'Дом не найден.';
                }
            }
        }

        // Сохраняем ID редактируемой записи при ошибке
        if ($action === 'update' && $id > 0) {
            $editHouse = $houseModel->getById($id);
        }
    }
}

// Открытие формы редактирования
if (isset($_GET['edit'])) {

    $editHouse = $houseModel->getById((int)$_GET['edit']);

    if ($editHouse) {
        $formData = $editHouse;
    } else {
        $message = 'not_found';
    }
}

// Получение списка домов
$houses = $houseModel->getAll();
