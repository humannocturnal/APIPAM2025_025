<?php
// Pensiun routes
$db = Database::getInstance();
$conn = $db->getConnection();
$input = json_decode(file_get_contents('php://input'), true);

// Get all pensiun with relations
if ($request_method === 'GET' && count($uri_parts) === 1) {
    $sql = "SELECT ps.*, 
            p.nik, p.nama_pegawai, p.jabatan, p.email as pegawai_email, p.jenis_kelamin
            FROM pensiun ps
            LEFT JOIN pegawai p ON ps.id_pegawai = p.id_pegawai
            WHERE ps.delete_at IS NULL
            ORDER BY ps.id DESC";
    
    $result = $conn->query($sql);
    $data = [];
    
    while ($row = $result->fetch_assoc()) {
        $item = [
            'id' => (int)$row['id'],
            'id_pegawai' => (int)$row['id_pegawai'],
            'tgl_pensiun' => $row['tgl_pensiun'],
            'status' => $row['status'],
            'catatan' => $row['catatan'],
            'create_at' => $row['create_at'],
            'delete_at' => $row['delete_at'],
            'pegawai' => [
                'nik' => $row['nik'],
                'nama_pegawai' => $row['nama_pegawai'],
                'jabatan' => $row['jabatan'],
                'email' => $row['pegawai_email'],
                'jenis_kelamin' => $row['jenis_kelamin']
            ]
        ];
        $data[] = $item;
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Pensiun retrieved successfully',
        'data' => array_values($data)
    ]);
}
// Get pensiun by ID
elseif ($request_method === 'GET' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $sql = "SELECT ps.*, 
            p.nik, p.nama_pegawai, p.jabatan, p.email as pegawai_email, p.jenis_kelamin
            FROM pensiun ps
            LEFT JOIN pegawai p ON ps.id_pegawai = p.id_pegawai
            WHERE ps.id = ? AND ps.delete_at IS NULL";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $data = [
            'id' => (int)$row['id'],
            'id_pegawai' => (int)$row['id_pegawai'],
            'tgl_pensiun' => $row['tgl_pensiun'],
            'status' => $row['status'],
            'catatan' => $row['catatan'],
            'create_at' => $row['create_at'],
            'delete_at' => $row['delete_at'],
            'pegawai' => [
                'nik' => $row['nik'],
                'nama_pegawai' => $row['nama_pegawai'],
                'jabatan' => $row['jabatan'],
                'email' => $row['pegawai_email'],
                'jenis_kelamin' => $row['jenis_kelamin']
            ]
        ];

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Pensiun retrieved successfully',
            'data' => $data
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Pensiun not found',
            'data' => null
        ]);
    }
}
// Create pensiun
elseif ($request_method === 'POST' && count($uri_parts) === 1) {
    // Prepare variables for bind_param
    $id_pegawai = $input['id_pegawai'];
    $tgl_pensiun = $input['tgl_pensiun'];
    $status = $input['status'] ?? 'Rencana';
    $catatan = $input['catatan'] ?? null;
    
    $stmt = $conn->prepare("INSERT INTO pensiun (id_pegawai, tgl_pensiun, status, catatan) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss",
        $id_pegawai,
        $tgl_pensiun,
        $status,
        $catatan
    );

    if ($stmt->execute()) {
        $id = $conn->insert_id;
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Pensiun created successfully',
            'data' => ['id' => $id]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create pensiun',
            'data' => null
        ]);
    }
}
// Update pensiun
elseif ($request_method === 'PUT' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    
    // Prepare variables for bind_param
    $id_pegawai = $input['id_pegawai'];
    $tgl_pensiun = $input['tgl_pensiun'];
    $status = $input['status'];
    $catatan = $input['catatan'] ?? null;
    
    $stmt = $conn->prepare("UPDATE pensiun SET id_pegawai = ?, tgl_pensiun = ?, status = ?, catatan = ? WHERE id = ?");
    $stmt->bind_param("isssi",
        $id_pegawai,
        $tgl_pensiun,
        $status,
        $catatan,
        $id
    );

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Pensiun updated successfully',
            'data' => null
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update pensiun',
            'data' => null
        ]);
    }
}
// Delete pensiun (soft delete)
elseif ($request_method === 'DELETE' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $stmt = $conn->prepare("UPDATE pensiun SET delete_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Pensiun deleted successfully',
            'data' => null
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete pensiun',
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
