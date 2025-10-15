<?php
session_start();
include '../db_connect.php';
require '../uuid.php';

if (!isset($_SESSION['user_code'])) {
    die("Unauthorized access. Please login first.");
}

$user_code = $_SESSION['user_code'];
$order_name = $_POST['order_name'] ?? '';
$order_mobile = $_POST['order_mobile'] ?? '';
$product_list = $_POST['product'] ?? [];
$qty_list = $_POST['qty'] ?? [];
$tot_discount = $_POST['tot_discount'] ?? 0.00;
$service_charge = $_POST['service_charge'] ?? 0.00;
$order_tableno = $_POST['order_tableno']; // NEW

if (empty($product_list) || empty($qty_list)) {
    die("No products received from form.");
}

// --- Create header info ---
$orderh_pkey = uuid();
$order_ref = "ORD" . strtoupper(substr(uniqid(), -6));
$order_date = date('Y-m-d');

// --- Insert into order header ---
$sql_header = "INSERT INTO cpro_order01 
(orderh_pkey, order_date, order_post, order_ref, order_name, order_tableno, order_mobile, user_code, tot_discount, service_charge)
VALUES (?, ?, 'N', ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql_header);
if (!$stmt) die("Header SQL Error: " . $conn->error);
$stmt->bind_param("sssssssdd", $orderh_pkey, $order_date, $order_ref, $order_name, $order_tableno, $order_mobile, $user_code, $tot_discount, $service_charge);

if (!$stmt->execute()) die("Header Insert Error: " . $stmt->error);

// --- Insert details ---
for ($i = 0; $i < count($product_list); $i++) {
    $pro_code = $product_list[$i];
    $qty = $qty_list[$i];

    if (!empty($pro_code) && $qty > 0) {
        $price_stmt = $conn->prepare("SELECT pro_cost FROM apro_file WHERE pro_code=?");
        if (!$price_stmt) die("Price SQL Error: " . $conn->error);
        $price_stmt->bind_param("s", $pro_code);
        $price_stmt->execute();
        $res = $price_stmt->get_result()->fetch_assoc();
        $tran_cost = $res['pro_cost'] ?? 0;

        $detail_id = uuid();
        $stmt2 = $conn->prepare("INSERT INTO cpro_order02 
        (orderf_pkey, orderf_fkey, pro_code, tran_qty, tran_cost)
        VALUES (?, ?, ?, ?, ?)");
        if (!$stmt2) die("Detail SQL Error: " . $conn->error);
        $stmt2->bind_param("sssdd", $detail_id, $orderh_pkey, $pro_code, $qty, $tran_cost);
        if (!$stmt2->execute()) die("Detail Insert Error: " . $stmt2->error);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Saved</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 flex flex-col items-center justify-center h-screen">
  <div class="bg-white p-8 rounded-xl shadow-lg text-center">
    <h2 class="text-2xl font-bold text-green-600 mb-2">✅ Order Saved Successfully!</h2>
    <p class="text-gray-700 mb-4">Order Reference: 
      <span class="font-semibold text-blue-700"><?php echo $order_ref; ?></span>
    </p>
    <p class="text-gray-600 mb-4">Discount Applied: <strong><?php echo number_format($tot_discount, 2); ?></strong></p>
    <div class="space-x-4">
      <a href="order_view.php?id=<?php echo urlencode($orderh_pkey); ?>" 
   class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded-md shadow-md">
   🧾 View Order
</a>
      <a href="../index.php" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md shadow-md">Home</a>
    </div>
  </div>
</body>
</html>
