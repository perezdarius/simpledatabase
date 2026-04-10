<?php
require 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: view_orders.php?msg=deleted");
        exit();
    } catch (PDOException $e) {
        header("Location: view_orders.php?msg=error");
        exit();
    }
} else {
    header("Location: view_orders.php");
    exit();
}