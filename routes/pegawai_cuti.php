<?php
// Pegawai Cuti routes
$db = Database::getInstance();
$conn = $db->getConnection();
$input = json_decode(file_get_contents('php://input'), true);

// Get all pegawai cuti with relations
if ($request_method === 'GET' && count($uri_parts) === 1) {
    $sql = "SELECT pc.*, 
            p.nik, p.nama_pegawai, p.jabatan, p.email as pegawai_email,
            c.jenis_cuti
            FROM pegawai_cuti pc
            LEFT JOIN pegawai p ON pc.id_pegawai = p.id_pegawai
            LEFT JOIN cuti c ON pc.id_cuti = c.id_cuti
            WHERE pc.delete_at IS NULL
            ORDER BY pc.id DESC";
    
    $result = $conn->query($sql);
    $data = [];
    
    while ($row = $result->fetch_assoc()) {
        $item = [
            'id' => (int)$row['id'],
            'id_cuti' => (int)$row['id_cuti'],
            'id_pegawai' => (int)$row['id_pegawai'],
            'tgl_mulai' => $row['tgl_mulai'],
            'tgl_selesai' => $row['tgl_selesai'],
            'tgl_pengajuan' => $row['tgl_pengajuan'],
            'jml_hari' => (int)$row['jml_hari'],
            'keterangan' => $row['keterangan'],
            'status' => $row['status'],
            'disetujui_oleh' => $row['disetujui_oleh'],
            'tgl_disetujui' => $row['tgl_disetujui'],
            'create_at' => $row['create_at'],
            'update_at' => $row['update_at'],
            'delete_at' => $row['delete_at'],
            'pegawai' => [
                'nik' => $row['nik'],
                'nama_pegawai' => $row['nama_pegawai'],
                'jabatan' => $row['jabatan'],
                'email' => $row['pegawai_email']
            ],
            'cuti' => [
                'jenis_cuti' => $row['jenis_cuti']
            ]
        ];
        $data[] = $item;
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Pegawai cuti retrieved successfully',
        'data' => array_values($data)
    ]);
}
// Get pegawai cuti by ID
elseif ($request_method === 'GET' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $sql = "SELECT pc.*, 
            p.nik, p.nama_pegawai, p.jabatan, p.email as pegawai_email,
            c.jenis_cuti
            FROM pegawai_cuti pc
            LEFT JOIN pegawai p ON pc.id_pegawai = p.id_pegawai
            LEFT JOIN cuti c ON pc.id_cuti = c.id_cuti
            WHERE pc.id = ? AND pc.delete_at IS NULL";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $data = [
            'id' => (int)$row['id'],
            'id_cuti' => (int)$row['id_cuti'],
            'id_pegawai' => (int)$row['id_pegawai'],
            'tgl_mulai' => $row['tgl_mulai'],
            'tgl_selesai' => $row['tgl_selesai'],
            'tgl_pengajuan' => $row['tgl_pengajuan'],
            'jml_hari' => (int)$row['jml_hari'],
            'keterangan' => $row['keterangan'],
            'status' => $row['status'],
            'disetujui_oleh' => $row['disetujui_oleh'],
            'tgl_disetujui' => $row['tgl_disetujui'],
            'create_at' => $row['create_at'],
            'update_at' => $row['update_at'],
            'delete_at' => $row['delete_at'],
            'pegawai' => [
                'nik' => $row['nik'],
                'nama_pegawai' => $row['nama_pegawai'],
                'jabatan' => $row['jabatan'],
                'email' => $row['pegawai_email']
            ],
            'cuti' => [
                'jenis_cuti' => $row['jenis_cuti']
            ]
        ];

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Pegawai cuti retrieved successfully',
            'data' => $data
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Pegawai cuti not found',
            'data' => null
        ]);
    }
}
// Create pegawai cuti
elseif ($request_method === 'POST' && count($uri_parts) === 1) {
    // Prepare variables for bind_param
    $id_cuti = $input['id_cuti'];
    $id_pegawai = $input['id_pegawai'];
    $tgl_mulai = $input['tgl_mulai'];
    $tgl_selesai = $input['tgl_selesai'];
    $tgl_pengajuan = $input['tgl_pengajuan'];
    $jml_hari = $input['jml_hari'];
    $keterangan = $input['keterangan'];
    $status = $input['status'] ?? 'Pending';
    
    $stmt = $conn->prepare("INSERT INTO pegawai_cuti (id_cuti, id_pegawai, tgl_mulai, tgl_selesai, tgl_pengajuan, jml_hari, keterangan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssiss",
        $id_cuti,
        $id_pegawai,
        $tgl_mulai,
        $tgl_selesai,
        $tgl_pengajuan,
        $jml_hari,
        $keterangan,
        $status
    );

    if ($stmt->execute()) {
        $id = $conn->insert_id;
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Pegawai cuti created successfully',
            'data' => ['id' => $id]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create pegawai cuti',
            'data' => null
        ]);
    }
}
// Update pegawai cuti
elseif ($request_method === 'PUT' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    
    // Prepare variables for bind_param
    $id_cuti = $input['id_cuti'];
    $id_pegawai = $input['id_pegawai'];
    $tgl_mulai = $input['tgl_mulai'];
    $tgl_selesai = $input['tgl_selesai'];
    $tgl_pengajuan = $input['tgl_pengajuan'];
    $jml_hari = $input['jml_hari'];
    $keterangan = $input['keterangan'];
    $status = $input['status'];
    $disetujui_oleh = $input['disetujui_oleh'] ?? null;
    $tgl_disetujui = $input['tgl_disetujui'] ?? null;
    
    $stmt = $conn->prepare("UPDATE pegawai_cuti SET id_cuti = ?, id_pegawai = ?, tgl_mulai = ?, tgl_selesai = ?, tgl_pengajuan = ?, jml_hari = ?, keterangan = ?, status = ?, disetujui_oleh = ?, tgl_disetujui = ? WHERE id = ?");
    $stmt->bind_param("iisssississi",
        $id_cuti,
        $id_pegawai,
        $tgl_mulai,
        $tgl_selesai,
        $tgl_pengajuan,
        $jml_hari,
        $keterangan,
        $status,
        $disetujui_oleh,
        $tgl_disetujui,
        $id
    );

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Pegawai cuti updated successfully',
            'data' => null
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update pegawai cuti',
            'data' => null
        ]);
    }
}
// Delete pegawai cuti (soft delete)
elseif ($request_method === 'DELETE' && count($uri_parts) === 2 && is_numeric($uri_parts[1])) {
    $id = (int)$uri_parts[1];
    $stmt = $conn->prepare("UPDATE pegawai_cuti SET delete_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Pegawai cuti deleted successfully',
            'data' => null
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete pegawai cuti',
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
