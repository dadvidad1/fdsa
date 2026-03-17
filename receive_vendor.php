<?php
$conn = new mysqli("localhost", "root", "", "your_procurement_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $vendor_id = $_POST['vendor_id'];
    $vendor_name = $_POST['vendor_name'];
    $business_type = $_POST['business_type'];
    $registration_no = $_POST['registration_no'];
    $tin = $_POST['tin'];
    $contact_person = $_POST['contact_person'];
    $contact_number = $_POST['contact_number'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $bank_name = $_POST['bank_name'];
    $bank_account = $_POST['bank_account'];
    $status = $_POST['status'];

    $sql = "INSERT INTO suppliers 
    (supplier_id, supplier_name, business_type, registration_no, tin,
     contact_person, contact_number, email, address, bank_name, bank_account, status)
    VALUES 
    ('$vendor_id', '$vendor_name', '$business_type', '$registration_no', '$tin',
     '$contact_person', '$contact_number', '$email', '$address', '$bank_name', '$bank_account', '$status')";

    if ($conn->query($sql) === TRUE) {
        echo "SUCCESS";
    } else {
        echo "ERROR: " . $conn->error;
    }
}

$conn->close();
?>