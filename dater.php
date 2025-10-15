<?php
require_once "db_connect.php";

$message = "";
$dater_id = "";
$start_date = "";
$end_date = "";
$tot_discount = "";

// Fetch the first record
$sql = "SELECT dater_id, start_date, end_date, tot_discount FROM ypro_dater ORDER BY dater_id LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $dater_id = $row['dater_id'];
  $start_date = $row['start_date'];
  $end_date = $row['end_date'];
  $tot_discount = $row['tot_discount'];
} else {
  $message = "No record found in ypro_dater table.";
}

// Update record
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $dater_id = $_POST['dater_id'];
  $start_date = $_POST['start_date'];
  $end_date = $_POST['end_date'];
  $tot_discount = $_POST['tot_discount'];

  $update_sql = "UPDATE ypro_dater SET start_date='$start_date', end_date='$end_date', tot_discount='$tot_discount'  WHERE dater_id='$dater_id'";
  if ($conn->query($update_sql) === TRUE) {
    $message = "✅ Record updated successfully!";
  } else {
    $message = "❌ Error updating record: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Date Setup - POS Restaurant</title>
  <link rel="stylesheet" href="styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-orange-100 to-yellow-50 min-h-screen flex flex-col font-sans">

  <!-- Navbar -->
  <div id="navbar-placeholder"></div>
  <!-- Date Form -->
  <section class="flex justify-center items-center py-10 px-4">
    <div class="bg-green-50 shadow-xl rounded-2xl p-2 w-full max-w-xs border border-green-200 shadow-green-100">

      <h2 class="text-2xl font-bold text-orange-600 mb-4 text-center">Date Range</h2>
      <form method="POST" class="space-y-4">
        <input type="hidden" name="dater_id" value="<?php echo $dater_id; ?>">

        <div>
          <label class="block text-blue-700 font-semibold mb-1">Start Date</label>
          <input type="date" name="start_date" value="<?php echo $start_date; ?>"
            class="w-full border border-orange-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-orange-400"
            required>
        </div>

        <div>
          <label class="block text-blue-700 font-semibold mb-1">End Date</label>
          <input type="date" name="end_date" value="<?php echo $end_date; ?>"
            class="w-full border border-orange-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-orange-400"
            required>
        </div>

        <div class="mb-3">
          <label for="tot_discount" class="block text-blue-600 font-medium">Total Discount % </label>
          <input type="number" step="0.01" id="tot_discount" name="tot_discount"
            class="w-full border-gray-300 rounded-md shadow-sm mt-1 p-2 border" placeholder="Enter total discount"
            value="<?php echo htmlspecialchars($tot_discount); ?>">
        </div>

        <div class="flex justify-between items-center mt-6">
          <a href="index.php"
            class="bg-yellow-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded-lg transition text-center">
            Home
          </a>

          <button type="submit"
            class="bg-blue-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded-lg transition">
            Save Changes
          </button>
        </div>
      </form>
    </div>
  </section>
  <div id="footer-placeholder"></div>
  <script>
    fetch('navbar.php')
      .then(response => response.text())
      .then(data => {
        document.getElementById('navbar-placeholder').innerHTML = data;
      })
      .catch(err => console.error('Error loading navbar:', err));

    fetch('footer.php')
      .then(response => response.text())
      .then(data => {
        document.getElementById('footer-placeholder').innerHTML = data;
      })
      .catch(err => console.error('Error loading footer:', err));

  </script>
</body>

</html>