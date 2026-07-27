<?php
// logistics.php
require_once __DIR__ . '/includes/auth_check.php';
requireRole(['Transporter', 'Admin']);

require_once __DIR__ . '/config/db.php';

$message = ''; 
$error = '';

// Handle Direct Status Update Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $logisticsId  = intval($_POST['logistics_id']);
    $newStatus    = trim($_POST['status']);
    $trackingNote = trim($_POST['tracking_notes'] ?? '');

    if ($logisticsId > 0 && !empty($newStatus)) {
        try {
            $stmt = $pdo->prepare("UPDATE logistics 
                                   SET status = :status, 
                                       tracking_notes = :notes, 
                                       transporter_id = :transporter 
                                   WHERE id = :id");
            
            $stmt->execute([
                'status'      => $newStatus,
                'notes'       => $trackingNote,
                'transporter' => $_SESSION['user_id'],
                'id'          => $logisticsId
            ]);

            $message = "Shipment updated to <b>" . htmlspecialchars($newStatus) . "</b> successfully!";
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    } else {
        $error = "Invalid submission parameters.";
    }
}

// Fetch logistics batches
$shipments = $pdo->query("SELECT l.id as logistics_id, l.batch_code, l.status, l.tracking_notes,
                                 p.fish_variety, p.weight_kg
                          FROM logistics l 
                          LEFT JOIN procurement p ON l.batch_code = p.batch_code 
                          ORDER BY l.id DESC")->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Transporter & Logistics Management</h2>
    <span class="badge bg-warning text-dark fs-6">Transporter Module</span>
</div>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Active Shipments Pipeline</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Batch Code</th>
                        <th>Variety</th>
                        <th>Weight (Kg)</th>
                        <th>Current Status</th>
                        <th>Tracking Notes</th>
                        <th class="text-end pe-4" style="min-width: 280px;">Update Delivery Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($shipments)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No shipments found in pipeline.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($shipments as $s): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($s['batch_code']); ?></strong></td>
                                <td><?= htmlspecialchars($s['fish_variety'] ?? 'N/A'); ?></td>
                                <td><?= isset($s['weight_kg']) ? number_format($s['weight_kg'], 2) . ' Kg' : 'N/A'; ?></td>
                                <td>
                                    <?php 
                                        $badgeClass = match($s['status']) {
                                            'Delivered'       => 'bg-success',
                                            'In Transit'      => 'bg-primary',
                                            'Customs Cleared' => 'bg-info text-dark',
                                            default           => 'bg-warning text-dark'
                                        };
                                    ?>
                                    <span class="badge <?= $badgeClass; ?>"><?= htmlspecialchars($s['status']); ?></span>
                                </td>
                                <td><small class="text-muted"><?= htmlspecialchars($s['tracking_notes'] ?: 'No notes'); ?></small></td>
                                
                                <!-- Inline Action Form (No JS/Modals needed) -->
                                <td class="text-end pe-4">
                                    <form action="logistics.php" method="POST" class="d-flex align-items-center justify-content-end gap-2">
                                        <input type="hidden" name="update_status" value="1">
                                        <input type="hidden" name="logistics_id" value="<?= $s['logistics_id']; ?>">
                                        <input type="hidden" name="tracking_notes" value="<?= htmlspecialchars($s['tracking_notes'] ?? ''); ?>">

                                        <!-- Status Dropdown Menu -->
                                        <select name="status" class="form-select form-select-sm" style="width: 150px;" required>
                                            <option value="Sourced" <?= $s['status'] === 'Sourced' ? 'selected' : ''; ?>>Sourced</option>
                                            <option value="In Transit" <?= $s['status'] === 'In Transit' ? 'selected' : ''; ?>>In Transit</option>
                                            <option value="Customs Cleared" <?= $s['status'] === 'Customs Cleared' ? 'selected' : ''; ?>>Customs Cleared</option>
                                            <option value="Delivered" <?= $s['status'] === 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                        </select>

                                        <button type="submit" class="btn btn-sm btn-success">
                                            Save
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>