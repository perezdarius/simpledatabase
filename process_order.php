<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_name = $_POST['customer_name'];
    $product_ids = $_POST['product_ids']; 
    $quantities = $_POST['quantities'];  
    try {
        $pdo->beginTransaction();

        foreach ($product_ids as $index => $id) {
            $qty = (int)$quantities[$index];
            $stmt = $pdo->prepare("SELECT product_name, price, quantity FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();

            if ($product && $product['quantity'] >= $qty) {
                $p_name = $product['product_name'];
                $subtotal = $product['price'] * $qty;

                $sql = "INSERT INTO orders (customer_name, product_name, quantity, subtotal, created_at) 
                        VALUES (?, ?, ?, ?, NOW())";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$customer_name, $p_name, $qty, $subtotal]);

                $update = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
                $update->execute([$qty, $id]);
            } else {
                throw new Exception("Stock insufficient");
            }
        }

        $pdo->commit();
        header("Location: view_orders.php?msg=success");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();

        header("Location: create_order.php?status=error");
        exit();
    }
}