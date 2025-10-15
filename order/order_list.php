<?php
include '../db_connect.php';
include '../navbar.php';

$base_url1 = "/pos_restau/";
$base_url2 = "/pos_restau/order/";

$result = $conn->query("SELECT * FROM cpro_order01 ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Date Setup - POS Restaurant</title>
  <link rel="stylesheet" href="styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-orange-100 to-yellow-50 min-h-screen flex flex-col font-sans">

  <!-- Navbar -->


<div class="max-w-5xl mx-auto mt-6 bg-white p-6 rounded-xl shadow-lg">
  <h2 class="text-2xl font-bold text-orange-600 mb-4 text-center">Order List</h2>
  <table class="min-w-full border text-sm text-gray-700">
    <thead class="bg-gray-100">
      <tr>
        <th class="border px-2 py-1">Order Ref</th>
        <th class="border px-2 py-1">Date</th>
        <th class="border px-2 py-1">Customer</th>
        <th class="border px-2 py-1">Mobile</th>
        <th class="border px-2 py-1 text-center">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td class="border px-2 py-1"><?php echo $row['order_ref']; ?></td>
        <td class="border px-2 py-1"><?php echo $row['order_date']; ?></td>
        <td class="border px-2 py-1"><?php echo htmlspecialchars($row['order_name']); ?></td>
        <td class="border px-2 py-1"><?php echo htmlspecialchars($row['order_mobile']); ?></td>
        <td class="border px-2 py-1 text-center">
          <a href="order_view.php?id=<?php echo $row['orderh_pkey']; ?>" class="text-blue-600 hover:underline">View</a> |
          <a href="order_edit.php?id=<?php echo $row['orderh_pkey']; ?>" class="text-green-600 hover:underline">Edit</a> |
          <a href="order_delete.php?id=<?php echo $row['orderh_pkey']; ?>" class="text-red-600 hover:underline" onclick="return confirm('Delete this order?');">Delete</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>

  <div class="text-center mt-6">
    <a href="<?php echo $base_url2; ?>order_entry.php" class="bg-green-500 text-white px-5 py-2 rounded shadow-md">➕ New Order</a>
    <a href="<?php echo $base_url1; ?>index.php" class="bg-blue-500 text-white px-5 py-2 rounded shadow-md">🏠 Home</a>
  </div>
</div>
 <!-- <div id="footer-placeholder"></div>  -->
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
