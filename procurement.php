<?php
// procurement.php
require_once __DIR__ . '/includes/auth_check.php';
requireRole(['Supplier']); // STRICTLY Suppliers & Admin

require_once __DIR__ . '/config/db.php';

$message = ''; 
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_procurement'])) {
    $batchCode       = strtoupper(trim($_POST['batch_code']));
    $fishVariety     = trim($_POST['fish_variety']);
    $weightKg        = floatval($_POST['weight_kg']);
    $procurementCost = floatval($_POST['procurement_cost']);
    $supplierId      = $_SESSION['user_id'];

    if (empty($batchCode) || empty($fishVariety) || $weightKg <= 0 || $procurementCost <= 0) {
        $error = "Please fill in all procurement fields correctly.";
    } else {
        try {
            $pdo->beginTransaction();

            // Insert into Procurement
            $stmt = $pdo->prepare("INSERT INTO procurement (batch_code, supplier_id, fish_variety, weight_kg, procurement_cost) 
                                   VALUES (:batch, :supplier, :variety, :weight, :cost)");
            $stmt->execute([
                'batch'    => $batchCode,
                'supplier' => $supplierId,
                'variety'  => $fishVariety,
                'weight'   => $weightKg,
                'cost'     => $procurementCost
            ]);

            // Auto-create tracking record in Logistics
            $stmtLog = $pdo->prepare("INSERT INTO logistics (batch_code, status, tracking_notes) VALUES (:batch, 'Sourced', 'Registered at origin by supplier')");
            $stmtLog->execute(['batch' => $batchCode]);

            // Update Inventory
            $stmtInv = $pdo->prepare("INSERT INTO inventory (fish_variety, available_weight_kg) 
                                      VALUES (:variety, :weight) 
                                      ON DUPLICATE KEY UPDATE available_weight_kg = available_weight_kg + :weight_update");
            $stmtInv->execute([
                'variety'       => $fishVariety,
                'weight'        => $weightKg,
                'weight_update' => $weightKg
            ]);

            $pdo->commit();
            $message = "Batch '{$batchCode}' registered successfully!";
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = ($e->getCode() == 23000) ? "Batch code '{$batchCode}' already exists." : "Database Error: " . $e->getMessage();
        }
    }
}

$records = $pdo->query("SELECT p.*, u.full_name as supplier_name FROM procurement p JOIN users u ON p.supplier_id = u.id ORDER BY p.created_at DESC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Procurement Module</h2>
    <span class="badge bg-info text-dark fs-6">Supplier Restricted Access</span>
</div>

<?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message); ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error); ?></div><?php endif; ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-dark"><h5 class="mb-0">New Fish Batch</h5></div>
            <div class="card-body">
                <form action="/fishchain/procurement.php" method="POST">
                    <input type="hidden" name="add_procurement" value="1">
                    <div class="mb-3">
                        <label class="form-label">Batch Code</label>
                        <input type="text" name="batch_code" class="form-control" placeholder="BATCH-101" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fish Variety</label>
                        <select name="fish_variety" class="form-select" required>
                            <option value="Nile Perch">Nile Perch</option>
                            <option value="Tilapia">Tilapia</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Weight (Kg)</label>
                        <input type="number" step="0.01" name="weight_kg" class="form-control" required placeholder="250.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Procurement Cost (KES)</label>
                        <input type="number" step="0.01" name="procurement_cost" class="form-control" required placeholder="75000.00">
                    </div>
                    <button type="submit" class="btn btn-info w-100">Record Batch</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white"><h5 class="mb-0">Procurement Log</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Batch Code</th>
                                <th>Variety</th>
                                <th>Weight (Kg)</th>
                                <th>Cost (KES)</th>
                                <th>Supplier</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($records)): ?>
                                <tr><td colspan="5" class="text-center py-3 text-muted">No procurement batches registered yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($records as $r): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($r['batch_code']); ?></strong></td>
                                        <td><?= htmlspecialchars($r['fish_variety']); ?></td>
                                        <td><?= number_format($r['weight_kg'], 2); ?></td>
                                        <td>KES <?= number_format($r['procurement_cost'], 2); ?></td>
                                        <td><?= htmlspecialchars($r['supplier_name']); ?></td>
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