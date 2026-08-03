<?php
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
    $roleId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($roleId === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid role ID']);
        exit;
    }

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('SELECT * FROM roles WHERE id = :id');
    $stmt->bindParam(':id', $roleId);
    $stmt->execute();
    $role = $stmt->fetch();

    // Process output
    if ($role === false) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Role not found']);
    } else {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($role);
    }
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $name = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    if ($name === null || empty($name)) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid role name']);
        exit;
    }

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('INSERT INTO roles (name) VALUES (:name)');
    $stmt->bindParam(':name', $name);
    $stmt->execute();

    // Process output
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Role created successfully', 'id' => $pdo->lastInsertId()]);
}

// Handle PUT requests
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $roleId = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);
    if ($roleId === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid role ID']);
        exit;
    }
    $name = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    if ($name === null || empty($name)) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid role name']);
        exit;
    }

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('UPDATE roles SET name = :name WHERE id = :id');
    $stmt->bindParam(':id', $roleId);
    $stmt->bindParam(':name', $name);
    $stmt->execute();

    // Process output
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Role not found']);
    } else {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Role updated successfully']);
    }
}

// Handle DELETE requests
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $roleId = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);
    if ($roleId === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid role ID']);
        exit;
    }

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('DELETE FROM roles WHERE id = :id');
    $stmt->bindParam(':id', $roleId);
    $stmt->execute();

    // Process output
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Role not found']);
    } else {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Role deleted successfully']);
    }
}