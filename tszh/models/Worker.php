
<?php

class Worker
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM workers ORDER BY id DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM workers WHERE id = ?"
        );
        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function add($data)
    {
        $sql = "INSERT INTO workers
                (full_name, phone, position, email)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['full_name'],
            $data['phone'],
            $data['position'],
            $data['email']
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE workers
                SET full_name = ?,
                    phone = ?,
                    position = ?,
                    email = ?
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['full_name'],
            $data['phone'],
            $data['position'],
            $data['email'],
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM services WHERE worker_id = ?"
        );
        $stmt->execute([$id]);

        if ($stmt->fetchColumn() > 0) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "DELETE FROM workers WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}
