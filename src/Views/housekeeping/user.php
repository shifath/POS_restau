<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $page_title; ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-orange-100 to-yellow-50 min-h-screen flex flex-col font-sans">

  <div id="navbar-placeholder"></div>

  <main class="flex-grow">
    <div class="max-w-6xl mx-auto mt-6 bg-white p-6 rounded-lg shadow-lg">
      <h2 class="text-xl font-bold text-orange-600 mb-3 text-center">
        <?php echo $page_title; ?>
      </h2>

      <?php if ($message): ?>
      <div class="mb-4 text-center text-sm font-semibold <?php echo strpos($message, '✅') !== false ? 'text-green-600' : 'text-yellow-600'; ?>">
        <?php echo $message; ?>
      </div>
      <?php endif; ?>

      <?php 
        $is_edit = isset($user);
        if ($is_edit || strpos($_SERVER['REQUEST_URI'], '/create') !== false): 
      ?>
        <form action="<?php echo $form_action; ?>" method="POST" enctype="multipart/form-data" class="space-y-2">

          <div>
            <label class="block text-gray-700 font-medium mb-1">User Code</label>
            <input type="text" name="user_code" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border uppercase" 
                   value="<?php echo $is_edit ? htmlspecialchars($user['user_code']) : ''; ?>" required 
                   <?php echo $is_edit ? 'readonly' : 'oninput="this.value = this.value.toUpperCase()"'; ?>>
          </div>

          <div>
            <label class="block text-gray-700 font-medium mb-1">User Name</label>
            <input type="text" name="user_name" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border" 
                   value="<?php echo $is_edit ? htmlspecialchars($user['user_name']) : ''; ?>" required>
          </div>

          <div>
            <label class="block text-gray-700 font-medium mb-1">User Picture</label>
            <input type="file" name="user_picture" accept="image/*" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border">
            <?php if ($is_edit && $user['user_picture']) : ?>
              <img src="data:image/jpeg;base64,<?php echo base64_encode($user['user_picture']); ?>" 
                   alt="User Picture" class="h-20 mt-2 rounded-md border inline-block">
            <?php endif; ?>
          </div>

          <!-- NID & Mobile same line -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
              <label class="block text-gray-700 font-medium mb-1">User NID</label>
              <input type="text" name="user_NID" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border"
                     value="<?php echo $is_edit ? htmlspecialchars($user['user_NID']) : ''; ?>">
            </div>

            <div>
              <label class="block text-gray-700 font-medium mb-1">Mobile</label>
              <input type="text" name="user_mobile" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border"
                     value="<?php echo $is_edit ? htmlspecialchars($user['user_mobile']) : ''; ?>">
            </div>
          </div>

          <!-- Password & Status same line -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
              <label class="block text-gray-700 font-medium mb-1">Password</label>
_              <input type="password" name="user_pass" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border"
_                     value="<?php echo $is_edit ? htmlspecialchars($user['user_pass']) : ''; ?>" required>
            </div>

            <div>
              <label class="block text-gray-700 font-medium mb-1">Status</label>
              <select name="user_status" class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border">
                <option value="Y" <?php echo ($is_edit && $user['user_status'] == 'Y') ? 'selected' : ''; ?>>Active</option>
                <option value="N" <?php echo (!$is_edit || ($is_edit && $user['user_status'] == 'N')) ? 'selected' : ''; ?>>Inactive</option>
              </select>
            </div>
          </div>

          <!-- Buttons -->
          <div class="flex justify-center mt-4 space-x-4 pt-4">
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-1.5 rounded-lg font-semibold shadow-md transition">
              💾 <?php echo $is_edit ? 'Update' : 'Save'; ?>
            </button>
            <a href="/pos_restau/housekeeping/user/list" class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-1.5 rounded-lg font-semibold shadow-md transition">
              📋 View List
            </a>
           <a href="/pos_restau/" 
             class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition inline-block">
            🏠 Home
          </a>
          </div>
        </form>
      <?php endif; ?>

      <?php if (isset($users)): // Show list of users ?>
        <div class="flex justify-between mb-4">
          <a href="/pos_restau/housekeeping/user/create" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
            ➕ Add New User
          </a>
          <a href="/pos_restau/" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
            🏠 Home
          </a>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full border border-gray-300 text-sm">
            <thead class="bg-orange-100 text-gray-800">
              <tr>
                <th class="border p-2">Picture</th>
                <th class="border p-2">Code</th>
                <th class="border p-2">Name</th>
                <th class="border p-2">NID</th>
                <th class="border p-2">Mobile</th>
                <th class="border p-2">Status</th>
                <th class="border p-2">Created At</th>
                <th class="border p-2">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($users)): ?>
                <?php foreach ($users as $row): ?>
                  <tr class="hover:bg-gray-50">
                    <td class="border p-2 text-center">
                      <?php if (!empty($row['user_picture'])) : ?>
                        <img src="data:image/jpeg;base64,<?php echo base64_encode($row['user_picture']); ?>" 
                             alt="User Pic" class="h-12 w-12 object-cover rounded-full mx-auto border">
                      <?php else: ?>
                        <span class="text-gray-400 text-sm italic">No Image</span>
                      <?php endif; ?>
                    </td>
                    <td class="border p-2 text-center"><?php echo htmlspecialchars($row['user_code']); ?></td>
                    <td class="border p-2"><?php echo htmlspecialchars($row['user_name']); ?></td>
                    <td class="border p-2 text-center"><?php echo htmlspecialchars($row['user_NID']); ?></td>
                    <td class="border p-2 text-center"><?php echo htmlspecialchars($row['user_mobile']); ?></td>
                    <td class="border p-2 text-center">
                      <?php if ($row['user_status'] == 'Y'): ?>
                        <span class="text-green-600 font-semibold">Active</span>
                      <?php else: ?>
                        <span class="text-red-500 font-semibold">Inactive</span>
                      <?php endif; ?>
                    </td>
                    <td class="border p-2 text-center"><?php echo htmlspecialchars($row['created_at']); ?></td>
                    <td class="border p-2 text-center">
                      <a href="/pos_restau/housekeeping/user/edit/<?php echo urlencode($row['user_code']); ?>" 
                         class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs font-semibold">✏️ Edit</a>
                      <form action="/pos_restau/housekeeping/user/delete" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this user?');">
                          <input type="hidden" name="user_code" value="<?php echo htmlspecialchars($row['user_code']); ?>">
                          <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-semibold">🗑 Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="8" class="text-center text-gray-500 p-4">No users found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <div id="footer-placeholder"></div>
  <script>
    fetch('/pos_restau/public/templates/navbar.php').then(r => r.text()).then(d => document.getElementById('navbar-placeholder').innerHTML = d);
    fetch('/pos_restau/public/templates/footer.php').then(r => r.text()).then(d => document.getElementById('footer-placeholder').innerHTML = d);
  </script>
</body>
</html>