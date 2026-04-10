<?php
require 'db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");

        if ($stmt->execute([$id])) {
            header("Location: view_customers.php?msg=deleted");
            exit;
        }
    } catch (PDOException $e) {
        die("Error: Cannot delete customer. They might have existing orders in the system.");
    }
} else {
    header("Location: view_customers.php");
    exit;
}