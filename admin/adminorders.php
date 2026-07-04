<?php
$page_title = 'Orders';
require 'includes_header.php';

$db = new mysqli("localhost", "root", "root", "car_showroom");
$orders = [];
if (!$db->connect_error) {
    // Single JOIN query replaces the original's 3 nested mysqli_query loops
    $sql = "SELECT s.sale_id, s.customer_id, s.ordertime,
                   c.name AS customer_name,
                   m.name AS car_name
            FROM sale2 s
            LEFT JOIN customer c ON c.c_id = s.customer_id
            LEFT JOIN model m ON m.model = s.carmodel
            ORDER BY s.ordertime DESC";
    $result = $db->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }
}
?>

<div class="admin-card">
    <div class="admin-card-header">The Company Order Summary</div>
    <div class="admin-card-body" style="padding:0">
        <table class="napp-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer ID</th>
                    <th>Customer Name</th>
                    <th>Car Model</th>
                    <th>Date of Order</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="5" style="text-align:center;padding:30px;color:#888">No orders yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td>#<?= htmlspecialchars($o['sale_id']) ?></td>
                            <td><?= htmlspecialchars($o['customer_id']) ?></td>
                            <td><?= htmlspecialchars($o['customer_name'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($o['car_name'] ?? '—') ?></td>
                            <td><?= htmlspecialchars(date('d M Y, h:i A', strtotime($o['ordertime']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'includes_footer.php'; ?>
