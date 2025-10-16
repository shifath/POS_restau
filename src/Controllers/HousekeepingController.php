<?php
namespace App\Controllers;

use App\Models\TypeModel;
use App\Models\DaterModel;
use App\Models\UomModel;
use App\Models\UserModel;

class HousekeepingController
{
    private $pdo;
    private $typeModel;
    private $daterModel;
    private $uomModel;
    private $userModel;

    public function __construct($pdo)
    {
        if (!isset($_SESSION['user_code'])) {
            header('Location: /pos_restau/login');
            exit;
        }
        $this->pdo = $pdo;
        $this->typeModel = new TypeModel($pdo);
        $this->daterModel = new DaterModel($pdo);
        $this->uomModel = new UomModel($pdo);
        $this->userModel = new UserModel($pdo);
    }

    public function showDateForm()
    {
        $dater = $this->daterModel->getSettings();

        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);

        require_once __DIR__ . '/../Views/housekeeping/dater.php';
    }

    public function handleDateUpdate()
    {
        if ($this->daterModel->updateSettings($_POST)) {
            $_SESSION['message'] = "✅ Record updated successfully!";
        } else {
            $_SESSION['message'] = "❌ Error updating record.";
        }

        header('Location: /pos_restau/housekeeping/dater');
        exit();
    }

    // --- Type Management Methods ---

    public function showTypes($edit_code = null)
    {
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);

        $types = $this->typeModel->getAll();
        $edit_data = null;
        if ($edit_code) {
            $edit_data = $this->typeModel->findById($edit_code);
        }

        require_once __DIR__ . '/../Views/housekeeping/types.php';
    }

    public function handleCreateType()
    {
        $type_code = strtoupper(trim($_POST['type_code']));
        $type_name = trim($_POST['type_name']);

        if ($this->typeModel->create($type_code, $type_name)) {
            $_SESSION['message'] = '✅ Type added successfully!';
        } else {
            $_SESSION['message'] = '❌ Error adding type.';
        }
        header('Location: /pos_restau/housekeeping/types');
        exit();
    }

    public function handleUpdateType()
    {
        $old_code = $_POST['old_code'];
        $new_code = strtoupper(trim($_POST['type_code']));
        $type_name = trim($_POST['type_name']);

        if ($this->typeModel->update($old_code, $new_code, $type_name)) {
            $_SESSION['message'] = '✅ Type updated successfully!';
        } else {
            $_SESSION['message'] = '❌ Error updating type.';
        }
        header('Location: /pos_restau/housekeeping/types');
        exit();
    }

    public function handleDeleteType()
    {
        $type_code = $_POST['type_code'];
        if ($this->typeModel->delete($type_code)) {
            $_SESSION['message'] = '🗑️ Type deleted successfully!';
        } else {
            $_SESSION['message'] = '❌ Error deleting type.';
        }
        header('Location: /pos_restau/housekeeping/types');
        exit();
    }

    // --- UOM Management Methods ---

    public function showUoms($edit_code = null)
    {
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);

        $uoms = $this->uomModel->getAll();
        $edit_data = null;
        if ($edit_code) {
            $edit_data = $this->uomModel->findById($edit_code);
        }

        require_once __DIR__ . '/../Views/housekeeping/uom.php';
    }

    public function handleCreateUom()
    {
        $uom_code = strtoupper(trim($_POST['uom_code']));
        $uom_name = trim($_POST['uom_name']);
        $uom_conv = trim($_POST['uom_conv']);

        if ($this->uomModel->create($uom_code, $uom_name, $uom_conv)) {
            $_SESSION['message'] = '✅ UOM added successfully!';
        } else {
            $_SESSION['message'] = '❌ Error adding UOM.';
        }
        header('Location: /pos_restau/housekeeping/uom');
        exit();
    }

    public function handleUpdateUom()
    {
        $old_code = $_POST['old_code'];
        $new_code = strtoupper(trim($_POST['uom_code']));
        $uom_name = trim($_POST['uom_name']);
        $uom_conv = trim($_POST['uom_conv']);

        if ($this->uomModel->update($old_code, $new_code, $uom_name, $uom_conv)) {
            $_SESSION['message'] = '✅ UOM updated successfully!';
        } else {
            $_SESSION['message'] = '❌ Error updating UOM.';
        }
        header('Location: /pos_restau/housekeeping/uom');
        exit();
    }

    public function handleDeleteUom()
    {
        $uom_code = $_POST['uom_code'];
        if ($this->uomModel->delete($uom_code)) {
            $_SESSION['message'] = '🗑️ UOM deleted successfully!';
        } else {
            $_SESSION['message'] = '❌ Error deleting UOM.';
        }
        header('Location: /pos_restau/housekeeping/uom');
        exit();
    }

    // --- User Management Methods ---

    public function listUsers()
    {
        $users = $this->userModel->getAll();
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);

        $page_title = 'User List';
        $form_action = '/pos_restau/housekeeping/user/create';

        require_once __DIR__ . '/../Views/housekeeping/user.php';
    }

    public function showUserForm($user_code = null)
    {
        $user = null;
        if ($user_code) {
            $user = $this->userModel->findById($user_code);
        }

        $users = $this->userModel->getAll();
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);

        $page_title = $user ? 'Edit User' : 'Create User';
        $form_action = $user ? '/pos_restau/housekeeping/user/edit/' . $user_code : '/pos_restau/housekeeping/user/create';

        require_once __DIR__ . '/../Views/housekeeping/user.php';
    }

    public function handleCreateUser()
    {
        $image_data = null;
        if (isset($_FILES['user_picture']) && $_FILES['user_picture']['error'] == 0) {
            $image_data = file_get_contents($_FILES['user_picture']['tmp_name']);
        }

        $data = [
            'user_code'   => strtoupper(trim($_POST['user_code'])),
            'user_name'   => trim($_POST['user_name']),
            'user_NID'    => trim($_POST['user_NID']),
            'user_mobile' => trim($_POST['user_mobile']),
            'user_pass'   => trim($_POST['user_pass']),
            'user_status' => $_POST['user_status'],
        ];

        if ($this->userModel->create($data, $image_data)) {
            $_SESSION['message'] = '✅ User created successfully!';
            header('Location: /pos_restau/housekeeping/user/list');
        } else {
            echo "Error creating user.";
        }
        exit();
    }

    public function handleUpdateUser($user_code)
    {
        $image_data = null;
        if (isset($_FILES['user_picture']) && $_FILES['user_picture']['error'] == 0) {
            $image_data = file_get_contents($_FILES['user_picture']['tmp_name']);
        }

        $data = [
            'user_name'   => trim($_POST['user_name']),
            'user_NID'    => trim($_POST['user_NID']),
            'user_mobile' => trim($_POST['user_mobile']),
            'user_pass'   => trim($_POST['user_pass']),
            'user_status' => $_POST['user_status'],
        ];

        if ($this->userModel->update($user_code, $data, $image_data)) {
            $_SESSION['message'] = '✅ User updated successfully!';
            header('Location: /pos_restau/housekeeping/user/list');
        } else {
            echo "Error updating user.";
        }
        exit();
    }

    public function handleDeleteUser()
    {
        if (isset($_POST['user_code'])) {
            if ($this->userModel->delete($_POST['user_code'])) {
                $_SESSION['message'] = '🗑️ User deleted successfully!';
                header('Location: /pos_restau/housekeeping/user/list');
            } else {
                echo "Error deleting user.";
            }
        } else {
            header('Location: /pos_restau/housekeeping/user/list');
        }
        exit();
    }
}