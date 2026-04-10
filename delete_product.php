<?php
require 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $sql = "DELETE FROM products WHERE id = ?";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$id])) {
            header("Location: view_product.php?msg=deleted");
            exit();
        } else {
            echo "Error deleting record.";
        }
    } catch (PDOException $e) {
        header("Location: view_product.php?msg=error");
        exit();
    }
} else {
    header("Location: view_product.php");
    exit();
}
?>