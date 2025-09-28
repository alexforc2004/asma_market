<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

try {
    // Get JSON input
    $input = file_get_contents('php://input');
    $order_data = json_decode($input, true);
    
    if (!$order_data) {
        throw new Exception('Invalid JSON data');
    }
    
    // Validate required fields
    $required_fields = ['firstName', 'lastName', 'phone', 'city', 'address'];
    foreach ($required_fields as $field) {
        if (empty($order_data['customer'][$field])) {
            throw new Exception("Missing required field: $field");
        }
    }
    
    // Generate order ID
    $order_id = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    
    $order_data['order_id'] = $order_id;
    $order_data['status'] = 'pending';
    $order_data['created_at'] = date('Y-m-d H:i:s');
    
    // Save to orders file
    $orders_file = 'orders.json';
    $orders = [];
    
    if (file_exists($orders_file)) {
        $orders = json_decode(file_get_contents($orders_file), true) ?: [];
    }
    
    $orders[] = $order_data;
    file_put_contents($orders_file, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    // Log the order for debugging
    error_log("New order received: " . json_encode($order_data, JSON_UNESCAPED_UNICODE));
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'تم الطلب بنجاح انتظر الرد من أسماء',
        'order_id' => $order_id
    ]);
    
} catch (Exception $e) {
    // Return error response
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
