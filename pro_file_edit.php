<?php
include 'db_connect.php';

// Get the product code from URL
if (!isset($_GET['code'])) {
  die("<p class='text-center text-red-600 mt-8 font-semibold'>Invalid product code.</p>");
}

$pro_code = $_GET['code'];

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM apro_file WHERE pro_code = ?");
$stmt->bind_param("s", $pro_code);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
  die("<p class='text-center text-red-600 mt-8 font-semibold'>Product not found.</p>");
}

// Fetch type and UOM lists
$type_result = $conn->query("SELECT type_code, type_name FROM kpro_type ORDER BY type_name");
$uom_result = $conn->query("SELECT uom_code, uom_name FROM kpro_uom ORDER BY uom_name");

// Handle form update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pro_name = trim($_POST['pro_name']);
  $pro_price = $_POST['pro_price'];
  $pro_cost = $_POST['pro_cost'];
  $type_id = $_POST['type_id'];
  $uom_id = $_POST['uom_id'];
  $pro_status = $_POST['pro_status'];

  // If new image uploaded, update it too
  if (!empty($_FILES['pro_image']['tmp_name'])) {
    $image_data = addslashes(file_get_contents($_FILES['pro_image']['tmp_name']));
    $update_sql = "UPDATE apro_file SET pro_name=?, pro_image=?, pro_price=?, pro_cost=?, type_id=?, uom_id=?, pro_status=?, updated_at=NOW() WHERE pro_code=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssdsssss", $pro_name, $image_data, $pro_price, $pro_cost, $type_id, $uom_id, $pro_status, $pro_code);
  } else {
    $update_sql = "UPDATE apro_file SET pro_name=?, pro_price=?, pro_cost=?, type_id=?, uom_id=?, pro_status=?, updated_at=NOW() WHERE pro_code=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("sdsssss", $pro_name, $pro_price, $pro_cost, $type_id, $uom_id, $pro_status, $pro_code);
  }

  if ($stmt->execute()) {
    echo "<p class='text-green-600 text-center font-semibold mt-4'>Product updated successfully!</p>";
    // Refresh product data
    $result = $conn->query("SELECT * FROM apro_file WHERE pro_code = '$pro_code'");
    $product = $result->fetch_assoc();
  } else {
    echo "<p class='text-red-600 text-center font-semibold mt-4'>Error updating product: " . $stmt->error . "</p>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Product</title>
  <link rel="stylesheet" href="../styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-orange-50 to-yellow-50 min-h-screen flex flex-col items-center">
  <?php include 'navbar.php'; ?>

  <div class="bg-white shadow-xl rounded-2xl p-6 mt-8 w-full max-w-xl border border-orange-200">
    <h2 class="text-2xl font-bold text-orange-600 mb-2 text-center mt-[-8px]">Edit Product</h2>

    <form method="POST" enctype="multipart/form-data" class="space-y-3">
      <div>
        <label class="block text-gray-700 font-medium mb-1">Product Code</label>
        <input type="text" name="pro_code" value="<?php echo htmlspecialchars($product['pro_code']); ?>"
          class="w-full border-gray-300 rounded-md shadow-sm p-2 border bg-gray-100" readonly>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Product Name</label>
        <input type="text" name="pro_name" value="<?php echo htmlspecialchars($product['pro_name']); ?>"
          class="w-full border-gray-300 rounded-md shadow-sm p-2 border" required>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Change Image (optional)</label>
        <input type="file" name="pro_image" accept="image/*"
          class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Product Price</label>
          <input type="number" step="0.01" name="pro_price" value="<?php echo htmlspecialchars($product['pro_price']); ?>"
            class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
        </div>
        <div>
          <label class="block text-gray-700 font-medium mb-1">Product Cost</label>
          <input type="number" step="0.01" name="pro_cost" value="<?php echo htmlspecialchars($product['pro_cost']); ?>"
            class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
        </div>
      </div>

      <div class="grid grid-cols-3 gap-3">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Type</label>
          <select name="type_id" class="w-full border-gray-300 rounded-md shadow-sm p-2 border" required>
            <option value="">Select Type</option>
            <?php
            mysqli_data_seek($type_result, 0);
            while ($row = $type_result->fetch_assoc()) { ?>
              <option value="<?php echo htmlspecialchars($row['type_code']); ?>"
                <?php echo ($product['type_id'] == $row['type_code']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($row['type_name']); ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">UOM</label>
          <select name="uom_id" class="w-full border-gray-300 rounded-md shadow-sm p-2 border" required>
            <option value="">Select UOM</option>
            <?php
            mysqli_data_seek($uom_result, 0);
            while ($row = $uom_result->fetch_assoc()) { ?>
              <option value="<?php echo htmlspecialchars($row['uom_code']); ?>"
                <?php echo ($product['uom_id'] == $row['uom_code']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($row['uom_name']); ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Status</label>
          <select name="pro_status" class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
            <option value="Y" <?php echo ($product['pro_status'] == 'Y') ? 'selected' : ''; ?>>Active</option>
            <option value="N" <?php echo ($product['pro_status'] == 'N') ? 'selected' : ''; ?>>Inactive</option>
          </select>
        </div>
      </div>

      <div class="flex justify-center space-x-3 mt-4">
        <button type="submit"
          class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-1.5 rounded-lg font-semibold shadow-md text-sm transition">Update</button>
        <a href="pro_file_list.php"
          class="bg-green-500 hover:bg-green-600 text-white px-4 py-1.5 rounded-lg font-semibold shadow-md text-sm transition inline-block">Back to List</a>
        <a href="index.php"
          class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1.5 rounded-lg font-semibold shadow-md text-sm transition inline-block">Home</a>
      </div>
    </form>
  </div>

  <div id="footer-placeholder"></div>
  <script>
    fetch('navbar.php')
      .then(response => response.text())
      .then(data => {
        document.getElementById('navbar-placeholder').innerHTML = data;
      })
      .catch(err => console.error('Error loading navbar:', err));

    fetch('footer.php')
      .then(response => response.text())
      .then(data => {
        document.getElementById('footer-placeholder').innerHTML = data;
      })
      .catch(err => console.error('Error loading footer:', err));

  </script>
</body>
</html>
