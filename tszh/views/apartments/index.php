
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Квартиры — ТСЖ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<div class="container py-5">

    <h1 class="fw-bold">Квартиры</h1>
    <p class="text-secondary mb-4">
        Учёт квартир в многоквартирных домах
    </p>

    <?php
    $messages = [
        'added' => ['success', 'Квартира успешно добавлена.'],
        'updated' => ['success', 'Данные квартиры обновлены.'],
        'deleted' => ['success', 'Квартира удалена.'],
        'linked' => ['danger', 'Нельзя удалить квартиру: на неё оформлены заявки.'],
        'not_found' => ['warning', 'Квартира не найдена.']
    ];
    ?>

    <?php if (isset($messages[$message])): ?>
        <div class="alert alert-<?= $messages[$message][0] ?>">
            <?= htmlspecialchars($messages[$message][1]) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Проверьте введённые данные:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (empty($houses)): ?>
        <div class="alert alert-warning">
            Сначала добавьте хотя бы один дом в разделе «Дома».
        </div>
    <?php endif; ?>

    <!-- Форма квартиры -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-3">
                <?= $editApartment ? 'Редактировать квартиру' : 'Добавить квартиру' ?>
            </h5>

            <form method="POST">

                <input type="hidden" name="action"
                       value="<?= $editApartment ? 'update' : 'add' ?>">

                <?php if ($editApartment): ?>
                    <input type="hidden" name="id"
                           value="<?= (int)$editApartment['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Дом</label>

                        <select name="house_id" class="form-select" required>
                            <option value="">Выберите дом</option>

                            <?php foreach ($houses as $house): ?>
                                <option value="<?= (int)$house['id'] ?>"
                                    <?= (string)$formData['house_id'] ===
                                        (string)$house['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($house['address']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Номер квартиры</label>
                        <input type="text" name="apartment_number"
                               class="form-control" maxlength="20"
                               required
                               value="<?= htmlspecialchars((string)$formData['apartment_number']) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Площадь (м²)</label>
                        <input type="number" name="area"
                               class="form-control"
                               min="0.01" max="10000"
                               step="0.01" required
                               value="<?= htmlspecialchars((string)$formData['area']) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Количество комнат</label>
                        <input type="number" name="rooms_count"
                               class="form-control"
                               min="1" max="20" required
                               value="<?= htmlspecialchars((string)$formData['rooms_count']) ?>">
                    </div>

                    <div class="col-12">

                        <button type="submit" class="btn btn-dark"
                                <?= empty($houses) ? 'disabled' : '' ?>>
                            <?= $editApartment ? 'Сохранить изменения' : 'Добавить квартиру' ?>
                        </button>

                        <?php if ($editApartment): ?>
                            <a href="index.php" class="btn btn-secondary">
                                Отмена
                            </a>
                        <?php endif; ?>

                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- Список квартир -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Список квартир</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Дом</th>
                            <th>Номер квартиры</th>
                            <th>Площадь</th>
                            <th>Комнаты</th>
                            <th>Действия</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($apartments): ?>

                        <?php foreach ($apartments as $apartment): ?>

                            <tr>
                                <td><?= (int)$apartment['id'] ?></td>

                                <td>
                                    <?= htmlspecialchars($apartment['address']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($apartment['apartment_number']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars((string)$apartment['area']) ?> м²
                                </td>

                                <td><?= (int)$apartment['rooms_count'] ?></td>

                                
                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="show.php?id=<?= (int)$apartment['id'] ?>"
                                        class="btn btn-sm btn-info">
                                            Просмотр
                                        </a>

                                        <a href="index.php?edit=<?= (int)$apartment['id'] ?>"
                                        class="btn btn-sm btn-outline-dark">
                                            Изменить
                                        </a>

                                        <form method="POST"
                                            onsubmit="return confirm('Удалить эту квартиру?')">

                                            <input type="hidden" name="action" value="delete">

                                            <input type="hidden" name="id"
                                                value="<?= (int)$apartment['id'] ?>">

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Удалить
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6"
                                class="text-center text-secondary py-4">
                                Квартир пока нет
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>

</body>
</html>
