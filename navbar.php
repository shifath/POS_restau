<?php
$base_url1 = "/pos_restau/";
$base_url2 = "/pos_restau/order/";
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$isLoggedIn = isset($_SESSION['user_code']);
?>


<!-- Navbar -->
<nav class="bg-orange-600 text-white shadow-md p-4 flex justify-between items-center relative z-50">
  <!-- Left: Title -->
  <h1 class="text-2xl font-bold tracking-wide">🍽️ POS Restaurant</h1>

  <!-- Right: Menu -->
  <div class="space-x-6 flex items-center">

    <!-- Home (always active) -->
    <a href="index.php" class="text-lg font-bold hover:text-yellow-200">Home</a>
<!-- Order submenu -->
    <div class="relative group inline-block <?php echo !$isLoggedIn ? 'pointer-events-none opacity-50' : ''; ?>">
      <a href="#" class="text-lg font-bold hover:text-yellow-200">Order</a>
      <div class="absolute left-0 mt-2 w-44 bg-gradient-to-br from-orange-100 via-orange-50 to-white text-gray-800
        rounded-xl shadow-xl opacity-0 group-hover:opacity-100 transition-opacity z-20 border border-orange-200">
        <ul class="px-3 py-2 space-y-1">
          <li><a href="<?php echo $base_url2; ?>order_entry.php"
              class="block px-3 py-1.5 rounded-md bg-gradient-to-r from-green-100 to-green-50 text-green-700 font-semibold hover:from-yellow-200 hover:to-yellow-100 hover:text-yellow-800 shadow-sm hover:shadow transition text-sm">New
              Order</a></li>
          <li><a href="<?php echo $base_url2; ?>order_list.php"
              class="block px-3 py-1.5 rounded-md bg-gradient-to-r from-green-100 to-green-50 text-green-700 font-semibold hover:from-yellow-200 hover:to-yellow-100 hover:text-yellow-800 shadow-sm hover:shadow transition text-sm">Order
              List</a></li>
              </ul>
      </div>
    </div>
    <!-- Product submenu -->
    <div class="relative group inline-block <?php echo !$isLoggedIn ? 'pointer-events-none opacity-50' : ''; ?>">
      <a href="#" class="text-lg font-bold hover:text-yellow-200">Product</a>
      <div class="absolute left-0 mt-2 w-44 bg-gradient-to-br from-orange-100 via-orange-50 to-white text-gray-800
        rounded-xl shadow-xl opacity-0 group-hover:opacity-100 transition-opacity z-20 border border-orange-200">
        <ul class="px-3 py-2 space-y-1">
          <li><a href="<?php echo $base_url1; ?>pro_file.php"
              class="block px-3 py-1.5 rounded-md bg-gradient-to-r from-blue-100 to-blue-50 text-blue-700 font-semibold hover:from-yellow-200 hover:to-yellow-100 hover:text-yellow-800 shadow-sm hover:shadow transition text-sm">Product
              Entry</a></li>
          <li><a href="<?php echo $base_url1; ?>pro_file_list.php"
              class="block px-3 py-1.5 rounded-md bg-gradient-to-r from-blue-100 to-blue-50 text-blue-700 font-semibold hover:from-yellow-200 hover:to-yellow-100 hover:text-yellow-800 shadow-sm hover:shadow transition text-sm">Product
              Edit</a></li>
          <li><a href="<?php echo $base_url1; ?>pro_file_view.php"
              class="block px-3 py-1.5 rounded-md bg-gradient-to-r from-blue-100 to-blue-50 text-blue-700 font-semibold hover:from-yellow-200 hover:to-yellow-100 hover:text-yellow-800 shadow-sm hover:shadow transition text-sm">Product
              View</a></li>
        </ul>
      </div>
    </div>

    

    <!-- Reports -->
    <div class="relative group inline-block <?php echo !$isLoggedIn ? 'pointer-events-none opacity-50' : ''; ?>">
      <a href="#" class="text-lg font-bold hover:text-yellow-200">Reports</a>
      <div class="absolute left-0 mt-2 w-44 bg-gradient-to-br from-orange-100 via-orange-50 to-white text-gray-800
        rounded-xl shadow-xl opacity-0 group-hover:opacity-100 transition-opacity z-20 border border-orange-200">
        <ul class="px-3 py-2 space-y-1">
          <li><a href="#"
              class="block px-3 py-1.5 rounded-md bg-gradient-to-r from-blue-100 to-blue-50 text-blue-700 font-semibold hover:from-yellow-200 hover:to-yellow-100 hover:text-yellow-800 shadow-sm hover:shadow transition text-sm">Sales
              Report</a></li>
          <li><a href="#"
              class="block px-3 py-1.5 rounded-md bg-gradient-to-r from-blue-100 to-blue-50 text-blue-700 font-semibold hover:from-yellow-200 hover:to-yellow-100 hover:text-yellow-800 shadow-sm hover:shadow transition text-sm">Product
              Summary</a></li>
        </ul>
      </div>
    </div>

    <!-- Housekeeping submenu -->
    <div class="relative group inline-block <?php echo !$isLoggedIn ? 'pointer-events-none opacity-50' : ''; ?>">
      <a href="#" class="text-lg font-bold hover:text-yellow-200">Housekeeping</a>
      <div
        class="absolute left-0 mt-2 w-44 bg-gradient-to-br from-orange-100 via-orange-50 to-white text-gray-800 rounded-xl shadow-xl opacity-0 group-hover:opacity-100 transition-opacity z-20 border border-orange-200">
        <ul class="px-3 py-2 space-y-1">
          <li><a href="<?php echo $base_url1; ?>pro_type.php"
              class="block px-3 py-1.5 rounded-md bg-gradient-to-r from-blue-100 to-blue-50 text-blue-700 font-semibold hover:from-yellow-200 hover:to-yellow-100 hover:text-yellow-800 shadow-sm hover:shadow transition text-sm">Type</a>
          </li>
          <li><a href="<?php echo $base_url1; ?>pro_uom.php"
              class="block px-3 py-1.5 rounded-md bg-gradient-to-r from-blue-100 to-blue-50 text-blue-700 font-semibold hover:from-yellow-200 hover:to-yellow-100 hover:text-yellow-800 shadow-sm hover:shadow transition text-sm">UOM</a>
          </li>
          <li><a href="<?php echo $base_url1; ?>user_file.php"
              class="block px-3 py-1.5 rounded-md bg-gradient-to-r from-blue-100 to-blue-50 text-blue-700 font-semibold hover:from-yellow-200 hover:to-yellow-100 hover:text-yellow-800 shadow-sm hover:shadow transition text-sm">User</a>
          </li>
          <li><a href="<?php echo $base_url1; ?>dater.php"
              class="block px-3 py-1.5 rounded-md bg-gradient-to-r from-blue-200 to-blue-100 text-blue-800 font-bold border border-blue-300 hover:from-yellow-300 hover:to-yellow-200 hover:text-yellow-900 shadow hover:shadow-md transition text-sm">Date</a>
          </li>
        </ul>
      </div>
    </div>

    <!-- Contact -->
    <a href="#" class="text-lg font-bold hover:text-yellow-200">Contact</a>

    <!-- Login / Logout -->
    <?php if ($isLoggedIn): ?>
      <span class="ml-4 text-yellow-200">👤 <?php echo $_SESSION['user_code']; ?></span>
      <a href="logout.php" class="bg-red-500 px-4 py-2 rounded-lg font-semibold hover:bg-red-400 transition">Logout</a>
    <?php else: ?>
      <a href="login.php"
        class="bg-yellow-400 text-orange-800 px-4 py-2 rounded-lg font-semibold hover:bg-yellow-300 transition">Login</a>
    <?php endif; ?>
  </div>
</nav>