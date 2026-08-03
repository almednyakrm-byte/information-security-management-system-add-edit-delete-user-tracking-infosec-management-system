<?php
// Import database connection
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

    // Prepare SQL query
    if ($id) {
        $stmt = $pdo->prepare('SELECT * FROM access_logs WHERE id = :id');
        $stmt->bindParam(':id', $id);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM access_logs');
    }

    // Execute query
    $stmt->execute();

    // Process output
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($logs);
}

// Handle POST requests
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $ip = filter_var($data['ip'] ?? null, FILTER_VALIDATE_IP);
    $user_agent = filter_var($data['user_agent'] ?? null, FILTER_SANITIZE_STRING);
    $request_method = filter_var($data['request_method'] ?? null, FILTER_SANITIZE_STRING);
    $request_uri = filter_var($data['request_uri'] ?? null, FILTER_SANITIZE_STRING);

    // Check for required fields
    if (!$ip || !$user_agent || !$request_method || !$request_uri) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('INSERT INTO access_logs (ip, user_agent, request_method, request_uri) VALUES (:ip, :user_agent, :request_method, :request_uri)');
    $stmt->bindParam(':ip', $ip);
    $stmt->bindParam(':user_agent', $user_agent);
    $stmt->bindParam(':request_method', $request_method);
    $stmt->bindParam(':request_uri', $request_uri);

    // Execute query
    if ($stmt->execute()) {
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Access log created successfully']);
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Failed to create access log']);
    }
}

// Handle PUT requests
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $ip = filter_var($data['ip'] ?? null, FILTER_VALIDATE_IP);
    $user_agent = filter_var($data['user_agent'] ?? null, FILTER_SANITIZE_STRING);
    $request_method = filter_var($data['request_method'] ?? null, FILTER_SANITIZE_STRING);
    $request_uri = filter_var($data['request_uri'] ?? null, FILTER_SANITIZE_STRING);

    // Check for required fields
    if (!$id || !$ip || !$user_agent || !$request_method || !$request_uri) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('UPDATE access_logs SET ip = :ip, user_agent = :user_agent, request_method = :request_method, request_uri = :request_uri WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':ip', $ip);
    $stmt->bindParam(':user_agent', $user_agent);
    $stmt->bindParam(':request_method', $request_method);
    $stmt->bindParam(':request_uri', $request_uri);

    // Execute query
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Access log updated successfully']);
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Failed to update access log']);
    }
}

// Handle DELETE requests
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

    // Check for required fields
    if (!$id) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('DELETE FROM access_logs WHERE id = :id');
    $stmt->bindParam(':id', $id);

    // Execute query
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Access log deleted successfully']);
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Failed to delete access log']);
    }
}

// Handle invalid request methods
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Method not allowed']);
}