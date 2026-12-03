
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Услуги ТСЖ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">
    
<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<?php
$messages = [
    'added' => 'Услуга успешно добавлена.',
    'updated' => 'Услуга успешно обновлена.',
    'deleted' => 'Услуга успешно удалена.',
    'linked' => 'Нельзя удалить услугу: с ней связаны заявки.',
    'not_found' => 'Услуга не найдена.',
    'invalid' => 'Некорректный идентификатор услуги.',
    'error' => 'Не удалось выполнить операцию.'
];
?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Услуги ТСЖ</h2>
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

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <?= $editService ? 'Редактирование услуги' : 'Добавление услуги' ?>
            </h5>
        </div>

        <div class="card-body">

            <?php if (empty($workers)): ?>
                <div class="alert alert-warning">
                    Сначала добавьте хотя бы одного работника в разделе «Работники».
                </div>
            <?php endif; ?>

            <form method="POST"
                  enctype="multipart/form-data"
                  action="/tszh/services/index.php">

                <input type="hidden"
                       name="action"
                       value="<?= $editService ? 'update' : 'add' ?>">

                <?php if ($editService): ?>
                    <input type="hidden"
                           name="id"
                           value="<?= (int)$editService['id'] ?>">
                <?php endif; ?>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Название услуги</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               maxlength="150"
                               required
                               value="<?= htmlspecialchars($formData['name']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ответственный работник</label>
                        <select name="worker_id" class="form-select" required>
                            <option value="">Выберите работника</option>

                            <?php foreach ($workers as $worker): ?>
                                <option value="<?= (int)$worker['id'] ?>"
                                    <?= (string)$formData['worker_id'] === (string)$worker['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($worker['full_name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Стоимость (руб.)</label>
                        <input type="number"
                               name="cost"
                               class="form-control"
                               min="0"
                               max="100000000"
                               step="0.01"
                               required
                               value="<?= htmlspecialchars((string)$formData['cost']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Фотография услуги</label>
                        <input type="file"
                               name="image"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp"
                               <?= $editService ? '' : 'required' ?>>
                        <div class="form-text">
                            Форматы JPG, PNG, WEBP. Максимальный размер — 5 МБ.
                        </div>
                    </div>

                    <?php if ($editService && !empty($editService['image'])): ?>
                        <div class="col-12 mb-3">
                            <label class="form-label">Текущая фотография</label>
                            <div>
                                <img src="/tszh/<?= htmlspecialchars($editService['image']) ?>"
                                     alt="Фотография услуги"
                                     class="img-thumbnail"
                                     style="max-width: 180px; max-height: 140px;">
                            </div>
                            <div class="form-text">
                                Если новую фотографию не выбирать, останется текущая.
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="col-12 mb-3">
                        <label class="form-label">Описание услуги</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="3"
                                  maxlength="2000"><?= htmlspecialchars($formData['description']) ?></textarea>
                    </div>

                </div>

                <button type="submit"
                        class="btn btn-primary"
                        <?= empty($workers) ? 'disabled' : '' ?>>
                    <?= $editService ? 'Сохранить изменения' : 'Добавить услугу' ?>
                </button>

                <?php if ($editService): ?>
                    <a href="/tszh/services/index.php"
                       class="btn btn-secondary">
                        Отмена
                    </a>
                <?php endif; ?>

            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Список услуг</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Фото</th>
                            <th>Название</th>
                            <th>Работник</th>
                            <th>Описание</th>
                            <th>Стоимость</th>
                            <th style="min-width: 160px;">Действия</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($services)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Услуг пока нет.
                                </td>
                            </tr>
                        <?php else: ?>

                            <?php foreach ($services as $service): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($service['image'])): ?>
                                            <img src="/tszh/<?= htmlspecialchars($service['image']) ?>"
                                                 alt="Фото услуги"
                                                 class="img-thumbnail"
                                                 style="width: 80px; height: 65px; object-fit: cover;">
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($service['name']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($service['full_name']) ?>
                                    </td>

                                    <td>
                                        <?= nl2br(htmlspecialchars($service['description'])) ?>
                                    </td>

                                    <td>
                                        <?= number_format((float)$service['cost'], 2, ',', ' ') ?> ₽
                                    </td>

                                    <td>
                                        <a href="show.php?id=<?= (int)$service['id'] ?>"
                                            class="btn btn-sm btn-info">
                                                Просмотр
                                        </a>
                                        <a href="/tszh/services/index.php?edit=<?= (int)$service['id'] ?>"
                                           class="btn btn-sm btn-warning mb-1">
                                            Изменить
                                        </a>

                                        <form method="POST"
                                              action="/tszh/services/index.php"
                                              class="d-inline"
                                              onsubmit="return confirm('Вы действительно хотите удалить эту услугу?');">

                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int)$service['id'] ?>">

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
