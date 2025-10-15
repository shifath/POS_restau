<?php
include 'db_connect.php';

// Handle delete action
if (isset($_GET['delete'])) {
    $user_code = $_GET['delete'];
    $query = "DELETE FROM xpro_user WHERE user_code = '$user_code'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('User deleted successfully!'); window.location='user_file_list.php';</script>";
    } else {
        echo "<script>alert('Error deleting user: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch all user records
$query = "SELECT * FROM xpro_user ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User List</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

  <!-- Navbar -->
  <nav class="bg-orange-500 text-white px-6 py-2 shadow-md flex justify-between">
    <div class="text-lg font-semibold">User List</div>
    <div class="space-x-4">
      <a href="index.php" class="hover:text-yellow-200 font-medium">🏠 Home</a>
      <a href="user_file.php" class="hover:text-yellow-200 font-medium">➕ Add User</a>
    </div>
  </nav>

  <div class="max-w-6xl mx-auto mt-6 bg-white p-6 rounded-lg shadow-lg">
    <h2 class="text-xl font-bold text-orange-600 mb-3 text-center">User Information</h2>

    <div class="overflow-x-auto">
      <table class="w-full border border-gray-300 text-sm">
        <thead class="bg-orange-100 text-gray-800">
          <tr>
            <th class="border p-2">Picture</th>
            <th class="border p-2">Code</th>
            <th class="border p-2">Name</th>
            <th class="border p-2">NID</th>
            <th class="border p-2">Mobile</th>
            <th class="border p-2">Status</th>
            <th class="border p-2">Created At</th>
            <th class="border p-2">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr class="hover:bg-gray-50">
                <td class="border p-2 text-center">
                  <?php if (!empty($row['user_picture'])): ?>
                    <img src="data:image/jpeg;base64,<?php echo base64_encode($row['user_picture']); ?>" 
                         alt="User Pic" class="h-12 w-12 object-cover rounded-full mx-auto border">
                  <?php else: ?>
                    <span class="text-gray-400 text-sm italic">No Image</span>
                  <?php endif; ?>
                </td>
                <td class="border p-2 text-center"><?php echo htmlspecialchars($row['user_code']); ?></td>
                <td class="border p-2"><?php echo htmlspecialchars($row['user_name']); ?></td>
                <td class="border p-2 text-center"><?php echo htmlspecialchars($row['user_NID']); ?></td>
                <td class="border p-2 text-center"><?php echo htmlspecialchars($row['user_mobile']); ?></td>
                <td class="border p-2 text-center">
                  <?php if ($row['user_status'] == 'Y'): ?>
                    <span class="text-green-600 font-semibold">Active</span>
                  <?php else: ?>
                    <span class="text-red-500 font-semibold">Inactive</span>
                  <?php endif; ?>
                </td>
                <td class="border p-2 text-center"><?php echo htmlspecialchars($row['created_at']); ?></td>
                <td class="border p-2 text-center">
                  <a href="user_file.php?edit=<?php echo urlencode($row['user_code']); ?>" 
                     class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs font-semibold">✏️ Edit</a>
                  <a href="user_file_list.php?delete=<?php echo urlencode($row['user_code']); ?>" 
                     onclick="return confirm('Are you sure you want to delete this user?');"
                     class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-semibold">🗑 Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" class="text-center text-gray-500 p-4">No users found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Home Button -->
    <div class="flex justify-center mt-6">
      <a href="index.php" 
         class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition inline-block">
        🏠 Home
      </a>
    </div>
  </div>

</body>
</html>
