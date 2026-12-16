<?php
session_start();

// Security: Only logged-in doctors can export
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}

// Database Connection
$conn = new mysqli("localhost", "root", "", "vfc_doctor_portfolio");

// Set headers to force download as Excel (.csv)
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=patient_list_' . date('Y-m-d') . '.csv');

// Create a file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Set the column headers for Excel
fputcsv($output, array('ID', 'Date', 'Patient Name', 'Age', 'Gender', 'Phone', 'Symptoms'));

// Fetch the data from the database
$query = "SELECT id, reg_date, name, age, gender, phone, message FROM patients ORDER BY reg_date DESC";
$rows = $conn->query($query);

// Loop through the data and write to CSV
while ($row = $rows->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
$conn->close();
exit;
?>
