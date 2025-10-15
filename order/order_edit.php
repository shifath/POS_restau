<?php
session_start();
include '../db_connect.php';

// Verify login
if (!isset($_SESSION['user_code'])) {
  echo "<p class='text-center text-red-600 mt-10 font-semibold'>⚠️ You must be logged in to edit an order.</p>";
  exit;
}

$user_code = $_SESSION['user_code'];

// Get order ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
  echo "<p class='text-center text-red-600 mt-10 font-semibold'>⚠️ Invalid order reference.</p>";
  exit;
}

$orderh_pkey = $_GET['id'];

// Fetch order header
$sql_header = "SELECT * FROM cpro_order01 WHERE orderh_pkey = ?";
$stmt = $conn->prepare($sql_header);
$stmt->bind_param("s", $orderh_pkey);
$stmt->execute();
$order_header = $stmt->get_result()->fetch_assoc();

if (!$order_header) {
  echo "<p class='text-center text-red-600 mt-10 font-semibold'>⚠️ Order not found.</p>";
  exit;
}

// Fetch order details
$sql_details = "SELECT d.*, p.pro_name, p.pro_price
                FROM cpro_order02 d
                JOIN apro_file p ON d.pro_code = p.pro_code
                WHERE d.orderf_fkey = ?";
$stmt = $conn->prepare($sql_details);
$stmt->bind_param("s", $orderh_pkey);
$stmt->execute();
$order_details = $stmt->get_result();

// Fetch active products
$product_query = "SELECT pro_code, pro_name, pro_price FROM apro_file WHERE pro_status = 'Y'";
$product_result = $conn->query($product_query);

