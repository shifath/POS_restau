<?php
session_start();
include 'db_connect.php'; // Make sure this file defines $conn

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_code = trim($_POST['user_code']);
  $user_pass = trim($_POST['user_pass']);

  $sql = "SELECT user_code FROM xpro_user
          WHERE user_code = ? 
            AND user_pass = ? 
            AND user_status = 'Y'";
  $stmt = $conn->prepare($sql);

  if (!$stmt) {
    die("Database error: " . $conn->error);
  }

  $stmt->bind_param("ss", $user_code, $user_pass);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
    $_SESSION['user_code'] = $user_code;
    header("Location: index.php");
    exit();
  } else {
    $error = "Invalid credentials or inactive user.";
  }

  $stmt->close();
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Login - POS Restaurant</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-orange-100 to-yellow-50">

  <div class="bg-white p-8 rounded-2xl shadow-lg w-96">
    <h2 class="text-2xl font-bold text-center text-orange-600 mb-6">🔐 User Login</h2>

    <?php if (!empty($error)): ?>
      <p class="text-red-600 text-center mb-4 font-semibold"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-4">
        <label class="block text-gray-700 mb-1 font-medium">User Code</label>
        <input type="text" name="user_code" required
          class="w-full border-gray-300 rounded-md shadow-sm p-2 border uppercase">
      </div>

      <div class="mb-6">
        <label class="block text-gray-700 mb-1 font-medium">Password</label>
        <input type="password" name="user_pass" required class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
      </div>

      <div class="flex justify-between items-center">
        <a href="index.php"
          class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded-md shadow-md transition inline-block">
          🏠 Home
        </a>

        <button type="submit"
          class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-2 rounded-md shadow-md transition">
          Login
        </button>

      </div>
    </form>
  </div>

</body>

</html>