<?php
// Dashboard for managing orders and contacts
session_start();

// Simple authentication (you can enhance this)
$admin_password = 'asma123'; // Change this to a secure password

if (isset($_POST['login'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $login_error = 'كلمة المرور غير صحيحة';
    }
}

if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: dashboard.php');
    exit;
}

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    ?>
    <!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>تسجيل الدخول - لوحة التحكم</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="styles.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-100">
                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-body p-4">
                            <h3 class="text-center text-rose mb-4">لوحة التحكم - متجر أسماء</h3>
                            <?php if (isset($login_error)): ?>
                                <div class="alert alert-danger"><?php echo $login_error; ?></div>
                            <?php endif; ?>
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">كلمة المرور</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <button type="submit" name="login" class="btn btn-rose w-100">دخول</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Handle order status updates
if (isset($_POST['update_order_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['new_status'];
    
    $orders_file = 'orders.json';
    if (file_exists($orders_file)) {
        $orders = json_decode(file_get_contents($orders_file), true) ?: [];
        
        foreach ($orders as &$order) {
            if ($order['order_id'] === $order_id) {
                $order['status'] = $new_status;
                $order['updated_at'] = date('Y-m-d H:i:s');
                break;
            }
        }
        
        file_put_contents($orders_file, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

// Handle contact status updates
if (isset($_POST['update_contact_status'])) {
    $contact_id = $_POST['contact_id'];
    $new_status = $_POST['new_status'];
    
    $contacts_file = 'contacts.json';
    if (file_exists($contacts_file)) {
        $contacts = json_decode(file_get_contents($contacts_file), true) ?: [];
        
        foreach ($contacts as &$contact) {
            if ($contact['contact_id'] === $contact_id) {
                $contact['status'] = $new_status;
                $contact['updated_at'] = date('Y-m-d H:i:s');
                break;
            }
        }
        
        file_put_contents($contacts_file, json_encode($contacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

// Load data
$orders_file = 'orders.json';
$contacts_file = 'contacts.json';

$orders = [];
$contacts = [];

if (file_exists($orders_file)) {
    $orders = json_decode(file_get_contents($orders_file), true) ?: [];
}

if (file_exists($contacts_file)) {
    $contacts = json_decode(file_get_contents($contacts_file), true) ?: [];
}

// Sort by newest first
usort($orders, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});

usort($contacts, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});

// Statistics
$total_orders = count($orders);
$pending_orders = count(array_filter($orders, function($o) { return $o['status'] === 'pending'; }));
$completed_orders = count(array_filter($orders, function($o) { return $o['status'] === 'completed'; }));
$total_contacts = count($contacts);
$new_contacts = count(array_filter($contacts, function($c) { return $c['status'] === 'new'; }));

?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - متجر أسماء للحجاب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
    <style>
        .dashboard-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }
        .stat-card {
            background: linear-gradient(135deg, var(--rose), var(--rose-light));
            color: white;
            text-align: center;
            padding: 2rem;
        }
        .stat-card.olive {
            background: linear-gradient(135deg, var(--olive), var(--olive-light));
        }
        .stat-card.sky {
            background: linear-gradient(135deg, var(--sky), var(--sky-light));
        }
        .order-item, .contact-item {
            border-bottom: 1px solid #eee;
            padding: 1rem;
        }
        .order-item:last-child, .contact-item:last-child {
            border-bottom: none;
        }
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-confirmed { background: #dbeafe; color: #1e40af; }
        .status-completed { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        .status-new { background: #fef3c7; color: #92400e; }
        .status-read { background: #d1fae5; color: #065f46; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: var(--rose);">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-tachometer-alt me-2"></i>
                لوحة التحكم - متجر أسماء
            </a>
            <div class="navbar-nav ms-auto">
                <form method="POST" class="d-inline">
                    <button type="submit" name="logout" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i>
                        خروج
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="dashboard-card stat-card">
                    <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                    <h3><?php echo $total_orders; ?></h3>
                    <p>إجمالي الطلبات</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card stat-card olive">
                    <i class="fas fa-clock fa-2x mb-2"></i>
                    <h3><?php echo $pending_orders; ?></h3>
                    <p>طلبات معلقة</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card stat-card sky">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h3><?php echo $completed_orders; ?></h3>
                    <p>طلبات مكتملة</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card stat-card">
                    <i class="fas fa-envelope fa-2x mb-2"></i>
                    <h3><?php echo $new_contacts; ?></h3>
                    <p>رسائل جديدة</p>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Orders Section -->
            <div class="col-lg-8">
                <div class="dashboard-card">
                    <div class="card-header bg-rose text-white p-3">
                        <h4 class="mb-0">
                            <i class="fas fa-shopping-bag me-2"></i>
                            الطلبات الأخيرة
                        </h4>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($orders)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">لا توجد طلبات حتى الآن</h5>
                            </div>
                        <?php else: ?>
                            <?php foreach (array_slice($orders, 0, 10) as $order): ?>
                                <div class="order-item">
                                    <div class="row align-items-center">
                                        <div class="col-md-3">
                                            <h6 class="mb-1"><?php echo $order['order_id']; ?></h6>
                                            <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></small>
                                        </div>
                                        <div class="col-md-3">
                                            <strong><?php echo htmlspecialchars($order['customer']['firstName'] . ' ' . $order['customer']['lastName']); ?></strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-phone me-1"></i>
                                                <?php echo htmlspecialchars($order['customer']['phone']); ?>
                                            </small>
                                        </div>
                                        <div class="col-md-2">
                                            <strong><?php echo $order['total']; ?> درهم</strong>
                                            <br>
                                            <small class="text-muted"><?php echo count($order['items']); ?> منتج</small>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                                <?php 
                                                $status_labels = [
                                                    'pending' => 'معلق',
                                                    'confirmed' => 'مؤكد',
                                                    'completed' => 'مكتمل',
                                                    'cancelled' => 'ملغي'
                                                ];
                                                echo $status_labels[$order['status']] ?? $order['status'];
                                                ?>
                                            </span>
                                        </div>
                                        <div class="col-md-2">
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                                <select name="new_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>معلق</option>
                                                    <option value="confirmed" <?php echo $order['status'] === 'confirmed' ? 'selected' : ''; ?>>مؤكد</option>
                                                    <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>مكتمل</option>
                                                    <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>ملغي</option>
                                                </select>
                                                <input type="hidden" name="update_order_status" value="1">
                                            </form>
                                        </div>
                                    </div>
                                    
                                    <!-- Order Details -->
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            <?php echo htmlspecialchars($order['customer']['city'] . ' - ' . $order['customer']['address']); ?>
                                        </small>
                                    </div>
                                    
                                    <!-- Products -->
                                    <div class="mt-2">
                                        <small class="text-muted">المنتجات: </small>
                                        <?php foreach ($order['items'] as $item): ?>
                                            <span class="badge bg-light text-dark me-1">
                                                <?php echo htmlspecialchars($item['name']); ?> (<?php echo $item['quantity']; ?>)
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Contacts Section -->
            <div class="col-lg-4">
                <div class="dashboard-card">
                    <div class="card-header bg-olive text-white p-3">
                        <h4 class="mb-0">
                            <i class="fas fa-comments me-2"></i>
                            الرسائل الأخيرة
                        </h4>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($contacts)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">لا توجد رسائل</h6>
                            </div>
                        <?php else: ?>
                            <?php foreach (array_slice($contacts, 0, 5) as $contact): ?>
                                <div class="contact-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1"><?php echo htmlspecialchars($contact['name']); ?></h6>
                                            <small class="text-muted"><?php echo htmlspecialchars($contact['email']); ?></small>
                                        </div>
                                        <span class="status-badge status-<?php echo $contact['status']; ?>">
                                            <?php echo $contact['status'] === 'new' ? 'جديدة' : 'مقروءة'; ?>
                                        </span>
                                    </div>
                                    <p class="mt-2 mb-2 small"><?php echo htmlspecialchars(substr($contact['message'], 0, 100)) . '...'; ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted"><?php echo date('d/m/Y', strtotime($contact['created_at'])); ?></small>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="contact_id" value="<?php echo $contact['contact_id']; ?>">
                                            <input type="hidden" name="new_status" value="<?php echo $contact['status'] === 'new' ? 'read' : 'new'; ?>">
                                            <input type="hidden" name="update_contact_status" value="1">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                <?php echo $contact['status'] === 'new' ? 'تم القراءة' : 'جديدة'; ?>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
