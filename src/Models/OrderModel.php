<?php
// src/Models/OrderModel.php
namespace App\Models;

use PDO;
use PDOException;

class OrderModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function save(array $data, string $user_code): string
    {
        try {
            $this->pdo->beginTransaction();

            // 1. Insert into Header Table (cpro_order01)
            $order_ref = "ORD-" . date("Ymd-His");
            $sql_header = "INSERT INTO cpro_order01 (order_ref, order_date, order_name, order_mobile, order_tableno, user_code, tot_discount, service_charge) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_header = $this->pdo->prepare($sql_header);
            $stmt_header->execute([
                $order_ref,
                $data['order_date'],
                $data['order_name'],
                $data['order_mobile'],
                $data['order_tableno'],
                $user_code,
                $data['tot_discount'],
                $data['service_charge']
            ]);

            $order_pkey = $this->pdo->lastInsertId();

            // 2. Insert into Details Table (cpro_order02)
            $sql_details = "INSERT INTO cpro_order02 (orderf_fkey, pro_code, tran_qty, tran_cost) VALUES (?, ?, ?, ?)";
            $stmt_details = $this->pdo->prepare($sql_details);

            foreach ($data['product'] as $index => $pro_code) {
                if (!empty($pro_code)) {
                    $qty = $data['qty'][$index];
                    // We need to fetch the price again to be safe
                    $price_stmt = $this->pdo->prepare("SELECT pro_price FROM apro_file WHERE pro_code = ?");
                    $price_stmt->execute([$pro_code]);
                    $price = $price_stmt->fetchColumn();
                    $stmt_details->execute([$order_pkey, $pro_code, $qty, $price]);
                }
            }

            $this->pdo->commit();
            return $order_pkey;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e; // Re-throw the exception to be handled by the controller
        }
    }

    public function getAll()
    {
        $sql = "SELECT 
                    h.orderh_pkey as order_pkey, 
                    h.order_ref, 
                    h.order_date, 
                    h.order_name, 
                    h.order_tableno, 
                    u.user_name as created_by,
                    (SELECT SUM(d.tran_qty * d.tran_cost) FROM cpro_order02 d WHERE d.orderf_fkey = h.orderh_pkey) as sub_total
                FROM cpro_order01 h
                LEFT JOIN xpro_user u ON h.user_code = u.user_code
                ORDER BY h.order_date DESC, h.orderh_pkey DESC";
        
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSalesReport(string $startDate, string $endDate)
    {
        $sql = "SELECT 
                    h.order_ref, 
                    h.order_date, 
                    h.order_name, 
                    h.tot_discount,
                    h.service_charge,
                    (SELECT SUM(d.tran_qty * d.tran_cost) FROM cpro_order02 d WHERE d.orderf_fkey = h.orderh_pkey) as sub_total
                FROM cpro_order01 h
                WHERE h.order_date BETWEEN ? AND ?
                ORDER BY h.order_date ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$startDate, $endDate]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}