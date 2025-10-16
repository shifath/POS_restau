<?php
namespace App\Models;

use PDO;

class UomModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM kpro_uom ORDER BY uom_name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($uom_code)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM kpro_uom WHERE uom_code = ?");
        $stmt->execute([$uom_code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($uom_code, $uom_name, $uom_conv)
    {
        $stmt = $this->pdo->prepare("INSERT INTO kpro_uom (uom_code, uom_name, uom_conv) VALUES (?, ?, ?)");
        return $stmt->execute([$uom_code, $uom_name, $uom_conv]);
    }

    public function update($old_code, $new_code, $uom_name, $uom_conv)
    {
        $stmt = $this->pdo->prepare("UPDATE kpro_uom SET uom_code = ?, uom_name = ?, uom_conv = ? WHERE uom_code = ?");
        return $stmt->execute([$new_code, $uom_name, $uom_conv, $old_code]);
    }

    public function delete($uom_code)
    {
        $stmt = $this->pdo->prepare("DELETE FROM kpro_uom WHERE uom_code = ?");
        return $stmt->execute([$uom_code]);
    }
}