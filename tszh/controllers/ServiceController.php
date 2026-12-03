
<?php

require_once __DIR__ . '/../models/Service.php';

$serviceModel = new Service($pdo);

$message = $_GET['message'] ?? '';
$errors = [];
$editService = null;

$uploadDirectory = __DIR__ . '/../uploads/';

$formData = [
    'name' => '',
    'worker_id' => '',
    'description' => '',
    'cost' => ''
];

// Загрузка и проверка фотографии
function uploadServiceImage($file, $uploadDirectory)
{
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['error' => 'Выберите фотографию услуги.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'Не удалось загрузить фотографию.'];
    }

    // Максимальный размер — 5 МБ
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['error' => 'Размер фотографии не должен превышать 5 МБ.'];
    }

    // Проверяем настоящий MIME-тип файла
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowedTypes[$mime])) {
        return ['error' => 'Разрешены только изображения JPG, PNG и WEBP.'];
    }

    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0755, true);
    }

    // Уникальное имя на основе случайного идентификатора
    $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

    $destination = $uploadDirectory . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['error' => 'Не удалось сохранить фотографию на сервере.'];
    }

    return ['path' => 'uploads/' . $fileName];
}

// Удаление фотографии с сервера
function deleteServiceImage($imagePath)
{
    if (!$imagePath) {
        return;
    }

    $filePath = __DIR__ . '/../' . $imagePath;

    if (is_file($filePath)) {
        unlink($filePath);
    }
}

// Удаление услуги
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {

    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        header('Location: /tszh/services/index.php?message=invalid');
        exit;
    }

    $service = $serviceModel->getById($id);

    if (!$service) {
        header('Location: /tszh/services/index.php?message=not_found');
        exit;
    }

    if ($serviceModel->hasRequests($id)) {
        header('Location: /tszh/services/index.php?message=linked');
        exit;
    }

    if ($serviceModel->delete($id)) {
        deleteServiceImage($service['image']);
        header('Location: /tszh/services/index.php?message=deleted');
        exit;
    }

    header('Location: /tszh/services/index.php?message=error');
    exit;
}

// Добавление и редактирование
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    in_array($_POST['action'] ?? '', ['add', 'update'], true)) {

    $action = $_POST['action'];

    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    $formData['name'] = trim($_POST['name'] ?? '');
    $formData['worker_id'] = $_POST['worker_id'] ?? '';
    $formData['description'] = trim($_POST['description'] ?? '');
    $formData['cost'] = trim($_POST['cost'] ?? '');

    // Проверяем название
    if ($formData['name'] === '') {
        $errors[] = 'Введите название услуги.';
    } elseif (mb_strlen($formData['name']) > 150) {
        $errors[] = 'Название не должно превышать 150 символов.';
    }

    // Проверяем работника
    $workerId = filter_var($formData['worker_id'], FILTER_VALIDATE_INT);

    if (!$workerId || $workerId <= 0 ||
        !$serviceModel->workerExists($workerId)) {
        $errors[] = 'Выберите существующего работника.';
    }

    // Проверяем описание
    if (mb_strlen($formData['description']) > 2000) {
        $errors[] = 'Описание не должно превышать 2000 символов.';
    }

    // Проверяем стоимость
    $cost = filter_var($formData['cost'], FILTER_VALIDATE_FLOAT);

    if ($cost === false || $cost < 0 || $cost > 100000000) {
        $errors[] = 'Укажите корректную стоимость от 0 до 100 000 000.';
    }

    $oldService = null;

    if ($action === 'update') {
        if (!$id || $id <= 0) {
            $errors[] = 'Некорректный идентификатор услуги.';
        } else {
            $oldService = $serviceModel->getById($id);

            if (!$oldService) {
                $errors[] = 'Услуга не найдена.';
            }
        }
    }

    $newImage = null;

    // Новая фотография обязательна только при добавлении
    if (empty($errors)) {
        $file = $_FILES['image'] ?? null;

        if ($action === 'add' ||
            ($file && $file['error'] !== UPLOAD_ERR_NO_FILE)) {

            $uploadResult = uploadServiceImage($file, $uploadDirectory);

            if (isset($uploadResult['error'])) {
                $errors[] = $uploadResult['error'];
            } else {
                $newImage = $uploadResult['path'];
            }
        }
    }

    if (empty($errors)) {
        $imagePath = $newImage ?? $oldService['image'];

        $data = [
            'image' => $imagePath,
            'name' => $formData['name'],
            'worker_id' => $workerId,
            'description' => $formData['description'],
            'cost' => $cost
        ];

        try {
            if ($action === 'add') {
                $serviceModel->add($data);
                header('Location: /tszh/services/index.php?message=added');
                exit;
            }

            if ($serviceModel->update($id, $data)) {
                // Удаляем старую фотографию только после успешного обновления
                if ($newImage !== null) {
                    deleteServiceImage($oldService['image']);
                }

                header('Location: /tszh/services/index.php?message=updated');
                exit;
            }

            // Если обновление не удалось, удаляем загруженную фотографию
            if ($newImage !== null) {
                deleteServiceImage($newImage);
            }

            $errors[] = 'Не удалось обновить услугу.';

        } catch (PDOException $e) {
            if ($newImage !== null) {
                deleteServiceImage($newImage);
            }

            $errors[] = 'Ошибка сохранения данных. Проверьте введённую информацию.';
        }
    }

    if ($action === 'update' && $oldService) {
        $editService = $oldService;
    }
}

// Получение услуги для редактирования
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['edit'])) {

    $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $editService = $serviceModel->getById($id);

        if ($editService) {
            $formData = [
                'name' => $editService['name'],
                'worker_id' => $editService['worker_id'],
                'description' => $editService['description'],
                'cost' => $editService['cost']
            ];
        } else {
            $message = 'not_found';
        }
    }
}

$services = $serviceModel->getAll();
$workers = $serviceModel->getWorkers();
