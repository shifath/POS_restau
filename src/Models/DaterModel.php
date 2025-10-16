<?php
namespace App\Models;

use PDO;

class DaterModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getSettings()
    {
        $stmt = $this->pdo->query("SELECT dater_id, start_date, end_date, tot_discount, service_charge FROM ypro_daterxxxx ORDER BY dater_id LIMIT 1");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateSettings($data)
    {
        $sql = "UPDATE ypro_daterxxxx SET start_date=?, end_date=?, tot_discount=?, service_charge=? WHERE dater_id=?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['start_date'],
            $data['end_date'],
            $data['tot_discount'],
            $data['service_charge'],
            $data['dater_id']
        ]);
    }
}