<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order Entry</title>
  <link rel="stylesheet" href="/pos_restau/public/styles.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    const products = <?php echo json_encode($products); ?>;
    let discountRate = parseFloat(<?php echo $active_discount; ?>) || 0;

    function updateProductDetails(row) {
      const select = row.querySelector('select[name="product[]"]');
      const priceField = row.querySelector('.price');
      const selected = products.find(p => p.pro_code === select.value);
      priceField.value = selected ? parseFloat(selected.pro_price).toFixed(2) : '';
      calculateRowTotal(row);
    }

    function calculateRowTotal(row) {
      const qty = parseFloat(row.querySelector('.qty').value) || 0;
      const price = parseFloat(row.querySelector('.price').value) || 0;
      const totalField = row.querySelector('.total');
      totalField.value = (qty * price).toFixed(2);
      updateTotals();
    }

    function updateSerialNumbers() {
      const rows = document.querySelectorAll("#order-body tr");
      rows.forEach((tr, index) => {
        const cell = tr.querySelector(".serial");
        if (cell) cell.textContent = index + 1;
      });
    }

    function addRow() {
      const tableBody = document.getElementById('order-body');
      const newRow = document.createElement('tr');
      newRow.className = "border";
      newRow.innerHTML = `
        <td class="border px-2 py-1 text-center serial"></td>
        <td class="border px-2 py-1">
          <select name="product[]" class="w-full border rounded p-1" onchange="updateProductDetails(this.closest('tr'))" required>
            <option value="">Select Product</option>
            ${products.map(p => `<option value="${p.pro_code}">${p.pro_name}</option>`).join('')}
          </select>
        </td>
        <td class="border px-2 py-1 text-center">
          <input type="number" name="qty[]" class="qty w-20 text-center border rounded" min="1" step="1" value="1" required oninput="calculateRowTotal(this.closest('tr'))">
        </td>
        <td class="border px-2 py-1 text-right">
          <input type="number" class="price w-24 text-right border rounded bg-gray-50" readonly>
        </td>
        <td class="border px-2 py-1 text-right">
          <input type="number" class="total w-24 text-right border rounded bg-gray-100 font-semibold" readonly value="0.00">
        </td>
        <td class="border px-2 py-1 text-center">
          <button type="button" class="text-red-600 font-bold" onclick="this.closest('tr').remove(); updateSerialNumbers(); updateTotals();">🗑️</button>
        </td>
      `;
      tableBody.appendChild(newRow);
      updateSerialNumbers();
    }

    function updateTotals() {
      const totals = document.querySelectorAll('.total');
      let grand = 0;
      totals.forEach(t => grand += parseFloat(t.value) || 0);

      const discountInput = document.getElementById('discountInput');
      const serviceInput = document.getElementById('serviceInput');
      const discountRate = parseFloat(discountInput.value) || 0;
      const serviceRate = parseFloat(serviceInput.value) || 0;

      const discountAmount = (grand * discountRate) / 100;
      const serviceAmount = (grand * serviceRate) / 100;
      const finalTotal = grand - discountAmount + serviceAmount;

      document.getElementById('grandTotal').textContent = grand.toFixed(2);
      document.getElementById('discountAmt').textContent = discountAmount.toFixed(2);
      document.getElementById('serviceAmt').textContent = serviceAmount.toFixed(2);
      document.getElementById('finalTotal').textContent = finalTotal.toFixed(2);
    }


    function handleDiscountChange() {
      updateTotals();
    }

    window.addEventListener("DOMContentLoaded", () => {
      updateSerialNumbers();
      updateTotals();
      fetch('/pos_restau/public/templates/navbar.php').then(r => r.text()).then(d => document.getElementById('navbar-placeholder').innerHTML = d);
      fetch('/pos_restau/public/templates/footer.php').then(r => r.text()).then(d => document.getElementById('footer-placeholder').innerHTML = d);
    });
  </script>
</head>

