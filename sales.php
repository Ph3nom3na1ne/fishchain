<?php
// sales.php
require_once __DIR__ . '/includes/auth_check.php';
requireRole(['Supplier', 'Transporter', 'Buyer']); // Shared View

require_once __DIR__ . '/config/db.php';

$message = ''; 
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_sale'])) {
    $fishVariety = trim($_POST['fish_variety']);
    $orderWeight = floatval($_POST['order_weight_kg']);
    $pricePerKg  = floatval($_POST['price_per_kg']);
    $buyerId     = $_SESSION['user_id'];

    if (empty($fishVariety) || $orderWeight <= 0 || $pricePerKg <= 0) {
        $error = "Please fill in all order details correctly.";
    } else {
        try {
            // Check stock
            $stmtInv = $pdo->prepare("SELECT available_weight_kg FROM inventory WHERE fish_variety = :variety");
            $stmtInv->execute(['variety' => $fishVariety]);
            $currentStock = $stmtInv->fetchColumn();

            if ($currentStock === false || $currentStock < $orderWeight) {
                $error = "Stock insufficient. Available: " . number_format($currentStock ?: 0, 2) . " Kg.";
            } else {
                $pdo->beginTransaction();

                $totalCost = $orderWeight * $pricePerKg;

                // Insert Sale Order
                $stmtSale = $pdo->prepare("INSERT INTO sales (buyer_id, fish_variety, order_weight_kg, total_cost_kes) VALUES (:buyer, :variety, :weight, :cost)");
                $stmtSale->execute([
                    'buyer'   => $buyerId,
                    'variety' => $fishVariety,
                    'weight'  => $orderWeight,
                    'cost'    => $totalCost
                ]);

                // Deduct Inventory
                $stmtDeduct = $pdo->prepare("UPDATE inventory SET available_weight_kg = available_weight_kg - :weight WHERE fish_variety = :variety");
                $stmtDeduct->execute([
                    'weight'  => $orderWeight,
                    'variety' => $fishVariety
                ]);

                $pdo->commit();
                $message = "Order placed successfully! Total: KES " . number_format($totalCost, 2);
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Database Error: " . $e->getMessage();
        }
    }
}

$sales = $pdo->query("SELECT s.*, u.full_name as buyer_name FROM sales s JOIN users u ON s.buyer_id = u.id ORDER BY s.order_date DESC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Sales & Orders</h2>
    <span class="badge bg-secondary fs-6">Shared View</span>
</div>

<?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message); ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error); ?></div><?php endif; ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white"><h5 class="mb-0">Place Order</h5></div>
            <div class="card-body">
                <form action="/fishchain/sales.php" method="POST">
                    <input type="hidden" name="add_sale" value="1">
                    <div class="mb-3">
                        <label class="form-label">Fish Variety</label>
                        <select name="fish_variety" class="form-select" required>
                            <option value="Nile Perch">Nile Perch</option>
                            <option value="Tilapia">Tilapia</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Order Weight (Kg)</label>
                        <input type="number" step="0.01" name="order_weight_kg" class="form-control" required placeholder="10.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price Per Kg (KES)</label>
                        <input type="number" step="0.01" name="price_per_kg" class="form-control" required placeholder="450.00">
                    </div>
                    <button type="submit" class="btn btn-success w-100">Submit Purchase Order</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white"><h5 class="mb-0">Sales Orders</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Buyer</th>
                                <th>Variety</th>
                                <th>Weight (Kg)</th>
                                <th>Total Cost (KES)</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($sales)): ?>
                                <tr><td colspan="6" class="text-center py-3 text-muted">No sales orders found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($sales as $s): ?>
                                    <tr>
                                        <td>#<?= sprintf('%04d', $s['id']); ?></td>
                                        <td><?= htmlspecialchars($s['buyer_name']); ?></td>
                                        <td><?= htmlspecialchars($s['fish_variety']); ?></td>
                                        <td><?= number_format($s['order_weight_kg'], 2); ?></td>
                                        <td><strong class="text-success">KES <?= number_format($s['total_cost_kes'], 2); ?></strong></td>
                                        <td><?= date('d M Y', strtotime($s['order_date'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>