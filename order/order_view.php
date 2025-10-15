<?php
include '../db_connect.php';
// include '../navbar.php';
$base_url1 = "/pos_restau/";
$base_url2 = "/pos_restau/order/";

// ✅ Step 1: Verify ID passed
if (!isset($_GET['id']) || trim($_GET['id']) === '') {
  echo "<div class='text-center text-red-600 mt-10 text-lg font-semibold'>
            ⚠️ Invalid Order Reference (missing ID in URL).<br>
            <a href='order_entry.php' class='text-blue-600 underline'>Go back to Orders</a>
          </div>";
  exit;
}

$orderh_pkey = $_GET['id'];

// ✅ Step 2: Fetch order header by orderh_pkey
$sql_header = "
  SELECT o.*, u.user_name
  FROM cpro_order01 o
  LEFT JOIN xpro_user u ON o.user_code = u.user_code
  WHERE o.orderh_pkey = ?
";

$stmt = $conn->prepare($sql_header);
if (!$stmt) {
  die("Query prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $orderh_pkey);
$stmt->execute();
$result = $stmt->get_result();
$order_header = $result->fetch_assoc();

if (!$order_header) {
  echo "<p class='text-center text-red-600 mt-10'>⚠️ Order not found in database. [ID: $orderh_pkey]</p>";
  exit;
}

// ✅ Step 3: Fetch order items
$sql_items = "
  SELECT d.*, p.pro_name 
  FROM cpro_order02 d
  JOIN apro_file p ON d.pro_code = p.pro_code
  WHERE d.orderf_fkey = ?
";

$stmt2 = $conn->prepare($sql_items);
$stmt2->bind_param("s", $orderh_pkey);
$stmt2->execute();
$order_items = $stmt2->get_result();

$total_amount = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order View - <?php echo htmlspecialchars($order_header['order_ref']); ?></title>
  <link rel="stylesheet" href="../styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<style>
  @media print {

    #printBtn,
    #backBtn,
    #navbar-placeholder {
      display: none;
    }

    body {
      background: white;
    }

    .shadow-lg {
      box-shadow: none;
    }
  }
</style>
</head>

<body class="bg-gray-50">
  <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg mt-8 p-6">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-2xl font-bold text-orange-600">Order Invoice</h2>
      <div class="flex gap-2">
        <button id="printBtn" onclick="window.print()"
          class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md font-semibold shadow">🖨️
          Print</button>
        <a id="backBtn" href="<?php echo $base_url1; ?>index.php"
          class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md font-semibold shadow">⬅️ Back</a>
      </div>
    </div>

    <div class="border-b border-orange-300 pb-3 mb-4">
      <div class="grid grid-cols-2 gap-4 text-sm">
        <p><strong>Order Ref:</strong> <?php echo htmlspecialchars($order_header['order_ref']); ?></p>

        <p><strong>Date:</strong>
          <?php echo date('Y-m-d H:i:s', strtotime($order_header['created_at'])); ?>
        </p>
      </div>
      <div class="flex justify-start gap-40 text-sm">
        <p class="ml-12"><strong>Customer:</strong> <?php echo htmlspecialchars($order_header['order_name']); ?></p>
        <p><strong>Mobile:</strong> <?php echo htmlspecialchars($order_header['order_mobile']); ?></p>
        <p><strong>Table No:</strong> <?php echo htmlspecialchars($order_header['order_tableno']); ?></p>
      </div>

    </div>

    <table class="w-full border text-sm mb-4">
      <thead class="bg-orange-100 text-gray-800">
        <tr>
          <th class="border px-2 py-1 text-center">SL</th>
          <th class="border px-2 py-1 text-left">Product</th>
          <th class="border px-2 py-1 text-center">Qty</th>
          <th class="border px-2 py-1 text-right">Price</th>
          <th class="border px-2 py-1 text-right">Total</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sl = 1;
        while ($item = $order_items->fetch_assoc()):
          $line_total = $item['tran_qty'] * $item['tran_cost'];
          $total_amount += $line_total;
          ?>
          <tr>
            <td class="border px-2 py-1 text-center"><?php echo $sl++; ?></td>
            <td class="border px-2 py-1"><?php echo htmlspecialchars($item['pro_name']); ?></td>
            <td class="border px-2 py-1 text-center"><?php echo number_format($item['tran_qty'], 2); ?></td>
            <td class="border px-2 py-1 text-right"><?php echo number_format($item['tran_cost'], 2); ?></td>
            <td class="border px-2 py-1 text-right"><?php echo number_format($line_total, 2); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <?php
    $discount_amt = ($total_amount * $order_header['tot_discount']) / 100;
    $service_amt = ($total_amount * $order_header['service_charge']) / 100;
    $final_total = $total_amount - $discount_amt + $service_amt;
    ?>

    <div class="flex justify-end">
      <div class="w-64 bg-orange-50 border border-orange-300 rounded-xl p-3">
        <div class="flex justify-between"><span>Grand Total:</span><span
            class="text-blue-700"><?php echo number_format($total_amount, 2); ?></span></div>
        <div class="flex justify-between"><span>DC
            (<?php echo number_format($order_header['tot_discount'], 2); ?>%):</span><span
            class="text-green-700"><?php echo number_format($discount_amt, 2); ?></span></div>
        <div class="flex justify-between"><span>SC
            (<?php echo number_format($order_header['service_charge'], 2); ?>%):</span><span
            class="text-orange-700"><?php echo number_format($service_amt, 2); ?></span></div>
        <div class="flex justify-between border-t pt-2 mt-2 font-bold text-red-700"><span>Final
            Payable:</span><span><?php echo number_format($final_total, 2); ?></span></div>
      </div>
    </div>
    <p class="mt-6 text-sm text-gray-700"><strong>Prepared by:</strong>
      <?php echo htmlspecialchars($order_header['user_name']); ?></p>
    <p class="text-center text-gray-500 text-xs mt-4">Thank you for dining with us! 🍽️</p>
  </div>

  <div id="footer-placeholder"></div>
  <script>
    fetch('../navbar.php')
      .then(response => response.text())
      .then(data => {
        document.getElementById('navbar-placeholder').innerHTML = data;
      })
      .catch(err => console.error('Error loading navbar:', err));

    fetch('../footer.php')
      .then(response => response.text())
      .then(data => {
        document.getElementById('footer-placeholder').innerHTML = data;
      })
      .catch(err => console.error('Error loading footer:', err));

  </script>
</body>

</html>