<?php
require_once "db_connect.php";

$message = "";

// Handle Add / Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $type_code = trim($_POST['type_code']);
  $type_name = trim($_POST['type_name']);

  if (!empty($_POST['action']) && $_POST['action'] == "update") {
    $old_code = $_POST['old_code'];
    $sql = "UPDATE kpro_type SET type_code='$type_code', type_name='$type_name' WHERE type_code='$old_code'";
    if ($conn->query($sql)) {
      $message = "✅ Type updated successfully!";
    } else {
      $message = "❌ Error updating type: " . $conn->error;
    }
  } else {
    $sql = "INSERT INTO kpro_type (type_code, type_name) VALUES ('$type_code', '$type_name')";
    if ($conn->query($sql)) {
      $message = "✅ Type added successfully!";
    } else {
      $message = "❌ Error adding type: " . $conn->error;
    }
  }
}

// Handle Delete
if (isset($_GET['delete'])) {
  $code = $_GET['delete'];
  $sql = "DELETE FROM kpro_type WHERE type_code='$code'";
  if ($conn->query($sql)) {
    $message = "🗑️ Type deleted successfully!";
  } else {
    $message = "❌ Error deleting type: " . $conn->error;
  }
}

// Handle Edit
$edit_data = null;
if (isset($_GET['edit'])) {
  $code = $_GET['edit'];
  $result = $conn->query("SELECT * FROM kpro_type WHERE type_code='$code'");
  if ($result && $result->num_rows > 0) {
    $edit_data = $result->fetch_assoc();
  }
}

// Fetch all records
$result = $conn->query("SELECT * FROM kpro_type ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Product Type Entry</title>
  <link rel="stylesheet" href="styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-orange-100 to-yellow-50 min-h-screen flex flex-col font-sans">

  <!-- Navbar -->
  <div id="navbar-placeholder"></div>

  <main class="flex-grow">
    <div class="container mx-auto mt-10 p-6 bg-white rounded-xl shadow-lg max-w-3xl">
      <h2 class="text-2xl font-bold text-gray-700 mb-4 text-center">Product Type Entry</h2>

      <?php if ($message): ?>
        <div
          class="mb-4 text-center text-sm font-semibold <?php echo strpos($message, '✅') !== false ? 'text-green-600' : (strpos($message, '🗑️') !== false ? 'text-yellow-600' : 'text-red-600'); ?>">
          <?php echo $message; ?>
        </div>
      <?php endif; ?>

      <!-- Entry Form -->
      <form method="POST" action="" class="mb-6">
        <input type="hidden" name="action" value="<?php echo $edit_data ? 'update' : 'insert'; ?>">
        <?php if ($edit_data): ?>
          <input type="hidden" name="old_code" value="<?php echo htmlspecialchars($edit_data['type_code']); ?>">
        <?php endif; ?>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-gray-700 font-medium mb-1">Type Code</label>
            <input type="text" name="type_code" id="type_code"
              class="w-full border-gray-300 rounded-md shadow-sm p-2 border uppercase"
              style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();"
              value="<?php echo $edit_data ? htmlspecialchars(strtoupper($edit_data['type_code'])) : ''; ?>" required>
          </div>

          <div>
            <label class="block text-gray-700 font-medium mb-1">Type Name</label>
            <input type="text" name="type_name" class="w-full border-gray-300 rounded-md shadow-sm p-2 border"
              value="<?php echo $edit_data ? htmlspecialchars($edit_data['type_name']) : ''; ?>" required>
          </div>
        </div>

        <div class="mt-4 flex justify-center space-x-3">
          <!-- Add/Update Button -->
          <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
            <?php echo $edit_data ? 'Update Type' : 'Add Type'; ?>
          </button>

          <!-- ✅ Home Button beside Add Type -->
          <a href="index.php"
            class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-md shadow-md transition">
            ⬅️ Home
          </a>

          <?php if ($edit_data): ?>
            <a href="pro_type.php"
              class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-md transition">Cancel</a>
          <?php endif; ?>
        </div>
      </form>

      <!-- List Section -->

      <table class="min-w-full bg-white border border-gray-300 rounded-lg overflow-hidden">
        <thead class="bg-orange-100">
          <tr>
            <th class="py-2 px-3 border-b text-left">Type Code</th>
            <th class="py-2 px-3 border-b text-left">Type Name</th>
            <th class="py-2 px-3 border-b text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr class="hover:bg-orange-50">
                <td class="py-2 px-3 border-b"><?php echo htmlspecialchars($row['type_code']); ?></td>
                <td class="py-2 px-3 border-b"><?php echo htmlspecialchars($row['type_name']); ?></td>
                <td class="py-2 px-3 border-b text-center">
                  <a href="pro_type.php?edit=<?php echo urlencode($row['type_code']); ?>"
                    class="text-blue-600 hover:underline mr-3">Edit</a>
                  <a href="pro_type.php?delete=<?php echo urlencode($row['type_code']); ?>"
                    onclick="return confirm('Are you sure you want to delete this type?')"
                    class="text-red-600 hover:underline">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="3" class="text-center py-3 text-gray-500">No records found.</td>
            </tr>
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