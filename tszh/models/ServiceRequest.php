
<?php

class ServiceRequest
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "SELECT
                    service_requests.*,
                    apartments.apartment_number,
                    apartments.house_id,
                    houses.address,
                    services.name AS service_name
                FROM service_requests
                INNER JOIN apartments
                    ON service_requests.apartment_id = apartments.id
                INNER JOIN houses
                    ON apartments.house_id = houses.id
                INNER JOIN services
                    ON service_requests.service_id = services.id
                ORDER BY service_requests.id DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Получить одну заявку с информацией о квартире, доме и услуге
    public function getById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                service_requests.*,
                apartments.apartment_number,
                apartments.house_id,
                houses.address,
                services.name AS service_name
            FROM service_requests
            INNER JOIN apartments
                ON service_requests.apartment_id = apartments.id
            INNER JOIN houses
                ON apartments.house_id = houses.id
            INNER JOIN services
                ON service_requests.service_id = services.id
            WHERE service_requests.id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    // Получить квартиры для формы
    public function getApartments()
    {
        $sql = "SELECT
                    apartments.id,
                    apartments.apartment_number,
                    houses.address
                FROM apartments
                INNER JOIN houses
                    ON apartments.house_id = houses.id
                ORDER BY houses.address, apartments.apartment_number";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Получить услуги для формы
    public function getServices()
    {
        $stmt = $this->pdo->query(
            "SELECT id, name FROM services ORDER BY name"
        );

        return $stmt->fetchAll();
    }

    // Проверить существование квартиры
    public function apartmentExists($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM apartments WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }

    // Проверить существование услуги
    public function serviceExists($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM services WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }

    // Добавить заявку
    public function add($data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO service_requests
            (apartment_id, service_id, request_date, status, comment)
            VALUES (?, ?, ?, ?, ?)"
        );

        return $stmt->execute([
            $data['apartment_id'],
            $data['service_id'],
            $data['request_date'],
            $data['status'],
            $data['comment']
        ]);
    }

    // Изменить заявку
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE service_requests
            SET apartment_id = ?,
                service_id = ?,
                request_date = ?,
                status = ?,
                comment = ?
            WHERE id = ?"
        );

        return $stmt->execute([
            $data['apartment_id'],
            $data['service_id'],
            $data['request_date'],
            $data['status'],
            $data['comment'],
            $id
        ]);
    }

    // Удалить заявку
    public function delete($id)
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM service_requests WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}
