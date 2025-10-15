<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Logged Out - POS Restaurant</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-orange-100 to-yellow-50 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-2xl shadow-lg text-center">
    <h2 class="text-3xl font-bold text-orange-600 mb-4">👋 See you again!</h2>
    <p class="text-gray-700 text-lg mb-6">You have successfully logged out of the POS Restaurant System.</p>

    <a href="index.php" 
       class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition">
      🏠 Back to Home
    </a>
  </div>

</body>
</html>
