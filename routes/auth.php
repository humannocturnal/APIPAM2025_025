<?php
// Auth routes
require_once __DIR__ . '/../config/jwt.php';

$db = Database::getInstance();
$conn = $db->getConnection();

// Get request body
$input = json_decode(file_get_contents('php://input'), true);

// Login
if ($uri_parts[1] === 'login' && $request_method === 'POST') {
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';

    if (empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Email dan password harus diisi',
            'data' => null
        ]);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM admin_hrd WHERE email = ? AND delete_at IS NULL");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $admin['password'])) {
            // Generate JWT token
            $payload = [
                'user_id' => (int)$admin['id_hrd'],
                'email' => $admin['email'],
                'nama' => $admin['nama_hrd']
            ];
            
            try {
                $token = JWT::encode($payload);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal generate token',
                    'data' => null
                ]);
                exit;
            }
            
            unset($admin['password']); // Don't send password
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Login berhasil',
                'data' => [
                    'token' => $token,
                    'admin' => $admin
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Email atau password salah',
                'data' => null
            ]);
        }
    } else {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Email atau password salah',
            'data' => null
        ]);
    }
}
// Register
elseif ($uri_parts[1] === 'register' && $request_method === 'POST') {
    $nama = $input['nama_hrd'] ?? '';
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';
    $noWa = $input['no_wa'] ?? '';

    // Validasi
    if (empty($nama) || empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Nama, email, dan password harus diisi',
            'data' => null
        ]);
        exit;
    }

    // Validasi format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Format email tidak valid',
            'data' => null
        ]);
        exit;
    }

    // Cek email sudah terdaftar
    $stmt = $conn->prepare("SELECT id_hrd FROM admin_hrd WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Email sudah terdaftar',
            'data' => null
        ]);
        exit;
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert admin baru
    $stmt = $conn->prepare("INSERT INTO admin_hrd (nama_hrd, email, password, no_wa) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $email, $hashedPassword, $noWa);

    if ($stmt->execute()) {
        $adminId = $conn->insert_id;
        
        // Get admin data
        $stmt = $conn->prepare("SELECT * FROM admin_hrd WHERE id_hrd = ?");
        $stmt->bind_param("i", $adminId);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        unset($admin['password']);

        // Generate JWT token
        $payload = [
            'user_id' => (int)$adminId,
            'email' => $admin['email'],
            'nama' => $admin['nama_hrd']
        ];
        
        try {
            $token = JWT::encode($payload);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal generate token',
                'data' => null
            ]);
            exit;
        }

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Registrasi berhasil',
            'data' => [
                'token' => $token,
                'admin' => $admin
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal melakukan registrasi',
            'data' => null
        ]);
    }
}
// Logout
elseif ($uri_parts[1] === 'logout' && $request_method === 'POST') {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Logout berhasil',
        'data' => null
    ]);
}
else {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Endpoint not found',
        'data' => null
    ]);
}
