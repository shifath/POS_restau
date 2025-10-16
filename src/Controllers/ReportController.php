<?php
// src/Controllers/ReportController.php
namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ProductModel;

class ReportController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function productSummary()
    {
        if (!isset($_SESSION['user_code'])) {
            header('Location: /pos_restau/login');
            exit;
        }

        $productModel = new ProductModel($this->pdo);
        $products = $productModel->getProductSummary();

        // Pass products to the view
        require_once __DIR__ . '/../Views/reports/product_summary.php';
    }

    public function salesReport()
    {
        if (!isset($_SESSION['user_code'])) {
            header('Location: /pos_restau/login');
            exit;
        }

        // Default to today's date if not provided in the URL
        $startDate = $_GET['start_date'] ?? date('Y-m-d');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');

        $orderModel = new OrderModel($this->pdo);
        $salesData = $orderModel->getSalesReport($startDate, $endDate);

        // Pass the fetched data and dates to the view
        require_once __DIR__ . '/../Views/reports/sales_report.php';
    }
}