<?php
require_once __DIR__ . '/database.php';


class RealEstateDatabase {
    private PDO $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }


    public function addUser($name, $contact, $pass, $type) {
        $sql = "INSERT INTO Users (user_name, contact_info, password_hash, user_type)
                VALUES (:user_name, :contact_info, :passwordHash, :user_type)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':user_name'    => $name,
            ':contact_info' => $contact,
            ':passwordHash' => $pass,
            ':user_type'    => $type
        ]);
    }

    public function getUserByUsername($user_name) {
        $stmt = $this->conn->prepare("SELECT * FROM Users WHERE user_name = ?");
        $stmt->execute([$user_name]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function getUserDetails(int $user_id) {
     
        $stmt = $this->conn->prepare("SELECT * FROM Users WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) return null;


        $stmt2 = $this->conn->prepare(
            "SELECT i.*, p.title AS property_title
             FROM Inquiries i
             JOIN Properties p ON i.property_id = p.property_id
             WHERE i.user_id = :user_id"
        );
        $stmt2->execute([':user_id' => $user_id]);
        $user['inquiries'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);

        $stmt3 = $this->conn->prepare(
            "SELECT f.*, p.title AS property_title
             FROM Favorites f
             JOIN Properties p ON f.property_id = p.property_id
             WHERE f.user_id = :user_id"
        );
        $stmt3->execute([':user_id' => $user_id]);
        $user['favorites'] = $stmt3->fetchAll(PDO::FETCH_ASSOC);


        $stmt4 = $this->conn->prepare(
            "SELECT t.*, p.title AS property_title
             FROM Transactions t
             JOIN Properties p ON t.property_id = p.property_id
             WHERE t.user_id = :user_id"
        );
        $stmt4->execute([':user_id' => $user_id]);
        $user['transactions'] = $stmt4->fetchAll(PDO::FETCH_ASSOC);

        return $user;
    }

    public function addProperty(string $title, string $property_type, string $address,
                                string $city, float $price, string $status, int $agent_id): bool {
        $sql = "INSERT INTO Properties (title, property_type, address, city, price, status, agent_id)
                VALUES (:title, :property_type, :address, :city, :price, :status, :agent_id)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':title'         => $title,
            ':property_type' => $property_type,
            ':address'       => $address,
            ':city'          => $city,
            ':price'         => $price,
            ':status'        => $status,
            ':agent_id'      => $agent_id
        ]);
    }

    public function getAllProperties(): array {
        $sql = "SELECT p.*, u.user_name AS agent_name
                FROM Properties p
                JOIN Users u ON p.agent_id = u.user_id
                ORDER BY p.property_id DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    public function getPropertyById(int $property_id) {
        $sql = "SELECT p.*, u.user_name AS agent_name
                FROM Properties p
                JOIN Users u ON p.agent_id = u.user_id
                WHERE p.property_id = :property_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':property_id' => $property_id]);
        return $stmt->fetch();
    }
    public function getPropertiesByCity(string $city): array {
        $sql = "SELECT p.*, u.user_name AS agent_name
                FROM Properties p
                JOIN Users u ON p.agent_id = u.user_id
                WHERE p.city = :city
                ORDER BY p.property_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':city' => $city]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addInquiry(int $user_id, int $property_id, string $message): bool {
        $sql = "INSERT INTO Inquiries (user_id, property_id, message, inquiry_date)
                VALUES (:user_id, :property_id, :message, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':user_id'     => $user_id,
            ':property_id' => $property_id,
            ':message'     => $message
        ]);
    }
    public function addFavorite(int $user_id, int $property_id): bool {
        $sql = "INSERT INTO Favorites (user_id, property_id, saved_date)
                VALUES (:user_id, :property_id, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':user_id'     => $user_id,
            ':property_id' => $property_id
        ]);
    }
}
?>
    