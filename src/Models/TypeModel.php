<?php
namespace App\Models;

use PDO;

class TypeModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM kpro_type ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($type_code)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM kpro_type WHERE type_code = ?");
        $stmt->execute([$type_code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($type_code, $type_name)
    {
        $stmt = $this->pdo->prepare("INSERT INTO kpro_type (type_code, type_name) VALUES (?, ?)");
        return $stmt->execute([$type_code, $type_name]);
    }

    public function update($old_code, $new_code, $type_name)
    {
        $stmt = $this->pdo->prepare("UPDATE kpro_type SET type_code = ?, type_name = ? WHERE type_code = ?");
        return $stmt->execute([$new_code, $type_name, $old_code]);
    }

    public function delete($type_code)
    {
        $stmt = $this->pdo->prepare("DELETE FROM kpro_type WHERE type_code = ?");
        return $stmt->execute([$type_code]);
    }
}