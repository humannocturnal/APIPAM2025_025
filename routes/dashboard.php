<?php
// Dashboard routes
$db = Database::getInstance();
$conn = $db->getConnection();

if ($uri_parts[1] === 'summary' && $request_method === 'GET') {
    // Get total pegawai
    $result = $conn->query("SELECT COUNT(*) as total FROM pegawai");
    $totalPegawai = $result->fetch_assoc()['total'];

    // Get pegawai aktif
    $result = $conn->query("SELECT COUNT(*) as total FROM pegawai WHERE status = 'Aktif'");
    $pegawaiAktif = $result->fetch_assoc()['total'];

    // Get pegawai non-aktif
    $result = $conn->query("SELECT COUNT(*) as total FROM pegawai WHERE status = 'Non-Aktif'");
    $pegawaiNonaktif = $result->fetch_assoc()['total'];

    // Get total training
    $result = $conn->query("SELECT COUNT(*) as total FROM training");
    $totalTraining = $result->fetch_assoc()['total'];

    // Get total cuti pending
    $result = $conn->query("SELECT COUNT(*) as total FROM pegawai_cuti WHERE status = 'Pending' AND delete_at IS NULL");
    $totalCutiPending = $result->fetch_assoc()['total'];

    // Get total pensiun
    $result = $conn->query("SELECT COUNT(*) as total FROM pensiun WHERE delete_at IS NULL");
    $totalPensiun = $result->fetch_assoc()['total'];

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Dashboard summary retrieved successfully',
        'data' => [
            'total_pegawai' => (int)$totalPegawai,
            'total_training' => (int)$totalTraining,
            'total_cuti_pending' => (int)$totalCutiPending,
            'total_pensiun' => (int)$totalPensiun,
            'pegawai_aktif' => (int)$pegawaiAktif,
            'pegawai_nonaktif' => (int)$pegawaiNonaktif
        ]
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Endpoint not found',
        'data' => null
    ]);
}
