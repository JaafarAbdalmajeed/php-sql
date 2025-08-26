<?php
require __DIR__ . '/../classes/Database.php';
require __DIR__ . '/../classes/Report.php';

$customerId = (int)($_GET['customer_id'] ?? 0);

if (!$customerId) {
    header('Location: report.php');
    exit;
}

$report = new Report();
$orders = $report->getOrdersByCustomer($customerId);


$pdo = Database::getInstance()->getConnection();
$stmt = $pdo->prepare("SELECT name, email FROM customers WHERE id = ?");
$stmt->execute([$customerId]);
$customer = $stmt->fetch();

if (!$customer) {
    header('Location: report.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Orders - <?=htmlspecialchars($customer['name'])?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">

        <div class="navbar">
            <div class="navbar-brand">Customer Orders</div>
        </div>


        <div class="back-link">
            <a href="report.php" class="btn btn-outline-primary">← Back to Report</a>
        </div>


        <div class="customer-header">
            <h1><?=htmlspecialchars($customer['name'])?></h1>
            <p>Email: <?=htmlspecialchars($customer['email'])?></p>
            <p>Total Orders: <?=count(array_unique(array_column($orders, 'order_id')))?></p>
        </div>

        <?php if (empty($orders)): ?>
            <div style="text-align: center; padding: 50px; color: #666;">
                <h3>No orders found</h3>
                <p>This customer hasn't placed any orders yet.</p>
            </div>
        <?php else: ?>

            <?php
            $currentOrderId = null;
            $grandTotal = 0;
            ?>
            
            <?php foreach ($orders as $item): ?>
                <?php if ($currentOrderId !== $item['order_id']): ?>
                    <?php if ($currentOrderId !== null): ?>
                        <tr class="total-row">
                            <td colspan="3"><strong>Order Total:</strong></td>
                            <td><strong>$<?=number_format($orderTotal, 2)?></strong></td>
                        </tr>
                        </tbody>
                        </table>
                        </div>
                        <?php $grandTotal += $orderTotal; ?>
                    <?php endif; ?>
                    
                    <div class="order-card">
                        <div class="order-header">
                            <h3>Order #<?=$item['order_id']?></h3>
                            <p>Date: <?=date('M d, Y', strtotime($item['order_date']))?></p>
                        </div>
                        
                        <div class="order-items">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $currentOrderId = $item['order_id']; 
                                    $orderTotal = 0; 
                                    ?>
                <?php endif; ?>
                
                <tr>
                    <td><?=htmlspecialchars($item['product_name'])?></td>
                    <td><?=$item['quantity']?></td>
                    <td>$<?=number_format($item['price'], 2)?></td>
                    <td>$<?=number_format($item['price'] * $item['quantity'], 2)?></td>
                </tr>
                <?php $orderTotal += ($item['price'] * $item['quantity']); ?>
            <?php endforeach; ?>
            
            <?php if ($currentOrderId !== null): ?>
                        <tr class="total-row">
                            <td colspan="3"><strong>Order Total:</strong></td>
                            <td><strong>$<?=number_format($orderTotal, 2)?></strong></td>
                        </tr>
                        </tbody>
                        </table>
                        </div>
                        <?php $grandTotal += $orderTotal; ?>
            <?php endif; ?>

            <div class="grand-total">
                <h2>Total of All Orders</h2>
                <h1>$<?=number_format($grandTotal, 2)?></h1>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
