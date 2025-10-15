<?php
include 'db_connect.php';

$edit_data = null;

// Fetch type list for dropdown
$type_result = $conn->query("SELECT type_code, type_name FROM kpro_type ORDER BY type_name");

// Fetch UOM list for dropdown
$uom_result = $conn->query("SELECT uom_code, uom_name FROM kpro_uom ORDER BY uom_name");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pro_code = strtoupper(trim($_POST['pro_code']));
  $pro_name = trim($_POST['pro_name']);
  $pro_price = $_POST['pro_price'];
  $pro_cost = $_POST['pro_cost'];
  $type_id = $_POST['type_id'];
  $uom_id = $_POST['uom_id'];
  $pro_status = $_POST['pro_status'];

  $image_data = null;
  if (!empty($_FILES['pro_image']['tmp_name'])) {
    $image_data = addslashes(file_get_contents($_FILES['pro_image']['tmp_name']));
  }

  $stmt = $conn->prepare("INSERT INTO apro_file (pro_code, pro_name, pro_image, pro_price, pro_cost, type_id, uom_id, pro_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssddsss", $pro_code, $pro_name, $image_data, $pro_price, $pro_cost, $type_id, $uom_id, $pro_status);

  if ($stmt->execute()) {
    echo "<p class='text-green-600 font-semibold text-center mt-4'>Product added successfully!</p>";
  } else {
    echo "<p class='text-red-600 font-semibold text-center mt-4'>Error: " . $stmt->error . "</p>";
  }

  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Entry</title>
  <link rel="stylesheet" href="styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-orange-50 to-yellow-50 min-h-screen flex flex-col items-center">
   <div id="navbar-placeholder"></div>

  <div class="bg-white shadow-xl rounded-2xl p-4 mt-10 w-full max-w-2xl border border-orange-200">

    <h2 class="text-2xl font-bold text-orange-600 mb-5 text-center mt-[-12px]">Product Entry Form</h2>

    <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">

      <div class="flex space-x-4">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Product Code</label>
          <input type="text" name="pro_code" oninput="this.value = this.value.toUpperCase()"
            class="w-40 h-8 border-gray-300 rounded-md shadow-sm px-2 border text-sm" required>
        </div>

        <div class="flex-1">
          <label class="block text-gray-700 font-medium mb-1">Product Name</label>
          <input type="text" name="pro_name" class="w-full h-8 border-gray-300 rounded-md shadow-sm px-2 border text-sm"
            required>
        </div>
      </div>


      <div>
        <label class="block text-gray-700 font-medium mb-1">Product Image</label>
        <input type="file" name="pro_image" accept="image/*"
          class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
      </div>


      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Product Price</label>
          <input type="number" step="0.01" name="pro_price"
            class="w-full border-gray-300 rounded-md shadow-sm p-1 border text-sm">
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Product Cost</label>
          <input type="number" step="0.01" name="pro_cost"
            class="w-full border-gray-300 rounded-md shadow-sm p-1 border text-sm">
        </div>
      </div>

      <div class="grid grid-cols-3 gap-3">
        <!-- Type -->
        <div>
          <label class="block text-gray-700 font-medium mb-1">Type</label>
          <select name="type_id" class="w-full h-8 border-gray-300 rounded-md shadow-sm px-2 border text-sm" required>
            <option value="">Select Type</option>
            <?php while ($row = $type_result->fetch_assoc()) { ?>
              <option value="<?php echo htmlspecialchars($row['type_code']); ?>">
                <?php echo htmlspecialchars($row['type_name']); ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <!-- UOM -->
        <div>
          <label class="block text-gray-700 font-medium mb-1">UOM</label>
          <select name="uom_id" class="w-full h-8 border-gray-300 rounded-md shadow-sm px-2 border text-sm" required>
            <option value="">Select UOM</option>
            <?php while ($row = $uom_result->fetch_assoc()) { ?>
              <option value="<?php echo htmlspecialchars($row['uom_code']); ?>">
                <?php echo htmlspecialchars($row['uom_name']); ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <!-- Status -->
        <div>
          <label class="block text-gray-700 font-medium mb-1">Status</label>
          <select name="pro_status" class="w-full h-8 border-gray-300 rounded-md shadow-sm px-2 border text-sm">
            <option value="Y">Active</option>
            <option value="N">Inactive</option>
          </select>
        </div>
      </div>


      <div class="flex justify-center space-x-3 mt-4">
        <button type="submit"
          class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-1.5 rounded-lg font-semibold shadow-md text-sm transition">Save</button>
        <button type="reset"
          class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-1.5 rounded-lg font-semibold shadow-md text-sm transition">Clear</button>
        <a href="pro_file_list.php"
          class="bg-green-500 hover:bg-green-600 text-white px-4 py-1.5 rounded-lg font-semibold shadow-md text-sm transition inline-block">List</a>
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