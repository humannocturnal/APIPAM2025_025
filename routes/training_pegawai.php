<?php
// Training Pegawai routes
$db = Database::getInstance();
$conn = $db->getConnection();
$input = json_decode(file_get_contents('php://input'), true);

// Get all training pegawai with relations
if ($request_method === 'GET' && count($uri_parts) === 1) {
    $sql = "SELECT tp.*, 
            p.nik, p.nama_pegawai, p.jabatan, p.email as pegawai_email,
            t.nama_training, t.kategori, t.penyelenggara
            FROM training_pegawai tp
            LEFT JOIN pegawai p ON tp.id_pegawai = p.id_pegawai
            LEFT JOIN training t ON tp.id_training = t.id_training
            ORDER BY tp.id DESC";
    
    $result = $conn->query($sql);
    $data = [];
    
    while ($row = $result->fetch_assoc()) {
        $item = [
            'id' => (int)$row['id'],
            'id_pegawai' => (int)$row['id_pegawai'],
            'id_training' => (int)$row['id_training'],
            'status' => $row['status'],
            'score' => $row['score'] ? (int)$row['score'] : null,
            'sertifikat' => $row['sertifikat'],
            'tgl_mulai' => $row['tgl_mulai'],
            'tgl_selesai' => $row['tgl_selesai'],
            'pegawai' => [
                'nik' => $row['nik'],
                'nama_pegawai' => $row['nama_pegawai'],
                'jabatan' => $row['jabatan'],
                'email' => $row['pegawai_email']
            ],
            'training' => [
                'nama_training' => $row['nama_training'],
                'kategori' => $row['kategori'],
                'penyelenggara' => $row['penyelenggara']
            ]
        ];
        $data[] = $item;
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Training pegawai retrieved successfully',
        'data' => $data
    ]);
}
// Get training pegawai by ID
elseif ($request_method === 'GET' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $sql = "SELECT tp.*, 
            p.nik, p.nama_pegawai, p.jabatan, p.email as pegawai_email,
            t.nama_training, t.kategori, t.penyelenggara
            FROM training_pegawai tp
            LEFT JOIN pegawai p ON tp.id_pegawai = p.id_pegawai
            LEFT JOIN training t ON tp.id_training = t.id_training
            WHERE tp.id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $data = [
            'id' => (int)$row['id'],
            'id_pegawai' => (int)$row['id_pegawai'],
            'id_training' => (int)$row['id_training'],
            'status' => $row['status'],
            'score' => $row['score'] ? (int)$row['score'] : null,
            'sertifikat' => $row['sertifikat'],
            'tgl_mulai' => $row['tgl_mulai'],
            'tgl_selesai' => $row['tgl_selesai'],
            'pegawai' => [
                'nik' => $row['nik'],
                'nama_pegawai' => $row['nama_pegawai'],
                'jabatan' => $row['jabatan'],
                'email' => $row['pegawai_email']
            ],
            'training' => [
                'nama_training' => $row['nama_training'],
                'kategori' => $row['kategori'],
                'penyelenggara' => $row['penyelenggara']
            ]
        ];

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Training pegawai retrieved successfully',
            'data' => $data
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Training pegawai not found',
            'data' => null
        ]);
    }
}
// Create training pegawai
elseif ($request_method === 'POST' && count($uri_parts) === 1) {
    $stmt = $conn->prepare("INSERT INTO training_pegawai (id_pegawai, id_training, status, score, sertifikat, tgl_mulai, tgl_selesai) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisisss",
        $input['id_pegawai'],
        $input['id_training'],
        $input['status'] ?? 'Pending',
        $input['score'] ?? null,
        $input['sertifikat'] ?? null,
        $input['tgl_mulai'],
        $input['tgl_selesai']
    );

    if ($stmt->execute()) {
        $id = $conn->insert_id;
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Training pegawai created successfully',
            'data' => ['id' => $id]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create training pegawai',
            'data' => null
        ]);
    }
}
// Update training pegawai
elseif ($request_method === 'PUT' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $stmt = $conn->prepare("UPDATE training_pegawai SET id_pegawai = ?, id_training = ?, status = ?, score = ?, sertifikat = ?, tgl_mulai = ?, tgl_selesai = ? WHERE id = ?");
    $stmt->bind_param("iisissi",
        $input['id_pegawai'],
        $input['id_training'],
        $input['status'],
        $input['score'] ?? null,
        $input['sertifikat'] ?? null,
        $input['tgl_mulai'],
        $input['tgl_selesai'],
        $id
    );

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Training pegawai updated successfully',
            'data' => null
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update training pegawai',
            'data' => null
        ]);
    }
}
// Delete training pegawai
elseif ($request_method === 'DELETE' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $stmt = $conn->prepare("DELETE FROM training_pegawai WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Training pegawai deleted successfully',
            'data' => null
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete training pegawai',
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
