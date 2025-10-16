<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Summary Report</title>
  <link rel="stylesheet" href="/pos_restau/public/styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
  <div id="navbar-placeholder"></div>

  <main class="bg-white shadow-xl rounded-2xl p-6 mt-8 w-full max-w-6xl border border-orange-200 mx-auto">
    <h2 class="text-2xl font-bold text-orange-600 mb-4 text-center">Product Summary Report</h2>

    <div class="overflow-x-auto">
      <table class="min-w-full border border-orange-200 rounded-lg">
        <thead class="bg-orange-500 text-white text-sm uppercase">
          <tr>
            <th class="py-2 px-3 border-b border-orange-300">Code</th>
            <th class="py-2 px-3 border-b border-orange-300">Name</th>
            <th class="py-2 px-3 border-b border-orange-300">Type</th>
            <th class="py-2 px-3 border-b border-orange-300">UOM</th>
            <th class="py-2 px-3 border-b border-orange-300 text-right">Price</th>
            <th class="py-2 px-3 border-b border-orange-300 text-right">Cost</th>
            <th class="py-2 px-3 border-b border-orange-300 text-center">Status</th>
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
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-gray-500 py-4">No products found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <div id="footer-placeholder"></div>
  <script>
    // Dynamically load Navbar and Footer
    fetch('/pos_restau/public/templates/navbar.php').then(r => r.text()).then(d => document.getElementById('navbar-placeholder').innerHTML = d);
    fetch('/pos_restau/public/templates/footer.php').then(r => r.text()).then(d => document.getElementById('footer-placeholder').innerHTML = d);
  </script>
</body>

</html>