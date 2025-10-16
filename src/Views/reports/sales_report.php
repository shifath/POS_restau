<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sales Report</title>
  <link rel="stylesheet" href="/pos_restau/public/styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
  <div id="navbar-placeholder"></div>

  <main class="bg-white shadow-xl rounded-2xl p-6 mt-8 w-full max-w-6xl border border-orange-200 mx-auto">
    <h2 class="text-2xl font-bold text-orange-600 mb-4 text-center">Sales Report</h2>

    <!-- Date Filter Form -->
    <form method="GET" class="mb-6 bg-orange-50 p-4 rounded-lg border border-orange-200 flex items-end gap-4">
      <div>
        <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
        <input type="date" name="start_date" id="start_date" value="<?php echo htmlspecialchars($startDate); ?>"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border">
      </div>
      <div>
        <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
        <input type="date" name="end_date" id="end_date" value="<?php echo htmlspecialchars($endDate); ?>"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border">
      </div>
      <button type="submit"
        class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-md shadow">
        🔍 Filter
      </button>
    </form>

    <!-- Report Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full border border-orange-200 rounded-lg">
        <thead class="bg-orange-500 text-white text-sm uppercase">
          <tr>
            <th class="py-2 px-3 border-b border-orange-300">Order Ref</th>
            <th class="py-2 px-3 border-b border-orange-300">Date</th>
            <th class="py-2 px-3 border-b border-orange-300">Customer</th>
            <th class="py-2 px-3 border-b border-orange-300 text-right">Subtotal</th>
            <th class="py-2 px-3 border-b border-orange-300 text-right">Discount</th>
            <th class="py-2 px-3 border-b border-orange-300 text-right">Service Ch.</th>
            <th class="py-2 px-3 border-b border-orange-300 text-right">Final Total</th>
          </tr>
        </thead>
        <tbody class="text-sm text-gray-700">
          <?php
          $totalSales = 0;
          if (!empty($salesData)):
            foreach ($salesData as $row):
              $discountAmount = ($row['sub_total'] * $row['tot_discount']) / 100;
              $serviceAmount = ($row['sub_total'] * $row['service_charge']) / 100;
              $finalTotal = $row['sub_total'] - $discountAmount + $serviceAmount;
              $totalSales += $finalTotal;
              ?>
              <tr class="hover:bg-orange-50">
                <td class="py-2 px-3 border-b border-gray-200 font-mono"><?php echo htmlspecialchars($row['order_ref']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars(date('d-M-Y', strtotime($row['order_date']))); ?></td>
                <td class="py-2 px-3 border-b border-gray-200"><?php echo htmlspecialchars($row['order_name']); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-right"><?php echo number_format($row['sub_total'], 2); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-right text-red-600"><?php echo number_format($discountAmount, 2); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-right text-green-600"><?php echo number_format($serviceAmount, 2); ?></td>
                <td class="py-2 px-3 border-b border-gray-200 text-right font-semibold"><?php echo number_format($finalTotal, 2); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-gray-500 py-4">No sales data found for the selected date range.</td>
            </tr>
          <?php endif; ?>
        </tbody>
        <tfoot class="bg-orange-100 font-bold">
            <tr>
                <td colspan="6" class="py-2 px-3 text-right text-orange-800">Total Sales for Period:</td>
                <td class="py-2 px-3 text-right text-orange-800"><?php echo number_format($totalSales, 2); ?></td>
            </tr>
        </tfoot>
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