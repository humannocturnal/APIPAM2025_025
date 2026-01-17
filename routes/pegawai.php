<?php
// Pegawai routes
$db = Database::getInstance();
$conn = $db->getConnection();
$input = json_decode(file_get_contents('php://input'), true);

// Get all pegawai
if ($request_method === 'GET' && count($uri_parts) === 1) {
    $result = $conn->query("SELECT * FROM pegawai ORDER BY id_pegawai DESC");
    $pegawai = [];
    while ($row = $result->fetch_assoc()) {
        // Convert only numeric ID fields to int, keep nik and no_wa as string
        $row['id_pegawai'] = (int)$row['id_pegawai'];
        $pegawai[] = $row;
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Pegawai retrieved successfully',
        'data' => $pegawai
    ]);
}
// Get pegawai by ID
elseif ($request_method === 'GET' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $stmt = $conn->prepare("SELECT * FROM pegawai WHERE id_pegawai = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $pegawai = $result->fetch_assoc();
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Pegawai retrieved successfully',
            'data' => $pegawai
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Pegawai not found',
            'data' => null
        ]);
    }
}
// Create pegawai
elseif ($request_method === 'POST' && count($uri_parts) === 1) {
    // Prepare variables for bind_param
    $nik = $input['nik'];
    $nama_pegawai = $input['nama_pegawai'];
    $alamat_ktp = $input['alamat_ktp'];
    $domisili = $input['domisili'];
    $no_wa = $input['no_wa'];
    $email = $input['email'];
    $jabatan = $input['jabatan'];
    // Convert jenis_kelamin format: "Laki-laki" -> "L", "Perempuan" -> "P"
    $jenis_kelamin_input = $input['jenis_kelamin'];
    if ($jenis_kelamin_input === 'Laki-laki') {
        $jenis_kelamin = 'L';
    } elseif ($jenis_kelamin_input === 'Perempuan') {
        $jenis_kelamin = 'P';
    } else {
        $jenis_kelamin = $jenis_kelamin_input; // Use as-is if already "L" or "P"
    }
    $status = $input['status'] ?? 'Aktif';
    $foto = $input['foto'] ?? null;
    
    $stmt = $conn->prepare("INSERT INTO pegawai (nik, nama_pegawai, alamat_ktp, domisili, no_wa, email, jabatan, jenis_kelamin, status, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss",
        $nik,
        $nama_pegawai,
        $alamat_ktp,
        $domisili,
        $no_wa,
        $email,
        $jabatan,
        $jenis_kelamin,
        $status,
        $foto
    );

    if ($stmt->execute()) {
        $id = $conn->insert_id;
        $result = $conn->query("SELECT * FROM pegawai WHERE id_pegawai = $id");
        $pegawai = $result->fetch_assoc();
        
        // Convert numeric fields
        $pegawai['id_pegawai'] = (int)$pegawai['id_pegawai'];

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Pegawai created successfully',
            'data' => $pegawai
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create pegawai',
            'data' => null
        ]);
    }
}
// Update pegawai
elseif ($request_method === 'PUT' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    
    // Prepare variables for bind_param
    $nik = $input['nik'];
    $nama_pegawai = $input['nama_pegawai'];
    $alamat_ktp = $input['alamat_ktp'];
    $domisili = $input['domisili'];
    $no_wa = $input['no_wa'];
    $email = $input['email'];
    $jabatan = $input['jabatan'];
    // Convert jenis_kelamin format: "Laki-laki" -> "L", "Perempuan" -> "P"
    $jenis_kelamin_input = $input['jenis_kelamin'];
    if ($jenis_kelamin_input === 'Laki-laki') {
        $jenis_kelamin = 'L';
    } elseif ($jenis_kelamin_input === 'Perempuan') {
        $jenis_kelamin = 'P';
    } else {
        $jenis_kelamin = $jenis_kelamin_input; // Use as-is if already "L" or "P"
    }
    $status = $input['status'];
    $foto = $input['foto'] ?? null;
    
    $stmt = $conn->prepare("UPDATE pegawai SET nik = ?, nama_pegawai = ?, alamat_ktp = ?, domisili = ?, no_wa = ?, email = ?, jabatan = ?, jenis_kelamin = ?, status = ?, foto = ? WHERE id_pegawai = ?");
    $stmt->bind_param("ssssssssssi",
        $nik,
        $nama_pegawai,
        $alamat_ktp,
        $domisili,
        $no_wa,
        $email,
        $jabatan,
        $jenis_kelamin,
        $status,
        $foto,
        $id
    );

    if ($stmt->execute()) {
        $result = $conn->query("SELECT * FROM pegawai WHERE id_pegawai = $id");
        $pegawai = $result->fetch_assoc();
        
        // Convert numeric fields
        $pegawai['id_pegawai'] = (int)$pegawai['id_pegawai'];

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Pegawai updated successfully',
            'data' => $pegawai
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update pegawai',
            'data' => null
        ]);
    }
}
// Delete pegawai
elseif ($request_method === 'DELETE' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $stmt = $conn->prepare("DELETE FROM pegawai WHERE id_pegawai = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Pegawai deleted successfully',
            'data' => null
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete pegawai',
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
