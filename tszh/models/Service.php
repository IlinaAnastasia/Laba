
<?php

class Service
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Получить все услуги вместе с именами работников
    public function getAll()
    {
        $sql = "SELECT services.*, workers.full_name
                FROM services
                INNER JOIN workers ON services.worker_id = workers.id
                ORDER BY services.id DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Получение одной услуги вместе с ФИО работника
    public function getById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT services.*, workers.full_name
            FROM services
            INNER JOIN workers ON services.worker_id = workers.id
            WHERE services.id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    // Получить список работников для формы
    public function getWorkers()
    {
        $stmt = $this->pdo->query(
            "SELECT id, full_name FROM workers ORDER BY full_name"
        );

        return $stmt->fetchAll();
    }

    // Проверить существование работника
    public function workerExists($workerId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM workers WHERE id = ?"
        );
        $stmt->execute([$workerId]);

        return $stmt->fetchColumn() > 0;
    }

    public function add($data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO services
            (image, name, worker_id, description, cost)
            VALUES (?, ?, ?, ?, ?)"
        );

        return $stmt->execute([
            $data['image'],
            $data['name'],
            $data['worker_id'],
            $data['description'],
            $data['cost']
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE services
            SET image = ?, name = ?, worker_id = ?,
                description = ?, cost = ?
            WHERE id = ?"
        );

        return $stmt->execute([
            $data['image'],
            $data['name'],
            $data['worker_id'],
            $data['description'],
            $data['cost'],
            $id
        ]);
    }

    // Проверить, есть ли заявки на эту услугу
    public function hasRequests($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM service_requests WHERE service_id = ?"
        );
        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }

    public function delete($id)
    {
        if ($this->hasRequests($id)) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "DELETE FROM services WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}
