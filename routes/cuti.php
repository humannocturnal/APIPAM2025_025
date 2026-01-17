<?php
// Cuti routes
$db = Database::getInstance();
$conn = $db->getConnection();
$input = json_decode(file_get_contents('php://input'), true);

// Get all cuti types
if ($request_method === 'GET' && count($uri_parts) === 1) {
    $result = $conn->query("SELECT * FROM cuti ORDER BY id_cuti");
    $cuti = [];
    while ($row = $result->fetch_assoc()) {
        $cuti[] = $row;
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Cuti types retrieved successfully',
        'data' => $cuti
    ]);
}
// Get cuti by ID
elseif ($request_method === 'GET' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $stmt = $conn->prepare("SELECT * FROM cuti WHERE id_cuti = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $cuti = $result->fetch_assoc();
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Cuti retrieved successfully',
            'data' => $cuti
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Cuti not found',
            'data' => null
        ]);
    }
}
else {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Endpoint not found',
        'data' => null
    ]);
}
