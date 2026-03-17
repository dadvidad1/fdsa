<?php
// api/documents.php
header('Content-Type: application/json');
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';

// 1. GET DATA
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($action === 'get_documents') {
        // Fetch documents and join with loans and clients to get the exact amount
        $sql = "SELECT d.*, l.principal_amount, c.full_name 
                FROM documents d 
                LEFT JOIN loans l ON d.reference_id = l.id 
                LEFT JOIN clients c ON l.client_id = c.id 
                ORDER BY d.id DESC";
        $stmt = $pdo->query($sql);
        echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll()]);
        exit;
    }
}

// 2. PROCESS ACTIONS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    // BPA TRIGGER: E-Sign Contract -> Auto-Disburse from Vault
    if ($input['action'] === 'sign_document') {
        try {
            $pdo->beginTransaction();
            $doc_id = $input['document_id'];

            // 1. Update Document Status
            $updDoc = $pdo->prepare("UPDATE documents SET signature_status = 'Signed' WHERE id = ?");
            $updDoc->execute([$doc_id]);

            // 2. Get the Loan Details linked to this document
            $stmt = $pdo->prepare("SELECT reference_id FROM documents WHERE id = ?");
            $stmt->execute([$doc_id]);
            $doc = $stmt->fetch();
            $loan_id = $doc['reference_id'];

            $loanStmt = $pdo->prepare("SELECT principal_amount FROM loans WHERE id = ?");
            $loanStmt->execute([$loan_id]);
            $loan = $loanStmt->fetch();
            $amount = $loan['principal_amount'];

            // 3. Update Loan Status to Disbursed
            $updLoan = $pdo->prepare("UPDATE loans SET status = 'Disbursed' WHERE id = ?");
            $updLoan->execute([$loan_id]);

            // 4. BPA: Automatically deduct the funds from the Main Vault
            // First, get the Main Vault ID (Assuming ID 1 is the Main HQ Vault we created)
            $vault_id = 1; 

            // Record the transaction
            $transStmt = $pdo->prepare("INSERT INTO vault_transactions (vault_id, transaction_type, amount, reference_id) VALUES (?, 'Disbursement', ?, ?)");
            $transStmt->execute([$vault_id, $amount, $loan_id]);

            // Deduct from Vault Balance
            $updVault = $pdo->prepare("UPDATE vaults SET current_balance = current_balance - ? WHERE id = ?");
            $updVault->execute([$amount, $vault_id]);

            $pdo->commit();
            echo json_encode(['status' => 'success', 'message' => 'Contract Signed! Funds automatically disbursed from Vault.']);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
        }
        exit;
    }
}
?>