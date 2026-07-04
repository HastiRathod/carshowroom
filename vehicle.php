<?php
/**
 * vehicle.php  — replaces ALL 40+ individual vehicle pages.
 *
 * Browse:  /vehicle.php                → shows all vehicles with filters
 * Detail:  /vehicle.php?id=71          → single vehicle detail page
 */
require_once 'includes/auth.php';
require_once 'includes/db.php';

$mode = isset($_GET['id']) ? 'detail' : 'browse';

/* ── DETAIL MODE ─────────────────────────────────── */
if ($mode === 'detail') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id) { header('Location: vehicle.php'); exit; }

    $stmt = $pdo->prepare(
        'SELECT m.model, m.name, m.year, m.price, m.type, m.basic_spec,
                mf.name AS brand,
                (SELECT COUNT(*) FROM vehicle v WHERE v.model = m.model) AS stock
         FROM model m
         JOIN manufacturer mf ON m.m_id = mf.m_id
         WHERE m.model = ?'
    );
    $stmt->execute([$id]);
    $vehicle = $stmt->fetch();

    if (!$vehicle) { header('Location: vehicle.php'); exit; }

    $page_title = e($vehicle['brand'] . ' ' . $vehicle['name']);
    require 'includes/header.php';
?>
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="vehicle.php">All Vehicles</a></li>
            <li class="breadcrumb-item active"><?= e($vehicle['brand'] . ' ' . $vehicle['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-md-6">
            <!-- Placeholder image (replace with real image paths from DB) -->
            <img src="images/<?= e(strtolower($vehicle['brand'])) ?>.jpg"
                 class="img-fluid rounded shadow"
                 alt="<?= e($vehicle['name']) ?>"
                 onerror="this.src='images/placeholder.jpg'">
        </div>
        <div class="col-md-6">
            <span class="badge bg-secondary mb-2"><?= e($vehicle['type'] ?? 'Vehicle') ?></span>
            <h1 class="fw-bold"><?= e($vehicle['brand'] . ' ' . $vehicle['name']) ?></h1>
            <p class="text-muted">Model Year: <?= e($vehicle['year']) ?></p>

            <?php if ($vehicle['price']): ?>
                <h3 class="text-warning fw-bold mb-3">
                    ₹<?= number_format($vehicle['price']) ?>
                </h3>
            <?php endif; ?>

            <?php if ($vehicle['basic_spec']): ?>
                <p class="text-secondary"><?= e($vehicle['basic_spec']) ?></p>
            <?php endif; ?>

            <div class="d-flex align-items-center gap-3 mb-4">
                <?php if ($vehicle['stock'] > 0): ?>
                    <span class="badge bg-success fs-6">
                        <i class="bi bi-check-circle me-1"></i><?= $vehicle['stock'] ?> in stock
                    </span>
                <?php else: ?>
                    <span class="badge bg-danger fs-6">
                        <i class="bi bi-x-circle me-1"></i>Out of stock
                    </span>
                <?php endif; ?>
            </div>

            <?php if (!empty($_SESSION['user_id']) && $vehicle['stock'] > 0): ?>
                <a href="booking.php?model_id=<?= $vehicle['model'] ?>"
                   class="btn btn-warning btn-lg fw-bold">
                    <i class="bi bi-calendar-check me-2"></i>Book Now
                </a>
            <?php elseif (empty($_SESSION['user_id'])): ?>
                <a href="login.php" class="btn btn-outline-warning btn-lg">
                    Login to Book
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php
    require 'includes/footer.php';
    exit;
}

/* ── BROWSE MODE ─────────────────────────────────── */
// Filters from query string
$brand_filter = trim($_GET['brand'] ?? '');
$type_filter  = trim($_GET['type']  ?? '');
$search       = trim($_GET['q']     ?? '');

// Build dynamic query safely with PDO
$where  = [];
$params = [];

if ($brand_filter) {
    $where[]  = 'mf.name = ?';
    $params[] = $brand_filter;
}
if ($type_filter) {
    $where[]  = 'm.type = ?';
    $params[] = $type_filter;
}
if ($search) {
    $where[]  = '(m.name LIKE ? OR mf.name LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$vehicles = $pdo->prepare(
    "SELECT m.model, m.name, m.year, m.price, m.type,
            mf.name AS brand,
            COUNT(v.model) AS stock
     FROM model m
     JOIN manufacturer mf ON m.m_id = mf.m_id
     LEFT JOIN vehicle v ON v.model = m.model
     $where_sql
     GROUP BY m.model
     ORDER BY mf.name, m.name"
);
$vehicles->execute($params);
$results = $vehicles->fetchAll();

// For filter dropdowns
$brands = $pdo->query("SELECT DISTINCT name FROM manufacturer ORDER BY name")->fetchAll();
$types  = $pdo->query("SELECT DISTINCT type FROM model WHERE type IS NOT NULL ORDER BY type")->fetchAll();

$page_title = 'Browse Vehicles';
require 'includes/header.php';
?>

<div class="container py-5">
    <h1 class="fw-bold mb-4">Browse Vehicles</h1>

    <!-- Search & filter bar -->
    <form method="GET" action="vehicle.php" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="q" class="form-control"
                   placeholder="Search by name or brand..."
                   value="<?= e($search) ?>">
        </div>
        <div class="col-md-3">
            <select name="brand" class="form-select">
                <option value="">All Brands</option>
                <?php foreach ($brands as $b): ?>
                    <option value="<?= e($b['name']) ?>"
                        <?= $brand_filter === $b['name'] ? 'selected' : '' ?>>
                        <?= e($b['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select">
                <option value="">All Types</option>
                <?php foreach ($types as $t): ?>
                    <option value="<?= e($t['type']) ?>"
                        <?= $type_filter === $t['type'] ? 'selected' : '' ?>>
                        <?= e($t['type']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-warning flex-grow-1">
                <i class="bi bi-search"></i> Filter
            </button>
            <a href="vehicle.php" class="btn btn-outline-secondary">
                <i class="bi bi-x"></i>
            </a>
        </div>
    </form>

    <!-- Results count -->
    <p class="text-secondary mb-3">
        Showing <strong><?= count($results) ?></strong> vehicle<?= count($results) !== 1 ? 's' : '' ?>
    </p>

    <!-- Vehicle grid -->
    <?php if (empty($results)): ?>
        <div class="text-center py-5 text-secondary">
            <i class="bi bi-search fs-1 d-block mb-3"></i>
            No vehicles found matching your filters.
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            <?php foreach ($results as $v): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 vehicle-card">
                        <img src="images/<?= e(strtolower($v['brand'])) ?>.jpg"
                             class="card-img-top"
                             alt="<?= e($v['name']) ?>"
                             style="height:200px;object-fit:cover"
                             onerror="this.src='images/placeholder.jpg'">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <span class="badge bg-secondary"><?= e($v['type'] ?? 'Vehicle') ?></span>
                                <?php if ($v['stock'] > 0): ?>
                                    <span class="badge bg-success">In Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Sold Out</span>
                                <?php endif; ?>
                            </div>
                            <h5 class="card-title fw-bold mt-2">
                                <?= e($v['brand']) ?> <?= e($v['name']) ?>
                            </h5>
                            <p class="text-muted small mb-2">Year: <?= e($v['year']) ?></p>
                            <?php if ($v['price']): ?>
                                <p class="text-warning fw-bold fs-5 mb-0">
                                    ₹<?= number_format($v['price']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <a href="vehicle.php?id=<?= $v['model'] ?>"
                               class="btn btn-outline-warning w-100">
                                View Details <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
