<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'vendor') {
    die("Unauthorized access.");
}

$vendor_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $item_name = $conn->real_escape_string($_POST['item_name']);
        $category = $conn->real_escape_string($_POST['category']);
        $original_price = floatval($_POST['original_price']);
        $discounted_price = floatval($_POST['discounted_price']);
        $expiry_date = $conn->real_escape_string($_POST['expiry_date']);
        $stock = intval($_POST['stock']);

        $stmt = $conn->prepare("INSERT INTO deals (vendor_id, item_name, category, original_price, discounted_price, expiry_date, stock) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issddsi", $vendor_id, $item_name, $category, $original_price, $discounted_price, $expiry_date, $stock);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'edit') {
        $deal_id = intval($_POST['deal_id']);
        $item_name = $conn->real_escape_string($_POST['item_name']);
        $category = $conn->real_escape_string($_POST['category']);
        $original_price = floatval($_POST['original_price']);
        $discounted_price = floatval($_POST['discounted_price']);
        $expiry_date = $conn->real_escape_string($_POST['expiry_date']);
        $stock = intval($_POST['stock']);

        $stmt = $conn->prepare("UPDATE deals SET item_name=?, category=?, original_price=?, discounted_price=?, expiry_date=?, stock=? WHERE id=? AND vendor_id=?");
        $stmt->bind_param("ssddsiii", $item_name, $category, $original_price, $discounted_price, $expiry_date, $stock, $deal_id, $vendor_id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'delete') {
        $deal_id = intval($_POST['deal_id']);
        $stmt = $conn->prepare("DELETE FROM deals WHERE id=? AND vendor_id=?");
        $stmt->bind_param("ii", $deal_id, $vendor_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: vendor_dashboard.php");
    exit();
}
?>
