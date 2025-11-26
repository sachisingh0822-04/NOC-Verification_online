<?php
header('Content-Type: application/json');

// Database connection - UPDATE THESE CREDENTIALS!
$db = new mysqli('127.0.0.1', 'root', '1234', 'mysql');
if ($db->connect_error) {
    die(json_encode(['error' => "Connection failed: " . $db->connect_error]));
}

$type = $_GET['type'] ?? '';
$response = [];

try {
    switch ($type) {
        case 'districts':
            $state_id = (int)$_GET['state_id'];
            $stmt = $db->prepare("SELECT id, name FROM districts WHERE state_id = ?");
            $stmt->bind_param("i", $state_id);
            break;
            
        case 'tehsils':
            $district_id = (int)$_GET['district_id'];
            $stmt = $db->prepare("SELECT id, name FROM tehsils WHERE d_id = ?"); // Note: using d_id for district
            $stmt->bind_param("i", $district_id);
            break;
            
        case 'villages':
            $tehsil_id = (int)$_GET['tehsil_id'];
            $stmt = $db->prepare("SELECT id, name FROM villages WHERE t_id = ?"); // Note: using t_id for tehsil
            $stmt->bind_param("i", $tehsil_id);
            break;
            
        default:
            throw new Exception("Invalid type parameter");
    }

    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $response[] = $row;
    }
    
    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
?>