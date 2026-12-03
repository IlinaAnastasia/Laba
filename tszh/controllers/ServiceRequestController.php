
<?php

require_once __DIR__ . '/../models/ServiceRequest.php';

$requestModel = new ServiceRequest($pdo);

$message = $_GET['message'] ?? '';
$errors = [];
$editRequest = null;

$allowedStatuses = [
    'Новая',
    'В работе',
    'Выполнена',
    'Отклонена'
];

$formData = [
    'apartment_id' => '',
    'service_id' => '',
    'request_date' => date('Y-m-d'),
    'status' => 'Новая',
    'comment' => ''
];

// Удаление заявки
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'delete'
) {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        header('Location: /tszh/requests/index.php?message=invalid');
        exit;
    }

    if (!$requestModel->getById($id)) {
        header('Location: /tszh/requests/index.php?message=not_found');
        exit;
    }

    if ($requestModel->delete($id)) {
        header('Location: /tszh/requests/index.php?message=deleted');
        exit;
    }

    header('Location: /tszh/requests/index.php?message=error');
    exit;
}

// Добавление и редактирование заявки
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    in_array($_POST['action'] ?? '', ['add', 'update'], true)
) {
    $action = $_POST['action'];

    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    $formData['apartment_id'] = $_POST['apartment_id'] ?? '';
    $formData['service_id'] = $_POST['service_id'] ?? '';
    $formData['request_date'] = trim($_POST['request_date'] ?? '');
    $formData['status'] = $_POST['status'] ?? '';
    $formData['comment'] = trim($_POST['comment'] ?? '');

    // Проверка квартиры
    $apartmentId = filter_var(
        $formData['apartment_id'],
        FILTER_VALIDATE_INT
    );

    if (
        !$apartmentId ||
        $apartmentId <= 0 ||
        !$requestModel->apartmentExists($apartmentId)
    ) {
        $errors[] = 'Выберите существующую квартиру.';
    }

    // Проверка услуги
    $serviceId = filter_var(
        $formData['service_id'],
        FILTER_VALIDATE_INT
    );

    if (
        !$serviceId ||
        $serviceId <= 0 ||
        !$requestModel->serviceExists($serviceId)
    ) {
        $errors[] = 'Выберите существующую услугу.';
    }

    // Проверка даты
    $dateObject = DateTime::createFromFormat(
        '!Y-m-d',
        $formData['request_date']
    );

    $dateValid = $dateObject &&
        $dateObject->format('Y-m-d') === $formData['request_date'];

    if (!$dateValid) {
        $errors[] = 'Укажите корректную дату заявки.';
    } elseif ($formData['request_date'] > date('Y-m-d')) {
        $errors[] = 'Дата заявки не может быть в будущем.';
    }

    // Проверка статуса
    if (!in_array($formData['status'], $allowedStatuses, true)) {
        $errors[] = 'Выберите допустимый статус заявки.';
    }

    // Проверка комментария
    if (mb_strlen($formData['comment']) > 2000) {
        $errors[] = 'Комментарий не должен превышать 2000 символов.';
    }

    // Проверка существования заявки при редактировании
    if ($action === 'update') {
        if (!$id || $id <= 0) {
            $errors[] = 'Некорректный номер заявки.';
        } elseif (!$requestModel->getById($id)) {
            $errors[] = 'Заявка не найдена.';
        }
    }

    // Сохранение
    if (empty($errors)) {
        $data = [
            'apartment_id' => $apartmentId,
            'service_id' => $serviceId,
            'request_date' => $formData['request_date'],
            'status' => $formData['status'],
            'comment' => $formData['comment']
        ];

        try {
            if ($action === 'add') {
                $requestModel->add($data);

                header('Location: /tszh/requests/index.php?message=added');
                exit;
            }

            if ($requestModel->update($id, $data)) {
                header('Location: /tszh/requests/index.php?message=updated');
                exit;
            }

            $errors[] = 'Не удалось обновить заявку.';

        } catch (PDOException $e) {
            $errors[] = 'Ошибка сохранения заявки. Проверьте введённые данные.';
        }
    }

    if ($action === 'update' && $id && $id > 0) {
        $editRequest = $requestModel->getById($id);
    }
}

// Получение заявки для редактирования
if (
    $_SERVER['REQUEST_METHOD'] === 'GET' &&
    isset($_GET['edit'])
) {
    $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $editRequest = $requestModel->getById($id);

        if ($editRequest) {
            $formData = [
                'apartment_id' => $editRequest['apartment_id'],
                'service_id' => $editRequest['service_id'],
                'request_date' => $editRequest['request_date'],
                'status' => $editRequest['status'],
                'comment' => $editRequest['comment']
            ];
        } else {
            $message = 'not_found';
        }
    }
}

// Получение данных для страницы
$requests = $requestModel->getAll();
$apartments = $requestModel->getApartments();
$services = $requestModel->getServices();
