<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $payment_method = $_POST['payment_method'];
    $amount_tendered = (float)$_POST['amount'];

    try {

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT subtotal FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
        $order = $stmt->fetch();

        if (!$order) {
            throw new Exception("Order not found.");
        }

        if ($amount_tendered < $order['subtotal']) {
            header("Location: add_payment.php?id=$order_id&error=insufficient_amount");
            exit();
        }

        $updateStmt = $pdo->prepare("UPDATE orders SET status = 'Paid' WHERE id = ?");
        
        if ($updateStmt->execute([$order_id])) {
            $pdo->commit();

            header("Location: view_orders.php?status=paid_success");
            exit();
        } else {
            throw new Exception("Failed to update order.");
        }

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        header("Location: view_orders.php?status=error");
        exit();
    }
} else {
    header("Location: view_orders.php");
    exit();
}