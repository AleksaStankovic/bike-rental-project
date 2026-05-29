<?php

require_once 'CrudInterface.php';

class Bicycle implements CrudInterface
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO bicycles (name, type, price_per_day, status)
                VALUES (:name, :type, :price_per_day, :status)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':name' => $data['name'],
            ':type' => $data['type'],
            ':price_per_day' => $data['price_per_day'],
            ':status' => $data['status']
        ]);
    }

    public function read()
    {
        $sql = "SELECT * FROM bicycles";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM bicycles WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE bicycles 
                SET name = :name, type = :type, price_per_day = :price_per_day, status = :status
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':name' => $data['name'],
            ':type' => $data['type'],
            ':price_per_day' => $data['price_per_day'],
            ':status' => $data['status'],
            ':id' => $id
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM bicycles WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}