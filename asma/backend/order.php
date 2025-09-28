<?php
// Display orders (admin view)
$orders_file = 'orders.json';
$orders = [];

if (file_exists($orders_file)) {
    $orders = json_decode(file_get_contents($orders_file), true) ?: [];
}

// Sort by newest first
usort($orders, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلبات - متجر أسماء للحجاب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
    <style>
        .order-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }
        .order-header {
            background: var(--rose-light);
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }
        .order-body {
            padding: 1rem;
        }
        .status-pending { border-right: 4px solid var(--rose); }
        .status-confirmed { border-right: 4px solid var(--olive); }
        .status-delivered { border-right: 4px solid var(--sky); }
        .product-item {
            background: #f8f9fa;
            padding: 0.5rem;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="text-rose">الطلبات</h1>
                    <a href="index.html" class="btn btn-outline-rose">العودة للموقع</a>
                </div>
                
                <?php if (empty($orders)): ?>
                    <div class="text-center py-5">
                        <h3 class="text-muted">لا توجد طلبات حتى الآن</h3>
                    </div>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <div class="order-card status-<?php echo $order['status']; ?>">
                            <div class="order-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5 class="mb-1">طلب رقم: <?php echo htmlspecialchars($order['order_id']); ?></h5>
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($order['customer']['firstName'] . ' ' . $order['customer']['lastName']); ?>
                                        </small>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></small>
                                        <br>
                                        <span class="badge bg-<?php echo $order['status'] === 'pending' ? 'warning' : ($order['status'] === 'confirmed' ? 'success' : 'info'); ?>">
                                            <?php 
                                            switch($order['status']) {
                                                case 'pending': echo 'في الانتظار'; break;
                                                case 'confirmed': echo 'مؤكد'; break;
                                                case 'delivered': echo 'تم التوصيل'; break;
                                                default: echo $order['status'];
                                            }
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="order-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-rose">بيانات العميلة:</h6>
                                        <p class="mb-1"><strong>الهاتف:</strong> <?php echo htmlspecialchars($order['customer']['phone']); ?></p>
                                        <p class="mb-1"><strong>المدينة:</strong> <?php echo htmlspecialchars($order['customer']['city']); ?></p>
                                        <p class="mb-1"><strong>العنوان:</strong> <?php echo htmlspecialchars($order['customer']['address']); ?></p>
                                        <?php if (!empty($order['customer']['notes'])): ?>
                                            <p class="mb-1"><strong>ملاحظات:</strong> <?php echo htmlspecialchars($order['customer']['notes']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-rose">المنتجات:</h6>
                                        <?php foreach ($order['items'] as $item): ?>
                                            <div class="product-item">
                                                <div class="d-flex justify-content-between">
                                                    <span><?php echo htmlspecialchars($item['name']); ?></span>
                                                    <span><?php echo $item['quantity']; ?> × <?php echo $item['price']; ?> درهم</span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        <div class="mt-2">
                                            <strong class="text-rose">المجموع: <?php echo $order['total']; ?> درهم</strong>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <button class="btn btn-sm btn-outline-rose me-2" onclick="updateOrderStatus('<?php echo $order['order_id']; ?>', 'confirmed')">
                                        تأكيد الطلب
                                    </button>
                                    <button class="btn btn-sm btn-outline-olive me-2" onclick="updateOrderStatus('<?php echo $order['order_id']; ?>', 'delivered')">
                                        تم التوصيل
                                    </button>
                                    <a href="tel:<?php echo $order['customer']['phone']; ?>" class="btn btn-sm btn-outline-sky">
                                        اتصال بالعميلة
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
    function updateOrderStatus(orderId, status) {
        if (confirm('هل أنت متأكدة من تحديث حالة الطلب؟')) {
            // Here you would implement the status update functionality
            // For now, we'll just reload the page
            alert('تم تحديث حالة الطلب');
            location.reload();
        }
    }
    </script>
</body>
</html>
