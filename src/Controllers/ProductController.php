<?php
// src/Controllers/ProductController.php
namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\TypeModel;
use App\Models\UomModel;

class ProductController
{
    private $pdo;
    private $productModel;
    private $typeModel;
    private $uomModel;

    public function __construct($pdo)
    {
        if (!isset($_SESSION['user_code'])) {
            header('Location: /pos_restau/login');
            exit;
        }
        $this->pdo = $pdo;
        $this->productModel = new ProductModel($this->pdo);
        $this->typeModel = new TypeModel($this->pdo);
        $this->uomModel = new UomModel($this->pdo);
    }

    public function showCreateForm()
    {
        // Fetch data needed for dropdowns
        $types = $this->typeModel->getAll();
        $uoms = $this->uomModel->getAll();

        // Load the view
        require_once __DIR__ . '/../Views/product/create.php';
    }

    public function handleCreate()
    {
        $data = [
            'pro_code' => strtoupper(trim($_POST['pro_code'])),
            'pro_name' => trim($_POST['pro_name']),
            'pro_price' => $_POST['pro_price'],
            'pro_cost' => $_POST['pro_cost'],
            'type_id' => $_POST['type_id'],
            'uom_id' => $_POST['uom_id'],
            'pro_status' => $_POST['pro_status'],
        ];

        $image_data = null;
        if (!empty($_FILES['pro_image']['tmp_name'])) {
            $image_data = file_get_contents($_FILES['pro_image']['tmp_name']);
        }

        if ($this->productModel->create($data, $image_data)) {
            // Redirect to the product list to see the new entry
            header("Location: /pos_restau/product/list?success=1");
        } else {
            echo "Error creating product.";
        }
        exit();
    }

    public function list()
    {
        $products = $this->productModel->getProductSummary(); // This method already gets all products

        // Check for a success message from a redirect (create or update)
        $message = '';
        if (isset($_GET['success']) && $_GET['success'] == 1) {
            $message = '✅ Product created successfully!';
        } elseif (isset($_GET['success']) && $_GET['success'] == 2) {
            $message = '✅ Product updated successfully!';
        } elseif (isset($_GET['success']) && $_GET['success'] == 'delete') {
            $message = '🗑️ Product deleted successfully!';
        }

        // The view file is correctly located in the Views directory.
        // The old public/list.php is now obsolete.
        require_once __DIR__ . '/../Views/product/list.php'; // This path is correct.
    }

    public function showEditForm($pro_code)
    {
        $product = $this->productModel->findById($pro_code);
        if (!$product) {
            // Or show a 404 page
            die('Product not found.');
        }

        // Fetch data for dropdowns
        $types = $this->typeModel->getAll();
        $uoms = $this->uomModel->getAll();

        require_once __DIR__ . '/../Views/product/edit.php'; // This now loads the new, clean view
    }

    public function handleUpdate($pro_code)
    {
        $data = [
            'pro_name' => trim($_POST['pro_name']),
            'pro_price' => $_POST['pro_price'],
            'pro_cost' => $_POST['pro_cost'],
            'type_id' => $_POST['type_id'],
            'uom_id' => $_POST['uom_id'],
            'pro_status' => $_POST['pro_status'],
        ];

        $image_data = null;
        if (isset($_FILES['pro_image']) && $_FILES['pro_image']['error'] == 0) {
            $image_data = file_get_contents($_FILES['pro_image']['tmp_name']);
        }

        if ($this->productModel->update($pro_code, $data, $image_data)) {
            header("Location: /pos_restau/product/list?success=2");
        } else {
            echo "Error updating product.";
        }
        exit();
    }

    public function delete()
    {
        if (isset($_POST['pro_code'])) {
            if (!$this->productModel->delete($_POST['pro_code'])) {
                // Optional: Handle delete failure
                error_log("Failed to delete product: " . $_POST['pro_code']);
            }
        }
        // Redirect back to the list page
        header("Location: /pos_restau/product/list?success=delete"); // Add a success message
        exit();
    }
     public function view()
    {
        $products = $this->productModel->getProductSummary();

        // Load the view and pass the products data
        require_once __DIR__ . '/../Views/product/view.php';
    }
}