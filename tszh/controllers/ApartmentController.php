
<?php

require_once __DIR__ . '/../models/Apartment.php';

$apartmentModel = new Apartment($pdo);

$message = $_GET['message'] ?? '';
$errors = [];
$editApartment = null;

$formData = [
    'house_id' => '',
    'apartment_number' => '',
    'area' => '',
    'rooms_count' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    // Удаление квартиры
    if ($action === 'delete' && $id > 0) {

        $result = $apartmentModel->delete($id);

        header(
            'Location: index.php?message=' .
            ($result ? 'deleted' : 'linked')
        );
        exit;
    }

    if ($action === 'add' || $action === 'update') {

        $formData = [
            'house_id' => trim($_POST['house_id'] ?? ''),
            'apartment_number' => trim($_POST['apartment_number'] ?? ''),
            'area' => trim($_POST['area'] ?? ''),
            'rooms_count' => trim($_POST['rooms_count'] ?? '')
        ];

        // Проверка дома
        $houseId = filter_var(
            $formData['house_id'],
            FILTER_VALIDATE_INT
        );

        if (
            $houseId === false ||
            $houseId < 1 ||
            !$apartmentModel->houseExists($houseId)
        ) {
            $errors[] = 'Выберите существующий дом.';
        }

        // Проверка номера квартиры
        if ($formData['apartment_number'] === '') {
            $errors[] = 'Введите номер квартиры.';
        } elseif (mb_strlen($formData['apartment_number']) > 20) {
            $errors[] = 'Номер квартиры не должен превышать 20 символов.';
        }

        // Проверка площади
        $area = filter_var(
            $formData['area'],
            FILTER_VALIDATE_FLOAT
        );

        if ($area === false || $area <= 0 || $area > 10000) {
            $errors[] = 'Площадь должна быть больше 0 и не превышать 10000 м².';
        }

        // Проверка количества комнат
        $rooms = filter_var(
            $formData['rooms_count'],
            FILTER_VALIDATE_INT
        );

        if ($rooms === false || $rooms < 1 || $rooms > 20) {
            $errors[] = 'Количество комнат должно быть от 1 до 20.';
        }

        // Проверка уникальности номера в доме
        if (
            $houseId !== false &&
            $houseId > 0 &&
            $formData['apartment_number'] !== '' &&
            !$apartmentModel->numberExists(
                $houseId,
                $formData['apartment_number'],
                $action === 'update' ? $id : 0
            )
        ) {
            // Номер свободен
        } elseif (
            $houseId !== false &&
            $houseId > 0 &&
            $formData['apartment_number'] !== ''
        ) {
            $errors[] = 'В этом доме уже есть квартира с таким номером.';
        }

        if (empty($errors)) {

            $data = [
                'house_id' => $houseId,
                'apartment_number' => $formData['apartment_number'],
                'area' => $area,
                'rooms_count' => $rooms
            ];

            if ($action === 'add') {
                $apartmentModel->add($data);

                header('Location: index.php?message=added');
                exit;
            }

            if ($action === 'update' && $id > 0) {

                if ($apartmentModel->getById($id)) {
                    $apartmentModel->update($id, $data);

                    header('Location: index.php?message=updated');
                    exit;
                } else {
                    $errors[] = 'Квартира не найдена.';
                }
            }
        }

        if ($action === 'update' && $id > 0) {
            $editApartment = $apartmentModel->getById($id);
        }
    }
}

// Открытие формы редактирования
if (isset($_GET['edit'])) {

    $editApartment = $apartmentModel->getById(
        (int)$_GET['edit']
    );

    if ($editApartment) {
        $formData = $editApartment;
    } else {
        $message = 'not_found';
    }
}

$apartments = $apartmentModel->getAll();
$houses = $apartmentModel->getHouses();
