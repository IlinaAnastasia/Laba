
<?php

class House
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM houses ORDER BY id DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM houses WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function add($data)
    {
        $sql = "INSERT INTO houses
                (address, floors, apartments_count, year_built)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['address'],
            $data['floors'],
            $data['apartments_count'],
            $data['year_built']
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE houses
                SET address = ?,
                    floors = ?,
                    apartments_count = ?,
                    year_built = ?
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['address'],
            $data['floors'],
            $data['apartments_count'],
            $data['year_built'],
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM apartments WHERE house_id = ?"
        );

        $stmt->execute([$id]);

        if ($stmt->fetchColumn() > 0) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "DELETE FROM houses WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}
