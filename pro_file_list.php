<?php
include 'db_connect.php';

// Handle delete request
if (isset($_GET['delete'])) {
  $pro_code = $_GET['delete'];
  $delete_sql = "DELETE FROM apro_file WHERE pro_code = '$pro_code'";
  if ($conn->query($delete_sql)) {
    echo "<p class='text-green-600 text-center font-semibold mt-4'>Product deleted successfully!</p>";
  } else {
    echo "<p class='text-red-600 text-center font-semibold mt-4'>Error deleting product: " . $conn->error . "</p>";
  }
}

// Fetch products
$sql = "SELECT pro_code, pro_name, pro_price, pro_cost, type_id, uom_id, pro_status, created_at FROM apro_file ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product List</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-orange-50 to-yellow-50 min-h-screen flex flex-col items-center">
  <?php include 'navbar.php'; ?>

  <div class="bg-white shadow-xl rounded-2xl p-6 mt-8 w-full max-w-5xl border border-orange-200">
    <h2 class="text-2xl font-bold text-orange-600 mb-4 text-center">Product List</h2>

    <div class="flex justify-between mb-4">
      <a href="pro_file.php" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
        ➕ Add New Product
      </a>
      <a href="index.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
        🏠 Home
      </a>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full border border-orange-200 rounded-lg">
        <thead class="bg-orange-500 text-white text-sm uppercase">
          <tr>
            <th class="py-2 px-3 border-b border-orange-300">Code</th>
            <th class="py-2 px-3 border-b border-orange-300">Name</th>
            <th class="py-2 px-3 border-b border-orange-300">Price</th>
            <th class="py-2 px-3 border-b border-orange-300">Cost</th>
            <th class="py-2 px-3 border-b border-orange-300">Type</th>
            <th class="py-2 px-3 border-b border-orange-300">UOM</th>
            <th class="py-2 px-3 border-b border-orange-300">Status</th>
            <th class="py-2 px-3 border-b border-orange-300">Actions</th>
          </tr>
        </thead>
        <tbody class="text-sm text-gray-700">
          <?php if ($result->num_rows > 0) { ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
              <tr class="hover:bg-orange-50">
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars($row['pro_code']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars($row['pro_name']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-right"><?php echo number_format($row['pro_price'], 2); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-right"><?php echo number_format($row['pro_cost'], 2); ?></td>
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars($row['type_id']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars($row['uom_id']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200">
                  <?php if ($row['pro_status'] == 'Y') { ?>
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded-md text-xs font-semibold">Active</span>
                  <?php } else { ?>
                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded-md text-xs font-semibold">Inactive</span>
                  <?php } ?>
                </td>
                <td class="py-2 px-3 border-b border-gray-200 text-center">
                  <a href="pro_file_edit.php?code=<?php echo urlencode($row['pro_code']); ?>"
                     class="bg-yellow-400 hover:bg-yellow-500 text-white px-2 py-1 rounded-md text-xs font-semibold shadow-sm transition">Edit</a>
                  <a href="?delete=<?php echo urlencode($row['pro_code']); ?>"
                     onclick="return confirm('Are you sure you want to delete this product?');"
                     class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded-md text-xs font-semibold shadow-sm transition">Delete</a>
                </td>
              </tr>
            <?php } ?>
          <?php } else { ?>
            <tr>
              <td colspan="8" class="text-center text-gray-500 py-4">No products found.</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
