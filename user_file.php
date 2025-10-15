<?php
include 'db_connect.php';

$edit_data = null;
if (isset($_GET['edit'])) {
    $user_code = $_GET['edit'];
    $query = "SELECT * FROM xpro_user WHERE user_code = '$user_code'";
    $result = mysqli_query($conn, $query);
    $edit_data = mysqli_fetch_assoc($result);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_code = strtoupper(trim($_POST['user_code']));
    $user_name = trim($_POST['user_name']);
    $user_NID = trim($_POST['user_NID']);
    $user_mobile = trim($_POST['user_mobile']);
    $user_pass = trim($_POST['user_pass']);
    $user_status = $_POST['user_status'];

    // Handle image upload
    $user_picture = null;
    if (isset($_FILES['user_picture']) && $_FILES['user_picture']['error'] == 0) {
        $user_picture = addslashes(file_get_contents($_FILES['user_picture']['tmp_name']));
    }

    if (isset($_POST['edit_mode']) && $_POST['edit_mode'] == '1') {
        // Update record
        $sql = "UPDATE xpro_user SET 
                    user_name='$user_name',
                    user_NID='$user_NID',
                    user_mobile='$user_mobile',
                    user_pass='$user_pass',
                    user_status='$user_status'";
        if ($user_picture) {
            $sql .= ", user_picture='$user_picture'";
        }
        $sql .= " WHERE user_code='$user_code'";
    } else {
        // Insert new record
        $sql = "INSERT INTO xpro_user (user_code, user_name, user_picture, user_NID, user_mobile, user_pass, user_status)
                VALUES ('$user_code', '$user_name', " . ($user_picture ? "'$user_picture'" : "NULL") . ", 
                        '$user_NID', '$user_mobile', '$user_pass', '$user_status')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('User information saved successfully!'); window.location='user_file.php';</script>";
    } else {
        echo "<p class='text-red-600 font-semibold text-center mt-4'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Entry Form</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

  <!-- Navbar -->
  <nav class="bg-orange-500 text-white px-6 py-2 shadow-md flex justify-between">
    <div class="text-lg font-semibold">User Entry</div>
    <div class="space-x-4">
      <a href="index.php" class="hover:text-yellow-200 font-medium">🏠 Home</a>
      <a href="user_file_list.php" class="hover:text-yellow-200 font-medium">📋 View</a>
    </div>
  </nav>

  <div class="max-w-3xl mx-auto mt-6 bg-white p-6 rounded-lg shadow-lg">
    <h2 class="text-xl font-bold text-orange-600 mb-3 text-center">User Entry Form</h2>

    <form method="POST" enctype="multipart/form-data" class="space-y-2">

      <input type="hidden" name="edit_mode" value="<?php echo $edit_data ? '1' : '0'; ?>">

      <div>
        <label class="block text-gray-700 font-medium mb-1">User Code</label>
        <input type="text" name="user_code" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border uppercase" 
               value="<?php echo $edit_data ? htmlspecialchars($edit_data['user_code']) : ''; ?>" required 
               <?php echo $edit_data ? 'readonly' : ''; ?>>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">User Name</label>
        <input type="text" name="user_name" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border" 
               value="<?php echo $edit_data ? htmlspecialchars($edit_data['user_name']) : ''; ?>" required>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">User Picture</label>
        <input type="file" name="user_picture" accept="image/*" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border">
        <?php if ($edit_data && $edit_data['user_picture']) : ?>
          <img src="data:image/jpeg;base64,<?php echo base64_encode($edit_data['user_picture']); ?>" 
               alt="User Picture" class="h-20 mt-2 rounded-md border inline-block">
        <?php endif; ?>
      </div>

      <!-- NID & Mobile same line -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
          <label class="block text-gray-700 font-medium mb-1">User NID</label>
          <input type="text" name="user_NID" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border"
                 value="<?php echo $edit_data ? htmlspecialchars($edit_data['user_NID']) : ''; ?>">
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Mobile</label>
          <input type="text" name="user_mobile" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border"
                 value="<?php echo $edit_data ? htmlspecialchars($edit_data['user_mobile']) : ''; ?>">
        </div>
      </div>

      <!-- Password & Status same line -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Password</label>
          <input type="password" name="user_pass" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border"
                 value="<?php echo $edit_data ? htmlspecialchars($edit_data['user_pass']) : ''; ?>" required>
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Status</label>
          <select name="user_status" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border">
            <option value="Y" <?php echo ($edit_data && $edit_data['user_status'] == 'Y') ? 'selected' : ''; ?>>Active</option>
            <option value="N" <?php echo ($edit_data && $edit_data['user_status'] == 'N') ? 'selected' : ''; ?>>Inactive</option>
          </select>
        </div>
      </div>

      <!-- Buttons -->
      <div class="flex justify-center mt-4 space-x-4">
        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-1.5 rounded-lg font-semibold shadow-md transition">
          💾 Save
        </button>
        <a href="user_file_list.php" class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-1.5 rounded-lg font-semibold shadow-md transition">
          📋 View List
        </a>
       <a href="index.php" 
         class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition inline-block">
        🏠 Home
      </a>
      </div>

    </form>
  </div>
</body>
</html>
