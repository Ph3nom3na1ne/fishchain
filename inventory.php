<?php
// inventory.php
require_once __DIR__ . '/includes/auth_check.php';
requireRole(['Supplier', 'Transporter', 'Buyer']); // Accessible to all logged-in users

require_once __DIR__ . '/config/db.php';

$inventory = $pdo->query("SELECT * FROM inventory ORDER BY fish_variety ASC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Stock Inventory</h2>
    <span class="badge bg-secondary fs-6">Shared View</span>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white"><h5 class="mb-0">Current Fish Stock Level</h5></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fish Variety</th>
                        <th>Available Stock (Kg)</th>
                        <th>Last Updated</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($inventory)): ?>
                        <tr><td colspan="3" class="text-center py-3 text-muted">No stock available in inventory.</td></tr>
                    <?php else: ?>
                        <?php foreach ($inventory as $i): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($i['fish_variety']); ?></strong></td>
                                <td><span class="badge bg-success fs-6"><?= number_format($i['available_weight_kg'], 2); ?> Kg</span></td>
                                <td><?= date('d M Y, H:i', strtotime($i['updated_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>