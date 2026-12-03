
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Заявки ТСЖ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<?php
$messages = [
    'added' => 'Заявка успешно добавлена.',
    'updated' => 'Заявка успешно обновлена.',
    'deleted' => 'Заявка успешно удалена.',
    'not_found' => 'Заявка не найдена.',
    'invalid' => 'Некорректный номер заявки.',
    'error' => 'Не удалось выполнить операцию.'
];
?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Заявки ТСЖ</h2>
    </div>

    <?php if (isset($messages[$message])): ?>
        <div class="alert alert-info alert-dismissible fade show">
            <?= htmlspecialchars($messages[$message]) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (empty($apartments) || empty($services)): ?>
        <div class="alert alert-warning">
            Для создания заявки необходимо добавить хотя бы одну квартиру
            и одну услугу.
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-white">
            <h5 class="mb-0">
                <?= $editRequest ? 'Редактирование заявки' : 'Добавление заявки' ?>
            </h5>
        </div>

        <div class="card-body">

            <form method="POST" action="/tszh/requests/index.php">

                <input type="hidden"
                       name="action"
                       value="<?= $editRequest ? 'update' : 'add' ?>">

                <?php if ($editRequest): ?>
                    <input type="hidden"
                           name="id"
                           value="<?= (int)$editRequest['id'] ?>">
                <?php endif; ?>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Квартира</label>

                        <select name="apartment_id"
                                class="form-select"
                                required>

                            <option value="">Выберите квартиру</option>

                            <?php foreach ($apartments as $apartment): ?>
                                <option value="<?= (int)$apartment['id'] ?>"
                                    <?= (string)$formData['apartment_id'] === (string)$apartment['id'] ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($apartment['address']) ?>,
                                    кв. <?= htmlspecialchars($apartment['apartment_number']) ?>

                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Услуга</label>

                        <select name="service_id"
                                class="form-select"
                                required>

                            <option value="">Выберите услугу</option>

                            <?php foreach ($services as $service): ?>
                                <option value="<?= (int)$service['id'] ?>"
                                    <?= (string)$formData['service_id'] === (string)$service['id'] ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($service['name']) ?>

                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Дата заявки</label>

                        <input type="date"
                               name="request_date"
                               class="form-control"
                               max="<?= date('Y-m-d') ?>"
                               required
                               value="<?= htmlspecialchars($formData['request_date']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Статус заявки</label>

                        <select name="status"
                                class="form-select"
                                required>

                            <?php foreach ($allowedStatuses as $status): ?>
                                <option value="<?= htmlspecialchars($status) ?>"
                                    <?= $formData['status'] === $status ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($status) ?>

                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Комментарий</label>

                        <textarea name="comment"
                                  class="form-control"
                                  rows="3"
                                  maxlength="2000"
                                  placeholder="Дополнительная информация о заявке"><?= htmlspecialchars($formData['comment']) ?></textarea>
                    </div>

                </div>

                <button type="submit"
                        class="btn btn-primary"
                        <?= empty($apartments) || empty($services) ? 'disabled' : '' ?>>

                    <?= $editRequest ? 'Сохранить изменения' : 'Добавить заявку' ?>

                </button>

                <?php if ($editRequest): ?>
                    <a href="/tszh/requests/index.php"
                       class="btn btn-secondary">
                        Отмена
                    </a>
                <?php endif; ?>

            </form>

        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-white">
            <h5 class="mb-0">Список заявок</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>№</th>
                            <th>Адрес дома</th>
                            <th>Квартира</th>
                            <th>Услуга</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th>Комментарий</th>
                            <th style="min-width: 160px;">Действия</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($requests)): ?>

                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    Заявок пока нет.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($requests as $request): ?>

                                <tr>

                                    <td><?= (int)$request['id'] ?></td>

                                    <td>
                                        <?= htmlspecialchars($request['address']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($request['apartment_number']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($request['service_name']) ?>
                                    </td>

                                    <td>
                                        <?= date('d.m.Y', strtotime($request['request_date'])) ?>
                                    </td>

                                    <td>
                                        <?php
                                        $statusColors = [
                                            'Новая' => 'primary',
                                            'В работе' => 'warning',
                                            'Выполнена' => 'success',
                                            'Отклонена' => 'danger'
                                        ];

                                        $color = $statusColors[$request['status']] ?? 'secondary';
                                        ?>

                                        <span class="badge bg-<?= $color ?>">
                                            <?= htmlspecialchars($request['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= nl2br(htmlspecialchars($request['comment'])) ?>
                                    </td>

                                    <td>
                                        <a href="show.php?id=<?= (int)$request['id'] ?>"
                                            class="btn btn-sm btn-info">
                                            Просмотр
                                        </a>
                                        <a href="/tszh/requests/index.php?edit=<?= (int)$request['id'] ?>"
                                           class="btn btn-sm btn-warning mb-1">
                                            Изменить
                                        </a>

                                        <form method="POST"
                                              action="/tszh/requests/index.php"
                                              class="d-inline"
                                              onsubmit="return confirm('Вы действительно хотите удалить заявку?');">

                                            <input type="hidden"
                                                   name="action"
                                                   value="delete">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int)$request['id'] ?>">

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger mb-1">
                                                Удалить
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

</body>
</html>
