<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Unit of Measure (UOM) Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  
</head>

<body class="bg-gradient-to-br from-orange-50 via-white to-orange-100 min-h-screen flex flex-col">

  <div id="navbar-placeholder"></div>

  <main class="flex-grow">
    <div class="container mx-auto mt-10 p-6 bg-gradient-to-br from-white via-orange-50 to-orange-100 rounded-2xl shadow-xl border border-orange-200 max-w-3xl">
      <h2 class="text-2xl font-bold text-orange-700 mb-4 text-center">UOM Management</h2>

      <?php if ($message): ?>
        <div class="mb-4 text-center text-sm font-semibold <?php echo strpos($message, '✅') !== false ? 'text-green-600' : (strpos($message, '🗑️') !== false ? 'text-yellow-600' : 'text-red-600'); ?>">
          <?php echo $message; ?>
        </div>
      <?php endif; ?>

      <!-- Entry Form -->
      <form method="POST" action="<?php echo $edit_data ? '/pos_restau/housekeeping/uom/update' : '/pos_restau/housekeeping/uom/create'; ?>" class="mb-6">
        <?php if ($edit_data): ?>
          <input type="hidden" name="old_code" value="<?php echo htmlspecialchars($edit_data['uom_code']); ?>">
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-gray-700 font-medium mb-1">UOM Code</label>
            <input 
              type="text" 
              name="uom_code" 
              class="w-full border-gray-300 rounded-md shadow-sm p-2 border uppercase"
              style="text-transform: uppercase;"
              oninput="this.value=this.value.toUpperCase();" 
              value="<?php echo $edit_data ? htmlspecialchars(strtoupper($edit_data['uom_code'])) : ''; ?>" 
              required>
          </div>

          <div>
            <label class="block text-gray-700 font-medium mb-1">UOM Name</label>
            <input 
              type="text" 
              name="uom_name" 
              class="w-full border-gray-300 rounded-md shadow-sm p-2 border" 
              value="<?php echo $edit_data ? htmlspecialchars($edit_data['uom_name']) : ''; ?>" 
              required>
          </div>

          <div>
            <label class="block text-gray-700 font-medium mb-1">Conversion</label>
            <input 
              type="number" 
              name="uom_conv" 
              class="w-full border-gray-300 rounded-md shadow-sm p-2 border" 
              value="<?php echo $edit_data ? htmlspecialchars($edit_data['uom_conv']) : ''; ?>">
          </div>
        </div>

        <div class="mt-5 flex justify-center space-x-3">
          <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
            <?php echo $edit_data ? 'Update UOM' : 'Add UOM'; ?>
          </button>

          <a href="/pos_restau/" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-md shadow-md transition">
            ⬅️ Home
          </a>

          <?php if ($edit_data): ?>
            <a href="/pos_restau/housekeeping/uom" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-md transition">Cancel</a>
          <?php endif; ?>
        </div>
      </form>

      <!-- List Section -->
      <table class="min-w-full bg-white border border-gray-300 rounded-lg overflow-hidden">
        <thead class="bg-orange-100">
          <tr>
            <th class="py-2 px-3 border-b text-left">UOM Code</th>
            <th class="py-2 px-3 border-b text-left">UOM Name</th>
            <th class="py-2 px-3 border-b text-right">Conversion</th>
            <th class="py-2 px-3 border-b text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($uoms)): ?>
            <?php foreach ($uoms as $row): ?>
              <tr class="hover:bg-orange-50">
                <td class="py-2 px-3 border-b"><?php echo htmlspecialchars($row['uom_code']); ?></td>
                <td class="py-2 px-3 border-b"><?php echo htmlspecialchars($row['uom_name']); ?></td>
                <td class="py-2 px-3 border-b text-right"><?php echo htmlspecialchars($row['uom_conv']); ?></td>
                <td class="py-2 px-3 border-b text-center">
                  <a href="/pos_restau/housekeeping/uom/edit/<?php echo urlencode($row['uom_code']); ?>" class="text-blue-600 hover:underline mr-3">Edit</a>
                  <form action="/pos_restau/housekeeping/uom/delete" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this UOM?');">
                      <input type="hidden" name="uom_code" value="<?php echo htmlspecialchars($row['uom_code']); ?>">
                      <button type="submit" class="text-red-600 hover:underline cursor-pointer">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center py-3 text-gray-500">No UOMs found.</td></tr>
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
