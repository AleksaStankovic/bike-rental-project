<?php

require_once 'CrudInterface.php';

class Reservation implements CrudInterface
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO reservations (user_id, bicycle_id, reservation_date)
                VALUES (:user_id, :bicycle_id, :reservation_date)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':user_id' => $data['user_id'],
            ':bicycle_id' => $data['bicycle_id'],
            ':reservation_date' => $data['reservation_date']
        ]);
    }

    public function read()
    {
        $sql = "SELECT reservations.*, users.full_name, bicycles.name AS bicycle_name
                FROM reservations
                JOIN users ON reservations.user_id = users.id
                JOIN bicycles ON reservations.bicycle_id = bicycles.id
                ORDER BY reservations.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByUser($userId)
    {
        $sql = "SELECT reservations.*, bicycles.name AS bicycle_name, bicycles.type, bicycles.price_per_day
                FROM reservations
                JOIN bicycles ON reservations.bicycle_id = bicycles.id
                WHERE reservations.user_id = :user_id
                ORDER BY reservations.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($id, $data)
    {
        return false;
    }

    public function delete($id)
    {
        $sql = "DELETE FROM reservations WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}