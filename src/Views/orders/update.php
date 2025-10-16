<?php
include '../db_connect.php';
session_start();

if (!isset($_SESSION['user_code'])) {
  die("Unauthorized access.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $orderh_pkey = $_POST['orderh_pkey'];
  $order_date = $_POST['order_date'];
  $order_name = $_POST['order_name'];
  $order_mobile = $_POST['order_mobile'];
  $order_tableno = $_POST['order_tableno'];
  $tot_discount = $_POST['tot_discount'];
  $service_charge = $_POST['service_charge'];
  $user_code = $_SESSION['user_code'];

  // Update order header
  $sql_header = "UPDATE cpro_order01 
                 SET order_date=?, order_name=?, order_mobile=?, order_tableno=?, 
                     tot_discount=?, service_charge=?, updated_at=NOW()
                 WHERE orderh_pkey=?";
  $stmt = $conn->prepare($sql_header);
  $stmt->bind_param("ssssdds", $order_date, $order_name, $order_mobile, $order_tableno, $tot_discount, $service_charge, $orderh_pkey);
  $stmt->execute();

  // Delete old order details
  $conn->query("DELETE FROM cpro_order02 WHERE orderf_fkey = '$orderh_pkey'");

  // Reinsert updated details
  if (isset($_POST['product']) && count($_POST['product']) > 0) {
    $sql_detail = "INSERT INTO cpro_order02 (orderf_pkey, orderf_fkey, pro_code, tran_qty, tran_cost)
                   VALUES (?, ?, ?, ?, ?)";
    $stmt2 = $conn->prepare($sql_detail);

    foreach ($_POST['product'] as $i => $pro_code) {
      if (empty($pro_code)) continue;
      $orderf_pkey = uniqid('d');
      $tran_qty = floatval($_POST['qty'][$i]);
      $tran_cost = floatval($_POST['price'][$i]);

      $stmt2->bind_param("sssdd", $orderf_pkey, $orderh_pkey, $pro_code, $tran_qty, $tran_cost);
      $stmt2->execute();
    }
  }

  // Redirect back to view page
  header("Location: order_view.php?id=" . urlencode($orderh_pkey));
  exit;
}
?>