// Get current active discount/service charge
$dater_result = $conn->query("SELECT tot_discount, service_charge FROM ypro_dater WHERE CURDATE() BETWEEN start_date AND end_date LIMIT 1");
if ($dater_result && $dater_result->num_rows > 0) {
  $dater = $dater_result->fetch_assoc();
  $active_discount = $dater['tot_discount'];
  $active_service = $dater['service_charge'];
} else {
  $active_discount = $order_header['tot_discount'];
  $active_service = $order_header['service_charge'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Edit Order</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50">
  <div id="navbar-placeholder"></div>

  <div class="max-w-6xl mx-auto bg-white p-6 mt-8 rounded-xl shadow-lg border border-orange-200">
    <h2 class="text-2xl font-bold text-orange-600 mb-4 text-center">Edit Order</h2>

    <form action="order_update.php" method="POST" onsubmit="return validateForm();">
      <input type="hidden" name="orderh_pkey" value="<?php echo htmlspecialchars($orderh_pkey); ?>">

      <!-- Header Fields -->
      <div class="flex gap-4 mb-4 text-sm">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Date</label>
          <input type="text" name="order_date" value="<?php echo htmlspecialchars($order_header['order_date']); ?>"
            class="w-32 border-gray-300 rounded-md shadow-sm p-1 border bg-gray-100" readonly>
        </div>
        <div>
          <label class="block text-gray-700 font-medium mb-1">Customer</label>
          <input type="text" name="order_name" value="<?php echo htmlspecialchars($order_header['order_name']); ?>"
            class="w-48 border-gray-300 rounded-md shadow-sm p-1 border">
        </div>
        <div>
          <label class="block text-gray-700 font-medium mb-1">Mobile</label>
          <input type="text" name="order_mobile" value="<?php echo htmlspecialchars($order_header['order_mobile']); ?>"
            class="w-40 border-gray-300 rounded-md shadow-sm p-1 border">
        </div>
        <div>
          <label class="block text-gray-700 font-medium mb-1">Table No</label>
          <input type="text" name="order_tableno"
            value="<?php echo htmlspecialchars($order_header['order_tableno']); ?>"
            class="w-24 border-gray-300 rounded-md shadow-sm p-1 border">
        </div>
        <div>
          <label class="block text-gray-700 font-medium mb-1">Discount (%)</label>
          <input type="number" id="discountInput" name="tot_discount"
            value="<?php echo number_format($order_header['tot_discount'], 2); ?>" step="0.01" min="0"
            class="w-20 border-gray-300 rounded-md shadow-sm p-1 border text-blue-700 font-semibold"
            oninput="updateTotals()">
        </div>
        <div>
          <label class="block text-gray-700 font-medium mb-1">Service (%)</label>
          <input type="number" id="serviceInput" name="service_charge"
            value="<?php echo number_format($order_header['service_charge'], 2); ?>" step="0.01" min="0"
            class="w-20 border-gray-300 rounded-md shadow-sm p-1 border text-orange-700 font-semibold"
            oninput="updateTotals()">
        </div>
      </div>

      <!-- Product Table -->
      <div class="flex justify-between">
        <table class="w-[75%] border border-gray-300 text-sm">
          <thead class="bg-orange-100 text-gray-700">
            <tr>
              <th class="border px-2 py-1 w-8">#</th>
              <th class="border px-2 py-1 w-60 text-left">Product</th>
              <th class="border px-2 py-1 w-20">Qty</th>
              <th class="border px-2 py-1 w-20">Price</th>
              <th class="border px-2 py-1 w-24">Total</th>
              <th class="border px-2 py-1 w-16">Action</th>
            </tr>
          </thead>
          <tbody id="productRows">
            <?php
            $row_no = 1;
            while ($row = $order_details->fetch_assoc()) { ?>
              <tr>
                <td class="border px-2 text-center"><?php echo $row_no++; ?></td>
                <td class="border px-2">
                  <select name="product[]" class="w-full border-gray-300 rounded-md shadow-sm p-1 border">
                    <option value="">Select Product</option>
                    <?php
                    $product_result->data_seek(0);
                    while ($prod = $product_result->fetch_assoc()) { ?>
                      <option value="<?php echo $prod['pro_code']; ?>" <?php echo ($row['pro_code'] == $prod['pro_code']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($prod['pro_name']); ?>
                      </option>
                    <?php } ?>
                  </select>
                </td>
                <td class="border px-2">
                  <input type="number" name="qty[]" value="<?php echo htmlspecialchars($row['tran_qty']); ?>"
                    class="w-full text-right border-gray-300 rounded-md shadow-sm p-1 border qtyInput"
                    oninput="updateRowTotal(this)">
                </td>
                <td class="border px-2">
                  <input type="number" name="price[]" value="<?php echo htmlspecialchars($row['tran_cost']); ?>"
                    class="w-full text-right border-gray-300 rounded-md shadow-sm p-1 border priceInput"
                    oninput="updateRowTotal(this)">
                </td>
                <td class="border px-2 text-right totalCell">
                  <?php echo number_format($row['tran_qty'] * $row['tran_cost'], 2); ?>
                </td>
                <td class="border text-center">
                  <button type="button" onclick="removeRow(this)"
                    class="text-red-600 font-bold hover:text-red-800">✖</button>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>

        <!-- Summary Box beside Action -->
        <div class="w-64 bg-orange-50 border border-orange-300 shadow-lg rounded-xl p-3 -mt-12 relative -top-6">
          <div class="flex justify-between"><span>Grand Total:</span><span class="text-blue-700"
              id="grandTotal">0.00</span></div>
          <div class="flex justify-between"><span>DC (<span
                id="discountRateDisplay"><?php echo number_format($active_discount, 2); ?></span>%):</span><span
              class="text-green-700" id="discountAmt">0.00</span></div>
          <div class="flex justify-between"><span>SC (<span
                id="serviceRateDisplay"><?php echo number_format($active_service, 2); ?></span>%):</span><span
              class="text-orange-700" id="serviceAmt">0.00</span></div>
          <div class="flex justify-between border-t pt-2 mt-2 font-bold text-red-700"><span>Final Payable:</span><span
              id="finalTotal">0.00</span></div>
        </div>
      </div>

      <div class="mt-4 flex justify-center gap-4">
        <button type="button" onclick="addRow()"
          class="bg-yellow-400 hover:bg-yellow-500 text-orange-800 px-4 py-1 rounded-md font-semibold shadow">➕ Add
          Row</button>
        <button type="submit"
          class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-semibold shadow-md">💾 Update
          Order</button>
        <a href="../index.php"
          class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold shadow-md">🏠 Home</a>
      </div>

    </form>
  </div>

  <script>
  function addRow() {
    const tbody = document.getElementById('productRows');
    const rowCount = tbody.rows.length + 1;
    const row = document.createElement('tr');

    row.innerHTML = `
      <td class="border px-2 text-center">${rowCount}</td>
      <td class="border px-2">
        <select name="product[]" class="w-full border-gray-300 rounded-md shadow-sm p-1 border" onchange="updateProductPrice(this)">
          <option value="">Select Product</option>
          <?php
          $product_result->data_seek(0);
          while ($prod = $product_result->fetch_assoc()) { ?>
            <option value="<?php echo $prod['pro_code']; ?>" data-price="<?php echo $prod['pro_price']; ?>">
              <?php echo htmlspecialchars($prod['pro_name']); ?>
            </option>
          <?php } ?>
        </select>
      </td>
      <td class="border px-2">
        <input type="number" name="qty[]" value="1.00"
          class="w-full text-right border-gray-300 rounded-md shadow-sm p-1 border qtyInput"
          oninput="updateRowTotal(this)">
      </td>
      <td class="border px-2">
        <input type="number" name="price[]" value="0.00"
          class="w-full text-right border-gray-300 rounded-md shadow-sm p-1 border priceInput"
          readonly>
      </td>
      <td class="border px-2 text-right totalCell">0.00</td>
      <td class="border text-center">
        <button type="button" onclick="removeRow(this)" class="text-red-600 font-bold hover:text-red-800">✖</button>
      </td>
    `;

    tbody.appendChild(row);
    updateTotals();
  }

  // 🔹 Auto-fill price from product selection
  function updateProductPrice(select) {
    const selectedOption = select.options[select.selectedIndex];
    const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
    const row = select.closest('tr');
    const priceInput = row.querySelector('.priceInput');
    const qtyInput = row.querySelector('.qtyInput');

    // Auto set price and ensure qty defaults to 1
    priceInput.value = price.toFixed(2);
    if (!qtyInput.value || parseFloat(qtyInput.value) === 0) qtyInput.value = 1;

    updateRowTotal(priceInput);
  }

  // 🔹 Remove row
  function removeRow(btn) {
    btn.closest('tr').remove();
    updateTotals();
  }

  // 🔹 Update row total
  function updateRowTotal(input) {
    const row = input.closest('tr');
    const qty = parseFloat(row.querySelector('.qtyInput').value) || 0;
    const price = parseFloat(row.querySelector('.priceInput').value) || 0;
    const total = qty * price;
    row.querySelector('.totalCell').textContent = total.toFixed(2);
    updateTotals();
  }

  // 🔹 Update overall totals (Grand, Discount, Service, Final)
  function updateTotals() {
    let grandTotal = 0;
    document.querySelectorAll('.totalCell').forEach(cell => {
      grandTotal += parseFloat(cell.textContent) || 0;
    });

    const discountRate = parseFloat(document.getElementById('discountInput').value) || 0;
    const serviceRate = parseFloat(document.getElementById('serviceInput').value) || 0;

    const discountAmt = grandTotal * (discountRate / 100);
    const serviceAmt = grandTotal * (serviceRate / 100);
    const finalTotal = grandTotal - discountAmt + serviceAmt;

    document.getElementById('grandTotal').textContent = grandTotal.toFixed(2);
    document.getElementById('discountAmt').textContent = discountAmt.toFixed(2);
    document.getElementById('serviceAmt').textContent = serviceAmt.toFixed(2);
    document.getElementById('finalTotal').textContent = finalTotal.toFixed(2);
  }

  // 🔹 Recalculate totals when page loads
  window.onload = updateTotals;
</script>

</body>

</html>