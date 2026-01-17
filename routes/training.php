<?php
// Training routes
$db = Database::getInstance();
$conn = $db->getConnection();
$input = json_decode(file_get_contents('php://input'), true);

// Get all training
if ($request_method === 'GET' && count($uri_parts) === 1) {
    $result = $conn->query("SELECT * FROM training ORDER BY id_training DESC");
    $training = [];
    while ($row = $result->fetch_assoc()) {
        $row['id_training'] = (int)$row['id_training'];
        $training[] = $row;
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Training retrieved successfully',
        'data' => $training
    ]);
}
// Get training by ID
elseif ($request_method === 'GET' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $stmt = $conn->prepare("SELECT * FROM training WHERE id_training = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $training = $result->fetch_assoc();
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Training retrieved successfully',
            'data' => $training
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Training not found',
            'data' => null
        ]);
    }
}
// Create training
elseif ($request_method === 'POST' && count($uri_parts) === 1) {
    $stmt = $conn->prepare("INSERT INTO training (nama_training, deskripsi, kategori, durasi, penyelenggara) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss",
        $input['nama_training'],
        $input['deskripsi'],
        $input['kategori'],
        $input['durasi'],
        $input['penyelenggara']
    );

    if ($stmt->execute()) {
        $id = $conn->insert_id;
        $result = $conn->query("SELECT * FROM training WHERE id_training = $id");
        $training = $result->fetch_assoc();

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Training created successfully',
            'data' => $training
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create training',
            'data' => null
        ]);
    }
}
// Update training
elseif ($request_method === 'PUT' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $stmt = $conn->prepare("UPDATE training SET nama_training = ?, deskripsi = ?, kategori = ?, durasi = ?, penyelenggara = ? WHERE id_training = ?");
    $stmt->bind_param("sssssi",
        $input['nama_training'],
        $input['deskripsi'],
        $input['kategori'],
        $input['durasi'],
        $input['penyelenggara'],
        $id
    );

    if ($stmt->execute()) {
        $result = $conn->query("SELECT * FROM training WHERE id_training = $id");
        $training = $result->fetch_assoc();

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Training updated successfully',
            'data' => $training
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update training',
            'data' => null
        ]);
    }
}
// Delete training
elseif ($request_method === 'DELETE' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $stmt = $conn->prepare("DELETE FROM training WHERE id_training = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Training deleted successfully',
            'data' => null
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete training',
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
