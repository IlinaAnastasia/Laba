
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Рабочие — ТСЖ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<div class="container py-5">

    <h1 class="fw-bold">Рабочие</h1>
    <p class="text-secondary mb-4">Список сотрудников ТСЖ</p>

    <?php
    $messages = [
        'added' => ['success', 'Рабочий успешно добавлен.'],
        'updated' => ['success', 'Данные рабочего обновлены.'],
        'deleted' => ['success', 'Рабочий удалён.'],
        'linked' => ['danger', 'Нельзя удалить рабочего: он используется в услугах.'],
        'invalid' => ['danger', 'Проверьте правильность заполнения полей: ФИО, телефон, должность и Email.']
    ];
    ?>

    <?php if (isset($messages[$message])): ?>
        <div class="alert alert-<?= $messages[$message][0] ?>">
            <?= htmlspecialchars($messages[$message][1]) ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-3">
                <?= $editWorker ? 'Редактировать рабочего' : 'Добавить рабочего' ?>
            </h5>

            <form method="POST">

                <input type="hidden" name="action"
                       value="<?= $editWorker ? 'update' : 'add' ?>">

                <?php if ($editWorker): ?>
                    <input type="hidden" name="id"
                           value="<?= (int)$editWorker['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">ФИО</label>

                        <input type="text"
                               name="full_name"
                               class="form-control"
                               required
                               value="<?= htmlspecialchars($formData['full_name'] ?? $editWorker['full_name'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Телефон</label>

                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="<?= htmlspecialchars($formData['phone'] ?? $editWorker['phone'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Должность</label>

                        <input type="text"
                               name="position"
                               class="form-control"
                               required
                               value="<?= htmlspecialchars($formData['position'] ?? $editWorker['position'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?= htmlspecialchars($formData['email'] ?? $editWorker['email'] ?? '') ?>">
                    </div>

                    <div class="col-12">

                        <button type="submit" class="btn btn-dark">
                            <?= $editWorker ? 'Сохранить изменения' : 'Добавить рабочего' ?>
                        </button>

                        <?php if ($editWorker): ?>
                            <a href="index.php" class="btn btn-secondary">
                                Отмена
                            </a>
                        <?php endif; ?>

                    </div>

                </div>
            </form>

        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Список рабочих</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>ФИО</th>
                            <th>Телефон</th>
                            <th>Должность</th>
                            <th>Email</th>
                            <th>Действия</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($workers): ?>

                        <?php foreach ($workers as $worker): ?>

                            <tr>

                                <td><?= (int)$worker['id'] ?></td>

                                <td>
                                    <?= htmlspecialchars($worker['full_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($worker['phone'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($worker['position'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($worker['email'] ?? '') ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="show.php?id=<?= (int)$worker['id'] ?>"
                                           class="btn btn-sm btn-info">
                                            Просмотр
                                        </a>

                                        <a href="index.php?edit=<?= (int)$worker['id'] ?>"
                                           class="btn btn-sm btn-outline-dark">
                                            Изменить
                                        </a>

                                        <form method="POST"
                                              onsubmit="return confirm('Удалить этого рабочего?')">

                                            <input type="hidden"
                                                   name="action"
                                                   value="delete">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int)$worker['id'] ?>">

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
                                Рабочих пока нет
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
