<?php
$page_title = 'Inventory';
require 'includes_header.php';

$db = new mysqli("localhost", "root", "root", "car_showroom");
$cars = [];
if (!$db->connect_error) {
    $result = $db->query("SELECT model, name FROM model ORDER BY name");
    while ($row = $result->fetch_assoc()) {
        $stmt = $db->prepare("SELECT COUNT(*) AS cnt FROM car WHERE model = ?");
        $stmt->bind_param("s", $row['model']);
        $stmt->execute();
        $cnt = $stmt->get_result()->fetch_assoc()['cnt'];
        $cars[] = ['model' => $row['model'], 'name' => $row['name'], 'count' => $cnt];
        $stmt->close();
    }
}
?>

<div class="admin-card">
    <div class="admin-card-header">Cars Currently Available in Showroom</div>
    <div class="admin-card-body" style="padding:0">
        <table class="napp-table">
            <thead>
                <tr>
                    <th>Model No</th>
                    <th>Car Name</th>
                    <th>No. Available</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($cars)): ?>
                    <tr><td colspan="3" style="text-align:center;padding:30px;color:#888">No models found.</td></tr>
                <?php else: ?>
                    <?php foreach ($cars as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['model']) ?></td>
                            <td><?= htmlspecialchars($c['name']) ?></td>
                            <td>
                                <?php if ($c['count'] > 0): ?>
                                    <span class="napp-badge napp-badge-green"><?= $c['count'] ?> in stock</span>
                                <?php else: ?>
                                    <span class="napp-badge napp-badge-red">Out of stock</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'includes_footer.php'; ?>
