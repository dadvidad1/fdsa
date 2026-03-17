<?php
// api/procurement.php
header('Content-Type: application/json');
session_start();
require 'db.php';

// Security Check
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';

// 1. GET ALL SUPPLIERS
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'get_suppliers') {
    try {
        $stmt = $pdo->query("SELECT * FROM suppliers ORDER BY id DESC");
        $suppliers = $stmt->fetchAll();
        echo json_encode(['status' => 'success', 'data' => $suppliers]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// 2. ADD NEW SUPPLIER
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input['action'] === 'add_supplier') {
        $sql = "INSERT INTO suppliers (company_name, contact_person, email, phone, address, status) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        try {
            $stmt->execute([
                $input['company_name'],
                $input['contact_person'],
                $input['email'],
                $input['phone'],
                $input['address'],
                'Active'
            ]);
            echo json_encode(['status' => 'success', 'message' => 'Supplier added successfully']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }
}
?>