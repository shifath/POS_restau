<?php
// src/Models/ProductModel.php
namespace App\Models;

use PDO;

class ProductModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getProductSummary()
    {
        $sql = "SELECT p.pro_code, p.pro_name, t.type_name, u.uom_name, p.pro_price, p.pro_cost, p.pro_status
                FROM apro_file p
                LEFT JOIN kpro_type t ON p.type_id = t.type_code
                LEFT JOIN kpro_uom u ON p.uom_id = u.uom_code
                ORDER BY p.pro_name ASC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($pro_code)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM apro_file WHERE pro_code = ?");
        $stmt->execute([$pro_code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($pro_code, $data, $image_data)
    {
        $params = [
            $data['pro_name'],
            $data['pro_price'],
            $data['pro_cost'],
            $data['type_id'],
            $data['uom_id'],
            $data['pro_status']
        ];

        if ($image_data !== null) {
            $sql = "UPDATE apro_file SET 
                        pro_name=?, pro_price=?, pro_cost=?, type_id=?, uom_id=?, pro_status=?, pro_image=?
                    WHERE pro_code=?";
            $params[] = $image_data;
        } else {
            $sql = "UPDATE apro_file SET 
                        pro_name=?, pro_price=?, pro_cost=?, type_id=?, uom_id=?, pro_status=?
                    WHERE pro_code=?";
        }

        $params[] = $pro_code;

        $stmt = $this->pdo->prepare($sql);
        // PDO can handle blob data directly in execute, no need for bindParam with LOB
        return $stmt->execute($params);
    }

    public function create($data, $image_data)
    {
        $sql = "INSERT INTO apro_file (pro_code, pro_name, pro_image, pro_price, pro_cost, type_id, uom_id, pro_status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);

        // PDO can handle blob data directly in execute array
        return $stmt->execute([
            $data['pro_code'],
            $data['pro_name'],
            $image_data,
            $data['pro_price'],
            $data['pro_cost'],
            $data['type_id'],
            $data['uom_id'],
            $data['pro_status']
        ]);
    }

    public function delete($pro_code) {
        $stmt = $this->pdo->prepare("DELETE FROM apro_file WHERE pro_code = ?");
        return $stmt->execute([$pro_code]);
    }
}