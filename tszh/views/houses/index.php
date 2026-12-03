
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Дома — ТСЖ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<div class="container py-5">

    <h1 class="fw-bold">Дома</h1>
    <p class="text-secondary mb-4">
        Управление многоквартирными домами
    </p>

    <?php
    $messages = [
        'added' => ['success', 'Дом успешно добавлен.'],
        'updated' => ['success', 'Данные дома обновлены.'],
        'deleted' => ['success', 'Дом успешно удалён.'],
        'linked' => ['danger', 'Нельзя удалить дом: к нему привязаны квартиры.'],
        'not_found' => ['warning', 'Дом не найден.']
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

    <!-- Форма добавления и редактирования -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-3">
                <?= $editHouse ? 'Редактировать дом' : 'Добавить дом' ?>
            </h5>

            <form method="POST">

                <input type="hidden" name="action"
                       value="<?= $editHouse ? 'update' : 'add' ?>">

                <?php if ($editHouse): ?>
                    <input type="hidden" name="id"
                           value="<?= (int)$editHouse['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label">Адрес дома</label>
                        <input type="text" name="address"
                               class="form-control" maxlength="255"
                               required
                               placeholder="Например: г. Москва, ул. Ленина, д. 10"
                               value="<?= htmlspecialchars($formData['address'] ?? $editHouse['address'] ?? '') ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Количество этажей</label>
                        <input type="number" name="floors"
                               class="form-control"
                               min="1" max="100" required
                               value="<?= htmlspecialchars((string)($formData['floors'] ?? $editHouse['floors'] ?? '')) ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Количество квартир</label>
                        <input type="number" name="apartments_count"
                               class="form-control"
                               min="1" max="10000" required
                               value="<?= htmlspecialchars((string)($formData['apartments_count'] ?? $editHouse['apartments_count'] ?? '')) ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Год постройки</label>
                        <input type="number" name="year_built"
                               class="form-control"
                               min="1800" max="<?= date('Y') ?>"
                               required
                               value="<?= htmlspecialchars((string)($formData['year_built'] ?? $editHouse['year_built'] ?? '')) ?>">
                    </div>

                    <div class="col-12">

                        <button type="submit" class="btn btn-dark">
                            <?= $editHouse ? 'Сохранить изменения' : 'Добавить дом' ?>
                        </button>

                        <?php if ($editHouse): ?>
                            <a href="index.php" class="btn btn-secondary">
                                Отмена
                            </a>
                        <?php endif; ?>

                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- Таблица домов -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Список домов</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Адрес</th>
                            <th>Этажи</th>
                            <th>Квартиры</th>
                            <th>Год постройки</th>
                            <th>Действия</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($houses): ?>

                        <?php foreach ($houses as $house): ?>

                            <tr>
                                <td><?= (int)$house['id'] ?></td>

                                <td>
                                    <?= htmlspecialchars($house['address']) ?>
                                </td>

                                <td><?= (int)$house['floors'] ?></td>

                                <td><?= (int)$house['apartments_count'] ?></td>

                                <td><?= (int)$house['year_built'] ?></td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="show.php?id=<?= (int)$house['id'] ?>"
                                           class="btn btn-sm btn-info">
                                            Просмотр
                                        </a>

                                        <a href="index.php?edit=<?= (int)$house['id'] ?>"
                                           class="btn btn-sm btn-outline-dark">
                                            Изменить
                                        </a>

                                        <form method="POST"
                                              onsubmit="return confirm('Удалить этот дом?')">

                                            <input type="hidden" name="action" value="delete">

                                            <input type="hidden" name="id"
                                                   value="<?= (int)$house['id'] ?>">

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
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
                                Домов пока нет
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
