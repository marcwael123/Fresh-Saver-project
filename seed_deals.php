<?php
require_once 'config.php';

echo "<h1>Seeding Database...</h1>";

// 1. Create a dummy vendor if not exists
$vendor_email = 'vendor@freshsaver.com';
$check_vendor = $conn->query("SELECT id FROM users WHERE email = '$vendor_email'");

if ($check_vendor->num_rows > 0) {
    $vendor_id = $check_vendor->fetch_assoc()['id'];
    echo "Found existing dummy vendor (ID: $vendor_id).<br>";
} else {
    $password = password_hash('password123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (name, email, password, role) VALUES ('Fresh Market', '$vendor_email', '$password', 'vendor')");
    $vendor_id = $conn->insert_id;
    echo "Created new dummy vendor (ID: $vendor_id).<br>";
}

// 2. Clear existing dummy deals for this vendor to prevent duplicates (optional, but good for testing)
$conn->query("DELETE FROM deals WHERE vendor_id = $vendor_id");

// 3. Insert 4 dummy deals
$expiry_date = date('Y-m-d', strtotime('+2 days'));

$deals = [
    ['vendor_id' => $vendor_id, 'item_name' => 'Organic Strawberries (1lb)', 'category' => 'Produce', 'original_price' => 60.00, 'discounted_price' => 30.00, 'expiry_date' => $expiry_date, 'stock' => 5],
    ['vendor_id' => $vendor_id, 'item_name' => 'Artisan Ciabatta Loaf', 'category' => 'Bakery', 'original_price' => 30.00, 'discounted_price' => 15.00, 'expiry_date' => date('Y-m-d', strtotime('+1 days')), 'stock' => 2],
    ['vendor_id' => $vendor_id, 'item_name' => 'Organic Whole Milk (1L)', 'category' => 'Dairy', 'original_price' => 40.00, 'discounted_price' => 20.00, 'expiry_date' => date('Y-m-d', strtotime('+3 days')), 'stock' => 12],
    ['vendor_id' => $vendor_id, 'item_name' => 'Grass-Fed Ground Beef (1kg)', 'category' => 'Meat', 'original_price' => 300.00, 'discounted_price' => 150.00, 'expiry_date' => date('Y-m-d', strtotime('+1 days')), 'stock' => 4]
];

$stmt = $conn->prepare("INSERT INTO deals (vendor_id, item_name, category, original_price, discounted_price, expiry_date, stock) VALUES (?, ?, ?, ?, ?, ?, ?)");

foreach ($deals as $d) {
    $stmt->bind_param("issddsi", $d['vendor_id'], $d['item_name'], $d['category'], $d['original_price'], $d['discounted_price'], $d['expiry_date'], $d['stock']);
    if ($stmt->execute()) {
        echo "Inserted deal: " . $d['item_name'] . "<br>";
    } else {
        echo "Error inserting deal: " . $stmt->error . "<br>";
    }
}
$stmt->close();

echo "<br><a href='browse_deals.php'>Go to Browse Deals Page</a>";
?>