<body class="bg-gray-50">
  <div id="navbar-placeholder"></div>

  <main>
    <h2 class="text-2xl font-bold text-orange-600 mb-2 text-center">Sales Order Entry</h2>

    <form action="/pos_restau/order/create" method="POST">
      <!-- Customer Info + Discount -->
      <div class="flex flex-wrap items-end gap-4 mb-4">
        <div class="w-36">
          <label class="block text-gray-700 font-medium mb-1">Date</label>
          <input type="date" name="order_date" id="order_date"
            class="w-full border-gray-300 rounded-md shadow-sm p-1 border bg-gray-100 cursor-not-allowed"
            value="<?php echo date('Y-m-d'); ?>" readonly>
        </div>

        <div class="w-44">
          <label class="block text-gray-700 font-medium mb-1">Customer Name</label>
          <input type="text" name="order_name" class="w-full border-gray-300 rounded-md shadow-sm p-1 border">
        </div>

        <div class="w-44">
          <label class="block text-gray-700 font-medium mb-1">Customer Mobile</label>
          <input type="text" name="order_mobile" class="w-full border-gray-300 rounded-md shadow-sm p-1 border">
        </div>

        <div class="w-20">
          <label class="block text-gray-700 font-medium mb-1">DC (%)</label>
          <input type="number" id="discountInput" name="tot_discount"
            class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border text-blue-700 font-semibold text-center"
            value="<?php echo number_format($active_discount, 2); ?>" step="0.01" min="0"
            oninput="handleDiscountChange()">
        </div>

        <div class="w-20">
          <label class="block text-gray-700 font-medium mb-1">Table</label>
          <input type="text" name="order_tableno" class="w-full border-gray-300 rounded-md shadow-sm p-1 border">
        </div>
        <div class="w-20">
          <label class="block text-gray-700 font-medium mb-1">SC (%)</label>
          <input type="number" id="serviceInput" name="service_charge"
            class="w-full border-gray-300 rounded-md shadow-sm p-1.5 border text-green-700 font-semibold text-center"
            value="<?php echo number_format($active_service, 2); ?>" step="0.01" min="0"
            oninput="handleDiscountChange()">
        </div>
      </div>


      <!-- Table + Summary beside Action -->
      <div class="flex items-start gap-10 mt-4">
        <!-- Product Table -->
        <div class="flex-1 overflow-x-auto">
          <table class="min-w-full border text-sm text-gray-700">
            <thead class="bg-gray-100">
              <tr>
                <th class="border px-2 py-1 text-center w-10">SL</th>
                <th class="border px-2 py-1 text-left">Product</th>
                <th class="border px-2 py-1 text-center">Qty</th>
                <th class="border px-2 py-1 text-right">Price</th>
                <th class="border px-2 py-1 text-right">Total</th>
                <th class="border px-2 py-1 text-center">Action</th>
              </tr>
            </thead>
            <tbody id="order-body">
              <tr class="border">
                <td class="border px-2 py-1 text-center serial">1</td>
                <td class="border px-2 py-1">
                  <select name="product[]" class="w-full border rounded p-1"
                    onchange="updateProductDetails(this.closest('tr'))" required>
                    <option value="">Select Product</option>
                    <?php foreach ($products as $p): ?>
                      <option value="<?php echo htmlspecialchars($p['pro_code']); ?>">
                        <?php echo htmlspecialchars($p['pro_name']); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </td>
                <td class="border px-2 py-1 text-center">
                  <input type="number" name="qty[]" class="qty w-20 text-center border rounded" min="1" step="1"
                    value="1" required oninput="calculateRowTotal(this.closest('tr'))">
                </td>
                <td class="border px-2 py-1 text-right">
                  <input type="number" class="price w-24 text-right border rounded bg-gray-50" readonly>
                </td>
                <td class="border px-2 py-1 text-right">
                  <input type="number" class="total w-24 text-right border rounded bg-gray-100 font-semibold" readonly
                    value="0.00">
                </td>
                <td class="border px-2 py-1 text-center">-</td>
              </tr>
            </tbody>
          </table>

          <!-- Buttons below table -->
          <div class="mt-4 flex justify-between items-center">
            <button type="button" onclick="addRow()"
              class="bg-yellow-400 hover:bg-yellow-500 text-orange-800 px-4 py-1 rounded-md font-semibold shadow">
              ➕ Add Row
            </button>

            <button type="submit"
              class="bg-green-500 hover:bg-green-600 text-white px-4 py-1 rounded-lg font-semibold shadow-md">
              💾 Save Order
            </button>
            <div class="flex gap-4">
              <a href="/pos_restau/"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1 rounded-lg font-semibold shadow-md">
                🏠 Home
              </a>
            </div>
          </div>

        </div>

        <!-- Summary Box -->
        <div class="w-64 bg-orange-50 border border-orange-300 shadow-lg rounded-xl p-3 -mt-12 relative -top-6">
          <div class="flex justify-between"><span>Grand Total:</span><span class="text-blue-700"
              id="grandTotal">0.00</span></div>
          <div class="flex justify-between"><span>DC (%):</span><span
              class="text-green-700" id="discountAmt">0.00</span></div>
          <div class="flex justify-between"><span>SC (%):</span><span
              class="text-orange-700" id="serviceAmt">0.00</span></div>
          <div class="flex justify-between border-t pt-2 mt-2 font-bold text-red-700"><span>Final Payable:</span><span
              id="finalTotal">0.00</span></div>
        </div>

      </div>
  </form>
  </main>

  <div id="footer-placeholder"></div>
</body>

</html>