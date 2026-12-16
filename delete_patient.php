<?php
session_start();

// Security Check: Ensure only the logged-in doctor can delete
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}

// Database Connection
$conn = new mysqli("localhost", "root", "", "vfc_doctor_portfolio");

// Check if an ID was sent
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Convert to integer for security

    $sql = "DELETE FROM patients WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to dashboard with a success message
        header("Location: dashboard.php?msg=deleted");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

$conn->close();
?>
