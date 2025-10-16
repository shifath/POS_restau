<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product List</title>
  <link rel="stylesheet" href="/pos_restau/public/styles.css"> <!-- Ensure this path is correct -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
  <div id="navbar-placeholder"></div>

  <main class="bg-white shadow-xl rounded-2xl p-6 mt-8 w-full max-w-5xl border border-orange-200 mx-auto">
    <h2 class="text-2xl font-bold text-orange-600 mb-4 text-center">Product List</h2>

    <?php if (isset($message) && !empty($message)): ?>
    <div class="mb-4 text-center text-sm font-semibold <?php echo strpos($message, '✅') !== false ? 'text-green-600' : 'text-yellow-600'; ?>">
      <?php echo $message; ?>
    </div>
    <?php endif; ?>

    <div class="flex justify-between mb-4">
      <a href="/pos_restau/product/create"
        class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
        ➕ Add New Product
      </a>
      <a href="/pos_restau/"
        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
        🏠 Home
      </a>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full border-collapse border border-orange-200 rounded-lg">
        <thead class="bg-orange-500 text-white text-sm uppercase">
          <tr>
            <th class="py-2 px-3 border-b border-orange-300">Code</th>
            <th class="py-2 px-3 border-b border-orange-300">Name</th>
            <th class="py-2 px-3 border-b border-orange-300">Type</th>
            <th class="py-2 px-3 border-b border-orange-300">UOM</th>
            <th class="py-2 px-3 border-b border-orange-300 text-right">Price</th>
            <th class="py-2 px-3 border-b border-orange-300 text-right">Cost</th>
            <th class="py-2 px-3 border-b border-orange-300 text-center">Status</th>
            <th class="py-2 px-3 border-b border-orange-300">Actions</th>
          </tr>
        </thead>
        <tbody class="text-sm text-gray-700">
          <?php if (!empty($products)): ?>
            <?php foreach ($products as $row): ?>
              <tr class="hover:bg-orange-50">
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars($row['pro_code']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars($row['pro_name']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars($row['type_name']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars($row['uom_name']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-right"><?php echo number_format($row['pro_price'], 2); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-right"><?php echo number_format($row['pro_cost'], 2); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-center">
                  <?php if ($row['pro_status'] == 'Y'): ?>
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded-md text-xs font-semibold">Active</span>
                  <?php else: ?>
                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded-md text-xs font-semibold">Inactive</span>
                  <?php endif; ?>
                </td>
                <td class="py-2 px-3 border-b border-gray-200 text-center">
                  <a href="/pos_restau/product/edit/<?php echo urlencode($row['pro_code']); ?>"
                     class="bg-yellow-400 hover:bg-yellow-500 text-white px-2 py-1 rounded-md text-xs font-semibold shadow-sm transition">Edit</a>
                  <form action="/pos_restau/product/delete" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this product?');">
                      <input type="hidden" name="pro_code" value="<?php echo htmlspecialchars($row['pro_code']); ?>">
                      <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded-md text-xs font-semibold shadow-sm transition">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" class="text-center text-gray-500 py-4">No products found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <div id="footer-placeholder"></div>
  <script>
    fetch('/pos_restau/public/templates/navbar.php')
      .then(response => response.text())
      .then(data => {
        document.getElementById('navbar-placeholder').innerHTML = data;
      })
      .catch(err => console.error('Error loading navbar:', err));

    fetch('/pos_restau/public/templates/footer.php')
      .then(response => response.text())
      .then(data => {
        document.getElementById('footer-placeholder').innerHTML = data;
      })
      .catch(err => console.error('Error loading footer:', err));
  </script>
</body>
</html>
