<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Date Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-orange-100 to-yellow-50 min-h-screen flex flex-col font-sans">

  <div id="navbar-placeholder"></div>

  <main class="flex-grow">
    <div class="container mx-auto mt-10 p-6 bg-white rounded-xl shadow-lg max-w-3xl">
      <h2 class="text-2xl font-bold text-gray-700 mb-4 text-center">Date Management</h2>

      <?php if ($message): ?>
        <div class="mb-4 text-center text-sm font-semibold <?php echo strpos($message, '✅') !== false ? 'text-green-600' : 'text-red-600'; ?>">
          <?php echo $message; ?>
        </div>
      <?php endif; ?>

      <!-- Entry Form -->
      <form method="POST" action="/pos_restau/housekeeping/dater/update" class="mb-6">
        <input type="hidden" name="dater_id" value="<?php echo htmlspecialchars($dater['dater_id']); ?>">

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-gray-700 font-medium mb-1">Start Date</label>
            <input type="date" name="start_date" class="w-full border-gray-300 rounded-md shadow-sm p-2 border"
              value="<?php echo $dater ? htmlspecialchars($dater['start_date']) : ''; ?>" required>
          </div>

          <div>
            <label class="block text-gray-700 font-medium mb-1">End Date</label>
            <input type="date" name="end_date" class="w-full border-gray-300 rounded-md shadow-sm p-2 border"
              value="<?php echo $dater ? htmlspecialchars($dater['end_date']) : ''; ?>" required>
          </div>

          <div>
            <label class="block text-gray-700 font-medium mb-1">Total Discount</label>
            <input type="number" step="0.01" name="tot_discount" class="w-full border-gray-300 rounded-md shadow-sm p-2 border"
              value="<?php echo $dater ? htmlspecialchars($dater['tot_discount']) : ''; ?>" required>
          </div>

          <div>
            <label class="block text-gray-700 font-medium mb-1">Service Charge</label>
            <input type="number" step="0.01" name="service_charge" class="w-full border-gray-300 rounded-md shadow-sm p-2 border"
              value="<?php echo $dater ? htmlspecialchars($dater['service_charge']) : ''; ?>" required>
          </div>
        </div>

        <div class="mt-4 flex justify-center space-x-3">
          <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
            Update Settings
          </button>

          <a href="/pos_restau/" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-md shadow-md transition">
            ⬅️ Home
          </a>
        </div>
      </form>

    </div>
  </main>

  <div id="footer-placeholder"></div>
  <script>
    fetch('/pos_restau/public/templates/navbar.php').then(r => r.text()).then(d => document.getElementById('navbar-placeholder').innerHTML = d);
    fetch('/pos_restau/public/templates/footer.php').then(r => r.text()).then(d => document.getElementById('footer-placeholder').innerHTML = d);
  </script>
</body>

</html>
