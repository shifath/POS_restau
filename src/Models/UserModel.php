<?php
namespace App\Models;

use PDO;

class UserModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM xpro_user");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($user_code) {
        $stmt = $this->pdo->prepare("SELECT * FROM  WHERE user_code = ?");
        $stmt->execute([$user_code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data, $image_data) {
        $sql = "INSERT INTO xpro_user (user_code, user_name, user_NID, user_mobile, user_pass, user_status, user_picture) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['user_code'],
            $data['user_name'],
            $data['user_NID'],
            $data['user_mobile'],
            password_hash($data['user_pass'], PASSWORD_DEFAULT),
            $data['user_status'],
            $image_data
        ]);
    }

    public function update($user_code, $data, $image_data) {
        $sql = "UPDATE xpro_user SET user_name = ?, user_NID = ?, user_mobile = ?, user_status = ?";
        $params = [
            $data['user_name'],
            $data['user_NID'],
            $data['user_mobile'],
            $data['user_status']
        ];

        if (!empty($data['user_pass'])) {
            $sql .= ", user_pass = ?";
            $params[] = password_hash($data['user_pass'], PASSWORD_DEFAULT);
        }

        if ($image_data) {
            $sql .= ", user_picture = ?";
            $params[] = $image_data;
        }

        $sql .= " WHERE user_code = ?";
        $params[] = $user_code;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($user_code) {
        $stmt = $this->pdo->prepare("DELETE FROM xpro_user WHERE user_code = ?");
        return $stmt->execute([$user_code]);
    }
}
