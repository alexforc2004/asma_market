<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get JSON input
        $input = file_get_contents('php://input');
        $contact_data = json_decode($input, true);
        
        if (!$contact_data) {
            throw new Exception('Invalid JSON data');
        }
        
        // Validate required fields
        $required_fields = ['name', 'email', 'subject', 'message'];
        foreach ($required_fields as $field) {
            if (empty($contact_data[$field])) {
                throw new Exception("Missing required field: $field");
            }
        }
        
        // Generate contact ID
        $contact_id = 'CONTACT-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        
        $contact_data['contact_id'] = $contact_id;
        $contact_data['status'] = 'new';
        $contact_data['created_at'] = date('Y-m-d H:i:s');
        
        // Save to contacts file
        $contacts_file = 'contacts.json';
        $contacts = [];
        
        if (file_exists($contacts_file)) {
            $contacts = json_decode(file_get_contents($contacts_file), true) ?: [];
        }
        
        $contacts[] = $contact_data;
        file_put_contents($contacts_file, json_encode($contacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        // Log the contact for debugging
        error_log("New contact message received: " . json_encode($contact_data, JSON_UNESCAPED_UNICODE));
        
        // Return success response
        echo json_encode([
            'success' => true,
            'message' => 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.',
            'contact_id' => $contact_id
        ]);
        
    } catch (Exception $e) {
        // Return error response
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}
?>
