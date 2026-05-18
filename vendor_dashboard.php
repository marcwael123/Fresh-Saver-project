<?php
session_start();
require_once 'config.php';

// Optional: Kick them out if they aren't logged in or not a vendor
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'vendor') {
    header("Location: index.php");
    exit();
}

$vendor_id = $_SESSION['user_id'];
$deals_query = $conn->query("SELECT * FROM deals WHERE vendor_id = $vendor_id ORDER BY created_at DESC");
$deals = [];
if ($deals_query) {
    while ($row = $deals_query->fetch_assoc()) {
        $deals[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fresh Saver - Vendor Dashboard</title>
    <link rel="stylesheet" href="landing-style.css">
    <style>
        /* Force the page to show */
        #vendors-page { display: block !important; }
    </style>
</head>
<body>

<div class="app-header">
    <a href="home.php" class="logo">
        <img src="Gemini_Generated_Image_c1awbnc1awbnc1aw-removebg-preview.png" alt="Logo" class="site-logo" style="height: 50px;">
    </a>
    <div class="app-icons">
        <span style="font-weight: bold; margin-right: 10px;">Store: <?= htmlspecialchars($_SESSION['name'] ?? 'Vendor') ?></span>
        <a href="index.php" class="icon-circle green-fill" title="Logout">🚪</a>
    </div>
</div>

<div id="vendors-page">
    <div class="section bg-light" style="min-height: 80vh;">
        <div class="container flex flex-center hero-row gap-40" style="align-items: flex-start; padding-top: 40px;">
            <div class="col">
                <div class="dashboard-mockup">
                    <div class="flex space-between flex-center" style="margin-bottom: 20px; border-bottom: 1px solid #E2E8F0; padding-bottom: 10px;">
                        <span class="bold">Vendor Dashboard</span>
                    </div>
                    
                    <?php if (empty($deals)): ?>
                        <p style="text-align: center; color: #6b7280; margin: 30px 0;">You have no active deals. Add one below!</p>
                    <?php else: ?>
                        <?php foreach ($deals as $deal): ?>
                        <div class="flex space-between flex-center" style="margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px;">
                            <div class="flex flex-center" style="gap: 15px;">
                                <div class="icon-circle" style="width: 36px; height: 36px; background: #f0fdf4; color: #10B981; border: none; font-size: 14px;">📦</div>
                                <div>
                                    <div class="bold" style="font-size: 13px;"><?= htmlspecialchars($deal['item_name']) ?> (<?= htmlspecialchars($deal['category']) ?>)</div>
                                    <div style="font-size: 11px; color: #9ca3af;">Expires: <?= htmlspecialchars($deal['expiry_date']) ?> | Stock: <?= $deal['stock'] ?></div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="bold text-green" style="font-size: 13px;"><?= $deal['discounted_price'] ?> EGP</div>
                                <div style="font-size: 11px; color: #9ca3af; text-decoration: line-through;"><?= $deal['original_price'] ?> EGP</div>
                                <div style="margin-top: 5px; display: flex; gap: 5px; justify-content: flex-end;">
                                    <button onclick='editDeal(<?= json_encode($deal) ?>)' style="background: none; border: 1px solid #ccc; border-radius: 4px; padding: 2px 8px; cursor: pointer; font-size: 11px;">Edit</button>
                                    <form action="deal_actions.php" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this deal?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="deal_id" value="<?= $deal['id'] ?>">
                                        <button type="submit" style="background: none; border: 1px solid #ef4444; color: #ef4444; border-radius: 4px; padding: 2px 8px; cursor: pointer; font-size: 11px;">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <button class="btn btn-green w-100" style="margin-top: 20px;" onclick="document.getElementById('deal-modal').style.display='block'; document.getElementById('deal-form').reset(); document.getElementById('deal-action').value='add'; document.getElementById('modal-title').innerText='Add New Deal';">
                        + Add New Deal
                    </button>
                </div>
            </div>
            
            <div class="col">
                <h2 style="margin-bottom: 20px;">Welcome to your Dashboard</h2>
                <p style="margin-bottom: 30px;">Manage your inventory, track reservations, and see your environmental impact all in one place.</p>
                <div class="card" style="margin-bottom: 20px;">
                    <h3>Impact Overview</h3>
                    <p>Total Deals Listed: <?= count($deals) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Add/Edit Deal -->
<div id="deal-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center;">
    <div style="background:#fff; width:400px; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div style="display:flex; justify-content:space-between; margin-bottom: 20px;">
            <h3 id="modal-title">Add New Deal</h3>
            <button onclick="document.getElementById('deal-modal').style.display='none'" style="border:none; background:none; font-size: 20px; cursor:pointer;">&times;</button>
        </div>
        <form id="deal-form" action="deal_actions.php" method="POST">
            <input type="hidden" name="action" id="deal-action" value="add">
            <input type="hidden" name="deal_id" id="deal-id" value="">
            
            <div style="margin-bottom: 10px;">
                <label style="display:block; font-size:12px; margin-bottom:4px; font-weight:bold;">Item Name</label>
                <input type="text" name="item_name" id="deal-name" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 10px;">
                <label style="display:block; font-size:12px; margin-bottom:4px; font-weight:bold;">Category</label>
                <select name="category" id="deal-category" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing: border-box;">
                    <option value="Produce">Produce</option>
                    <option value="Bakery">Bakery</option>
                    <option value="Dairy">Dairy</option>
                    <option value="Meat">Meat</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div style="display:flex; gap:10px; margin-bottom: 10px;">
                <div style="flex:1;">
                    <label style="display:block; font-size:12px; margin-bottom:4px; font-weight:bold;">Original Price (EGP)</label>
                    <input type="number" step="0.01" name="original_price" id="deal-original-price" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing: border-box;">
                </div>
                <div style="flex:1;">
                    <label style="display:block; font-size:12px; margin-bottom:4px; font-weight:bold;">Discounted Price (EGP)</label>
                    <input type="number" step="0.01" name="discounted_price" id="deal-discounted-price" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing: border-box;">
                </div>
            </div>
            <div style="display:flex; gap:10px; margin-bottom: 20px;">
                <div style="flex:1;">
                    <label style="display:block; font-size:12px; margin-bottom:4px; font-weight:bold;">Expiry Date</label>
                    <input type="date" name="expiry_date" id="deal-expiry" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing: border-box;">
                </div>
                <div style="flex:1;">
                    <label style="display:block; font-size:12px; margin-bottom:4px; font-weight:bold;">Stock Amount</label>
                    <input type="number" name="stock" id="deal-stock" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing: border-box;" value="1">
                </div>
            </div>
            <button type="submit" class="btn btn-green w-100">Save Deal</button>
        </form>
    </div>
</div>

<script>
// Small script to ensure modal displays correctly
document.getElementById('deal-modal').style.display = 'none';
// Add click listener to background to close
document.getElementById('deal-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        this.style.display = 'none';
    }
});

function editDeal(deal) {
    document.getElementById('deal-modal').style.display = 'flex';
    document.getElementById('modal-title').innerText = 'Edit Deal';
    document.getElementById('deal-action').value = 'edit';
    document.getElementById('deal-id').value = deal.id;
    document.getElementById('deal-name').value = deal.item_name;
    document.getElementById('deal-category').value = deal.category;
    document.getElementById('deal-original-price').value = deal.original_price;
    document.getElementById('deal-discounted-price').value = deal.discounted_price;
    document.getElementById('deal-expiry').value = deal.expiry_date;
    document.getElementById('deal-stock').value = deal.stock;
}
</script>

</body>
</html>