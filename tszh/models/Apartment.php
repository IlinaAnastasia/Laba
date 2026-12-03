
<?php

class Apartment
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    public function getAll()
    {
        $sql = "SELECT apartments.*, houses.address
                FROM apartments
                INNER JOIN houses ON apartments.house_id = houses.id
                ORDER BY apartments.id DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

 
    public function getById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT apartments.*, houses.address
            FROM apartments
            INNER JOIN houses ON apartments.house_id = houses.id
            WHERE apartments.id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    // Получение списка домов для выпадающего списка
    public function getHouses()
    {
        return $this->pdo->query(
            "SELECT id, address FROM houses ORDER BY address"
        )->fetchAll();
    }

    // Проверка существования дома
    public function houseExists($houseId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM houses WHERE id = ?"
        );

        $stmt->execute([$houseId]);

        return $stmt->fetchColumn() > 0;
    }

    // Проверка уникальности номера квартиры в одном доме
    public function numberExists($houseId, $number, $excludeId = 0)
    {
        $sql = "SELECT COUNT(*) FROM apartments
                WHERE house_id = ? AND apartment_number = ?";

        $params = [$houseId, $number];

        if ($excludeId > 0) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() > 0;
    }

    // Добавление квартиры
    public function add($data)
    {
        $sql = "INSERT INTO apartments
                (house_id, apartment_number, area, rooms_count)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['house_id'],
            $data['apartment_number'],
            $data['area'],
            $data['rooms_count']
        ]);
    }

    // Редактирование квартиры
    public function update($id, $data)
    {
        $sql = "UPDATE apartments
                SET house_id = ?,
                    apartment_number = ?,
                    area = ?,
                    rooms_count = ?
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['house_id'],
            $data['apartment_number'],
            $data['area'],
            $data['rooms_count'],
            $id
        ]);
    }

    // Удаление с проверкой заявок
    public function delete($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM service_requests
             WHERE apartment_id = ?"
        );

        $stmt->execute([$id]);

        if ($stmt->fetchColumn() > 0) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "DELETE FROM apartments WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}
