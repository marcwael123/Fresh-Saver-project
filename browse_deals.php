<?php
session_start();
require_once 'config.php';

// Fetch deals along with the vendor's store name
// Only show deals that are not expired and have stock > 0
$query = "
    SELECT d.*, u.name as vendor_name 
    FROM deals d 
    JOIN users u ON d.vendor_id = u.id 
    WHERE d.stock > 0 AND d.expiry_date >= CURDATE()
    ORDER BY d.expiry_date ASC
";
$deals_result = $conn->query($query);
$deals = [];
if ($deals_result) {
    while ($row = $deals_result->fetch_assoc()) {
        $deals[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fresh Saver - Browse Deals</title>
    <link rel="stylesheet" href="landing-style.css">
    <style>
        body { background: #f8fafc; }
        #deals-page { display: block !important; }
    </style>
</head>
<body>

<div id="deals-page" style="background: #fff; min-height: 100vh;">
    <div class="app-header">
        <a href="home.php" class="logo">
            <img src="Gemini_Generated_Image_c1awbnc1awbnc1aw-removebg-preview.png" alt="Logo" class="site-logo" style="height: 50px;">
        </a>
        <div class="search-bar" style="border: 1px solid #e2e8f0; padding: 8px 15px; border-radius: 20px;">
            🔍 <input type="text" placeholder="Search for deals near you..." style="border:none; outline:none; background:transparent;">
        </div>
        <div class="app-icons">
            <span style="font-weight: bold; margin-right: 10px;">Shopper: <?= htmlspecialchars($_SESSION['name'] ?? 'Guest') ?></span>
            <a href="index.php" class="icon-circle green-fill" title="Logout/Login" style="text-decoration:none;">🚪</a>
        </div>
    </div>

    <div class="app-body" style="padding: 20px; display: flex; gap: 30px; max-width: 1200px; margin: 0 auto;">
        <div class="sidebar" style="width: 250px; flex-shrink: 0;">
            <div class="filter-group" style="margin-bottom: 25px;">
                <h4 style="margin-bottom: 10px; font-size: 12px; color: #64748b; letter-spacing: 1px;">📚 CATEGORIES</h4>
                <label style="display:block; margin-bottom: 8px;"><input type="checkbox" checked> All Deals</label>
                <label style="display:block; margin-bottom: 8px;"><input type="checkbox"> Produce</label>
                <label style="display:block; margin-bottom: 8px;"><input type="checkbox"> Bakery</label>
                <label style="display:block; margin-bottom: 8px;"><input type="checkbox"> Dairy</label>
                <label style="display:block; margin-bottom: 8px;"><input type="checkbox"> Meat</label>
            </div>
        </div>

        <div class="main-content" style="flex: 1;">
            <div class="flex space-between flex-center" style="margin-bottom: 20px;">
                <div>
                    <h2 style="margin-bottom: 5px;">Active Deals</h2>
                    <p class="text-muted" style="margin: 0; color: #64748b;">Found <?= count($deals) ?> deals near your location.</p>
                </div>
            </div>

            <div class="deals-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
                <?php if (empty($deals)): ?>
                    <p>No active deals found. Check back later!</p>
                <?php else: ?>
                    <?php foreach ($deals as $deal): ?>
                        <?php
                            // Determine color based on category
                            $bgColor = '#f8fafc';
                            $iconColor = '#64748b';
                            $icon = '🛒';
                            if ($deal['category'] == 'Produce') { $bgColor = '#f0fdf4'; $iconColor = '#10B981'; $icon = '🍏'; }
                            if ($deal['category'] == 'Bakery') { $bgColor = '#fffbeb'; $iconColor = '#f59e0b'; $icon = '🍞'; }
                            if ($deal['category'] == 'Dairy') { $bgColor = '#eff6ff'; $iconColor = '#3b82f6'; $icon = '🥛'; }
                            if ($deal['category'] == 'Meat') { $bgColor = '#fef2f2'; $iconColor = '#ef4444'; $icon = '🥩'; }
                            
                            // Calculate discount percentage
                            $discount = 0;
                            if ($deal['original_price'] > 0) {
                                $discount = round((($deal['original_price'] - $deal['discounted_price']) / $deal['original_price']) * 100);
                            }
                        ?>
                    <div class="deal-card" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                        <div class="deal-img-box" style="height: 120px; background: <?= $bgColor ?>; display:flex; align-items:center; justify-content:center; font-size: 40px; position:relative;">
                            <?php if ($discount > 0): ?>
                            <span class="badge-red" style="position:absolute; top:10px; left:10px; background:#ef4444; color:#fff; font-size:10px; padding:2px 6px; border-radius:4px; font-weight:bold;"><?= $discount ?>% OFF</span>
                            <?php endif; ?>
                            <span class="badge-time" style="position:absolute; top:10px; right:10px; background:rgba(0,0,0,0.6); color:#fff; font-size:10px; padding:2px 6px; border-radius:4px;">⏱️ <?= htmlspecialchars($deal['expiry_date']) ?></span>
                            <?= $icon ?>
                        </div>
                        <div class="deal-info" style="padding: 15px;">
                            <span class="tag" style="font-size: 10px; font-weight: bold; color: <?= $iconColor ?>; letter-spacing: 1px; text-transform: uppercase;"><?= htmlspecialchars($deal['category']) ?></span>
                            <h4 style="margin: 5px 0 2px; font-size: 15px;"><?= htmlspecialchars($deal['item_name']) ?></h4>
                            <p style="margin: 0 0 10px; font-size: 12px; color: #64748b;">🏪 <?= htmlspecialchars($deal['vendor_name']) ?></p>
                            <div class="price-row" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 15px; padding-top:10px; border-top:1px solid #f1f5f9;">
                                <div>
                                    <span class="price-main" style="font-size: 16px; font-weight: bold; color: #10B981;"><?= $deal['discounted_price'] ?> EGP</span>
                                    <span class="price-strike" style="font-size: 12px; color: #94a3b8; text-decoration: line-through; margin-left:5px;"><?= $deal['original_price'] ?> EGP</span>
                                </div>
                                <span class="stock-left" style="font-size: 11px; color: #ef4444; font-weight: bold;"><?= $deal['stock'] ?> left</span>
                            </div>
                            <button onclick="alert('Deal Reserved! Please pick up before expiry.')" class="btn btn-green w-100" style="padding: 8px; font-size: 13px; width:100%; border:none; background:#10B981; color:#fff; border-radius:4px; cursor:pointer;">➕ Reserve Deal</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
