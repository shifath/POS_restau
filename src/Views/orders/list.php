<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order List</title>
  <link rel="stylesheet" href="/pos_restau/public/styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
  <div id="navbar-placeholder"></div>

  <main class="bg-white shadow-xl rounded-2xl p-6 mt-8 w-full max-w-6xl border border-orange-200 mx-auto">
    <h2 class="text-2xl font-bold text-orange-600 mb-4 text-center">Order List</h2>

    <div class="flex justify-between mb-4">
      <a href="/pos_restau/order/create"
        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
        ➕ New Order
      </a>
      <a href="/pos_restau/"
        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
        🏠 Home
      </a>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full border border-orange-200 rounded-lg">
        <thead class="bg-orange-500 text-white text-sm uppercase">
          <tr>
            <th class="py-2 px-3 border-b border-orange-300">Order Ref</th>
            <th class="py-2 px-3 border-b border-orange-300">Date</th>
            <th class="py-2 px-3 border-b border-orange-300">Customer</th>
            <th class="py-2 px-3 border-b border-orange-300">Table</th>
            <th class="py-2 px-3 border-b border-orange-300 text-right">Amount</th>
            <th class="py-2 px-3 border-b border-orange-300">Created By</th>
            <th class="py-2 px-3 border-b border-orange-300">Actions</th>
          </tr>
        </thead>
        <tbody class="text-sm text-gray-700">
          <?php if (!empty($orders)): ?>
            <?php foreach ($orders as $order): ?>
              <tr class="hover:bg-orange-50">
                <td class="py-2 px-3 border-b border-gray-200 font-mono"><?php echo htmlspecialchars($order['order_ref']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars(date('d-M-Y', strtotime($order['order_date']))); ?></td>
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars($order['order_name']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-center"><?php echo htmlspecialchars($order['order_tableno']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-right font-semibold"><?php echo number_format($order['sub_total'], 2); ?></td>
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars($order['created_by']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-center">
                  <a href="/pos_restau/order/view/<?php echo $order['order_pkey']; ?>"
                    class="bg-blue-400 hover:bg-blue-500 text-white px-2 py-1 rounded-md text-xs font-semibold shadow-sm transition">View</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-gray-500 py-4">No orders found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <div id="footer-placeholder"></div>
  <script>
    fetch('/pos_restau/public/templates/navbar.php').then(r => r.text()).then(d => document.getElementById('navbar-placeholder').innerHTML = d);
    fetch('/pos_restau/public/templates/footer.php').then(r => r.text()).then(d => document.getElementById('footer-placeholder').innerHTML = d);
  </script>
</body>

</html>