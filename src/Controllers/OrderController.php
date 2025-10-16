<?php
// src/Controllers/OrderController.php
namespace App\Controllers;

use App\Models\OrderModel;
use Exception;

class OrderController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function showOrderEntryForm()
    {
        if (!isset($_SESSION['user_code'])) {
            // A better approach would be a dedicated error/login page
            echo "<p class='text-center text-red-600 mt-10'>Please login to place an order.</p>";
            exit;
        }

        // Fetch active products
        $product_result = $this->pdo->query("SELECT pro_code, pro_name, pro_price FROM apro_file WHERE pro_status='Y' ORDER BY pro_name");
        $products = $product_result->fetchAll(\PDO::FETCH_ASSOC);

        // Fetch active discount
        $today = date('Y-m-d');
        $dater_query = $this->pdo->prepare("SELECT tot_discount, service_charge FROM ypro_dater WHERE ? BETWEEN start_date AND end_date LIMIT 1");
        $dater_query->execute([$today]);

        $active_discount = 0.00;
        $active_service = 0.00;

        if ($dater_query->rowCount() > 0) {
            $data = $dater_query->fetch(\PDO::FETCH_ASSOC);
            $active_discount = $data['tot_discount'];
            $active_service = $data['service_charge'];
        }

        require_once __DIR__ . '/../Views/orders/entry.php';
    }

    public function saveOrder()
    {
        if (!isset($_SESSION['user_code'])) {
            die("Unauthorized access.");
        }

        $orderModel = new OrderModel($this->pdo);

        try {
            $orderId = $orderModel->save($_POST, $_SESSION['user_code']);
            // Redirect to the view page for the newly created order
            header("Location: /pos_restau/order/view/" . $orderId);
            exit();
        } catch (Exception $e) {
            // Log the error and show a user-friendly message
            error_log($e->getMessage());
            die("There was an error saving your order. Please try again.");
        }
    }

    public function list()
    {
        if (!isset($_SESSION['user_code'])) {
            // A better approach would be a dedicated error/login page
            header('Location: /pos_restau/login');
            exit;
        }

        $orderModel = new OrderModel($this->pdo);
        $orders = $orderModel->getAll();

        require_once __DIR__ . '/../Views/orders/list.php';
    }
}