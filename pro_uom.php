<?php
require_once "db_connect.php";

$message = "";
//
// Handle Add / Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $uom_code = strtoupper(trim($_POST['uom_code']));
  $uom_name = trim($_POST['uom_name']);
  $uom_conv = trim($_POST['uom_conv']);

  if (!empty($_POST['action']) && $_POST['action'] == "update") {
    $old_code = $_POST['old_code'];
    $sql = "UPDATE kpro_uom SET uom_code='$uom_code', uom_name='$uom_name', uom_conv='$uom_conv' WHERE uom_code='$old_code'";
    if ($conn->query($sql)) {
      $message = "✅ UOM updated successfully!";
    } else {
      $message = "❌ Error updating UOM: " . $conn->error;
    }
  } else {
    $sql = "INSERT INTO kpro_uom (uom_code, uom_name, uom_conv) VALUES ('$uom_code', '$uom_name', '$uom_conv')";
    if ($conn->query($sql)) {
      $message = "✅ UOM added successfully!";
    } else {
      $message = "❌ Error adding UOM: " . $conn->error;
    }
  }
}

// Handle Delete
if (isset($_GET['delete'])) {
  $code = $_GET['delete'];
  $sql = "DELETE FROM kpro_uom WHERE uom_code='$code'";
  if ($conn->query($sql)) {
    $message = "🗑️ UOM deleted successfully!";
  } else {
    $message = "❌ Error deleting UOM: " . $conn->error;
  }
}

// Handle Edit
$edit_data = null;
if (isset($_GET['edit'])) {
  $code = $_GET['edit'];
  $result = $conn->query("SELECT * FROM kpro_uom WHERE uom_code='$code'");
  if ($result && $result->num_rows > 0) {
    $edit_data = $result->fetch_assoc();
  }
}

// Fetch all records
$result = $conn->query("SELECT * FROM kpro_uom ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>UOM Entry</title>
  <link rel="stylesheet" href="styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
  
</head>

<body class="bg-gradient-to-br from-orange-50 via-white to-orange-100 min-h-screen flex flex-col">

   <!-- Navbar -->
  <div id="navbar-placeholder"></div>

  <main class="flex-grow">
    <div class="container mx-auto mt-10 p-6 bg-gradient-to-br from-white via-orange-50 to-orange-100 rounded-2xl shadow-xl border border-orange-200 max-w-3xl">
      <h2 class="text-2xl font-bold text-orange-700 mb-4 text-center">UOM Entry</h2>

      <?php if ($message): ?>
        <div class="mb-4 text-center text-sm font-semibold <?php echo strpos($message, '✅') !== false ? 'text-green-700' : (strpos($message, '🗑️') !== false ? 'text-yellow-700' : 'text-red-700'); ?>">
          <?php echo $message; ?>
        </div>
      <?php endif; ?>

      <!-- Entry Form -->
      <form method="POST" action="" class="mb-6">
        <input type="hidden" name="action" value="<?php echo $edit_data ? 'update' : 'insert'; ?>">
        <?php if ($edit_data): ?>
          <input type="hidden" name="old_code" value="<?php echo htmlspecialchars($edit_data['uom_code']); ?>">
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-orange-700 font-medium mb-1">UOM Code</label>
            <input 
              type="text" 
              name="uom_code" 
              class="w-full border-orange-300 rounded-md shadow-sm p-2 border uppercase"
              style="text-transform: uppercase;"
              oninput="this.value=this.value.toUpperCase();" 
              value="<?php echo $edit_data ? htmlspecialchars(strtoupper($edit_data['uom_code'])) : ''; ?>" 
              required>
          </div>

          <div>
            <label class="block text-orange-700 font-medium mb-1">UOM Name</label>
            <input 
              type="text" 
              name="uom_name" 
              class="w-full border-orange-300 rounded-md shadow-sm p-2 border" 
              value="<?php echo $edit_data ? htmlspecialchars($edit_data['uom_name']) : ''; ?>" 
              required>
          </div>

          <div>
            <label class="block text-orange-700 font-medium mb-1">Conversion</label>
            <input 
              type="number" 
              name="uom_conv" 
              class="w-full border-orange-300 rounded-md shadow-sm p-2 border" 
              value="<?php echo $edit_data ? htmlspecialchars($edit_data['uom_conv']) : ''; ?>">
          </div>
        </div>

        <div class="mt-5 flex justify-center space-x-3">
          <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
            <?php echo $edit_data ? 'Update UOM' : 'Add UOM'; ?>
          </button>

          <a href="index.php" class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2 rounded-md shadow-md transition">
            ⬅️ Home
          </a>

          <?php if ($edit_data): ?>
            <a href="pro_uom.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-md transition">Cancel</a>
          <?php endif; ?>
        </div>
      </form>

      <!-- List Section -->
      <h3 class="text-lg font-semibold text-orange-700 mb-2">UOM List</h3>
      <table class="min-w-full bg-white border border-orange-300 rounded-lg overflow-hidden">
        <thead class="bg-orange-200">
          <tr>
            <th class="py-2 px-3 border-b text-left text-orange-800">UOM Code</th>
            <th class="py-2 px-3 border-b text-left text-orange-800">UOM Name</th>
            <th class="py-2 px-3 border-b text-left text-orange-800">Conversion</th>
            <th class="py-2 px-3 border-b text-center text-orange-800">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr class="hover:bg-orange-50">
                <td class="py-2 px-3 border-b text-gray-700"><?php echo htmlspecialchars($row['uom_code']); ?></td>
                <td class="py-2 px-3 border-b text-gray-700"><?php echo htmlspecialchars($row['uom_name']); ?></td>
                <td class="py-2 px-3 border-b text-gray-700 text-right"><?php echo htmlspecialchars($row['uom_conv']); ?></td>
                <td class="py-2 px-3 border-b text-center">
                  <a href="pro_uom.php?edit=<?php echo urlencode($row['uom_code']); ?>" class="text-blue-600 hover:underline mr-3">Edit</a>
                  <a href="pro_uom.php?delete=<?php echo urlencode($row['uom_code']); ?>" 
                     onclick="return confirm('Are you sure you want to delete this UOM?')" 
                     class="text-red-600 hover:underline">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center py-3 text-gray-500">No records found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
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
