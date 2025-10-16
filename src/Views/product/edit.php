<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product - <?php echo htmlspecialchars($product['pro_name']); ?></title>
  <link rel="stylesheet" href="/pos_restau/public/styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
  <div id="navbar-placeholder"></div>

  <main class="bg-white shadow-xl rounded-2xl p-4 mt-10 w-full max-w-2xl border border-orange-200 mx-auto">

    <h2 class="text-2xl font-bold text-orange-600 mb-5 text-center">Edit Product Form</h2>

    <form action="/pos_restau/product/edit/<?php echo htmlspecialchars($product['pro_code']); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">

      <div class="flex space-x-4">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Product Code</label>
          <input type="text" name="pro_code" value="<?php echo htmlspecialchars($product['pro_code']); ?>"
            class="w-40 h-8 border-gray-300 rounded-md shadow-sm px-2 border text-sm bg-gray-100" readonly>
        </div>

        <div class="flex-1">
          <label class="block text-gray-700 font-medium mb-1">Product Name</label>
          <input type="text" name="pro_name" value="<?php echo htmlspecialchars($product['pro_name']); ?>"
            class="w-full h-8 border-gray-300 rounded-md shadow-sm px-2 border text-sm" required>
        </div>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Change Image (optional)</label>
        <input type="file" name="pro_image" accept="image/*"
          class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
        <?php if (!empty($product['pro_image'])): ?>
            <img src="data:image/jpeg;base64,<?php echo base64_encode($product['pro_image']); ?>" alt="Current Image" class="h-20 mt-2 rounded border">
        <?php endif; ?>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Product Price</label>
          <input type="number" step="0.01" name="pro_price" value="<?php echo htmlspecialchars($product['pro_price']); ?>"
            class="w-full border-gray-300 rounded-md shadow-sm p-1 border text-sm">
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Product Cost</label>
          <input type="number" step="0.01" name="pro_cost" value="<?php echo htmlspecialchars($product['pro_cost']); ?>"
            class="w-full border-gray-300 rounded-md shadow-sm p-1 border text-sm">
        </div>
      </div>

      <div class="grid grid-cols-3 gap-3">
        <!-- Type -->
        <div>
          <label class="block text-gray-700 font-medium mb-1">Type</label>
          <select name="type_id" class="w-full h-8 border-gray-300 rounded-md shadow-sm px-2 border text-sm" required>
            <option value="">Select Type</option>
            <?php foreach ($types as $row): ?>
              <option value="<?php echo htmlspecialchars($row['type_code']); ?>" <?php echo ($product['type_id'] == $row['type_code']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($row['type_name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- UOM -->
        <div>
          <label class="block text-gray-700 font-medium mb-1">UOM</label>
          <select name="uom_id" class="w-full h-8 border-gray-300 rounded-md shadow-sm px-2 border text-sm" required>
            <option value="">Select UOM</option>
            <?php foreach ($uoms as $row): ?>
              <option value="<?php echo htmlspecialchars($row['uom_code']); ?>" <?php echo ($product['uom_id'] == $row['uom_code']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($row['uom_name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Status -->
        <div>
          <label class="block text-gray-700 font-medium mb-1">Status</label>
          <select name="pro_status" class="w-full h-8 border-gray-300 rounded-md shadow-sm px-2 border text-sm">
            <option value="Y" <?php echo ($product['pro_status'] == 'Y') ? 'selected' : ''; ?>>Active</option>
            <option value="N" <?php echo ($product['pro_status'] == 'N') ? 'selected' : ''; ?>>Inactive</option>
          </select>
        </div>
      </div>

      <div class="flex justify-center space-x-3 pt-4">
        <button type="submit"
          class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-1.5 rounded-lg font-semibold shadow-md text-sm transition">Update</button>
        <a href="/pos_restau/product/list"
          class="bg-green-500 hover:bg-green-600 text-white px-4 py-1.5 rounded-lg font-semibold shadow-md text-sm transition inline-block">Back to List</a>
        <a href="/pos_restau/"
          class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1.5 rounded-lg font-semibold shadow-md text-sm transition inline-block">Home</a>
      </div>

    </form>
  </main>

  <div id="footer-placeholder"></div>
  <script>
    fetch('/pos_restau/public/templates/navbar.php').then(r => r.text()).then(d => document.getElementById('navbar-placeholder').innerHTML = d);
    fetch('/pos_restau/public/templates/footer.php').then(r => r.text()).then(d => document.getElementById('footer-placeholder').innerHTML = d);
  </script>

</body>
</html>