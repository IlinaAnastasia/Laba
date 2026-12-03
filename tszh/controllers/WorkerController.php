
<?php

require_once __DIR__ . '/../models/Worker.php';

$workerModel = new Worker($pdo);

$message = '';
$editWorker = null;
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'add' || $action === 'update') {

        $data = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'position' => trim($_POST['position'] ?? ''),
            'email' => trim($_POST['email'] ?? '')
        ];

        $errors = [];

        // Проверка ФИО
        if ($data['full_name'] === '') {
            $errors[] = 'ФИО не может быть пустым';
        } elseif (
            mb_strlen($data['full_name']) > 255 ||
            !preg_match('/^[\p{L}\s]+$/u', $data['full_name'])
        ) {
            $errors[] = 'ФИО должно содержать только буквы и пробелы';
        }

        // Проверка телефона
        if ($data['phone'] !== '') {
            if (!preg_match('/^[0-9]{7,15}$/', $data['phone'])) {
                $errors[] = 'Телефон должен содержать только цифры от 7 до 15';
            }
        }

        // Проверка должности
        if ($data['position'] === '') {
            $errors[] = 'Должность не может быть пустой';
        } elseif (
            mb_strlen($data['position']) > 255 ||
            !preg_match('/^[\p{L}\s]+$/u', $data['position'])
        ) {
            $errors[] = 'Должность должна содержать только буквы и пробелы';
        }

        // Проверка Email
        if ($data['email'] !== '') {
            if (
                !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
                mb_strlen($data['email']) > 255
            ) {
                $errors[] = 'Введите правильный Email';
            }
        }

        if (!empty($errors)) {

            $message = 'invalid';
            $formData = $data;

            // Если редактируем работника, сохраняем режим редактирования
            if ($action === 'update' && $id > 0) {
                $editWorker = $workerModel->getById($id);
            }

        } else {

            // Добавление работника
            if ($action === 'add') {
                $workerModel->add($data);

                header('Location: index.php?message=added');
                exit;
            }

            // Изменение работника
            if ($action === 'update' && $id > 0) {
                $workerModel->update($id, $data);

                header('Location: index.php?message=updated');
                exit;
            }
        }
    }

    // Удаление работника
    if ($action === 'delete' && $id > 0) {

        $result = $workerModel->delete($id);

        if ($result) {
            header('Location: index.php?message=deleted');
        } else {
            header('Location: index.php?message=linked');
        }

        exit;
    }
}

// Получение работника для редактирования
if (isset($_GET['edit'])) {
    $editWorker = $workerModel->getById((int)$_GET['edit']);
}

// Получение всех работников
$workers = $workerModel->getAll();

// Получение сообщения
$message = $_GET['message'] ?? $message;
