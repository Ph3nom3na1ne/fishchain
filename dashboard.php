<?php
// dashboard.php
require_once __DIR__ . '/includes/auth_check.php';
requireRole(['Supplier', 'Transporter', 'Buyer']); // All roles allowed

require_once __DIR__ . '/config/db.php';

// Catch access alert if user tried visiting a forbidden module
$accessError = $_SESSION['access_error'] ?? null;
unset($_SESSION['access_error']);

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>System Overview</h2>
    <span class="badge bg-dark fs-6">Role: <?= htmlspecialchars($_SESSION['user_role']); ?></span>
</div>

<!-- Alert Banner for Unauthorized Module Attempts -->
<?php if ($accessError): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <strong>🔒 Access Alert:</strong> <?= $accessError; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-info border-4">
            <div class="card-body">
                <h6>Procurement Module</h6>
                <p class="text-muted small">Suppliers & Admin only.</p>
                <a href="/fishchain/procurement.php" class="btn btn-sm btn-outline-info">Access Module &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-warning border-4">
            <div class="card-body">
                <h6>Transporter Module</h6>
                <p class="text-muted small">Transporters & Admin only.</p>
                <a href="/fishchain/logistics.php" class="btn btn-sm btn-outline-warning text-dark">Access Module &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-success border-4">
            <div class="card-body">
                <h6>Inventory View</h6>
                <p class="text-muted small">Accessible by all roles.</p>
                <a href="/fishchain/inventory.php" class="btn btn-sm btn-outline-success">View Inventory &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-primary border-4">
            <div class="card-body">
                <h6>Sales View</h6>
                <p class="text-muted small">Accessible by all roles.</p>
                <a href="/fishchain/sales.php" class="btn btn-sm btn-outline-primary">View Sales &rarr;</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>